<?php

namespace App\Rules;

use App\Services\RecaptchaVerifier;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class Recaptcha implements ValidationRule
{
    public function __construct(
        private readonly string $action,
    ) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $verifier = app(RecaptchaVerifier::class);

        if (!$verifier->isConfigured()) {
            return;
        }

        if (!$verifier->verify(is_string($value) ? $value : null, $this->action)) {
            $fail('Не удалось пройти проверку безопасности. Обновите страницу и попробуйте снова.');
        }
    }
}
