<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class ExperienceContentFromSubtitle extends Migration
{
    /**
     * The Experience section description moves from the single-line
     * subtitle field to the multi-paragraph content field so it can
     * hold several paragraphs. Copy the current subtitle text into
     * content where content is still empty.
     */
    public function up()
    {
        if (\Illuminate\Support\Facades\Schema::hasTable('homepage_sections')) {
            DB::table('homepage_sections')
                ->where('page', 'home')
                ->where('section_key', 'experience')
                ->where(function ($query) {
                    $query->whereNull('content')->orWhere('content', '');
                })
                ->whereNotNull('subtitle')
                ->where('subtitle', '!=', '')
                ->update([
                    'content' => DB::raw('subtitle'),
                    'updated_at' => now(),
                ]);
        }
    }

    public function down()
    {
        // Content was copied from subtitle; nothing to roll back.
    }
}
