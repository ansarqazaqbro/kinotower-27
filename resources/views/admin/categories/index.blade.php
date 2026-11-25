@extends('admin.layouts.app')

@section('title', 'Категории и жанры — Kinotower Admin')
@section('page_title', 'Категории и жанры')

@section('breadcrumb')
    <li class="breadcrumb-item active">Категории</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card card-primary card-outline">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-tags mr-1"></i> Список жанров
                        <span class="badge badge-primary ml-2">{{ $categories->total() }} всего</span>
                    </h3>
                    <div class="card-tools ml-auto">
                        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus mr-1"></i> Добавить жанр
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if ($categories->isEmpty())
                        <div class="text-center text-muted py-5 px-3">
                            <i class="fas fa-tags fa-2x mb-2 d-block"></i>
                            <p class="mb-0">Записей пока нет</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th style="width: 70px;">ID</th>
                                        <th>Название</th>
                                        <th>Родительский жанр</th>
                                        <th style="width: 150px;">Кол-во фильмов</th>
                                        <th style="width: 240px;">Действия</th>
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
                                            <td class="align-middle">
                                                <span class="badge badge-secondary">{{ $category->films_count }}</span>
                                            </td>
                                            <td class="align-middle text-nowrap">
                                                <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-outline-primary btn-xs mr-1">
                                                    <i class="fas fa-edit mr-1"></i> Редактировать
                                                </a>
                                                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="d-inline" onsubmit="return confirm('Удалить жанр?')">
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
                @if ($categories->hasPages())
                    <div class="card-footer d-flex flex-wrap align-items-center justify-content-between">
                        <small class="text-muted mb-2 mb-sm-0">
                            Показано {{ $categories->firstItem() }}–{{ $categories->lastItem() }} из {{ $categories->total() }}
                        </small>
                        <div class="ml-auto">
                            {{ $categories->links() }}
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
