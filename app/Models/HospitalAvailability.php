<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HospitalAvailability extends Model
{
    public const STATUS_AVAILABLE = 'available';
    public const STATUS_LIMITED = 'limited';
    public const STATUS_FULL = 'full';
    public const STATUS_TEMPORARILY_UNAVAILABLE = 'temporarily_unavailable';

    protected $table = 'hospital_availability';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'total' => 'integer',
            'available' => 'integer',
            'is_manual_override' => 'boolean',
            'last_confirmed_at' => 'datetime',
        ];
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public static function deriveStatus(int $total, int $available): string
    {
        if ($total <= 0 || $available <= 0) {
            return self::STATUS_FULL;
        }

        $ratio = $available / max($total, 1);

        if ($ratio <= 0.2) {
            return self::STATUS_LIMITED;
        }

        return self::STATUS_AVAILABLE;
    }
}
