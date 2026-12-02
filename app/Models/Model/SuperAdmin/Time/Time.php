<?php

namespace App\Models\Model\SuperAdmin\Time;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;

class Time extends Model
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
    protected $fillable=['id','title','slug','seo_title','seo_keywords','seo_description','status','order'];
     public function reservations()
    {
        return $this->hasMany('App\Models\Model\SuperAdmin\Reservation\Reservation','time_id');
    }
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
