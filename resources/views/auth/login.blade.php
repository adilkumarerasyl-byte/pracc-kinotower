@extends('layouts.auth')

@section('title', 'Вход | Kinotower')
@section('brand-url', route('login'))
@section('subtitle', 'Вход для пользователей')

@section('content')
    <form action="{{ route('login.submit') }}" method="POST">
        @csrf

        <div class="input-group mb-3">
            <input type="email" name="email" value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror"
                   placeholder="Email" required autofocus>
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

        <div class="row">
            <div class="col-7">
                <div class="icheck-primary">
                    <input type="checkbox" id="remember" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                    <label for="remember">Запомнить меня</label>
                </div>
            </div>
            <div class="col-5">
                <button type="submit" class="btn btn-primary btn-block">Войти</button>
            </div>
        </div>
    </form>
@endsection

@section('footer-links')
    <p class="mb-1">
        <a href="{{ route('register') }}">Зарегистрироваться</a>
    </p>
    <p class="mb-0">
        <a href="{{ route('admin.login') }}">Вход в админ-панель</a>
    </p>
@endsection
