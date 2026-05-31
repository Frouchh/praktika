@extends('layouts.app')

@section('content')

<div class="admin-layout">

    <div class="admin-sidebar">
        <p class="admin-sidebar-label">Управление</p>
        <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">Товары</a>
        <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">Категории</a>
        <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">Заказы</a>
        <hr style="margin:.75rem 0; border:none; border-top:1px solid var(--gray-200);">
        <a href="{{ route('products.index') }}">← В магазин</a>
    </div>

    <div class="admin-content">
        @yield('admin-content')
    </div>

</div>

@endsection
