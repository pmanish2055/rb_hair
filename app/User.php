<?php

namespace App;

use App\Models\Model\SuperAdmin\Role\Role;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'username', 'role', 'status', 'phone',
        'branch', 'gender', 'address', 'image',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'role_user', 'user_id', 'role_id');
    }

    public function isSuperAdmin()
    {
        if ($this->role === 'superadmin') return true;
        return $this->roles()->where('slug', 'superadmin')->exists();
    }

    public function hasRole($slug)
    {
        if (is_array($slug)) {
            foreach ($slug as $s) if ($this->hasRole($s)) return true;
            return false;
        }
        if ($this->role === $slug) return true;
        return $this->roles()->where('slug', $slug)->exists();
    }

    public function hasPermission($slug)
    {
        if ($this->isSuperAdmin()) return true;
        return $this->roles()->whereHas('permissions', function ($q) use ($slug) {
            $q->where('slug', $slug);
        })->exists();
    }
}
