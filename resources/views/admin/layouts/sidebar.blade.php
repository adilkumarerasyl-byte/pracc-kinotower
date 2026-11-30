<li class="nav-item">
    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="nav-icon fas fa-tachometer-alt"></i>
        <p>Главная</p>
    </a>
</li>

<li class="nav-header">СПРАВОЧНИКИ</li>
<li class="nav-item">
    <a href="{{ route('admin.countries.index') }}" class="nav-link {{ request()->routeIs('admin.countries.*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-globe"></i>
        <p>Страны</p>
    </a>
</li>
