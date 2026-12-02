<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddFieldsOnTripTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('trips', function (Blueprint $table) {
            $table->string('price')->nullable()->after('one_day_trip');
            $table->string('days')->nullable()->after('price');
            $table->string('nights')->nullable()->after('days');
            $table->string('group_size')->nullable()->after('nights');
            $table->string('max_altitude')->nullable()->after('group_size');
            $table->string('season')->nullable()->after('max_altitude');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('trips', function (Blueprint $table) {
            $table->dropColumn('price');
            $table->dropColumn('days');
            $table->dropColumn('nights');
            $table->dropColumn('group_size');
            $table->dropColumn('max_altitude');
            $table->dropColumn('season');
        });
    }
}
