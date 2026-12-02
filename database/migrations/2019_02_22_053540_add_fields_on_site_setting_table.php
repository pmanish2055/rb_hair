<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddFieldsOnSiteSettingTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('site_settings')) {
            return;
        }

        Schema::table('site_settings', function (Blueprint $table) {
            foreach ([
                'image_1' => fn($t) => $t->string('image_1')->nullable()->after('iso_image'),
                'image_2' => fn($t) => $t->string('image_2')->nullable()->after('image_1'),
                'cloud_1' => fn($t) => $t->string('cloud_1')->nullable()->after('image_2'),
                'cloud_2' => fn($t) => $t->string('cloud_2')->nullable()->after('cloud_1'),
                'cloud_3' => fn($t) => $t->string('cloud_3')->nullable()->after('cloud_2'),
            ] as $col => $cb) {
                if (!Schema::hasColumn('site_settings', $col)) {
                    $cb($table);
                }
            }
        });
    }

    public function down()
    {
        if (!Schema::hasTable('site_settings')) {
            return;
        }
        Schema::table('site_settings', function (Blueprint $table) {
            foreach (['cloud_3','cloud_2','cloud_1','image_2','image_1'] as $col) {
                if (Schema::hasColumn('site_settings', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
}
