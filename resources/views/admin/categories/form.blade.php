@php
    $isEdit = isset($category) && $category->exists;
    $selectedParent = (string) old('parent_id', $category->parent_id ?? '');
@endphp

@extends('admin.layouts.app')

@section('title', ($isEdit ? 'Редактировать жанр' : 'Добавить жанр') . ' — Kinotower Admin')
@section('page_title', $isEdit ? 'Редактировать жанр' : 'Добавить жанр')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.categories.index') }}">Категории</a></li>
    <li class="breadcrumb-item active">{{ $isEdit ? 'Редактировать' : 'Добавить' }}</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-12 col-lg-8 col-xl-6">
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas {{ $isEdit ? 'fa-edit' : 'fa-plus' }} mr-1"></i>
                        {{ $isEdit ? 'Редактировать жанр' : 'Добавить жанр' }}
                    </h3>
                </div>
                <form action="{{ $isEdit ? route('admin.categories.update', $category) : route('admin.categories.store') }}" method="POST">
                    @csrf
                    @if ($isEdit)
                        @method('PUT')
                    @endif

                    <div class="card-body">
                        <div class="form-group">
                            <label for="name">Название жанра</label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name', $category->name ?? '') }}"
                                maxlength="150"
                                class="form-control @error('name') is-invalid @enderror"
                                placeholder="Например: Триллер"
                                required
                                autofocus
                            >
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-0">
                            <label for="parent_id">Родительский жанр</label>
                            <select
                                id="parent_id"
                                name="parent_id"
                                class="form-control @error('parent_id') is-invalid @enderror"
                            >
                                <option value="">— Без родителя —</option>
                                @foreach ($parentCategories as $parent)
                                    <option value="{{ $parent->id }}" {{ $selectedParent === (string) $parent->id ? 'selected' : '' }}>
                                        {{ $parent->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('parent_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="card-footer d-flex justify-content-between">
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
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
