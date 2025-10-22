<div class="modal fade" id="uploadModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="feather feather-upload mr-2"></i>آپلود فایل
                </h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <form action="{{ route('files.upload') }}" method="POST" enctype="multipart/form-data" id="uploadForm">
                @csrf
                <div class="modal-body">
                    <div class="dropify-wrapper mb-4">
                        <input type="file" name="files[]" id="dropify" multiple data-max-file-size="2G" data-allowed-file-extensions="jpg jpeg png gif mp4 avi mov mp3 wav pdf zip rar">
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>پوشه مقصد</label>
                                <select name="folder_id" class="form-control">
                                    <option value="">ریشه</option>
                                    @foreach($folders as $folder)
                                        <option value="{{ $folder->id }}">{{ $folder->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>مجوز دسترسی</label>
                                <select name="visibility" class="form-control">
                                    <option value="private">خصوصی</option>
                                    <option value="public">عمومی</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">انصراف</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="feather feather-upload mr-2"></i>شروع آپلود
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
