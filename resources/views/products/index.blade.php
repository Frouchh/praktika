@extends('layouts.app')

@section('title', 'Каталог товаров — Овощебаза')

@section('content')

<div class="hero">
    <div>
        <h1>Свежие овощи и фрукты</h1>
        <p>«Наши овощи чище, чем твоя репутация».</p>
    </div>
    <div class="hero-emoji">🥕</div>
</div>

{{-- ФИЛЬТР --}}
<form method="GET" action="{{ route('products.index') }}" class="filter-bar">
    <div>
        <label>Поиск</label>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Название товара...">
    </div>
    <div>
        <label>Категория</label>
        <select name="category_id">
            <option value="">Все категории</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                    {{ $cat->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div>
        <label>Цена от (₽)</label>
        <input type="number" name="price_min" value="{{ request('price_min') }}" min="0" placeholder="0">
    </div>
    <div>
        <label>Цена до (₽)</label>
        <input type="number" name="price_max" value="{{ request('price_max') }}" min="0" placeholder="9999">
    </div>
    <div>
        <label>Сортировка</label>
        <select name="sort">
            <option value="name_asc"  {{ request('sort','name_asc')=='name_asc'  ? 'selected':'' }}>По названию ↑</option>
            <option value="name_desc" {{ request('sort')=='name_desc' ? 'selected':'' }}>По названию ↓</option>
            <option value="price_asc" {{ request('sort')=='price_asc' ? 'selected':'' }}>Цена ↑</option>
            <option value="price_desc"{{ request('sort')=='price_desc'? 'selected':'' }}>Цена ↓</option>
        </select>
    </div>
    <div style="align-self:flex-end">
        <button type="submit" class="btn btn-primary">Найти</button>
        <a href="{{ route('products.index') }}" class="btn btn-ghost">Сброс</a>
    </div>
</form>

{{-- RESULTS COUNT --}}
<p style="margin-bottom:1rem; color:#666; font-size:.9rem;">
    Найдено товаров: <strong>{{ $products->total() }}</strong>
</p>

{{-- GRID --}}
@if($products->isEmpty())
    <div style="text-align:center; padding:3rem; color:#888; font-size:1.1rem;">
        🔍 Товары не найдены. Попробуйте изменить фильтры.
    </div>
@else
    <div class="product-grid">
        @foreach($products as $product)
            <div class="product-card" id="product-{{ $product->id }}">
                <x-product-image :product="$product" />
                <div class="product-body">
                    <a href="{{ route('products.show', $product) }}" class="product-name">{{ $product->name }}</a>
                    @if($product->category)
                        <div class="product-cat">{{ $product->category->name }}</div>
                    @endif
                    <div class="product-price">
                        {{ number_format($product->price, 2, ',', ' ') }} ₽
                        <span class="product-unit">/ {{ $product->unit }}</span>
                    </div>
                    @if($product->stock > 0)
                        <span class="badge badge-green">В наличии</span>
                        <form method="POST" action="{{ route('cart.store', $product) }}" class="product-actions">
                            @csrf
                            <input type="hidden" name="return_to" value="{{ request()->fullUrl() }}#product-{{ $product->id }}">
                            <button type="submit" class="btn btn-primary btn-sm btn-block">В корзину</button>
                        </form>
                    @else
                        <span class="badge badge-red">Нет в наличии</span>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    {{-- PAGINATION --}}
    <div style="margin-top:2rem;">
        {{ $products->links() }}
    </div>
@endif

@endsection
