<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\ImageController;
use App\Http\Requests\SuperAdmin\HomepageSectionRequest;
use App\Models\Model\SuperAdmin\HomepageSection;
use Illuminate\Http\Request;
use Kamaln7\Toastr\Facades\Toastr;

class HomepageSectionController extends Controller
{
    protected $imageController;

    public function __construct(ImageController $imageController)
    {
        $this->imageController = $imageController;
    }

    public function index()
    {
        // Simplified management: only the requested sections are listed.
        $visibleSections = [
            'home' => ['welcome', 'products', 'experience'],
            'about' => ['hero', 'founders'],
            'services' => ['hero'],
            'products' => ['hero'],
            'product_categories' => ['hero'],
            'gallery' => ['hero'],
            'careers' => ['hero'],
            'career_single' => ['hero'],
            'contact' => ['hero'],
        ];
        $allLabels = array_merge(['home' => 'Home Page', 'about' => 'About Page', 'contact' => 'Contact Page'], collect(config('banner_placements.pages', []))->map(function ($page) {
            return $page['label'] ?? 'Page';
        })->all());
        $pageLabels = collect(array_keys($visibleSections))->mapWithKeys(function ($key) use ($allLabels) {
            return [$key => $allLabels[$key] ?? ucfirst($key)];
        })->all();

        $grouped = HomepageSection::where(function ($query) use ($visibleSections) {
                foreach ($visibleSections as $page => $keys) {
                    $query->orWhere(function ($q) use ($page, $keys) {
                        $q->where('page', $page)->whereIn('section_key', $keys);
                    });
                }
            })
            ->orderBy('sort_order', 'asc')->orderBy('id', 'asc')->get()
            ->groupBy(function ($section) {
                return $section->page ?: 'home';
            })
            ->map(function ($sections, $page) use ($visibleSections) {
                $order = $visibleSections[$page] ?? [];

                return $sections->sortBy(function ($section) use ($order) {
                    $position = array_search($section->section_key, $order, true);

                    return $position === false ? PHP_INT_MAX : $position;
                })->values();
            });

        $show_search = 'no';

        return view('super-admin.homepage-section.index', compact('grouped', 'pageLabels', 'show_search'));
    }

    public function edit($id)
    {
        $section = HomepageSection::find($id);

        if (!$section) {
            Toastr::error('Homepage section not found', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('homepage-section.index');
        }

        return view('super-admin.homepage-section.edit', compact('section'));
    }

    public function update(HomepageSectionRequest $request, $id)
    {
        $section = HomepageSection::find($id);

        if (!$section) {
            Toastr::error('Homepage section not found', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('homepage-section.index');
        }

        $data = $request->validated();
        unset($data['image'], $data['remove_image'], $data['points_text']);

        $data['sort_order'] = isset($data['sort_order']) && $data['sort_order'] !== '' && $data['sort_order'] !== null
            ? (int) $data['sort_order']
            : (int) $section->sort_order;

        // List points and background opacity live in the settings JSON.
        if ($request->has('points_text') || $request->has('bg_opacity')) {
            $settings = is_array($section->settings) ? $section->settings : [];

            if ($request->has('points_text')) {
                $points = [];
                foreach (preg_split('/\r\n|\r|\n/', (string) $request->input('points_text', '')) as $line) {
                    $line = trim($line);
                    if ($line === '') {
                        continue;
                    }
                    $parts = array_map('trim', explode('|', $line, 2));
                    if ($parts[0] !== '') {
                        $points[] = ['title' => $parts[0], 'text' => $parts[1] ?? ''];
                    }
                }
                $settings['points'] = $points;
            }

            if ($request->has('bg_opacity')) {
                $settings['bg_opacity'] = max(0, min(100, (int) $request->input('bg_opacity')));
            }

            $data['settings'] = $settings;
        }

        $data['image'] = $section->image;

        if ($request->boolean('remove_image') && !empty($section->image)) {
            $this->deleteSectionImage($section->image, $section->id);
            $data['image'] = null;
        }

        if ($request->hasFile('image')) {
            if (!empty($section->image)) {
                $this->deleteSectionImage($section->image, $section->id);
            }
            $filename = $this->imageController->saveImg($request, 'HomeSection', 1200, 900);
            $data['image'] = 'HomeSection/' . $filename;
        }

        if ($section->update($data)) {
            Toastr::success('Homepage section updated successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
        } else {
            Toastr::error('Problem in updating homepage section', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
        }

        return redirect()->route('homepage-section.index');
    }

    protected function deleteSectionImage($image, $exceptId = null)
    {
        if (!$image || strpos($image, 'HomeSection/') !== 0) {
            return;
        }

        $stillUsed = HomepageSection::where('image', $image)
            ->when($exceptId, function ($query) use ($exceptId) {
                $query->where('id', '!=', $exceptId);
            })
            ->exists();

        if (!$stillUsed) {
            $this->imageController->deleteImg('HomeSection', basename($image));
        }
    }
}
