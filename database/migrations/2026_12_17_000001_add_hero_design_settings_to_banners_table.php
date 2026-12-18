<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddHeroDesignSettingsToBannersTable extends Migration
{
    public function up()
    {
        Schema::table('banners', function (Blueprint $table) {
            if (!Schema::hasColumn('banners', 'subtitle')) {
                $table->string('subtitle')->nullable();
            }
            if (!Schema::hasColumn('banners', 'highlight_text')) {
                $table->string('highlight_text')->nullable();
            }
            if (!Schema::hasColumn('banners', 'additional_text')) {
                $table->string('additional_text')->nullable();
            }
            if (!Schema::hasColumn('banners', 'hero_facts')) {
                $table->json('hero_facts')->nullable();
            }
            if (!Schema::hasColumn('banners', 'hero_settings')) {
                $table->json('hero_settings')->nullable();
            }
        });
    }

    public function down()
    {
        Schema::table('banners', function (Blueprint $table) {
            foreach (['hero_settings', 'hero_facts', 'additional_text', 'highlight_text', 'subtitle'] as $column) {
                if (Schema::hasColumn('banners', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
}
