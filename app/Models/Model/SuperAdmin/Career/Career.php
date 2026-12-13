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

        // Fall back to the first real gallery image so cards never show a broken image.
        foreach (['thumbnail', ''] as $subDir) {
            $dir = public_path('uploads/Gallery' . ($subDir ? '/' . $subDir : ''));
            if (!is_dir($dir)) {
                continue;
            }
            foreach (scandir($dir) as $file) {
                if (preg_match('/\.(jpe?g|png|webp)$/i', $file) && is_file($dir . '/' . $file)) {
                    return asset('uploads/Gallery' . ($subDir ? '/' . $subDir : '') . '/' . $file);
                }
            }
        }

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
