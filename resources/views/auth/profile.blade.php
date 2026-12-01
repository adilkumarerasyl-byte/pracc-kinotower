@extends('layouts.auth')

@section('title', 'Профиль пользователя | Kinotower')
@section('brand-url', route('profile'))
@section('subtitle', 'Личный кабинет пользователя')

@section('content')
    <dl class="row mb-3">
        <dt class="col-5">ФИО</dt>
        <dd class="col-7">{{ $user->fio }}</dd>

        <dt class="col-5">Email</dt>
        <dd class="col-7">{{ $user->email }}</dd>

        <dt class="col-5">Дата рождения</dt>
        <dd class="col-7">{{ $user->birthday?->format('d.m.Y') ?? '—' }}</dd>

        <dt class="col-5">Пол</dt>
        <dd class="col-7">{{ $user->gender?->name ?? '—' }}</dd>
    </dl>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-outline-danger btn-block">Выйти</button>
    </form>
@endsection

@section('footer-links')
    <p class="mb-0">
        <a href="{{ route('admin.login') }}">Перейти в админ-панель</a>
    </p>
@endsection
