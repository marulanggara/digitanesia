<?php

namespace App\Auth;

use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\RateLimiter;

/** Login dengan email atau username, dan password atau PIN (PIN disimpan ter-hash). */
class LoginUserProvider extends EloquentUserProvider
{
    public function retrieveByCredentials(#[\SensitiveParameter] array $credentials)
    {
        $login = $credentials['email'] ?? null;

        return $login ? $this->newModelQuery()->where('email', $login)->orWhere('username', $login)->first() : null;
    }

    public function validateCredentials(Authenticatable $user, #[\SensitiveParameter] array $credentials)
    {
        // Batas per akun (PIN hanya 8 angka): 10 gagal = terkunci 15 menit, selain batas per IP dari Filament.
        $key = 'login-fail:'.$user->getAuthIdentifier();

        if (RateLimiter::tooManyAttempts($key, 10)) {
            return false;
        }

        $ok = parent::validateCredentials($user, $credentials)
            || (filled($user->pin) && filled($credentials['password'] ?? null) && $this->hasher->check($credentials['password'], $user->pin));

        $ok ? RateLimiter::clear($key) : RateLimiter::hit($key, 900);

        return $ok;
    }
}
