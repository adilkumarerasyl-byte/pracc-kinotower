@extends('layouts.auth')

@section('title', 'Регистрация администратора | Kinotower Admin')
@section('body-class', 'register-page')
@section('box-class', 'register-box')
@section('brand-url', route('admin.login'))
@section('subtitle', 'Регистрация нового администратора')

@section('content')
    <form action="{{ route('admin.register.submit') }}" method="POST">
        @csrf

        <div class="input-group mb-3">
            <input type="text" name="name" value="{{ old('name') }}"
                   class="form-control @error('name') is-invalid @enderror"
                   placeholder="Имя" required autofocus>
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
        <a href="{{ route('admin.login') }}">Уже есть аккаунт администратора? Войти</a>
    </p>
    <p class="mb-0">
        <a href="{{ route('register') }}">Регистрация пользователя</a>
    </p>
@endsection
