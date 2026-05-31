@extends('layouts.app')

@section('title', 'Регистрация — Овощебаза')

@section('content')
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="form-card">
            <h1>Регистрация</h1>
            <p class="subtitle">Создайте аккаунт для заказов</p>

            <form method="POST" action="{{ route('register') }}" id="register-form">
                @csrf
                <x-recaptcha form-id="register-form" action="register" />

                <div class="form-group">
                    <label for="name">Имя</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus>
                    @error('name')<div class="form-error">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                    @error('email')<div class="form-error">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label for="phone">Телефон</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}" placeholder="+7 (900) 000-00-00">
                    @error('phone')<div class="form-error">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label for="password">Пароль</label>
                    <input type="password" id="password" name="password" required>
                    @error('password')<div class="form-error">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Подтверждение пароля</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required>
                </div>

                @error('g-recaptcha-response')<div class="form-error">{{ $message }}</div>@enderror

                <button type="submit" class="btn btn-primary btn-block btn-lg">Зарегистрироваться</button>
            </form>

            @if(config('services.recaptcha.site_key'))
                <p class="recaptcha-notice">Защищено reCAPTCHA Google. Применяются <a href="https://policies.google.com/privacy" target="_blank" rel="noopener">Политика конфиденциальности</a> и <a href="https://policies.google.com/terms" target="_blank" rel="noopener">Условия использования</a>.</p>
            @endif

            <p class="auth-footer">
                Уже есть аккаунт? <a href="{{ route('login') }}">Войти</a>
            </p>
        </div>
    </div>
</div>
@endsection
