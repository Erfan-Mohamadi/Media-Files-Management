@extends('core::layouts.master')

@section('title', 'ویرایش تنظیمات - ' . $group)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.settings.index') }}">لیست تنظیمات</a></li>
    <li class="breadcrumb-item active">ویرایش تنظیمات</li>
@endsection

@section('content')
    <!-- Action Buttons Row -->
    <div class="row mb-3">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div class="mb-2">
                    <a href="{{ route('admin.settings.index') }}" class="btn btn-secondary">
                        <i class="fe fe-arrow-right"></i>
                        بازگشت
                    </a>
                </div>
                <div class="d-flex gap-2 mb-2">
                    <!-- Delete Key Button -->
                    <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#delete-setting">
                        <i class="fa fa-trash"></i>
                        حذف کلید
                    </button>

                    <!-- Create Key Button -->
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#create-setting">
                        <i class="fa fa-plus"></i>
                        ثبت کلید جدید
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Settings Cards Row -->
    <div class="row">
        <div class="col-xl-12 col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">ویرایش تنظیمات - {{ $group }}</h4>
                </div>
                <div class="card-body">

                    <form action="{{ route('admin.settings.update') }}" class="save" method="post"
                          enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')

                        <div class="row">
                            @foreach($settingTypes as $type => $settings)
                                @if($type == \Modules\Setting\Models\Setting::TYPE_TEXT or $type == \Modules\Setting\Models\Setting::TYPE_NUMBER)
                                    @foreach($settings as $setting)
                                        <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                            <div class="form-group">
                                                <label for="{{ $setting->name }}">{{ $setting->label }}</label>
                                                <input type="{{ $type }}" name="{{ $setting->name }}"
                                                       id="{{ $setting->name }}" @if($type == 'number') min="0"
                                                       @endif value="{{ $setting->value }}" class="form-control">
                                            </div>
                                        </div>
                                    @endforeach
                                @endif

                                @if($type == \Modules\Setting\Models\Setting::TYPE_IMAGE || $type == \Modules\Setting\Models\Setting::TYPE_VIDEO)
                                    @foreach($settings as $setting)
                                        <div class="col-xl-6 col-lg-6 col-md-12">
                                            <div class="card">
                                                <div class="card-body">
                                                    <div class="form-group">
                                                        <label for="{{ $setting->name }}">{{ $setting->label }}</label>
                                                        <input type="file" name="{{ $setting->name }}" id="{{ $setting->name }}"
                                                               class="form-control">
                                                    </div>
                                                    @if($setting->value)
                                                        <div class="mt-3">
                                                            <button type="button" class="btn btn-danger btn-sm mb-2"
                                                                    onclick="confirmDelete('delete-{{ $setting->id }}')">
                                                                <i class="fa fa-times"></i>
                                                                حذف فایل
                                                            </button>
                                                            <br>
                                                            @if($type == \Modules\Setting\Models\Setting::TYPE_IMAGE)
                                                                <figure class="figure">
                                                                    <img src="{{ $setting->file['url'] }}" class="img-thumbnail"
                                                                         width="150" alt="{{ $setting->label }}">
                                                                    <figcaption class="figure-caption">{{ $setting->label }}</figcaption>
                                                                </figure>
                                                            @elseif($type == \Modules\Setting\Models\Setting::TYPE_VIDEO)
                                                                <video width="320" height="240" controls>
                                                                    <source src="{{ $setting->file['url'] }}" type="video/mp4">
                                                                    Your browser does not support the video tag.
                                                                </video>
                                                            @endif
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @endif

                                @if($type == \Modules\Setting\Models\Setting::TYPE_TEXTAREA)
                                    @foreach($settings as $setting)
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label for="{{ $setting->name }}">{{ $setting->label }}</label>
                                                <textarea
                                                    class="form-control ckeditor"
                                                    name="{{ $setting->name }}"
                                                    id="{{ $setting->name }}">{!! $setting->value !!}</textarea>
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
                            @endforeach
                        </div>

                        <div class="text-center mt-4">
                            <button type="submit" class="btn btn-warning btn-lg">
                                <i class="fe fe-save"></i>
                                به روزرسانی
                            </button>
                        </div>
                    </form>

                    @foreach($settingTypes as $type => $settings)
                        @if($type == \Modules\Setting\Models\Setting::TYPE_IMAGE)
                            @foreach($settings as $setting)
                                <form action="{{ route('admin.settings.deleteFile', [$setting->id]) }}"
                                      id="delete-{{ $setting->id }}" method="post" style="display: none">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            @endforeach
                        @endif
                    @endforeach

                </div>
            </div>
        </div>
    </div>

    <!-- Delete Setting Modal -->
    <div class="modal fade" id="delete-setting" tabindex="-1" role="dialog" aria-labelledby="deleteSettingLabel"
         aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteSettingLabel">حذف کلید</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('admin.settings.destroy') }}" class="save" method="post">
                        @csrf
                        @method('DELETE')

                        <div class="form-group">
                            <label for="name" class="control-label">نام کلید <span class="text-danger">&starf;</span></label>
                            <input type="text" class="form-control" name="name" id="name"
                                   placeholder="نام کلید را به انگلیسی اینجا وارد کنید" value="{{ old('name') }}" required>
                        </div>

                        <div class="text-center">
                            <button class="btn btn-danger" type="submit">
                                <i class="fa fa-trash"></i>
                                حذف
                            </button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">بستن</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Create Setting Modal -->
    <div class="modal fade" id="create-setting" tabindex="-1" role="dialog" aria-labelledby="createSettingLabel"
         aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createSettingLabel">ثبت کلید جدید</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('admin.settings.store', $group) }}" class="save" method="post">
                        @csrf

                        <div class="form-group">
                            <label for="create-name" class="control-label">نام کلید <span class="text-danger">&starf;</span></label>
                            <input type="text" class="form-control" name="name" id="create-name"
                                   placeholder="نام کلید را به انگلیسی اینجا وارد کنید" value="{{ old('name') }}" required>
                        </div>

                        <div class="form-group">
                            <label for="label" class="control-label">نام قابل خواندن <span class="text-danger">&starf;</span></label>
                            <input type="text" class="form-control" name="label" id="label"
                                   placeholder="نام قابل خواندن را به فارسی اینجا وارد کنید" value="{{ old('label') }}" required>
                        </div>

                        <div class="form-group">
                            <label for="type" class="control-label">نوع کلید <span class="text-danger">&starf;</span></label>
                            <select class="form-control" name="type" id="type" required>
                                <option value="" class="text-muted">-- نوع کلید مورد نظر را انتخاب کنید --</option>
                                @foreach($types as $key => $value)
                                    <option value="{{ $key }}" @selected($key == old('type'))>{{ $value }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="text-center">
                            <button class="btn btn-primary" type="submit">
                                <i class="fa fa-save"></i>
                                ثبت و ذخیره
                            </button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">بستن</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(function (e) {
            $('.summernote').summernote({
                placeholder: 'لطفا متن مورد نظر را در این قسمت بنویسید',
                tabsize: 3,
                height: 300
            });
        });
    </script>
@endsection
