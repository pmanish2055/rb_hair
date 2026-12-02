<?php

namespace App\Models\Model\SuperAdmin\User;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    protected $table='users';
    protected $fillable=['name','username','role','status','phone','branch','gender','address','image','password','email'];
    protected function getStatusTextAttribute()
    {
        return  ucwords(str_replace( '_', ' ',$this->status));
    }
    protected function getRoleTextAttribute()
    {
        return  ucfirst($this->role);
    }

}
