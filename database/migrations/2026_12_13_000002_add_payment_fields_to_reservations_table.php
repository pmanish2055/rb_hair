<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('reservations')) {
            return;
        }

        Schema::table('reservations', function (Blueprint $table) {
            if (!Schema::hasColumn('reservations', 'payment_status')) {
                $table->string('payment_status', 20)->default('unpaid');
            }
            if (!Schema::hasColumn('reservations', 'payment_intent_id')) {
                $table->string('payment_intent_id')->nullable();
            }
            if (!Schema::hasColumn('reservations', 'payment_amount')) {
                $table->decimal('payment_amount', 10, 2)->nullable();
            }
            if (!Schema::hasColumn('reservations', 'payment_currency')) {
                $table->string('payment_currency', 8)->nullable();
            }
            if (!Schema::hasColumn('reservations', 'payment_method')) {
                $table->string('payment_method', 50)->nullable();
            }
            if (!Schema::hasColumn('reservations', 'paid_at')) {
                $table->timestamp('paid_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('reservations')) {
            return;
        }

        Schema::table('reservations', function (Blueprint $table) {
            foreach ([
                'paid_at',
                'payment_method',
                'payment_currency',
                'payment_amount',
                'payment_intent_id',
                'payment_status',
            ] as $column) {
                if (Schema::hasColumn('reservations', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
