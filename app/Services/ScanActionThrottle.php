<?php

namespace App\Services;

use Illuminate\Support\Facades\RateLimiter;

class ScanActionThrottle
{
    public function allow(string $action): bool
    {
        $key = 'scan-action:'.$action.':'.hash('sha256', (string) request()->ip());
        $limit = (int) config('webpulse.limits.scan_actions_per_minute', 10);

        if (RateLimiter::tooManyAttempts($key, $limit)) {
            return false;
        }

        RateLimiter::hit($key, 60);

        return true;
    }
}
