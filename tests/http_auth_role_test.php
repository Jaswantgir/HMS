<?php

/**
 * HTTP auth/role tests against local server.
 * Usage: php tests/http_auth_role_test.php [baseUrl]
 */

$base = rtrim($argv[1] ?? 'http://127.0.0.1:8001', '/');
$cookieJar = sys_get_temp_dir().DIRECTORY_SEPARATOR.'hms_http_test_cookies.txt';
@unlink($cookieJar);

$results = [];
$fail = 0;

function request(string $method, string $url, array $opts = []): array
{
    global $cookieJar;
    $ch = curl_init($url);
    $headers = $opts['headers'] ?? [];
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_HEADER => true,
        CURLOPT_CUSTOMREQUEST => $method,
        CURLOPT_COOKIEJAR => $cookieJar,
        CURLOPT_COOKIEFILE => $cookieJar,
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_TIMEOUT => 20,
    ]);
    if (! empty($opts['body'])) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, $opts['body']);
    }
    $raw = curl_exec($ch);
    $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err = curl_error($ch);
    curl_close($ch);
    if ($raw === false) {
        return ['code' => 0, 'headers' => '', 'body' => '', 'error' => $err];
    }
    [$headersOut, $body] = array_pad(explode("\r\n\r\n", $raw, 2), 2, '');

    return ['code' => $code, 'headers' => $headersOut, 'body' => $body, 'error' => ''];
}

function location(array $res): string
{
    if (preg_match('/^Location:\s*(.+)$/mi', $res['headers'], $m)) {
        return trim($m[1]);
    }

    return '';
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

function ok(string $label, bool $pass, string $detail = ''): void
{
    global $results, $fail;
    if (! $pass) {
        $fail++;
    }
    $results[] = ($pass ? 'PASS' : 'FAIL').' | '.$label.($detail !== '' ? ' — '.$detail : '');
}

// Guest pages
$home = request('GET', $base.'/');
ok('Public home 200', $home['code'] === 200, (string) $home['code']);

$forgot = request('GET', $base.'/password/forgot');
ok('Forgot password page 200', $forgot['code'] === 200, (string) $forgot['code']);

$guestAdmin = request('GET', $base.'/admin');
ok('Guest /admin redirects to login', in_array($guestAdmin['code'], [301, 302], true) && str_contains(location($guestAdmin), '/login'), location($guestAdmin) ?: 'code '.$guestAdmin['code']);

$book = request('GET', $base.'/appointments/book');
ok('Guest booking available', $book['code'] === 200, (string) $book['code']);

$accounts = [
    'admin@shifacore.pk' => ['/admin', true],
    'hadmin@shifacore.pk' => ['/admin', true],
    'reception@shifacore.pk' => ['/admin', true],
    'sadia@shifacore.pk' => ['/admin', true],
    'ed@shifacore.pk' => ['/admin', true],
    'ward@shifacore.pk' => ['/admin', true],
    'ambulance@shifacore.pk' => ['/admin', true],
    'patient@shifacore.pk' => ['/patient/dashboard', true],
];

foreach ($accounts as $email => [$expectPath, $expectOk]) {
    @unlink($cookieJar);
    $loginPage = request('GET', $base.'/login');
    $token = csrf($loginPage['body'] ?? '');
    ok("Login page CSRF for {$email}", (bool) $token);

    $login = request('POST', $base.'/login', [
        'headers' => ['Content-Type: application/x-www-form-urlencoded'],
        'body' => http_build_query([
            '_token' => $token,
            'email' => $email,
            'password' => 'password',
        ]),
    ]);
    $loc = location($login);
    ok("Login redirects for {$email}", in_array($login['code'], [302, 303], true), 'code '.$login['code'].' loc '.$loc);
    ok("Login target for {$email}", str_contains($loc, $expectPath), $loc);

    $dash = request('GET', $base.$expectPath);
    // may follow? we don't follow — if 302 to same, fetch again
    if (in_array($dash['code'], [301, 302], true)) {
        $dash = request('GET', rtrim($base.location($dash), '/') === rtrim($base, '/') ? $base.location($dash) : (str_starts_with(location($dash), 'http') ? location($dash) : $base.location($dash)));
    }
    ok("Authenticated page for {$email}", $dash['code'] === 200, (string) $dash['code']);

    // Unauthorized checks by role
    if ($email === 'reception@shifacore.pk') {
        $users = request('GET', $base.'/admin/users');
        ok('Receptionist blocked from /admin/users', $users['code'] === 403, (string) $users['code']);
        $website = request('GET', $base.'/admin/website/services');
        ok('Receptionist blocked from website CMS', $website['code'] === 403, (string) $website['code']);
        $qr = request('GET', $base.'/admin/qr');
        ok('Receptionist can open QR', $qr['code'] === 200, (string) $qr['code']);
    }

    if ($email === 'sadia@shifacore.pk') {
        $qr = request('GET', $base.'/admin/qr');
        ok('Doctor blocked from QR', $qr['code'] === 403, (string) $qr['code']);
        $reports = request('GET', $base.'/admin/medical-reports');
        ok('Doctor can open medical reports', $reports['code'] === 200, (string) $reports['code']);
        $patientPortal = request('GET', $base.'/patient/dashboard');
        ok('Doctor redirected away from patient portal', in_array($patientPortal['code'], [302, 303], true) && str_contains(location($patientPortal), '/admin'), location($patientPortal) ?: (string) $patientPortal['code']);
    }

    if ($email === 'ambulance@shifacore.pk') {
        $patients = request('GET', $base.'/admin/patients');
        ok('Ambulance operator blocked from patients', $patients['code'] === 403, (string) $patients['code']);
        $amb = request('GET', $base.'/admin/ambulances');
        ok('Ambulance operator can open ambulances', $amb['code'] === 200, (string) $amb['code']);
    }

    if ($email === 'patient@shifacore.pk') {
        $admin = request('GET', $base.'/admin');
        ok('Patient blocked from admin', $admin['code'] === 403, (string) $admin['code']);
    }

    // Logout
    $dashHtml = $dash['body'] ?? '';
    $logoutToken = csrf($dashHtml) ?: $token;
    $logout = request('POST', $base.'/logout', [
        'headers' => ['Content-Type: application/x-www-form-urlencoded'],
        'body' => http_build_query(['_token' => $logoutToken]),
    ]);
    ok("Logout for {$email}", in_array($logout['code'], [302, 303], true), (string) $logout['code']);

    $after = request('GET', $base.'/admin');
    ok("Session cleared for {$email}", in_array($after['code'], [302, 303], true) && str_contains(location($after), '/login'), location($after) ?: (string) $after['code']);
}

// Password reset request (mailer=log)
@unlink($cookieJar);
$forgotPage = request('GET', $base.'/password/forgot');
$token = csrf($forgotPage['body'] ?? '');
$send = request('POST', $base.'/password/forgot', [
    'headers' => ['Content-Type: application/x-www-form-urlencoded'],
    'body' => http_build_query([
        '_token' => $token,
        'email' => 'patient@shifacore.pk',
    ]),
]);
ok('Forgot password accepts valid email', in_array($send['code'], [302, 303], true), (string) $send['code']);

echo implode(PHP_EOL, $results).PHP_EOL;
echo PHP_EOL.($fail === 0 ? 'ALL HTTP CHECKS PASSED' : "FAILED: {$fail}").PHP_EOL;
exit($fail === 0 ? 0 : 1);
