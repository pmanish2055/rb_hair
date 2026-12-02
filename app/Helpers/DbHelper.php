<?php
namespace App\Helpers;
use Illuminate\Support\Facades\DB;
class DbHelper{
    public static function nextSortOrder($table) {
        return DB::table($table)->max('order') + 1;
    }
    public static function fileName($file) {
        $explode = explode(".", stripslashes($file));
        return $explode[sizeof($explode) - 2];
    }
}

