<div class="modal fade" id="uploadModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="feather feather-upload mr-2"></i>آپلود فایل‌های جدید
                </h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form action="{{ route('storagefiles.upload') }}" method="POST" enctype="multipart/form-data" id="uploadForm">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">انتخاب فایل‌ها</label>
                        <input type="file" name="files[]" multiple class="form-control" required
                               accept="image/*,video/*,audio/*,.pdf,.doc,.docx,.xls,.xlsx,.zip,.rar">
                        <small class="form-text text-muted">
                            <strong>فرمت‌های مجاز:</strong> JPG, PNG, WebP, MP4, MP3, PDF, ZIP, RAR (حداکثر 50MB هر فایل)
                        </small>
                    </div>
                    <input type="hidden" name="folder_id" value="{{ request('folder') }}">
                    <div class="progress mt-3 d-none" id="uploadProgress">
                        <div class="progress-bar" role="progressbar" style="width: 0%"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">انصراف</button>
                    <button type="submit" class="btn btn-primary" id="uploadBtn">
                        <i class="feather feather-upload mr-1"></i>شروع آپلود
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
