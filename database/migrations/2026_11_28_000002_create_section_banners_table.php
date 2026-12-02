<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSectionBannersTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('section_banners')) {
            Schema::create('section_banners', function (Blueprint $table) {
                $table->increments('id');
                $table->string('title');
                $table->string('subtitle')->nullable();
                $table->text('content')->nullable();
                $table->string('image')->nullable();
                $table->string('button_text')->nullable();
                $table->string('button_link')->nullable();
                $table->string('placement')->default('home_after_services');
                $table->string('status')->default('active');
                $table->integer('order')->default(0);
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('section_banners');
    }
}
