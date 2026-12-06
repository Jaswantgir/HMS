<?php

use App\Models\SystemSetting;
use App\Models\User;
use App\Models\VisitorPolicy;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Hash;

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

if (! User::where('email', 'security@shifacore.pk')->exists()) {
    User::create([
        'name' => 'Security Desk',
        'email' => 'security@shifacore.pk',
        'password' => Hash::make('password'),
        'role' => 'security_staff',
        'phone' => '+92 300 5556677',
        'department' => 'Security',
        'is_active' => true,
    ]);
    echo "Created security user\n";
} else {
    echo "Security user exists\n";
}

if (VisitorPolicy::count() === 0) {
    VisitorPolicy::create([
        'name' => 'Global Default',
        'max_simultaneous_visitors' => 2,
        'max_temporary_visitors' => 4,
        'primary_attendant_allowed' => true,
        'max_visit_duration_minutes' => 60,
        'visiting_hours' => [
            'day' => ['start' => '00:00', 'end' => '23:59'],
            'night' => ['start' => '00:00', 'end' => '23:59'],
        ],
        'overstay_alerts_enabled' => true,
        'is_active' => true,
    ]);

    foreach (['General' => 2, 'ICU' => 1, 'Private' => 3, 'Emergency' => 1] as $t => $m) {
        VisitorPolicy::create([
            'name' => $t.' Ward Policy',
            'ward_type' => $t,
            'max_simultaneous_visitors' => $m,
            'max_temporary_visitors' => $m + 2,
            'primary_attendant_allowed' => true,
            'max_visit_duration_minutes' => $t === 'ICU' ? 30 : 60,
            'visiting_hours' => [
                'day' => ['start' => '09:00', 'end' => '13:00'],
                'night' => ['start' => '17:00', 'end' => '20:00'],
            ],
            'overstay_alerts_enabled' => true,
            'is_active' => true,
        ]);
    }
    echo "Seeded visitor policies\n";
} else {
    echo 'Policies: '.VisitorPolicy::count()."\n";
}

SystemSetting::setValue('visitor_pass_validity_hours', '12', 'patient_lifecycle');
SystemSetting::setValue('mr_prefix', 'SHC', 'patient_lifecycle');
SystemSetting::setValue('guest_prefix', 'GST', 'patient_lifecycle');
echo "OK\n";
