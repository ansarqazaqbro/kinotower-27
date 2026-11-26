@php
    $isEdit = isset($film) && $film->exists;
    $selectedCountry = (string) old('country_id', $film->country_id ?? '');
@endphp

@extends('admin.layouts.app')

@section('title', ($isEdit ? 'Редактировать фильм' : 'Добавить фильм') . ' — Kinotower Admin')
@section('page_title', $isEdit ? 'Редактировать фильм' : 'Добавить фильм')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.films.index') }}">Фильмы</a></li>
    <li class="breadcrumb-item active">{{ $isEdit ? 'Редактировать' : 'Добавить' }}</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-12 col-lg-10 col-xl-8">
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas {{ $isEdit ? 'fa-edit' : 'fa-plus' }} mr-1"></i>
                        {{ $isEdit ? 'Редактировать фильм' : 'Добавить фильм' }}
                    </h3>
                </div>
                <form action="{{ $isEdit ? route('admin.films.update', $film) : route('admin.films.store') }}" method="POST">
                    @csrf
                    @if ($isEdit)
                        @method('PUT')
                    @endif

                    <div class="card-body">
                        <div class="row">
                            <div class="col-12 col-md-8">
                                <div class="form-group">
                                    <label for="name">Название фильма</label>
                                    <input
                                        type="text"
                                        id="name"
                                        name="name"
                                        value="{{ old('name', $film->name ?? '') }}"
                                        maxlength="150"
                                        class="form-control @error('name') is-invalid @enderror"
                                        placeholder="Например: Томирис"
                                        required
                                        autofocus
                                    >
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-12 col-md-4">
                                <div class="form-group">
                                    <label for="country_id">Страна</label>
                                    <select
                                        id="country_id"
                                        name="country_id"
                                        class="form-control @error('country_id') is-invalid @enderror"
                                        required
                                    >
                                        <option value="">— Выберите страну —</option>
                                        @foreach ($countries as $country)
                                            <option value="{{ $country->id }}" {{ $selectedCountry === (string) $country->id ? 'selected' : '' }}>
                                                {{ $country->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('country_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 col-md-4">
                                <div class="form-group">
                                    <label for="year_of_issue">Год выпуска</label>
                                    <input
                                        type="number"
                                        id="year_of_issue"
                                        name="year_of_issue"
                                        value="{{ old('year_of_issue', $film->year_of_issue ?? '') }}"
                                        min="1901"
                                        max="2155"
                                        class="form-control @error('year_of_issue') is-invalid @enderror"
                                        placeholder="2024"
                                        required
                                    >
                                    @error('year_of_issue')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-12 col-md-4">
                                <div class="form-group">
                                    <label for="duration">Длительность (мин.)</label>
                                    <input
                                        type="number"
                                        id="duration"
                                        name="duration"
                                        value="{{ old('duration', $film->duration ?? '') }}"
                                        min="1"
                                        max="65535"
                                        class="form-control @error('duration') is-invalid @enderror"
                                        placeholder="120"
                                        required
                                    >
                                    @error('duration')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-12 col-md-4">
                                <div class="form-group">
                                    <label for="age">Возрастное ограничение</label>
                                    <input
                                        type="number"
                                        id="age"
                                        name="age"
                                        value="{{ old('age', $film->age ?? '') }}"
                                        min="0"
                                        max="255"
                                        class="form-control @error('age') is-invalid @enderror"
                                        placeholder="16"
                                        required
                                    >
                                    @error('age')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="link_img">Ссылка на постер</label>
                            <input
                                type="text"
                                id="link_img"
                                name="link_img"
                                value="{{ old('link_img', $film->link_img ?? '') }}"
                                maxlength="255"
                                class="form-control @error('link_img') is-invalid @enderror"
                                placeholder="/images/posters/example.svg или https://..."
                            >
                            @error('link_img')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="link_kinopoisk">Ссылка на Кинопоиск</label>
                            <input
                                type="text"
                                id="link_kinopoisk"
                                name="link_kinopoisk"
                                value="{{ old('link_kinopoisk', $film->link_kinopoisk ?? '') }}"
                                maxlength="255"
                                class="form-control @error('link_kinopoisk') is-invalid @enderror"
                                placeholder="https://www.kinopoisk.ru/film/..."
                            >
                            @error('link_kinopoisk')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-0">
                            <label for="link_video">Ссылка на видео / трейлер</label>
                            <input
                                type="text"
                                id="link_video"
                                name="link_video"
                                value="{{ old('link_video', $film->link_video ?? '') }}"
                                maxlength="255"
                                class="form-control @error('link_video') is-invalid @enderror"
                                placeholder="https://www.youtube.com/watch?v=..."
                                required
                            >
                            @error('link_video')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="card-footer d-flex justify-content-between">
                        <a href="{{ route('admin.films.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left mr-1"></i> Назад
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-1"></i> Сохранить
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
