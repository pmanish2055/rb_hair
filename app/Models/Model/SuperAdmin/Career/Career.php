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
    public function frontendImageUrl()
    {
        if (!empty($this->image)) {
            if (file_exists(public_path('uploads/Career/thumbnail/' . $this->image))) {
                return asset('uploads/Career/thumbnail/' . $this->image);
            }
            if (file_exists(public_path('uploads/Career/' . $this->image))) {
                return asset('uploads/Career/' . $this->image);
            }
        }

        // No fallback image: unrelated photos must not stand in for a job.
        return null;
    }

    public function frontendImageFallbackUrl()
    {
        return !empty($this->image) ? asset('uploads/Career/' . $this->image) : null;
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
