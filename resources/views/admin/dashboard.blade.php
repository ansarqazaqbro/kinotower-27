@extends('admin.layouts.app')

@section('title', 'Дашборд — Kinotower Admin')
@section('page_title', 'Дашборд')

@section('breadcrumb')
    <li class="breadcrumb-item active">Дашборд</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ $stats['films'] }}</h3>
                    <p>Фильмы</p>
                </div>
                <div class="icon">
                    <i class="fas fa-film"></i>
                </div>
                <a href="{{ route('admin.films.index') }}" class="small-box-footer">
                    К списку <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-3">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ $stats['categories'] }}</h3>
                    <p>Категории</p>
                </div>
                <div class="icon">
                    <i class="fas fa-tags"></i>
                </div>
                <a href="{{ route('admin.categories.index') }}" class="small-box-footer">
                    К списку <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-3">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>{{ $stats['countries'] }}</h3>
                    <p>Страны</p>
                </div>
                <div class="icon">
                    <i class="fas fa-globe"></i>
                </div>
                <a href="{{ route('admin.countries.index') }}" class="small-box-footer">
                    К списку <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-3">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3>{{ $stats['users'] }}</h3>
                    <p>Пользователи</p>
                </div>
                <div class="icon">
                    <i class="fas fa-users"></i>
                </div>
                <a href="{{ route('admin.users.index') }}" class="small-box-footer">
                    К списку <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-sm-6 col-xl-3">
            <a href="{{ route('admin.reviews.index') }}" class="info-box text-reset text-decoration-none">
                <span class="info-box-icon bg-primary"><i class="fas fa-comments"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Отзывы</span>
                    <span class="info-box-number">{{ $stats['reviews'] }}</span>
                </div>
            </a>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <a href="{{ route('admin.ratings.index') }}" class="info-box text-reset text-decoration-none">
                <span class="info-box-icon bg-teal"><i class="fas fa-star"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Рейтинги</span>
                    <span class="info-box-number">{{ $stats['ratings'] }}</span>
                </div>
            </a>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <a href="{{ route('admin.genders.index') }}" class="info-box text-reset text-decoration-none">
                <span class="info-box-icon bg-purple"><i class="fas fa-venus-mars"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Полы</span>
                    <span class="info-box-number">{{ $stats['genders'] }}</span>
                </div>
            </a>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="info-box">
                <span class="info-box-icon bg-dark"><i class="fas fa-user-shield"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Администраторы</span>
                    <span class="info-box-number">{{ $stats['admins'] }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-lg-7">
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-tags mr-1"></i> Категории и подкатегории
                    </h3>
                    <div class="card-tools">
                        <span class="badge badge-primary">{{ $stats['categories'] }} всего</span>
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-xs btn-outline-primary ml-2">К списку</a>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if ($rootCategories->isEmpty())
                        <p class="text-muted p-3 mb-0">Категории пока не добавлены.</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover table-striped mb-0">
                                <thead>
                                    <tr>
                                        <th>Корневая категория</th>
                                        <th>Подкатегории</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($rootCategories as $category)
                                        <tr>
                                            <td class="font-weight-bold">{{ $category->name }}</td>
                                            <td>
                                                @if ($category->children->isEmpty())
                                                    <span class="text-muted">—</span>
                                                @else
                                                    @foreach ($category->children as $child)
                                                        <span class="badge badge-info mr-1 mb-1">{{ $child->name }}</span>
                                                    @endforeach
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-5">
            <div class="card card-warning card-outline">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-globe mr-1"></i> Страны
                    </h3>
                    <div class="card-tools">
                        <span class="badge badge-warning">{{ $stats['countries'] }} всего</span>
                        <a href="{{ route('admin.countries.index') }}" class="btn btn-xs btn-outline-secondary ml-2">К списку</a>
                    </div>
                </div>
                <div class="card-body">
                    @if ($countries->isEmpty())
                        <p class="text-muted mb-0">Страны пока не добавлены.</p>
                    @else
                        <div class="d-flex flex-wrap" style="gap: 0.5rem;">
                            @foreach ($countries as $country)
                                <span class="badge badge-secondary px-2 py-1" style="font-size: 0.9rem;">
                                    {{ $country->name }}
                                </span>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
