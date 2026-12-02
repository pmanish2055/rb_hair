<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddFieldsOnUserTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->nullable()->after('email')->unique();
            $table->enum('role',['superadmin','moderator','others'])->after('username')->nullable();
            $table->enum('status',['active','in_active'])->after('remember_token')->nullable();
            $table->text('phone')->after('status')->nullable();
            $table->enum('gender',['male','female','others'])->after('phone')->nullable();
            $table->text('address')->after('gender')->nullable();
            $table->text('image')->after('gender')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {

        });
    }
}
