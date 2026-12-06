<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('department');
            }
        });

        Schema::table('patients', function (Blueprint $table) {
            if (! Schema::hasColumn('patients', 'user_id')) {
                $table->foreignId('user_id')->nullable()->after('id')->constrained()->nullOnDelete();
            }
            if (! Schema::hasColumn('patients', 'is_guest')) {
                $table->boolean('is_guest')->default(false)->after('profile_photo');
            }
        });

        Schema::table('departments', function (Blueprint $table) {
            if (! Schema::hasColumn('departments', 'icon')) {
                $table->string('icon')->nullable()->after('description');
            }
            if (! Schema::hasColumn('departments', 'image')) {
                $table->string('image')->nullable()->after('icon');
            }
            if (! Schema::hasColumn('departments', 'sort_order')) {
                $table->unsignedInteger('sort_order')->default(0)->after('is_active');
            }
        });

        Schema::table('doctors', function (Blueprint $table) {
            if (! Schema::hasColumn('doctors', 'photo')) {
                $table->string('photo')->nullable()->after('biography');
            }
            if (! Schema::hasColumn('doctors', 'experience_years')) {
                $table->unsignedInteger('experience_years')->default(0)->after('qualification');
            }
            if (! Schema::hasColumn('doctors', 'slug')) {
                $table->string('slug')->nullable()->unique()->after('specialization');
            }
        });

        Schema::table('beds', function (Blueprint $table) {
            if (! Schema::hasColumn('beds', 'bed_code')) {
                $table->string('bed_code')->nullable()->unique()->after('bed_number');
            }
            if (! Schema::hasColumn('beds', 'has_ventilator')) {
                $table->boolean('has_ventilator')->default(false)->after('daily_charge');
            }
            if (! Schema::hasColumn('beds', 'is_private')) {
                $table->boolean('is_private')->default(false)->after('has_ventilator');
            }
        });

        Schema::table('appointments', function (Blueprint $table) {
            if (! Schema::hasColumn('appointments', 'qr_token')) {
                $table->string('qr_token', 64)->nullable()->unique()->after('appointment_number');
            }
            if (! Schema::hasColumn('appointments', 'is_guest_booking')) {
                $table->boolean('is_guest_booking')->default(false)->after('status');
            }
            if (! Schema::hasColumn('appointments', 'guest_access_token')) {
                $table->string('guest_access_token', 64)->nullable()->unique()->after('is_guest_booking');
            }
            if (! Schema::hasColumn('appointments', 'checked_in_at')) {
                $table->dateTime('checked_in_at')->nullable()->after('clinical_notes');
            }
            if (! Schema::hasColumn('appointments', 'checked_out_at')) {
                $table->dateTime('checked_out_at')->nullable()->after('checked_in_at');
            }
            if (! Schema::hasColumn('appointments', 'checked_in_by')) {
                $table->foreignId('checked_in_by')->nullable()->after('checked_out_at')->constrained('users')->nullOnDelete();
            }
            if (! Schema::hasColumn('appointments', 'checked_out_by')) {
                $table->foreignId('checked_out_by')->nullable()->after('checked_in_by')->constrained('users')->nullOnDelete();
            }
            $table->index(['doctor_id', 'appointment_date', 'appointment_time'], 'appt_doctor_slot_idx');
            $table->index(['appointment_date', 'status'], 'appt_date_status_idx');
        });

        Schema::create('doctor_leaves', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->constrained()->cascadeOnDelete();
            $table->date('start_date');
            $table->date('end_date');
            $table->string('reason')->nullable();
            $table->string('status')->default('approved'); // pending, approved, rejected
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['doctor_id', 'start_date', 'end_date']);
        });

        Schema::create('hospital_availability', function (Blueprint $table) {
            $table->id();
            $table->string('resource_type'); // emergency_beds, icu_beds, general_ward, private_rooms, ventilators, ed_status, specialists
            $table->string('label');
            $table->unsignedInteger('total')->default(0);
            $table->unsignedInteger('available')->default(0);
            $table->string('status')->default('available'); // available, limited, full, temporarily_unavailable
            $table->string('notes')->nullable();
            $table->boolean('is_manual_override')->default(false);
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('last_confirmed_at')->nullable();
            $table->timestamps();
            $table->unique('resource_type');
        });

        Schema::create('emergency_requests', function (Blueprint $table) {
            $table->id();
            $table->string('request_number')->unique();
            $table->string('patient_name');
            $table->string('contact_number');
            $table->string('emergency_type');
            $table->text('patient_condition');
            $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $table->string('required_facility')->nullable();
            $table->dateTime('estimated_arrival')->nullable();
            $table->string('status')->default('new'); // new, under_review, accepted, rejected, patient_arrived, completed
            $table->text('staff_notes')->nullable();
            $table->foreignId('handled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('ambulance_prearrivals', function (Blueprint $table) {
            $table->id();
            $table->string('reference_number')->unique();
            $table->string('patient_reference')->nullable();
            $table->string('patient_name')->nullable();
            $table->text('emergency_condition');
            $table->string('required_specialist')->nullable();
            $table->string('required_facility')->nullable();
            $table->dateTime('estimated_arrival');
            $table->string('ambulance_contact');
            $table->string('status')->default('incoming'); // incoming, acknowledged, preparing, ready, arrived, completed, cancelled
            $table->boolean('readiness_confirmed')->default(false);
            $table->text('staff_notes')->nullable();
            $table->foreignId('submitted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('handled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('medical_reports', function (Blueprint $table) {
            $table->id();
            $table->string('report_number')->unique();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('doctor_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('appointment_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('report_type')->default('general'); // lab, imaging, discharge, general
            $table->text('summary')->nullable();
            $table->string('file_path')->nullable();
            $table->date('report_date');
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('visit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('appointment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->string('action'); // check_in, check_out, scan_failed, status_change
            $table->string('previous_status')->nullable();
            $table->string('new_status')->nullable();
            $table->dateTime('occurred_at');
            $table->foreignId('performed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('station')->nullable();
            $table->text('notes')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
            $table->index(['appointment_id', 'action']);
        });

        Schema::create('hospital_services', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('icon')->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('patient_name');
            $table->string('location')->nullable();
            $table->unsignedTinyInteger('rating')->default(5);
            $table->text('content');
            $table->boolean('is_featured')->default(true);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('subject')->nullable();
            $table->text('message');
            $table->string('status')->default('new'); // new, read, replied
            $table->timestamps();
        });

        Schema::create('notifications_log', function (Blueprint $table) {
            $table->id();
            $table->string('channel')->default('database'); // database, mail, sms
            $table->string('notifiable_type')->nullable();
            $table->unsignedBigInteger('notifiable_id')->nullable();
            $table->string('title');
            $table->text('body')->nullable();
            $table->string('type')->nullable();
            $table->json('data')->nullable();
            $table->boolean('is_read')->default(false);
            $table->timestamps();
            $table->index(['notifiable_type', 'notifiable_id']);
        });

        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action');
            $table->string('subject_type')->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->text('description')->nullable();
            $table->json('properties')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
            $table->index(['subject_type', 'subject_id']);
        });

        Schema::create('system_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('group')->default('general');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('system_settings');
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('notifications_log');
        Schema::dropIfExists('contact_messages');
        Schema::dropIfExists('testimonials');
        Schema::dropIfExists('hospital_services');
        Schema::dropIfExists('visit_logs');
        Schema::dropIfExists('medical_reports');
        Schema::dropIfExists('ambulance_prearrivals');
        Schema::dropIfExists('emergency_requests');
        Schema::dropIfExists('hospital_availability');
        Schema::dropIfExists('doctor_leaves');

        Schema::table('appointments', function (Blueprint $table) {
            $table->dropIndex('appt_doctor_slot_idx');
            $table->dropIndex('appt_date_status_idx');
            $table->dropConstrainedForeignId('checked_out_by');
            $table->dropConstrainedForeignId('checked_in_by');
            $table->dropColumn([
                'qr_token', 'is_guest_booking', 'guest_access_token',
                'checked_in_at', 'checked_out_at',
            ]);
        });

        Schema::table('beds', function (Blueprint $table) {
            $table->dropColumn(['bed_code', 'has_ventilator', 'is_private']);
        });

        Schema::table('doctors', function (Blueprint $table) {
            $table->dropColumn(['photo', 'experience_years', 'slug']);
        });

        Schema::table('departments', function (Blueprint $table) {
            $table->dropColumn(['icon', 'image', 'sort_order']);
        });

        Schema::table('patients', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
            $table->dropColumn(['is_guest']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['is_active']);
        });
    }
};
