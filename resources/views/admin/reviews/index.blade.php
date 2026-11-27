@extends('admin.layouts.app')

@section('title', ($selectedFilm ? 'Отзывы к фильму: ' . $selectedFilm->name : 'Отзывы') . ' — Kinotower Admin')
@section('page_title', $selectedFilm ? 'Отзывы к фильму: ' . $selectedFilm->name : 'Отзывы')

@section('breadcrumb')
    @if ($selectedFilm)
        <li class="breadcrumb-item"><a href="{{ route('admin.films.index') }}">Фильмы</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.reviews.index') }}">Отзывы</a></li>
        <li class="breadcrumb-item active">{{ $selectedFilm->name }}</li>
    @else
        <li class="breadcrumb-item active">Отзывы</li>
    @endif
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card card-outline card-secondary mb-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-filter mr-1"></i> Фильтр отзывов
                    </h3>
                </div>
                <form action="{{ route('admin.reviews.index') }}" method="GET">
                    <div class="card-body">
                        <div class="row align-items-end">
                            <div class="col-12 col-md-5 mb-2 mb-md-0">
                                <label for="film_id" class="small text-muted mb-1">Фильм</label>
                                <select id="film_id" name="film_id" class="form-control">
                                    <option value="">Все фильмы</option>
                                    @foreach ($films as $filmOption)
                                        <option value="{{ $filmOption->id }}" {{ (string) ($selectedFilm?->id ?? request('film_id')) === (string) $filmOption->id ? 'selected' : '' }}>
                                            {{ $filmOption->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-md-4 mb-2 mb-md-0">
                                <label for="status" class="small text-muted mb-1">Статус модерации</label>
                                <select id="status" name="status" class="form-control">
                                    <option value="">Все статусы</option>
                                    <option value="approved" {{ $status === 'approved' ? 'selected' : '' }}>Одобренные</option>
                                    <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>На модерации</option>
                                </select>
                            </div>
                            <div class="col-12 col-md-3">
                                <div class="d-flex w-100" style="gap: 0.5rem;">
                                    <button type="submit" class="btn btn-primary flex-fill">
                                        <i class="fas fa-search mr-1"></i> Применить
                                    </button>
                                    <a href="{{ route('admin.reviews.index') }}" class="btn btn-outline-secondary">
                                        Сбросить
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="card card-primary card-outline">
                <div class="card-header d-flex flex-wrap align-items-center justify-content-between">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-comments mr-1"></i>
                        {{ $selectedFilm ? 'Отзывы к фильму: ' . $selectedFilm->name : 'Список отзывов' }}
                        <span class="badge badge-primary ml-2">{{ $reviews->total() }} всего</span>
                    </h3>
                    @if ($selectedFilm)
                        <div class="card-tools ml-auto d-flex" style="gap: 0.5rem;">
                            <a href="{{ route('admin.reviews.index') }}" class="btn btn-outline-secondary btn-sm">
                                Все отзывы
                            </a>
                            <a href="{{ route('admin.films.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-left mr-1"></i> Назад к фильмам
                            </a>
                        </div>
                    @endif
                </div>
                <div class="card-body p-0">
                    @if ($reviews->isEmpty())
                        <div class="text-center text-muted py-5 px-3">
                            <i class="fas fa-comments fa-2x mb-2 d-block"></i>
                            <p class="mb-0">Записей пока нет</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th style="width: 70px;">ID</th>
                                        <th>Фильм</th>
                                        <th>Автор</th>
                                        <th>Текст отзыва</th>
                                        <th style="width: 140px;">Статус</th>
                                        <th style="width: 150px;">Создан</th>
                                        <th style="width: 220px;">Действия</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($reviews as $review)
                                        <tr>
                                            <td class="align-middle">{{ $review->id }}</td>
                                            <td class="align-middle font-weight-bold">
                                                @if ($review->film && !$review->film->trashed())
                                                    <a href="{{ route('admin.films.reviews.index', $review->film) }}">
                                                        {{ $review->film->name }}
                                                    </a>
                                                @else
                                                    {{ $review->film?->name ?? '—' }}
                                                @endif
                                            </td>
                                            <td class="align-middle">{{ $review->user?->fio ?? '—' }}</td>
                                            <td class="align-middle">{{ $review->message }}</td>
                                            <td class="align-middle text-nowrap">
                                                @if ($review->is_approved)
                                                    <span class="badge badge-success">Одобрен</span>
                                                @else
                                                    <span class="badge badge-warning">На модерации</span>
                                                @endif
                                            </td>
                                            <td class="align-middle text-nowrap">{{ $review->created_at?->format('d.m.Y H:i') ?? '—' }}</td>
                                            <td class="align-middle text-nowrap">
                                                @if (!$review->is_approved)
                                                    <form action="{{ route('admin.reviews.approved', $review) }}" method="POST" class="d-inline mr-1">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="btn btn-outline-success btn-xs">
                                                            <i class="fas fa-check mr-1"></i> Одобрить
                                                        </button>
                                                    </form>
                                                @endif
                                                <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST" class="d-inline" onsubmit="return confirm('Удалить отзыв?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger btn-xs">
                                                        <i class="fas fa-trash mr-1"></i> Удалить
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
                @if ($reviews->hasPages())
                    <div class="card-footer d-flex flex-wrap align-items-center justify-content-between">
                        <small class="text-muted mb-2 mb-sm-0">
                            Показано {{ $reviews->firstItem() }}–{{ $reviews->lastItem() }} из {{ $reviews->total() }}
                        </small>
                        <div class="ml-auto">
                            {{ $reviews->links() }}
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection