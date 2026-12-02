<?php

namespace App\Models\Model\SuperAdmin\Product;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;

class CategoryGallery extends Model
{
  
    protected $fillable=['category_id','title','slug','image','status','order'];
    protected function getStatusTextAttribute()
    {
        return  ucwords(str_replace( '_', ' ',$this->status));
    }
}
