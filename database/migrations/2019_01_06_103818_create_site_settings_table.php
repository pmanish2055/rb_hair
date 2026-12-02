<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSiteSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('site_settings')) {
            return;
        }
        Schema::create('site_settings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->text('title')->nullable();
            $table->text('slug')->nullable();
            $table->text('email')->nullable();
            $table->text('email_2')->nullable();
            $table->text('tel_no')->nullable();
            $table->text('tel_no_2')->nullable();
            $table->text('mobile_no')->nullable();
            $table->text('mobile_no_2')->nullable();
            $table->text('fax')->nullable();
            $table->text('address')->nullable();
            $table->text('address_2')->nullable();
            $table->text('post_code')->nullable();
            $table->text('facebook')->nullable();
            $table->text('instagram')->nullable();
            $table->text('twitter')->nullable();
            $table->text('google_plus')->nullable();
            $table->text('skype')->nullable();
            $table->text('linkedin')->nullable();
            $table->text('youtube')->nullable();
            $table->text('banner_title')->nullable();
            $table->string('banner_url')->nullable();
            $table->string('footer_title')->nullable();
            $table->text('footer_content')->nullable();
            $table->text('contact_title')->nullable();
            $table->text('contact_content')->nullable();
            $table->string('subscribe_title')->nullable();
            $table->text('subscribe_content')->nullable();
            $table->text('image')->nullable();
            $table->text('secondary_address')->nullable();
            $table->text('footer_image')->nullable();
            $table->text('iso_image')->nullable();
            $table->text('seo_title')->nullable();
            $table->text('seo_keywords')->nullable();
            $table->text('seo_description')->nullable();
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
        Schema::dropIfExists('site_settings');
    }
}
