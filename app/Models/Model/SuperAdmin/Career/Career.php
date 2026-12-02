<?php

namespace App\Models\Model\SuperAdmin\Career;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;
use Spatie\Searchable\Searchable;
use Spatie\Searchable\SearchResult;

class Career extends Model implements Searchable
{
 
    protected $fillable=['title','category_id','slug','deadline','tags','image','content','job_requirements','job_responsibility','views','seo_title','seo_keywords','seo_description','status','order'];
    protected function getStatusTextAttribute()
    {
    return  ucwords(str_replace( '_', ' ',$this->status));
    }
    public function career_category()
    {
        return $this->belongsTo('App\Models\Model\SuperAdmin\Career\CareerCategory','category_id');
    }
    public function getSearchResult(): SearchResult
    {
        $url = route('career-single', $this->slug);
        $image='Career/thumbnail/'.$this->image;
        return new \Spatie\Searchable\SearchResult(
            $this,
            $this->title,
            $url,
            $this->content,
            $image
        );
    }
}
