@extends('layouts.app')

@section('title', 'Вход — Овощебаза')

@section('content')
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="form-card">
            <h1>Вход</h1>
            <p class="subtitle">Войдите в свой аккаунт</p>

            <form method="POST" action="{{ route('login') }}" id="login-form">
                @csrf
                <x-recaptcha form-id="login-form" action="login" />

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
                    @error('email')<div class="form-error">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label for="password">Пароль</label>
                    <input type="password" id="password" name="password" required>
                    @error('password')<div class="form-error">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-check">
                        <input type="checkbox" name="remember"> Запомнить меня
                    </label>
                </div>

                @error('g-recaptcha-response')<div class="form-error">{{ $message }}</div>@enderror

                <button type="submit" class="btn btn-primary btn-block btn-lg">Войти</button>
            </form>

            @if(config('services.recaptcha.site_key'))
                <p class="recaptcha-notice">Защищено reCAPTCHA Google. Применяются <a href="https://policies.google.com/privacy" target="_blank" rel="noopener">Политика конфиденциальности</a> и <a href="https://policies.google.com/terms" target="_blank" rel="noopener">Условия использования</a>.</p>
            @endif

            <p class="auth-footer">
                Нет аккаунта? <a href="{{ route('register') }}">Зарегистрироваться</a>
            </p>
        </div>
    </div>
</div>
@endsection
