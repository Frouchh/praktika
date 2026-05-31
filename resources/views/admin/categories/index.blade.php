@extends('layouts.admin')

@section('title', 'Категории — Админ-панель')

@section('admin-content')

<div class="page-header">
    <h1>📁 Категории</h1>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-green">+ Добавить категорию</a>
</div>

<table class="data-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Название</th>
            <th>Slug</th>
            <th>Товаров</th>
            <th>Действия</th>
        </tr>
    </thead>
    <tbody>
        @forelse($categories as $category)
            <tr>
                <td>{{ $category->id }}</td>
                <td><strong>{{ $category->name }}</strong></td>
                <td><code style="background:#f0f0f0; padding:.1rem .4rem; border-radius:3px; font-size:.8rem;">{{ $category->slug }}</code></td>
                <td>{{ $category->products_count }}</td>
                <td>
                    <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-orange btn-sm">✏</a>
                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" style="display:inline"
                          onsubmit="return confirm('Удалить категорию «{{ $category->name }}»? Товары останутся без категории.')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-red btn-sm">✕</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" style="text-align:center; color:#888; padding:2rem;">Категорий нет.</td></tr>
        @endforelse
    </tbody>
</table>

@endsection
