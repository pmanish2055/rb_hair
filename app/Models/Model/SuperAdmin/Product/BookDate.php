<?php

namespace App\Models\Model\SuperAdmin\Product;

use Illuminate\Database\Eloquent\Model;

class BookDate extends Model
{
    protected $fillable=['product_id','start_date','end_date','price','status','order'];
    protected function getStatusTextAttribute()
    {
        return  ucwords(str_replace( '_', ' ',$this->status));
    }
    public function trip()
    {
        return $this->belongsTo('App\Models\Model\SuperAdmin\Product\Product','product_id');
    }
}
