<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Model\SuperAdmin\Banner\Banner;
use App\Models\Model\SuperAdmin\Banner\SectionBanner;
use App\Models\Model\SuperAdmin\HomepageSection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Kamaln7\Toastr\Facades\Toastr;

class MediaLibraryController extends Controller
{
    /**
     * Folders managed by the Media Library. Homepage section uploads
     * live in HomeSection, hero slides in Banner, page banners in
     * SectionBanner. Usage is always checked across every table that
     * can reference a file before anything is physically deleted.
     */
    protected $folders = ['HomeSection', 'Banner', 'SectionBanner'];

    public function index()
    {
        $homepageUsage = [];
        foreach (HomepageSection::whereNotNull('image')->where('image', '!=', '')->get() as $section) {
            $homepageUsage[$section->image][] = 'Homepage: ' . $section->label;
        }

        $bannerUsage = [];
        foreach (Banner::whereNotNull('image')->where('image', '!=', '')->get() as $banner) {
            $bannerUsage[$banner->image][] = 'Hero slide: ' . ($banner->title ?: ('#' . $banner->id));
        }

        $sectionBannerUsage = [];
        foreach (SectionBanner::whereNotNull('image')->where('image', '!=', '')->orWhereNotNull('mobile_image')->get() as $banner) {
            if (!empty($banner->image)) {
                $sectionBannerUsage[$banner->image][] = 'Page banner: ' . ($banner->title ?: ('#' . $banner->id));
            }
            if (!empty($banner->mobile_image)) {
                $sectionBannerUsage[$banner->mobile_image][] = 'Page banner (mobile): ' . ($banner->title ?: ('#' . $banner->id));
            }
        }

        $files = [];
        foreach ($this->folders as $folder) {
            $dir = public_path('uploads/' . $folder);
            if (!is_dir($dir)) {
                continue;
            }
            $names = [];
            foreach (scandir($dir) as $name) {
                if ($name === '.' || $name === '..' || !is_file($dir . '/' . $name)) {
                    continue;
                }
                $names[] = $name;
            }
            sort($names);
            foreach ($names as $name) {
                if ($folder === 'HomeSection') {
                    $usage = $homepageUsage['HomeSection/' . $name] ?? [];
                } elseif ($folder === 'Banner') {
                    $usage = $bannerUsage[$name] ?? [];
                } else {
                    $usage = $sectionBannerUsage[$name] ?? [];
                }
                $thumb = 'uploads/' . $folder . '/thumbnail/' . $name;
                $files[] = [
                    'folder' => $folder,
                    'name' => $name,
                    'path' => 'uploads/' . $folder . '/' . $name,
                    'thumb' => file_exists(public_path($thumb)) ? $thumb : 'uploads/' . $folder . '/' . $name,
                    'usage' => $usage,
                ];
            }
        }

        $show_search = 'no';

        return view('super-admin.media-library.index', compact('files', 'show_search'));
    }

    public function destroy(Request $request)
    {
        $folder = (string) $request->input('folder', '');
        $file = basename((string) $request->input('file', ''));

        if (!in_array($folder, $this->folders, true) || $file === '' || $file === '.' || $file === '..') {
            Toastr::error('Invalid image selected.', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('media-library.index');
        }

        $usage = $this->usageFor($folder, $file);

        if (count($usage) > 0) {
            Toastr::error('This image is still used by: ' . implode(', ', $usage) . '. Remove it from those sections first.', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('media-library.index');
        }

        File::delete(public_path('uploads/' . $folder . '/' . $file));
        File::delete(public_path('uploads/' . $folder . '/thumbnail/' . $file));

        Toastr::success('Image deleted successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);

        return redirect()->route('media-library.index');
    }

    protected function usageFor($folder, $file)
    {
        if ($folder === 'HomeSection') {
            return HomepageSection::where('image', 'HomeSection/' . $file)
                ->get()
                ->map(function ($s) {
                    return 'Homepage: ' . $s->label;
                })
                ->all();
        }

        if ($folder === 'Banner') {
            return Banner::where('image', $file)
                ->get()
                ->map(function ($b) {
                    return 'Hero slide: ' . ($b->title ?: ('#' . $b->id));
                })
                ->all();
        }

        $usage = [];
        foreach (SectionBanner::where('image', $file)->orWhere('mobile_image', $file)->get() as $b) {
            $usage[] = 'Page banner: ' . ($b->title ?: ('#' . $b->id));
        }

        return $usage;
    }
}
