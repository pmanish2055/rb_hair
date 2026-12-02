<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddActivityOnTripTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('trips')) {
            return;
        }

        Schema::table('trips', function (Blueprint $table) {
            if (!Schema::hasColumn('trips', 'activity')) {
                $table->string('activity')->nullable()->after('category');
            }
        });
    }

    public function down()
    {
        if (!Schema::hasTable('trips')) {
            return;
        }

        Schema::table('trips', function (Blueprint $table) {
            if (Schema::hasColumn('trips', 'activity')) {
                $table->dropColumn('activity');
            }
        });
    }
}
