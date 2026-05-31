@extends('layouts.admin')

@section('title', 'Добавить категорию')

@section('admin-content')

<div class="page-header">
    <h1>+ Добавить категорию</h1>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-gray">← Назад</a>
</div>

<div class="form-card">
    <form method="POST" action="{{ route('admin.categories.store') }}">
        @csrf
        <div class="form-group">
            <label>Название категории *</label>
            <input type="text" name="name" value="{{ old('name') }}" required placeholder="Например: Зелень">
            @error('name') <div class="form-error">{{ $message }}</div> @enderror
        </div>
        <button type="submit" class="btn btn-green">Сохранить</button>
    </form>
</div>

@endsection
