<?php

namespace App\Helpers;

use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class RateLimiterHelper
{
    public static function checkRateLimit(string $key, int $maxAttempts = 5, int $decayMinutes = 1)
    {
        if (RateLimiter::tooManyAttempts($key, $maxAttempts)) {
            $seconds = RateLimiter::availableIn($key);
            $minutes = ceil($seconds / 60);
            throw ValidationException::withMessages([
                'email' => ["Terlalu banyak percobaan login. Silakan coba lagi dalam {$minutes} menit."],
            ]);
        }
    }

    public static function hitRateLimit(string $key, int $decayMinutes = 1)
    {
        RateLimiter::hit($key, $decayMinutes * 60);
    }

    public static function clearRateLimit(string $key)
    {
        RateLimiter::clear($key);
    }
}
