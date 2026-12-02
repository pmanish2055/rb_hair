<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Input;

class SortableController extends Controller
{
    public function sortable()
    {
        $orders = explode(',', Input::get('orders'));
        $ids_order = Input::get('ids_order');
//        return $ids_order;
        $ids_order = str_replace('sortable%5B%5D=', '', $ids_order);
//        $ids_order = substr($ids_order, 1);
        $ids_order = explode('&', $ids_order);
        for ($i = 0; $i < sizeof($ids_order); $i++) {
            DB::table(Input::get('table'))
                ->where('id', $ids_order[$i])
                ->update(array('order' => $orders[$i]));
        }
    }
}
