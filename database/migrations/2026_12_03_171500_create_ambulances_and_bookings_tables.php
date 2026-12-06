<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('ambulances')) {
            Schema::create('ambulances', function (Blueprint $table) {
                $table->id();
                $table->string('code')->unique();
                $table->string('name');
                $table->string('type'); // BLS, ALS, ICU, Neonatal, etc.
                $table->string('status')->default('available'); // available | booked | unavailable
                $table->string('location')->nullable();
                $table->string('image_path')->nullable();
                $table->json('equipment')->nullable();
                $table->string('vehicle_number')->nullable();
                $table->text('description')->nullable();
                $table->boolean('is_active')->default(true);
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('ambulance_bookings')) {
            Schema::create('ambulance_bookings', function (Blueprint $table) {
                $table->id();
                $table->string('booking_number')->unique();
                $table->foreignId('ambulance_id')->nullable()->constrained('ambulances')->nullOnDelete();
                $table->string('patient_name');
                $table->unsignedTinyInteger('patient_age')->nullable();
                $table->string('gender')->nullable();
                $table->string('contact_number');
                $table->string('emergency_contact')->nullable();
                $table->string('pickup_address');
                $table->string('destination_address');
                $table->string('emergency_type')->nullable();
                $table->string('required_ambulance_type')->nullable();
                $table->dateTime('booking_at');
                $table->text('medical_information')->nullable();
                $table->string('booker_name');
                $table->string('booker_relationship')->nullable();
                $table->string('status')->default('pending'); // pending|confirmed|dispatched|completed|cancelled
                $table->text('admin_notes')->nullable();
                $table->foreignId('handled_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('dispatched_at')->nullable();
                $table->timestamp('completed_at')->nullable();
                $table->timestamp('cancelled_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('ambulance_bookings');
        Schema::dropIfExists('ambulances');
    }
};
