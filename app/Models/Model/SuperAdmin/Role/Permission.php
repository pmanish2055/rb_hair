<?php

namespace App\Models\Model\SuperAdmin\Role;

use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    protected $fillable = ['name', 'slug', 'group'];

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'permission_role');
    }
}
