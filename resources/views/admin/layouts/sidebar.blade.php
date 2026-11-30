<li class="nav-item">
    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="nav-icon fas fa-tachometer-alt"></i>
        <p>Главная</p>
    </a>
</li>

<li class="nav-header">КОНТЕНТ</li>
<li class="nav-item">
    <a href="{{ route('admin.films.index') }}" class="nav-link {{ request()->routeIs('admin.films.*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-film"></i>
        <p>Фильмы</p>
    </a>
</li>

<li class="nav-header">СПРАВОЧНИКИ</li>
<li class="nav-item">
    <a href="{{ route('admin.countries.index') }}" class="nav-link {{ request()->routeIs('admin.countries.*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-globe"></i>
        <p>Страны</p>
    </a>
</li>
<li class="nav-item">
    <a href="{{ route('admin.categories.index') }}" class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-tags"></i>
        <p>Жанры</p>
    </a>
</li>

<li class="nav-header">ПОЛЬЗОВАТЕЛИ И АКТИВНОСТЬ</li>
<li class="nav-item">
    <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-users"></i>
        <p>Пользователи</p>
    </a>
</li>
<li class="nav-item">
    <a href="{{ route('admin.reviews.index') }}" class="nav-link {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-comments"></i>
        <p>Отзывы</p>
    </a>
</li>
<li class="nav-item">
    <a href="{{ route('admin.ratings.index') }}" class="nav-link {{ request()->routeIs('admin.ratings.*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-star"></i>
        <p>Оценки</p>
    </a>
</li>
