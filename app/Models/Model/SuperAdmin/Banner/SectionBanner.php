<?php

namespace App\Models\Model\SuperAdmin\Banner;

use Illuminate\Database\Eloquent\Model;

class SectionBanner extends Model
{
    protected $table = 'section_banners';

    protected $fillable = [
        'title', 'subtitle', 'content', 'image', 'mobile_image', 'button_text',
        'button_link', 'image_link', 'placement', 'page', 'zone', 'anchor',
        'layout', 'banner_width', 'text_align', 'vertical_align', 'image_position',
        'bg_color', 'desktop_height', 'mobile_height', 'start_date', 'end_date',
        'status', 'order',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public static function placementOptions()
    {
        return [
            'home_after_services' => 'Home Page — After Services',
            'home_before_cta'     => 'Home Page — Before Appointment CTA',
            'services_page'       => 'Services Page — Below Header',
            'products_page'       => 'Products Page — Below Header',
            'albums_page'         => 'Gallery Page — Below Header',
            'contact_page'        => 'Contact Page — Below Header',
        ];
    }

    public static function pagesConfig()
    {
        return config('banner_placements.pages', []);
    }

    public static function pageOptions()
    {
        $options = [];
        foreach (self::pagesConfig() as $key => $page) {
            $options[$key] = $page['label'] ?? ucfirst($key);
        }

        return $options;
    }

    public static function anchorsForPage($page)
    {
        $pages = self::pagesConfig();

        return $pages[$page]['anchors'] ?? [];
    }

    public static function zoneForAnchor($page, $anchor)
    {
        $anchors = self::anchorsForPage($page);

        return $anchors[$anchor]['zone'] ?? 'middle';
    }

    public static function zoneOptions()
    {
        return [
            'top' => 'Top of Page',
            'middle' => 'Middle of Page',
            'bottom' => 'Bottom of Page',
        ];
    }

    public static function layoutOptions()
    {
        return [
            'full_width' => 'Full Width (background image + text)',
            'half_width' => 'Half Width (image top + text below)',
            'image_left' => 'Image Left + Text Right',
            'image_right' => 'Text Left + Image Right',
            'split' => 'Split Banner (choose image side below)',
            'image_only' => 'Image Only',
            'text_only' => 'Text Only',
        ];
    }

    public static function widthOptions()
    {
        return [
            'contained' => 'Page Width (inside container)',
            'full' => 'Full Width (edge to edge)',
            'half' => 'Half Width (centered)',
        ];
    }

    public static function textAlignOptions()
    {
        return [
            'left' => 'Left',
            'center' => 'Center',
            'right' => 'Right',
        ];
    }

    public static function verticalAlignOptions()
    {
        return [
            'top' => 'Top',
            'center' => 'Center',
            'bottom' => 'Bottom',
        ];
    }

    public static function imagePositionOptions()
    {
        return [
            'left' => 'Left',
            'right' => 'Right',
        ];
    }

    public static function bgColorOptions()
    {
        return [
            'cream' => 'Cream',
            'white' => 'White',
            'green' => 'Brand Green',
            'dark' => 'Dark',
        ];
    }

    public static function heightOptions()
    {
        return [
            'auto' => 'Auto (natural height)',
            'small' => 'Small',
            'medium' => 'Medium',
            'large' => 'Large',
        ];
    }

    public static function heightPresets()
    {
        return [
            'small' => ['desktop' => 280, 'mobile' => 210],
            'medium' => ['desktop' => 360, 'mobile' => 270],
            'large' => ['desktop' => 460, 'mobile' => 340],
        ];
    }

    public static function layoutsRequiringImage()
    {
        return ['full_width', 'half_width', 'image_left', 'image_right', 'split', 'image_only'];
    }

    public function getPlacementTextAttribute()
    {
        if (!empty($this->page) && !empty($this->anchor)) {
            $pages = self::pagesConfig();
            $pageLabel = $pages[$this->page]['label'] ?? ucwords(str_replace('_', ' ', (string) $this->page));
            $anchorLabel = $pages[$this->page]['anchors'][$this->anchor]['label'] ?? ucwords(str_replace('_', ' ', (string) $this->anchor));

            return $pageLabel . ' — ' . $anchorLabel;
        }

        $options = self::placementOptions();

        return isset($options[$this->placement])
            ? $options[$this->placement]
            : ucwords(str_replace('_', ' ', (string) $this->placement));
    }

    public function getLayoutTextAttribute()
    {
        $options = self::layoutOptions();

        return $options[$this->layout] ?? ucwords(str_replace('_', ' ', (string) $this->layout));
    }

    public function getStatusTextAttribute()
    {
        return ucwords(str_replace('_', ' ', (string) $this->status));
    }

    public function desktopImageUrl()
    {
        if (empty($this->image)) {
            return null;
        }
        if (file_exists(public_path('uploads/SectionBanner/thumbnail/' . $this->image))) {
            return asset('uploads/SectionBanner/thumbnail/' . $this->image);
        }

        return asset('uploads/SectionBanner/' . $this->image);
    }

    public function mobileImageUrl()
    {
        if (!empty($this->mobile_image)) {
            return asset('uploads/SectionBanner/' . $this->mobile_image);
        }

        return $this->desktopImageUrl();
    }

    public function isCurrentlyLive()
    {
        if ($this->status !== 'active') {
            return false;
        }

        $today = now()->toDateString();

        if ($this->start_date && $today < $this->start_date->toDateString()) {
            return false;
        }
        if ($this->end_date && $today > $this->end_date->toDateString()) {
            return false;
        }

        return true;
    }

    public function scopeActiveFor($query, $placement)
    {
        $legacy = config('banner_placements.legacy', []);
        if (isset($legacy[$placement])) {
            return $this->scopeActiveForSlot($query, $legacy[$placement]['page'], $legacy[$placement]['anchor']);
        }

        return $query->where('status', 'active')
            ->where('placement', $placement)
            ->orderBy('order', 'asc');
    }

    public function scopeActiveForSlot($query, $page, $anchor)
    {
        $today = now()->toDateString();

        return $query->where('status', 'active')
            ->where(function ($q) use ($page, $anchor) {
                $q->where(function ($q2) use ($page, $anchor) {
                    $q2->where('page', $page)->where('anchor', $anchor);
                })->orWhere(function ($q2) use ($anchor) {
                    $q2->where('page', 'all')->where('anchor', $anchor);
                });
            })
            ->where(function ($q) use ($today) {
                $q->whereNull('start_date')->orWhere('start_date', '<=', $today);
            })
            ->where(function ($q) use ($today) {
                $q->whereNull('end_date')->orWhere('end_date', '>=', $today);
            })
            ->orderBy('order', 'asc');
    }
}
