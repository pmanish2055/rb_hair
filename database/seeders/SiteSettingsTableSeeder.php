<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class SiteSettingsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \Illuminate\Support\Facades\DB::table('site_settings')->insert(
            array(
                array(
                    'title'=> 'Site Settings',
                    'slug'=>'site-settings',
                ),
            ));
    }
}
