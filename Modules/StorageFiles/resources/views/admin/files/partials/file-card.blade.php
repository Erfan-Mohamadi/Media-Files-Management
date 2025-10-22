<div class="col-xl-2 col-lg-3 col-md-4 col-sm-6">
    <div class="card file-card h-100 border-0 shadow-sm position-relative" data-file-id="{{ $file->id }}">
        {{-- Checkbox --}}
        <label class="custom-control custom-checkbox position-absolute p-2 top-0 start-0 z-3">
            <input type="checkbox" class="custom-control-input file-checkbox" value="{{ $file->id }}">
            <span class="custom-control-label rounded-circle bg-white shadow-sm"></span>
        </label>

        {{-- Actions --}}
        <div class="position-absolute top-0 end-0 p-2 z-3 dropdown">
            <a href="#" class="text-muted" data-toggle="dropdown">
                <i class="feather feather-more-vertical fs-20"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-right">
                <a class="dropdown-item" href="{{ route('storagefiles.preview', $file) }}" target="_blank">
                    <i class="feather feather-eye mr-2"></i>مشاهده
                </a>
                <a class="dropdown-item" href="{{ route('storagefiles.download', $file) }}" target="_blank">
                    <i class="feather feather-download mr-2"></i>دانلود
                </a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item text-danger" onclick="confirmDelete({{ $file->id }})">
                    <i class="feather feather-trash-2 mr-2"></i>حذف
                </a>
            </div>
        </div>

        {{-- Preview --}}
        <div class="card-body p-4 text-center">
            @if($file->is_image)
                <img src="{{ $file->thumbnail_url }}"
                     class="rounded-lg img-fluid"
                     style="height: 140px; width: 100%; object-fit: cover;"
                     alt="{{ $file->name }}">
            @elseif($file->is_folder)
                <div class="bg-primary bg-opacity-10 rounded-lg d-flex align-items-center justify-content-center" style="height: 140px;">
                    <i class="feather feather-folder fs-50 text-primary"></i>
                </div>
            @elseif($file->is_video)
                <video class="rounded-lg" style="height: 140px; width: 100%; object-fit: cover;" muted>
                    <source src="{{ $file->url }}" type="video/mp4">
                </video>
            @else
                <div class="bg-light rounded-lg d-flex align-items-center justify-content-center" style="height: 140px;">
                    @if($file->is_audio)
                        <i class="feather feather-music fs-50 text-success"></i>
                    @elseif($file->is_pdf)
                        <i class="feather feather-file-text fs-50 text-danger"></i>
                    @else
                        <i class="feather feather-file fs-50 text-secondary"></i>
                    @endif
                </div>
            @endif
        </div>

        {{-- Info --}}
        <div class="card-footer p-3 pt-2 border-0 bg-transparent">
            <h6 class="mb-1 text-truncate" title="{{ $file->name }}">{{ $file->name }}</h6>
            <div class="d-flex justify-content-between align-items-center text-muted small">
                <span>{{ $file->formatted_size }}</span>
                <span>{{ \Morilog\Jalali\Jalalian::forge($file->created_at)->ago() }}</span>
            </div>
        </div>
    </div>

    <form action="{{ route('storagefiles.destroy', $file) }}" method="POST" style="display: none;" id="delete-form-{{ $file->id }}">
        @csrf @method('DELETE')
    </form>
</div>

<script>
    function confirmDelete(id) {
        Swal.fire({
            title: 'حذف فایل؟',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'حذف'
        }).then(result => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }
</script>
