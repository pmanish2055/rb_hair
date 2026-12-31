<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

//Auth::routes();

Route::get('/clear', function() {
    $token = env('CLEAR_CACHE_TOKEN');
    $isLocal = in_array(request()->ip(), ['127.0.0.1', '::1'], true);

    if (!$isLocal && (!$token || !hash_equals($token, (string) request('token', '')))) {
        abort(403);
    }

   Artisan::call('cache:clear');
   Artisan::call('config:clear');
   Artisan::call('config:cache');
   Artisan::call('view:clear');

   return "Cleared!";

});

Route::group(['prefix' => 'system'], function ($router) {
    $router->get('login', 'Auth\SuperAdminLoginController@showLoginForm')->name('superadmin.login');
    $router->post('login', 'Auth\SuperAdminLoginController@login');
    $router->get('logout', 'Auth\SuperAdminLoginController@logout')->name('superadmin.logout');

});
Route::group(['middleware' => 'superadmin', 'prefix' => 'super-admin'], function ($router) {

    // MAIN PAGE ROUTE IN DASHBOARD
    $router->get('/main', 'SuperAdmin\Dashboard\DashboardController@main')->name('superadmin.main');

    //WEBSITE DASHBOARD ROUTE
    $router->get('/dashboard', 'SuperAdmin\Dashboard\DashboardController@index')->name('superadmin.dashboard');
    //GLOBAL ADMIN SEARCH
    $router->get('search', ['uses' => 'SuperAdmin\Search\SearchController@index'])->name('superadmin.search')->middleware('permission:dashboard.view');
    /*User Routes*/
    $router->get('user', ['uses' => 'SuperAdmin\User\UserController@index'])->name('user.index')->middleware('permission:users.manage');
    $router->get('user/create', ['uses' => 'SuperAdmin\User\UserController@create'])->name('user.create')->middleware('permission:users.manage');
    $router->post('user/store', ['uses' => 'SuperAdmin\User\UserController@store'])->name('user.store')->middleware('permission:users.manage');
    $router->get('user/{id}/edit', ['uses' => 'SuperAdmin\User\UserController@edit'])->name('user.edit')->middleware('permission:users.manage');
    $router->post('user/{id}/update', ['uses' => 'SuperAdmin\User\UserController@update'])->name('user.update')->middleware('permission:users.manage');
    $router->get('user/{id}/destroy', ['uses' => 'SuperAdmin\User\UserController@destroy'])->name('user.destroy')->middleware('permission:users.manage');
    $router->get('user/search', ['uses' => 'SuperAdmin\User\UserController@search'])->name('user.search')->middleware('permission:users.manage');
    /*Change Password Routes*/
    $router->get('user/change-password', ['uses' => 'SuperAdmin\User\UserController@updateCredentialForm'])->name('user.change-password-form')->middleware('permission:users.manage');
    $router->post('user/change-password', ['uses' => 'SuperAdmin\User\UserController@updateCredential'])->name('user.change-password')->middleware('permission:users.manage');

    /*Role & Permission Routes*/
    $router->get('roles', ['uses' => 'SuperAdmin\Role\RoleController@index'])->name('role.index')->middleware('permission:roles.manage');
    $router->get('roles/create', ['uses' => 'SuperAdmin\Role\RoleController@create'])->name('role.create')->middleware('permission:roles.manage');
    $router->post('roles/store', ['uses' => 'SuperAdmin\Role\RoleController@store'])->name('role.store')->middleware('permission:roles.manage');
    $router->get('roles/{id}/edit', ['uses' => 'SuperAdmin\Role\RoleController@edit'])->name('role.edit')->middleware('permission:roles.manage');
    $router->post('roles/{id}/update', ['uses' => 'SuperAdmin\Role\RoleController@update'])->name('role.update')->middleware('permission:roles.manage');
    $router->get('roles/{id}/destroy', ['uses' => 'SuperAdmin\Role\RoleController@destroy'])->name('role.destroy')->middleware('permission:roles.manage');
    /*Banner Routes*/
    $router->get('banner', ['uses' => 'SuperAdmin\Banner\BannerController@index'])->name('banner.index')->middleware('permission:hero.manage');
    $router->get('banner/create', ['uses' => 'SuperAdmin\Banner\BannerController@create'])->name('banner.create')->middleware('permission:hero.manage');
    $router->post('banner/store', ['uses' => 'SuperAdmin\Banner\BannerController@store'])->name('banner.store')->middleware('permission:hero.manage');
    $router->get('banner/{id}/edit', ['uses' => 'SuperAdmin\Banner\BannerController@edit'])->name('banner.edit')->middleware('permission:hero.manage');
    $router->post('banner/{id}/update', ['uses' => 'SuperAdmin\Banner\BannerController@update'])->name('banner.update')->middleware('permission:hero.manage');
    $router->post('banner/{id}/duplicate', ['uses' => 'SuperAdmin\Banner\BannerController@duplicate'])->name('banner.duplicate')->middleware('permission:hero.manage');
    $router->post('banner/{id}/toggle-status', ['uses' => 'SuperAdmin\Banner\BannerController@toggleStatus'])->name('banner.toggle-status')->middleware('permission:hero.manage');
    $router->get('banner/{id}/destroy', ['uses' => 'SuperAdmin\Banner\BannerController@destroy'])->name('banner.destroy')->middleware('permission:hero.manage');
    $router->get('banner/search', ['uses' => 'SuperAdmin\Banner\BannerController@search'])->name('banner.search')->middleware('permission:hero.manage');

    /*Video Routes*/
    $router->get('video', ['uses' => 'SuperAdmin\Video\VideoController@index'])->name('video.index')->middleware('permission:videos.manage');
    $router->get('video/create', ['uses' => 'SuperAdmin\Video\VideoController@create'])->name('video.create')->middleware('permission:videos.manage');
    $router->post('video/store', ['uses' => 'SuperAdmin\Video\VideoController@store'])->name('video.store')->middleware('permission:videos.manage');
    $router->get('video/{id}/edit', ['uses' => 'SuperAdmin\Video\VideoController@edit'])->name('video.edit')->middleware('permission:videos.manage');
    $router->post('video/{id}/update', ['uses' => 'SuperAdmin\Video\VideoController@update'])->name('video.update')->middleware('permission:videos.manage');
    $router->get('video/{id}/destroy', ['uses' => 'SuperAdmin\Video\VideoController@destroy'])->name('video.destroy')->middleware('permission:videos.manage');
    $router->get('video/search', ['uses' => 'SuperAdmin\Video\VideoController@search'])->name('video.search')->middleware('permission:videos.manage');

    /*Notice Routes*/
    $router->get('notice', ['uses' => 'SuperAdmin\Notice\NoticeController@index'])->name('notice.index')->middleware('permission:banners.manage');
    $router->get('notice/create', ['uses' => 'SuperAdmin\Notice\NoticeController@create'])->name('notice.create')->middleware('permission:banners.manage');
    $router->post('notice/store', ['uses' => 'SuperAdmin\Notice\NoticeController@store'])->name('notice.store')->middleware('permission:banners.manage');
    $router->get('notice/{id}/edit', ['uses' => 'SuperAdmin\Notice\NoticeController@edit'])->name('notice.edit')->middleware('permission:banners.manage');
    $router->post('notice/{id}/update', ['uses' => 'SuperAdmin\Notice\NoticeController@update'])->name('notice.update')->middleware('permission:banners.manage');
    $router->get('notice/{id}/destroy', ['uses' => 'SuperAdmin\Notice\NoticeController@destroy'])->name('notice.destroy')->middleware('permission:banners.manage');

    /*Section Banner Routes*/
    $router->get('section-banner', ['uses' => 'SuperAdmin\Banner\SectionBannerController@index'])->name('section-banner.index')->middleware('permission:banners.manage');
    $router->get('section-banner/create', ['uses' => 'SuperAdmin\Banner\SectionBannerController@create'])->name('section-banner.create')->middleware('permission:banners.manage');
    $router->post('section-banner/store', ['uses' => 'SuperAdmin\Banner\SectionBannerController@store'])->name('section-banner.store')->middleware('permission:banners.manage');
    $router->get('section-banner/{id}/edit', ['uses' => 'SuperAdmin\Banner\SectionBannerController@edit'])->name('section-banner.edit')->middleware('permission:banners.manage');
    $router->post('section-banner/{id}/update', ['uses' => 'SuperAdmin\Banner\SectionBannerController@update'])->name('section-banner.update')->middleware('permission:banners.manage');
    /*Homepage Sections (Homepage Management)*/
    $router->get('homepage-sections', ['uses' => 'SuperAdmin\HomepageSectionController@index'])->name('homepage-section.index')->middleware('permission:banners.manage');
    $router->get('homepage-sections/{id}/edit', ['uses' => 'SuperAdmin\HomepageSectionController@edit'])->name('homepage-section.edit')->middleware('permission:banners.manage');
    $router->post('homepage-sections/{id}/update', ['uses' => 'SuperAdmin\HomepageSectionController@update'])->name('homepage-section.update')->middleware('permission:banners.manage');
    /*Media Library*/
    $router->get('media-library', ['uses' => 'SuperAdmin\MediaLibraryController@index'])->name('media-library.index')->middleware('permission:banners.manage');
    $router->post('media-library/delete', ['uses' => 'SuperAdmin\MediaLibraryController@destroy'])->name('media-library.destroy')->middleware('permission:banners.manage');
    /*Immediate media removal from previews (× button); guarded per-record in AdminMediaRemoveController*/
    $router->post('media/remove', ['uses' => 'SuperAdmin\AdminMediaRemoveController@remove'])->name('media.remove');
    $router->get('section-banner/{id}/destroy', ['uses' => 'SuperAdmin\Banner\SectionBannerController@destroy'])->name('section-banner.destroy')->middleware('permission:banners.manage');
    $router->get('section-banner/search', ['uses' => 'SuperAdmin\Banner\SectionBannerController@search'])->name('section-banner.search')->middleware('permission:banners.manage');

    /*Email Settings Routes*/
    $router->get('email-accounts', ['uses' => 'SuperAdmin\Email\EmailAccountController@index'])->name('email-account.index')->middleware('permission:email.manage');
    $router->get('email-accounts/create', ['uses' => 'SuperAdmin\Email\EmailAccountController@create'])->name('email-account.create')->middleware('permission:email.manage');
    $router->post('email-accounts/store', ['uses' => 'SuperAdmin\Email\EmailAccountController@store'])->name('email-account.store')->middleware('permission:email.manage');
    $router->get('email-accounts/{id}/edit', ['uses' => 'SuperAdmin\Email\EmailAccountController@edit'])->name('email-account.edit')->middleware('permission:email.manage');
    $router->post('email-accounts/{id}/update', ['uses' => 'SuperAdmin\Email\EmailAccountController@update'])->name('email-account.update')->middleware('permission:email.manage');
    $router->get('email-accounts/{id}/destroy', ['uses' => 'SuperAdmin\Email\EmailAccountController@destroy'])->name('email-account.destroy')->middleware('permission:email.manage');
    $router->post('email-accounts/{id}/test', ['uses' => 'SuperAdmin\Email\EmailAccountController@test'])->name('email-account.test')->middleware('permission:email.manage');
    $router->get('email-accounts/search', ['uses' => 'SuperAdmin\Email\EmailAccountController@search'])->name('email-account.search')->middleware('permission:email.manage');
    $router->get('email-routing', ['uses' => 'SuperAdmin\Email\EmailRoutingController@index'])->name('email-routing.index')->middleware('permission:email.manage');
    $router->post('email-routing/update', ['uses' => 'SuperAdmin\Email\EmailRoutingController@update'])->name('email-routing.update')->middleware('permission:email.manage');
    $router->get('email-templates', ['uses' => 'SuperAdmin\Email\EmailTemplateController@index'])->name('email-template.index')->middleware('permission:email.manage');
    $router->get('email-templates/create', ['uses' => 'SuperAdmin\Email\EmailTemplateController@create'])->name('email-template.create')->middleware('permission:email.manage');
    $router->post('email-templates/store', ['uses' => 'SuperAdmin\Email\EmailTemplateController@store'])->name('email-template.store')->middleware('permission:email.manage');
    $router->get('email-templates/{id}/edit', ['uses' => 'SuperAdmin\Email\EmailTemplateController@edit'])->name('email-template.edit')->middleware('permission:email.manage');
    $router->post('email-templates/{id}/update', ['uses' => 'SuperAdmin\Email\EmailTemplateController@update'])->name('email-template.update')->middleware('permission:email.manage');
    $router->get('email-templates/{id}/destroy', ['uses' => 'SuperAdmin\Email\EmailTemplateController@destroy'])->name('email-template.destroy')->middleware('permission:email.manage');
    $router->get('email-templates/search', ['uses' => 'SuperAdmin\Email\EmailTemplateController@search'])->name('email-template.search')->middleware('permission:email.manage');
    $router->get('email-logs', ['uses' => 'SuperAdmin\Email\EmailLogController@index'])->name('email-log.index')->middleware('permission:email.manage');
    $router->post('email-logs/{id}/retry', ['uses' => 'SuperAdmin\Email\EmailLogController@retry'])->name('email-log.retry')->middleware('permission:email.manage');
    
    /*Map*/
    // $router->get('map', ['uses' => 'SuperAdmin\MapController@showMap'])->name('map.show'); // disabled: MapController missing

    /*Team Routes*/
    $router->get('team', ['uses' => 'SuperAdmin\Team\TeamController@index'])->name('team.index')->middleware('permission:team.manage');
    $router->get('team/create', ['uses' => 'SuperAdmin\Team\TeamController@create'])->name('team.create')->middleware('permission:team.manage');
    $router->post('team/store', ['uses' => 'SuperAdmin\Team\TeamController@store'])->name('team.store')->middleware('permission:team.manage');
    $router->get('team/{id}/edit', ['uses' => 'SuperAdmin\Team\TeamController@edit'])->name('team.edit')->middleware('permission:team.manage');
    $router->post('team/{id}/update', ['uses' => 'SuperAdmin\Team\TeamController@update'])->name('team.update')->middleware('permission:team.manage');
    $router->get('team/{id}/destroy', ['uses' => 'SuperAdmin\Team\TeamController@destroy'])->name('team.destroy')->middleware('permission:team.manage');
    $router->get('team/search', ['uses' => 'SuperAdmin\Team\TeamController@search'])->name('team.search')->middleware('permission:team.manage');
    /*Blog Category Routes*/
    $router->get('blog-cat', ['uses' => 'SuperAdmin\Blog\BlogCategoryController@index'])->name('blog-cat.index');
    $router->post('blog-cat/store', ['uses' => 'SuperAdmin\Blog\BlogCategoryController@store'])->name('blog-cat.store');
    $router->post('blog-cat/{id}/update', ['uses' => 'SuperAdmin\Blog\BlogCategoryController@update'])->name('blog-cat.update');
    $router->get('blog-cat/{id}/destroy', ['uses' => 'SuperAdmin\Blog\BlogCategoryController@destroy'])->name('blog-cat.destroy');
    $router->get('blog-cat/search', ['uses' => 'SuperAdmin\Blog\BlogCategoryController@search'])->name('blog-cat.search');
    /*Blog Routes*/
    $router->get('blog', ['uses' => 'SuperAdmin\Blog\BlogController@index'])->name('blog.index');
    $router->get('blog/create', ['uses' => 'SuperAdmin\Blog\BlogController@create'])->name('blog.create');
    $router->post('blog/store', ['uses' => 'SuperAdmin\Blog\BlogController@store'])->name('blog.store');
    $router->get('blog/{id}/edit', ['uses' => 'SuperAdmin\Blog\BlogController@edit'])->name('blog.edit');
    $router->post('blog/{id}/update', ['uses' => 'SuperAdmin\Blog\BlogController@update'])->name('blog.update');
    $router->get('blog/{id}/destroy', ['uses' => 'SuperAdmin\Blog\BlogController@destroy'])->name('blog.destroy');
    $router->get('blog/search', ['uses' => 'SuperAdmin\Blog\BlogController@search'])->name('blog.search');   /*Career Category Routes*/
    $router->get('career-cat', ['uses' => 'SuperAdmin\Career\CareerCategoryController@index'])->name('career-cat.index')->middleware('permission:careers.manage');
    $router->post('career-cat/store', ['uses' => 'SuperAdmin\Career\CareerCategoryController@store'])->name('career-cat.store')->middleware('permission:careers.manage');
    $router->post('career-cat/{id}/update', ['uses' => 'SuperAdmin\Career\CareerCategoryController@update'])->name('career-cat.update')->middleware('permission:careers.manage');
    $router->get('career-cat/{id}/destroy', ['uses' => 'SuperAdmin\Career\CareerCategoryController@destroy'])->name('career-cat.destroy')->middleware('permission:careers.manage');
    $router->get('career-cat/search', ['uses' => 'SuperAdmin\Career\CareerCategoryController@search'])->name('career-cat.search')->middleware('permission:careers.manage');
    /*Career Routes*/
    $router->get('career', ['uses' => 'SuperAdmin\Career\CareerController@index'])->name('career.index')->middleware('permission:careers.manage');
    $router->get('career/create', ['uses' => 'SuperAdmin\Career\CareerController@create'])->name('career.create')->middleware('permission:careers.manage');
    $router->post('career/store', ['uses' => 'SuperAdmin\Career\CareerController@store'])->name('career.store')->middleware('permission:careers.manage');
    $router->get('career/{id}/edit', ['uses' => 'SuperAdmin\Career\CareerController@edit'])->name('career.edit')->middleware('permission:careers.manage');
    $router->post('career/{id}/update', ['uses' => 'SuperAdmin\Career\CareerController@update'])->name('career.update')->middleware('permission:careers.manage');
    $router->get('career/{id}/destroy', ['uses' => 'SuperAdmin\Career\CareerController@destroy'])->name('career.destroy')->middleware('permission:careers.manage');
    $router->get('career/search', ['uses' => 'SuperAdmin\Career\CareerController@search'])->name('career.search')->middleware('permission:careers.manage');
    $router->get('career-applications', ['uses' => 'SuperAdmin\Career\CareerApplicationController@index'])->name('career-applications.index')->middleware('permission:careers.manage');
    $router->post('career-applications/{id}/retry', ['uses' => 'SuperAdmin\Career\CareerApplicationController@retry'])->name('career-applications.retry')->middleware('permission:careers.manage');
    /*Testimonial Routes*/
    $router->get('testimonial', ['uses' => 'SuperAdmin\Testimonial\TestimonialController@index'])->name('testimonial.index')->middleware('permission:testimonials.manage');
    $router->get('testimonial/create', ['uses' => 'SuperAdmin\Testimonial\TestimonialController@create'])->name('testimonial.create')->middleware('permission:testimonials.manage');
    $router->post('testimonial/store', ['uses' => 'SuperAdmin\Testimonial\TestimonialController@store'])->name('testimonial.store')->middleware('permission:testimonials.manage');
    $router->get('testimonial/{id}/edit', ['uses' => 'SuperAdmin\Testimonial\TestimonialController@edit'])->name('testimonial.edit')->middleware('permission:testimonials.manage');
    $router->post('testimonial/{id}/update', ['uses' => 'SuperAdmin\Testimonial\TestimonialController@update'])->name('testimonial.update')->middleware('permission:testimonials.manage');
    $router->get('testimonial/{id}/destroy', ['uses' => 'SuperAdmin\Testimonial\TestimonialController@destroy'])->name('testimonial.destroy')->middleware('permission:testimonials.manage');
    $router->get('testimonial/search', ['uses' => 'SuperAdmin\Testimonial\TestimonialController@search'])->name('testimonial.search')->middleware('permission:testimonials.manage');
    
     /*Product Categories Routes*/
    $router->get('product-category', ['uses' => 'SuperAdmin\Product\ProductCategoryController@index'])->name('product-category.index')->middleware('permission:products.manage');
    $router->get('product-category/parent/{id}',['uses' => 'SuperAdmin\Product\ProductCategoryController@parent'])->name('product-category.parent.index')->middleware('permission:products.manage');
    $router->get('product-category/create/{id?}', ['uses' => 'SuperAdmin\Product\ProductCategoryController@create'])->name('product-category.create')->middleware('permission:products.manage');
    $router->post('product-category/store', ['uses' => 'SuperAdmin\Product\ProductCategoryController@store'])->name('product-category.store')->middleware('permission:products.manage');
    $router->get('product-category/{id}/edit', ['uses' => 'SuperAdmin\Product\ProductCategoryController@edit'])->name('product-category.edit')->middleware('permission:products.manage');
    $router->post('product-category/{id}/update', ['uses' => 'SuperAdmin\Product\ProductCategoryController@update'])->name('product-category.update')->middleware('permission:products.manage');
    $router->get('product-category/{id}/destroy', ['uses' => 'SuperAdmin\Product\ProductCategoryController@destroy'])->name('product-category.destroy')->middleware('permission:products.manage');
    $router->get('product-category/search', ['uses' => 'SuperAdmin\Product\ProductCategoryController@search'])->name('product-category.search')->middleware('permission:products.manage');
    $router->get('productByCategory/{id}', ['uses' => 'SuperAdmin\Product\ProductController@productByCategory'])->name('product-by-category')->middleware('permission:products.manage');
    $router->get('productByDestination/{id}', ['uses' => 'SuperAdmin\Product\ProductController@productByDestination'])->name('product-by-destination')->middleware('permission:products.manage');
    /*Product Category Gallery Routes*/
    $router->get('category-gallery/{id}', ['uses' => 'SuperAdmin\Product\CategoryGalleryController@index'])->name('category-gallery.index')->middleware('permission:products.manage');
    $router->get('category-gallery/create/{id}', ['uses' => 'SuperAdmin\Product\CategoryGalleryController@create'])->name('category-gallery.create')->middleware('permission:products.manage');
    $router->post('category-gallery/store', ['uses' => 'SuperAdmin\Product\CategoryGalleryController@store'])->name('category-gallery.store')->middleware('permission:products.manage');
    $router->get('category-gallery/edit/{id}/{album_id}', ['uses' => 'SuperAdmin\Product\CategoryGalleryController@edit'])->name('category-gallery.edit')->middleware('permission:products.manage');
    $router->post('category-gallery/{id}/update', ['uses' => 'SuperAdmin\Product\CategoryGalleryController@update'])->name('category-gallery.update')->middleware('permission:products.manage');
    $router->get('category-gallery/{id}/destroy', ['uses' => 'SuperAdmin\Product\CategoryGalleryController@destroy'])->name('category-gallery.destroy')->middleware('permission:products.manage');
    $router->get('category-gallery/search', ['uses' => 'SuperAdmin\Product\CategoryGalleryController@search'])->name('category-gallery.search')->middleware('permission:products.manage');
    /*Product Routes*/
    $router->get('product', ['uses' => 'SuperAdmin\Product\ProductController@index'])->name('product.index')->middleware('permission:products.manage');
    $router->get('product/create', ['uses' => 'SuperAdmin\Product\ProductController@create'])->name('product.create')->middleware('permission:products.manage');
    $router->post('product/store', ['uses' => 'SuperAdmin\Product\ProductController@store'])->name('product.store')->middleware('permission:products.manage');
$router->get('product/{id}/edit', ['uses' => 'SuperAdmin\Product\ProductController@edit'])->name('product.edit')->middleware('permission:products.manage');
    $router->post('product/{id}/update', ['uses' => 'SuperAdmin\Product\ProductController@update'])->name('product.update')->middleware('permission:products.manage');
    $router->get('product/{id}/destroy', ['uses' => 'SuperAdmin\Product\ProductController@destroy'])->name('product.destroy')->middleware('permission:products.manage');
    $router->get('product/search', ['uses' => 'SuperAdmin\Product\ProductController@search'])->name('product.search')->middleware('permission:products.manage');

    /*Subscriber Routes*/
    $router->get('subscriber', ['uses' => 'SuperAdmin\Subscriber\SubscriberController@index'])->name('subscriber.index')->middleware('permission:subscribers.manage');
    $router->get('subscriber{id}/destroy', ['uses' => 'SuperAdmin\Subscriber\SubscriberController@destroy'])->name('subscriber.destroy')->middleware('permission:subscribers.manage');
    $router->post('subscriber/mail-form', ['uses' => 'SuperAdmin\Subscriber\SubscriberController@subscriberMail'])->name('subscriber.mail')->middleware('permission:subscribers.manage');
    $router->post('subscriber/mail-send', ['uses' => 'SuperAdmin\Subscriber\SubscriberController@subscriberMailSend'])->name('subscriber.mail-send')->middleware('permission:subscribers.manage');
    $router->get('subscriber/search', ['uses' => 'SuperAdmin\Subscriber\SubscriberController@search'])->name('subscriber.search')->middleware('permission:subscribers.manage');
    /*News $ Events Routes*/
    // disabled: NewsController missing
    // $router->get('news', ['uses' => 'SuperAdmin\News\NewsController@index'])->name('news.index');
    // $router->get('news/create', ['uses' => 'SuperAdmin\News\NewsController@create'])->name('news.create');
    // $router->post('news/store', ['uses' => 'SuperAdmin\News\NewsController@store'])->name('news.store');
    // $router->get('news/{id}/edit', ['uses' => 'SuperAdmin\News\NewsController@edit'])->name('news.edit');
    // $router->post('news/{id}/update', ['uses' => 'SuperAdmin\News\NewsController@update'])->name('news.update');
    // $router->get('news/{id}/destroy', ['uses' => 'SuperAdmin\News\NewsController@destroy'])->name('news.destroy');
    // $router->get('news/search', ['uses' => 'SuperAdmin\News\NewsController@search'])->name('news.search');
    /* Menu */
    $router->get('nav', ['uses' => 'SuperAdmin\Menu\NavController@index'])->name('nav.index')->middleware('permission:menus.manage');
    $router->get('nav/parent/{id}',['uses' => 'SuperAdmin\Menu\NavController@parent'])->name('nav.parent.index')->middleware('permission:menus.manage');
    $router->get('nav/create/{id?}', ['uses' => 'SuperAdmin\Menu\NavController@create'])->name('nav.create')->middleware('permission:menus.manage');
    $router->post('nav/store', ['uses' => 'SuperAdmin\Menu\NavController@store'])->name('nav.store')->middleware('permission:menus.manage');
    $router->get('nav/{id}/edit', ['uses' => 'SuperAdmin\Menu\NavController@edit'])->name('nav.edit')->middleware('permission:menus.manage');
    $router->post('nav/{id}/update', ['uses' => 'SuperAdmin\Menu\NavController@update'])->name('nav.update')->middleware('permission:menus.manage');
    $router->get('nav/{id}/destroy', ['uses' => 'SuperAdmin\Menu\NavController@destroy'])->name('nav.destroy')->middleware('permission:menus.manage');
    $router->get('nav/search', ['uses' => 'SuperAdmin\Menu\NavController@search'])->name('nav.search')->middleware('permission:menus.manage');
    $router->post('nav/change-type-create', ['uses' => 'SuperAdmin\Menu\NavController@ChangeTypeCreate'])->name('nav.change-type-create')->middleware('permission:menus.manage');
    $router->post('nav/change-type-update', ['uses' => 'SuperAdmin\Menu\NavController@ChangeTypeUpdate'])->name('nav.change-type-update')->middleware('permission:menus.manage');
    /*Page Routes*/
    $router->get('page', ['uses' => 'SuperAdmin\Page\PageController@index'])->name('page.index');
    $router->get('page/parent/{id}',['uses' => 'SuperAdmin\Page\PageController@parent'])->name('page.parent.index');
    $router->get('page/create/{id?}', ['uses' => 'SuperAdmin\Page\PageController@create'])->name('page.create');
    $router->post('page/store', ['uses' => 'SuperAdmin\Page\PageController@store'])->name('page.store');
    $router->get('page/{id}/edit', ['uses' => 'SuperAdmin\Page\PageController@edit'])->name('page.edit');
    $router->post('page/{id}/update', ['uses' => 'SuperAdmin\Page\PageController@update'])->name('page.update');
    $router->get('page/{id}/destroy', ['uses' => 'SuperAdmin\Page\PageController@destroy'])->name('page.destroy');
    $router->get('page/search', ['uses' => 'SuperAdmin\Page\PageController@search'])->name('page.search');
    /*Site Settings Routes*/
    $router->get('site-setting/{id}/edit', ['uses' => 'SuperAdmin\SiteSetting\SiteSettingController@edit'])->name('site-setting.edit')->middleware('permission:settings.manage');
    $router->post('site-setting/{id}/update', ['uses' => 'SuperAdmin\SiteSetting\SiteSettingController@update'])->name('site-setting.update')->middleware('permission:settings.manage');
    $router->post('site-setting/stripe/test-connection', ['uses' => 'SuperAdmin\SiteSetting\SiteSettingController@testStripeConnection'])->name('site-setting.stripe.test')->middleware('permission:settings.manage');

    $router->get('phorest-setting', ['uses' => 'SuperAdmin\Phorest\PhorestSettingController@edit'])->name('phorest-setting.edit')->middleware('permission:settings.manage');
    $router->post('phorest-setting', ['uses' => 'SuperAdmin\Phorest\PhorestSettingController@update'])->name('phorest-setting.update')->middleware('permission:settings.manage');
    $router->get('phorest-setting/test', ['uses' => 'SuperAdmin\Phorest\PhorestSettingController@test'])->name('phorest-setting.test')->middleware('permission:settings.manage');
    $router->get('phorest-setting/test-json', ['uses' => 'SuperAdmin\Phorest\PhorestSettingController@testJson'])->name('phorest-setting.test-json')->middleware('permission:settings.manage');
    /*Ajax Call for Status And Delete Action*/
    $router->post('change-status',['uses' => 'Api\ActionApiController@updateStatus'])->name('change.status');
    $router->post('action-delete',['uses' => 'Api\ActionApiController@deletePost'])->name('delete.post');
    /*SEO Routes*/
    $router->get('seo', ['uses' => 'SuperAdmin\SEO\SEOController@index'])->name('seo.index')->middleware('permission:seo.manage');
    $router->get('seo/create', ['uses' => 'SuperAdmin\SEO\SEOController@create'])->name('seo.create')->middleware('permission:seo.manage');
    $router->post('seo/store', ['uses' => 'SuperAdmin\SEO\SEOController@store'])->name('seo.store')->middleware('permission:seo.manage');
    $router->get('seo/{id}/edit', ['uses' => 'SuperAdmin\SEO\SEOController@edit'])->name('seo.edit')->middleware('permission:seo.manage');
    $router->post('seo/{id}/update', ['uses' => 'SuperAdmin\SEO\SEOController@update'])->name('seo.update')->middleware('permission:seo.manage');
    $router->get('seo/{id}/destroy', ['uses' => 'SuperAdmin\SEO\SEOController@destroy'])->name('seo.destroy')->middleware('permission:seo.manage');
    $router->get('seo/search', ['uses' => 'SuperAdmin\SEO\SEOController@search'])->name('seo.search')->middleware('permission:seo.manage');
    /*Destination Routes*/
    $router->get('destination', ['uses' => 'SuperAdmin\Destination\DestinationController@index'])->name('destination.index');
    $router->get('destination/parent/{id}',['uses' => 'SuperAdmin\Destination\DestinationController@parent'])->name('destination.parent.index');
    $router->get('destination/create/{id?}', ['uses' => 'SuperAdmin\Destination\DestinationController@create'])->name('destination.create');
    $router->post('destination/store', ['uses' => 'SuperAdmin\Destination\DestinationController@store'])->name('destination.store');
    $router->get('destination/{id}/edit', ['uses' => 'SuperAdmin\Destination\DestinationController@edit'])->name('destination.edit');
    $router->post('destination/{id}/update', ['uses' => 'SuperAdmin\Destination\DestinationController@update'])->name('destination.update');
    $router->get('destination/{id}/destroy', ['uses' => 'SuperAdmin\Destination\DestinationController@destroy'])->name('destination.destroy');
    $router->get('destination/search', ['uses' => 'SuperAdmin\Destination\DestinationController@search'])->name('destination.search');
    /*Service Categories Routes*/
    $router->get('service-category', ['uses' => 'SuperAdmin\Service\ServiceCategoryController@index'])->name('service-category.index')->middleware('permission:services.manage');
    $router->get('service-category/parent/{id}',['uses' => 'SuperAdmin\Service\ServiceCategoryController@parent'])->name('service-category.parent.index')->middleware('permission:services.manage');
    $router->get('service-category/create/{id?}', ['uses' => 'SuperAdmin\Service\ServiceCategoryController@create'])->name('service-category.create')->middleware('permission:services.manage');
    $router->post('service-category/store', ['uses' => 'SuperAdmin\Service\ServiceCategoryController@store'])->name('service-category.store')->middleware('permission:services.manage');
    $router->get('service-category/{id}/edit', ['uses' => 'SuperAdmin\Service\ServiceCategoryController@edit'])->name('service-category.edit')->middleware('permission:services.manage');
    $router->post('service-category/{id}/update', ['uses' => 'SuperAdmin\Service\ServiceCategoryController@update'])->name('service-category.update')->middleware('permission:services.manage');
    $router->get('service-category/{id}/destroy', ['uses' => 'SuperAdmin\Service\ServiceCategoryController@destroy'])->name('service-category.destroy')->middleware('permission:services.manage');
    $router->get('service-category/search', ['uses' => 'SuperAdmin\Service\ServiceCategoryController@search'])->name('service-category.search')->middleware('permission:services.manage');
    $router->get('serviceByCategory/{id}', ['uses' => 'SuperAdmin\Service\ServiceController@serviceByCategory'])->name('service-by-category')->middleware('permission:services.manage');
    $router->get('serviceByDestination/{id}', ['uses' => 'SuperAdmin\Service\ServiceController@serviceByDestination'])->name('service-by-destination')->middleware('permission:services.manage');
    
    /*Service Routes*/
    $router->get('service', ['uses' => 'SuperAdmin\Service\ServiceController@index'])->name('service.index')->middleware('permission:services.manage');
    $router->get('service/create', ['uses' => 'SuperAdmin\Service\ServiceController@create'])->name('service.create')->middleware('permission:services.manage');
    $router->post('service/store', ['uses' => 'SuperAdmin\Service\ServiceController@store'])->name('service.store')->middleware('permission:services.manage');
    $router->get('service/{id}/edit', ['uses' => 'SuperAdmin\Service\ServiceController@edit'])->name('service.edit')->middleware('permission:services.manage');
    $router->post('service/{id}/update', ['uses' => 'SuperAdmin\Service\ServiceController@update'])->name('service.update')->middleware('permission:services.manage');
    $router->get('service/{id}/destroy', ['uses' => 'SuperAdmin\Service\ServiceController@destroy'])->name('service.destroy')->middleware('permission:services.manage');
    $router->get('service/search', ['uses' => 'SuperAdmin\Service\ServiceController@search'])->name('service.search')->middleware('permission:services.manage');
    /*Booking Dates Routes*/
    $router->get('book-date', ['uses' => 'SuperAdmin\Service\ServiceBookController@index'])->name('book-date.index')->middleware('permission:services.manage');
    $router->get('book-date/create', ['uses' => 'SuperAdmin\Service\ServiceBookController@create'])->name('book-date.create')->middleware('permission:services.manage');
    $router->post('book-date/store', ['uses' => 'SuperAdmin\Service\ServiceBookController@store'])->name('book-date.store')->middleware('permission:services.manage');
    $router->get('book-date/{id}/edit', ['uses' => 'SuperAdmin\Service\ServiceBookController@edit'])->name('book-date.edit')->middleware('permission:services.manage');
    $router->post('book-date/{id}/update', ['uses' => 'SuperAdmin\Service\ServiceBookController@update'])->name('book-date.update')->middleware('permission:services.manage');
    $router->get('book-date/{id}/destroy', ['uses' => 'SuperAdmin\Service\ServiceBookController@destroy'])->name('book-date.destroy')->middleware('permission:services.manage');
    $router->get('book-date/search', ['uses' => 'SuperAdmin\Service\ServiceBookController@search'])->name('book-date.search')->middleware('permission:services.manage');
  
    /*Albums Routes*/
    $router->get('albums', ['uses' => 'SuperAdmin\Albums\AlbumsController@index'])->name('albums.index')->middleware('permission:albums.manage');
    $router->get('albums/create', ['uses' => 'SuperAdmin\Albums\AlbumsController@create'])->name('albums.create')->middleware('permission:albums.manage');
    $router->post('albums/store', ['uses' => 'SuperAdmin\Albums\AlbumsController@store'])->name('albums.store')->middleware('permission:albums.manage');
    $router->get('albums/{id}/edit', ['uses' => 'SuperAdmin\Albums\AlbumsController@edit'])->name('albums.edit')->middleware('permission:albums.manage');
    $router->post('albums/{id}/update', ['uses' => 'SuperAdmin\Albums\AlbumsController@update'])->name('albums.update')->middleware('permission:albums.manage');
    $router->get('albums/{id}/destroy', ['uses' => 'SuperAdmin\Albums\AlbumsController@destroy'])->name('albums.destroy')->middleware('permission:albums.manage');
    $router->get('albums/search', ['uses' => 'SuperAdmin\Albums\AlbumsController@search'])->name('albums.search')->middleware('permission:albums.manage');
    /*Gallery Routes*/
    $router->get('gallery/{id}', ['uses' => 'SuperAdmin\Gallery\GalleryController@index'])->name('gallery.index');
    $router->get('gallery/create/{id}', ['uses' => 'SuperAdmin\Gallery\GalleryController@create'])->name('gallery.create');
    $router->post('gallery/store', ['uses' => 'SuperAdmin\Gallery\GalleryController@store'])->name('gallery.store');
    $router->get('gallery/edit/{id}/{album_id}', ['uses' => 'SuperAdmin\Gallery\GalleryController@edit'])->name('gallery.edit');
    $router->post('gallery/{id}/update', ['uses' => 'SuperAdmin\Gallery\GalleryController@update'])->name('gallery.update');
    $router->get('gallery/{id}/destroy', ['uses' => 'SuperAdmin\Gallery\GalleryController@destroy'])->name('gallery.destroy');
    $router->get('gallery/search', ['uses' => 'SuperAdmin\Gallery\GalleryController@search'])->name('gallery.search');
    /*Reservation Routes*/
    $router->get('reservation', ['uses' => 'SuperAdmin\Reservation\ReservationController@index'])->name('reservation.index')->middleware('permission:bookings.manage');
    $router->get('staff-reservation', ['uses' => 'SuperAdmin\Reservation\ReservationController@getReservationWithStaff'])->name('staff-reservation')->middleware('permission:bookings.manage');
    $router->post('ajax-admin-get-time', array('as', 'uses' => 'SuperAdmin\Reservation\ReservationController@getBTime'))->name('admin-get-time');
    $router->post('ajax-admin-get-subCat', array('as', 'uses' => 'SuperAdmin\Reservation\ReservationController@getsubCat'))->name('admin-get-subCat');
    $router->get('reservation/create', ['uses' => 'SuperAdmin\Reservation\ReservationController@create'])->name('reservation.create')->middleware('permission:bookings.manage');
    $router->post('reservation/mail', ['uses' => 'SuperAdmin\Reservation\ReservationController@mail'])->name('reservation.mail')->middleware('permission:bookings.manage');
     $router->get('booking/{id}/custom-booking', ['uses' => 'SuperAdmin\Reservation\ReservationController@customBooking'])->name('booking.custom')->middleware('permission:bookings.manage');
     $router->post('booking/{id}/update', ['uses' => 'SuperAdmin\Reservation\ReservationController@updateBooking'])->name('booking.update')->middleware('permission:bookings.manage');
     $router->get('reservation/{id}/edit', ['uses' => 'SuperAdmin\Reservation\ReservationController@edit'])->name('reservation.edit')->middleware('permission:bookings.manage');
     $router->post('reservation/send/mail', ['uses' => 'SuperAdmin\Reservation\ReservationController@sendMail'])->name('reservation.send.mail')->middleware('permission:bookings.manage');
    $router->get('reservation/{id}/destroy', ['uses' => 'SuperAdmin\Reservation\ReservationController@destroy'])->name('reservation.destroy')->middleware('permission:bookings.manage');
    $router->get('reservation/{id}/approve', ['uses' => 'SuperAdmin\Reservation\ReservationController@accept'])->name('reservation.approve')->middleware('permission:bookings.manage');
    $router->get('reservation/{id}/complete', ['uses' => 'SuperAdmin\Reservation\ReservationController@complete'])->name('reservation.complete')->middleware('permission:bookings.manage');
    $router->get('reservation/{id}/reopen', ['uses' => 'SuperAdmin\Reservation\ReservationController@reopen'])->name('reservation.reopen')->middleware('permission:bookings.manage');
    $router->post('reservation/{id}/change-date', ['uses' => 'SuperAdmin\Reservation\ReservationController@changeDate', 'as' => 'reservation.changeDate'])->middleware('permission:bookings.manage');
    $router->get('reservation/{id}/decline', ['uses' => 'SuperAdmin\Reservation\ReservationController@reject'])->name('reservation.decline')->middleware('permission:bookings.manage');
    $router->post('reservation/{id}/received', ['uses' => 'SuperAdmin\Reservation\ReservationController@receive'])->name('reservation.received')->middleware('permission:bookings.manage');
    $router->post('reservation/mail-send', ['uses' => 'SuperAdmin\Reservation\ReservationController@reservationMailSend'])->name('reservation.mail-send')->middleware('permission:bookings.manage');
    $router->get('reservation/{id}/further/details', ['uses' => 'SuperAdmin\Reservation\ReservationController@furtherDetailPage'])->name('reservation.further.details')->middleware('permission:bookings.manage');
    /*Ajax Call for Sort table*/
    $router->post('ajax/sortable',['uses' => 'Api\SortableController@sortable'])->name('ajax.sortable');

    //  System Routes
    $router->get('/infography', 'SuperAdmin\RBSYSTEM\Infography\InfographyController@index')->name('superadmin.rbsystem.infography');
    $router->post('/infography/search', 'SuperAdmin\RBSYSTEM\Infography\InfographyController@search')->name('search.infography');
    $router->get('/pickup', 'SuperAdmin\RBSYSTEM\Pickup\PickupController@index')->name('superadmin.rbsystem.pickup');
    $router->post('/pickup/store', ['uses' => 'SuperAdmin\RBSYSTEM\Pickup\PickupController@save'])->name('pickups.store');

    //Staff Details Route
    $router->get('/staff', 'SuperAdmin\RBSYSTEM\Staff\StaffController@index')->name('superadmin.rbsystem.staff');
    $router->get('staff/create', ['uses' => 'SuperAdmin\RBSYSTEM\Staff\StaffController@create'])->name('staff.create')->middleware('permission:staff.manage');
    $router->post('staff/store', ['uses' => 'SuperAdmin\RBSYSTEM\Staff\StaffController@store'])->name('staff.store')->middleware('permission:staff.manage');
    $router->get('staff/{id}/show', ['uses' => 'SuperAdmin\RBSYSTEM\Staff\StaffController@show'])->name('staff.show')->middleware('permission:staff.manage');
    $router->get('staff/{id}/edit', ['uses' => 'SuperAdmin\RBSYSTEM\Staff\StaffController@edit'])->name('staff.edit')->middleware('permission:staff.manage');
    $router->post('staff/{id}/update', ['uses' => 'SuperAdmin\RBSYSTEM\Staff\StaffController@update'])->name('staff.update')->middleware('permission:staff.manage');
    $router->get('staff/{id}/destroy', ['uses' => 'SuperAdmin\RBSYSTEM\Staff\StaffController@destroy'])->name('staff.destroy')->middleware('permission:staff.manage');

    // Clients Routes
    $router->get('clients', 'SuperAdmin\RBCUSTOMER\Clients\ClientsController@home')->name('clients.home')->middleware('permission:clients.manage');
    $router->get('clients-list', 'SuperAdmin\RBCUSTOMER\Clients\ClientsController@index')->name('list.clients')->middleware('permission:clients.manage');
    $router->get('clients/create', ['uses' => 'SuperAdmin\RBCUSTOMER\Clients\ClientsController@create'])->name('clients.create')->middleware('permission:clients.manage');
    $router->post('clients/store', ['uses' => 'SuperAdmin\RBCUSTOMER\Clients\ClientsController@store'])->name('clients.store')->middleware('permission:clients.manage');
    $router->get('clients/{id}/edit', ['uses' => 'SuperAdmin\RBCUSTOMER\Clients\ClientsController@edit'])->name('clients.edit')->middleware('permission:clients.manage');
    $router->post('clients/{id}/update', ['uses' => 'SuperAdmin\RBCUSTOMER\Clients\ClientsController@update'])->name('clients.update')->middleware('permission:clients.manage');
    $router->get('custom/{id}/clients', ['uses' => 'SuperAdmin\RBCUSTOMER\Clients\ClientsController@customClients'])->name('client.custom')->middleware('permission:clients.manage');
     $router->post('custom/{id}/clients/update', ['uses' => 'SuperAdmin\RBCUSTOMER\Clients\ClientsController@updateCustomClient'])->name('custom.clients.update')->middleware('permission:clients.manage');
    $router->get('clients/{id}/destroy', ['uses' => 'SuperAdmin\RBCUSTOMER\Clients\ClientsController@destroy'])->name('clients.destroy')->middleware('permission:clients.manage');
    $router->match(['get', 'post'], 'clients-search',  'SuperAdmin\RBCUSTOMER\Clients\ClientsController@clientSearch')->name('clients.search');
    $router->get('clients-search/{id}/history',  'SuperAdmin\RBCUSTOMER\Clients\ClientsController@clientSearchHistory')->name('clients.search.history')->middleware('permission:clients.manage');
     $router->get('clients-list/search', ['uses' => 'SuperAdmin\RBCUSTOMER\Clients\ClientsController@clientSearch'])->name('clients-list.search')->middleware('permission:clients.manage');
     // offer route
     $router->get('offer', ['uses' => 'SuperAdmin\RBCUSTOMER\Clients\ClientsController@offerList'])->name('offer.index')->middleware('permission:clients.manage');
     $router->post('offer/mail-form', ['uses' => 'SuperAdmin\RBCUSTOMER\Clients\ClientsController@offerMail'])->name('offers.mail');
    $router->post('offer/mail-send', ['uses' => 'SuperAdmin\RBCUSTOMER\Clients\ClientsController@offerMailSend'])->name('offers.mail-send');

    //Time Route
    $router->get('disable-time', ['uses' => 'SuperAdmin\Reservation\ReservationController@disabletimeList'])->name('time.index')->middleware('permission:disable-time.manage');
    $router->get('time/manage', ['uses' => 'SuperAdmin\Reservation\ReservationController@manageTime'])->name('time.manage')->middleware('permission:disable-time.manage');
    $router->post('time/disabled', ['uses' => 'SuperAdmin\Reservation\ReservationController@manageTimeStore'])->name('time.manage.disabled')->middleware('permission:disable-time.manage');
    $router->get('time/{id}/enable', ['uses' => 'SuperAdmin\Reservation\ReservationController@damageTime'])->name('time.damage')->middleware('permission:disable-time.manage');


});

/*front End Routes*/

Route::get('/', 'FrontEnd\Home\HomeController@index')->name('home.index');
Route::get('home', 'FrontEnd\Home\HomeController@index');
Route::post('subscriber', 'FrontEnd\Home\HomeController@subscriber')->name('newsletter.subscriber');
/*Page Route*/
Route::get('page/{slug}', array('as', 'uses' => 'FrontEnd\Page\PageController@index'))->name('page');
/*Product Route*/
Route::get('product/{slug}', array('as', 'uses' => 'FrontEnd\Product\ProductController@index'))->name('product');
Route::get('products', array('as', 'uses' => 'FrontEnd\Product\ProductController@productList'))->name('productList');
Route::get('product_categories/{slug}', array('as', 'uses' => 'FrontEnd\Product\ProductController@productByCategory'))->name('product_categories');

// Services
Route::get('services', array('as', 'uses' => 'FrontEnd\Service\ServiceController@getIndex'))->name('services');
Route::get('category/{slug}', array('as', 'uses' => 'FrontEnd\Service\ServiceController@serviceByCategory'))->name('category');

//Appointment
Route::get('appointment', array('as', 'uses' => 'FrontEnd\Reservation\ReservationController@index'))->name('appointment');
Route::get('/get-time/appointment', array('as', 'uses' => 'FrontEnd\Reservation\ReservationController@getTimeTo'))->name('appointment.getTimeTo');
Route::post('book-appointment/mail', array('as', 'uses' => 'FrontEnd\Reservation\ReservationController@mail'))->name('book-appointment.mail');
Route::post('book-id/search', array('as', 'uses' => 'FrontEnd\Reservation\ReservationController@searchBookingId'))->name('book-id.search');

// Appointment deposit payments (Stripe)
Route::get('appointment/payment/{reservation}/{token}', 'FrontEnd\Payment\StripePaymentController@show')->name('appointment.payment');
Route::post('appointment/payment/{reservation}/{token}/intent', 'FrontEnd\Payment\StripePaymentController@intent')->name('appointment.payment.intent');
Route::post('appointment/payment/{reservation}/{token}/confirm', 'FrontEnd\Payment\StripePaymentController@confirm')->name('appointment.payment.confirm');
Route::post('appointment/payment/webhook', 'FrontEnd\Payment\StripePaymentController@webhook')->name('appointment.payment.webhook');


/*Gallery Route*/
Route::get('albums', array('as', 'uses' => 'FrontEnd\Albums\AlbumsController@index'));
Route::get('gallery', ['uses' => 'FrontEnd\Albums\AlbumsController@index'])->name('gallery');

// About Route
Route::get('about', 'FrontEnd\About\AboutController@index')->name('about.index');

//Career Route
Route::get('careers', 'FrontEnd\Career\CareerController@index')->name('careers.index');
Route::get('career/{slug?}', 'FrontEnd\Career\CareerController@getDetail')->name('career-single');
Route::post('career/mail', array('as', 'uses' => 'FrontEnd\Career\CareerController@sendDetail'))->name('career.mail');

/*Contact US Route*/
Route::get('contact-us', 'FrontEnd\ContactUs\ContactUsController@index')->name('contact-us.index');
Route::post('contact-us/mail', 'FrontEnd\ContactUs\ContactUsController@mail')->name('contact-us.mail');
Route::get('csrf-token', function () {
    return response()->json(['token' => csrf_token()])
        ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
        ->header('Pragma', 'no-cache');
})->name('csrf.token');

/*Search*/
Route::get('site', 'FrontEnd\Home\HomeController@search')->name('search');
/*Team Route*/
Route::get('team', array('as', 'uses' => 'FrontEnd\Team\TeamController@index'));
/*Time Route*/
Route::post('ajax-get-time', array('as', 'uses' => 'FrontEnd\Reservation\ReservationController@getTime'))->name('get-time');
/*Captcha Code*/
Route::get('refreshcaptcha', 'CaptchaController@refreshCaptcha')->name('refreshcaptcha');

//Route::get('elfinder.ckeditor');

Route::get('brochure/save/{id}',[
    'as' => 'brochure.download', 'uses' => 'FrontEnd\Home\HomeController@downloadBrochure']);



