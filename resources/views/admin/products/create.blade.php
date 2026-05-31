@extends('layouts.admin')

@section('title', 'Добавить товар')

@section('admin-content')

<div class="page-header">
    <h1>+ Добавить товар</h1>
    <a href="{{ route('admin.products.index') }}" class="btn btn-gray">← Назад</a>
</div>

<div class="form-card">
    <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label>Название *</label>
            <input type="text" name="name" value="{{ old('name') }}" required>
            @error('name') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Категория</label>
            <select name="category_id">
                <option value="">— Без категории —</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div style="display:flex; gap:1rem;">
            <div class="form-group" style="flex:1">
                <label>Цена (₽) *</label>
                <input type="number" name="price" value="{{ old('price') }}" step="0.01" min="0" required>
                @error('price') <div class="form-error">{{ $message }}</div> @enderror
            </div>
            <div class="form-group" style="flex:1">
                <label>Единица измерения *</label>
                <select name="unit">
                    @foreach(['кг','шт','л','пучок','г','упак'] as $u)
                        <option value="{{ $u }}" {{ old('unit','кг') == $u ? 'selected' : '' }}>{{ $u }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group" style="flex:1">
                <label>Остаток *</label>
                <input type="number" name="stock" value="{{ old('stock', 0) }}" min="0" required>
                @error('stock') <div class="form-error">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="form-group">
            <label>Описание</label>
            <textarea name="description">{{ old('description') }}</textarea>
        </div>

        <div class="form-group">
            <label>Изображение</label>
            <input type="file" name="image" accept="image/*">
            @error('image') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group" style="display:flex; align-items:center; gap:.5rem;">
            <input type="checkbox" name="is_active" value="1" id="is_active"
                   {{ old('is_active', '1') ? 'checked' : '' }}>
            <label for="is_active" style="margin:0; font-weight:400;">Активен (отображать в каталоге)</label>
        </div>

        <button type="submit" class="btn btn-green">Сохранить товар</button>
    </form>
</div>

@endsection
