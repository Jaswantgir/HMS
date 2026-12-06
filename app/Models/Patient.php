<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Patient extends Model
{
    use SoftDeletes;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'is_guest' => 'boolean',
            'converted_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function convertedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'converted_by');
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function admissions(): HasMany
    {
        return $this->hasMany(Admission::class);
    }

    public function opdVisits(): HasMany
    {
        return $this->hasMany(OpdVisit::class);
    }

    public function consultations(): HasMany
    {
        return $this->hasMany(Consultation::class);
    }

    public function prescriptions(): HasMany
    {
        return $this->hasMany(Prescription::class);
    }

    public function emergencyCases(): HasMany
    {
        return $this->hasMany(EmergencyCase::class);
    }

    public function vitalSigns(): HasMany
    {
        return $this->hasMany(VitalSign::class);
    }

    public function nursingNotes(): HasMany
    {
        return $this->hasMany(NursingNote::class);
    }

    public function medicalReports(): HasMany
    {
        return $this->hasMany(MedicalReport::class);
    }

    public function visitLogs(): HasMany
    {
        return $this->hasMany(VisitLog::class);
    }

    public function qrScanLogs(): HasMany
    {
        return $this->hasMany(PatientQrScanLog::class);
    }

    public function duplicateCandidates(): HasMany
    {
        return $this->hasMany(PatientDuplicateCandidate::class);
    }

    public function attendants(): HasMany
    {
        return $this->hasMany(PatientAttendant::class);
    }

    public function visitorPasses(): HasMany
    {
        return $this->hasMany(VisitorPass::class);
    }

    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->last_name}");
    }

    public function isGuest(): bool
    {
        return (bool) $this->is_guest;
    }

    public function isRegistered(): bool
    {
        return ! $this->is_guest;
    }

    public function hasPermanentMr(): bool
    {
        return is_string($this->mr_number) && str_starts_with($this->mr_number, 'SHC-');
    }
}
