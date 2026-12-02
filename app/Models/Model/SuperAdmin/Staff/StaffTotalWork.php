<?php

namespace App\Models\Model\SuperAdmin\Staff;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;
use App\Helpers\DbHelper;
use Illuminate\Support\Facades\Input;
use DB;

class StaffTotalWork extends Model
{
    protected $table = 'staffs_total_works';
    protected $fillable = [];
     protected $guarded = array('id', 'created_at', 'updated_at', 'order');
     
      public static function createModel($data) {

        $model = new StaffTotalWork($data);

        $model->order = DbHelper::nextSortOrder($model->table);

        $model->work_status = "yes";

        // dd($model);

        $model->save();


    }
      public static function updateModel($id) {

        $inputs = Input::all();

        $model = StaffTotalWork::find($id);

        $model->fill($inputs);

        $model->save();


    }
}
