<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePhorestIntegration extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('phorest_settings')) {
            Schema::create('phorest_settings', function (Blueprint $table) {
                $table->increments('id');
                $table->boolean('enabled')->default(false);
                $table->string('base_url')->nullable();
                $table->string('business_id')->nullable();
                $table->string('branch_id')->nullable();
                $table->string('username')->nullable();
                $table->string('password')->nullable();
                $table->boolean('fail_open')->default(true);
                $table->text('last_test_message')->nullable();
                $table->timestamp('last_tested_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('phorest_settings');
    }
}
