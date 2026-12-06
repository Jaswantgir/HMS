<?php

/**
 * Auth + RBAC smoke tests for ShifaCore HMS.
 * Run: php tests/auth_admin_audit_test.php
 */

use App\Models\User;
use App\Services\PermissionService;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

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

$permissions = app(PermissionService::class);

$accounts = [
    'admin@shifacore.pk' => 'super_admin',
    'hadmin@shifacore.pk' => 'hospital_admin',
    'reception@shifacore.pk' => 'receptionist',
    'sadia@shifacore.pk' => 'doctor',
    'ed@shifacore.pk' => 'emergency_staff',
    'ward@shifacore.pk' => 'ward_manager',
    'ambulance@shifacore.pk' => 'ambulance_operator',
    'patient@shifacore.pk' => 'patient',
];

foreach ($accounts as $email => $role) {
    $user = User::query()->where('email', $email)->first();
    ok("Seeded account exists: {$email}", (bool) $user, $user?->role ?? 'missing');
    if (! $user) {
        continue;
    }
    ok("Role matches for {$email}", $user->role === $role, "expected {$role}, got {$user->role}");
    ok("Password works for {$email}", Hash::check('password', $user->password));
}

$matrix = [
    'super_admin' => ['users' => true, 'settings' => true, 'qr' => true, 'ambulances' => true],
    'receptionist' => ['users' => false, 'settings' => false, 'qr' => true, 'ambulances' => false, 'patients' => true],
    'doctor' => ['qr' => false, 'medical_reports' => true, 'patients' => true, 'wards' => false],
    'emergency_staff' => ['emergency' => true, 'ambulances' => true, 'website' => false, 'qr' => false],
    'ward_manager' => ['wards' => true, 'beds' => true, 'appointments' => false, 'users' => false],
    'ambulance_operator' => ['ambulances' => true, 'patients' => false, 'website' => false],
];

foreach ($matrix as $role => $mods) {
    $user = new User(['role' => $role]);
    foreach ($mods as $module => $allowed) {
        $actual = $permissions->allows($user, $module, 'view');
        ok("Permission {$role} → {$module}.view", $actual === $allowed, $actual ? 'allowed' : 'denied');
    }
}

$reception = User::query()->where('email', 'reception@shifacore.pk')->first();
if ($reception) {
    $navLabels = array_column($permissions->navigationFor($reception), 'label');
    ok('Receptionist nav excludes Users & Roles', ! in_array('Users & Roles', $navLabels, true));
    ok('Receptionist nav includes QR Check-In', in_array('QR Check-In', $navLabels, true));
    ok('Receptionist nav excludes Website', ! in_array('Website', $navLabels, true));
}

$doctor = User::query()->where('email', 'sadia@shifacore.pk')->first();
if ($doctor) {
    $navLabels = array_column($permissions->navigationFor($doctor), 'label');
    ok('Doctor nav excludes QR Check-In', ! in_array('QR Check-In', $navLabels, true));
    ok('Doctor nav includes Medical Reports', in_array('Medical Reports', $navLabels, true));
}

$patient = User::query()->where('email', 'patient@shifacore.pk')->first();
if ($patient) {
    ok('Patient is not staff', ! $patient->isStaff());
    ok('Patient cannot access admin dashboard module', ! $permissions->allows($patient, 'dashboard', 'view'));
}

// Dashboard stats sanity (no exception)
try {
    $controller = app(\App\Http\Controllers\Admin\DashboardController::class);
    $admin = User::query()->where('role', 'super_admin')->first();
    Auth::login($admin);
    $view = $controller->index();
    $data = $view->getData();
    foreach ([
        'totalPatients', 'todayAppointments', 'pending', 'checkedIn',
        'availableDoctors', 'availableBeds', 'occupiedBeds',
        'emergencyRequests', 'incomingAmbulances', 'recentActivity',
    ] as $key) {
        ok("Dashboard provides {$key}", array_key_exists($key, $data));
    }
    Auth::logout();
} catch (Throwable $e) {
    ok('Dashboard controller runs', false, $e->getMessage());
}

echo implode(PHP_EOL, $results).PHP_EOL;
echo PHP_EOL.($fail === 0 ? 'ALL CHECKS PASSED' : "FAILED: {$fail}").PHP_EOL;
exit($fail === 0 ? 0 : 1);
