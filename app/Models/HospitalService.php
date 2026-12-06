<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HospitalService extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'details' => 'array',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function isLaboratory(): bool
    {
        return ($this->page_type ?? '') === 'laboratory' || $this->slug === 'diagnostic-lab';
    }

    public function isBeds(): bool
    {
        return ($this->page_type ?? '') === 'beds' || $this->slug === 'beds-availability';
    }

    public function isAmbulance(): bool
    {
        return ($this->page_type ?? '') === 'ambulance' || $this->slug === 'ambulance';
    }

    public function isBloodBank(): bool
    {
        return ($this->page_type ?? '') === 'blood_bank' || $this->slug === 'blood-bank';
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }
}
