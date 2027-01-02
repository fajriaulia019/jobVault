<?php

namespace App\Actions\Fortify;

use Illuminate\Http\Request;
use Laravel\Fortify\LoginRateLimiter as FortifyLoginRateLimiter;

class LoginRateLimiter extends FortifyLoginRateLimiter
{
    protected function throttleKey(Request $request)
    {
        return 'login:'.$request->ip();
    }

    public function increment(Request $request): void
    {
        parent::increment($request);

        if ($this->attempts($request) >= 5) {
            $key = $this->throttleKey($request);

            $this->limiter->clear($key);
            $this->limiter->increment($key, 60, 5);
        }
    }
}
