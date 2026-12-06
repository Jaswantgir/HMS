<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VisitorPass extends Model
{
    public const TYPE_TEMPORARY = 'temporary';
    public const TYPE_PRIMARY_ATTENDANT = 'primary_attendant';

    public const STATUS_ACTIVE = 'active';
    public const STATUS_EXPIRED = 'expired';
    public const STATUS_REVOKED = 'revoked';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'valid_from' => 'datetime',
            'valid_until' => 'datetime',
        ];
    }

    public function admission(): BelongsTo
    {
        return $this->belongsTo(Admission::class);
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function attendant(): BelongsTo
    {
        return $this->belongsTo(PatientAttendant::class, 'attendant_id');
    }

    public function issuedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(VisitorVisitSession::class);
    }

    public function scanLogs(): HasMany
    {
        return $this->hasMany(VisitorScanLog::class);
    }

    public function activeSession(): ?VisitorVisitSession
    {
        return $this->sessions()->where('status', VisitorVisitSession::STATUS_INSIDE)->latest('entered_at')->first();
    }

    public function isActive(): bool
    {
        if ($this->status !== self::STATUS_ACTIVE) {
            return false;
        }

        if ($this->valid_until && $this->valid_until->isPast()) {
            return false;
        }

        return true;
    }
}
