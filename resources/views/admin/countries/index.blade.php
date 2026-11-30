@extends('admin.layouts.app')

@section('title', 'Страны')
@section('header', 'Страны')

@section('header-actions')
    <a href="{{ route('admin.countries.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Добавить страну
    </a>
@endsection

@section('content')
    <div class="card">
        <div class="card-body table-responsive p-0">
            <table class="table table-hover table-striped mb-0">
                <thead>
                <tr>
                    <th style="width: 80px">ID</th>
                    <th>Название</th>
                    <th style="width: 120px">Фильмов</th>
                    <th style="width: 180px" class="text-right">Действия</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($countries as $country)
                    <tr>
                        <td>{{ $country->id }}</td>
                        <td>{{ $country->name }}</td>
                        <td>{{ $country->films_count }}</td>
                        <td class="text-right">
                            <a href="{{ route('admin.countries.edit', $country) }}" class="btn btn-sm btn-info">
                                <i class="fas fa-pen"></i>
                            </a>
                            <form action="{{ route('admin.countries.destroy', $country) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Удалить страну «{{ $country->name }}»?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">Страны не найдены</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if ($countries->hasPages())
            <div class="card-footer clearfix">
                {{ $countries->links() }}
            </div>
        @endif
    </div>
@endsection
