<?php

namespace App\Models\Model\SuperAdmin\Service;

use Illuminate\Database\Eloquent\Model;

class BookDate extends Model
{
    protected $fillable=['service_id','service_time','start_date','end_date','status','order'];
    protected function getStatusTextAttribute()
    {
        return  ucwords(str_replace( '_', ' ',$this->status));
    }
    public function service()
    {
        return $this->belongsTo('App\Models\Model\SuperAdmin\Service\Service','service_id');
    }
}
