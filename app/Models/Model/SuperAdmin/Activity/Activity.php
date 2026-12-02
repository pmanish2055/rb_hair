<?php

namespace App\Models\Model\SuperAdmin\Activity;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;
use Spatie\Searchable\Searchable;
use Spatie\Searchable\SearchResult;

class Activity extends Model implements Searchable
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
    protected $fillable=['title','slug','content','image','status','order'];
    protected function getStatusTextAttribute()
    {
        return  ucwords(str_replace( '_', ' ',$this->status));
    }
    public function gallery()
    {
        return $this->hasMany('App\Models\Model\SuperAdmin\Activity\ActivityGallery','activity_id');
    }
    public function getSearchResult(): SearchResult
    {
        $url = route('activity', $this->slug);

        return new \Spatie\Searchable\SearchResult(
            $this,
            $this->title,
            $url,
            $this->content
        );
    }
}
