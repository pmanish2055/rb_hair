<?php

namespace App\Models\Model\SuperAdmin\Menu;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;

class Nav extends Model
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
    protected $fillable=['title','nav_icon','parent_id','slug','url','image','type','type_id','order','show_image','status'];
    protected function getStatusTextAttribute()
    {
        return  ucwords(str_replace( '_', ' ',$this->status));
    }
    public function childs()
    {
        return $this->hasMany('App\Models\Model\SuperAdmin\Menu\Nav','parent_id');
    }
}
