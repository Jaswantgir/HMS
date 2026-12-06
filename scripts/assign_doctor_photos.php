<?php

/**
 * Assign a unique professional portrait image to every doctor.
 * Run: php scripts/assign_doctor_photos.php
 */

require __DIR__.'/../vendor/autoload.php';

$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Doctor;
use Illuminate\Support\Str;

function unsplash(string $id): string
{
    return "https://images.unsplash.com/{$id}?auto=format&fit=crop&w=900&h=900&q=80";
}

// All unique Unsplash photo IDs (no repeats).
$femalePool = [
    unsplash('photo-1559839734-2b71ea197ec2'),
    unsplash('photo-1594824476967-48c8b964273f'),
    unsplash('photo-1551601651-2a8555f1a136'),
    unsplash('photo-1631217868264-e5b90bb7e133'),
    unsplash('photo-1618498082419-7f871daeefd8'),
    unsplash('photo-1527613426441-4da1747100b1'),
    unsplash('photo-1576091160550-2173dba999ef'),
    unsplash('photo-1584467735867-4297ae2ebcee'),
    unsplash('photo-1579684385127-1ef15d508118'),
    unsplash('photo-1573496359142-b8d87734a5a2'),
    unsplash('photo-1580489944761-15a19d654956'),
    unsplash('photo-1544005313-94ddf0286df2'),
    unsplash('photo-1438761681033-6461ffad8d80'),
    unsplash('photo-1573497019940-1c28c88b4f3e'),
    unsplash('photo-1587614382346-4ec70e388b28'),
    unsplash('photo-1594744803329-e58b31de8bf5'),
    unsplash('photo-1551836022-d5d88e9218df'),
    unsplash('photo-1607990281513-2c110a25bd8c'),
    unsplash('photo-1487412720507-e7ab37603c6f'),
    unsplash('photo-1517841905240-472988babdf9'),
];

$malePool = [
    unsplash('photo-1612349317150-e413f6a5b16d'),
    unsplash('photo-1537368910025-700350fe46c7'),
    unsplash('photo-1582750433449-648ed127bb54'),
    unsplash('photo-1622253692010-333f2da6031d'),
    unsplash('photo-1651008376811-b90baee60c1f'),
    unsplash('photo-1612531386530-97286d97c2d2'),
    unsplash('photo-1622902046580-2b47f47f5471'),
    unsplash('photo-1560250097-0b93528c311a'),
    unsplash('photo-1472099645785-5658abf4ff4e'),
    unsplash('photo-1500648767791-00dcc994a43e'),
    unsplash('photo-1507003211169-0a1dd7228f2d'),
    unsplash('photo-1506794778202-cad84cf45f1d'),
    unsplash('photo-1519085360753-af0119f7cbe7'),
    unsplash('photo-1566492031773-4f4e44671857'),
    unsplash('photo-1556157382-97eda2d62296'),
    unsplash('photo-1615109398623-f28a233a0c2e'),
    unsplash('photo-1568602471122-7832951cc4c5'),
    unsplash('photo-1552058544-f2b08422138a'),
];

// Guaranteed-unique professional headshots as reliable fallback.
$femaleFallback = [];
$maleFallback = [];
for ($i = 0; $i < 80; $i++) {
    $femaleFallback[] = "https://randomuser.me/api/portraits/women/{$i}.jpg";
    $maleFallback[] = "https://randomuser.me/api/portraits/men/{$i}.jpg";
}

$femaleTokens = [
    'sadia', 'hina', 'saima', 'mehreen', 'nadia', 'rabia', 'farah', 'sana', 'asma', 'lubna',
    'shazia', 'amna', 'nida', 'ayesha', 'maham', 'sara', 'zainab', 'iqra', 'hira', 'mahnoor',
];

$dir = storage_path('app/public/doctors');
if (! is_dir($dir)) {
    mkdir($dir, 0755, true);
}

$usedUrls = [];
$doctors = Doctor::query()->with('user')->orderBy('id')->get();
$fIdx = 0;
$mIdx = 0;
$ok = 0;
$fail = 0;

foreach ($doctors as $doctor) {
    $name = $doctor->user->name ?? 'Doctor';
    $slug = $doctor->slug ?: Str::slug($name);
    $lower = Str::lower($name);
    $isFemale = false;
    foreach ($femaleTokens as $token) {
        if (str_contains($lower, $token)) {
            $isFemale = true;
            break;
        }
    }

    $candidates = [];
    if ($isFemale) {
        if (! empty($femalePool[$fIdx])) {
            $candidates[] = $femalePool[$fIdx];
        }
        $candidates[] = $femaleFallback[$fIdx % count($femaleFallback)];
        // Extra unique fallbacks if primary fails
        $candidates[] = $femaleFallback[($fIdx + 20) % count($femaleFallback)];
        $fIdx++;
    } else {
        if (! empty($malePool[$mIdx])) {
            $candidates[] = $malePool[$mIdx];
        }
        $candidates[] = $maleFallback[$mIdx % count($maleFallback)];
        $candidates[] = $maleFallback[($mIdx + 20) % count($maleFallback)];
        $mIdx++;
    }

    $relative = 'doctors/'.$slug.'.jpg';
    $absolute = $dir.DIRECTORY_SEPARATOR.$slug.'.jpg';
    $saved = false;

    foreach ($candidates as $url) {
        if (isset($usedUrls[$url])) {
            continue;
        }

        $context = stream_context_create([
            'http' => [
                'timeout' => 30,
                'follow_location' => 1,
                'header' => "User-Agent: Mozilla/5.0 ShifaCoreHMS\r\nAccept: image/avif,image/webp,image/apng,image/*,*/*;q=0.8\r\n",
            ],
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
            ],
        ]);

        $bytes = @file_get_contents($url, false, $context);
        if ($bytes === false || strlen($bytes) < 2500) {
            continue;
        }

        $isJpeg = strncmp($bytes, "\xFF\xD8\xFF", 3) === 0;
        $isPng = strncmp($bytes, "\x89PNG", 4) === 0;
        if (! $isJpeg && ! $isPng) {
            continue;
        }

        // Normalize extension for PNG payloads.
        if ($isPng) {
            $relative = 'doctors/'.$slug.'.png';
            $absolute = $dir.DIRECTORY_SEPARATOR.$slug.'.png';
        }

        file_put_contents($absolute, $bytes);

        // Remove old svg placeholder if present.
        $oldSvg = $dir.DIRECTORY_SEPARATOR.$slug.'.svg';
        if (is_file($oldSvg)) {
            @unlink($oldSvg);
        }

        $doctor->photo = $relative;
        $doctor->save();
        $usedUrls[$url] = true;
        $saved = true;
        $ok++;
        echo "OK  #{$doctor->id} {$name}\n";
        break;
    }

    if (! $saved) {
        $fail++;
        echo "FAIL #{$doctor->id} {$name}\n";
    }
}

echo "\nDone. success={$ok} fail={$fail} unique_urls=".count($usedUrls)."\n";
