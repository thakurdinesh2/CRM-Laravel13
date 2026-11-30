<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlacementEvent extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['placement_id', 'stage', 'note', 'user_id'];

    public function placement(): BelongsTo
    {
        return $this->belongsTo(Placement::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
