<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddFieldsOnTripTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('trips')) {
            return;
        }

        Schema::table('trips', function (Blueprint $table) {
            foreach ([
                'price' => fn($t) => $t->string('price')->nullable()->after('one_day_trip'),
                'days' => fn($t) => $t->string('days')->nullable()->after('price'),
                'nights' => fn($t) => $t->string('nights')->nullable()->after('days'),
                'group_size' => fn($t) => $t->string('group_size')->nullable()->after('nights'),
                'max_altitude' => fn($t) => $t->string('max_altitude')->nullable()->after('group_size'),
                'season' => fn($t) => $t->string('season')->nullable()->after('max_altitude'),
            ] as $col => $cb) {
                if (!Schema::hasColumn('trips', $col)) {
                    $cb($table);
                }
            }
        });
    }

    public function down()
    {
        if (!Schema::hasTable('trips')) {
            return;
        }
        Schema::table('trips', function (Blueprint $table) {
            foreach (['season','max_altitude','group_size','nights','days','price'] as $col) {
                if (Schema::hasColumn('trips', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
}
