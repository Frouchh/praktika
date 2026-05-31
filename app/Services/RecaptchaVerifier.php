<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class RecaptchaVerifier
{
    public function isConfigured(): bool
    {
        return (bool) config('services.recaptcha.site_key')
            && (bool) config('services.recaptcha.secret_key');
    }

    public function verify(?string $token, string $action): bool
    {
        if (!$this->isConfigured()) {
            return true;
        }

        if (!$token) {
            return false;
        }

        try {
            $response = Http::asForm()
                ->timeout(10)
                ->post('https://www.google.com/recaptcha/api/siteverify', [
                    'secret'   => config('services.recaptcha.secret_key'),
                    'response' => $token,
                    'remoteip' => request()->ip(),
                ]);
        } catch (\Throwable) {
            return false;
        }

        if (!$response->successful()) {
            return false;
        }

        $data = $response->json();

        if (!($data['success'] ?? false)) {
            return false;
        }

        $minScore = (float) config('services.recaptcha.min_score', 0.5);

        return ($data['score'] ?? 0) >= $minScore
            && ($data['action'] ?? '') === $action;
    }
}
