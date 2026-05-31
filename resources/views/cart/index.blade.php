@extends('layouts.app')

@section('title', 'Корзина — Овощебаза')

@section('content')

<div class="page-header">
    <h1>Корзина</h1>
</div>

@if($cart->items->isEmpty())
    <div class="empty-state">
        <div class="empty-state-icon">🛒</div>
        <p style="font-size:1.1rem; margin-bottom:1rem;">Корзина пуста</p>
        <a href="{{ route('products.index') }}" class="btn btn-primary">Перейти в каталог</a>
    </div>
@else
    <div class="cart-layout">
        <div>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Товар</th>
                        <th>Цена</th>
                        <th>Кол-во</th>
                        <th>Сумма</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cart->items as $item)
                        <tr>
                            <td>
                                <strong>{{ $item->product->name }}</strong>
                                <div style="font-size:.8rem; color:var(--gray-400);">{{ $item->product->unit }}</div>
                            </td>
                            <td>{{ number_format($item->product->price, 2, ',', ' ') }} ₽</td>
                            <td>
                                <form method="POST" action="{{ route('cart.update', $item) }}" style="display:flex; gap:.35rem; align-items:center;">
                                    @csrf @method('PATCH')
                                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock }}" class="qty-input" style="width:70px;">
                                    <button type="submit" class="btn btn-ghost btn-sm">OK</button>
                                </form>
                            </td>
                            <td><strong>{{ number_format($item->subtotal(), 2, ',', ' ') }} ₽</strong></td>
                            <td>
                                <form method="POST" action="{{ route('cart.destroy', $item) }}">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">✕</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="cart-summary">
            <h3 style="margin-bottom:1rem; font-size:1.1rem;">Итого</h3>
            <div class="cart-summary-row">
                <span>Товаров</span>
                <span>{{ $cart->itemCount() }} шт.</span>
            </div>
            <div class="cart-summary-row cart-summary-total">
                <span>Сумма</span>
                <span>{{ number_format($cart->totalAmount(), 2, ',', ' ') }} ₽</span>
            </div>
            @auth
                <a href="{{ route('checkout.create') }}" class="btn btn-primary btn-block btn-lg" style="margin-top:1.25rem;">
                    Оформить заказ
                </a>
            @else
                <a href="{{ route('login') }}" class="btn btn-primary btn-block btn-lg" style="margin-top:1.25rem;">
                    Войти для оформления заказа
                </a>
                <p style="margin-top:.75rem;font-size:.85rem;color:var(--gray-500);text-align:center;">
                    Оформление доступно только после регистрации
                </p>
            @endauth
            <a href="{{ route('products.index') }}" class="btn btn-ghost btn-block" style="margin-top:.5rem;">
                Продолжить покупки
            </a>
        </div>
    </div>
@endif

@endsection
