<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Admission extends Model
{
    public const STATUS_ADMITTED = 'Admitted';
    public const STATUS_TRANSFERRED = 'Transferred';
    public const STATUS_DISCHARGED = 'Discharged';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'admission_date' => 'datetime',
            'discharge_date' => 'datetime',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function ward(): BelongsTo
    {
        return $this->belongsTo(Ward::class);
    }

    public function bed(): BelongsTo
    {
        return $this->belongsTo(Bed::class);
    }

    public function transfers(): HasMany
    {
        return $this->hasMany(PatientTransfer::class);
    }

    public function consultations(): HasMany
    {
        return $this->hasMany(Consultation::class);
    }

    public function vitalSigns(): HasMany
    {
        return $this->hasMany(VitalSign::class);
    }

    public function nursingNotes(): HasMany
    {
        return $this->hasMany(NursingNote::class);
    }

    public function medicationRecords(): HasMany
    {
        return $this->hasMany(MedicationAdministrationRecord::class);
    }

    public function attendants(): HasMany
    {
        return $this->hasMany(PatientAttendant::class);
    }

    public function visitorPasses(): HasMany
    {
        return $this->hasMany(VisitorPass::class);
    }

    public function primaryAttendant(): ?PatientAttendant
    {
        return $this->attendants()->where('is_primary', true)->where('status', PatientAttendant::STATUS_ACTIVE)->first();
    }

    public function isActive(): bool
    {
        return in_array($this->admission_status, [
            self::STATUS_ADMITTED,
            self::STATUS_TRANSFERRED,
        ], true);
    }
}
