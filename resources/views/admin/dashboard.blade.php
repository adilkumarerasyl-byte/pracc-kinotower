@extends('admin.layouts.app')

@section('title', 'Главная')
@section('header', 'Главная')

@section('content')
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ $stats['films'] ?? 0 }}</h3>
                    <p>Фильмов</p>
                </div>
                <div class="icon"><i class="fas fa-film"></i></div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ $stats['users'] ?? 0 }}</h3>
                    <p>Пользователей</p>
                </div>
                <div class="icon"><i class="fas fa-users"></i></div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>{{ $stats['reviews'] ?? 0 }}</h3>
                    <p>Отзывов (на модерации: {{ $stats['pendingReviews'] ?? 0 }})</p>
                </div>
                <div class="icon"><i class="fas fa-comments"></i></div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3>{{ $stats['ratings'] ?? 0 }}</h3>
                    <p>Оценок</p>
                </div>
                <div class="icon"><i class="fas fa-star"></i></div>
            </div>
        </div>
    </div>

    <div class="card card-outline card-primary">
        <div class="card-header">
            <h3 class="card-title">Добро пожаловать</h3>
        </div>
        <div class="card-body">
            Вы вошли в панель администратора онлайн-кинотеатра <b>Kinotower</b>.
            Используйте меню слева для управления контентом.
        </div>
    </div>
@endsection
