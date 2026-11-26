@extends('admin.layouts.app')

@section('title', 'Фильмы — Kinotower Admin')
@section('page_title', 'Фильмы')

@section('breadcrumb')
    <li class="breadcrumb-item active">Фильмы</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card card-outline card-secondary mb-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-filter mr-1"></i> Фильтр фильмов
                    </h3>
                </div>
                <form action="{{ route('admin.films.index') }}" method="GET">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12 col-md-4 mb-2 mb-md-0">
                                <label for="search" class="small text-muted mb-1">Поиск по названию</label>
                                <input
                                    type="text"
                                    id="search"
                                    name="search"
                                    value="{{ request('search') }}"
                                    class="form-control"
                                    placeholder="Поиск по названию..."
                                >
                            </div>
                            <div class="col-12 col-md-3 mb-2 mb-md-0">
                                <label for="country_id" class="small text-muted mb-1">Страна</label>
                                <select id="country_id" name="country_id" class="form-control">
                                    <option value="">Все страны</option>
                                    @foreach ($countries as $country)
                                        <option value="{{ $country->id }}" {{ (string) request('country_id') === (string) $country->id ? 'selected' : '' }}>
                                            {{ $country->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-md-3 mb-2 mb-md-0">
                                <label for="category_id" class="small text-muted mb-1">Жанр</label>
                                <select id="category_id" name="category_id" class="form-control">
                                    <option value="">Все жанры</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}" {{ (string) request('category_id') === (string) $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-md-2 d-flex align-items-end">
                                <div class="d-flex w-100" style="gap: 0.5rem;">
                                    <button type="submit" class="btn btn-primary flex-fill">
                                        <i class="fas fa-search mr-1"></i> Применить
                                    </button>
                                    <a href="{{ route('admin.films.index') }}" class="btn btn-outline-secondary" title="Сбросить фильтры">
                                        Сбросить
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="card card-primary card-outline">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-film mr-1"></i> Список фильмов
                        <span class="badge badge-primary ml-2">{{ $films->total() }} всего</span>
                    </h3>
                    <div class="card-tools ml-auto">
                        <a href="{{ route('admin.films.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus mr-1"></i> Добавить фильм
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if ($films->isEmpty())
                        <div class="text-center text-muted py-5 px-3">
                            <i class="fas fa-film fa-2x mb-2 d-block"></i>
                            <p class="mb-0">Записей пока нет</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th style="width: 60px;">ID</th>
                                        <th style="width: 72px;">Постер</th>
                                        <th>Название</th>
                                        <th>Страна</th>
                                        <th>Жанры</th>
                                        <th>Год</th>
                                        <th>Длительность</th>
                                        <th>Возраст</th>
                                        <th>Рейтинг</th>
                                        <th style="width: 320px;">Действия</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($films as $film)
                                        <tr>
                                            <td class="align-middle">{{ $film->id }}</td>
                                            <td class="align-middle text-center">
                                                @if ($film->link_img)
                                                    <img src="{{ $film->link_img }}" alt="{{ $film->name }}" width="50" class="rounded shadow-sm">
                                                @else
                                                    <span class="text-muted">—</span>
                                                @endif
                                            </td>
                                            <td class="align-middle">
                                                <div class="font-weight-bold">{{ $film->name }}</div>
                                                @if ($film->link_kinopoisk || $film->link_video)
                                                    <div class="d-flex flex-wrap small mt-1" style="gap: 0.5rem;">
                                                        @if ($film->link_kinopoisk)
                                                            <a href="{{ $film->link_kinopoisk }}" target="_blank" rel="noopener noreferrer" class="text-warning">
                                                                <i class="fas fa-external-link-alt mr-1"></i>Кинопоиск
                                                            </a>
                                                        @endif
                                                        @if ($film->link_video)
                                                            <a href="{{ $film->link_video }}" target="_blank" rel="noopener noreferrer" class="text-danger">
                                                                <i class="fas fa-play-circle mr-1"></i>Видео
                                                            </a>
                                                        @endif
                                                    </div>
                                                @endif
                                            </td>
                                            <td class="align-middle">{{ $film->country?->name ?? '—' }}</td>
                                            <td class="align-middle">
                                                @if ($film->categories->isEmpty())
                                                    <span class="text-muted">—</span>
                                                @else
                                                    @foreach ($film->categories as $category)
                                                        <span class="badge badge-info mr-1 mb-1">{{ $category->name }}</span>
                                                    @endforeach
                                                @endif
                                            </td>
                                            <td class="align-middle">{{ $film->year_of_issue }}</td>
                                            <td class="align-middle text-nowrap">{{ $film->duration }} мин.</td>
                                            <td class="align-middle">
                                                <span class="badge badge-secondary">{{ $film->age }}+</span>
                                            </td>
                                            <td class="align-middle text-nowrap">
                                                <a href="{{ route('admin.films.ratings.index', $film) }}" class="text-decoration-none" title="Оценки фильма">
                                                    @if ($film->ratings_avg_ball !== null)
                                                        <span class="badge badge-warning">
                                                            <i class="fas fa-star mr-1"></i>{{ number_format((float) $film->ratings_avg_ball, 1) }}
                                                        </span>
                                                        <small class="text-muted ml-1">({{ $film->ratings_count }})</small>
                                                    @else
                                                        <span class="text-muted">—</span>
                                                    @endif
                                                </a>
                                                <div class="small mt-1">
                                                    <a href="{{ route('admin.films.reviews.index', $film) }}" class="text-muted" title="Отзывы к фильму">
                                                        <i class="fas fa-comments mr-1"></i>{{ $film->reviews_count }}
                                                    </a>
                                                </div>
                                            </td>
                                            <td class="align-middle">
                                                <div class="d-flex flex-wrap" style="gap: 0.25rem;">
                                                    <a href="{{ route('admin.films.categories.index', $film) }}" class="btn btn-outline-info btn-xs">
                                                        <i class="fas fa-tags mr-1"></i> Жанры
                                                    </a>
                                                    <a href="{{ route('admin.films.reviews.index', $film) }}" class="btn btn-outline-secondary btn-xs">
                                                        <i class="fas fa-comments mr-1"></i> Отзывы
                                                    </a>
                                                    <a href="{{ route('admin.films.ratings.index', $film) }}" class="btn btn-outline-warning btn-xs">
                                                        <i class="fas fa-star mr-1"></i> Оценки
                                                    </a>
                                                    <a href="{{ route('admin.films.edit', $film) }}" class="btn btn-outline-primary btn-xs">
                                                        <i class="fas fa-edit mr-1"></i> Редактировать
                                                    </a>
                                                    <form action="{{ route('admin.films.destroy', $film) }}" method="POST" class="d-inline" onsubmit="return confirm('Удалить фильм?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-outline-danger btn-xs">
                                                            <i class="fas fa-trash mr-1"></i> Удалить
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
                @if ($films->hasPages())
                    <div class="card-footer d-flex flex-wrap align-items-center justify-content-between">
                        <small class="text-muted mb-2 mb-sm-0">
                            Показано {{ $films->firstItem() }}–{{ $films->lastItem() }} из {{ $films->total() }}
                        </small>
                        <div class="ml-auto">
                            {{ $films->links() }}
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection