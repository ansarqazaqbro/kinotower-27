@extends('admin.layouts.app')

@section('title', 'Полы — Kinotower Admin')
@section('page_title', 'Полы')

@section('breadcrumb')
    <li class="breadcrumb-item active">Полы</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-venus-mars mr-1"></i> Список полов
                    </h3>
                    <div class="card-tools">
                        <span class="badge badge-primary">{{ $genders->count() }} всего</span>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if ($genders->isEmpty())
                        <div class="text-center text-muted py-5 px-3">
                            <i class="fas fa-venus-mars fa-2x mb-2 d-block"></i>
                            <p class="mb-0">Записей пока нет</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th style="width: 70px;">ID</th>
                                        <th>Название</th>
                                        <th style="width: 150px;">Пользователей</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($genders as $gender)
                                        <tr>
                                            <td>{{ $gender->id }}</td>
                                            <td class="font-weight-bold">{{ $gender->name }}</td>
                                            <td><span class="badge badge-secondary">{{ $gender->users_count }}</span></td>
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
