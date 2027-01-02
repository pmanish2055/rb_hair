<?php

namespace App\Providers;

use App\Models\Model\SuperAdmin\SiteSetting\SiteSetting;
use App\Models\Model\SuperAdmin\User\User;
use Illuminate\Support\Arr;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // HandleExceptions resets error_reporting to -1 during boot;
        // re-apply the deprecation exclusion for vendor packages here.
        error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED);

        Schema::defaultStringLength(191);
        Paginator::useBootstrapFour();

        $site_data = null;
        try {
            if (Schema::hasTable('site_settings')) {
                $site_data = SiteSetting::find(1);
            }
        } catch (\Exception $e) {
            $site_data = null;
        }

        if (!defined('SITE_TITLE')) define('SITE_TITLE', optional($site_data)->title ?? config('app.name', 'Laravel'));
        if (!defined('SITE_EMAIL')) define('SITE_EMAIL', optional($site_data)->email ?? '');
        if (!defined('SITE_TEL')) define('SITE_TEL', optional($site_data)->tel_no ?? '');
        if (!defined('SITE_ADDRESS')) define('SITE_ADDRESS', optional($site_data)->address ?? '');
        if (!defined('SITE_META_TITLE')) define('SITE_META_TITLE', optional($site_data)->seo_title ?? config('app.name', 'Laravel'));
        if (!defined('SITE_META_KEYWORDS')) define('SITE_META_KEYWORDS', optional($site_data)->seo_keywords ?? '');
        if (!defined('SITE_META_DESCRIPTION')) define('SITE_META_DESCRIPTION', optional($site_data)->seo_description ?? '');
        if (!defined('SITE_MAIL_EMAIL')) define('SITE_MAIL_EMAIL', 'info@rbhairlounge.com.au');
        $globalNotices = collect();
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('notices')) {
                $globalNotices = \App\Models\Model\SuperAdmin\Notice\Notice::where('status', 'active')->orderBy('order', 'asc')->get();
            }
        } catch (\Exception $e) {
            $globalNotices = collect();
        }

        $staticContents = collect();
        try {
            if (Schema::hasTable('homepage_sections')) {
                $staticContents = \App\Models\Model\SuperAdmin\HomepageSection::active()->get()
                    ->groupBy('page')
                    ->map(function ($sections) {
                        return $sections->keyBy('section_key');
                    });
            }
        } catch (\Exception $e) {
            $staticContents = collect();
        }

        View::share('site_data', $site_data);
        View::share('globalNotices', $globalNotices);
        View::share('staticContents', $staticContents);
    }

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }
}
