<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'description',
        'type'
    ];

    protected const REQUEST_CACHE_KEY = '_jyc_settings_cache';

    protected static function booted(): void
    {
        static::saved(fn () => static::clearCache());
        static::deleted(fn () => static::clearCache());
    }

    public static function clearCache(): void
    {
        try {
            if (app()->bound('request')) {
                request()->attributes->remove(static::REQUEST_CACHE_KEY);
            }
        } catch (\Throwable) {
        }
    }

    /**
     * Helper to get a setting value (cached per HTTP request).
     */
    public static function getVal($key, $default = null)
    {
        try {
            $req = app()->bound('request') ? request() : null;
            $map = $req ? $req->attributes->get(static::REQUEST_CACHE_KEY) : null;

            if ($map === null) {
                $map = self::pluck('value', 'key')->toArray();
                if ($req) {
                    $req->attributes->set(static::REQUEST_CACHE_KEY, $map);
                }
            }

            if (array_key_exists($key, $map) && $map[$key] !== null) {
                return $map[$key];
            }
        } catch (\Throwable) {
            return $default;
        }

        return $default;
    }

    /**
     * Helper to set a setting value.
     */
    public static function setVal($key, $value)
    {
        $record = self::updateOrCreate(
            ['key' => $key],
            ['value' => (string) $value]
        );
        static::clearCache();
        return $record;
    }
}
