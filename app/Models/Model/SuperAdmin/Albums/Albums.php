<?php

namespace App\Models\Model\SuperAdmin\Albums;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;

class Albums extends Model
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
    protected $fillable=['service_id','title','slug','content','image','seo_title','seo_keywords','seo_description','status','order'];
    protected function getStatusTextAttribute()
    {
        return  ucwords(str_replace( '_', ' ',$this->status));
    }
    public function service()
    {
        return $this->belongsTo('App\Models\Model\SuperAdmin\Service\Service','service_id');
    }
    public function gallery()
    {
        return $this->hasMany('App\Models\Model\SuperAdmin\Gallery\Gallery','album_id');
    }
}
