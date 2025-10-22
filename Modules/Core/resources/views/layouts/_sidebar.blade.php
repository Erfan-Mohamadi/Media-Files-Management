<!--aside open-->
<aside class="app-sidebar">
    <div class="app-sidebar__logo">
        <a class="header-brand" href="{{ route('admin.dashboard') }}">
            <img src="{{ $logo }}" class="header-brand-img desktop-lgo" alt="{{ config('app.name') }}">
            <img src="{{ $logo }}" class="header-brand-img dark-logo"
                 style="margin-top: -14px; width: 125px;height: 70px;" alt="{{ config('app.name') }}">
            <img src="{{ $logo }}" class="header-brand-img mobile-logo" style="width: 125px;height: 70px;"
                 alt="{{ config('app.name') }}">
            <img src="{{ $logo }}" class="header-brand-img darkmobile-logo" style="width: 125px;height: 70px;"
                 alt="{{ config('app.name') }}">
        </a>
    </div>
    <div class="app-sidebar3">
        <ul class="side-menu">
            <li class="side-item side-item-category mt-4">داشبورد</li>
            <a href="{{ route('admin.dashboard') }}" class="slide-item">
                <i class="feather feather-home sidemenu_icon"></i>
                داشبورد
            </a>

            @role('super_admin')
            <li class="side-item side-item-category mt-4">اطلاعات پایه</li>
            <li class="slide">
                <a class="side-menu__item" data-toggle="slide" href="#">
                    <i class="feather feather-users sidemenu_icon"></i>
                    <span class="side-menu__label">مدیریت کاربران</span><i class="angle fa fa-angle-left"></i>
                </a>
                <ul class="slide-menu">
                    <li><a href="{{ route('roles.index') }}" class="slide-item">مدیریت نقش‌ها و مجوزها</a></li>
                    <li><a href="{{ route('admin.index') }}" class="slide-item">مدیریت ادمین‌ها</a></li>
                </ul>
            </li>
            @endrole

            @role('super_admin')
            <li class="side-item side-item-category mt-4">تنظیمات</li>
            <a href="{{ route('admin.settings.index') }}" class="slide-item">
                <i class="feather feather-settings sidemenu_icon"></i>
                تنظیمات
            </a>
            @endrole

            @can('view logs')
                <li class="side-item side-item-category mt-4">فعالیت‌ها</li>
                <a href="{{ route('Logactivity.index') }}" class="slide-item">
                    <i class="feather feather-activity sidemenu_icon"></i>
                    لاگ‌ها
                </a>
            @endcan

            {{-- 🚀 NEW MEDIA LIBRARY SECTION --}}
            <li class="side-item side-item-category mt-4">📁 مدیریت فایل‌ها</li>

            {{-- File Manager --}}
            <li class="slide">
                <a class="side-menu__item" data-toggle="slide" href="#">
                    <i class="feather feather-folder sidemenu_icon"></i>
                    <span class="side-menu__label">فایل منیجر</span><i class="angle fa fa-angle-left"></i>
                </a>
                <ul class="slide-menu">
                    <li><a href="{{ route('storagefiles.index') }}" class="slide-item">همه فایل‌ها</a></li>
                    <li><a href="{{ route('storagefiles.media') }}" class="slide-item">کتابخانه رسانه</a></li>
                    <li><a href="{{ route('storagefiles.media') }}?type=images" class="slide-item">تصاویر</a></li>
                </ul>
            </li>
        </ul>
    </div>
</aside>
<!--aside closed-->
