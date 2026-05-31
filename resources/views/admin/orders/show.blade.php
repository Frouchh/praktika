@extends('layouts.admin')

@section('title', 'Заказ ' . $order->order_number . ' — Админ')

@section('admin-content')

<div class="page-header">
    <h1>Заказ {{ $order->order_number }}</h1>
    <div style="display:flex; gap:.5rem; flex-wrap:wrap;">
        <a href="{{ route('orders.pdf', $order) }}" class="btn btn-outline btn-sm">PDF накладная</a>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-ghost btn-sm">← Назад</a>
    </div>
</div>

<div class="cart-layout">
    <div>
        <div class="order-card" style="margin-bottom:1rem;">
            <h3 style="margin-bottom:1rem;">Клиент</h3>
            <p><strong>{{ $order->customer_name }}</strong></p>
            <p>{{ $order->phone }}</p>
            <p>{{ $order->email }}</p>
            <p style="margin-top:.5rem;">{{ $order->address }}</p>
            @if($order->comment)
                <p style="margin-top:.75rem; font-size:.9rem; color:var(--gray-600);"><em>{{ $order->comment }}</em></p>
            @endif
            @if($order->user)
                <p style="margin-top:.75rem; font-size:.85rem; color:var(--gray-400);">
                    Аккаунт: {{ $order->user->email }}
                </p>
            @endif
        </div>

        <table class="data-table">
            <thead>
                <tr>
                    <th>Товар</th>
                    <th>Цена</th>
                    <th>Кол-во</th>
                    <th>Сумма</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr>
                        <td>{{ $item->product_name }}</td>
                        <td>{{ number_format($item->price, 2, ',', ' ') }} ₽ / {{ $item->unit }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ number_format($item->line_total, 2, ',', ' ') }} ₽</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="cart-summary">
        <h3 style="margin-bottom:1rem;">Статус заказа</h3>
        <p style="margin-bottom:1rem;">
            Текущий: <span class="badge {{ $order->statusBadgeClass() }}">{{ $order->status->name }}</span>
        </p>

        <form method="POST" action="{{ route('admin.orders.status', $order) }}">
            @csrf @method('PATCH')
            <div class="form-group">
                <label>Изменить статус</label>
                <select name="order_status_id">
                    @foreach($statuses as $status)
                        <option value="{{ $status->id }}" {{ $order->order_status_id == $status->id ? 'selected' : '' }}>
                            {{ $status->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Сохранить</button>
        </form>

        <div class="cart-summary-row cart-summary-total" style="margin-top:1.5rem;">
            <span>Итого</span>
            <span>{{ number_format($order->total_amount, 2, ',', ' ') }} ₽</span>
        </div>

        <p style="margin-top:1rem; font-size:.85rem; color:var(--gray-400);">
            Создан: {{ $order->created_at->format('d.m.Y H:i') }}
        </p>
    </div>
</div>

@endsection
