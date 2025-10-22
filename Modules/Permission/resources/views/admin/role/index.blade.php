@extends('core::layouts.master')

@section('title', 'مدیریت نقش‌ها و مجوزها')

@section('breadcrumb')
    <li class="breadcrumb-item active">مدیریت نقش‌ها و مجوزها</li>
@endsection

@section('content')
    <!-- Page header -->
    <div class="page-header d-lg-flex d-block">
        <div class="page-leftheader">
            <h4 class="page-title">مدیریت نقش‌ها و مجوزها</h4>
        </div>
        <div class="page-rightheader mr-md-auto">
            <div class="btn-list">
                <a href="{{ route('roles.create') }}" class="btn btn-primary">
                    <i class="feather feather-plus"></i> ایجاد نقش جدید
                </a>
            </div>
        </div>
    </div>
    <!-- End Page header -->

    <!-- Row -->
    <div class="row">
        <div class="col-md-12 col-lg-12">
            <div class="card">
                <div class="card-header border-bottom-0">
                    <h3 class="card-title">لیست نقش‌ها</h3>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover card-table table-vcenter text-nowrap mb-0">
                            <thead style="text-align: center">
                            <tr>
                                <th>ردیف</th>
                                <th>نام</th>
                                <th>نام قابل مشاهده</th>
                                <th>تاریخ ثبت</th>
                                <th class="text-center">عملیات</th>
                            </tr>
                            </thead>
                            <tbody style="text-align: center">
                            @forelse($roles as $role)
                                <tr>
                                    <th scope="row">{{ $loop->iteration }}</th>
                                    <td>{{ $role->name }}</td>
                                    <td>{{ $role->label }}</td>
                                    <td>{{ verta($role->created_at)->format('Y/m/d') }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('roles.edit', $role) }}"
                                           class="btn btn-sm btn-warning"
                                           title="ویرایش"
                                           data-toggle="tooltip"
                                           data-placement="top"
                                           style="border-radius: 5px; margin-left: 0.5rem;">
                                            <i class="feather feather-edit"></i>
                                        </a>
                                        <button class="btn btn-sm btn-danger"
                                                onclick="confirmDelete('delete-{{ $role->id }}')"
                                                title="حذف"
                                                data-toggle="tooltip"
                                                data-placement="top"
                                                style="border-radius: 5px;"
                                                @if($role->name === $superAdminName) disabled @endif>
                                            <i class="feather feather-trash-2"></i>
                                        </button>
                                        <form action="{{ route('roles.destroy', $role) }}"
                                              method="POST"
                                              id="delete-{{ $role->id }}"
                                              style="display: none;">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">
                                        <div class="py-4">
                                            <i class="feather feather-inbox fs-40 text-muted"></i>
                                            <p class="mt-2 text-muted">هیچ نقشی یافت نشد</p>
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

@push('scripts')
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

        // Initialize tooltips
        $(document).ready(function(){
            $('[data-toggle="tooltip"]').tooltip();
        });
    </script>
@endpush
