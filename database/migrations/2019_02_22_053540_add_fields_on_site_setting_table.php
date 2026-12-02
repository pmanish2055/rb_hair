<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddFieldsOnSiteSettingTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->string('image_1')->nullable()->after('iso_image');
            $table->string('image_2')->nullable()->after('image_1');
            $table->string('cloud_1')->nullable()->after('image_2');
            $table->string('cloud_2')->nullable()->after('cloud_1');
            $table->string('cloud_3')->nullable()->after('cloud_2');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn('image_1');
            $table->dropColumn('image_2');
            $table->dropColumn('cloud_1');
            $table->dropColumn('cloud_2');
            $table->dropColumn('cloud_3');
        });
    }
}
