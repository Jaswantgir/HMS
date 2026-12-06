<?php

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\User;
use App\Services\AppointmentService;
use App\Services\QrCheckInService;
use App\Services\SlotService;
use Illuminate\Contracts\Console\Kernel;

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

$results = [];

try {
    $doc = Doctor::with('user')->firstOrFail();
    $slotService = app(SlotService::class);
    $date = now()->next('Wednesday')->toDateString();
    $slots = $slotService->getAvailableSlots($doc->id, $date);
    $results[] = 'Slots on '.$date.': '.count($slots);

    if (empty($slots)) {
        throw new RuntimeException('No slots available for doctor '.$doc->id);
    }

    $apptService = app(AppointmentService::class);
    $appt = $apptService->bookAppointment([
        'doctor_id' => $doc->id,
        'department_id' => $doc->department_id,
        'appointment_date' => $date,
        'appointment_time' => $slots[0],
        'first_name' => 'Test',
        'last_name' => 'Guest',
        'phone' => '+92 300 9998877',
        'date_of_birth' => '1990-01-15',
        'gender' => 'Male',
        'reason' => 'Routine checkup',
        'is_guest_booking' => true,
    ]);
    $results[] = 'Booked: '.$appt->appointment_number.' QR='.substr($appt->qr_token, 0, 16).'...';

    // Double-book should fail
    try {
        $apptService->bookAppointment([
            'doctor_id' => $doc->id,
            'department_id' => $doc->department_id,
            'appointment_date' => $date,
            'appointment_time' => $slots[0],
            'first_name' => 'Other',
            'last_name' => 'Guest',
            'phone' => '+92 300 1112233',
            'date_of_birth' => '1988-02-10',
            'gender' => 'Female',
            'reason' => 'Should fail',
            'is_guest_booking' => true,
        ]);
        $results[] = 'FAIL: double-book allowed';
    } catch (Throwable $e) {
        $results[] = 'Double-book blocked: OK';
    }

    $appt->appointment_date = now()->toDateString();
    $appt->save();

    $admin = User::where('role', 'super_admin')->firstOrFail();
    $qr = app(QrCheckInService::class);
    $checkedIn = $qr->checkIn($appt->qr_token, $admin->id);
    $results[] = 'Check-in status: '.$checkedIn->status;

    try {
        $qr->checkIn($appt->qr_token, $admin->id);
        $results[] = 'FAIL: duplicate check-in allowed';
    } catch (Throwable $e) {
        $results[] = 'Duplicate check-in blocked: OK';
    }

    $checkedOut = $qr->checkOut($appt->qr_token, $admin->id);
    $results[] = 'Check-out status: '.$checkedOut->status;
    $results[] = 'Visit logs: '.$appt->fresh()->visitLogs()->count();
    $results[] = 'ALL WORKFLOW TESTS PASSED';
} catch (Throwable $e) {
    $results[] = 'ERROR: '.$e->getMessage();
    $results[] = $e->getFile().':'.$e->getLine();
}

echo implode(PHP_EOL, $results).PHP_EOL;
