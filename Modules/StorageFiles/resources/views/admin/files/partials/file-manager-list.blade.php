<div class="files-list-item d-flex align-items-center p-3 border-bottom hover-effect position-relative" data-file-id="{{ $file->id }}">
    {{-- Selection Checkbox --}}
    <label class="custom-control custom-checkbox mb-0 mr-3 flex-shrink-0">
        <input type="checkbox" class="custom-control-input file-checkbox" name="select[]" value="{{ $file->id }}">
        <span class="custom-control-label"></span>
    </label>

    {{-- File Icon & Name --}}
    <div class="flex-grow-1 min-width-0">
        <div class="d-flex align-items-center">
            {{-- Icon --}}
            <div class="file-icon flex-shrink-0 mr-3">
                @if($file->is_image)
                    <img src="{{ $file->url }}"
                         class="rounded shadow-sm"
                         style="width: 48px; height: 48px; object-fit: cover;"
                         onerror="this.onerror=null; this.src='{{ asset('assets/images/file-placeholder.jpg') }}';"
                         alt="{{ $file->name }}">
                @elseif($file->is_folder)
                    <div class="bg-primary bg-opacity-20 rounded d-flex align-items-center justify-content-center shadow-sm"
                         style="width: 48px; height: 48px;">
                        <i class="feather feather-folder fs-24 text-primary"></i>
                    </div>
                @else
                    <div class="bg-light rounded d-flex align-items-center justify-content-center shadow-sm"
                         style="width: 48px; height: 48px;">
                        @if($file->is_video)
                            <i class="feather feather-video fs-24 text-info"></i>
                        @elseif($file->is_audio)
                            <i class="feather feather-music fs-24 text-success"></i>
                        @elseif($file->is_pdf)
                            <i class="feather feather-file-text fs-24 text-danger"></i>
                        @elseif($file->is_document)
                            <i class="feather feather-file-text fs-24 text-warning"></i>
                        @else
                            <i class="feather feather-file fs-24 text-secondary"></i>
                        @endif
                    </div>
                @endif
            </div>

            {{-- Name --}}
            <div class="min-width-0 flex-grow-1">
                <a href="{{ route('admin.storagefiles.preview', $file) }}"
                   class="text-dark font-weight-semibold d-block text-truncate mb-1"
                   title="{{ $file->name }}"
                   style="font-size: 0.95rem; line-height: 1.3;">
                    {{ $file->name }}
                </a>
                <small class="text-muted d-block">{{ $file->formatted_size }}</small>
            </div>
        </div>
    </div>

    {{-- Actions --}}
    <div class="text-right text-nowrap flex-shrink-0 ml-3">
        <div class="btn-group btn-group-sm" role="group">
            <a href="{{ route('admin.storagefiles.preview', $file) }}" class="btn btn-outline-primary" target="_blank" title="مشاهده">
                <i class="feather feather-eye"></i>
            </a>
            <a href="{{ route('admin.storagefiles.download', $file) }}" class="btn btn-outline-success" target="_blank" title="دانلود">
                <i class="feather feather-download"></i>
            </a>
            <div class="btn-group" role="group">
                <button type="button" class="btn btn-outline-secondary dropdown-toggle dropdown-toggle-split" data-toggle="dropdown">
                    <i class="feather feather-more-vertical"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-right">
                    <a class="dropdown-item" onclick="renameFile({{ $file->id }})">
                        <i class="feather feather-edit-2 mr-2"></i>تغییر نام
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item text-danger" onclick="confirmDelete({{ $file->id }})">
                        <i class="feather feather-trash-2 mr-2"></i>حذف
                    </a>
                </div>
            </div>
        </div>

        <div class="text-muted small mt-1" dir="ltr" style="font-size: 0.75rem;">
            {{ \Morilog\Jalali\Jalalian::forge($file->created_at)->format('Y/m/d H:i') }}
        </div>
    </div>
</div>
