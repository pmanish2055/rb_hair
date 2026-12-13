<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('section_banners')) {
            return;
        }

        Schema::table('section_banners', function (Blueprint $table) {
            $columns = [
                'page' => ['string', ['default' => 'home']],
                'zone' => ['string', ['default' => 'middle']],
                'anchor' => ['string', ['default' => 'page_top']],
                'layout' => ['string', ['default' => 'full_width']],
                'banner_width' => ['string', ['default' => 'contained']],
                'text_align' => ['string', ['default' => 'left']],
                'vertical_align' => ['string', ['default' => 'center']],
                'image_position' => ['string', ['default' => 'left']],
                'bg_color' => ['string', ['default' => 'cream']],
                'desktop_height' => ['string', ['default' => 'auto']],
                'mobile_height' => ['string', ['default' => 'auto']],
                'mobile_image' => ['string', ['nullable' => true]],
                'image_link' => ['string', ['nullable' => true]],
            ];

            foreach ($columns as $name => $definition) {
                if (!Schema::hasColumn('section_banners', $name)) {
                    [$type, $options] = $definition;
                    $column = $table->string($name);
                    if (!empty($options['nullable'])) {
                        $column->nullable();
                    }
                    if (isset($options['default'])) {
                        $column->default($options['default']);
                    }
                }
            }
        });

        Schema::table('section_banners', function (Blueprint $table) {
            if (!Schema::hasColumn('section_banners', 'start_date')) {
                $table->date('start_date')->nullable();
            }
            if (!Schema::hasColumn('section_banners', 'end_date')) {
                $table->date('end_date')->nullable();
            }
        });

        // Backfill legacy fixed placements onto the dynamic system.
        $legacyMap = [
            'home_after_services' => ['home', 'after_services', 'middle'],
            'home_before_cta' => ['home', 'before_cta', 'bottom'],
            'services_page' => ['services', 'page_top', 'top'],
            'products_page' => ['products', 'page_top', 'top'],
            'albums_page' => ['gallery', 'page_top', 'top'],
            'contact_page' => ['contact', 'page_top', 'top'],
        ];

        foreach ($legacyMap as $placement => $target) {
            DB::table('section_banners')
                ->where('placement', $placement)
                ->update([
                    'page' => $target[0],
                    'anchor' => $target[1],
                    'zone' => $target[2],
                    'layout' => 'full_width',
                    'vertical_align' => 'bottom',
                ]);
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('section_banners')) {
            return;
        }

        Schema::table('section_banners', function (Blueprint $table) {
            $columns = [
                'start_date', 'end_date', 'image_link', 'mobile_image',
                'mobile_height', 'desktop_height', 'bg_color', 'image_position',
                'vertical_align', 'text_align', 'banner_width', 'layout',
                'anchor', 'zone', 'page',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('section_banners', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
