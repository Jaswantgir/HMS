<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ambulance_bookings', function (Blueprint $table) {
            if (! Schema::hasColumn('ambulance_bookings', 'guest_access_token')) {
                $table->string('guest_access_token', 64)->nullable()->unique()->after('booking_number');
            }
        });

        Schema::table('blood_requests', function (Blueprint $table) {
            if (! Schema::hasColumn('blood_requests', 'guest_access_token')) {
                $table->string('guest_access_token', 64)->nullable()->unique()->after('request_number');
            }
        });

        Schema::table('blood_donations', function (Blueprint $table) {
            if (! Schema::hasColumn('blood_donations', 'guest_access_token')) {
                $table->string('guest_access_token', 64)->nullable()->unique()->after('registration_number');
            }
        });

        $this->backfillTokens('appointments', 'guest_access_token');
        $this->backfillTokens('ambulance_bookings', 'guest_access_token');
        $this->backfillTokens('blood_requests', 'guest_access_token');
        $this->backfillTokens('blood_donations', 'guest_access_token');
    }

    public function down(): void
    {
        Schema::table('ambulance_bookings', function (Blueprint $table) {
            if (Schema::hasColumn('ambulance_bookings', 'guest_access_token')) {
                $table->dropUnique(['guest_access_token']);
                $table->dropColumn('guest_access_token');
            }
        });

        Schema::table('blood_requests', function (Blueprint $table) {
            if (Schema::hasColumn('blood_requests', 'guest_access_token')) {
                $table->dropUnique(['guest_access_token']);
                $table->dropColumn('guest_access_token');
            }
        });

        Schema::table('blood_donations', function (Blueprint $table) {
            if (Schema::hasColumn('blood_donations', 'guest_access_token')) {
                $table->dropUnique(['guest_access_token']);
                $table->dropColumn('guest_access_token');
            }
        });
    }

    protected function backfillTokens(string $table, string $column): void
    {
        if (! Schema::hasTable($table) || ! Schema::hasColumn($table, $column)) {
            return;
        }

        DB::table($table)
            ->whereNull($column)
            ->orderBy('id')
            ->chunkById(100, function ($rows) use ($table, $column) {
                foreach ($rows as $row) {
                    DB::table($table)
                        ->where('id', $row->id)
                        ->update([$column => bin2hex(random_bytes(32))]);
                }
            });
    }
};
