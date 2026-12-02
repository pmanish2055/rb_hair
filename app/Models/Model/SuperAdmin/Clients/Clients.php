<?php

namespace App\Models\Model\SuperAdmin\Clients;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;
use App\Helpers\DbHelper;
use Illuminate\Support\Facades\Input;


class Clients extends Model
{
    protected $table = 'clients';
    protected $fillable = [];
     protected $guarded = array('id', 'created_at', 'updated_at', 'order');
     
      public static function createModel($data) {

        $model = new Clients($data);

        $model->order = DbHelper::nextSortOrder($model->table);

        $model->price = $model->current_price;

        $model->total_service = $model->total_service + 1;

        // dd($model);

        $model->save();


    }
      public static function updateModel($id) {

        // dd("here");

        $inputs = Input::all();

        $model = Clients::find($id);

        $model->fill($inputs);
        $model->price = $model->current_price + $model->price;
        $model->total_service = $model->total_service + 1;

        dd($model);

        $model->save();


    }
    public static function deleteModel() {

        $models = Clients::whereIn('id', Input::get('id'))->get(array('id'));

        return Clients::whereIn('id', Input::get('id'))->delete();

    }
}
