<?php

namespace App\Http\Controllers\FrontEnd\Career;

use App\Helpers\TreeHelper;
use App\Models\Model\SuperAdmin\Page\Page;
use App\Models\Model\SuperAdmin\Career\Career;
use App\Models\Model\SuperAdmin\Seo\Seo;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Input;
use Carbon\Carbon;
use App\Http\Requests\FrontEnd\Career\CareerRequest;
use App\Services\Email\EmailService;
use App\Models\Model\SuperAdmin\Career\CareerApplication;
use App\Models\Model\SuperAdmin\Email\EmailLog;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Redirect;

class CareerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data['career_bg'] = Page::where('slug','career-page-background-image')->first();
        
        $data['model'] = Seo::where('slug', 'careers')->first();
            $data['meta_title'] = $data['model']->seo_title ? $data['model']->seo_title : $data['model']->title;
            $data['meta_keywords'] = $data['model']->seo_keywords;
            $data['meta_description'] = $data['model']->seo_description;
    
        $data['bredcrumb']="Careers";

        $data['careers'] = Career::where('status', 'active')
            ->orderBy('deadline', 'desc')
            ->get();

        // $data['current_date'] = Carbon::now()->toDateTimeString();
        


        return view('front-end.career.index',$data);
    }

    public function getDetail($slug)
    {
        $data['career']=$career=Career::where('slug', $slug)
            ->where('status', 'active')
            ->firstOrFail();
        $data['career_bg'] = Page::where('slug','career-page-background-image')->first();
        $data['meta_title'] = $data['career']->seo_title ? $data['career']->seo_title : $data['career']->title;
        $data['meta_keywords'] = $data['career']->seo_keywords;
        $data['meta_description'] = $data['career']->seo_description;
        $data['bredcrumb']=  $data['career']->title;
        return view('front-end.career.single',$data);
    }
    
public function sendDetail(CareerRequest $request)
{
    $cvFile = $request->file('cv');
    $cvOriginalName = $cvFile ? $cvFile->getClientOriginalName() : null;
    $cvMime = $cvFile ? $cvFile->getMimeType() : null;

    // 1) Persist the CV first so the application is never lost.
    $cvStoredName = null;
    $cvStoredPath = null;
    if ($cvFile) {
        $baseName = \Illuminate\Support\Str::slug(pathinfo($cvOriginalName, PATHINFO_FILENAME)) ?: 'cv';
        $extension = strtolower($cvFile->getClientOriginalExtension());
        $cvStoredName = $baseName . '_' . time() . '.' . $extension;
        $directory = public_path('uploads/CareerApplications');
        if (!file_exists($directory)) {
            mkdir($directory, 0777, true);
        }
        $cvFile->move($directory, $cvStoredName);
        $cvStoredPath = $directory . '/' . $cvStoredName;
    }

    $data = [
        'name'    => $request->name,
        'from'    => $request->email,
        'address' => $request->address,
        'email'   => (function () {
            $account = app(\App\Services\Email\EmailService::class)->resolveAccount('career_application');
            if ($account && !empty($account->email_address)) {
                return $account->email_address;
            }
            $site = \App\Models\Model\SuperAdmin\SiteSetting\SiteSetting::find(1);

            return $site && !empty($site->email) ? $site->email : config('mail.from.address', 'info@rbhairlounge.com.au');
        })(),
        'phone'   => $request->phone,
        'cv'      => $cvOriginalName,
        'cvFile'  => $cvFile,
    ];

    // 2) Save the application before attempting email delivery.
    $application = null;
    try {
        $application = CareerApplication::create([
            'name' => $data['name'],
            'email' => $data['from'],
            'phone' => $data['phone'],
            'address' => $data['address'],
            'cv_path' => $cvStoredName,
            'cv_original_name' => $cvOriginalName,
            'ip_address' => $request->ip(),
            'user_agent' => \Illuminate\Support\Str::limit((string) $request->userAgent(), 500, ''),
            'email_status' => 'pending',
        ]);
    } catch (\Throwable $e) {
        \Log::warning('Career application could not be saved to database: ' . $e->getMessage(), [
            'email' => $data['from'],
        ]);
    }

    // 3) Notify the salon through the routed/active email account.
    //    A delivery failure (e.g. the provider suspended the .env mailbox
    //    with a 550) must never block or lose the application.
    $emailService = app(EmailService::class);
    $adminRecipient = $emailService->adminRecipient('career_application');
    $recipient = $adminRecipient['to'];

    try {
        $mailOptions = [
            'subject' => 'New Career Application - ' . $data['name'],
            'reply_to' => [$data['from'], $data['name']],
        ];
        if (!empty($adminRecipient['cc'])) {
            $mailOptions['cc'] = $adminRecipient['cc'];
        }
        if ($cvStoredPath) {
            $mailOptions['attachments'] = [['path' => $cvStoredPath, 'as' => $cvOriginalName, 'mime' => $cvMime]];
        }
        $emailLog = $emailService->send('career_application', $recipient, $data, $mailOptions);

        if ($application) {
            $application->update([
                'email_status' => ($emailLog && $emailLog->status === 'sent') ? 'sent' : 'skipped',
                'email_log_id' => $emailLog ? $emailLog->id : null,
            ]);
        }
    } catch (\Throwable $e) {
        \Log::warning('Career application saved but notification email failed: ' . $e->getMessage(), [
            'name' => $data['name'],
            'email' => $data['from'],
            'phone' => $data['phone'],
        ]);

        if ($application) {
            $failedLog = EmailLog::where('service_key', 'career_application')->latest('id')->first();
            $application->update([
                'email_status' => 'failed',
                'email_log_id' => $failedLog ? $failedLog->id : null,
            ]);
        }
    }

    return Redirect::back()->with('message', 'Thank you! Your application has been received successfully. Our team will review it and get back to you.');
}

    public function search()
    {
        $key=Input::get('search');
        $data['careers']=Career::where('status','active')->where ( 'title', 'LIKE', '%' . $key . '%' )->orWhere ( 'content', 'LIKE', '%' . $key . '%' )->paginate(3);
        $data['model'] = Seo::where('slug', 'careers')->first();
        if($data['model']) {
            $data['meta_title'] = $data['model']->seo_title ? $data['model']->seo_title : $data['model']->title;
            $data['meta_keywords'] = $data['model']->seo_keywords;
            $data['meta_description'] = $data['model']->seo_description;
        }
        $data['nav']=$nav=TreeHelper::getNav('careers');
        $search='yes';
        return view('front-end.blog.index',$data,compact('key','search'));
    }
}
