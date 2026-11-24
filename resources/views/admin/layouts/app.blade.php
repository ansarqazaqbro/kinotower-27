<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Kinotower Admin')</title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <style>
        html, body {
            overflow-x: hidden;
        }
        .content-wrapper {
            min-width: 0;
        }
        .card {
            max-width: 100%;
        }
        .card-header > .card-tools {
            margin-right: 0;
        }
        .card-footer .pagination {
            margin-bottom: 0;
        }
    </style>
    @stack('styles')
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
    @php
        $currentAdmin = Auth::guard('admin')->user();
    @endphp

    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <button type="button" class="nav-link btn btn-link border-0" data-widget="pushmenu" aria-label="Переключить меню">
                    <i class="fas fa-bars"></i>
                </button>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                <a href="{{ route('admin.dashboard') }}" class="nav-link">Главная</a>
            </li>
        </ul>

        <ul class="navbar-nav ml-auto align-items-center">
            @if ($currentAdmin)
                <li class="nav-item mr-3 text-muted small d-none d-sm-inline-block">
                    <i class="fas fa-user-shield mr-1"></i>
                    {{ $currentAdmin->name ?: $currentAdmin->email }}
                </li>
            @endif
            <li class="nav-item">
                <form action="{{ route('admin.logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm">
                        <i class="fas fa-sign-out-alt mr-1"></i> Выход
                    </button>
                </form>
            </li>
        </ul>
    </nav>

    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="{{ route('admin.dashboard') }}" class="brand-link">
            <span class="brand-image img-circle elevation-3 bg-primary d-inline-flex align-items-center justify-content-center" style="width: 33px; height: 33px; opacity: .9;">
                <i class="fas fa-film text-white"></i>
            </span>
            <span class="brand-text font-weight-light"><b>Kino</b>tower Admin</span>
        </a>

        <div class="sidebar">
            <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center">
                <div class="image">
                    <span class="img-circle elevation-2 bg-secondary d-inline-flex align-items-center justify-content-center" style="width: 34px; height: 34px;">
                        <i class="fas fa-user text-white"></i>
                    </span>
                </div>
                <div class="info">
                    <a href="{{ route('admin.dashboard') }}" class="d-block">
                        {{ $currentAdmin?->name ?: 'Администратор' }}
                    </a>
                    @if ($currentAdmin?->email)
                        <small class="text-muted d-block text-truncate" style="max-width: 165px;">
                            {{ $currentAdmin->email }}
                        </small>
                    @endif
                </div>
            </div>

            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                    <li class="nav-item">
                        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>Главная</p>
                        </a>
                    </li>
                    <li class="nav-header">КАТАЛОГ</li>
                    <li class="nav-item">
                        <a href="{{ route('admin.films.index') }}" class="nav-link {{ request()->routeIs('admin.films.index', 'admin.films.create', 'admin.films.edit', 'admin.films.categories.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-film"></i>
                            <p>Фильмы</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.categories.index') }}" class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-tags"></i>
                            <p>Категории</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.countries.index') }}" class="nav-link {{ request()->routeIs('admin.countries.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-globe"></i>
                            <p>Страны</p>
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
                        <a href="{{ route('admin.genders.index') }}" class="nav-link {{ request()->routeIs('admin.genders.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-venus-mars"></i>
                            <p>Полы</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.reviews.index') }}" class="nav-link {{ request()->routeIs('admin.reviews.*', 'admin.films.reviews.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-comments"></i>
                            <p>Отзывы</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.ratings.index') }}" class="nav-link {{ request()->routeIs('admin.ratings.*', 'admin.films.ratings.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-star"></i>
                            <p>Рейтинги</p>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>

    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">@yield('page_title', 'Панель управления')</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Главная</a></li>
                            @yield('breadcrumb')
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <section class="content">
            <div class="container-fluid">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Закрыть">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Закрыть">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                @yield('content')
            </div>
        </section>
    </div>

    <footer class="main-footer">
        <strong>&copy; {{ date('Y') }} Kinotower Admin.</strong>
        <div class="float-right d-none d-sm-inline-block">
            Laravel {{ app()->version() }} &middot; AdminLTE 3
        </div>
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
@stack('scripts')
</body>
</html>