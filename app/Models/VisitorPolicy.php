<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VisitorPolicy extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'visiting_hours' => 'array',
            'primary_attendant_allowed' => 'boolean',
            'overstay_alerts_enabled' => 'boolean',
            'is_active' => 'boolean',
            'max_simultaneous_visitors' => 'integer',
            'max_temporary_visitors' => 'integer',
            'max_visit_duration_minutes' => 'integer',
            'primary_attendant_duration_minutes' => 'integer',
        ];
    }

    public function ward(): BelongsTo
    {
        return $this->belongsTo(Ward::class);
    }
}
