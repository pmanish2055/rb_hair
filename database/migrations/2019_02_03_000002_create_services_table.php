<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateServicesTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('services')) {
            return;
        }
        Schema::create('services', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('title')->nullable();
            $table->string('slug')->nullable();
            $table->string('image')->nullable();
            $table->string('popular_service')->nullable();
            $table->string('category')->nullable();
            $table->string('price')->nullable();
            $table->text('content')->nullable();
            $table->string('service_type')->nullable();
            $table->integer('views')->default(0)->nullable();
            $table->string('seo_title')->nullable();
            $table->text('seo_keywords')->nullable();
            $table->text('seo_description')->nullable();
            $table->string('status')->nullable();
            $table->integer('order')->nullable();
            $table->string('time_to_perform')->nullable();
            $table->string('time_measure')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('services');
    }
}
