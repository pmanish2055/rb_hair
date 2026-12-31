<?php

namespace App\Http\Controllers\FrontEnd\Reservation;

use CountryState;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use App\Models\Model\SuperAdmin\Seo\Seo;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;
use App\Models\Model\SuperAdmin\Time\Time;
use App\Models\Model\SuperAdmin\Clients\Clients;
use App\Models\Model\SuperAdmin\Reservation\Reservation;
use App\Models\Model\SuperAdmin\Service\Service;
use App\Models\Model\SuperAdmin\Service\ServiceCategory;
use App\Models\Model\SuperAdmin\Staff\Staff;
use App\Models\Service\SuperAdmin\Reservation\ReservationService;
use App\Services\Stripe\StripeService;
use App\Services\Email\EmailService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class ReservationController extends Controller
{
    protected $reservation;
    public  $booking_time = '';
    function __construct(ReservationService $reservation)
    {
        $this->reservation=$reservation;
    
    }
    public function index()
    {
        $data['stafs']=Staff::where('status', 'active')->orderByDesc('order')->get();
        // return $data['stafs'];
        $data['model'] = Seo::where('slug','services')->firstOrFail();
        $data['meta_title'] = $data['model']->seo_title ? $data['model']->seo_title : $data['model']->title;
        $data['meta_keywords'] = $data['model']->seo_keywords;
        $data['meta_description'] = $data['model']->seo_description;
        $data['bredcrumb'] = "Appointment";
        $data['service'] = ServiceCategory::where('status', 'active')->where('parent_id', 0)->get();
        $data['appointment_time'] = Time::where('status', 'active')->orderBy('order')->get();
        $data['stafs']=Staff::where('status', 'active')->orderBy('order')->get();
        // return $data['stafs'];
        $data['reservation'] = Reservation::where('status', 'active')->orderBy('order')->get();
        $data['service-categories']=ServiceCategory::where('status', 'active')->orderBy('order')->get();

        $stripe = new StripeService();
        $data['paymentEnabled'] = $stripe->configured();
        $data['paymentDeposit'] = $stripe->depositAmount();
        $data['paymentCurrency'] = strtoupper($stripe->currency());
        $data['paymentDescription'] = $stripe->description();

        // return ServiceCategory::where('status', 'active')->orderBy('order')->get();
        return view('front-end.service.appointment',$data);
    }

   public function mail(Request $request)
{
    // Validate request data
    $validator = Validator::make($request->all(), [
        'categories' => 'required|array',
        'categories.*' => 'required|string',
        'sub_categories' => 'required|array',
        'sub_categories.*' => 'required|string',
        'booking_date' => 'required|date',
        'booking_time' => 'required',
        'booking_time_to' => 'required',
        'name' => 'required|string',
        'email' => 'required|email',
        'address' => 'required|string',
        'number' => 'required|string',
        'stylist' => 'required',
    ], [
        'categories.required' => 'Please select a main service.',
        'sub_categories.required' => 'Please select a specific service (the options under the main service).',
        'sub_categories.*.required' => 'Please select a specific service.',
        'booking_date.required' => 'Please select an appointment date.',
        'booking_time.required' => 'Please select an appointment time.',
        'booking_time_to.required' => 'Please select an appointment end time (pick a time slot after choosing service).',
    ]);

    // If validation fails
   if ($validator->fails()) {
        // Return back to the form with validation errors and old input
        return redirect()->route('appointment')
                         ->withErrors($validator)
                         ->withInput();
    }
    try {
        // Convert categories and sub-categories
        $cat = is_array($request->categories) ? implode('; ', $request->categories) : '';
        $subCat = is_array($request->sub_categories) ? implode('; ', $request->sub_categories) : '';

        // Fetch category titles
        $cat_title = [];
        foreach (explode(';', $cat) as $catTit) {
            $catValue = \App\Helpers\TreeHelper::getCheckboxValue('service_categories', $catTit);
            if ($catValue) {
                $cat_title[] = $catValue->title;
            }
        }

        // Fetch sub-category titles
        $sub_title = [];
        foreach (explode(';', $subCat) as $subTit) {
            $subValue = \App\Helpers\TreeHelper::getCheckboxValue('services', $subTit);
            if ($subValue) {
                $sub_title[] = $subValue->title;
            }
        }

        // Prepare data
        $data = [
            'serv_cat_id' => $cat,
            'serv_id' => $subCat,
            'stylist_id' => $request->stylist,
            'categories' => implode('; ', $cat_title),
            'sub_categories' => implode('; ', $sub_title),
            'booking_date' => Carbon::parse($request->booking_date)->format('Y-m-d'),
            'booking_time' => $request->booking_time,
            'booking_time_to' => $request->booking_time_to,
            'name' => $request->name,
            'email' => $request->email,
            'address' => $request->address,
            'dob' => $request->dob ?? null,
            'number' => $request->number,
            'content' => $request->body_message ?? '',
            'booking_type' => $request->booking_type ?? 'new',
            'is_booked' => "no",
            'is_approved' => "no",
            'is_read' => "no",
        ];

        // Prevent duplicate/double bookings: lock this stylist slot while we
        // check for an overlapping active booking and store this one.
        $bookingDateKey = Carbon::parse($request->booking_date)->format('Y-m-d');
        $slotLock = Cache::lock('appointment-slot-' . $request->stylist . '-' . $bookingDateKey . '-' . $request->booking_time, 15);

        if (!$slotLock->acquire()) {
            return Redirect::route('appointment')
                             ->withErrors(['booking_time' => 'That time slot is being booked right now. Please wait a moment, choose another time, or call us.'])
                             ->withInput();
        }

        $reservation = null;
        try {
            $newStart = strtotime((string) $request->booking_time);
            $newEnd = strtotime((string) $request->booking_time_to);
            if ($newStart && $newEnd && $newEnd > $newStart) {
                $slotTaken = Reservation::where('stylist_id', $request->stylist)
                    ->whereDate('booking_date', $bookingDateKey)
                    ->where('status', 'active')
                    ->get()
                    ->contains(function ($existing) use ($newStart, $newEnd) {
                        $existingStart = strtotime((string) $existing->booking_time);
                        $existingEnd = strtotime((string) $existing->booking_time_to);

                        return $existingStart && $existingEnd && $newStart < $existingEnd && $existingStart < $newEnd;
                    });

                if ($slotTaken) {
                    return Redirect::route('appointment')
                                     ->withErrors(['booking_time' => 'Sorry, that time slot was just booked. Please choose another time or call us.'])
                                     ->withInput();
                }
            }

            // Store reservation
            $reservation = Reservation::createModel($data);
        } finally {
            try {
                $slotLock->release();
            } catch (\Throwable $lockException) {
                // Lock expiry is the fallback; never fail a saved booking on release.
            }
        }

        // Optional: sync to Phorest (fail-open)
        try {
            $phorest = new \App\Services\Phorest\PhorestBookingService();
            if ($phorest->enabled()) {
                $phorestPayload = $data;
                // Try to map local staff to Phorest staff id if available
                $staff = Staff::find($request->stylist);
                if ($staff && !empty($staff->phorest_staff_id)) {
                    $phorestPayload['phorest_staff_id'] = $staff->phorest_staff_id;
                }
                // Try to map first selected service to Phorest service id if available
                $firstServiceId = is_array($request->sub_categories) ? reset($request->sub_categories) : null;
                if ($firstServiceId) {
                    $svc = \App\Models\Model\SuperAdmin\Service\Service::find($firstServiceId);
                    if ($svc && !empty($svc->phorest_service_id)) {
                        $phorestPayload['phorest_service_id'] = $svc->phorest_service_id;
                    }
                }
                $phorestResult = $phorest->createBooking($phorestPayload);
                \Log::info('Phorest booking sync result', ['result' => $phorestResult, 'reservation_id' => isset($reservation->id) ? $reservation->id : null]);
            }
        } catch (\Exception $pe) {
            \Log::warning('Phorest booking sync failed: '.$pe->getMessage());
            // fail-open: local booking already saved
        }

        // Mark stylist as busy
        $staff = Staff::find($request->stylist);
        if ($staff) {
            $staff->is_busy = 'yes';
            $staff->save();
        }

        // Prepare the secure deposit link before sending the confirmation email.
        $stripe = new StripeService();
        $paymentUrl = null;
        if ($stripe->configured() && $reservation) {
            if (empty($reservation->payment_token)) {
                $reservation->payment_token = Str::random(48);
                $reservation->save();
            }

            $paymentUrl = request()->getSchemeAndHttpHost() . route('appointment.payment', [
                'reservation' => $reservation->id,
                'token' => $reservation->payment_token,
            ], false);

            $data['payment_url'] = $paymentUrl;
            $data['payment_amount'] = $stripe->depositAmount();
            $data['payment_currency'] = strtoupper($stripe->currency());
        }

        // Send notification emails (non-fatal: booking is already saved)
        $mailWarning = false;
        try {
            $emailService = app(EmailService::class);

            $adminRecipient = $emailService->adminRecipient('booking_admin');
            $bookingAdminOptions = [
                'subject' => 'New Booking Info',
                'reply_to' => [$data['email'], $data['name']],
            ];
            if (!empty($adminRecipient['cc'])) {
                $bookingAdminOptions['cc'] = $adminRecipient['cc'];
            }
            $emailService->send('booking_admin', $adminRecipient['to'], $data, $bookingAdminOptions);

            $emailService->send('booking_customer', $data['email'], $data, [
                'subject' => 'Appointment Request Sent for ' . env('SITE_TITLE', 'RB Hair & Beauty Lounge'),
            ]);
        } catch (\Exception $mailException) {
            $mailWarning = true;
            \Log::warning('Appointment saved but email notification failed: ' . $mailException->getMessage(), [
                'reservation_id' => $reservation->id ?? null,
                'email' => $data['email'] ?? null,
            ]);
        }

        if ($stripe->configured() && $reservation) {
            $paymentPath = route('appointment.payment', [
                'reservation' => $reservation->id,
                'token' => $reservation->payment_token,
            ], false);

            $paymentMessage = 'Your appointment request was received. Pay the ' . strtoupper($stripe->currency()) . ' ' . number_format($stripe->depositAmount(), 2) . ' deposit to secure your booking.';

            if ($mailWarning) {
                $paymentMessage .= ' We could not send the confirmation email right now, but your booking is saved.';
            }

            return Redirect::to(request()->getSchemeAndHttpHost() . $paymentPath)->with('message', $paymentMessage);
        }

        if ($mailWarning) {
            return Redirect::route('appointment')->with('message', 'Your appointment request was received. We could not send the confirmation email right now, but our team will contact you to confirm.');
        }

        return Redirect::route('appointment')->with('message', 'Success! Your appointment request was received. Please check your email (inbox/spam) for details.');
    
    } catch (\Exception $e) {
        // Log the exception and display a more user-friendly error message
        \Log::error('Error in sending mail: ' . $e->getMessage());
        return Redirect::route('appointment')->with('error', $e->getMessage());
    }
}

    public function getTime(Request $request)
    {
        $date = $request->get('date');
        $stylist_id = $request->get('stylist_id');
        $duration = (int) $request->get('duration', 0);

        if ($date === '' || $date === null) {
            return response()->json(['booked' => []]);
        }

        $query = Reservation::whereDate('booking_date', Carbon::parse($date)->format('Y-m-d'))
            ->where('status', 'active');

        if ($stylist_id !== '' && $stylist_id !== null) {
            $query->where('stylist_id', $stylist_id);
        }

        $booked = [];
        foreach ($query->get() as $md) {
            $start = strtotime((string) $md->booking_time);
            $end = strtotime((string) $md->booking_time_to);
            if (!$start) {
                continue;
            }
            if (!$end || $end <= $start) {
                $end = $start + 3600;
            }

            $span = $duration > 0 ? $duration : 0;
            for ($t = strtotime('00:00'); $t < strtotime('23:59'); $t += 1800) {
                $slotStart = $t;
                $slotEnd = $t + 1800 + ($span * 60);
                if ($slotStart < $end && $start < $slotEnd) {
                    $booked[] = date('h:i A', $t);
                }
            }
        }

        return response()->json(['booked' => array_values(array_unique($booked))]);
    }
public function searchBookingId(Request $request)
{
    $request->validate([
        'phone_no' => 'required|string|max:15'
    ]);

    $seo = Seo::where('slug', 'services')->firstOrFail();

    $data = [
        'model' => $seo,
        'meta_title' => $seo->seo_title ?? $seo->title,
        'meta_keywords' => $seo->seo_keywords,
        'meta_description' => $seo->seo_description,
        'bredcrumb' => "Appointment",
        'searched_book_id' => Clients::where('phone', $request->phone_no)->first(),
        'book_no' => $request->phone_no
    ];


    return view('front-end.service.old_client_appointment', $data);
}






    // NEWLY EDITED BY TEJENDRA FOR NEW CHANGE
    public function getTimeTo(Request $request)
    {
        $times=[];
        $newTime=0;
        foreach($request->service_id as $id){
            $service = Service::find($id);
            array_push($times, $service->time_to_perform);
        }
        
        $time = explode(' ', $request->time);
        $time = $time[0].$time[1];
        $time1 = strtotime($time);
        foreach($times as $time){
            $newTime = $newTime+$time;
        }
        $endTime = date("h:i A", strtotime($newTime.' minutes', $time1));
        return response()->json($endTime);
    }
}
