<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employer extends Model
{
    protected $fillable = [
        'company_name', 'country', 'city', 'contact_name', 'phone', 'email', 'sponsor_ref', 'notes',
    ];

    public function demands(): HasMany
    {
        return $this->hasMany(Demand::class);
    }
}
