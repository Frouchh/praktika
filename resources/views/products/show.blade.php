@extends('layouts.app')

@section('title', $product->name . ' — Овощебаза')

@section('content')

<div style="margin-bottom:1rem;">
    <a href="{{ route('products.index') }}" style="color:var(--green); text-decoration:none;">← Назад в каталог</a>
</div>

<div class="product-show">
    <x-product-image :product="$product" class="product-show-img" />

    <div class="product-show-info">
        @if($product->category)
            <div style="color:#888; font-size:.9rem; margin-bottom:.3rem;">
                {{ $product->category->name }}
            </div>
        @endif

        <h1 style="font-size:1.8rem; color:#222;">{{ $product->name }}</h1>

        <div class="product-show-price">
            {{ number_format($product->price, 2, ',', ' ') }} ₽
            <span style="font-size:1rem; color:#888; font-weight:400;">/ {{ $product->unit }}</span>
        </div>

        @if($product->stock > 0)
            <span class="badge badge-green" style="font-size:.9rem; padding:.3rem .8rem;">
                ✓ В наличии: {{ $product->stock }} {{ $product->unit }}.
            </span>
        @else
            <span class="badge badge-red" style="font-size:.9rem; padding:.3rem .8rem;">
                Нет в наличии
            </span>
        @endif

        @if($product->description)
            <div style="margin-top:1rem; line-height:1.6; color:#444;">
                {{ $product->description }}
            </div>
        @endif

        @if($product->stock > 0)
            <form method="POST" action="{{ route('cart.store', $product) }}" style="margin-top:1.5rem;display:flex;gap:.75rem;align-items:center;flex-wrap:wrap">
                @csrf
                <input type="hidden" name="return_to" value="{{ request()->fullUrl() }}">
                <label>Количество:</label>
                <input class="qty-input" type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}">
                <button type="submit" class="btn btn-primary">В корзину</button>
            </form>
        @endif

        @auth
            @if(auth()->user()->isAdmin())
                <div style="margin-top:1.5rem; display:flex; gap:.5rem; flex-wrap:wrap">
                    <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-outline">Редактировать</a>
                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}"
                          onsubmit="return confirm('Удалить товар?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger">Удалить</button>
                    </form>
                </div>
            @endif
        @endauth
    </div>
</div>

@endsection
