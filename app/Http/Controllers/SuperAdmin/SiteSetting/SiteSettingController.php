<?php

namespace App\Http\Controllers\SuperAdmin\SiteSetting;

use App\Http\Controllers\ImageController;
use App\Http\Requests\SuperAdmin\SiteSetting\SiteSettingRequest;
use App\Models\Service\SuperAdmin\SiteSetting\SiteSettingService;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Kamaln7\Toastr\Facades\Toastr;

class SiteSettingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    protected $siteSetting;
    protected $imageController;
    function __construct(SiteSettingService $siteSetting, ImageController $imageController)
    {
        $this->siteSetting=$siteSetting;
        $this->imageController=$imageController;
    }

    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $siteSetting=$this->siteSetting->find($id);
        return view('super-admin.site-setting.index',compact('siteSetting'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(SiteSettingRequest $request, $id)
    {
        $siteSettingInfo=$request->all();
        $folder_name='Settings';
        $siteSetting=$this->siteSetting->find($id);

        // Stripe settings are stored in the database (not .env).
        $siteSettingInfo['stripe_enabled'] = $request->input('stripe_enabled') === 'yes' ? 'yes' : 'no';
        $siteSettingInfo['stripe_mode'] = $request->input('stripe_mode') === 'live' ? 'live' : 'test';
        $siteSettingInfo['stripe_currency'] = strtolower(trim((string) $request->input('stripe_currency', 'aud')));
        $siteSettingInfo['stripe_deposit_amount'] = round((float) $request->input('stripe_deposit_amount', 0), 2);

        foreach (['stripe_publishable_key', 'stripe_description'] as $stripeField) {
            if (isset($siteSettingInfo[$stripeField])) {
                $siteSettingInfo[$stripeField] = trim((string) $siteSettingInfo[$stripeField]);
            }
        }

        $newSecret = trim((string) $request->input('stripe_secret_key'));
        if ($newSecret !== '') {
            $siteSettingInfo['stripe_secret_key'] = $newSecret;
        } elseif ($request->has('clear_stripe_secret')) {
            $siteSettingInfo['stripe_secret_key'] = null;
        } else {
            unset($siteSettingInfo['stripe_secret_key']);
        }

        $newWebhookSecret = trim((string) $request->input('stripe_webhook_secret'));
        if ($newWebhookSecret !== '') {
            $siteSettingInfo['stripe_webhook_secret'] = $newWebhookSecret;
        } elseif ($request->has('clear_stripe_webhook_secret')) {
            $siteSettingInfo['stripe_webhook_secret'] = null;
        } else {
            unset($siteSettingInfo['stripe_webhook_secret']);
        }
        if($request->file('image')==''){
            if($request->get('remove_image') || $request->get('delete_image')){
                $this->imageController->deleteImg($folder_name,$siteSetting->image);
                $siteSettingInfo['image'] = null;
            } else {
                $siteSettingInfo['image']=$siteSetting->image;
            }
        }
        else{
            $this->imageController->deleteImg($folder_name,$siteSetting->image);
            $ImgName=$this->imageController->saveImg($request,$folder_name,795,500);
            $siteSettingInfo['image']=$ImgName;
        }
        if($request->file('header_logo')==''){
            if($request->get('delete_image') || $request->get('remove_image')){
                $this->imageController->deleteImg($folder_name,$siteSetting->header_logo);
                $siteSettingInfo['header_logo'] = NULL;
            }else {
                $siteSettingInfo['header_logo'] = $siteSetting->header_logo;
            }
        }
        else{
            $this->imageController->deleteImg($folder_name,$siteSetting->header_logo);
            $ImgName=$this->imageController->saveFooterImg($request,$folder_name,1464,509);
            $siteSettingInfo['header_logo']=$ImgName;
        }
        if($request->file('brochure')==''){
            if($request->get('delete_img')){
                $this->imageController->deleteImg($folder_name,$siteSetting->brochure);
                $siteSettingInfo['brochure'] = NULL;
            }else {
                $siteSettingInfo['brochure'] = $siteSetting->brochure;
            }
        }
        else{
            $this->imageController->deleteImg($folder_name,$siteSetting->brochure);
            $ImgName=$this->imageController->saveBrochureImg($request,$folder_name,1218,2528);
            $siteSettingInfo['brochure']=$ImgName;
        }
        if($request->file('fav_icon')==''){
            if($request->get('delete_image_2')){
                $this->imageController->deleteImg($folder_name,$siteSetting->fav_icon);
                $siteSettingInfo['fav_icon'] = NULL;
            }else {
                $siteSettingInfo['fav_icon'] = $siteSetting->fav_icon;
            }
        }
        else{
            $this->imageController->deleteImg($folder_name,$siteSetting->fav_icon);
            $ImgName=$this->imageController->saveIsoImg($request,$folder_name,41,40);
            $siteSettingInfo['fav_icon']=$ImgName;
        }
        

        if($this->siteSetting->update($id, $siteSettingInfo)){
            Toastr::success('Site Setting updated successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('site-setting.edit',1);
        }else{
            Toastr::error('Problem in updating site setting', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('site-setting.edit',1);
        }
    }

    /**
     * Verify Stripe credentials (typed in the form, or the saved secret key)
     * against the real Stripe API without creating any charge.
     * The secret is never included in the response.
     */
    public function testStripeConnection(Request $request)
    {
        $saved = $this->siteSetting->find(1);
        $candidate = $saved ? clone $saved : new \App\Models\Model\SuperAdmin\SiteSetting\SiteSetting();
        $mode = $request->input('stripe_mode') === 'live' ? 'live' : 'test';
        $candidate->setAttribute('stripe_mode', $mode);

        $submittedSecret = trim((string) $request->input('stripe_secret_key', ''));
        $stripe = new \App\Services\Stripe\StripeService($candidate);
        $result = $stripe->testConnection($submittedSecret !== '' ? $submittedSecret : null);

        return response()->json($result);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
