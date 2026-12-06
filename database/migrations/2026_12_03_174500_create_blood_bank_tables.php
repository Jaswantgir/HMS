<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('blood_stocks')) {
            Schema::create('blood_stocks', function (Blueprint $table) {
                $table->id();
                $table->string('blood_group', 5)->unique();
                $table->unsignedInteger('units_available')->default(0);
                $table->unsignedInteger('low_stock_threshold')->default(3);
                $table->timestamp('last_updated_at')->nullable();
                $table->text('notes')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('blood_requests')) {
            Schema::create('blood_requests', function (Blueprint $table) {
                $table->id();
                $table->string('request_number')->unique();
                $table->string('patient_name');
                $table->unsignedTinyInteger('patient_age')->nullable();
                $table->string('gender')->nullable();
                $table->string('blood_group', 5);
                $table->unsignedInteger('units_required');
                $table->string('hospital_ward')->nullable();
                $table->string('doctor_name')->nullable();
                $table->string('patient_contact');
                $table->string('attendant_name')->nullable();
                $table->string('attendant_contact')->nullable();
                $table->date('required_date');
                $table->string('urgency')->default('normal'); // normal | emergency
                $table->text('additional_information')->nullable();
                $table->string('status')->default('pending'); // pending|approved|rejected|fulfilled
                $table->text('admin_notes')->nullable();
                $table->foreignId('handled_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('approved_at')->nullable();
                $table->timestamp('rejected_at')->nullable();
                $table->timestamp('fulfilled_at')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('blood_donations')) {
            Schema::create('blood_donations', function (Blueprint $table) {
                $table->id();
                $table->string('registration_number')->unique();
                $table->string('donor_name');
                $table->unsignedTinyInteger('age')->nullable();
                $table->string('gender')->nullable();
                $table->string('blood_group', 5);
                $table->string('contact_number');
                $table->string('address')->nullable();
                $table->boolean('previous_donation')->default(false);
                $table->date('last_donation_date')->nullable();
                $table->date('preferred_donation_date')->nullable();
                $table->text('additional_information')->nullable();
                $table->string('status')->default('registered'); // registered|scheduled|completed|cancelled|deferred
                $table->unsignedInteger('units_collected')->nullable();
                $table->text('admin_notes')->nullable();
                $table->foreignId('handled_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('completed_at')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('blood_transactions')) {
            Schema::create('blood_transactions', function (Blueprint $table) {
                $table->id();
                $table->string('blood_group', 5);
                $table->string('type'); // adjustment|issue|donation|restock
                $table->integer('units_delta');
                $table->unsignedInteger('units_before');
                $table->unsignedInteger('units_after');
                $table->string('reference_type')->nullable();
                $table->unsignedBigInteger('reference_id')->nullable();
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->index(['blood_group', 'created_at']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('blood_transactions');
        Schema::dropIfExists('blood_donations');
        Schema::dropIfExists('blood_requests');
        Schema::dropIfExists('blood_stocks');
    }
};
