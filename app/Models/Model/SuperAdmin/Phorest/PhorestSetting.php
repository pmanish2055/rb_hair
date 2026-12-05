<?php

namespace App\Models\Model\SuperAdmin\Phorest;

use Illuminate\Database\Eloquent\Model;

class PhorestSetting extends Model
{
    protected $table = 'phorest_settings';
    protected $fillable = [
        'enabled', 'base_url', 'business_id', 'branch_id', 'username', 'password', 'fail_open', 'last_test_message', 'last_tested_at'
    ];

    public static function current()
    {
        $row = self::first();
        if (!$row) {
            $row = self::create([
                'enabled' => false,
                'base_url' => config('phorest.base_url'),
                'fail_open' => true,
            ]);
        }
        return $row;
    }
}
