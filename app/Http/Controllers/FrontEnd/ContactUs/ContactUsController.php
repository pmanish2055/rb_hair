<?php

namespace App\Http\Controllers\FrontEnd\ContactUs;

use App\Helpers\TreeHelper;
use App\Http\Requests\FrontEnd\ContactUs\ContactUsRequest;
use App\Models\Model\SuperAdmin\Page\Page;
use App\Models\Model\SuperAdmin\Seo\Seo;
use App\Models\Service\SuperAdmin\SiteSetting\SiteSettingService;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Redirect;

class ContactUsController extends Controller
{
    protected $siteSetting;
    function __construct(SiteSettingService $siteSetting)
    {
        $this->siteSetting=$siteSetting;
    }

    public function index()
    {
        $siteSettings=$this->siteSetting->find(1);
        $data['model'] = Seo::where('slug', 'contact-us')->first();
        if($data['model']) {
            $data['meta_title'] = $data['model']->seo_title ? $data['model']->seo_title : $data['model']->title;
            $data['meta_keywords'] = $data['model']->seo_keywords;
            $data['meta_description'] = $data['model']->seo_description;
        }
        $data['nav']=$nav=TreeHelper::getNav('contact-us');

        $data['bredcrumb'] = "Contact";

        $data['models'] = Page::with(array(
                            'childs' => function($query) {
                                $query->orderBy('order', 'asc');
                            }
                        ))
                        ->where('status','active')
                        ->where('id', 3)->firstOrFail();

        return view('front-end.contact-us.index',compact('siteSettings'),$data);
    }
    public function mail(ContactUsRequest $request)
    {
        $data=array(
            'name'=>$request->name,
            'from'=>$request->email,
            'email'=>SITE_MAIL_EMAIL,
            'phone'=>$request->phone,
            'subject'=>$request->subject,
            'content'=>$request->message,
        );

        // Preserve every submission in the database first, so the message
        // is never lost even if email delivery fails.
        try {
            \App\Models\Model\SuperAdmin\Contact\ContactMessage::create([
                'name' => $data['name'],
                'email' => $data['from'],
                'phone' => $data['phone'],
                'subject' => $data['subject'],
                'message' => $data['content'],
                'ip_address' => $request->ip(),
                'user_agent' => \Illuminate\Support\Str::limit((string) $request->userAgent(), 500, ''),
            ]);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Contact message could not be saved to database: ' . $e->getMessage(), [
                'email' => $data['from'] ?? null,
            ]);
        }

        // Notify the salon via the routed email account (Email Settings).
        // Failures are recorded in Email Logs and must not block the user:
        // their message is already safely stored above.
        try {
            $contactEmailService = app(\App\Services\Email\EmailService::class);
            $contactRecipient = $contactEmailService->adminRecipient('contact_form');
            $contactOptions = [
                'subject' => 'Contact Message',
                'reply_to' => [$data['from'], $data['name']],
            ];
            if (!empty($contactRecipient['cc'])) {
                $contactOptions['cc'] = $contactRecipient['cc'];
            }
            $contactEmailService->send('contact_form', $contactRecipient['to'], $data, $contactOptions);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Contact form saved but email notification failed: ' . $e->getMessage(), [
                'email' => $data['from'] ?? null,
            ]);
        }

        return Redirect::back()->with('message', 'Thank you! Your message has been sent successfully. We will get back to you shortly.');
    }
}
