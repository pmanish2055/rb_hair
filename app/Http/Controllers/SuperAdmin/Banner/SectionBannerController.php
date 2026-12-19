<?php

namespace App\Http\Controllers\SuperAdmin\Banner;

use App\Http\Controllers\Controller;
use App\Http\Controllers\ImageController;
use App\Http\Requests\SuperAdmin\Banner\SectionBannerRequest;
use App\Models\Model\SuperAdmin\Banner\SectionBanner;
use App\Models\Service\SuperAdmin\Banner\SectionBannerService;
use App\Helpers\DbHelper as DbHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;
use Kamaln7\Toastr\Facades\Toastr;

class SectionBannerController extends Controller
{
    protected $sectionBanner;
    protected $imageController;

    function __construct(SectionBannerService $sectionBanner, ImageController $imageController)
    {
        $this->sectionBanner = $sectionBanner;
        $this->imageController = $imageController;
    }

    public function index()
    {
        $banners = $this->sectionBanner->paginate();
        $show_search = 'yes';

        return view('super-admin.section-banner.index', compact('banners', 'show_search'));
    }

    public function create()
    {
        return view('super-admin.section-banner.create');
    }

    public function store(SectionBannerRequest $request)
    {
        $bannerInfo = $this->bannerData($request);
        $bannerInfo['order'] = (isset($bannerInfo['order']) && $bannerInfo['order'] !== '' && $bannerInfo['order'] !== null)
            ? (int) $bannerInfo['order']
            : DbHelper::nextSortOrder('section_banners');
        $bannerInfo['image'] = null;
        $bannerInfo['mobile_image'] = null;

        if ($request->hasFile('image')) {
            $bannerInfo['image'] = $this->imageController->saveImg($request, 'SectionBanner', 1600, 560);
        }
        if ($request->hasFile('mobile_image')) {
            $bannerInfo['mobile_image'] = $this->saveMobileImage($request);
        }

        if ($this->sectionBanner->create($bannerInfo)) {
            Toastr::success('Banner created successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);

            return redirect()->route('section-banner.index');
        }

        Toastr::error('Problem in creating Banner', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);

        return back()->withInput();
    }

    public function edit($id)
    {
        $banner = $this->sectionBanner->find($id);

        if (!$banner) {
            Toastr::error('Banner not found', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);

            return redirect()->route('section-banner.index');
        }

        return view('super-admin.section-banner.edit', compact('banner'));
    }

    public function update(SectionBannerRequest $request, $id)
    {
        $banner = $this->sectionBanner->find($id);

        if (!$banner) {
            Toastr::error('Banner not found', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);

            return redirect()->route('section-banner.index');
        }

        $bannerInfo = $this->bannerData($request);
        $bannerInfo['order'] = (isset($bannerInfo['order']) && $bannerInfo['order'] !== '' && $bannerInfo['order'] !== null)
            ? (int) $bannerInfo['order']
            : (int) $banner->order;
        $bannerInfo['image'] = $banner->image;
        $bannerInfo['mobile_image'] = $banner->mobile_image;

        if ($request->boolean('remove_image') && !empty($banner->image)) {
            $this->deleteBannerImageIfUnused($banner->image, $banner->id);
            $bannerInfo['image'] = null;
        }
        if ($request->hasFile('image')) {
            if (!empty($banner->image)) {
                $this->deleteBannerImageIfUnused($banner->image, $banner->id);
            }
            $bannerInfo['image'] = $this->imageController->saveImg($request, 'SectionBanner', 1600, 560);
        }

        if ($request->boolean('remove_mobile_image') && !empty($banner->mobile_image)) {
            $this->deleteMobileImageIfUnused($banner->mobile_image, $banner->id);
            $bannerInfo['mobile_image'] = null;
        }
        if ($request->hasFile('mobile_image')) {
            if (!empty($banner->mobile_image)) {
                $this->deleteMobileImageIfUnused($banner->mobile_image, $banner->id);
            }
            $bannerInfo['mobile_image'] = $this->saveMobileImage($request);
        }

        if ($this->sectionBanner->update($id, $bannerInfo)) {
            Toastr::success('Banner updated successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
        } else {
            Toastr::error('Problem in updating Banner', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
        }

        return redirect()->route('section-banner.index');
    }

    public function destroy($id)
    {
        $banner = $this->sectionBanner->find($id);

        if ($banner && $this->sectionBanner->delete($id)) {
            $this->deleteBannerImageIfUnused($banner->image, $banner->id);
            if (!empty($banner->mobile_image)) {
                $this->deleteMobileImageIfUnused($banner->mobile_image, $banner->id);
            }
            Toastr::success('Banner deleted successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
        } else {
            Toastr::error('Problem in deleting Banner', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
        }

        return redirect()->route('section-banner.index');
    }

    public function search(Request $request)
    {
        $key = trim((string) $request->get('key', ''));
        $banners = $this->sectionBanner->search(\Illuminate\Support\Str::slug($key));
        $show_search = 'yes';

        return view('super-admin.section-banner.index', compact('banners', 'show_search'));
    }

    protected function bannerData(SectionBannerRequest $request)
    {
        $data = $request->only([
            'title', 'subtitle', 'content', 'button_text', 'button_link', 'image_link',
            'page', 'anchor', 'layout', 'banner_width', 'text_align', 'vertical_align',
            'image_position', 'bg_color', 'desktop_height', 'mobile_height',
            'start_date', 'end_date', 'status', 'order',
        ]);

        $data['zone'] = SectionBanner::zoneForAnchor($data['page'] ?? 'home', $data['anchor'] ?? 'page_top');

        // Keep the legacy placement column in sync for backward compatibility.
        $legacyMap = config('banner_placements.legacy', []);
        $legacyKey = null;
        foreach ($legacyMap as $key => $target) {
            if (($target['page'] ?? null) === ($data['page'] ?? null) && ($target['anchor'] ?? null) === ($data['anchor'] ?? null)) {
                $legacyKey = $key;
                break;
            }
        }
        $data['placement'] = $legacyKey ?: (($data['page'] ?? 'home') . '_' . ($data['anchor'] ?? 'page_top'));

        $data['start_date'] = !empty($request->input('start_date')) ? $request->input('start_date') : null;
        $data['end_date'] = !empty($request->input('end_date')) ? $request->input('end_date') : null;

        return $data;
    }

    protected function saveMobileImage(Request $request)
    {
        $file = $request->file('mobile_image');
        $baseName = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'mobile';
        $extension = strtolower($file->getClientOriginalExtension());
        $filename = 'mobile_' . $baseName . '_' . time() . '.' . $extension;
        $directory = public_path('uploads/SectionBanner');

        if (!file_exists($directory)) {
            mkdir($directory, 0777, true);
        }

        $file->move($directory, $filename);

        try {
            if (function_exists('ini_set')) {
                @ini_set('memory_limit', '256M');
            }
            $image = Image::make($directory . '/' . $filename);
            if ($image->width() > 1200) {
                $image->resize(1200, null, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                })->save($directory . '/' . $filename);
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Mobile banner image resize failed for ' . $filename . ': ' . $e->getMessage());
        }

        return $filename;
    }

    protected function deleteBannerImageIfUnused($fileName, $exceptId = null)
    {
        if (empty($fileName)) {
            return;
        }

        $stillUsed = SectionBanner::where(function ($query) use ($fileName) {
                $query->where('image', $fileName)->orWhere('mobile_image', $fileName);
            })
            ->when($exceptId, function ($query) use ($exceptId) {
                $query->where('id', '!=', $exceptId);
            })
            ->exists();

        if (!$stillUsed) {
            $this->imageController->deleteImg('SectionBanner', $fileName);
        }
    }

    protected function deleteMobileImageIfUnused($fileName, $exceptId = null)
    {
        if (empty($fileName)) {
            return;
        }

        $stillUsed = SectionBanner::where(function ($query) use ($fileName) {
                $query->where('image', $fileName)->orWhere('mobile_image', $fileName);
            })
            ->when($exceptId, function ($query) use ($exceptId) {
                $query->where('id', '!=', $exceptId);
            })
            ->exists();

        if (!$stillUsed) {
            File::delete(public_path('uploads/SectionBanner/' . $fileName));
        }
    }
}
