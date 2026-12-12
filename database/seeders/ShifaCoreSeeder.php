<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Department;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\DoctorSchedule;
use App\Models\Ward;
use App\Models\Bed;
use App\Models\Appointment;
use App\Models\OpdVisit;
use App\Models\Admission;
use App\Models\EmergencyCase;
use App\Models\VitalSign;
use App\Models\HospitalAvailability;
use App\Models\HospitalService;
use App\Models\Testimonial;
use App\Models\SystemSetting;

class ShifaCoreSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Users & Roles
        $adminUser = User::create([
            'name' => 'Dr. Tariq Mehmood',
            'email' => 'admin@shifacore.pk',
            'password' => Hash::make('password'),
            'role' => 'super_admin',
            'phone' => '+92 300 1234567',
            'department' => 'Administration',
        ]);

        $receptionistUser = User::create([
            'name' => 'Ali Ahmed',
            'email' => 'reception@shifacore.pk',
            'password' => Hash::make('password'),
            'role' => 'receptionist',
            'phone' => '+92 321 7654321',
            'department' => 'Front Desk',
        ]);

        $nurseUser = User::create([
            'name' => 'Sister Maryam Bibi',
            'email' => 'nurse@shifacore.pk',
            'password' => Hash::make('password'),
            'role' => 'nurse',
            'phone' => '+92 333 9876543',
            'department' => 'Inpatient Ward',
        ]);

        $hospitalAdmin = User::create([
            'name' => 'Hospital Admin',
            'email' => 'hadmin@shifacore.pk',
            'password' => Hash::make('password'),
            'role' => 'hospital_admin',
            'phone' => '+92 300 1112233',
            'department' => 'Administration',
            'is_active' => true,
        ]);

        $emergencyStaff = User::create([
            'name' => 'ED Coordinator',
            'email' => 'ed@shifacore.pk',
            'password' => Hash::make('password'),
            'role' => 'emergency_staff',
            'phone' => '+92 300 2223344',
            'department' => 'Emergency',
            'is_active' => true,
        ]);

        $wardManager = User::create([
            'name' => 'Ward Manager',
            'email' => 'ward@shifacore.pk',
            'password' => Hash::make('password'),
            'role' => 'ward_manager',
            'phone' => '+92 300 3334455',
            'department' => 'Inpatient',
            'is_active' => true,
        ]);

        $securityStaff = User::create([
            'name' => 'Security Desk',
            'email' => 'security@shifacore.pk',
            'password' => Hash::make('password'),
            'role' => 'security_staff',
            'phone' => '+92 300 5556677',
            'department' => 'Security',
            'is_active' => true,
        ]);

        $ambulanceOperator = User::create([
            'name' => 'Ambulance Desk',
            'email' => 'ambulance@shifacore.pk',
            'password' => Hash::make('password'),
            'role' => 'ambulance_operator',
            'phone' => '+92 300 4445566',
            'department' => 'Emergency',
            'is_active' => true,
        ]);

        $patientUser = User::create([
            'name' => 'Ayesha Siddiqui',
            'email' => 'patient@shifacore.pk',
            'password' => Hash::make('password'),
            'role' => 'patient',
            'phone' => '+92 300 4128901',
            'is_active' => true,
        ]);

        // 2–3. Departments, doctors, and individualized duty schedules
        $departmentsByCode = [];
        foreach (ClinicalCatalog::departments() as $deptData) {
            $departmentsByCode[$deptData['code']] = Department::create([
                'name' => $deptData['name'],
                'code' => $deptData['code'],
                'description' => $deptData['description'],
                'icon' => $deptData['icon'],
                'is_active' => true,
                'sort_order' => $deptData['sort_order'],
            ]);
        }

        $deptCardio = $departmentsByCode['CARD'];
        $deptOrtho = $departmentsByCode['ORTH'];
        $deptMed = $departmentsByCode['GENM'];
        $deptGyne = $departmentsByCode['GYNE'];

        $doctorsByEmail = [];
        $photoDir = storage_path('app/public/doctors');
        if (! is_dir($photoDir)) {
            mkdir($photoDir, 0755, true);
        }

        foreach (ClinicalCatalog::doctors() as $row) {
            $department = $departmentsByCode[$row['department']];
            $slug = Str::slug($row['name']);

            $user = User::create([
                'name' => $row['name'],
                'email' => $row['email'],
                'password' => Hash::make('password'),
                'role' => 'doctor',
                'phone' => $row['phone'],
                'department' => $department->name,
                'is_active' => true,
            ]);

            $photoPath = $this->createDoctorPortrait($photoDir, $slug, $row['name'], count($doctorsByEmail));
            $profile = ClinicalCatalog::profileDetails($row);

            $doctor = Doctor::create([
                'user_id' => $user->id,
                'department_id' => $department->id,
                'specialization' => $row['specialization'],
                'slug' => $slug,
                'qualification' => $row['qualification'],
                'educations' => $profile['educations'],
                'certifications' => $profile['certifications'],
                'work_experiences' => $profile['work_experiences'],
                'languages' => $profile['languages'],
                'consultation_fee' => $row['fee'],
                'experience_years' => $row['experience'],
                'biography' => $row['biography'].' Clinic hours: '.ClinicalCatalog::shiftLabel($row['shift']).'.',
                'photo' => $photoPath,
                'availability_days' => $row['days'],
                'consultation_time_slot' => $row['slot_mins'].' mins',
                'is_available' => true,
            ]);

            foreach ($row['days'] as $day) {
                foreach (ClinicalCatalog::shiftBlocks($row['shift']) as $block) {
                    DoctorSchedule::create([
                        'doctor_id' => $doctor->id,
                        'day_of_week' => $day,
                        'start_time' => $block['start'],
                        'end_time' => $block['end'],
                        'slot_duration_mins' => $row['slot_mins'],
                    ]);
                }
            }

            $doctorsByEmail[$row['email']] = $doctor;
        }

        $doc1 = $doctorsByEmail['sadia@shifacore.pk'];
        $doc2 = $doctorsByEmail['kamran@shifacore.pk'];

        // 4. Patients
        $p1 = Patient::create([
            'mr_number' => 'SHC-2026-00001',
            'user_id' => $patientUser->id,
            'first_name' => 'Ayesha',
            'last_name' => 'Siddiqui',
            'date_of_birth' => '1992-05-14',
            'gender' => 'Female',
            'cnic' => '35202-7194021-4',
            'phone' => '+92 300 4128901',
            'email' => 'patient@shifacore.pk',
            'address' => 'House 42, Street 10, Gulberg III',
            'city' => 'Lahore',
            'blood_group' => 'B+',
            'emergency_contact_name' => 'Usman Siddiqui',
            'emergency_contact_phone' => '+92 300 4128902',
            'allergies' => 'Penicillin',
            'medical_history' => 'Mild hypertension, controlled on medication.',
            'is_guest' => false,
        ]);

        $p2 = Patient::create([
            'mr_number' => 'SHC-2026-00002',
            'first_name' => 'Muhammad',
            'last_name' => 'Usman',
            'date_of_birth' => '1985-11-20',
            'gender' => 'Male',
            'cnic' => '61101-3849201-9',
            'phone' => '+92 321 5590123',
            'email' => 'usman@yahoo.com',
            'address' => 'Flat 12, Heights Plaza, DHA Phase 5',
            'city' => 'Lahore',
            'blood_group' => 'O+',
            'emergency_contact_name' => 'Fatima Usman',
            'emergency_contact_phone' => '+92 321 5590124',
            'allergies' => 'None known',
            'medical_history' => 'No prior major surgeries.',
        ]);

        $p3 = Patient::create([
            'mr_number' => 'SHC-2026-00003',
            'first_name' => 'Bilal',
            'last_name' => 'Ahmed Khan',
            'date_of_birth' => '1978-03-05',
            'gender' => 'Male',
            'cnic' => '42101-9023814-2',
            'phone' => '+92 333 2104876',
            'email' => 'bilal@hotmail.com',
            'address' => 'House 88, Model Town',
            'city' => 'Lahore',
            'blood_group' => 'A-',
            'emergency_contact_name' => 'Zainab Bilal',
            'emergency_contact_phone' => '+92 333 2104877',
            'allergies' => 'Aspirin sensitivity',
            'medical_history' => 'Type 2 Diabetes.',
        ]);

        // 5. Wards & Beds
        $wardGeneral = Ward::create([
            'name' => 'General Medical Ward',
            'ward_type' => 'General',
            'department_id' => $deptMed->id,
            'total_beds' => 10,
            'description' => 'Standard inpatient care ward',
        ]);

        $wardIcu = Ward::create([
            'name' => 'Intensive Care Unit (ICU)',
            'ward_type' => 'ICU',
            'department_id' => $deptCardio->id,
            'total_beds' => 5,
            'description' => 'Critical care 24/7 monitoring',
        ]);

        $bed1 = Bed::create(['ward_id' => $wardGeneral->id, 'bed_number' => 'GEN-101', 'bed_code' => 'GEN-101', 'status' => 'Occupied', 'daily_charge' => 3000.00]);
        $bed2 = Bed::create(['ward_id' => $wardGeneral->id, 'bed_number' => 'GEN-102', 'bed_code' => 'GEN-102', 'status' => 'Available', 'daily_charge' => 3000.00]);
        $bed3 = Bed::create(['ward_id' => $wardIcu->id, 'bed_number' => 'ICU-201', 'bed_code' => 'ICU-201', 'status' => 'Occupied', 'daily_charge' => 12000.00, 'has_ventilator' => true]);
        $bed4 = Bed::create(['ward_id' => $wardIcu->id, 'bed_number' => 'ICU-202', 'bed_code' => 'ICU-202', 'status' => 'Available', 'daily_charge' => 12000.00, 'has_ventilator' => true]);

        $wardPrivate = Ward::create([
            'name' => 'Private Rooms Wing',
            'ward_type' => 'Private',
            'department_id' => $deptMed->id,
            'total_beds' => 4,
            'description' => 'Private inpatient rooms',
        ]);

        $wardEmergency = Ward::create([
            'name' => 'Emergency Department',
            'ward_type' => 'Emergency',
            'department_id' => $deptMed->id,
            'total_beds' => 6,
            'description' => 'ED treatment and observation bays',
        ]);

        Bed::create(['ward_id' => $wardPrivate->id, 'bed_number' => 'PRV-301', 'bed_code' => 'PRV-301', 'status' => 'Available', 'daily_charge' => 8000.00, 'is_private' => true]);
        Bed::create(['ward_id' => $wardPrivate->id, 'bed_number' => 'PRV-302', 'bed_code' => 'PRV-302', 'status' => 'Available', 'daily_charge' => 8000.00, 'is_private' => true]);
        Bed::create(['ward_id' => $wardEmergency->id, 'bed_number' => 'ED-401', 'bed_code' => 'ED-401', 'status' => 'Available', 'daily_charge' => 5000.00]);
        Bed::create(['ward_id' => $wardEmergency->id, 'bed_number' => 'ED-402', 'bed_code' => 'ED-402', 'status' => 'Available', 'daily_charge' => 5000.00]);
        Bed::create(['ward_id' => $wardEmergency->id, 'bed_number' => 'ED-403', 'bed_code' => 'ED-403', 'status' => 'Occupied', 'daily_charge' => 5000.00]);

        // 6. Appointments
        $app1 = Appointment::create([
            'appointment_number' => 'APP-2026-001',
            'qr_token' => hash('sha256', 'app1-'.Str::uuid()),
            'guest_access_token' => bin2hex(random_bytes(32)),
            'patient_id' => $p1->id,
            'doctor_id' => $doc1->id,
            'department_id' => $deptCardio->id,
            'appointment_date' => now()->toDateString(),
            'appointment_time' => '10:30:00',
            'appointment_type' => 'OPD Consultation',
            'status' => 'Checked In',
            'reason' => 'Chest discomfort and shortness of breath',
            'checked_in_at' => now(),
        ]);

        $app2 = Appointment::create([
            'appointment_number' => 'APP-2026-002',
            'qr_token' => hash('sha256', 'app2-'.Str::uuid()),
            'guest_access_token' => bin2hex(random_bytes(32)),
            'patient_id' => $p2->id,
            'doctor_id' => $doc2->id,
            'department_id' => $deptOrtho->id,
            'appointment_date' => now()->toDateString(),
            'appointment_time' => '11:00:00',
            'appointment_type' => 'Follow-up',
            'status' => 'Completed',
            'reason' => 'Knee joint pain post injury',
        ]);

        // 7. OPD Visits
        OpdVisit::create([
            'token_number' => 'OPD-042',
            'patient_id' => $p1->id,
            'doctor_id' => $doc1->id,
            'department_id' => $deptCardio->id,
            'appointment_id' => $app1->id,
            'visit_date' => now()->toDateString(),
            'queue_status' => 'In Consultation',
            'priority' => 2,
        ]);

        // 8. IPD Admissions
        Admission::create([
            'admission_number' => 'ADM-2026-0001',
            'patient_id' => $p3->id,
            'doctor_id' => $doc1->id,
            'department_id' => $deptCardio->id,
            'ward_id' => $wardIcu->id,
            'bed_id' => $bed3->id,
            'admission_date' => now()->subDays(2),
            'admission_reason' => 'Acute myocardial infarction monitoring',
            'admission_status' => 'Admitted',
        ]);

        // 9. Emergency Cases
        EmergencyCase::create([
            'case_number' => 'EMG-2026-0001',
            'patient_id' => $p2->id,
            'arrival_time' => now()->subHours(1),
            'triage_category' => 'Critical',
            'assigned_doctor_id' => $doc1->id,
            'presenting_complaints' => 'Severe acute trauma from road accident',
            'initial_treatment' => 'IV fluids administered, oxygen mask applied',
            'status' => 'Under Treatment',
        ]);

        // 10. Vital Signs
        VitalSign::create([
            'patient_id' => $p3->id,
            'admission_id' => 1,
            'recorded_by_user_id' => $nurseUser->id,
            'blood_pressure' => '130/85',
            'heart_rate' => 88,
            'temperature' => 98.6,
            'respiratory_rate' => 18,
            'oxygen_saturation' => 96,
            'weight' => 74.5,
            'pain_score' => 3,
            'notes' => 'Stable vitals recorded during morning rounds.',
        ]);

        // 11. Hospital availability snapshot
        $availabilityRows = [
            ['resource_type' => 'emergency_beds', 'label' => 'Emergency Beds', 'total' => 3, 'available' => 2, 'status' => 'available'],
            ['resource_type' => 'icu_beds', 'label' => 'ICU Beds', 'total' => 2, 'available' => 1, 'status' => 'limited'],
            ['resource_type' => 'general_ward', 'label' => 'General Ward Beds', 'total' => 2, 'available' => 1, 'status' => 'limited'],
            ['resource_type' => 'private_rooms', 'label' => 'Private Rooms', 'total' => 2, 'available' => 2, 'status' => 'available'],
            ['resource_type' => 'ventilators', 'label' => 'Ventilators', 'total' => 2, 'available' => 1, 'status' => 'limited'],
        ];
        foreach ($availabilityRows as $row) {
            HospitalAvailability::create([
                ...$row,
                'is_manual_override' => false,
                'last_confirmed_at' => now(),
                'updated_by' => $adminUser->id,
            ]);
        }

        // 12. Website services & testimonials
        foreach (ServiceCatalog::services() as $service) {
            HospitalService::create([
                'name' => $service['name'],
                'slug' => $service['slug'],
                'description' => $service['description'],
                'icon' => $service['icon'],
                'details' => $service['details'],
                'page_type' => $service['page_type'],
                'is_featured' => $service['is_featured'],
                'is_active' => true,
                'sort_order' => $service['sort_order'],
            ]);
        }

        $this->call(AmbulanceFleetSeeder::class);
        $this->call(BloodBankSeeder::class);

        Testimonial::create([
            'patient_name' => 'Ayesha Siddiqui',
            'location' => 'Gulberg, Lahore',
            'rating' => 5,
            'content' => 'Booking online saved us a long wait at reception. The cardiology team was clear and kind.',
            'is_featured' => true,
            'is_active' => true,
        ]);
        Testimonial::create([
            'patient_name' => 'Muhammad Usman',
            'location' => 'DHA Phase 5',
            'rating' => 5,
            'content' => 'Orthopedic follow-up was smooth and physiotherapy guidance helped recovery.',
            'is_featured' => true,
            'is_active' => true,
        ]);
        Testimonial::create([
            'patient_name' => 'Fatima Rizwan',
            'location' => 'Model Town',
            'rating' => 5,
            'content' => 'Labour room staff were attentive throughout. We felt supported from admission to discharge.',
            'is_featured' => true,
            'is_active' => true,
        ]);

        // 13. System settings
        $settings = [
            ['key' => 'hospital_name', 'value' => 'ShifaCore Hospital', 'group' => 'general'],
            ['key' => 'hospital_phone', 'value' => '+92 42 111 744 322', 'group' => 'general'],
            ['key' => 'hospital_emergency_phone', 'value' => '+92 42 111 911 911', 'group' => 'general'],
            ['key' => 'hospital_email', 'value' => 'info@shifacore.pk', 'group' => 'general'],
            ['key' => 'hospital_address', 'value' => '45 Shifa Avenue, Gulberg III, Lahore', 'group' => 'general'],
            ['key' => 'opd_hours', 'value' => 'Monday – Saturday, 9:00 AM – 9:00 PM', 'group' => 'general'],
            ['key' => 'website_tagline', 'value' => 'Compassionate Healthcare for Every Family', 'group' => 'website'],
            ['key' => 'visitor_pass_validity_hours', 'value' => '12', 'group' => 'patient_lifecycle'],
            ['key' => 'mr_prefix', 'value' => 'SHC', 'group' => 'patient_lifecycle'],
            ['key' => 'guest_prefix', 'value' => 'GST', 'group' => 'patient_lifecycle'],
            ['key' => 'patient_qr_enabled', 'value' => '1', 'group' => 'patient_lifecycle'],
            ['key' => 'overstay_alert_enabled', 'value' => '1', 'group' => 'patient_lifecycle'],
        ];
        foreach ($settings as $setting) {
            SystemSetting::create($setting);
        }

        // 14. Default visitor policies
        \App\Models\VisitorPolicy::query()->create([
            'name' => 'Global Default',
            'ward_type' => null,
            'ward_id' => null,
            'max_simultaneous_visitors' => 2,
            'max_temporary_visitors' => 4,
            'primary_attendant_allowed' => true,
            'max_visit_duration_minutes' => 60,
            'primary_attendant_duration_minutes' => null,
            'visiting_hours' => [
                'day' => ['start' => '09:00', 'end' => '13:00'],
                'night' => ['start' => '17:00', 'end' => '20:00'],
            ],
            'overstay_alerts_enabled' => true,
            'is_active' => true,
        ]);

        foreach (['General' => 2, 'ICU' => 1, 'Private' => 3, 'Emergency' => 1] as $wardType => $maxSim) {
            \App\Models\VisitorPolicy::query()->create([
                'name' => $wardType.' Ward Policy',
                'ward_type' => $wardType,
                'max_simultaneous_visitors' => $maxSim,
                'max_temporary_visitors' => $maxSim + 2,
                'primary_attendant_allowed' => true,
                'max_visit_duration_minutes' => $wardType === 'ICU' ? 30 : 60,
                'primary_attendant_duration_minutes' => $wardType === 'ICU' ? 120 : null,
                'visiting_hours' => [
                    'day' => ['start' => '09:00', 'end' => '13:00'],
                    'night' => ['start' => '17:00', 'end' => $wardType === 'ICU' ? '19:00' : '20:00'],
                ],
                'overstay_alerts_enabled' => true,
                'is_active' => true,
            ]);
        }

        // Silence unused variable warnings for seed-only role accounts (used for login demos).
        unset($hospitalAdmin, $emergencyStaff, $wardManager, $ambulanceOperator, $receptionistUser, $securityStaff, $deptGyne, $doctorsByEmail);
    }

    /**
     * Download a unique professional portrait for each doctor (fallback to initials SVG).
     */
    private function createDoctorPortrait(string $directory, string $slug, string $name, int $index): string
    {
        $femaleTokens = [
            'sadia', 'hina', 'saima', 'mehreen', 'nadia', 'rabia', 'farah', 'sana', 'asma', 'lubna',
            'shazia', 'amna', 'nida', 'ayesha', 'maham', 'sara', 'zainab', 'iqra', 'hira', 'mahnoor',
        ];
        $lower = Str::lower($name);
        $isFemale = false;
        foreach ($femaleTokens as $token) {
            if (str_contains($lower, $token)) {
                $isFemale = true;
                break;
            }
        }

        $portraitIndex = $index % 80;
        $url = $isFemale
            ? "https://randomuser.me/api/portraits/women/{$portraitIndex}.jpg"
            : "https://randomuser.me/api/portraits/men/{$portraitIndex}.jpg";

        $relative = 'doctors/'.$slug.'.jpg';
        $absolute = $directory.DIRECTORY_SEPARATOR.$slug.'.jpg';

        try {
            $context = stream_context_create([
                'http' => [
                    'timeout' => 20,
                    'header' => "User-Agent: ShifaCoreHMS\r\nAccept: image/*\r\n",
                ],
                'ssl' => [
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                ],
            ]);
            $bytes = @file_get_contents($url, false, $context);
            if ($bytes !== false && strlen($bytes) > 2500 && strncmp($bytes, "\xFF\xD8\xFF", 3) === 0) {
                file_put_contents($absolute, $bytes);

                return $relative;
            }
        } catch (\Throwable) {
            // Fall through to SVG placeholder.
        }

        $initials = collect(preg_split('/\s+/', trim(str_replace('Dr.', '', $name))))
            ->filter()
            ->take(2)
            ->map(fn ($part) => Str::upper(Str::substr($part, 0, 1)))
            ->implode('');
        $palette = ['#0a4d8c', '#063560', '#1a7fc1', '#0d6efd', '#198754', '#6f42c1', '#d63384', '#fd7e14'];
        $color = $palette[crc32($slug) % count($palette)];
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="400" height="400" viewBox="0 0 400 400"><rect width="400" height="400" fill="'.$color.'"/><text x="200" y="220" text-anchor="middle" font-family="Segoe UI, Arial, sans-serif" font-size="110" font-weight="700" fill="#ffffff">'.$initials.'</text></svg>';
        file_put_contents($directory.DIRECTORY_SEPARATOR.$slug.'.svg', $svg);

        return 'doctors/'.$slug.'.svg';
    }
}
