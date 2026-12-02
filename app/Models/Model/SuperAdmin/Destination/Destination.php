<?php

namespace App\Models\Model\SuperAdmin\Destination;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Spatie\Searchable\Searchable;
use Spatie\Searchable\SearchResult;

class Destination extends Model implements Searchable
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
    protected $fillable=['title','slug','parent_id','image','content','seo_title','seo_keywords','seo_description','status','order'];
    protected function getStatusTextAttribute()
    {
        return  ucwords(str_replace( '_', ' ',$this->status));
    }
    public function childs()
    {
        return $this->hasMany('App\Models\Model\SuperAdmin\Destination\Destination','parent_id');
    }
    public function trips($id)
    {
        return DB::table('trips')->whereRaw('FIND_IN_SET('.$id.',destination)')->count();
    }
    public function getSearchResult(): SearchResult
    {
        $url = route('destination', $this->slug);
        $image='Destination/thumbnail/'.$this->image;
        return new \Spatie\Searchable\SearchResult(
            $this,
            $this->title,
            $url,
            $this->content,
            $image
        );
    }

}
