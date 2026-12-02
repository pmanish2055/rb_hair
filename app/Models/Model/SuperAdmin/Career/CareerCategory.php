<?php

namespace App\Models\Model\SuperAdmin\Career;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;

class CareerCategory extends Model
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
    protected $fillable=['title','slug'];
    public function careers()
    {
        return $this->hasMany('App\Models\Model\SuperAdmin\Career\Career','category_id');
    }
}


