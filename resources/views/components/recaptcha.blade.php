@props([
    'formId' => 'auth-form',
    'action' => 'submit',
])

@php
    $siteKey = config('services.recaptcha.site_key');
@endphp

@if($siteKey)
    <input type="hidden" name="g-recaptcha-response" id="g-recaptcha-response">
    @once
        @push('scripts')
            <script src="https://www.google.com/recaptcha/api.js?render={{ $siteKey }}"></script>
        @endpush
    @endonce
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const form = document.getElementById(@json($formId));
                const input = document.getElementById('g-recaptcha-response');
                if (!form || !input || typeof grecaptcha === 'undefined') {
                    return;
                }

                form.addEventListener('submit', function (event) {
                    if (input.value) {
                        return;
                    }

                    event.preventDefault();
                    grecaptcha.ready(function () {
                        grecaptcha.execute(@json($siteKey), { action: @json($action) })
                            .then(function (token) {
                                input.value = token;
                                form.submit();
                            })
                            .catch(function () {
                                alert('Ошибка reCAPTCHA. Проверьте подключение к интернету.');
                            });
                    });
                });
            });
        </script>
    @endpush
@endif
