@extends('layouts.admin')

@section('title', 'Заказы — Админ')

@section('admin-content')

<div class="page-header">
    <h1>Заказы</h1>
</div>

<form method="GET" class="filter-bar">
    <div>
        <label>Поиск</label>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Номер, имя, телефон...">
    </div>
    <div>
        <label>Статус</label>
        <select name="status_id">
            <option value="">Все</option>
            @foreach($statuses as $status)
                <option value="{{ $status->id }}" {{ request('status_id') == $status->id ? 'selected' : '' }}>
                    {{ $status->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div style="align-self:flex-end">
        <button type="submit" class="btn btn-primary btn-sm">Найти</button>
    </div>
</form>

<table class="data-table">
    <thead>
        <tr>
            <th>Номер</th>
            <th>Клиент</th>
            <th>Телефон</th>
            <th>Сумма</th>
            <th>Статус</th>
            <th>Дата</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        @forelse($orders as $order)
            <tr>
                <td><strong>{{ $order->order_number }}</strong></td>
                <td>{{ $order->customer_name }}</td>
                <td>{{ $order->phone }}</td>
                <td>{{ number_format($order->total_amount, 2, ',', ' ') }} ₽</td>
                <td><span class="badge {{ $order->statusBadgeClass() }}">{{ $order->status->name }}</span></td>
                <td>{{ $order->created_at->format('d.m.Y H:i') }}</td>
                <td><a href="{{ route('admin.orders.show', $order) }}" class="btn btn-outline btn-sm">Открыть</a></td>
            </tr>
        @empty
            <tr><td colspan="7" style="text-align:center; color:var(--gray-400);">Заказов нет</td></tr>
        @endforelse
    </tbody>
</table>

<div style="margin-top:1.5rem;">{{ $orders->links() }}</div>

@endsection
