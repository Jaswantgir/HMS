<?php

namespace Database\Seeders;

use App\Models\Doctor;
use Illuminate\Database\Seeder;

/**
 * Enriches existing doctor rows with profile JSON (no duplicate doctor records).
 */
class DoctorProfileEnricherSeeder extends Seeder
{
    public function run(): void
    {
        $byEmail = collect(ClinicalCatalog::doctors())->keyBy('email');

        Doctor::query()->with('user')->each(function (Doctor $doctor) use ($byEmail) {
            $email = $doctor->user?->email;
            $row = $email ? $byEmail->get($email) : null;

            if (! $row) {
                $row = [
                    'name' => $doctor->user?->name ?? 'Doctor',
                    'email' => $email ?? 'doctor@shifacore.pk',
                    'department' => $doctor->department?->code ?? 'GENM',
                    'specialization' => $doctor->specialization,
                    'qualification' => $doctor->qualification,
                    'experience' => $doctor->experience_years ?: 8,
                ];
            }

            $profile = ClinicalCatalog::profileDetails($row);

            $doctor->update([
                'educations' => $profile['educations'],
                'certifications' => $profile['certifications'],
                'work_experiences' => $profile['work_experiences'],
                'languages' => $profile['languages'],
            ]);
        });
    }
}
