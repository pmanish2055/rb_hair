<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class NavsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \Illuminate\Support\Facades\DB::table('navs')->insert(
            array(
                    array(
                        'title'=> 'Mega Menu',
                        'show_image'=>'yes',
                        'status'=>'active',
                    ),
                    array(
                        'title'=> 'Footer',
                        'show_image'=>'yes',
                        'status'=>'active',
                        ),
                array(
                    'title'=> 'Quick Menu',
                    'show_image'=>'yes',
                    'status'=>'active',
                )
                ));
    }
}
