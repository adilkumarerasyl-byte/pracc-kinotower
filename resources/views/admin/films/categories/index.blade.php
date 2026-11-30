@extends('admin.layouts.app')

@section('title', 'Жанры фильма')
@section('header')
    Жанры фильма: <a href="{{ route('admin.films.show', $film) }}">{{ $film->name }}</a>
@endsection

@section('header-actions')
    <a href="{{ route('admin.films.categories.create', $film) }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Добавить жанр
    </a>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover table-striped mb-0">
                        <thead>
                        <tr>
                            <th style="width: 80px">ID</th>
                            <th>Жанр</th>
                            <th>Родительский жанр</th>
                            <th style="width: 100px" class="text-right">Действия</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse ($film->categories as $category)
                            <tr>
                                <td>{{ $category->id }}</td>
                                <td>{{ $category->name }}</td>
                                <td>{{ $category->parent?->name ?? '—' }}</td>
                                <td class="text-right">
                                    <form action="{{ route('admin.films.categories.destroy', [$film, $category]) }}" method="POST"
                                          onsubmit="return confirm('Убрать жанр «{{ $category->name }}» у фильма?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-unlink"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">У фильма пока нет жанров</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="card-footer">
                    <a href="{{ route('admin.films.show', $film) }}" class="btn btn-default">
                        <i class="fas fa-arrow-left"></i> К фильму
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            @include('admin.films.categories._form')
        </div>
    </div>
@endsection
