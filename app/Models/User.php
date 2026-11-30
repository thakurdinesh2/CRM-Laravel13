<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Foundation\Auth\User as Authenticatable;

#[Fillable(['name', 'email', 'password_hash', 'role', 'active'])]
#[Hidden(['password_hash'])]
class User extends Authenticatable
{
    public const UPDATED_AT = null;

    protected function casts(): array
    {
        return [
            'active' => 'boolean',
        ];
    }

    public function isOwner(): bool
    {
        return $this->role === 'owner';
    }
}
