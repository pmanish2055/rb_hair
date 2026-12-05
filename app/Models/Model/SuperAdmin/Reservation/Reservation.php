<?php

namespace App\Models\Model\SuperAdmin\Reservation;

use App\Helpers\DbHelper;
use App\Models\Model\SuperAdmin\Staff\Staff;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Input;

class Reservation extends Model
{
	protected $table = 'reservations';
    protected $fillable = [];
    protected $guarded = array('id', 'created_at', 'updated_at', 'order');

    public function booking_time()
    {
        return $this->belongsTo('App\Models\Model\SuperAdmin\Time\Time','time_id');
    }

    public static function createModel($data) {

        $model = new Reservation($data);

        $model->order = DbHelper::nextSortOrder($model->table);

        $model->status = "active";

     // dd($model);

        $model->save();
        return $model;
    }
    public static function createdisableTimeModel($data){
        // dd("here");
        $model = new Reservation($data);

        $model->order = DbHelper::nextSortOrder($model->table);

     // dd($model);

        $model->save();
    }

    public function staff()
    {
        return $this->belongsTo(Staff::class, 'stylist_id');
    }
    
}
