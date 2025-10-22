@extends('core::layouts.master')

@section('title', 'سطل زباله')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">خانه</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.storagefiles.index') }}">مدیریت فایل‌ها</a></li>
    <li class="breadcrumb-item active">سطل زباله</li>
@endsection

@section('content')
    {{-- Page Header --}}
    <div class="page-header d-lg-flex d-block">
        <div class="page-leftheader">
            <h4 class="page-title">
                <i class="feather feather-trash-2 mr-2"></i>
                سطل زباله
                <span class="badge badge-danger ml-2">{{ $trashedCount }} فایل</span>
            </h4>
        </div>
        <div class="page-rightheader mr-md-auto">
            <div class="btn-list">
                <a href="{{ route('admin.storagefiles.index') }}" class="btn btn-secondary">
                    <i class="feather feather-arrow-right mr-1"></i> بازگشت به فایل‌ها
                </a>
                @if($trashedCount > 0)
                    <button class="btn btn-danger" onclick="confirmEmptyTrash()">
                        <i class="feather feather-trash-2 mr-1"></i> خالی کردن سطل زباله
                    </button>
                @endif
            </div>
        </div>
    </div>

    {{-- Info Alert --}}
    @if($trashedCount > 0)
        <div class="alert alert-warning d-flex align-items-center" role="alert">
            <i class="feather feather-alert-triangle fs-20 mr-2"></i>
            <div>
                فایل‌های حذف شده پس از 30 روز به طور خودکار حذف خواهند شد. برای بازیابی فایل‌ها، روی دکمه بازیابی کلیک کنید.
            </div>
        </div>
    @endif

    {{-- Filters --}}
    @if($trashedCount > 0)
        <div class="card mb-4">
            <div class="card-body border-bottom">
                <form action="{{ route('admin.storagefiles.trash') }}" method="GET" class="mb-0">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">نام فایل</label>
                            <input type="text" name="name" class="form-control" placeholder="جستجوی فایل..."
                                   value="{{ request('name') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">نوع فایل</label>
                            <select name="type" class="form-control">
                                <option value="">همه انواع</option>
                                <option value="image" {{ request('type') == 'image' ? 'selected' : '' }}>تصاویر</option>
                                <option value="video" {{ request('type') == 'video' ? 'selected' : '' }}>ویدئوها</option>
                                <option value="audio" {{ request('type') == 'audio' ? 'selected' : '' }}>موسیقی</option>
                                <option value="application" {{ request('type') == 'application' ? 'selected' : '' }}>اسناد</option>
                            </select>
                        </div>
                        <div class="col-md-2 align-self-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="feather feather-search"></i> جستجو
                            </button>
                        </div>
                        @if(request()->hasAny(['name', 'type']))
                            <div class="col-md-2 align-self-end">
                                <a href="{{ route('admin.storagefiles.trash') }}" class="btn btn-secondary w-100">
                                    <i class="feather feather-x"></i> پاک‌سازی
                                </a>
                            </div>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Files Grid --}}
    <div class="card">
        <div class="card-header border-bottom-0">
            <h3 class="card-title mb-0">
                <i class="feather feather-trash-2 mr-2"></i>
                فایل‌های حذف شده
            </h3>
        </div>
        <div class="card-body p-0">
            @if($files->count())
                <div class="files-grid">
                    <div class="row g-3 px-4 py-4">
                        @foreach($files as $file)
                            @include('storagefiles::admin.files.partials.trash-file-card', ['file' => $file])
                        @endforeach
                    </div>
                </div>
                <div class="card-footer">
                    {{ $files->appends(request()->query())->links() }}
                </div>
            @else
                <div class="text-center py-8">
                    <i class="feather feather-trash-2 fs-80 text-muted mb-4"></i>
                    <h4 class="text-muted mb-2">سطل زباله خالی است</h4>
                    <p class="text-muted">هیچ فایل حذف شده‌ای وجود ندارد</p>
                    <a href="{{ route('admin.storagefiles.index') }}" class="btn btn-primary mt-3">
                        <i class="feather feather-arrow-right mr-2"></i>بازگشت به فایل‌ها
                    </a>
                </div>
            @endif
        </div>
    </div>

    {{-- Empty Trash Form --}}
    <form action="{{ route('admin.storagefiles.trash.empty') }}" method="POST" id="empty-trash-form" style="display: none;">
        @csrf
    </form>
@endsection

@push('scripts')
    <script>
        function confirmEmptyTrash() {
            Swal.fire({
                title: 'آیا مطمئن هستید؟',
                text: "تمام فایل‌های سطل زباله به طور دائم حذف خواهند شد! این عمل قابل بازگشت نیست!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'بله، خالی شود',
                cancelButtonText: 'انصراف'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('empty-trash-form').submit();
                }
            });
        }
    </script>
@endpush
