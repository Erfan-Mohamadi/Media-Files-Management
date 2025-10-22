<div class="col-xl-2 col-lg-3 col-md-4 col-sm-6">
    <div class="card file-card h-100 border-0 shadow-sm position-relative" data-file-id="{{ $file->id }}">
        {{-- Selection Checkbox --}}
        <label class="custom-control custom-checkbox position-absolute p-2 top-0 start-0 z-3">
            <input type="checkbox" class="custom-control-input file-checkbox" name="select[]" value="{{ $file->id }}">
            <span class="custom-control-label rounded-circle bg-white shadow-sm"></span>
        </label>

        {{-- Action Dropdown --}}
        <div class="position-absolute top-0 end-0 p-2 z-3 dropdown">
            <a href="#" class="text-muted" data-toggle="dropdown">
                <i class="feather feather-more-vertical fs-20"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-right shadow border-0">
                <a class="dropdown-item" href="{{ route('storagefiles.preview', $file) }}" target="_blank">
                    <i class="feather feather-eye mr-2"></i>مشاهده
                </a>
                <a class="dropdown-item" href="{{ route('storagefiles.download', $file) }}" target="_blank">
                    <i class="feather feather-download mr-2"></i>دانلود
                </a>
                @if(!$file->is_folder)
                    <a class="dropdown-item" href="{{ $file->url }}" target="_blank">
                        <i class="feather feather-share-2 mr-2"></i>لینک مستقیم
                    </a>
                @endif
                <div class="dropdown-divider"></div>
                <a class="dropdown-item text-primary" onclick="renameFile({{ $file->id }})">
                    <i class="feather feather-edit-2 mr-2"></i>تغییر نام
                </a>
                <a class="dropdown-item text-warning" href="#">
                    <i class="feather feather-share mr-2"></i>اشتراک‌گذاری
                </a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item text-danger" onclick="confirmDelete({{ $file->id }})">
                    <i class="feather feather-trash-2 mr-2"></i>حذف
                </a>
            </div>
        </div>

        {{-- File Preview --}}
        <div class="card-body p-4 text-center">
            @if($file->is_image)
                <img src="{{ $file->url }}"
                     class="rounded-lg img-fluid preview-image"
                     style="height: 140px; width: 100%; object-fit: cover;"
                     onerror="this.onerror=null; this.src='{{ asset('assets/images/file-placeholder.jpg') }}';"
                     alt="{{ $file->name }}">
            @elseif($file->is_folder)
                <div class="bg-primary bg-opacity-10 rounded-lg d-flex align-items-center justify-content-center h-100"
                     style="min-height: 140px;">
                    <i class="feather feather-folder fs-50 text-primary"></i>
                </div>
            @else
                <div class="bg-light rounded-lg d-flex align-items-center justify-content-center h-100"
                     style="min-height: 140px;">
                    @if($file->is_video)
                        <i class="feather feather-video fs-50 text-info"></i>
                    @elseif($file->is_audio)
                        <i class="feather feather-music fs-50 text-success"></i>
                    @elseif($file->is_pdf)
                        <i class="feather feather-file-text fs-50 text-danger"></i>
                    @elseif($file->is_document)
                        <i class="feather feather-file-text fs-50 text-warning"></i>
                    @else
                        <i class="feather feather-file fs-50 text-secondary"></i>
                    @endif
                </div>
            @endif
        </div>

        {{-- File Info --}}
        <div class="card-footer p-3 pt-2 border-0 bg-transparent">
            <h6 class="file-name mb-1 text-truncate d-block"
                title="{{ $file->name }}"
                style="font-size: 0.9rem; line-height: 1.3;">
                {{ $file->name }}
            </h6>
            <div class="d-flex justify-content-between align-items-center text-muted small">
                <span>{{ $file->formatted_size }}</span>
                <span dir="ltr">{{ \Morilog\Jalali\Jalalian::forge($file->created_at)->ago() }}</span>
            </div>
        </div>
    </div>

    {{-- Delete Form --}}
    <form action="{{ route('storagefiles.destroy', $file) }}" method="POST"
          id="delete-form-{{ $file->id }}" style="display: none;">
        @csrf @method('DELETE')
    </form>
</div>
