<?php

namespace App\Models\Model\SuperAdmin\Banner;

use Illuminate\Database\Eloquent\Model;

class SectionBanner extends Model
{
    protected $table = 'section_banners';

    protected $fillable = [
        'title', 'subtitle', 'content', 'image', 'button_text',
        'button_link', 'placement', 'status', 'order',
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

    public function getPlacementTextAttribute()
    {
        $options = self::placementOptions();

        return isset($options[$this->placement])
            ? $options[$this->placement]
            : ucwords(str_replace('_', ' ', (string) $this->placement));
    }

    public function getStatusTextAttribute()
    {
        return ucwords(str_replace('_', ' ', (string) $this->status));
    }

    public function scopeActiveFor($query, $placement)
    {
        return $query->where('status', 'active')
            ->where('placement', $placement)
            ->orderBy('order', 'asc');
    }
}
