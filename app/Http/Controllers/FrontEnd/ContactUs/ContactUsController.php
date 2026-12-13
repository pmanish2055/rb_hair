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
            'content'=>$request->message,
        );
        app(\App\Services\Email\EmailService::class)->send('contact_form', $data['email'], $data, [
            'subject' => 'Contact Message',
            'cc' => ['rbhairlounge@gmail.com'],
            'reply_to' => [$data['from'], $data['name']],
        ]);
        return Redirect::back()->with('message', 'Your Messages submitted successfully. Thank you !');
    }
}
