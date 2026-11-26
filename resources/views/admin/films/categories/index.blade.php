@extends('admin.layouts.app')

@section('title', 'Жанры фильма: ' . $film->name . ' — Kinotower Admin')
@section('page_title', 'Жанры фильма: ' . $film->name)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.films.index') }}">Фильмы</a></li>
    <li class="breadcrumb-item active">Жанры фильма</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card card-primary card-outline">
                <div class="card-header d-flex flex-wrap align-items-center justify-content-between">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-tags mr-1"></i> Жанры фильма: {{ $film->name }}
                        <span class="badge badge-primary ml-2">{{ $categories->count() }} всего</span>
                    </h3>
                    <div class="card-tools ml-auto d-flex" style="gap: 0.5rem;">
                        <a href="{{ route('admin.films.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left mr-1"></i> Назад к фильмам
                        </a>
                        <a href="{{ route('admin.films.categories.create', $film) }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus mr-1"></i> Добавить жанр
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if ($categories->isEmpty())
                        <div class="text-center text-muted py-5 px-3">
                            <i class="fas fa-tags fa-2x mb-2 d-block"></i>
                            <p class="mb-0">К этому фильму пока не привязаны жанры</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th style="width: 70px;">ID</th>
                                        <th>Название жанра</th>
                                        <th>Родительский жанр</th>
                                        <th style="width: 150px;">Действия</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($categories as $category)
                                        <tr>
                                            <td class="align-middle">{{ $category->id }}</td>
                                            <td class="align-middle font-weight-bold">{{ $category->name }}</td>
                                            <td class="align-middle">
                                                @if ($category->parent)
                                                    <span class="badge badge-info">{{ $category->parent->name }}</span>
                                                @else
                                                    <span class="text-muted">—</span>
                                                @endif
                                            </td>
                                            <td class="align-middle text-nowrap">
                                                <form action="{{ route('admin.films.categories.destroy', [$film, $category]) }}" method="POST" class="d-inline" onsubmit="return confirm('Удалить жанр у фильма?')">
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
            </div>
        </div>
    </div>
@endsection
