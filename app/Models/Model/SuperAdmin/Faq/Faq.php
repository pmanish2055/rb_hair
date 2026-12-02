<?php

namespace App\Models\Model\SuperAdmin\Faq;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;

class Faq extends Model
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
    protected $fillable=['category_id','title','slug','content','status','order'];
    protected function getStatusTextAttribute()
    {
        return  ucwords(str_replace( '_', ' ',$this->status));
    }
    public function faq_category()
    {
        return $this->belongsTo('App\Models\Model\SuperAdmin\Faq\FaqCategory','category_id');
    }
}
