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

    $data = [
        'name'       => $request->name,
        'from'       => $request->email,
        'address'    => $request->address,
        'email'      => config('mail.from.address', 'info@rbhairlounge.com.au'),
        'phone'      => $request->phone,
        'cv'         => $cvFile ? $cvFile->getClientOriginalName() : null,
        'cvFile'     => $cvFile,
    ];

    try {
        Mail::send('emails.career-mail', $data, function ($message) use ($data) {
            $message->from(config('mail.from.address', 'info@rbhairlounge.com.au'), config('mail.from.name', 'RB Hair & Beauty Lounge'));
            $message->replyTo($data['from'], $data['name']);
            $message->to($data['email']);
            $message->cc(['tpasu07@gmail.com']);
            $message->subject('New Career Application - ' . $data['name']);

            if (!empty($data['cvFile'])) {
                $message->attach($data['cvFile']->getRealPath(), [
                    'as'   => $data['cvFile']->getClientOriginalName(),
                    'mime' => $data['cvFile']->getMimeType(),
                ]);
            }
        });
    } catch (\Throwable $e) {
        \Log::error('Career form mail failed: ' . $e->getMessage(), [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
        ]);

        return Redirect::back()
            ->withInput()
            ->with('error', 'Your application could not be sent right now. Please email your CV to info@rbhairlounge.com.au or call us directly.');
    }

    return Redirect::back()->with('message', 'Your application has been sent successfully. Thank you!');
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
