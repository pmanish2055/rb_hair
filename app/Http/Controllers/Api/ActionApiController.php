<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\ImageController;
use App\Models\Service\SuperAdmin\Clients\ClientsService;
use App\Models\Service\SuperAdmin\Product\ProductService;
use App\Models\Service\SuperAdmin\Albums\AlbumsService;
use App\Models\Service\SuperAdmin\Banner\BannerService;
use App\Models\Service\SuperAdmin\Career\CareerCategoryService;
use App\Models\Service\SuperAdmin\Career\CareerService;
use App\Models\Service\SuperAdmin\Gallery\GalleryService;
use App\Models\Service\SuperAdmin\Menu\NavService;
use App\Models\Service\SuperAdmin\Page\PageService;
use App\Models\Service\SuperAdmin\Reservation\ReservationService;
use App\Models\Service\SuperAdmin\Seo\SeoService;
use App\Models\Service\SuperAdmin\Subscriber\SubscriberService;
use App\Models\Service\SuperAdmin\Team\TeamService;
use App\Models\Service\SuperAdmin\Testimonial\TestimonialService;
use App\Models\Service\SuperAdmin\Service\CategoryGalleryService;
use App\Models\Service\SuperAdmin\Service\ServiceCategoryService;
use App\Models\Service\SuperAdmin\Service\ServiceService;
use App\Models\Service\SuperAdmin\User\UserService;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ActionApiController extends Controller
{
    protected $banner;
    protected $career;
    protected $service;
    protected $team;
    protected $testimonial;
    protected $user;
    protected $subscriber;
    protected $imageController;
    protected $nav;
    protected $page;
    protected $careerCategory;
    protected $seo;
    protected $serviceCategory;
    protected $albums;
    protected $gallery;
    protected $reservation;
    protected $product;
    protected $clients;
    protected $categoryGallery;
    function __construct(BannerService $banner, CareerService $career, TeamService $team, TestimonialService $testimonial, UserService $user, SubscriberService $subscriber, ImageController $imageController, NavService $nav, PageService $page, CareerCategoryService $careerCategory, SeoService $seo, ServiceService $service, ServiceCategoryService $serviceCategory, AlbumsService $albums, GalleryService $gallery, ReservationService $reservation, ProductService $product, CategoryGalleryService $categoryGallery, ClientsService $clients)
    {
        $this->banner=$banner;
        $this->career=$career;
        $this->team=$team;
        $this->testimonial=$testimonial;
        $this->user=$user;
        $this->subscriber=$subscriber;
        $this->imageController=$imageController;
        $this->nav=$nav;
        $this->page=$page;
        $this->careerCategory=$careerCategory;
        $this->seo=$seo;
        $this->service=$service;
        $this->serviceCategory=$serviceCategory;
        $this->albums=$albums;
        $this->gallery=$gallery;
        $this->reservation=$reservation;
        $this->product=$product;
        $this->clients=$clients;
        $this->categoryGallery=$categoryGallery;
    }
    public function updateStatus(Request $request)
    {
        $name=$request->get('name');
        if($request->get('status')=='1'){
            return $this->$name->updateStatus($request->get('id'),$request->get('status'));
        }
        if($request->get('status')=='0'){
            return $this->$name->updateStatus($request->get('id'),$request->get('status'));
        }
    }
    public function deletePost(Request $request)
    {
        $name=$request->get('name');
        foreach ($request->get('id') as $id){
            $info=$this->$name->find($id);
            $this->imageController->deleteImg(ucfirst($request->get('name')),$info->image);
        }
        return $this->$name->deletePost($request->get('id'));
    }
}
