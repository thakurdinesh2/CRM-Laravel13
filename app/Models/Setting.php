<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $primaryKey = 'skey';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = ['skey', 'svalue'];

    public static function value(string $key, string $default = ''): string
    {
        try {
            $stored = static::query()->find($key)?->svalue;
        } catch (\Throwable) {
            return $default;
        }

        return is_string($stored) && $stored !== '' ? $stored : $default;
    }

    public static function put(array $pairs): void
    {
        foreach ($pairs as $key => $value) {
            static::query()->updateOrCreate(
                ['skey' => $key],
                ['svalue' => (string) $value]
            );
        }
    }

    public static function agencyName(): string
    {
        return self::value('agency_name', 'JM Enterprises');
    }

    public static function licenceLabel(): string
    {
        $licence = self::value('ra_license');
        if ($licence === '') {
            return '';
        }

        return preg_match('/^RA\b/i', $licence) === 1 ? $licence : 'RA '.$licence;
    }
}
