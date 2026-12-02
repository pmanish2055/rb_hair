<?php

namespace App\Models\Model\SuperAdmin\PickUp;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;
use App\Helpers\DbHelper;
use Illuminate\Support\Facades\Input;


class PickUp extends Model
{
    protected $table = 'pickup_payments';
    protected $fillable = [];
    protected $guarded = array('id', 'created_at', 'updated_at', 'order');
     
    public static function createModel($data) {

        $model = new PickUp($data);

        $model->order = DbHelper::nextSortOrder($model->table);

        $model->save();
    }
}
