<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VisitorPolicyException extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'bypass_hours' => 'boolean',
            'valid_until' => 'datetime',
            'extra_visitors_allowed' => 'integer',
            'extra_duration_minutes' => 'integer',
        ];
    }

    public function admission(): BelongsTo
    {
        return $this->belongsTo(Admission::class);
    }

    public function visitorPass(): BelongsTo
    {
        return $this->belongsTo(VisitorPass::class);
    }

    public function grantedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'granted_by');
    }

    public function isCurrentlyValid(): bool
    {
        return ! $this->valid_until || $this->valid_until->isFuture();
    }
}
