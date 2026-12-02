<?php

namespace App\Models\Model\SuperAdmin\Faq;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;

class FaqCategory extends Model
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
    protected $fillable=['parent_id','title','slug','content','image','seo_title','seo_keywords','seo_description','status','order'];
    protected function getStatusTextAttribute()
    {
        return  ucwords(str_replace( '_', ' ',$this->status));
    }
    public function childs()
    {
        return $this->hasMany('App\Models\Model\SuperAdmin\Faq\FaqCategory','parent_id');
    }
    public function faqs()
    {
        return $this->hasMany('App\Models\Model\SuperAdmin\Faq\Faq','category_id');
    }
}
