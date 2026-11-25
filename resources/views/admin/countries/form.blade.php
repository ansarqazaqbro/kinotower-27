@php
    $isEdit = isset($country) && $country->exists;
@endphp

@extends('admin.layouts.app')

@section('title', ($isEdit ? 'Редактировать страну' : 'Добавить страну') . ' — Kinotower Admin')
@section('page_title', $isEdit ? 'Редактировать страну' : 'Добавить страну')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.countries.index') }}">Страны</a></li>
    <li class="breadcrumb-item active">{{ $isEdit ? 'Редактировать' : 'Добавить' }}</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-12 col-lg-8 col-xl-6">
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas {{ $isEdit ? 'fa-edit' : 'fa-plus' }} mr-1"></i>
                        {{ $isEdit ? 'Редактировать страну' : 'Добавить страну' }}
                    </h3>
                </div>
                <form action="{{ $isEdit ? route('admin.countries.update', $country) : route('admin.countries.store') }}" method="POST">
                    @csrf
                    @if ($isEdit)
                        @method('PUT')
                    @endif

                    <div class="card-body">
                        <div class="form-group mb-0">
                            <label for="name">Название страны</label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name', $country->name ?? '') }}"
                                maxlength="50"
                                class="form-control @error('name') is-invalid @enderror"
                                placeholder="Например: Казахстан"
                                required
                                autofocus
                            >
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="card-footer d-flex justify-content-between">
                        <a href="{{ route('admin.countries.index') }}" class="btn btn-secondary">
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
