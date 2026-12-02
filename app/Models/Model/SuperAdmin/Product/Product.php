<?php

namespace App\Models\Model\SuperAdmin\Product;

use App\Models\Model\SuperAdmin\SiteSetting\SiteSetting;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;
use Spatie\Searchable\Searchable;
use Spatie\Searchable\SearchResult;

class Product extends Model implements Searchable
{

    protected $fillable=['title','slug','image','category','sale_price','popular_product','price','content','product_type','views','seo_title','seo_keywords','seo_description','status','order'];
    protected function getStatusTextAttribute()
    {
        return  ucwords(str_replace( '_', ' ',$this->status));
    }
    public function bookDate()
    {
        return $this->hasMany('App\Models\Model\SuperAdmin\Product\BookDate','product_id');
    }
    public function getSearchResult(): SearchResult
    {
        $url = route('product', $this->slug);
        $image='Product/thumbnail/'.$this->image;
        return new \Spatie\Searchable\SearchResult(
            $this,
            $this->title,
            $url,
            $this->content,
            $image
        );
    }
}
