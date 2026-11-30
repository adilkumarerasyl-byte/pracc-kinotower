@extends('admin.layouts.app')

@section('title', 'Оценки к фильмам')
@section('header', 'Оценки к фильмам')

@section('content')
    <div class="card card-outline card-secondary">
        <div class="card-body">
            <form action="{{ route('admin.ratings.index') }}" method="GET" class="form-row align-items-end">
                <div class="form-group col-md-6 mb-2">
                    <label for="film_id" class="small text-muted mb-1">Фильм</label>
                    <select id="film_id" name="film_id" class="form-control">
                        <option value="">Все фильмы</option>
                        @foreach ($films as $film)
                            <option value="{{ $film->id }}" @selected((string) $filmId === (string) $film->id)>
                                {{ $film->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-4 mb-2">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Фильтр</button>
                    <a href="{{ route('admin.ratings.index') }}" class="btn btn-default" title="Сбросить"><i class="fas fa-times"></i></a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body table-responsive p-0">
            <table class="table table-hover table-striped mb-0">
                <thead>
                <tr>
                    <th style="width: 70px">ID</th>
                    <th>Фильм</th>
                    <th>Пользователь</th>
                    <th style="width: 140px">Оценка</th>
                    <th style="width: 160px">Дата</th>
                    <th style="width: 120px" class="text-right">Действия</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($ratings as $rating)
                    <tr>
                        <td>{{ $rating->id }}</td>
                        <td>
                            @if ($rating->film)
                                <a href="{{ route('admin.films.show', $rating->film) }}">{{ $rating->film->name }}</a>
                            @else
                                <span class="text-muted">Удалён</span>
                            @endif
                        </td>
                        <td>{{ $rating->user?->fio ?? '—' }}</td>
                        <td>
                            <span class="badge badge-primary">
                                <i class="fas fa-star"></i> {{ $rating->ball }} / 5
                            </span>
                        </td>
                        <td>{{ $rating->created_at?->format('d.m.Y H:i') }}</td>
                        <td class="text-right">
                            <form action="{{ route('admin.ratings.destroy', $rating) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Удалить эту оценку?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="Удалить">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Оценки не найдены</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if ($ratings->hasPages())
            <div class="card-footer clearfix">
                {{ $ratings->links() }}
            </div>
        @endif
    </div>
@endsection
