<?php

namespace App\Models\Model\SuperAdmin\Blog;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;

class BlogCategory extends Model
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
    
    public function blogs()
    {
        return $this->hasMany('App\Models\Model\SuperAdmin\Blog\Blog','category_id');
    }
}


