@extends('admin.layouts.app')

@section('title', 'Добавить жанр к фильму: ' . $film->name . ' — Kinotower Admin')
@section('page_title', 'Добавить жанр к фильму: ' . $film->name)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.films.index') }}">Фильмы</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.films.categories.index', $film) }}">{{ $film->name }}</a></li>
    <li class="breadcrumb-item active">Добавить жанр</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-12 col-lg-8 col-xl-6">
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-plus mr-1"></i> Добавить жанр к фильму: {{ $film->name }}
                    </h3>
                </div>

                @if ($availableCategories->isEmpty())
                    <div class="card-body">
                        <div class="alert alert-info mb-0">
                            Все доступные жанры уже привязаны к этому фильму.
                        </div>
                    </div>
                    <div class="card-footer">
                        <a href="{{ route('admin.films.categories.index', $film) }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left mr-1"></i> Назад
                        </a>
                    </div>
                @else
                    <form action="{{ route('admin.films.categories.store', $film) }}" method="POST">
                        @csrf

                        <div class="card-body">
                            <div class="form-group mb-0">
                                <label for="category_id">Жанр</label>
                                <select
                                    id="category_id"
                                    name="category_id"
                                    class="form-control @error('category_id') is-invalid @enderror"
                                    required
                                >
                                    <option value="">— Выберите жанр —</option>
                                    @foreach ($availableCategories as $category)
                                        <option value="{{ $category->id }}" {{ (string) old('category_id') === (string) $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}@if ($category->parent) ({{ $category->parent->name }})@endif
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="card-footer d-flex justify-content-between">
                            <a href="{{ route('admin.films.categories.index', $film) }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left mr-1"></i> Назад
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-plus mr-1"></i> Добавить
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
@endsection
