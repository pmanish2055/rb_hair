<?php

namespace App\Models\Model\SuperAdmin\Service;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Spatie\Searchable\Searchable;
use Spatie\Searchable\SearchResult;

class ServiceCategory extends Model implements Searchable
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
    protected $fillable=['parent_id','title','slug','content','service_duration','popular_service','data_animation','image','seo_title','seo_keywords','seo_description','status','order'];
    protected function getStatusTextAttribute()
    {
        return  ucwords(str_replace( '_', ' ',$this->status));
    }
    public function childs()
    {
        return $this->hasMany('App\Models\Model\SuperAdmin\Service\ServiceCategory','parent_id');
    }
    public function services($id)
    {
        return DB::table('services')->whereRaw('FIND_IN_SET('.$id.',category)')->count();
    }
    public function gallery()
    {
        return $this->hasMany('App\Models\Model\SuperAdmin\Service\CategoryGallery','category_id');
    }
    public function getSearchResult(): SearchResult
    {
        $url = route('category', $this->slug);
        $image='ServiceCategory/thumbnail/'.$this->image;
        return new \Spatie\Searchable\SearchResult(
            $this,
            $this->title,
            $url,
            $this->content,
            $image
        );
    }
    public function service()
    {
        return $this->hasMany(Service::class, 'category');
    }

}
