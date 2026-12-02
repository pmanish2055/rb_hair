<?php

namespace App\Models\Model\SuperAdmin\Staff;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;
use App\Helpers\DbHelper;
use App\Models\Model\SuperAdmin\Reservation\Reservation;
use Illuminate\Support\Facades\Input;

class Staff extends Model
{
    protected $table = 'staffs';
    protected $fillable = [];
    protected $guarded = array('id', 'created_at', 'updated_at', 'order');


      public static function createModel($data) {

        $model = new Staff($data);

        $model->order = DbHelper::nextSortOrder($model->table);

        $model->save();

    }
   
    
    public static function updateModel($id) {

        $inputs = Input::all();

        $model = Staff::find($id);

        $model->fill($inputs);

        $model->save();


    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'stylist_id');
    }
}
