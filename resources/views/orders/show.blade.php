@extends('layouts.app')

@section('title', 'Заказ ' . $order->order_number . ' — Овощебаза')

@section('content')

<div class="order-card">
    <div class="order-success">
        <div class="order-success-icon">✓</div>
        <h1 style="font-size:1.5rem; margin-bottom:.5rem;">Заказ оформлен!</h1>
        <p style="color:var(--gray-600); margin-bottom:1.5rem;">
            Номер заказа: <strong>{{ $order->order_number }}</strong>
        </p>
        <span class="badge {{ $order->statusBadgeClass() }}" style="font-size:.85rem; padding:.35rem .85rem;">
            {{ $order->status->name }}
        </span>
    </div>
</div>

<div class="cart-layout" style="margin-top:1.5rem;">
    <div class="order-card">
        <h3 style="margin-bottom:1rem;">Детали доставки</h3>
        <p><strong>{{ $order->customer_name }}</strong></p>
        <p style="color:var(--gray-600);">{{ $order->phone }}</p>
        <p style="color:var(--gray-600);">{{ $order->email }}</p>
        <p style="margin-top:.5rem;">{{ $order->address }}</p>
        @if($order->comment)
            <p style="margin-top:.75rem; font-size:.9rem; color:var(--gray-600);">
                <em>{{ $order->comment }}</em>
            </p>
        @endif
    </div>

    <div class="order-card">
        <h3 style="margin-bottom:1rem;">Состав заказа</h3>
        @foreach($order->items as $item)
            <div class="cart-summary-row">
                <span>{{ $item->product_name }} × {{ $item->quantity }} {{ $item->unit }}</span>
                <span>{{ number_format($item->line_total, 2, ',', ' ') }} ₽</span>
            </div>
        @endforeach
        <div class="cart-summary-row cart-summary-total">
            <span>Итого</span>
            <span>{{ number_format($order->total_amount, 2, ',', ' ') }} ₽</span>
        </div>
    </div>
</div>

<div style="margin-top:1.5rem; display:flex; gap:.75rem; flex-wrap:wrap;">
    <a href="{{ route('products.index') }}" class="btn btn-primary">Продолжить покупки</a>
    <a href="{{ route('orders.pdf', $order) }}" class="btn btn-outline">Скачать накладную PDF</a>
    @auth
        <a href="{{ route('orders.index') }}" class="btn btn-outline">Мои заказы</a>
    @endauth
</div>

@endsection
