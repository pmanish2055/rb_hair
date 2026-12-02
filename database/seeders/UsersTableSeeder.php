<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \Illuminate\Support\Facades\DB::table('users')->insert(
            array(
                array(
                    'name'=> 'Super Admin',
                    'email'=> 'superadmin@gmail.com',
                    'username'=> 'superadmin',
                    'status'=> 'active',
                    'role'=>'superadmin',
                    'password'=> bcrypt('admin'),
                )
            ));
    }
}
