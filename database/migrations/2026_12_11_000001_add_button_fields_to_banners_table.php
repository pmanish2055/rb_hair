<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddButtonFieldsToBannersTable extends Migration
{
    public function up()
    {
        Schema::table('banners', function (Blueprint $table) {
            if (!Schema::hasColumn('banners', 'button_text')) {
                $table->string('button_text')->nullable()->after('content');
            }
            if (!Schema::hasColumn('banners', 'button_link')) {
                $table->string('button_link')->nullable()->after('button_text');
            }
            if (!Schema::hasColumn('banners', 'button2_text')) {
                $table->string('button2_text')->nullable()->after('button_link');
            }
            if (!Schema::hasColumn('banners', 'button2_link')) {
                $table->string('button2_link')->nullable()->after('button2_text');
            }
        });
    }

    public function down()
    {
        Schema::table('banners', function (Blueprint $table) {
            foreach (['button2_link', 'button2_text', 'button_link', 'button_text'] as $col) {
                if (Schema::hasColumn('banners', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
}
