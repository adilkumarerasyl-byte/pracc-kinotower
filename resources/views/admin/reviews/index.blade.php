@extends('admin.layouts.app')

@section('title', 'Отзывы к фильмам')
@section('header', 'Отзывы к фильмам')

@section('content')
    <div class="card card-outline card-secondary">
        <div class="card-body">
            <form action="{{ route('admin.reviews.index') }}" method="GET" class="form-row align-items-end">
                <div class="form-group col-md-5 mb-2">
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
                <div class="form-group col-md-3 mb-2">
                    <label for="is_approved" class="small text-muted mb-1">Статус</label>
                    <select id="is_approved" name="is_approved" class="form-control">
                        <option value="">Все</option>
                        <option value="0" @selected((string) $isApproved === '0')>На модерации</option>
                        <option value="1" @selected((string) $isApproved === '1')>Одобренные</option>
                    </select>
                </div>
                <div class="form-group col-md-4 mb-2">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Фильтр</button>
                    <a href="{{ route('admin.reviews.index') }}" class="btn btn-default" title="Сбросить"><i class="fas fa-times"></i></a>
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
                    <th>Сообщение</th>
                    <th style="width: 140px">Статус</th>
                    <th style="width: 150px">Дата</th>
                    <th style="width: 160px" class="text-right">Действия</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($reviews as $review)
                    <tr>
                        <td>{{ $review->id }}</td>
                        <td>
                            @if ($review->film)
                                <a href="{{ route('admin.films.show', $review->film) }}">{{ $review->film->name }}</a>
                            @else
                                <span class="text-muted">Удалён</span>
                            @endif
                        </td>
                        <td>{{ $review->user?->fio ?? '—' }}</td>
                        <td>{{ $review->message }}</td>
                        <td>
                            @if ($review->is_approved)
                                <span class="badge badge-success">Одобрен</span>
                            @else
                                <span class="badge badge-warning">На модерации</span>
                            @endif
                        </td>
                        <td>{{ $review->created_at?->format('d.m.Y H:i') }}</td>
                        <td class="text-right text-nowrap">
                            @if (! $review->is_approved)
                                <form action="{{ route('admin.reviews.approved', $review) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success" title="Одобрить">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </form>
                            @endif
                            <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Удалить этот отзыв?')">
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
                        <td colspan="7" class="text-center text-muted py-4">Отзывы не найдены</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if ($reviews->hasPages())
            <div class="card-footer clearfix">
                {{ $reviews->links() }}
            </div>
        @endif
    </div>
@endsection
