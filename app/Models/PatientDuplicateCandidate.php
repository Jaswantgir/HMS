<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PatientDuplicateCandidate extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_LINKED = 'linked';
    public const STATUS_DISMISSED = 'dismissed';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'match_fields' => 'array',
            'resolved_at' => 'datetime',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function matchedPatient(): BelongsTo
    {
        return $this->belongsTo(Patient::class, 'matched_patient_id');
    }

    public function resolvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }
}
