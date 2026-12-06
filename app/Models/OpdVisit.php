<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class OpdVisit extends Model
{
    public const STATUS_WAITING = 'Waiting';
    public const STATUS_IN_CONSULTATION = 'In Consultation';
    public const STATUS_COMPLETED = 'Completed';
    public const STATUS_TRANSFERRED = 'Transferred';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'visit_date' => 'date',
            'priority' => 'integer',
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

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    public function consultation(): HasOne
    {
        return $this->hasOne(Consultation::class);
    }
}
