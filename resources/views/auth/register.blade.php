@extends('layouts.auth')

@section('title', 'Регистрация пользователя | Kinotower')
@section('body-class', 'register-page')
@section('box-class', 'register-box')
@section('brand-url', route('register'))
@section('subtitle', 'Регистрация нового пользователя')

@section('content')
    <form action="{{ route('register.submit') }}" method="POST">
        @csrf

        <div class="input-group mb-3">
            <input type="text" name="fio" value="{{ old('fio') }}"
                   class="form-control @error('fio') is-invalid @enderror"
                   placeholder="ФИО" required autofocus>
            <div class="input-group-append">
                <div class="input-group-text"><span class="fas fa-user"></span></div>
            </div>
        </div>

        <div class="input-group mb-3">
            <input type="email" name="email" value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror"
                   placeholder="Email" required>
            <div class="input-group-append">
                <div class="input-group-text"><span class="fas fa-envelope"></span></div>
            </div>
        </div>

        <div class="input-group mb-3">
            <input type="date" name="birthday" value="{{ old('birthday') }}"
                   class="form-control @error('birthday') is-invalid @enderror"
                   title="Дата рождения" required>
            <div class="input-group-append">
                <div class="input-group-text"><span class="fas fa-calendar-alt"></span></div>
            </div>
        </div>

        <div class="input-group mb-3">
            <select name="gender_id" class="form-control @error('gender_id') is-invalid @enderror" required>
                <option value="">Выберите пол</option>
                @foreach ($genders as $gender)
                    <option value="{{ $gender->id }}" {{ (string) old('gender_id') === (string) $gender->id ? 'selected' : '' }}>
                        {{ $gender->name }}
                    </option>
                @endforeach
            </select>
            <div class="input-group-append">
                <div class="input-group-text"><span class="fas fa-venus-mars"></span></div>
            </div>
        </div>

        <div class="input-group mb-3">
            <input type="password" name="password"
                   class="form-control @error('password') is-invalid @enderror"
                   placeholder="Пароль" required>
            <div class="input-group-append">
                <div class="input-group-text"><span class="fas fa-lock"></span></div>
            </div>
        </div>

        <div class="input-group mb-3">
            <input type="password" name="password_confirmation"
                   class="form-control"
                   placeholder="Повторите пароль" required>
            <div class="input-group-append">
                <div class="input-group-text"><span class="fas fa-lock"></span></div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Зарегистрироваться</button>
    </form>
@endsection

@section('footer-links')
    <p class="mb-1">
        <a href="{{ route('login') }}">Уже есть аккаунт? Войти</a>
    </p>
    <p class="mb-0">
        <a href="{{ route('admin.login') }}">Вход в админ-панель</a>
    </p>
@endsection
