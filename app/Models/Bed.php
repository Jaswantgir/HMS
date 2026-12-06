<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bed extends Model
{
    public const STATUS_AVAILABLE = 'Available';
    public const STATUS_OCCUPIED = 'Occupied';
    public const STATUS_RESERVED = 'Reserved';
    public const STATUS_MAINTENANCE = 'Maintenance';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'daily_charge' => 'decimal:2',
            'has_ventilator' => 'boolean',
            'is_private' => 'boolean',
        ];
    }

    public function ward(): BelongsTo
    {
        return $this->belongsTo(Ward::class);
    }

    public function admissions(): HasMany
    {
        return $this->hasMany(Admission::class);
    }

    public function isAvailable(): bool
    {
        return $this->status === self::STATUS_AVAILABLE;
    }

    public function markOccupied(): void
    {
        $this->update(['status' => self::STATUS_OCCUPIED]);
    }

    public function markAvailable(): void
    {
        $this->update(['status' => self::STATUS_AVAILABLE]);
    }
}
