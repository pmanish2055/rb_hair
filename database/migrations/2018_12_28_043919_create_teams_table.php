<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTeamsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('teams')) {
            return;
        }
        Schema::create('teams', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->text('name')->nullable();
            $table->text('slug')->nullable();
            $table->text('description')->nullable();
            $table->text('image')->nullable();
            $table->text('designation')->nullable();
            $table->enum('status',['active','in_active'])->nullable();
            $table->text('facebook')->nullable();
            $table->text('twitter')->nullable();
            $table->text('skype')->nullable();
            $table->text('instagram')->nullable();
            $table->text('google_plus')->nullable();
            $table->text('phone')->nullable();
            $table->text('order')->nullable();
            $table->enum('type',['board_of_director','management_team'])->default('management_team');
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
        Schema::dropIfExists('teams');
    }
}
