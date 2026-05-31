@extends('layouts.admin')

@section('title', 'Редактировать: ' . $product->name)

@section('admin-content')

<div class="page-header">
    <h1>✏ Редактировать товар</h1>
    <a href="{{ route('admin.products.index') }}" class="btn btn-gray">← Назад</a>
</div>

<div class="form-card">
    <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div class="form-group">
            <label>Название *</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}" required>
            @error('name') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Категория</label>
            <select name="category_id">
                <option value="">— Без категории —</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}"
                        {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div style="display:flex; gap:1rem;">
            <div class="form-group" style="flex:1">
                <label>Цена (₽) *</label>
                <input type="number" name="price" value="{{ old('price', $product->price) }}" step="0.01" min="0" required>
                @error('price') <div class="form-error">{{ $message }}</div> @enderror
            </div>
            <div class="form-group" style="flex:1">
                <label>Единица измерения *</label>
                <select name="unit">
                    @foreach(['кг','шт','л','пучок','г','упак'] as $u)
                        <option value="{{ $u }}" {{ old('unit', $product->unit) == $u ? 'selected' : '' }}>{{ $u }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group" style="flex:1">
                <label>Остаток *</label>
                <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" min="0" required>
            </div>
        </div>

        <div class="form-group">
            <label>Описание</label>
            <textarea name="description">{{ old('description', $product->description) }}</textarea>
        </div>

        <div class="form-group">
            <label>Изображение (оставьте пустым, чтобы не менять)</label>
            @if($product->image || $product->image_url)
                <div style="margin-bottom:.5rem;">
                    <img src="{{ $product->image_url }}" style="height:80px; border-radius:6px;">
                </div>
            @endif
            <input type="file" name="image" accept="image/*">
        </div>

        <div class="form-group" style="display:flex; align-items:center; gap:.5rem;">
            <input type="checkbox" name="is_active" value="1" id="is_active"
                   {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
            <label for="is_active" style="margin:0; font-weight:400;">Активен (отображать в каталоге)</label>
        </div>

        <div style="display:flex; gap:.8rem; align-items:center; flex-wrap:wrap;">
            <button type="submit" class="btn btn-green">Обновить товар</button>
            <form method="POST" action="{{ route('admin.products.destroy', $product) }}"
                  onsubmit="return confirm('Удалить «{{ $product->name }}»?')" style="display:inline">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-red">Удалить товар</button>
            </form>
        </div>
    </form>
</div>

@endsection
