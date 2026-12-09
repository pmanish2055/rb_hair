<?php

namespace App\Models\Model\SuperAdmin\Notice;

use Illuminate\Database\Eloquent\Model;

class Notice extends Model
{
    protected $fillable = ['title', 'link', 'status', 'order'];
}
