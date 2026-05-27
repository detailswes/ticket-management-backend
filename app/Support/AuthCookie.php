<?php

namespace App\Support;

use Symfony\Component\HttpFoundation\Cookie;

class AuthCookie
{
    public static function create(string $plainTextToken): Cookie
    {
        return Cookie::create('auth_token')
            ->withValue($plainTextToken)
            ->withExpires(now()->addMinutes(config('sanctum.expiration', 1440)))
            ->withPath('/')
            ->withHttpOnly(true)
            ->withSameSite('lax');
    }

    public static function forget(): Cookie
    {
        return Cookie::create('auth_token')
            ->withValue('')
            ->withExpires(now()->subMinute())
            ->withPath('/')
            ->withHttpOnly(true)
            ->withSameSite('lax');
    }
}
