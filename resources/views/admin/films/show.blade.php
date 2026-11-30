@extends('admin.layouts.app')

@section('title', $film->name)
@section('header', $film->name)

@section('header-actions')
    <a href="{{ route('admin.films.categories.index', $film) }}" class="btn btn-secondary">
        <i class="fas fa-tags"></i> Жанры фильма
    </a>
    <a href="{{ route('admin.films.edit', $film) }}" class="btn btn-info">
        <i class="fas fa-pen"></i> Редактировать
    </a>
    <form action="{{ route('admin.films.destroy', $film) }}" method="POST" class="d-inline"
          onsubmit="return confirm('Удалить фильм «{{ $film->name }}»?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger"><i class="fas fa-trash"></i> Удалить</button>
    </form>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-3">
            <div class="card card-primary card-outline">
                <div class="card-body text-center">
                    @if ($film->link_img)
                        <img src="{{ $film->link_img }}" alt="{{ $film->name }}" class="img-fluid rounded">
                    @else
                        <i class="fas fa-film fa-5x text-muted my-4"></i>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-9">
            <div class="card">
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4">ID</dt>
                        <dd class="col-sm-8">{{ $film->id }}</dd>

                        <dt class="col-sm-4">Страна</dt>
                        <dd class="col-sm-8">{{ $film->country?->name }}</dd>

                        <dt class="col-sm-4">Год выпуска</dt>
                        <dd class="col-sm-8">{{ $film->year_of_issue }}</dd>

                        <dt class="col-sm-4">Длительность</dt>
                        <dd class="col-sm-8">{{ $film->duration }} мин</dd>

                        <dt class="col-sm-4">Возрастное ограничение</dt>
                        <dd class="col-sm-8">{{ $film->age }}+</dd>

                        <dt class="col-sm-4">Жанры</dt>
                        <dd class="col-sm-8">
                            @forelse ($film->categories as $category)
                                <span class="badge badge-info">{{ $category->name }}</span>
                            @empty
                                <span class="text-muted">не указаны</span>
                            @endforelse
                        </dd>

                        <dt class="col-sm-4">Средняя оценка</dt>
                        <dd class="col-sm-8">
                            {{ $film->ratings_avg_ball !== null ? number_format($film->ratings_avg_ball, 2) : '—' }}
                            <span class="text-muted">({{ $film->ratings_count }} оценок)</span>
                        </dd>

                        <dt class="col-sm-4">Отзывов</dt>
                        <dd class="col-sm-8">{{ $film->reviews_count }}</dd>

                        <dt class="col-sm-4">Кинопоиск</dt>
                        <dd class="col-sm-8">
                            @if ($film->link_kinopoisk)
                                <a href="{{ $film->link_kinopoisk }}" target="_blank" rel="noopener">{{ $film->link_kinopoisk }}</a>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </dd>

                        <dt class="col-sm-4">Видео</dt>
                        <dd class="col-sm-8">
                            <a href="{{ $film->link_video }}" target="_blank" rel="noopener">{{ $film->link_video }}</a>
                        </dd>

                        <dt class="col-sm-4">Добавлен</dt>
                        <dd class="col-sm-8">{{ $film->created_at?->format('d.m.Y H:i') }}</dd>
                    </dl>
                </div>
                <div class="card-footer">
                    <a href="{{ route('admin.films.index') }}" class="btn btn-default">
                        <i class="fas fa-arrow-left"></i> К списку фильмов
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
