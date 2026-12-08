<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class Recaptcha implements ValidationRule
{
    public function __construct(private readonly ?string $secret = null) {}

    /**
     * Validate the given reCAPTCHA response token.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $secret = $this->secret ?? config('services.captcha.secret');

        if (blank($secret)) {
            return;
        }

        if (! is_string($value) || $value === '') {
            $fail('Silakan selesaikan verifikasi reCAPTCHA terlebih dahulu.');

            return;
        }

        try {
            $response = Http::asForm()
                ->timeout(5)
                ->post('https://www.google.com/recaptcha/api/siteverify', [
                    'secret' => $secret,
                    'response' => $value,
                    'remoteip' => request()->ip(),
                ]);
        } catch (ConnectionException) {
            $fail('Verifikasi reCAPTCHA tidak dapat dihubungi. Silakan coba lagi.');

            return;
        }

        if (! $response->successful() || $response->json('success') !== true) {
            $fail('Verifikasi reCAPTCHA gagal. Silakan coba lagi.');
        }
    }
}
