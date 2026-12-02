<?php

namespace App\Models\Model\SuperAdmin\Product;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Spatie\Searchable\Searchable;
use Spatie\Searchable\SearchResult;

class ProductCategory extends Model implements Searchable
{
   
    protected $fillable=['parent_id','title','slug','content','image','destination','seo_title','seo_keywords','seo_description','status','order'];
    protected function getStatusTextAttribute()
    {
        return  ucwords(str_replace( '_', ' ',$this->status));
    }
    public function childs()
    {
        return $this->hasMany('App\Models\Model\SuperAdmin\Product\ProductCategory','parent_id');
    }
    public function products($id)
    {
        return DB::table('products')->whereRaw('FIND_IN_SET('.$id.',category)')->count();
    }
    public function gallery()
    {
        return $this->hasMany('App\Models\Model\SuperAdmin\Product\CategoryGallery','category_id');
    }
    public function getSearchResult(): SearchResult
    {
        $url = route('product_categories', $this->slug);
        $image='ProductCategory/thumbnail/'.$this->image;
        return new \Spatie\Searchable\SearchResult(
            $this,
            $this->title,
            $url,
            $this->content,
            $image
        );
    }

}
