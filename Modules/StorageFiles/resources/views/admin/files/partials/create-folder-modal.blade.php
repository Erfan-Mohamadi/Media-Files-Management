<div class="modal fade" id="createFolderModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="feather feather-folder-plus mr-2"></i>ایجاد پوشه جدید
                </h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form action="{{ route('storagefiles.create-folder') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">نام پوشه</label>
                        <input type="text" name="name" class="form-control" required
                               placeholder="نام پوشه را وارد کنید..." maxlength="255">
                        <small class="text-muted">حداکثر 255 کاراکتر</small>
                    </div>
                    <input type="hidden" name="parent_id" value="{{ request('folder') }}">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">انصراف</button>
                    <button type="submit" class="btn btn-success">
                        <i class="feather feather-folder-plus mr-1"></i>ایجاد پوشه
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
