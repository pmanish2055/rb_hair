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
            if (!Schema::hasColumn('reservations', 'payment_token')) {
                $table->string('payment_token', 64)->nullable()->unique();
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('reservations') || !Schema::hasColumn('reservations', 'payment_token')) {
            return;
        }

        Schema::table('reservations', function (Blueprint $table) {
            $table->dropColumn('payment_token');
        });
    }
};
