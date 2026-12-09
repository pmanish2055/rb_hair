<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddMediaFieldsToBannersTable extends Migration
{
    public function up()
    {
        Schema::table('banners', function (Blueprint $table) {
            if (!Schema::hasColumn('banners', 'media_type')) {
                $table->string('media_type')->default('image')->after('image');
            }
            if (!Schema::hasColumn('banners', 'video')) {
                $table->string('video')->nullable()->after('media_type');
            }
        });
    }

    public function down()
    {
        Schema::table('banners', function (Blueprint $table) {
            if (Schema::hasColumn('banners', 'video')) {
                $table->dropColumn('video');
            }
            if (Schema::hasColumn('banners', 'media_type')) {
                $table->dropColumn('media_type');
            }
        });
    }
}
