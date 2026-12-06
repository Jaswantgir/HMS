<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Add role to users
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('receptionist')->after('email'); // super_admin, hospital_admin, receptionist, doctor, nurse
            $table->string('phone')->nullable()->after('role');
            $table->string('department')->nullable()->after('phone');
        });

        // 2. Departments
        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('code')->unique();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 3. Patients (EMR / EHR Central Hub)
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->string('mr_number')->unique(); // e.g. SHC-2026-00001
            $table->string('first_name');
            $table->string('last_name');
            $table->date('date_of_birth');
            $table->string('gender'); // Male, Female, Other
            $table->string('cnic')->nullable(); // Pakistani CNIC optional
            $table->string('phone');
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->string('city')->default('Lahore');
            $table->string('blood_group')->nullable(); // A+, A-, B+, B-, AB+, AB-, O+, O-
            $table->string('emergency_contact_name')->nullable();
            $table->string('emergency_contact_phone')->nullable();
            $table->text('allergies')->nullable();
            $table->text('medical_history')->nullable();
            $table->string('profile_photo')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // 4. Doctors
        Schema::create('doctors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('department_id')->constrained()->onDelete('cascade');
            $table->string('specialization');
            $table->string('qualification');
            $table->decimal('consultation_fee', 10, 2)->default(1500.00);
            $table->text('biography')->nullable();
            $table->json('availability_days')->nullable(); // e.g. ["Monday", "Tuesday", ...]
            $table->string('consultation_time_slot')->default('15 mins');
            $table->boolean('is_available')->default(true);
            $table->timestamps();
        });

        // 5. Doctor Schedules & Unavailability
        Schema::create('doctor_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->constrained()->onDelete('cascade');
            $table->string('day_of_week'); // Monday, Tuesday, etc.
            $table->time('start_time');
            $table->time('end_time');
            $table->integer('slot_duration_mins')->default(15);
            $table->timestamps();
        });

        // 6. Appointments
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->string('appointment_number')->unique(); // APP-2026-001
            $table->foreignId('patient_id')->constrained()->onDelete('cascade');
            $table->foreignId('doctor_id')->constrained()->onDelete('cascade');
            $table->foreignId('department_id')->constrained()->onDelete('cascade');
            $table->date('appointment_date');
            $table->time('appointment_time');
            $table->string('appointment_type')->default('OPD Consultation'); // OPD, Follow-up, Emergency, VIP
            $table->string('status')->default('Scheduled'); // Scheduled, Confirmed, Checked In, In Consultation, Completed, Cancelled, No Show
            $table->text('reason')->nullable();
            $table->text('clinical_notes')->nullable();
            $table->timestamps();
        });

        // 7. OPD Visits & Queue
        Schema::create('opd_visits', function (Blueprint $table) {
            $table->id();
            $table->string('token_number')->unique(); // OPD-042
            $table->foreignId('patient_id')->constrained()->onDelete('cascade');
            $table->foreignId('doctor_id')->constrained()->onDelete('cascade');
            $table->foreignId('department_id')->constrained()->onDelete('cascade');
            $table->foreignId('appointment_id')->nullable()->constrained()->onDelete('set null');
            $table->date('visit_date');
            $table->string('queue_status')->default('Waiting'); // Waiting, In Consultation, Completed, Transferred
            $table->integer('priority')->default(1); // 1 = Normal, 2 = Urgent, 3 = VIP
            $table->timestamps();
        });

        // 9. IPD Wards, Beds & Admissions (Created before consultations so admissions table exists)
        Schema::create('wards', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // General Ward, ICU, Private Rooms, Pediatric Ward
            $table->string('ward_type'); // General, ICU, Private, Semi-Private
            $table->foreignId('department_id')->constrained()->onDelete('cascade');
            $table->integer('total_beds')->default(20);
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('beds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ward_id')->constrained()->onDelete('cascade');
            $table->string('bed_number'); // e.g. BED-101
            $table->string('status')->default('Available'); // Available, Occupied, Reserved, Maintenance
            $table->decimal('daily_charge', 10, 2)->default(3000.00);
            $table->timestamps();
        });

        Schema::create('admissions', function (Blueprint $table) {
            $table->id();
            $table->string('admission_number')->unique(); // ADM-2026-0001
            $table->foreignId('patient_id')->constrained()->onDelete('cascade');
            $table->foreignId('doctor_id')->constrained()->onDelete('cascade');
            $table->foreignId('department_id')->constrained()->onDelete('cascade');
            $table->foreignId('ward_id')->constrained()->onDelete('cascade');
            $table->foreignId('bed_id')->constrained()->onDelete('cascade');
            $table->dateTime('admission_date');
            $table->text('admission_reason');
            $table->string('admission_status')->default('Admitted'); // Admitted, Transferred, Discharged
            $table->dateTime('discharge_date')->nullable();
            $table->text('discharge_summary')->nullable();
            $table->timestamps();
        });

        // 8. Consultations, Diagnoses & Prescriptions
        Schema::create('consultations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->onDelete('cascade');
            $table->foreignId('doctor_id')->constrained()->onDelete('cascade');
            $table->foreignId('opd_visit_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('admission_id')->nullable()->constrained()->onDelete('set null');
            $table->text('symptoms')->nullable();
            $table->text('examination_notes')->nullable();
            $table->text('diagnosis')->nullable();
            $table->text('treatment_plan')->nullable();
            $table->date('follow_up_date')->nullable();
            $table->timestamps();
        });

        Schema::create('prescriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('consultation_id')->constrained()->onDelete('cascade');
            $table->foreignId('patient_id')->constrained()->onDelete('cascade');
            $table->foreignId('doctor_id')->constrained()->onDelete('cascade');
            $table->text('instructions')->nullable();
            $table->timestamps();
        });

        Schema::create('prescription_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prescription_id')->constrained()->onDelete('cascade');
            $table->string('medicine_name');
            $table->string('dosage'); // e.g. 500mg
            $table->string('frequency'); // e.g. 1-0-1
            $table->string('duration'); // e.g. 5 days
            $table->text('instructions')->nullable();
            $table->timestamps();
        });

        Schema::create('patient_transfers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admission_id')->constrained()->onDelete('cascade');
            $table->foreignId('from_ward_id')->constrained('wards')->onDelete('cascade');
            $table->foreignId('to_ward_id')->constrained('wards')->onDelete('cascade');
            $table->foreignId('from_bed_id')->constrained('beds')->onDelete('cascade');
            $table->foreignId('to_bed_id')->constrained('beds')->onDelete('cascade');
            $table->text('transfer_reason');
            $table->timestamp('transferred_at')->useCurrent();
            $table->timestamps();
        });

        // 10. Emergency & Triage
        Schema::create('emergency_cases', function (Blueprint $table) {
            $table->id();
            $table->string('case_number')->unique(); // EMG-2026-0001
            $table->foreignId('patient_id')->nullable()->constrained()->onDelete('set null'); // Can be walk-in unknown initially
            $table->string('unregistered_patient_name')->nullable();
            $table->dateTime('arrival_time');
            $table->string('triage_category'); // Critical (Red), Urgent (Yellow), Moderate (Green), Low (Blue)
            $table->foreignId('assigned_doctor_id')->nullable()->constrained('doctors')->onDelete('set null');
            $table->text('presenting_complaints');
            $table->text('initial_treatment')->nullable();
            $table->string('status')->default('Under Treatment'); // Under Treatment, Admitted, Discharged, Transferred
            $table->timestamps();
        });

        // 11. Nursing Management (Assessments, Vitals, Notes, MAR)
        Schema::create('vital_signs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->onDelete('cascade');
            $table->foreignId('admission_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('recorded_by_user_id')->constrained('users')->onDelete('cascade');
            $table->string('blood_pressure')->nullable(); // e.g. 120/80
            $table->integer('heart_rate')->nullable(); // bpm
            $table->decimal('temperature', 4, 1)->nullable(); // °F
            $table->integer('respiratory_rate')->nullable(); // breaths/min
            $table->integer('oxygen_saturation')->nullable(); // % SpO2
            $table->decimal('weight', 5, 2)->nullable(); // kg
            $table->integer('pain_score')->nullable(); // 0-10
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('nursing_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->onDelete('cascade');
            $table->foreignId('admission_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('nurse_id')->constrained('users')->onDelete('cascade');
            $table->text('note');
            $table->timestamps();
        });

        Schema::create('medication_administration_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->onDelete('cascade');
            $table->foreignId('admission_id')->constrained()->onDelete('cascade');
            $table->foreignId('nurse_id')->constrained('users')->onDelete('cascade');
            $table->string('medication_name');
            $table->string('dosage');
            $table->string('route'); // Oral, IV, IM, SC, Topical
            $table->string('scheduled_time');
            $table->string('status')->default('Pending'); // Pending, Administered, Skipped, Held
            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medication_administration_records');
        Schema::dropIfExists('nursing_notes');
        Schema::dropIfExists('vital_signs');
        Schema::dropIfExists('emergency_cases');
        Schema::dropIfExists('patient_transfers');
        Schema::dropIfExists('prescription_items');
        Schema::dropIfExists('prescriptions');
        Schema::dropIfExists('consultations');
        Schema::dropIfExists('admissions');
        Schema::dropIfExists('beds');
        Schema::dropIfExists('wards');
        Schema::dropIfExists('opd_visits');
        Schema::dropIfExists('appointments');
        Schema::dropIfExists('doctor_schedules');
        Schema::dropIfExists('doctors');
        Schema::dropIfExists('patients');
        Schema::dropIfExists('departments');
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'phone', 'department']);
        });
    }
};
