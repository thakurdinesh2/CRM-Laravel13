<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Placement extends Model
{
    protected $fillable = ['candidate_id', 'demand_id', 'stage', 'active', 'created_by'];

    protected function casts(): array
    {
        return [
            'active' => 'boolean',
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

    public function events(): HasMany
    {
        return $this->hasMany(PlacementEvent::class);
    }
}
