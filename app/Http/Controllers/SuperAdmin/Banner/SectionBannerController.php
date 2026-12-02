<?php

namespace App\Http\Controllers\SuperAdmin\Banner;

use App\Http\Controllers\Controller;
use App\Http\Controllers\ImageController;
use App\Http\Requests\SuperAdmin\Banner\SectionBannerRequest;
use App\Models\Service\SuperAdmin\Banner\SectionBannerService;
use App\Helpers\DbHelper as DbHelper;
use Illuminate\Http\Request;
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
        $bannerInfo = $request->only([
            'title', 'subtitle', 'content', 'button_text', 'button_link', 'placement', 'status',
        ]);
        $bannerInfo['order'] = DbHelper::nextSortOrder('section_banners');
        $bannerInfo['image'] = $this->imageController->saveImg($request, 'SectionBanner', 1600, 560);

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

        $bannerInfo = $request->only([
            'title', 'subtitle', 'content', 'button_text', 'button_link', 'placement', 'status',
        ]);

        if ($request->hasFile('image')) {
            $this->imageController->deleteImg('SectionBanner', $banner->image);
            $bannerInfo['image'] = $this->imageController->saveImg($request, 'SectionBanner', 1600, 560);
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
            $this->imageController->deleteImg('SectionBanner', $banner->image);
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
}
