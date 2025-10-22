<div class="col-xl-2 col-lg-3 col-md-4 col-sm-6">
    <div class="card file-card h-100 border-0 shadow-sm">
        <div class="position-relative">
            <div class="position-absolute top-0 start-0 p-2">
                <span class="badge badge-danger">حذف شده</span>
            </div>

            <div class="position-absolute top-0 end-0 p-2 dropdown">
                <a href="#" class="text-muted" data-toggle="dropdown">
                    <i class="feather feather-more-vertical fs-20"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-right shadow border-0">
                    <a class="dropdown-item text-success" onclick="confirmRestore({{ $file->id }})">
                        <i class="feather feather-rotate-ccw mr-2"></i>بازیابی
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item text-danger" onclick="confirmForceDelete({{ $file->id }})">
                        <i class="feather feather-x-circle mr-2"></i>حذف دائم
                    </a>
                </div>
            </div>
            <a href="{{ route('admin.storagefiles.trash') }}" class="btn btn-outline-danger">
                <i class="feather feather-trash-2 mr-1"></i> سطل زباله
                @if(isset($trashedCount) && $trashedCount > 0)
                    <span class="badge badge-danger ml-1">{{ $trashedCount }}</span>
                @endif
            </a>
            <div class="card-body p-4 text-center opacity-75">
                @if($file->is_image)
                    <img src="{{ Storage::url($file->path) }}"
                         class="rounded-lg" style="height: 120px; width: 100%; object-fit: cover;">
                @elseif($file->is_folder)
                    <div class="bg-primary bg-opacity-10 rounded-lg d-flex align-items-center justify-content-center"
                         style="height: 120px;">
                        <i class="feather feather-folder fs-50 text-primary"></i>
                    </div>
                @else
                    <div class="bg-light rounded-lg d-flex align-items-center justify-content-center"
                         style="height: 120px;">
                        @if($file->is_video)
                            <i class="feather feather-video fs-50 text-info"></i>
                        @elseif($file->is_audio)
                            <i class="feather feather-music fs-50 text-success"></i>
                        @elseif($file->is_pdf)
                            <i class="feather feather-file-text fs-50 text-danger"></i>
                        @else
                            <i class="feather feather-file fs-50 text-secondary"></i>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <div class="card-footer p-3 pt-2 border-0 bg-transparent">
            <h6 class="file-name mb-1 text-truncate" title="{{ $file->name }}">
                {{ $file->name }}
            </h6>
            <div class="d-flex justify-content-between align-items-center text-muted small">
                <span>{{ $file->formatted_size }}</span>
                <span>{{ \Morilog\Jalali\Jalalian::forge($file->deleted_at)->ago() }}</span>
            </div>
        </div>
    </div>
</div>

{{-- Restore Form --}}
<form action="{{ route('admin.storagefiles.restore', $file->id) }}" method="POST"
      id="restore-form-{{ $file->id }}" style="display: none;">
    @csrf
</form>

{{-- Force Delete Form --}}
<form action="{{ route('admin.storagefiles.force-delete', $file->id) }}" method="POST"
      id="force-delete-form-{{ $file->id }}" style="display: none;">
    @csrf @method('DELETE')
</form>

<script>
    function confirmRestore(id) {
        Swal.fire({
            title: 'بازیابی فایل',
            text: "این فایل به لیست فایل‌های شما بازگردانده می‌شود",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'بله، بازیابی شود',
            cancelButtonText: 'انصراف'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('restore-form-' + id).submit();
            }
        });
    }

    function confirmForceDelete(id) {
        Swal.fire({
            title: 'آیا مطمئن هستید؟',
            text: "این فایل به طور دائم حذف خواهد شد و قابل بازگشت نیست!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'بله، حذف دائم شود',
            cancelButtonText: 'انصراف'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('force-delete-form-' + id).submit();
            }
        });
    }
</script>
