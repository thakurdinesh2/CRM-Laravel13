<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Demand extends Model
{
    protected $fillable = [
        'employer_id', 'trade', 'country', 'salary_amount', 'salary_currency', 'contract_months',
        'food_provided', 'accommodation_provided', 'age_min', 'age_max', 'experience_min', 'seats',
        'status', 'requirements',
    ];

    protected function casts(): array
    {
        return [
            'food_provided' => 'boolean',
            'accommodation_provided' => 'boolean',
            'salary_amount' => 'decimal:2',
            'experience_min' => 'decimal:1',
        ];
    }

    public function employer(): BelongsTo
    {
        return $this->belongsTo(Employer::class);
    }

    public function placements(): HasMany
    {
        return $this->hasMany(Placement::class);
    }

    public function receipts(): HasMany
    {
        return $this->hasMany(Receipt::class);
    }

    public function seatsTaken(): int
    {
        return $this->placements()->where('active', 1)->count();
    }
}
