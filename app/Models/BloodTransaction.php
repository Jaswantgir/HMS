<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BloodTransaction extends Model
{
    public const TYPE_ADJUSTMENT = 'adjustment';
    public const TYPE_ISSUE = 'issue';
    public const TYPE_DONATION = 'donation';
    public const TYPE_RESTOCK = 'restock';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'units_delta' => 'integer',
            'units_before' => 'integer',
            'units_after' => 'integer',
        ];
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
