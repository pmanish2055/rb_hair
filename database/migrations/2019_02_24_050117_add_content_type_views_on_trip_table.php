<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddContentTypeViewsOnTripTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('trips')) {
            return;
        }

        Schema::table('trips', function (Blueprint $table) {
            if (!Schema::hasColumn('trips', 'content')) {
                $table->text('content')->nullable()->after('slug');
            }
            if (!Schema::hasColumn('trips', 'trip_type')) {
                $table->enum('trip_type', ['hot', 'new', 'none'])->default('none')->nullable()->after('slug');
            }
            if (!Schema::hasColumn('trips', 'views')) {
                $table->integer('views')->default(1)->nullable()->after('season');
            }
        });
    }

    public function down()
    {
        if (!Schema::hasTable('trips')) {
            return;
        }

        Schema::table('trips', function (Blueprint $table) {
            $columns = ['content', 'trip_type', 'views'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('trips', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
}
