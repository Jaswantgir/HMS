<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Doctor extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'availability_days' => 'array',
            'educations' => 'array',
            'certifications' => 'array',
            'work_experiences' => 'array',
            'languages' => 'array',
            'consultation_fee' => 'decimal:2',
            'is_available' => 'boolean',
            'experience_years' => 'integer',
        ];
    }

    public function shiftSummary(): string
    {
        $schedules = $this->relationLoaded('schedules') ? $this->schedules : $this->schedules()->get();
        if ($schedules->isEmpty()) {
            return 'As per schedule';
        }

        $starts = $schedules->map(fn ($s) => substr((string) $s->start_time, 0, 5))->unique()->sort()->values();
        $labels = [];
        foreach ($starts as $start) {
            $hour = (int) substr($start, 0, 2);
            if ($hour < 13) {
                $labels[] = 'Morning';
            } elseif ($hour < 17) {
                $labels[] = 'Afternoon';
            } else {
                $labels[] = 'Evening';
            }
        }

        return implode(' & ', array_unique($labels));
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(DoctorSchedule::class);
    }

    public function leaves(): HasMany
    {
        return $this->hasMany(DoctorLeave::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function admissions(): HasMany
    {
        return $this->hasMany(Admission::class);
    }

    public function consultations(): HasMany
    {
        return $this->hasMany(Consultation::class);
    }

    public function opdVisits(): HasMany
    {
        return $this->hasMany(OpdVisit::class);
    }

    public function prescriptions(): HasMany
    {
        return $this->hasMany(Prescription::class);
    }

    public function medicalReports(): HasMany
    {
        return $this->hasMany(MedicalReport::class);
    }
}
