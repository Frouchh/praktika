@extends('layouts.admin')

@section('title', 'Редактировать категорию')

@section('admin-content')

<div class="page-header">
    <h1>✏ Редактировать категорию</h1>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-gray">← Назад</a>
</div>

<div class="form-card">
    <form method="POST" action="{{ route('admin.categories.update', $category) }}">
        @csrf @method('PUT')
        <div class="form-group">
            <label>Название категории *</label>
            <input type="text" name="name" value="{{ old('name', $category->name) }}" required>
            @error('name') <div class="form-error">{{ $message }}</div> @enderror
        </div>
        <div style="display:flex; gap:.8rem;">
            <button type="submit" class="btn btn-green">Обновить</button>
            <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                  onsubmit="return confirm('Удалить категорию?')" style="display:inline">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-red">Удалить</button>
            </form>
        </div>
    </form>
</div>

@endsection
