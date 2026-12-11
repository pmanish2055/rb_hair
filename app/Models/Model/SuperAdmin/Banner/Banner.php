<?php

namespace App\Models\Model\SuperAdmin\Banner;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    use Sluggable;
    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'title',
                'method' => function ($string, $separator = '-') {
                    $slug = \Illuminate\Support\Str::slug((string) $string, $separator);
                    return $slug !== '' ? $slug : 'hero-slide-' . time();
                },
                'onUpdate' => false,
            ]
        ];
    }
    protected $fillable=['title','content','button_text','button_link','button2_text','button2_link','image','media_type','video','display_location','status','order'];

    public static function mediaTypeOptions()
    {
        return [
            'image' => 'Image',
            'video' => 'Video',
        ];
    }

    public function getMediaTypeTextAttribute()
    {
        $type = $this->media_type ?: 'image';
        $options = self::mediaTypeOptions();
        return isset($options[$type]) ? $options[$type] : ucfirst($type);
    }

    public function getIsVideoAttribute()
    {
        return ($this->media_type ?: 'image') === 'video' && !empty($this->video);
    }

    public static function displayLocationOptions()
    {
        return [
            'home_slider' => 'Home Hero Section',
            'page_banner' => 'Inner Page Hero Banner',
        ];
    }

    public function getDisplayLocationTextAttribute()
    {
        $options = self::displayLocationOptions();
        return isset($options[$this->display_location]) ? $options[$this->display_location] : ucwords(str_replace('_', ' ', (string) $this->display_location));
    }

    protected function getStatusTextAttribute()
    {
        return  ucwords(str_replace( '_', ' ',$this->status));
    }
}
