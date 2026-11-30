@extends('admin.layouts.app')

@section('title', 'Фильмы')
@section('header', 'Фильмы')

@section('header-actions')
    <a href="{{ route('admin.films.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Добавить фильм
    </a>
@endsection

@section('content')
    <div class="card card-outline card-secondary">
        <div class="card-body">
            <form action="{{ route('admin.films.index') }}" method="GET" class="form-row align-items-end">
                <div class="form-group col-md-4 mb-2">
                    <label for="search" class="small text-muted mb-1">Название</label>
                    <input type="text" id="search" name="search" value="{{ $filters['search'] ?? '' }}"
                           class="form-control" placeholder="Поиск по названию">
                </div>
                <div class="form-group col-md-3 mb-2">
                    <label for="country_id" class="small text-muted mb-1">Страна</label>
                    <select id="country_id" name="country_id" class="form-control">
                        <option value="">Все страны</option>
                        @foreach ($countries as $country)
                            <option value="{{ $country->id }}" @selected((string) ($filters['country_id'] ?? '') === (string) $country->id)>
                                {{ $country->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-3 mb-2">
                    <label for="category_id" class="small text-muted mb-1">Жанр</label>
                    <select id="category_id" name="category_id" class="form-control">
                        <option value="">Все жанры</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) ($filters['category_id'] ?? '') === (string) $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-2 mb-2">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Фильтр</button>
                    <a href="{{ route('admin.films.index') }}" class="btn btn-default" title="Сбросить"><i class="fas fa-times"></i></a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Найдено: {{ $films->total() }}</h3>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-hover table-striped mb-0">
                <thead>
                <tr>
                    <th style="width: 60px">ID</th>
                    <th style="width: 70px">Постер</th>
                    <th>Название</th>
                    <th>Страна</th>
                    <th>Жанры</th>
                    <th>Год</th>
                    <th>Длит.</th>
                    <th>Возраст</th>
                    <th>Рейтинг</th>
                    <th>Отзывы</th>
                    <th style="width: 170px" class="text-right">Действия</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($films as $film)
                    <tr>
                        <td>{{ $film->id }}</td>
                        <td>
                            @if ($film->link_img)
                                <img src="{{ $film->link_img }}" alt="" class="img-fluid rounded" style="max-height: 60px">
                            @else
                                <i class="fas fa-image fa-2x text-muted"></i>
                            @endif
                        </td>
                        <td><a href="{{ route('admin.films.show', $film) }}">{{ $film->name }}</a></td>
                        <td>{{ $film->country?->name }}</td>
                        <td>
                            @foreach ($film->categories as $category)
                                <span class="badge badge-info">{{ $category->name }}</span>
                            @endforeach
                        </td>
                        <td>{{ $film->year_of_issue }}</td>
                        <td>{{ $film->duration }} мин</td>
                        <td>{{ $film->age }}+</td>
                        <td>{{ $film->ratings_avg_ball !== null ? number_format($film->ratings_avg_ball, 1) : '—' }}</td>
                        <td>{{ $film->reviews_count }}</td>
                        <td class="text-right text-nowrap">
                            <a href="{{ route('admin.films.show', $film) }}" class="btn btn-sm btn-secondary" title="Просмотр">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.films.categories.index', $film) }}" class="btn btn-sm btn-warning" title="Жанры фильма">
                                <i class="fas fa-tags"></i>
                            </a>
                            <a href="{{ route('admin.films.edit', $film) }}" class="btn btn-sm btn-info" title="Редактировать">
                                <i class="fas fa-pen"></i>
                            </a>
                            <form action="{{ route('admin.films.destroy', $film) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Удалить фильм «{{ $film->name }}»?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="Удалить"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="11" class="text-center text-muted py-4">Фильмы не найдены</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if ($films->hasPages())
            <div class="card-footer clearfix">
                {{ $films->links() }}
            </div>
        @endif
    </div>
@endsection
