<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BloodStock extends Model
{
    public const STATUS_AVAILABLE = 'available';
    public const STATUS_LOW_STOCK = 'low_stock';
    public const STATUS_OUT_OF_STOCK = 'out_of_stock';

    public const GROUPS = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'units_available' => 'integer',
            'low_stock_threshold' => 'integer',
            'last_updated_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function availabilityStatus(): string
    {
        if ($this->units_available <= 0) {
            return self::STATUS_OUT_OF_STOCK;
        }

        if ($this->units_available <= $this->low_stock_threshold) {
            return self::STATUS_LOW_STOCK;
        }

        return self::STATUS_AVAILABLE;
    }

    public function availabilityLabel(): string
    {
        return match ($this->availabilityStatus()) {
            self::STATUS_LOW_STOCK => 'Low Stock',
            self::STATUS_OUT_OF_STOCK => 'Out of Stock',
            default => 'Available',
        };
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
