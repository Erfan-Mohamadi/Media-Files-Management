@extends('core::layouts.master')

@section('title', 'ویرایش نقش')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('roles.index') }}">مدیریت نقش‌ها و مجوزها</a></li>
    <li class="breadcrumb-item active">ویرایش نقش</li>
@endsection

@section('content')
    <!-- Page header -->
    <div class="page-header d-lg-flex d-block">
        <div class="page-leftheader">
            <h4 class="page-title">ویرایش نقش</h4>
        </div>
        <div class="page-rightheader mr-md-auto">
            <div class="btn-list">
                <a href="{{ route('roles.index') }}" class="btn btn-secondary">
                    <i class="feather feather-arrow-right"></i> بازگشت
                </a>
            </div>
        </div>
    </div>
    <!-- End Page header -->

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="feather feather-check-circle"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="feather feather-alert-circle"></i>
            <strong>خطا!</strong> لطفاً خطاهای زیر را بررسی کنید:
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <!-- Row -->
    <div class="row">
        <div class="col-md-12 col-lg-12">
            <div class="card">
                <div class="card-header border-bottom">
                    <h3 class="card-title">اطلاعات نقش</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('roles.update', $role->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <input type="hidden" name="role_id" value="{{ $role->id }}">

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">نام (به انگلیسی) <span class="text-danger">*</span></label>
                                <input type="text"
                                       name="name"
                                       id="name"
                                       class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name', $role->name) }}"
                                       required
                                       autocomplete="off">
                                @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="label" class="form-label">نام قابل مشاهده (به فارسی) <span class="text-danger">*</span></label>
                                <input type="text"
                                       name="label"
                                       id="label"
                                       class="form-control @error('label') is-invalid @enderror"
                                       value="{{ old('label', $role->label) }}"
                                       required
                                       autocomplete="off">
                                @error('label')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        @if ($role->name !== $superAdminName)
                            <div class="form-group mt-4">
                                <label class="form-label">
                                    <i class="feather feather-shield"></i> دسترسی‌ها
                                </label>
                                @foreach($permissions->chunk(4) as $chunk)
                                    <div class="row mb-2">
                                        @foreach($chunk as $permission)
                                            <div class="col-md-3">
                                                <label class="selectgroup-item">
                                                    <input type="checkbox"
                                                           name="permissions[]"
                                                           value="{{ $permission->name }}"
                                                           class="selectgroup-input"
                                                        {{ in_array($permission->name, $rolePermissions) ? 'checked' : '' }}>
                                                    <span class="selectgroup-button" style="border-radius: 20px;">{{ $permission->label ?? $permission->name }}</span>
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="alert alert-info mt-4">
                                <i class="feather feather-info"></i>
                                نقش سوپر ادمین دارای تمام دسترسی‌ها است و قابل ویرایش نیست.
                            </div>
                        @endif

                        <div class="card-footer text-left mt-4">
                            <a href="{{ route('roles.index') }}" class="btn btn-secondary">
                                <i class="feather feather-x"></i> انصراف
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="feather feather-save"></i> ذخیره تغییرات
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- End Row -->
@endsection

@push('styles')
    <style>
        .form-check-input:checked {
            background-color: #467fcf;
            border-color: #467fcf;
        }
        .form-check-label {
            cursor: pointer;
            user-select: none;
        }
    </style>
@endpush
