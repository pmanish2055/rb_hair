<?php

namespace App\Models\Model\SuperAdmin\Rating;

use Illuminate\Database\Eloquent\Model;

class Rating extends Model
{
    protected $fillable=['trip_id','customer','rate','ip_address'];
}
