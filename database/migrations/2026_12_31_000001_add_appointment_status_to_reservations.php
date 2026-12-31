<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddAppointmentStatusToReservations extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('reservations', 'appointment_status')) {
            Schema::table('reservations', function (Blueprint $table) {
                $table->string('appointment_status')->default('pending')->after('is_approved');
            });
        }

        if (!Schema::hasColumn('reservations', 'completed_at')) {
            Schema::table('reservations', function (Blueprint $table) {
                $table->timestamp('completed_at')->nullable()->after('paid_at');
            });
        }

        // Backfill from existing flags: approved bookings are confirmed,
        // everything else stays pending.
        DB::table('reservations')
            ->where('is_approved', 'yes')
            ->where(function ($query) {
                $query->whereNull('appointment_status')->orWhere('appointment_status', 'pending');
            })
            ->update(['appointment_status' => 'confirmed']);
    }

    public function down()
    {
        Schema::table('reservations', function (Blueprint $table) {
            if (Schema::hasColumn('reservations', 'completed_at')) {
                $table->dropColumn('completed_at');
            }
            if (Schema::hasColumn('reservations', 'appointment_status')) {
                $table->dropColumn('appointment_status');
            }
        });
    }
}
