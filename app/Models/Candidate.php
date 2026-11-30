<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Candidate extends Model
{
    protected $fillable = [
        'full_name', 'father_name', 'dob', 'gender', 'phone', 'whatsapp', 'address', 'district', 'state',
        'trade', 'experience_years', 'licence_type', 'languages', 'passport_no', 'passport_expiry',
        'passport_type', 'notes', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'dob' => 'date',
            'passport_expiry' => 'date',
            'experience_years' => 'decimal:1',
        ];
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }

    public function placements(): HasMany
    {
        return $this->hasMany(Placement::class);
    }

    public function activePlacement(): HasOne
    {
        return $this->hasOne(Placement::class)->where('active', 1);
    }

    public function followups(): HasMany
    {
        return $this->hasMany(Followup::class);
    }
}
