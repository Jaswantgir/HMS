<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VisitorVisitSession extends Model
{
    public const STATUS_INSIDE = 'inside';
    public const STATUS_EXITED = 'exited';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'entered_at' => 'datetime',
            'exited_at' => 'datetime',
            'is_overstay' => 'boolean',
            'overstay_notified_at' => 'datetime',
        ];
    }

    public function visitorPass(): BelongsTo
    {
        return $this->belongsTo(VisitorPass::class);
    }

    public function entryBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'entry_by');
    }

    public function exitBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'exit_by');
    }
}
