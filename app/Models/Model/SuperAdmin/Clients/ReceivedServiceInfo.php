<?php

namespace App\Models\Model\SuperAdmin\Clients;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;
use App\Helpers\DbHelper;
use Illuminate\Support\Facades\Input;


class ReceivedServiceInfo extends Model
{
    protected $table = 'info_received_services';
    protected $fillable = [];
     protected $guarded = array('id', 'created_at', 'updated_at', 'order');
     
      public static function createModel($dataReceived) {

        $model = new ReceivedServiceInfo($dataReceived);

        $model->order = DbHelper::nextSortOrder($model->table);

        // dd($model);

        $model->save();


    }
    //   public static function updateModel($id) {

    //     $inputs = Input::all();

    //     $model = ReceivedServiceInfo::find($id);

    //     $model->fill($inputs);
    //     $model->service_categories = implode('; ', Input::get('service_categories'));
    //     $model->price = $model->current_price + $model->price;
    //     $model->total_service = $model->total_service + 1;

    //     // dd($model);

    //     $model->save();


    // }
}
