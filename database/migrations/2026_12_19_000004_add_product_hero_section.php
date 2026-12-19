<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddProductHeroSection extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('homepage_sections')) {
            return;
        }

        DB::table('homepage_sections')->updateOrInsert(
            ['page' => 'product', 'section_key' => 'hero'],
            [
                'label' => 'Product Description — Breadcrumb Background',
                'eyebrow' => null,
                'title' => null,
                'subtitle' => null,
                'content' => null,
                'image' => null,
                'button_text' => null,
                'button_link' => null,
                'button2_text' => null,
                'button2_link' => null,
                'settings' => null,
                'status' => 'active',
                'sort_order' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }

    public function down()
    {
        if (Schema::hasTable('homepage_sections')) {
            DB::table('homepage_sections')
                ->where('page', 'product')
                ->where('section_key', 'hero')
                ->delete();
        }
    }
}
