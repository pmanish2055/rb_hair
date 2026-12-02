<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class PagesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \Illuminate\Support\Facades\DB::table('pages')->insert(
            array(
                array(
                    'title'=> 'About Us',
                    'slug'=>'about-us',
                    'url'=>'page/about-us',
                ),
            ));

    }
}
