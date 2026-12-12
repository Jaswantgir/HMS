<?php

/**
 * Full web application E2E smoke test.
 * Usage: php tests/full_web_e2e_test.php [baseUrl]
 */

$base = rtrim($argv[1] ?? 'http://127.0.0.1:8000', '/');
$jar = sys_get_temp_dir().DIRECTORY_SEPARATOR.'hms_e2e_cookies.txt';
@unlink($jar);

$results = [];
$fail = 0;
$pass = 0;

function req(string $method, string $url, array $opts = []): array
{
    global $jar;
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_HEADER => true,
        CURLOPT_CUSTOMREQUEST => $method,
        CURLOPT_COOKIEJAR => $jar,
        CURLOPT_COOKIEFILE => $jar,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTPHEADER => $opts['headers'] ?? [],
    ]);
    if (isset($opts['body'])) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, $opts['body']);
    }
    $raw = curl_exec($ch);
    $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err = curl_error($ch);
    curl_close($ch);
    if ($raw === false) {
        return ['code' => 0, 'headers' => '', 'body' => '', 'error' => $err];
    }
    [$h, $b] = array_pad(explode("\r\n\r\n", $raw, 2), 2, '');

    return ['code' => $code, 'headers' => $h, 'body' => $b, 'error' => ''];
}

function loc(array $r): string
{
    return preg_match('/^Location:\s*(.+)$/mi', $r['headers'], $m) ? trim($m[1]) : '';
}

function csrf(string $html): ?string
{
    if (preg_match('/name="_token"\s+value="([^"]+)"/', $html, $m)) {
        return $m[1];
    }
    if (preg_match('/name="csrf-token"\s+content="([^"]+)"/', $html, $m)) {
        return $m[1];
    }

    return null;
}

function check(string $label, bool $ok, string $detail = ''): void
{
    global $results, $fail, $pass;
    if ($ok) {
        $pass++;
    } else {
        $fail++;
    }
    $results[] = ($ok ? 'PASS' : 'FAIL').' | '.$label.($detail !== '' ? ' — '.$detail : '');
}

function followGet(string $url): array
{
    $r = req('GET', $url);
    if (in_array($r['code'], [301, 302, 303], true)) {
        $l = loc($r);
        if ($l !== '') {
            if (! str_starts_with($l, 'http')) {
                global $base;
                $l = $base.'/'.ltrim($l, '/');
            }

            return req('GET', $l);
        }
    }

    return $r;
}

function loginAs(string $email, string $password = 'password'): array
{
    global $base, $jar;
    @unlink($jar);
    $page = req('GET', $base.'/login');
    $token = csrf($page['body']);
    $post = req('POST', $base.'/login', [
        'headers' => ['Content-Type: application/x-www-form-urlencoded'],
        'body' => http_build_query(['_token' => $token, 'email' => $email, 'password' => $password, 'remember' => '1']),
    ]);

    return $post;
}

function logout(): void
{
    global $base, $jar;
    $page = req('GET', $base.'/admin');
    if ($page['code'] !== 200) {
        $page = req('GET', $base.'/patient/dashboard');
    }
    $token = csrf($page['body'] ?? '');
    if (! $token) {
        $login = req('GET', $base.'/login');
        $token = csrf($login['body'] ?? '') ?: '';
    }
    req('POST', $base.'/logout', [
        'headers' => ['Content-Type: application/x-www-form-urlencoded'],
        'body' => http_build_query(['_token' => $token]),
    ]);
    @unlink($jar);
}

// ---------------------------------------------------------------------------
// 1. Public pages
// ---------------------------------------------------------------------------
$publicPaths = [
    '/' => 'Home',
    '/about' => 'About',
    '/doctors' => 'Doctors',
    '/departments' => 'Departments',
    '/services' => 'Services',
    '/contact' => 'Contact',
    '/privacy' => 'Privacy',
    '/terms' => 'Terms',
    '/appointments/book' => 'Book appointment',
    '/appointments/lookup' => 'Guest lookup',
    '/emergency/availability' => 'Emergency availability',
    '/emergency/request' => 'Emergency request',
    '/login' => 'Login',
    '/register' => 'Register',
    '/password/forgot' => 'Forgot password',
];

foreach ($publicPaths as $path => $label) {
    $r = req('GET', $base.$path);
    check("Public {$label} ({$path})", $r['code'] === 200, (string) $r['code']);
}

// ---------------------------------------------------------------------------
// 2. Public AJAX APIs
// ---------------------------------------------------------------------------
require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$doctor = App\Models\Doctor::query()->where('is_available', true)->with('user')->first();
$deptId = $doctor?->department_id;
$doctorId = $doctor?->id;

$docsApi = req('GET', $base.'/api/public/doctors?department_id='.$deptId);
check('API doctors by department', $docsApi['code'] === 200 && str_contains($docsApi['body'], '"doctors"'), (string) $docsApi['code']);

$date = now()->next('Wednesday')->toDateString();
$slotsApi = req('GET', $base.'/api/public/slots?doctor_id='.$doctorId.'&date='.$date);
$slotsJson = json_decode($slotsApi['body'], true);
$slot = $slotsJson['slots'][0] ?? null;
check('API public slots', $slotsApi['code'] === 200 && is_array($slotsJson['slots'] ?? null), 'slots='.count($slotsJson['slots'] ?? []));

// ---------------------------------------------------------------------------
// 3. Guest appointment booking → confirmation → PDF → lookup
// ---------------------------------------------------------------------------
@unlink($jar);
$bookPage = req('GET', $base.'/appointments/book');
$token = csrf($bookPage['body']);
check('Booking form CSRF', (bool) $token);

if (! $slot) {
    check('Have available slot for booking', false, 'no slots');
} else {
    $book = req('POST', $base.'/appointments/book', [
        'headers' => ['Content-Type: application/x-www-form-urlencoded'],
        'body' => http_build_query([
            '_token' => $token,
            'department_id' => $deptId,
            'doctor_id' => $doctorId,
            'appointment_date' => $date,
            'appointment_time' => $slot,
            'first_name' => 'E2E',
            'last_name' => 'Guest',
            'phone' => '+92 300 5557788',
            'date_of_birth' => '1992-05-15',
            'gender' => 'Male',
            'reason' => 'E2E smoke test booking',
            'email' => 'e2e.guest.'.time().'@example.com',
        ]),
    ]);
    $bookLoc = loc($book);
    check('Guest booking redirects to confirmation', in_array($book['code'], [302, 303], true) && str_contains($bookLoc, '/appointments/confirmation/'), $bookLoc ?: (string) $book['code']);

    $confirmUrl = str_starts_with($bookLoc, 'http') ? $bookLoc : $base.$bookLoc;
    $confirm = req('GET', $confirmUrl);
    check('Confirmation page 200', $confirm['code'] === 200, (string) $confirm['code']);
    check('Confirmation shows Download button', str_contains($confirm['body'], 'Download Confirmation'));
    check('Confirmation download URL is /download', str_contains($confirm['body'], '/download'));

    preg_match('#/appointments/confirmation/([^/"\']+)#', $confirmUrl, $m);
    $apptKey = $m[1] ?? null;
    $appt = $apptKey
        ? App\Models\Appointment::query()->where('guest_access_token', $apptKey)->first()
        : null;
    check('Booked appointment exists in DB via access token', (bool) $appt, $appt?->appointment_number ?? 'missing');
    check('Confirmation URL uses unguessable token (not numeric id)', $apptKey && ! ctype_digit((string) $apptKey) && strlen((string) $apptKey) >= 32, (string) $apptKey);

    if ($appt) {
        $pdf = req('GET', $base.'/appointments/confirmation/'.$appt->guest_access_token.'/download');
        check('PDF download via token 200', $pdf['code'] === 200, (string) $pdf['code']);
        check('PDF content-type', str_contains(strtolower($pdf['headers']), 'application/pdf'));
        check('PDF magic bytes', str_starts_with($pdf['body'], '%PDF'));

        $pdfById = req('GET', $base.'/appointments/confirmation/'.$appt->id.'/download');
        check('PDF download by numeric id blocked', $pdfById['code'] === 404, (string) $pdfById['code']);

        $pdfByNumber = req('GET', $base.'/appointments/confirmation/'.$appt->appointment_number.'/download');
        check('PDF download by appointment number blocked', $pdfByNumber['code'] === 404, (string) $pdfByNumber['code']);

        $confirmByNumber = req('GET', $base.'/appointments/confirmation/'.$appt->appointment_number);
        check('Confirmation by appointment number blocked', $confirmByNumber['code'] === 404, (string) $confirmByNumber['code']);

        // Guest lookup by number + mobile
        @unlink($jar);
        $lookupPage = req('GET', $base.'/appointments/lookup');
        $lt = csrf($lookupPage['body']);
        $lookup = req('POST', $base.'/appointments/lookup', [
            'headers' => ['Content-Type: application/x-www-form-urlencoded'],
            'body' => http_build_query([
                '_token' => $lt,
                'lookup_type' => 'number_mobile',
                'appointment_number' => $appt->appointment_number,
                'mobile' => '03005557788',
            ]),
        ]);
        // May be 200 with results on same page
        check('Guest lookup response', in_array($lookup['code'], [200, 302], true), (string) $lookup['code']);
        $lookupBody = $lookup['body'];
        if ($lookup['code'] === 302) {
            $lookupBody = req('GET', str_starts_with(loc($lookup), 'http') ? loc($lookup) : $base.loc($lookup))['body'];
        }
        check('Guest lookup finds appointment', str_contains($lookupBody, $appt->appointment_number), $appt->appointment_number);
        check('Guest lookup View Full Confirmation uses access token',
            str_contains($lookupBody, '/appointments/confirmation/'.$appt->guest_access_token)
        );

        if (! empty($appt->guest_access_token)) {
            @unlink($jar);
            $lookupPage = req('GET', $base.'/appointments/lookup');
            $lt = csrf($lookupPage['body']);
            $lookupTok = req('POST', $base.'/appointments/lookup', [
                'headers' => ['Content-Type: application/x-www-form-urlencoded'],
                'body' => http_build_query([
                    '_token' => $lt,
                    'lookup_type' => 'guest_token',
                    'guest_access_token' => $appt->guest_access_token,
                ]),
            ]);
            $tb = $lookupTok['body'];
            if ($lookupTok['code'] === 302) {
                $tb = req('GET', str_starts_with(loc($lookupTok), 'http') ? loc($lookupTok) : $base.loc($lookupTok))['body'];
            }
            check('Guest lookup by token', str_contains($tb, $appt->appointment_number));
        }
    }
}

// ---------------------------------------------------------------------------
// 4. Contact form
// ---------------------------------------------------------------------------
@unlink($jar);
$contact = req('GET', $base.'/contact');
$ct = csrf($contact['body']);
$contactPost = req('POST', $base.'/contact', [
    'headers' => ['Content-Type: application/x-www-form-urlencoded'],
    'body' => http_build_query([
        '_token' => $ct,
        'name' => 'E2E Tester',
        'email' => 'e2e@example.com',
        'phone' => '+92 300 1112233',
        'subject' => 'E2E contact',
        'message' => 'Automated smoke test message.',
    ]),
]);
check('Contact form submit', in_array($contactPost['code'], [200, 302], true), (string) $contactPost['code']);

// ---------------------------------------------------------------------------
// 5. Emergency request
// ---------------------------------------------------------------------------
@unlink($jar);
$er = req('GET', $base.'/emergency/request');
$et = csrf($er['body']);
$erPost = req('POST', $base.'/emergency/request', [
    'headers' => ['Content-Type: application/x-www-form-urlencoded'],
    'body' => http_build_query([
        '_token' => $et,
        'patient_name' => 'E2E Emergency',
        'contact_number' => '+92 300 9998877',
        'emergency_type' => 'Trauma',
        'patient_condition' => 'Stable for testing',
        'location' => 'Test Area Lahore',
    ]),
]);
check('Emergency request submit', in_array($erPost['code'], [200, 302], true), (string) $erPost['code']);

// ---------------------------------------------------------------------------
// 6. Auth: guest protection, all roles, patient portal, RBAC
// ---------------------------------------------------------------------------
@unlink($jar);
$guestAdmin = req('GET', $base.'/admin');
check('Guest blocked from admin', in_array($guestAdmin['code'], [302, 303], true) && str_contains(loc($guestAdmin), '/login'), loc($guestAdmin));

$accounts = [
    'admin@shifacore.pk' => ['/admin', ['/admin/users' => 200, '/admin/settings' => 200, '/admin/qr' => 200]],
    'hadmin@shifacore.pk' => ['/admin', ['/admin/users' => 200]],
    'reception@shifacore.pk' => ['/admin', ['/admin/qr' => 200, '/admin/users' => 403, '/admin/website/services' => 403]],
    'sadia@shifacore.pk' => ['/admin', ['/admin/medical-reports' => 200, '/admin/qr' => 403]],
    'ed@shifacore.pk' => ['/admin', ['/admin/emergency-requests' => 200, '/admin/ambulances' => 200]],
    'ward@shifacore.pk' => ['/admin', ['/admin/wards' => 200, '/admin/beds' => 200, '/admin/appointments' => 403]],
    'ambulance@shifacore.pk' => ['/admin', ['/admin/ambulances' => 200, '/admin/patients' => 403]],
    'patient@shifacore.pk' => ['/patient/dashboard', ['/admin' => 403, '/patient/appointments' => 200, '/patient/profile' => 200, '/patient/records' => 200]],
];

foreach ($accounts as $email => [$home, $checks]) {
    $login = loginAs($email);
    check("Login {$email}", in_array($login['code'], [302, 303], true), loc($login) ?: (string) $login['code']);
    check("Login redirect {$email}", str_contains(loc($login), $home), loc($login));

    $homePage = req('GET', $base.$home);
    if (in_array($homePage['code'], [301, 302], true)) {
        $homePage = followGet($base.$home);
    }
    check("Home page for {$email}", $homePage['code'] === 200, (string) $homePage['code']);

    if ($email === 'admin@shifacore.pk') {
        check('Admin dashboard has stats', str_contains($homePage['body'], 'Total Patients') || str_contains($homePage['body'], 'Today'));
        check('Admin sidebar role-filtered markup', str_contains($homePage['body'], 'ShifaCore Admin'));
    }

    if ($email === 'sadia@shifacore.pk') {
        $pp = req('GET', $base.'/patient/dashboard');
        check('Doctor redirected from patient portal', in_array($pp['code'], [302, 303], true) && str_contains(loc($pp), '/admin'), loc($pp) ?: (string) $pp['code']);
    }

    foreach ($checks as $path => $expected) {
        $r = req('GET', $base.$path);
        check("{$email} GET {$path}", $r['code'] === $expected, 'got '.$r['code']." expected {$expected}");
    }

    logout();
}

// ---------------------------------------------------------------------------
// 7. Admin modules for super admin (happy path pages)
// ---------------------------------------------------------------------------
loginAs('admin@shifacore.pk');
$adminModules = [
    '/admin',
    '/admin/patients',
    '/admin/appointments',
    '/admin/qr',
    '/admin/doctors',
    '/admin/departments',
    '/admin/rosters',
    '/admin/wards',
    '/admin/beds',
    '/admin/emergency-requests',
    '/admin/ambulances',
    '/admin/medical-reports',
    '/admin/prescriptions',
    '/admin/website/services',
    '/admin/website/testimonials',
    '/admin/website/settings',
    '/admin/website/messages',
    '/admin/availability',
    '/admin/notifications',
    '/admin/reports',
    '/admin/users',
    '/admin/settings',
];
foreach ($adminModules as $path) {
    $r = req('GET', $base.$path);
    check("Admin module {$path}", $r['code'] === 200, (string) $r['code']);
}

// QR process with a known appointment (force date to today for check-in if needed)
$qrAppt = App\Models\Appointment::query()
    ->whereNotNull('qr_token')
    ->where('status', '!=', App\Models\Appointment::STATUS_CANCELLED)
    ->latest('id')
    ->first();
if ($qrAppt) {
    $qrAppt->appointment_date = now()->toDateString();
    if (in_array($qrAppt->status, [App\Models\Appointment::STATUS_COMPLETED, App\Models\Appointment::STATUS_CHECKED_IN], true)) {
        $qrAppt->status = App\Models\Appointment::STATUS_CONFIRMED;
        $qrAppt->checked_in_at = null;
        $qrAppt->checked_out_at = null;
    }
    $qrAppt->save();

    $qrPage = req('GET', $base.'/admin/qr');
    $qt = csrf($qrPage['body']);
    $scan = req('POST', $base.'/admin/qr/scan', [
        'headers' => ['Content-Type: application/x-www-form-urlencoded', 'Accept: application/json'],
        'body' => http_build_query([
            '_token' => $qt,
            'token' => $qrAppt->qr_token,
            'action' => 'check_in',
        ]),
    ]);
    check('QR check-in request accepted', in_array($scan['code'], [200, 302], true), (string) $scan['code'].' '.substr($scan['body'], 0, 120));
}

logout();

// ---------------------------------------------------------------------------
// 8. Patient registration
// ---------------------------------------------------------------------------
@unlink($jar);
$regEmail = 'e2e.patient.'.time().'@example.com';
$regPage = req('GET', $base.'/register');
$rt = csrf($regPage['body']);
$reg = req('POST', $base.'/register', [
    'headers' => ['Content-Type: application/x-www-form-urlencoded'],
    'body' => http_build_query([
        '_token' => $rt,
        'first_name' => 'E2E',
        'last_name' => 'Patient',
        'email' => $regEmail,
        'phone' => '+92 301 '.random_int(1000000, 9999999),
        'date_of_birth' => '1995-01-20',
        'gender' => 'Female',
        'password' => 'Password1!',
        'password_confirmation' => 'Password1!',
    ]),
]);
check('Patient registration redirects', in_array($reg['code'], [302, 303], true) && str_contains(loc($reg), '/patient'), loc($reg) ?: (string) $reg['code']);
$pd = req('GET', $base.'/patient/dashboard');
check('New patient dashboard', $pd['code'] === 200, (string) $pd['code']);
logout();

// ---------------------------------------------------------------------------
// Report
// ---------------------------------------------------------------------------
echo implode(PHP_EOL, $results).PHP_EOL;
echo PHP_EOL."Summary: {$pass} passed, {$fail} failed".PHP_EOL;
exit($fail === 0 ? 0 : 1);
