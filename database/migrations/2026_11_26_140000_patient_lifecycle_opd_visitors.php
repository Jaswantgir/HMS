<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->string('qr_token', 64)->nullable()->unique()->after('mr_number');
            $table->string('father_husband_name')->nullable()->after('last_name');
            $table->string('guest_reference')->nullable()->after('is_guest');
            $table->timestamp('converted_at')->nullable()->after('guest_reference');
            $table->foreignId('converted_by')->nullable()->after('converted_at')->constrained('users')->nullOnDelete();
        });

        Schema::table('consultations', function (Blueprint $table) {
            $table->text('chief_complaint')->nullable()->after('admission_id');
            $table->text('clinical_notes')->nullable()->after('treatment_plan');
            $table->string('status')->default('draft')->after('follow_up_date');
            $table->timestamp('completed_at')->nullable()->after('status');
        });

        Schema::table('vital_signs', function (Blueprint $table) {
            $table->foreignId('consultation_id')->nullable()->after('admission_id')->constrained()->nullOnDelete();
            $table->foreignId('opd_visit_id')->nullable()->after('consultation_id')->constrained()->nullOnDelete();
        });

        Schema::table('visit_logs', function (Blueprint $table) {
            $table->string('scan_type')->nullable()->after('action');
            $table->string('location')->nullable()->after('station');
        });

        Schema::create('patient_qr_scan_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->string('scan_type'); // identify, check_in, check_out, view_record
            $table->dateTime('scanned_at');
            $table->foreignId('staff_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('department')->nullable();
            $table->string('location')->nullable();
            $table->string('result')->default('success');
            $table->text('notes')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });

        Schema::create('patient_duplicate_candidates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('matched_patient_id')->constrained('patients')->cascadeOnDelete();
            $table->json('match_fields')->nullable();
            $table->string('status')->default('pending'); // pending, linked, dismissed
            $table->foreignId('resolved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
            $table->unique(['patient_id', 'matched_patient_id'], 'patient_dup_pair_unique');
        });

        Schema::create('patient_attendants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admission_id')->constrained()->cascadeOnDelete();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('phone')->nullable();
            $table->string('relationship')->nullable();
            $table->string('cnic')->nullable();
            $table->boolean('is_primary')->default(false);
            $table->string('qr_token', 64)->unique();
            $table->string('pass_number')->nullable();
            $table->string('status')->default('active'); // active, revoked, expired
            $table->dateTime('valid_from')->nullable();
            $table->dateTime('valid_until')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('visitor_policies', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('ward_type')->nullable(); // General, ICU, Private, Emergency, null = global
            $table->foreignId('ward_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedInteger('max_simultaneous_visitors')->default(2);
            $table->unsignedInteger('max_temporary_visitors')->default(4);
            $table->boolean('primary_attendant_allowed')->default(true);
            $table->unsignedInteger('max_visit_duration_minutes')->default(60);
            $table->unsignedInteger('primary_attendant_duration_minutes')->nullable(); // null = no limit / overnight ok
            $table->json('visiting_hours')->nullable(); // {day:{start,end}, night:{start,end}, days:[]}
            $table->boolean('overstay_alerts_enabled')->default(true);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('visitor_passes', function (Blueprint $table) {
            $table->id();
            $table->string('pass_number')->unique();
            $table->foreignId('admission_id')->constrained()->cascadeOnDelete();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('attendant_id')->nullable()->constrained('patient_attendants')->nullOnDelete();
            $table->string('visitor_name');
            $table->string('visitor_phone')->nullable();
            $table->string('relationship')->nullable();
            $table->string('pass_type')->default('temporary'); // temporary, primary_attendant
            $table->string('qr_token', 64)->unique();
            $table->string('status')->default('active'); // active, expired, revoked
            $table->dateTime('valid_from')->nullable();
            $table->dateTime('valid_until')->nullable();
            $table->foreignId('issued_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('visitor_visit_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('visitor_pass_id')->constrained()->cascadeOnDelete();
            $table->dateTime('entered_at');
            $table->dateTime('exited_at')->nullable();
            $table->foreignId('entry_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('exit_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status')->default('inside'); // inside, exited
            $table->boolean('is_overstay')->default(false);
            $table->timestamp('overstay_notified_at')->nullable();
            $table->timestamps();
            $table->index(['visitor_pass_id', 'status']);
        });

        Schema::create('visitor_scan_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('visitor_pass_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('patient_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('admission_id')->nullable()->constrained()->nullOnDelete();
            $table->string('scan_type'); // entry, exit, verify, failed
            $table->dateTime('scanned_at');
            $table->foreignId('staff_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('department')->nullable();
            $table->string('location')->nullable();
            $table->string('result')->default('success');
            $table->text('notes')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });

        Schema::create('visitor_policy_exceptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admission_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('visitor_pass_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('reason');
            $table->unsignedInteger('extra_visitors_allowed')->default(0);
            $table->unsignedInteger('extra_duration_minutes')->default(0);
            $table->boolean('bypass_hours')->default(false);
            $table->dateTime('valid_until')->nullable();
            $table->foreignId('granted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visitor_policy_exceptions');
        Schema::dropIfExists('visitor_scan_logs');
        Schema::dropIfExists('visitor_visit_sessions');
        Schema::dropIfExists('visitor_passes');
        Schema::dropIfExists('visitor_policies');
        Schema::dropIfExists('patient_attendants');
        Schema::dropIfExists('patient_duplicate_candidates');
        Schema::dropIfExists('patient_qr_scan_logs');

        Schema::table('visit_logs', function (Blueprint $table) {
            $table->dropColumn(['scan_type', 'location']);
        });

        Schema::table('vital_signs', function (Blueprint $table) {
            $table->dropConstrainedForeignId('opd_visit_id');
            $table->dropConstrainedForeignId('consultation_id');
        });

        Schema::table('consultations', function (Blueprint $table) {
            $table->dropColumn(['chief_complaint', 'clinical_notes', 'status', 'completed_at']);
        });

        Schema::table('patients', function (Blueprint $table) {
            $table->dropConstrainedForeignId('converted_by');
            $table->dropColumn(['qr_token', 'father_husband_name', 'guest_reference', 'converted_at']);
        });
    }
};
