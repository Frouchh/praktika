@extends('layouts.admin')

@section('title', 'Товары — Админ-панель')

@section('admin-content')

<div class="page-header">
    <h1>🛒 Товары</h1>
    <a href="{{ route('admin.products.create') }}" class="btn btn-green">+ Добавить товар</a>
</div>

{{-- ФИЛЬТР --}}
<form method="GET" action="{{ route('admin.products.index') }}" class="filter-bar">
    <div>
        <label>Поиск</label>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Название товара...">
    </div>
    <div>
        <label>Категория</label>
        <select name="category_id">
            <option value="">Все</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                    {{ $cat->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div style="align-self:flex-end">
        <button type="submit" class="btn btn-green">Найти</button>
        <a href="{{ route('admin.products.index') }}" class="btn btn-gray">Сброс</a>
    </div>
</form>

<table class="data-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Название</th>
            <th>Категория</th>
            <th>Цена</th>
            <th>Ед.</th>
            <th>Остаток</th>
            <th>Статус</th>
            <th>Действия</th>
        </tr>
    </thead>
    <tbody>
        @forelse($products as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td>
                    <a href="{{ route('products.show', $product) }}" style="color:var(--green); text-decoration:none;">
                        {{ $product->name }}
                    </a>
                </td>
                <td>{{ $product->category?->name ?? '—' }}</td>
                <td>{{ number_format($product->price, 2, ',', ' ') }} ₽</td>
                <td>{{ $product->unit }}</td>
                <td>{{ $product->stock }}</td>
                <td>
                    @if($product->is_active)
                        <span class="badge badge-green">Активен</span>
                    @else
                        <span class="badge badge-red">Скрыт</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-orange btn-sm">✏</a>
                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}" style="display:inline"
                          onsubmit="return confirm('Удалить «{{ $product->name }}»?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-red btn-sm">✕</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="8" style="text-align:center; color:#888; padding:2rem;">Товары не найдены.</td></tr>
        @endforelse
    </tbody>
</table>

<div style="margin-top:1.5rem;">
    {{ $products->links() }}
</div>

@endsection
