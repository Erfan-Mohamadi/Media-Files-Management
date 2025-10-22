@extends('core::layouts.master')

@section('title', 'ایجاد ادمین جدید')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.index') }}">مدیریت ادمین‌ها</a></li>
    <li class="breadcrumb-item active">ایجاد ادمین جدید</li>
@endsection

@section('content')
    <!-- Page header -->
    <div class="page-header d-lg-flex d-block">
        <div class="page-leftheader">
            <h4 class="page-title">ایجاد ادمین جدید</h4>
        </div>
        <div class="page-rightheader mr-md-auto">
            <div class="btn-list">
                <a href="{{ route('admin.index') }}" class="btn btn-secondary">
                    <i class="feather feather-arrow-right"></i> بازگشت به لیست
                </a>
            </div>
        </div>
    </div>
    <!-- End Page header -->

    <!-- Row -->
    <div class="row">
        <div class="col-md-12 col-lg-8 col-xl-6 mx-auto">
            <div class="card">
                <div class="card-header border-bottom-0">
                    <h3 class="card-title">اطلاعات ادمین</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label">نام و نام خانوادگی<span class="text-danger">*</span></label>
                            <input type="text"
                                   id="name"
                                   name="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name') }}"
                                   required>
                            @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="mobile" class="form-label">شماره موبایل <span class="text-danger">*</span></label>
                            <input type="text"
                                   id="mobile"
                                   name="mobile"
                                   class="form-control @error('mobile') is-invalid @enderror"
                                   value="{{ old('mobile') }}"
                                   required>
                            @error('mobile')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="role_id" class="form-label">نقش <span class="text-danger">*</span></label>
                            <select name="role_id"
                                    id="role_id"
                                    class="form-control custom-select select2 @error('role_id') is-invalid @enderror"
                                    data-placeholder="انتخاب نقش"
                                    required>
                                <option label="انتخاب نقش"></option>
                                @foreach($roles as $role)
                                    <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>
                                        {{ $role->label }}
                                    </option>
                                @endforeach
                            </select>
                            @error('role_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="status" class="form-label">وضعیت <span class="text-danger">*</span></label>
                            <select name="status"
                                    id="status"
                                    class="form-control custom-select select2 @error('status') is-invalid @enderror"
                                    data-placeholder="انتخاب وضعیت"
                                    required>
                                <option label="انتخاب وضعیت"></option>
                                <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>فعال</option>
                                <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>غیرفعال</option>
                            </select>
                            @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">رمز عبور <span class="text-danger">*</span></label>
                            <input type="password"
                                   id="password"
                                   name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   required
                                   autocomplete="new-password">
                            @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">تکرار رمز عبور <span class="text-danger">*</span></label>
                            <input type="password"
                                   id="password_confirmation"
                                   name="password_confirmation"
                                   class="form-control"
                                   required
                                   autocomplete="new-password">
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="feather feather-check"></i> ایجاد
                            </button>
                            <a href="{{ route('admin.index') }}" class="btn btn-secondary">
                                <i class="feather feather-x"></i> انصراف
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- End Row -->
@endsection
