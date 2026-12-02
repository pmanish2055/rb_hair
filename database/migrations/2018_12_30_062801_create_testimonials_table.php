<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTestimonialsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('testimonials')) {
            return;
        }
        Schema::create('testimonials', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->text('country')->nullable();
            $table->text('name')->nullable();
            $table->text('slug')->nullable();
            $table->text('email')->nullable();
            $table->text('image')->nullable();
            $table->text('content')->nullable();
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
        Schema::dropIfExists('testimonials');
    }
}
