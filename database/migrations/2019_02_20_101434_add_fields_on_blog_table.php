<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddFieldsOnBlogTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('blogs')) {
            return;
        }

        Schema::table('blogs', function (Blueprint $table) {
            if (!Schema::hasColumn('blogs', 'views')) {
                $table->integer('views')->default(1)->nullable()->after('content');
            }
        });
    }

    public function down()
    {
        if (!Schema::hasTable('blogs')) {
            return;
        }
        Schema::table('blogs', function (Blueprint $table) {
            if (Schema::hasColumn('blogs', 'views')) {
                $table->dropColumn('views');
            }
        });
    }
}
