@extends('core::layouts.master')

@section('title', 'مدیریت فایل‌ها')

@section('content')
    <div class="page-main">
        <div class="main-content app-content">
            <div class="side-app">
                <div class="page-header d-lg-flex">
                    <div class="page-leftheader">
                        <h4 class="page-title">
                            <i class="feather feather-folder mr-2"></i>مدیریت فایل‌ها
                            <span class="badge badge-primary ml-2">{{ $files->total() }} فایل</span>
                        </h4>
                    </div>
                    <div class="page-rightheader">
                        <div class="btn-list">
                            <button class="btn btn-primary" data-toggle="modal" data-target="#uploadModal">
                                <i class="feather feather-upload mr-1"></i>آپلود
                            </button>
                            <button class="btn btn-success" data-toggle="modal" data-target="#createFolderModal">
                                <i class="feather feather-folder-plus mr-1"></i>پوشه جدید
                            </button>
                        </div>
                    </div>
                </div>

                <div class="container-fluid">
                    {{-- Stats --}}
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card bg-primary text-white h-100">
                                <div class="card-body text-center">
                                    <i class="feather feather-hard-drive fs-40 mb-2"></i>
                                    <h3>{{ number_format($storageUsed / 1024 / 1024, 1) }} MB</h3>
                                    <small>استفاده شده</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-success text-white h-100">
                                <div class="card-body text-center">
                                    <i class="feather feather-folder fs-40 mb-2"></i>
                                    <h3>{{ $foldersCount }}</h3>
                                    <small>پوشه‌ها</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-info text-white h-100">
                                <div class="card-body text-center">
                                    <i class="feather feather-file fs-40 mb-2"></i>
                                    <h3>{{ $filesCount }}</h3>
                                    <small>فایل‌ها</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-warning text-white h-100">
                                <div class="card-body text-center">
                                    <i class="feather feather-alert-circle fs-40 mb-2"></i>
                                    <h3>✨</h3>
                                    <small>Media Library</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Files Grid --}}
                    <div class="card">
                        <div class="card-body p-0">
                            @if($files->count())
                                <div class="row g-3 p-4" id="filesGrid">
                                    @foreach($files as $file)
                                        @include('storagefiles::admin.files.partials.file-card')
                                    @endforeach
                                </div>
                                <div class="card-footer">
                                    {{ $files->appends(request()->query())->links() }}
                                </div>
                            @else
                                <div class="text-center py-12">
                                    <i class="feather feather-folder-plus fs-100 text-muted mb-4"></i>
                                    <h4 class="text-muted">هیچ فایلی نیست</h4>
                                    <button class="btn btn-primary btn-lg" data-toggle="modal" data-target="#uploadModal">
                                        <i class="feather feather-upload mr-2"></i>اولین فایل را آپلود کنید
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modals --}}
    @include('storagefiles::admin.files.partials.upload-modal')
    @include('storagefiles::admin.files.partials.create-folder-modal')
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            let selectedFiles = [];

            $(document).on('change', '.file-checkbox', function() {
                selectedFiles = $('.file-checkbox:checked').map(function() {
                    return $(this).val();
                }).get();
            });

            $(document).on('click', '#bulkDelete', function() {
                if (selectedFiles.length === 0) return;

                Swal.fire({
                    title: 'حذف فایل‌ها',
                    text: `${selectedFiles.length} فایل حذف می‌شود`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'حذف'
                }).then(result => {
                    if (result.isConfirmed) {
                        $.post('{{ route("storagefiles.bulk-delete") }}', {ids: selectedFiles})
                            .then(() => location.reload());
                    }
                });
            });
        });
    </script>
@endpush
