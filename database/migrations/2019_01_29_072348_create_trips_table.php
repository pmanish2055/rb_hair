<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTripsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('trips')) {
            return;
        }
        Schema::create('trips', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->text('title')->nullable();
            $table->text('slug')->nullable();
            $table->text('image')->nullable();
            $table->text('itinerary_overview')->nullable();
            $table->text('itinerary_details')->nullable();
            $table->text('cost_includes')->nullable();
            $table->text('cost_excludes')->nullable();
            $table->text('include_exclude')->nullable();
            $table->text('destination')->nullable();
            $table->text('category')->nullable();
            $table->text('route_map')->nullable();
            $table->text('top_image')->nullable();
            $table->enum('top_tour',['yes','no'])->nullable();
            $table->enum('popular_trek',['yes','no'])->nullable();
            $table->enum('one_day_trip',['yes','no'])->nullable();
            $table->text('seo_title')->nullable();
            $table->text('seo_keywords')->nullable();
            $table->text('seo_description')->nullable();
            $table->enum('status',['active','in_active'])->nullable();
            $table->text('order')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('trips');
    }
}
