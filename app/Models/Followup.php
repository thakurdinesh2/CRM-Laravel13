<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Followup extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['candidate_id', 'demand_id', 'title', 'due_at', 'done_at', 'user_id', 'notes'];

    protected function casts(): array
    {
        return [
            'due_at' => 'date',
            'done_at' => 'datetime',
        ];
    }

    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class);
    }

    public function demand(): BelongsTo
    {
        return $this->belongsTo(Demand::class);
    }
}
