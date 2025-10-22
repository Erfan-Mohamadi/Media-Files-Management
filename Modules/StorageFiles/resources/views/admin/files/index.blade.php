@extends('core::layouts.master')

@section('title', 'مدیریت فایل‌ها')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">خانه</a></li>
    <li class="breadcrumb-item active">مدیریت فایل‌ها</li>
@endsection

@section('content')
    {{-- Page Header --}}
    <div class="page-header d-lg-flex d-block">
        <div class="page-leftheader">
            <h4 class="page-title">
                <i class="feather feather-folder mr-2"></i>
                مدیریت فایل‌ها
                <span class="badge badge-primary ml-2">{{ $files->total() }} فایل</span>
            </h4>
        </div>
        <div class="page-rightheader mr-md-auto">
            <div class="btn-list">
                <button class="btn btn-primary" data-toggle="modal" data-target="#uploadModal">
                    <i class="feather feather-upload mr-1"></i> آپلود فایل
                </button>
                <a href="#" class="btn btn-outline-danger">
                    <i class="feather feather-trash-2 mr-1"></i> سطل زباله
                </a>
            </div>
        </div>
    </div>

    {{-- Filters --}}
    <div class="card mb-4">
        <div class="card-body border-bottom">
            <form action="{{ route('admin.storagefiles.index') }}" method="GET" class="mb-0">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">نام فایل</label>
                        <input type="text" name="name" class="form-control" placeholder="جستجوی فایل..."
                               value="{{ request('name') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">نوع فایل</label>
                        <select name="type" class="form-control">
                            <option value="">همه انواع</option>
                            <option value="image" {{ request('type') == 'image' ? 'selected' : '' }}>تصاویر</option>
                            <option value="video" {{ request('type') == 'video' ? 'selected' : '' }}>ویدئوها</option>
                            <option value="audio" {{ request('type') == 'audio' ? 'selected' : '' }}>موسیقی</option>
                            <option value="application" {{ request('type') == 'application' ? 'selected' : '' }}>اسناد</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">تاریخ آپلود</label>
                        <input type="text" name="date" class="form-control persian-datepicker"
                               value="{{ request('date') }}" placeholder="انتخاب تاریخ">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">حداقل حجم</label>
                        <input type="number" name="min_size" class="form-control" placeholder="MB"
                               value="{{ request('min_size') }}">
                    </div>
                    <div class="col-md-1 align-self-end">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="feather feather-search"></i> جستجو
                        </button>
                    </div>
                    @if(request()->hasAny(['name', 'type', 'date', 'min_size']))
                        <div class="col-md-1 align-self-end">
                            <a href="{{ route('admin.storagefiles.index') }}" class="btn btn-secondary w-100">
                                <i class="feather feather-x"></i> پاک‌سازی
                            </a>
                        </div>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- Upload Dropzone --}}
    <div class="upload-zone mb-4 p-5 border border-dashed rounded-lg text-center bg-light"
         x-data="{ dragging: false }"
         x-on:drop="dragging = false"
         x-on:dragenter.prevent="dragging = true"
         x-on:dragover.prevent="dragging = true"
         x-on:dragleave.prevent="dragging = false"
         :class="{ 'border-primary bg-primary bg-opacity-10': dragging }">
        <i class="feather feather-upload-cloud fs-60 text-muted mb-3" :class="{ 'text-primary': dragging }"></i>
        <h5 class="mb-2">فایل‌ها را اینجا بکشید یا کلیک کنید</h5>
        <p class="text-muted mb-4">پشتیبانی از آپلود همزمان چندین فایل</p>
        <input type="file" multiple class="d-none" id="fileDrop" accept="*">
        <label for="fileDrop" class="btn btn-primary px-4">
            <i class="feather feather-folder-plus mr-2"></i>انتخاب فایل‌ها
        </label>
    </div>

    {{-- Storage Stats --}}
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body text-center">
                    <i class="feather feather-hard-drive fs-40 mb-2 opacity-75"></i>
                    <h3>{{ number_format($storageUsed / 1024 / 1024, 1) }} GB</h3>
                    <small>استفاده شده</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <i class="feather feather-folder fs-40 mb-2 opacity-75"></i>
                    <h3>{{ $foldersCount }}</h3>
                    <small>پوشه‌ها</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body text-center">
                    <i class="feather feather-file fs-40 mb-2 opacity-75"></i>
                    <h3>{{ $files->total() }}</h3>
                    <small>فایل‌ها</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body text-center">
                    <i class="feather feather-share-2 fs-40 mb-2 opacity-75"></i>
                    <h3>{{ $sharesCount }}</h3>
                    <small>لینک‌های اشتراک</small>
                </div>
            </div>
        </div>
    </div>

    {{-- Files Grid --}}
    <div class="card">
        <div class="card-header border-bottom-0">
            <h3 class="card-title mb-0">
                <i class="feather feather-file-text mr-2"></i>
                لیست فایل‌ها
            </h3>
        </div>
        <div class="card-body p-0">
            @if($files->count())
                <div class="files-grid">
                    <div class="row g-3 px-4 py-4">
                        @foreach($files as $file)
                            @include('storagefiles::admin.files.partials.file-card', ['file' => $file])
                        @endforeach
                    </div>
                </div>
                <div class="card-footer">
                    {{ $files->appends(request()->query())->links() }}
                </div>
            @else
                <div class="text-center py-8">
                    <i class="feather feather-folder-plus fs-80 text-muted mb-4"></i>
                    <h4 class="text-muted mb-2">هیچ فایلی یافت نشد</h4>
                    <p class="text-muted">فایل‌های خود را آپلود کنید</p>
                    <button class="btn btn-primary mt-3" data-toggle="modal" data-target="#uploadModal">
                        <i class="feather feather-upload mr-2"></i>شروع آپلود
                    </button>
                </div>
            @endif
        </div>
    </div>

    @include('storagefiles::admin.files.partials.upload-modal')
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            $('#fileDrop').on('change', function(e) {
                uploadFiles(e);
            });
        });

        function uploadFiles(event) {
            const files = event.target?.files || event.dataTransfer.files;
            console.log('Uploading files:', files);
        }
    </script>
@endpush
