@extends('layouts.app')

@section('title', 'Мои заказы — Овощебаза')

@section('content')

<div class="page-header">
    <h1>Мои <span>заказы</span></h1>
</div>

@if($orders->isEmpty())
    <div class="empty-state">
        <div class="empty-state-icon">📦</div>
        <p style="font-size:1.1rem; margin-bottom:1rem;">У вас пока нет заказов</p>
        <a href="{{ route('products.index') }}" class="btn btn-primary">Перейти в каталог</a>
    </div>
@else
    @foreach($orders as $order)
        <div class="order-card">
            <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:.75rem;">
                <div>
                    <strong>{{ $order->order_number }}</strong>
                    <div style="font-size:.85rem; color:var(--gray-400); margin-top:.25rem;">
                        {{ $order->created_at->format('d.m.Y H:i') }}
                    </div>
                </div>
                <div style="text-align:right;">
                    <span class="badge {{ $order->statusBadgeClass() }}">{{ $order->status->name }}</span>
                    <div style="font-size:1.1rem; font-weight:700; color:var(--green-700); margin-top:.35rem;">
                        {{ number_format($order->total_amount, 2, ',', ' ') }} ₽
                    </div>
                </div>
            </div>
            <div style="margin-top:1rem;">
                <a href="{{ route('orders.show', $order) }}" class="btn btn-outline btn-sm">Подробнее</a>
            </div>
        </div>
    @endforeach

    {{ $orders->links() }}
@endif

@endsection
