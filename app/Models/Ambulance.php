<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Ambulance extends Model
{
    public const STATUS_AVAILABLE = 'available';
    public const STATUS_BOOKED = 'booked';
    public const STATUS_UNAVAILABLE = 'unavailable';

    public const TYPE_BLS = 'Basic Life Support';
    public const TYPE_ALS = 'Advanced Life Support';
    public const TYPE_ICU = 'ICU Ambulance';
    public const TYPE_NEONATAL = 'Neonatal Ambulance';
    public const TYPE_PATIENT_TRANSPORT = 'Patient Transport';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'equipment' => 'array',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(AmbulanceBooking::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeAvailable($query)
    {
        return $query->where('status', self::STATUS_AVAILABLE);
    }

    public function isAvailable(): bool
    {
        return $this->status === self::STATUS_AVAILABLE && $this->is_active;
    }

    public function imageUrl(): string
    {
        if ($this->image_path) {
            if (str_starts_with($this->image_path, 'http://') || str_starts_with($this->image_path, 'https://')) {
                return $this->image_path;
            }

            if (str_starts_with($this->image_path, 'images/')) {
                return asset($this->image_path);
            }

            return Storage::disk('public')->url($this->image_path);
        }

        return asset('images/ambulances/default.jpg');
    }

    public static function types(): array
    {
        return [
            self::TYPE_BLS,
            self::TYPE_ALS,
            self::TYPE_ICU,
            self::TYPE_NEONATAL,
            self::TYPE_PATIENT_TRANSPORT,
        ];
    }

    public static function statuses(): array
    {
        return [
            self::STATUS_AVAILABLE,
            self::STATUS_BOOKED,
            self::STATUS_UNAVAILABLE,
        ];
    }
}
