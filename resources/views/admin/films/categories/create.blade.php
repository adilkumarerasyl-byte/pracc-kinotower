@extends('admin.layouts.app')

@section('title', 'Добавление жанра к фильму')
@section('header')
    Добавление жанра: <a href="{{ route('admin.films.show', $film) }}">{{ $film->name }}</a>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-6">
            @include('admin.films.categories._form')
            <a href="{{ route('admin.films.categories.index', $film) }}" class="btn btn-default">
                <i class="fas fa-arrow-left"></i> К жанрам фильма
            </a>
        </div>
    </div>
@endsection
