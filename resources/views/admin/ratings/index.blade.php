@extends('admin.layouts.app')

@section('title', ($selectedFilm ? 'Оценки фильма: ' . $selectedFilm->name : 'Рейтинги') . ' — Kinotower Admin')
@section('page_title', $selectedFilm ? 'Оценки фильма: ' . $selectedFilm->name : 'Рейтинги')

@section('breadcrumb')
    @if ($selectedFilm)
        <li class="breadcrumb-item"><a href="{{ route('admin.films.index') }}">Фильмы</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.ratings.index') }}">Рейтинги</a></li>
        <li class="breadcrumb-item active">{{ $selectedFilm->name }}</li>
    @else
        <li class="breadcrumb-item active">Рейтинги</li>
    @endif
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card card-outline card-secondary mb-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-filter mr-1"></i> Фильтр оценок
                    </h3>
                </div>
                <form action="{{ route('admin.ratings.index') }}" method="GET">
                    <div class="card-body">
                        <div class="row align-items-end">
                            <div class="col-12 col-md-9 mb-2 mb-md-0">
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
                            <div class="col-12 col-md-3">
                                <div class="d-flex w-100" style="gap: 0.5rem;">
                                    <button type="submit" class="btn btn-primary flex-fill">
                                        <i class="fas fa-search mr-1"></i> Применить
                                    </button>
                                    <a href="{{ route('admin.ratings.index') }}" class="btn btn-outline-secondary">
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
                        <i class="fas fa-star mr-1"></i>
                        {{ $selectedFilm ? 'Оценки фильма: ' . $selectedFilm->name : 'Список рейтингов' }}
                        <span class="badge badge-primary ml-2">{{ $ratings->total() }} всего</span>
                        @if ($averageBall !== null)
                            <span class="badge badge-warning ml-1">
                                <i class="fas fa-star mr-1"></i>Средняя: {{ number_format((float) $averageBall, 1) }}
                            </span>
                        @endif
                    </h3>
                    @if ($selectedFilm)
                        <div class="card-tools ml-auto d-flex" style="gap: 0.5rem;">
                            <a href="{{ route('admin.ratings.index') }}" class="btn btn-outline-secondary btn-sm">
                                Все оценки
                            </a>
                            <a href="{{ route('admin.films.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-left mr-1"></i> Назад к фильмам
                            </a>
                        </div>
                    @endif
                </div>
                <div class="card-body p-0">
                    @if ($ratings->isEmpty())
                        <div class="text-center text-muted py-5 px-3">
                            <i class="fas fa-star fa-2x mb-2 d-block"></i>
                            <p class="mb-0">Записей пока нет</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th style="width: 70px;">ID</th>
                                        <th>Фильм</th>
                                        <th>Пользователь</th>
                                        <th style="width: 130px;">Оценка</th>
                                        <th style="width: 160px;">Создан</th>
                                        <th style="width: 140px;">Действия</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($ratings as $rating)
                                        <tr>
                                            <td class="align-middle">{{ $rating->id }}</td>
                                            <td class="align-middle font-weight-bold">
                                                @if ($rating->film && !$rating->film->trashed())
                                                    <a href="{{ route('admin.films.ratings.index', $rating->film) }}">
                                                        {{ $rating->film->name }}
                                                    </a>
                                                @else
                                                    {{ $rating->film?->name ?? '—' }}
                                                @endif
                                            </td>
                                            <td class="align-middle">{{ $rating->user?->fio ?? '—' }}</td>
                                            <td class="align-middle"><span class="badge badge-info">{{ $rating->ball }} / 10</span></td>
                                            <td class="align-middle text-nowrap">{{ $rating->created_at?->format('d.m.Y H:i') ?? '—' }}</td>
                                            <td class="align-middle text-nowrap">
                                                <form action="{{ route('admin.ratings.destroy', $rating) }}" method="POST" class="d-inline" onsubmit="return confirm('Удалить оценку?')">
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
                @if ($ratings->hasPages())
                    <div class="card-footer d-flex flex-wrap align-items-center justify-content-between">
                        <small class="text-muted mb-2 mb-sm-0">
                            Показано {{ $ratings->firstItem() }}–{{ $ratings->lastItem() }} из {{ $ratings->total() }}
                        </small>
                        <div class="ml-auto">
                            {{ $ratings->links() }}
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection