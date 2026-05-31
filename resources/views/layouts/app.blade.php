<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Овощебаза — интернет-магазин')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

<nav class="navbar">
    <div class="navbar-inner">
        <a href="{{ route('products.index') }}" class="brand" title="На главную — каталог">
            <img src="{{ asset('images/logo.png') }}" alt="Овощебаза" class="brand-logo">
        </a>
        <div class="nav-links">
            <a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.*') ? 'active' : '' }}">Каталог</a>
            <a href="{{ route('cart.index') }}" class="cart-link {{ request()->routeIs('cart.*') ? 'active' : '' }}">
                🛒 Корзина
                @if(($cartCount ?? 0) > 0)
                    <span class="cart-badge">{{ $cartCount }}</span>
                @endif
            </a>
            @auth
                <a href="{{ route('orders.index') }}" class="{{ request()->routeIs('orders.*') ? 'active' : '' }}">Мои заказы</a>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.*') ? 'active' : '' }}">Админ</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" style="display:inline">
                    @csrf
                    <button type="submit" class="btn btn-ghost btn-sm">Выйти</button>
                </form>
            @else
                <a href="{{ route('login') }}">Войти</a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Регистрация</a>
            @endauth
        </div>
    </div>
</nav>

<main class="container">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    @yield('content')
</main>

<footer class="footer">
    &copy; {{ date('Y') }} Овощебаза — свежие овощи и фрукты с доставкой
</footer>

@stack('scripts')
</body>
</html>
