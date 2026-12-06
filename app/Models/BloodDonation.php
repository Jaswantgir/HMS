<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BloodDonation extends Model
{
    public const STATUS_REGISTERED = 'registered';
    public const STATUS_SCHEDULED = 'scheduled';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELLED = 'cancelled';
    public const STATUS_DEFERRED = 'deferred';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'age' => 'integer',
            'previous_donation' => 'boolean',
            'last_donation_date' => 'date',
            'preferred_donation_date' => 'date',
            'units_collected' => 'integer',
            'completed_at' => 'datetime',
        ];
    }

    public function handledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    public static function statuses(): array
    {
        return [
            self::STATUS_REGISTERED,
            self::STATUS_SCHEDULED,
            self::STATUS_COMPLETED,
            self::STATUS_CANCELLED,
            self::STATUS_DEFERRED,
        ];
    }
}
