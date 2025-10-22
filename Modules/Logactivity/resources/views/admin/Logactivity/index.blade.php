@extends('core::layouts.master')

@section('title', 'لیست لاگ‌های فعالیت')

@section('breadcrumb')
    <li class="breadcrumb-item active">لیست لاگ‌ها</li>
@endsection

@section('content')
    <!-- Page header -->
    <div class="page-header d-lg-flex d-block">
        <div class="page-leftheader">
            <h4 class="page-title">لیست لاگ‌های فعالیت</h4>
        </div>
    </div>
    <!-- End Page header -->

    <!-- Filters -->
    <div class="card">
        <div class="card-body border-bottom">
            <form action="{{ route('Logactivity.index') }}" method="GET" class="mb-0">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label for="causer_name" class="form-label">نام کاربر</label>
                        <input type="text" name="causer_name" class="form-control"
                               placeholder="نام کاربر" value="{{ request('causer_name') }}" autocomplete="off">
                    </div>
                    <div class="col-md-3">
                        <label for="log_name" class="form-label">نام لاگ</label>
                        <select name="log_name" class="form-control">
                            <option value="">-- همه لاگ‌ها --</option>
                            <option value="احراز هویت" {{ request('log_name') == 'احراز هویت' ? 'selected' : '' }}>احراز هویت</option>
                            <option value="تغییرات در نقش ها" {{ request('log_name') == 'تغییرات در نقش ها' ? 'selected' : '' }}>تغییرات در نقش ها</option>
                            <option value="تغییرات در ادمین ها" {{ request('log_name') == 'تغییرات در ادمین ها' ? 'selected' : '' }}>تغییرات در ادمین ها</option>
                            <option value="تغییرات در سمت ها" {{ request('log_name') == 'تغییرات در سمت ها' ? 'selected' : '' }}>تغییرات در سمت ها</option>
                            <option value="تغییرات در شغل ها" {{ request('log_name') == 'تغییرات در شغل ها' ? 'selected' : '' }}>تغییرات در شغل ها</option>
                            <option value="تغییرات در مکان‌ها" {{ request('log_name') == 'تغییرات در مکان‌ها' ? 'selected' : '' }}>تغییرات در مکان‌ها</option>
                            <option value="تغییرات در اخبار" {{ request('log_name') == 'تغییرات در اخبار' ? 'selected' : '' }}>تغییرات در اخبار</option>
                            <option value="تغییرات در کارگاه‌ها" {{ request('log_name') == 'تغییرات در کارگاه‌ها' ? 'selected' : '' }}>تغییرات در کارگاه‌ها</option>
                            <option value="تغییرات در مفاخر" {{ request('log_name') == 'تغییرات در مفاخر' ? 'selected' : '' }}>تغییرات در مفاخر</option>
                            <option value="تغییرات در گالری رسانه" {{ request('log_name') == 'تغییرات در گالری رسانه' ? 'selected' : '' }}>تغییرات در گالری رسانه</option>
                            <option value="تغییرات در درباره روستا" {{ request('log_name') == 'تغییرات در درباره روستا' ? 'selected' : '' }}>تغییرات در درباره روستا</option>
                            <option value="تغییرات در تنظیمات" {{ request('log_name') == 'تغییرات در تنظیمات' ? 'selected' : '' }}>تغییرات در تنظیمات</option>
                            <option value="تغییرات در نظرات" {{ request('log_name') == 'تغییرات در نظرات' ? 'selected' : '' }}>تغییرات در نظرات</option>
                            <option value="تغییرات در دسته‌بندی‌ها" {{ request('log_name') == 'تغییرات در دسته‌بندی‌ها' ? 'selected' : '' }}>تغییرات در دسته‌بندی‌ها</option>
                            <option value="تغییرات در مقالات" {{ request('log_name') == 'تغییرات در مقالات' ? 'selected' : '' }}>تغییرات در مقالات</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="description" class="form-label">توضیحات</label>
                        <input type="text" name="description" class="form-control"
                               placeholder="توضیحات" value="{{ request('description') }}" autocomplete="off">
                    </div>
                    <div class="col-md-1">
                        <label for="start_date" class="form-label">از تاریخ</label>
                        <input type="text" name="start_date" id="start_date" class="form-control"
                               value="{{ request('start_date') }}" autocomplete="off">
                    </div>
                    <div class="col-md-1">
                        <label for="end_date" class="form-label">تا تاریخ</label>
                        <input type="text" name="end_date" id="end_date" class="form-control"
                               value="{{ request('end_date') }}" autocomplete="off">
                    </div>
                    <div class="col-md-1 align-self-end">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="feather feather-search"></i> جست‌وجو
                        </button>
                    </div>
                    @if(request()->hasAny(['causer_name', 'log_name', 'description', 'start_date', 'end_date']))
                        <div class="col-md-1 align-self-end">
                            <a href="{{ route('Logactivity.index') }}" class="btn btn-secondary w-100">
                                <i class="feather feather-x"></i> پاک‌سازی
                            </a>
                        </div>
                    @endif
                </div>
            </form>
        </div>
    </div>
    <!-- End Filters -->

    <!-- Activity Logs Table -->
    <div class="row mt-3">
        <div class="col-md-12 col-lg-12">
            <div class="card">
                <div class="card-header border-bottom-0">
                    <h3 class="card-title">لیست لاگ‌ها</h3>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover card-table table-vcenter text-nowrap mb-0">
                            <thead style="text-align: center">
                            <tr>
                                <th>ردیف</th>
                                <th>کاربر</th>
                                <th>نام لاگ</th>
                                <th>توضیحات</th>
                                <th>تاریخ</th>
                            </tr>
                            </thead>
                            <tbody style="text-align: center">
                            @forelse($activities as $activity)
                                <tr>
                                    <td>{{ $activities->firstItem() + $loop->index }}</td>
                                    <td>{{ $activity->causer?->name ?? '-' }}</td>
                                    <td>{{ $activity->log_name }}</td>
                                    <td>
                                        {{ $activity->description }}
                                        @if($activity->properties->count())
                                            <br>
                                            <small class="text-muted">
                                                @foreach($activity->properties as $key => $value)
                                                    <span>{{ $key }}: {{ is_array($value) ? json_encode($value) : $value }}</span> |
                                                @endforeach
                                            </small>
                                        @endif
                                    </td>
                                    <td>{{ verta($activity->created_at)->format('Y/m/d H:i') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">
                                        <div class="py-4">
                                            <i class="feather feather-inbox fs-40 text-muted"></i>
                                            <p class="mt-2 text-muted">هیچ لاگی یافت نشد</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                @if($activities->hasPages())
                    <div class="card-footer">
                        {{ $activities->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
    <!-- End Table -->
@endsection

@section('scripts')
    <script>
        $('#start_date').persianDatepicker({ showGregorianDate: true });
        $('#end_date').persianDatepicker({ showGregorianDate: true });

        $(document).ready(function(){
            $('[data-toggle="tooltip"]').tooltip();
        });
    </script>
@endsection
