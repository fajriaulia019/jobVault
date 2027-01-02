<?php

namespace App\Http\Responses;

use Illuminate\Http\RedirectResponse;
use Laravel\Fortify\Contracts\LockoutResponse as LockoutResponseContract;
use Laravel\Fortify\Fortify;
use Laravel\Fortify\LoginRateLimiter;

class LockoutResponse implements LockoutResponseContract
{
    public function __construct(private LoginRateLimiter $limiter) {}

    public function toResponse($request): RedirectResponse
    {
        $seconds = $this->limiter->availableIn($request);

        return redirect()
            ->route('login')
            ->withInput($request->only(Fortify::username(), 'remember'))
            ->withErrors([
                Fortify::username() => "Terlalu banyak percobaan login. Coba lagi dalam {$seconds} detik.",
            ])
            ->with('lockout_seconds', $seconds);
    }
}
