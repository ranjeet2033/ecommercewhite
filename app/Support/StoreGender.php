<?php

namespace App\Support;

use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Session;

class StoreGender
{
    public const VALID = ['men', 'women'];
    public const ADMIN_VALID = ['all', 'men', 'women'];
    public const COOKIE_NAME = 'jyc_store_gender';
    public const SESSION_KEY = 'store_gender';
    public const ADMIN_SESSION_KEY = 'admin_store_gender';

    public static function current(): string
    {
        $query = request()->query('gender');
        if (is_string($query) && in_array(strtolower($query), self::VALID, true)) {
            return strtolower($query);
        }

        $sessionVal = Session::get(self::SESSION_KEY);
        if (is_string($sessionVal) && in_array(strtolower($sessionVal), self::VALID, true)) {
            return strtolower($sessionVal);
        }

        $cookieVal = request()->cookie(self::COOKIE_NAME);
        if (is_string($cookieVal) && in_array(strtolower($cookieVal), self::VALID, true)) {
            return strtolower($cookieVal);
        }

        return 'men';
    }

    public static function set(string $gender): string
    {
        $clean = in_array(strtolower($gender), self::VALID, true) ? strtolower($gender) : 'men';
        Session::put(self::SESSION_KEY, $clean);
        Cookie::queue(self::COOKIE_NAME, $clean, 60 * 24 * 30);

        return $clean;
    }

    public static function isWomen(): bool
    {
        return self::current() === 'women';
    }

    public static function isMen(): bool
    {
        return self::current() === 'men';
    }

    public static function label(?string $gender = null): string
    {
        $g = $gender ?: self::current();
        return $g === 'women' ? 'Women' : 'Men';
    }

    public static function adminCurrent(): string
    {
        $query = request()->query('section');
        if (is_string($query) && in_array(strtolower($query), self::ADMIN_VALID, true)) {
            return strtolower($query);
        }

        $sessionVal = Session::get(self::ADMIN_SESSION_KEY);
        if (is_string($sessionVal) && in_array(strtolower($sessionVal), self::ADMIN_VALID, true)) {
            return strtolower($sessionVal);
        }

        return 'all';
    }

    public static function adminSet(string $gender): string
    {
        $clean = in_array(strtolower($gender), self::ADMIN_VALID, true) ? strtolower($gender) : 'all';
        Session::put(self::ADMIN_SESSION_KEY, $clean);
        return $clean;
    }
}
