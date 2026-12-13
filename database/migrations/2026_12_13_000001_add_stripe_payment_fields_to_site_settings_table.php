<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('site_settings')) {
            return;
        }

        Schema::table('site_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('site_settings', 'stripe_enabled')) {
                $table->string('stripe_enabled', 8)->default('no');
            }
            if (!Schema::hasColumn('site_settings', 'stripe_mode')) {
                $table->string('stripe_mode', 10)->default('test');
            }
            if (!Schema::hasColumn('site_settings', 'stripe_publishable_key')) {
                $table->text('stripe_publishable_key')->nullable();
            }
            if (!Schema::hasColumn('site_settings', 'stripe_secret_key')) {
                $table->text('stripe_secret_key')->nullable();
            }
            if (!Schema::hasColumn('site_settings', 'stripe_webhook_secret')) {
                $table->text('stripe_webhook_secret')->nullable();
            }
            if (!Schema::hasColumn('site_settings', 'stripe_currency')) {
                $table->string('stripe_currency', 8)->default('aud');
            }
            if (!Schema::hasColumn('site_settings', 'stripe_deposit_amount')) {
                $table->decimal('stripe_deposit_amount', 10, 2)->default(0);
            }
            if (!Schema::hasColumn('site_settings', 'stripe_description')) {
                $table->text('stripe_description')->nullable();
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('site_settings')) {
            return;
        }

        Schema::table('site_settings', function (Blueprint $table) {
            foreach ([
                'stripe_description',
                'stripe_deposit_amount',
                'stripe_currency',
                'stripe_webhook_secret',
                'stripe_secret_key',
                'stripe_publishable_key',
                'stripe_mode',
                'stripe_enabled',
            ] as $column) {
                if (Schema::hasColumn('site_settings', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
