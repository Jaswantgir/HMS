<?php

/**
 * Patient lifecycle / OPD / visitor acceptance smoke tests.
 * Run: php tests/patient_lifecycle_test.php
 */

use App\Models\Admission;
use App\Models\Bed;
use App\Models\Doctor;
use App\Models\OpdVisit;
use App\Models\Patient;
use App\Models\User;
use App\Models\VisitorPass;
use App\Models\VisitorPolicy;
use App\Models\VisitorVisitSession;
use App\Models\Ward;
use App\Services\AdmissionService;
use App\Services\AppointmentService;
use App\Services\OpdWorkflowService;
use App\Services\PatientConversionService;
use App\Services\PatientIdentityService;
use App\Services\PermissionService;
use App\Services\QrCheckInService;
use App\Services\SlotService;
use App\Services\UnifiedQrScanService;
use App\Services\VisitorPassService;
use Illuminate\Contracts\Console\Kernel;

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

$results = [];
$fail = 0;

function ok(string $label, bool $pass, string $detail = ''): void
{
    global $results, $fail;
    if (! $pass) {
        $fail++;
    }
    $results[] = ($pass ? 'PASS' : 'FAIL').' | '.$label.($detail !== '' ? ' — '.$detail : '');
}

try {
    $doc = Doctor::with('user')->firstOrFail();
    $admin = User::where('role', 'super_admin')->firstOrFail();
    $phone = '+92 300 '.random_int(1000000, 9999999);

    // 1. Guest appointment booking — use today's free slot so QR check-in date rule passes
    $date = now()->toDateString();
    $slots = app(SlotService::class)->getAvailableSlots($doc->id, $date);
    if (empty($slots)) {
        // Fallback: invent a late slot unlikely to collide
        $slots = ['23:45'];
    }
    $appt = app(AppointmentService::class)->bookAppointment([
        'doctor_id' => $doc->id,
        'department_id' => $doc->department_id,
        'appointment_date' => $date,
        'appointment_time' => $slots[array_key_last($slots)],
        'first_name' => 'Lifecycle',
        'last_name' => 'Guest',
        'phone' => $phone,
        'date_of_birth' => '1992-05-01',
        'gender' => 'Male',
        'is_guest_booking' => true,
        'reason' => 'Lifecycle test',
    ]);
    $guest = $appt->patient;
    ok('1 Guest appointment booking', $appt->is_guest_booking && $guest?->is_guest, $appt->appointment_number);
    ok('1b Guest uses GST reference', str_starts_with((string) $guest->mr_number, 'GST-'), $guest->mr_number);
    ok('1c Appointment QR present', filled($appt->qr_token));
    ok('1d Patient QR present', filled($guest->qr_token));

    // 2. Guest appointment QR scan / check-in → OPD
    $checked = app(QrCheckInService::class)->checkIn($appt->qr_token, $admin->id);
    $opd = OpdVisit::where('appointment_id', $appt->id)->first();
    ok('2 Guest QR check-in', $checked->status === 'Checked In');
    ok('2b OPD queue created', (bool) $opd && $opd->queue_status === 'Waiting', $opd?->token_number ?? 'missing');

    // 7/8 OPD consultation history
    $consult = app(OpdWorkflowService::class)->saveConsultation($opd, [
        'chief_complaint' => 'Fever',
        'symptoms' => 'Cough',
        'diagnosis' => 'Viral fever',
        'treatment_plan' => 'Rest + fluids',
        'clinical_notes' => 'Stable',
    ], [
        ['medicine_name' => 'Paracetamol', 'dosage' => '500mg', 'frequency' => '1-0-1', 'duration' => '3 days'],
    ], [
        'blood_pressure' => '120/80',
        'temperature' => 99.1,
        'pulse' => 88,
        'weight' => 70,
    ], $admin->id, true);
    ok('7/8 Consultation saved as historical record', $consult->status === 'completed' && $consult->diagnosis === 'Viral fever');

    // 3 Guest-to-registered conversion
    $converted = app(PatientConversionService::class)->convertInPlace($guest, [
        'first_name' => 'Lifecycle',
        'last_name' => 'Guest',
        'father_husband_name' => 'Test Father',
        'date_of_birth' => '1992-05-01',
        'gender' => 'Male',
        'phone' => $phone,
        'cnic' => '35202-'.random_int(1000000, 9999999).'-1',
        'address' => 'Lahore',
        'emergency_contact_name' => 'Relative',
        'emergency_contact_phone' => '+92 300 1110000',
    ], $admin->id);
    ok('3 Guest-to-registered conversion', ! $converted->is_guest && str_starts_with($converted->mr_number, 'SHC-'), $converted->mr_number);
    ok('5 Permanent MR assigned and guest ref retained', filled($converted->guest_reference) && $converted->guest_reference !== $converted->mr_number, $converted->guest_reference);

    // 4 Returning patient identification (same phone)
    $matches = app(PatientIdentityService::class)->findDuplicates($phone, $converted->cnic);
    ok('4 Returning patient identification', $matches->contains('id', $converted->id));

    // 6 Patient QR scanning
    $scan = app(UnifiedQrScanService::class)->process($converted->qr_token, 'identify', $admin->id);
    ok('6 Patient QR scanning', ($scan['success'] ?? false) && ($scan['type'] ?? '') === 'patient');

    // 9 Emergency admission without delaying for guest (create new guest)
    $guest2 = app(PatientIdentityService::class)->createGuestPatient([
        'first_name' => 'Emergency',
        'last_name' => 'Case',
        'phone' => '+92 301 '.random_int(1000000, 9999999),
        'gender' => 'Female',
        'date_of_birth' => '1985-01-01',
    ]);
    $ward = Ward::with(['beds' => fn ($q) => $q->where('status', Bed::STATUS_AVAILABLE)])->get()->first(fn ($w) => $w->beds->isNotEmpty());
    ok('9a Available ward/bed for admission', (bool) $ward, $ward?->name ?? 'none');
    if ($ward) {
        $bed = $ward->beds->first();
        $admission = app(AdmissionService::class)->admit($guest2, [
            'doctor_id' => $doc->id,
            'department_id' => $doc->department_id,
            'ward_id' => $ward->id,
            'bed_id' => $bed->id,
            'admission_reason' => 'Emergency observation',
        ], $admin->id);
        ok('9 Emergency admission while guest', $admission->isActive() && $guest2->fresh()->is_guest, $admission->admission_number);

        // 10 Primary attendant
        $attendant = app(AdmissionService::class)->registerPrimaryAttendant($admission, [
            'name' => 'Primary Relative',
            'phone' => '+92 302 1112233',
            'relationship' => 'Spouse',
        ], $admin->id);
        ok('10 Primary attendant registration', $attendant->is_primary && filled($attendant->qr_token));

        // Ensure visiting hours allow entry for test (global policy open all day)
        VisitorPolicy::query()->update([
            'visiting_hours' => [
                'day' => ['start' => '00:00', 'end' => '23:59'],
                'night' => ['start' => '00:00', 'end' => '23:59'],
            ],
            'max_simultaneous_visitors' => 5,
            'max_temporary_visitors' => 10,
            'max_visit_duration_minutes' => 1,
        ]);

        $visitorSvc = app(VisitorPassService::class);

        // 11 Multiple temporary visitors
        $pass1 = $visitorSvc->issueTemporaryPass($admission, ['visitor_name' => 'Visitor One', 'relationship' => 'Brother'], $admin->id);
        $pass2 = $visitorSvc->issueTemporaryPass($admission, ['visitor_name' => 'Visitor Two', 'relationship' => 'Sister'], $admin->id);
        ok('11 Multiple temporary visitors', $pass1->id !== $pass2->id);

        // 12 Morning entry/exit
        $session1 = $visitorSvc->recordEntry($pass1->qr_token, $admin->id, 'gate');
        ok('12 Visitor morning entry', $session1->status === 'inside');
        $exit1 = $visitorSvc->recordExit($pass1->qr_token, $admin->id, 'gate');
        ok('12b Visitor morning exit', $exit1->status === 'exited');

        // 13 Same visitor returning at night
        $session2 = $visitorSvc->recordEntry($pass1->qr_token, $admin->id, 'gate');
        ok('13 Same visitor return creates new session', $session2->id !== $session1->id && $session2->status === 'inside');

        // 18 Duplicate active entry prevention
        try {
            $visitorSvc->recordEntry($pass1->qr_token, $admin->id, 'gate');
            ok('18 Duplicate QR entry prevention', false, 'allowed duplicate');
        } catch (Throwable $e) {
            ok('18 Duplicate QR entry prevention', true, $e->getMessage());
        }
        $visitorSvc->recordExit($pass1->qr_token, $admin->id, 'gate');

        // 14 Different day / second visitor
        $session3 = $visitorSvc->recordEntry($pass2->qr_token, $admin->id, 'gate');
        ok('14 Multiple visitors sessions', $session3->status === 'inside');

        // 15/16 Policy exists ward-wise
        $icuPolicy = VisitorPolicy::where('ward_type', 'ICU')->where('is_active', true)->first();
        ok('15 Ward-wise visitor limits configured', (bool) $icuPolicy && $icuPolicy->max_simultaneous_visitors >= 1);
        ok('16 Visiting hours configured', is_array($icuPolicy?->visiting_hours));

        // 17 Overstay alerts
        VisitorVisitSession::where('id', $session3->id)->update(['entered_at' => now()->subMinutes(10)]);
        $overstayCount = $visitorSvc->detectOverstays();
        ok('17 Overstay alerts', $overstayCount >= 1 || VisitorVisitSession::where('id', $session3->id)->value('is_overstay'));

        // Primary attendant entry
        $attPass = VisitorPass::where('attendant_id', $attendant->id)->first();
        $attSession = $visitorSvc->recordEntry($attPass->qr_token, $admin->id, 'gate');
        ok('10b Primary attendant can enter', $attSession->status === 'inside');
    }

    // 19 Unauthorized / invalid QR
    try {
        app(UnifiedQrScanService::class)->process('not-a-real-token', 'identify', $admin->id);
        ok('19 Unauthorized QR access prevention', false);
    } catch (Throwable $e) {
        ok('19 Unauthorized QR access prevention', true, $e->getMessage());
    }

    // 20 Role-based permissions
    $perms = app(PermissionService::class);
    $security = User::where('role', 'security_staff')->first();
    if (! $security) {
        $security = User::create([
            'name' => 'Security Test',
            'email' => 'security-test-'.time().'@shifacore.pk',
            'password' => 'password',
            'role' => 'security_staff',
            'is_active' => true,
        ]);
    }
    ok('20 Security role visitors access', $perms->allows($security, 'visitors', 'update'));
    ok('20b Security blocked from users module', ! $perms->allows($security, 'users', 'view'));
    ok('20c Doctor has OPD update', $perms->allows(User::where('role', 'doctor')->first(), 'opd', 'update'));

} catch (Throwable $e) {
    ok('Fatal test error', false, $e->getMessage()."\n".$e->getTraceAsString());
}

echo implode(PHP_EOL, $results).PHP_EOL;
echo PHP_EOL.($fail === 0 ? 'ALL PATIENT LIFECYCLE CHECKS PASSED' : "FAILED: {$fail} check(s)").PHP_EOL;
exit($fail === 0 ? 0 : 1);
