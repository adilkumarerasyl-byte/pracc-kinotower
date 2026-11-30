@extends('admin.layouts.app')

@php($isEdit = $country->exists)

@section('title', $isEdit ? 'Редактирование страны' : 'Новая страна')
@section('header', $isEdit ? 'Редактирование страны' : 'Новая страна')

@section('content')
    <div class="card card-primary">
        <form action="{{ $isEdit ? route('admin.countries.update', $country) : route('admin.countries.store') }}" method="POST">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div class="card-body">
                <div class="form-group">
                    <label for="name">Название</label>
                    <input type="text" id="name" name="name" maxlength="50"
                           value="{{ old('name', $country->name) }}"
                           class="form-control @error('name') is-invalid @enderror" required>
                    @error('name')
                    <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> {{ $isEdit ? 'Сохранить' : 'Добавить' }}
                </button>
                <a href="{{ route('admin.countries.index') }}" class="btn btn-default">Отмена</a>
            </div>
        </form>
    </div>
@endsection
