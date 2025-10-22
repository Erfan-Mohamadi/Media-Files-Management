@extends('core::layouts.master')

@section('title', 'مدیریت ادمین‌ها')

@section('breadcrumb')
    <li class="breadcrumb-item active">مدیریت ادمین‌ها</li>
@endsection

@section('content')
    <!-- Page header -->
    <div class="page-header d-lg-flex d-block">
        <div class="page-leftheader">
            <h4 class="page-title">مدیریت ادمین‌ها</h4>
        </div>
        <div class="page-rightheader mr-md-auto">
            <div class="btn-list">
                <a href="{{ route('admin.create') }}" class="btn btn-primary">
                    <i class="feather feather-plus"></i> ایجاد ادمین جدید
                </a>
            </div>
        </div>
    </div>
    <!-- End Page header -->

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body border-bottom">
            <form action="{{ route('admin.index') }}" method="GET" class="mb-0">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label for="search" class="form-label">نام یا شماره موبایل</label>
                        <input type="text" name="search" id="search" class="form-control"
                               placeholder="جستجو..." value="{{ request('search') }}" autocomplete="off">
                    </div>

                    <div class="col-md-3">
                        <label for="role_id" class="form-label">نقش</label>
                        <select name="role_id" id="role_id" class="form-control">
                            <option value="">-- همه نقش‌ها --</option>
                            @foreach(\Modules\Permission\Models\Role::cachedRoles() as $role)
                                <option value="{{ $role->id }}" {{ request('role_id') == $role->id ? 'selected' : '' }}>
                                    {{ $role->label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label for="status" class="form-label">وضعیت</label>
                        <select name="status" id="status" class="form-control">
                            <option value="">-- همه --</option>
                            <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>فعال</option>
                            <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>غیرفعال</option>
                        </select>
                    </div>

                    <div class="col-md-1 align-self-end">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="feather feather-search"></i> جست‌وجو
                        </button>
                    </div>

                    @if(request()->hasAny(['search', 'role_id', 'status']))
                        <div class="col-md-1 align-self-end">
                            <a href="{{ route('admin.index') }}" class="btn btn-secondary w-100">
                                <i class="feather feather-x"></i> پاک‌سازی
                            </a>
                        </div>
                    @endif
                </div>
            </form>
        </div>
    </div>
    <!-- End Filters -->


    <!-- Row -->
    <div class="row">
        <div class="col-md-12 col-lg-12">
            <div class="card">
                <div class="card-header border-bottom-0">
                    <h3 class="card-title">لیست ادمین‌ها</h3>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover card-table table-vcenter text-nowrap mb-0">
                            <thead style="text-align: center">
                            <tr>
                                <th>ردیف</th>
                                <th>نام</th>
                                <th>شماره موبایل</th>
                                <th>نقش</th>
                                <th>وضعیت</th>
                                <th>آخرین ورود</th>
                                <th>تاریخ ثبت</th>
                                <th class="text-center">عملیات</th>
                            </tr>
                            </thead>
                            <tbody style="text-align: center">
                            @forelse($admins as $admin)
                                <tr>
                                    <th scope="row">{{ $loop->iteration }}</th>
                                    <td>{{ $admin->name }}</td>
                                    <td>{{ $admin->mobile }}</td>
                                    <td>{{ $admin->role?->label ?? '---' }}</td>
                                    <td>
                                        <span class="badge bg-{{ $admin->status ? 'success' : 'danger' }}">
                                            {{ $admin->status ? 'فعال' : 'غیرفعال' }}
                                        </span>
                                    </td>
                                    <td>{{ $admin->formatted_last_login_date }}</td>
                                    <td>{{ verta($admin->created_at)->format('Y/m/d') }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('admin.edit', $admin) }}"
                                           class="btn btn-sm btn-warning"
                                           title="ویرایش"
                                           data-toggle="tooltip"
                                           data-placement="top"
                                           style="border-radius: 5px; margin-left: 0.5rem;">
                                            <i class="feather feather-edit"></i>
                                        </a>
                                        @if($admin->role?->name !== \Modules\Permission\Models\Role::SUPER_ADMIN)
                                            <button class="btn btn-sm btn-danger"
                                                    onclick="confirmDelete('delete-{{ $admin->id }}')"
                                                    title="حذف"
                                                    data-toggle="tooltip"
                                                    data-placement="top"
                                                    style="border-radius: 5px;">
                                                <i class="feather feather-trash-2"></i>
                                            </button>
                                            <form action="{{ route('admin.destroy', $admin) }}"
                                                  method="POST"
                                                  id="delete-{{ $admin->id }}"
                                                  style="display: none;">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center">
                                        <div class="py-4">
                                            <i class="feather feather-inbox fs-40 text-muted"></i>
                                            <p class="mt-2 text-muted">هیچ ادمینی یافت نشد</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Row -->
@endsection

@section('scripts')
    <script>
        function confirmDelete(formId) {
            Swal.fire({
                title: 'آیا مطمئن هستید؟',
                text: "این عمل قابل بازگشت نیست!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'بله، حذف شود',
                cancelButtonText: 'انصراف'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(formId).submit();
                }
            })
        }

        $(document).ready(function(){
            $('[data-toggle="tooltip"]').tooltip();
        });
    </script>
@endsection
