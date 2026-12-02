<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddContentTypeViewsOnTripTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('trips', function (Blueprint $table) {
            $table->text('content')->nullable()->after('slug');
            $table->enum('trip_type',['hot','new','none'])->default('none')->nullable()->after('slug');
            $table->integer('views')->default(1)->nullable()->after('season');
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
            $table->dropColumn('content');
            $table->dropColumn('trip_type');
            $table->dropColumn('views');
        });
    }
}
