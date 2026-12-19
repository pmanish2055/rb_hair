<?php

namespace App\Models\Model\SuperAdmin;

use Illuminate\Database\Eloquent\Model;

class HomepageSection extends Model
{
    protected $table = 'homepage_sections';

    protected $fillable = [
        'page', 'section_key', 'label', 'eyebrow', 'title', 'subtitle', 'content',
        'image', 'button_text', 'button_link', 'button2_text', 'button2_link',
        'settings', 'status', 'sort_order',
    ];

    protected $casts = [
        'settings' => 'array',
        'sort_order' => 'integer',
    ];

    public function scopeActive($query)
    {
        return $query->where('status', 'active')->orderBy('sort_order', 'asc')->orderBy('id', 'asc');
    }

    /**
     * Stored image values are paths relative to public/uploads
     * (e.g. "HomeSection/photo_123.jpg" for admin uploads, or
     * "Page/welcome-story.jpg" for the seeded welcome photo).
     */
    public function imageUrl()
    {
        if (empty($this->image)) {
            return null;
        }

        return asset('uploads/' . ltrim($this->image, '/'));
    }

    public function getStatusTextAttribute()
    {
        return ucwords(str_replace('_', ' ', (string) $this->status));
    }
}
