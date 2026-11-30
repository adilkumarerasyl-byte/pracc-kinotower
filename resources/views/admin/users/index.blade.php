@extends('admin.layouts.app')

@section('title', 'Пользователи')
@section('header', 'Пользователи')

@section('header-actions')
    <div class="btn-group">
        <a href="{{ route('admin.users.index', ['status' => 'active']) }}"
           class="btn btn-sm {{ $status === 'active' ? 'btn-primary' : 'btn-outline-primary' }}">
            Активные
        </a>
        <a href="{{ route('admin.users.index', ['status' => 'all']) }}"
           class="btn btn-sm {{ $status === 'all' ? 'btn-primary' : 'btn-outline-primary' }}">
            Все (с удалёнными)
        </a>
        <a href="{{ route('admin.users.index', ['status' => 'trashed']) }}"
           class="btn btn-sm {{ $status === 'trashed' ? 'btn-primary' : 'btn-outline-primary' }}">
            Только удалённые
        </a>
    </div>
@endsection

@section('content')
    <div class="card">
        <div class="card-body table-responsive p-0">
            <table class="table table-hover table-striped mb-0">
                <thead>
                <tr>
                    <th style="width: 70px">ID</th>
                    <th>ФИО</th>
                    <th>Email</th>
                    <th>Пол</th>
                    <th>Дата рождения</th>
                    <th>Отзывы</th>
                    <th>Оценки</th>
                    <th>Статус</th>
                    <th style="width: 160px" class="text-right">Действия</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($users as $user)
                    <tr class="{{ $user->trashed() ? 'text-muted' : '' }}">
                        <td>{{ $user->id }}</td>
                        <td>{{ $user->fio }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->gender?->name ?? '—' }}</td>
                        <td>{{ $user->birthday?->format('Y-m-d') ?? '—' }}</td>
                        <td>{{ $user->reviews_count }}</td>
                        <td>{{ $user->ratings_count }}</td>
                        <td>
                            @if ($user->trashed())
                                <span class="badge badge-danger">Удалён</span>
                            @else
                                <span class="badge badge-success">Активен</span>
                            @endif
                        </td>
                        <td class="text-right">
                            @if ($user->trashed())
                                <form action="{{ route('admin.users.restore', $user->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success" title="Восстановить">
                                        <i class="fas fa-undo"></i> Восстановить
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Удалить пользователя «{{ $user->fio }}»?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Удалить">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">Пользователи не найдены</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if ($users->hasPages())
            <div class="card-footer clearfix">
                {{ $users->links() }}
            </div>
        @endif
    </div>
@endsection
