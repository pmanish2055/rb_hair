<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CountriesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \Illuminate\Support\Facades\DB::table('countries')->insert(
            array(
                array(
                    'name'=> 'Nepal',
                    'iso_code_2'=> 'NE',
                    'iso_code_3'=> 'NEP',
                ),
                array(
                    'name'=> 'India',
                    'iso_code_2'=> 'IN',
                    'iso_code_3'=> 'IND',
                )
        ));
    }
}
