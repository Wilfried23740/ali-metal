<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    private const ATTEMPTS = 5;

    /** Limite plus large par adresse IP, contre les essais sur de nombreux emails. */
    private const ATTEMPTS_PER_IP = 30;

    private const LOCK_SECONDS = 300;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return ['email' => ['required', 'string', 'email'], 'password' => ['required', 'string', 'max:200'], 'remember' => ['boolean']];
    }

    public function authenticate(): void
    {
        foreach ($this->limits() as $key => $attempts) {
            if (RateLimiter::tooManyAttempts($key, $attempts)) {
                throw ValidationException::withMessages(['email' => __('auth.throttle', ['seconds' => RateLimiter::availableIn($key)])]);
            }
        }

        // Un compte sans droit d'administration reçoit la même réponse qu'un mauvais mot de passe.
        if (! Auth::attempt($this->only('email', 'password') + ['is_admin' => true], $this->boolean('remember'))) {
            foreach (array_keys($this->limits()) as $key) {
                RateLimiter::hit($key, self::LOCK_SECONDS);
            }

            throw ValidationException::withMessages(['email' => __('auth.failed')]);
        }

        RateLimiter::clear(array_key_first($this->limits()));
    }

    /** @return array<string, int> */
    private function limits(): array
    {
        return [
            'login:'.Str::transliterate(Str::lower($this->string('email')).'|'.$this->ip()) => self::ATTEMPTS,
            'login-ip:'.$this->ip() => self::ATTEMPTS_PER_IP,
        ];
    }
}
