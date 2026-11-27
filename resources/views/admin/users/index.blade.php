@extends('admin.layouts.app')

@section('title', 'Пользователи — Kinotower Admin')
@section('page_title', 'Пользователи')

@section('breadcrumb')
    <li class="breadcrumb-item active">Пользователи</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card card-outline card-secondary mb-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-filter mr-1"></i> Фильтр пользователей
                    </h3>
                </div>
                <form action="{{ route('admin.users.index') }}" method="GET">
                    <div class="card-body">
                        <div class="row align-items-end">
                            <div class="col-12 col-lg-5 mb-2 mb-lg-0">
                                <label class="small text-muted d-block mb-1">Статус</label>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.users.index', array_filter(['status' => 'all', 'search' => request('search')])) }}"
                                       class="btn btn-sm {{ $status === 'all' ? 'btn-primary' : 'btn-outline-secondary' }}">
                                        Все <span class="badge badge-light ml-1">{{ $counts['all'] }}</span>
                                    </a>
                                    <a href="{{ route('admin.users.index', array_filter(['status' => 'active', 'search' => request('search')])) }}"
                                       class="btn btn-sm {{ $status === 'active' ? 'btn-primary' : 'btn-outline-secondary' }}">
                                        Активные <span class="badge badge-light ml-1">{{ $counts['active'] }}</span>
                                    </a>
                                    <a href="{{ route('admin.users.index', array_filter(['status' => 'trashed', 'search' => request('search')])) }}"
                                       class="btn btn-sm {{ $status === 'trashed' ? 'btn-primary' : 'btn-outline-secondary' }}">
                                        Удалённые <span class="badge badge-light ml-1">{{ $counts['trashed'] }}</span>
                                    </a>
                                </div>
                            </div>
                            <div class="col-12 col-md-8 col-lg-5 mb-2 mb-md-0">
                                <label for="search" class="small text-muted mb-1">Поиск по ФИО или Email</label>
                                <input type="hidden" name="status" value="{{ $status }}">
                                <input
                                    type="text"
                                    id="search"
                                    name="search"
                                    value="{{ request('search') }}"
                                    class="form-control"
                                    placeholder="Введите ФИО или email..."
                                >
                            </div>
                            <div class="col-12 col-md-4 col-lg-2">
                                <div class="d-flex w-100" style="gap: 0.5rem;">
                                    <button type="submit" class="btn btn-primary flex-fill">
                                        <i class="fas fa-search mr-1"></i> Найти
                                    </button>
                                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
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
                        <i class="fas fa-users mr-1"></i> Список пользователей
                        <span class="badge badge-primary ml-2">{{ $users->total() }} всего</span>
                    </h3>
                </div>
                <div class="card-body p-0">
                    @if ($users->isEmpty())
                        <div class="text-center text-muted py-5 px-3">
                            <i class="fas fa-users fa-2x mb-2 d-block"></i>
                            <p class="mb-0">Записей пока нет</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th style="width: 70px;">ID</th>
                                        <th>ФИО</th>
                                        <th>Email</th>
                                        <th>Пол</th>
                                        <th>Дата рождения</th>
                                        <th>Отзывов</th>
                                        <th>Оценок</th>
                                        <th>Статус</th>
                                        <th>Создан</th>
                                        <th style="width: 170px;">Действия</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($users as $user)
                                        <tr class="{{ $user->trashed() ? 'table-secondary text-muted' : '' }}">
                                            <td class="align-middle">{{ $user->id }}</td>
                                            <td class="align-middle font-weight-bold">{{ $user->fio }}</td>
                                            <td class="align-middle">{{ $user->email }}</td>
                                            <td class="align-middle">{{ $user->gender?->name ?? '—' }}</td>
                                            <td class="align-middle text-nowrap">{{ $user->birthday?->format('d.m.Y') ?? '—' }}</td>
                                            <td class="align-middle"><span class="badge badge-info">{{ $user->reviews_count }}</span></td>
                                            <td class="align-middle"><span class="badge badge-secondary">{{ $user->ratings_count }}</span></td>
                                            <td class="align-middle text-nowrap">
                                                @if ($user->trashed())
                                                    <span class="badge badge-danger">Удалён</span>
                                                    <div class="small text-muted">{{ $user->deleted_at?->format('d.m.Y H:i') }}</div>
                                                @else
                                                    <span class="badge badge-success">Активен</span>
                                                @endif
                                            </td>
                                            <td class="align-middle text-nowrap">{{ $user->created_at?->format('d.m.Y H:i') ?? '—' }}</td>
                                            <td class="align-middle text-nowrap">
                                                @if ($user->trashed())
                                                    <form action="{{ route('admin.users.restore', $user) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="btn btn-outline-success btn-xs">
                                                            <i class="fas fa-undo mr-1"></i> Восстановить
                                                        </button>
                                                    </form>
                                                @else
                                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline" onsubmit="return confirm('Удалить пользователя?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-outline-danger btn-xs">
                                                            <i class="fas fa-trash mr-1"></i> Удалить
                                                        </button>
                                                    </form>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
                @if ($users->hasPages())
                    <div class="card-footer d-flex flex-wrap align-items-center justify-content-between">
                        <small class="text-muted mb-2 mb-sm-0">
                            Показано {{ $users->firstItem() }}–{{ $users->lastItem() }} из {{ $users->total() }}
                        </small>
                        <div class="ml-auto">
                            {{ $users->links() }}
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection