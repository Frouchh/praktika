@extends('layouts.app')

@section('title', 'Оформление заказа — Овощебаза')

@section('content')

<div class="page-header">
    <h1>Оформление <span>заказа</span></h1>
</div>

<div class="cart-layout">
    <div class="form-card" style="max-width:none;">
        <form method="POST" action="{{ route('checkout.store') }}">
            @csrf

            <div class="form-group">
                <label for="customer_name">Имя получателя *</label>
                <input type="text" id="customer_name" name="customer_name"
                       value="{{ old('customer_name', $user?->name) }}" required>
                @error('customer_name')<div class="form-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label for="phone">Телефон *</label>
                <input type="text" id="phone" name="phone"
                       value="{{ old('phone', $user?->phone) }}" required placeholder="+7 (900) 000-00-00">
                @error('phone')<div class="form-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email"
                       value="{{ old('email', $user?->email) }}" required>
                @error('email')<div class="form-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label for="address">Адрес доставки *</label>
                <textarea id="address" name="address" required placeholder="Город, улица, дом, квартира">{{ old('address') }}</textarea>
                @error('address')<div class="form-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label for="comment">Комментарий к заказу</label>
                <textarea id="comment" name="comment" placeholder="Пожелания по доставке...">{{ old('comment') }}</textarea>
                @error('comment')<div class="form-error">{{ $message }}</div>@enderror
            </div>

            <button type="submit" class="btn btn-primary btn-lg">Подтвердить заказ</button>
        </form>
    </div>

    <div class="cart-summary">
        <h3 style="margin-bottom:1rem;">Ваш заказ</h3>
        @foreach($cart->items as $item)
            <div class="cart-summary-row">
                <span>{{ $item->product->name }} × {{ $item->quantity }}</span>
                <span>{{ number_format($item->subtotal(), 2, ',', ' ') }} ₽</span>
            </div>
        @endforeach
        <div class="cart-summary-row cart-summary-total">
            <span>Итого</span>
            <span>{{ number_format($cart->totalAmount(), 2, ',', ' ') }} ₽</span>
        </div>
    </div>
</div>

@endsection
