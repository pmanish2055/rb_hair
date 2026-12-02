<?php

namespace App\Models\Model\SuperAdmin\Service;

use App\Models\Model\SuperAdmin\SiteSetting\SiteSetting;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;
use Spatie\Searchable\Searchable;
use Spatie\Searchable\SearchResult;

class Service extends Model implements Searchable
{
    use Sluggable;
    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'title'
            ]
        ];
    }
    protected $fillable=['title','slug','image','popular_service','category','price','content','service_type','views','seo_title','seo_keywords','seo_description','status','order', 'time_to_perform', 'time_measure'];
    protected function getStatusTextAttribute()
    {
        return  ucwords(str_replace( '_', ' ',$this->status));
    }
    public function bookDate()
    {
        return $this->hasMany('App\Models\Model\SuperAdmin\Service\BookDate','service_id');
    }
    public function getSearchResult(): SearchResult
    {
        $url = route('services', $this->slug);
        $image='Service/thumbnail/'.$this->image;
        return new \Spatie\Searchable\SearchResult(
            $this,
            $this->title,
            $url,
            $this->content,
            $image
        );
    }
    public function serviceCategory()
    {
        return $this->belongsTo(ServiceCategory::class, 'category');
    }
}
