<!DOCTYPE html>
<html lang="en" dir="rtl">

<head>

    <!-- Meta data -->
    <meta charset="UTF-8">
    <meta name='viewport' content='width=device-width, initial-scale=1.0, user-scalable=0'>
    <meta
        content="DayOne - It is one of the Major Dashboard Template which includes - HR, Employee and Job Dashboard. This template has multipurpose HTML template and also deals with Task, Project, Client and Support System Dashboard."
        name="description">
    <meta content="Spruko Technologies Private Limited" name="author">
    <meta name="keywords"
        content="admin dashboard, admin panel template, html admin template, dashboard html template, bootstrap 4 dashboard, template admin bootstrap 4, simple admin panel template, simple dashboard html template,  bootstrap admin panel, task dashboard, job dashboard, bootstrap admin panel, dashboards html, panel in html, bootstrap 4 dashboard" />

    <!-- Title -->
    <title>Admin Qarn Abad - Login</title>

    <!--Favicon -->
    <link rel="icon" href="{{ asset('assets/images/favicon/favicon.ico') }}" type="image/x-icon" />

    <!-- Bootstrap css -->
    <link href="{{ asset('assets/plugins/bootstrap/css/bootstrap.css') }}" rel="stylesheet" />

    <!-- Style css -->
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/css/dark.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/css/skin-modes.css') }}" rel="stylesheet" />

    <!-- Animate css -->
    <link href="{{ asset('assets/css/animated.css') }}" rel="stylesheet" />

    <!---Icons css-->
    <link href="{{ asset('assets/css/icons.css') }}" rel="stylesheet" />

    <!-- Select2 css -->
    <link href="{{ asset('assets/plugins/select2/select2.min.css') }}" rel="stylesheet" />

    <!-- P-scroll bar css-->
    <link href="{{ asset('assets/plugins/p-scrollbar/p-scrollbar.css') }}" rel="stylesheet" />

    {{-- Vazir-Fonts --}}
    <link href="{{ asset('assets/css/Vazirmatn-font-face.css') }}" rel="stylesheet" />

    <style>
        *,
        html,
        body,
        h1,
        h2,
        h3,
        h4,
        h5,
        h6,
        p,
        span,
        div,
        a,
        ul,
        ol,
        li,
        table,
        th,
        td,
        input,
        textarea,
        button,
        select,
        option,
        label,
        nav,
        header,
        footer,
        section,
        article,
        aside,
        main {
            font-family: 'Vazirmatn', sans-serif;
        }
    </style>

</head>

<body>

    <div class="page login-bg">
        <div class="page-single">
            <div class="container">
                <div class="row">
                    <div class="col mx-auto">
                        <div class="row justify-content-center">
                            <div class="col-md-7 col-lg-5">
                                <div class="card">
                                    <div class="p-4 pt-6 text-center">
                                        <h1 class="mb-2">ورود</h1>
                                        <p class="text-muted">وارد حساب کاربری خود شوید</p>

                                    </div>
                                    @include('core::includes._errors')
                                    <form class="card-body pt-3" id="login" name="login"
                                        action="{{ route('login') }}" method="post">
                                        @csrf

                                        <div class="form-group">
                                            <label class="form-label" style="text-align: start">موبایل</label>
                                            <input id="mobile" type="text" name="mobile"
                                                value="{{ old('mobile') }}" class="form-control"
                                                placeholder="09000000000" required autofocus />
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label" style="text-align: start">رمز عبور</label>
                                            <input type="password" name="password" class="form-control"
                                                placeholder="پســورد" required />
                                        </div>
                                        <div class="form-group">
                                            <label class="custom-control custom-checkbox">
                                                <input type="checkbox" class="custom-control-input"
                                                    name="example-checkbox1" value="option1">
                                                <span class="custom-control-label">مرا به خاطر بســپار</span>
                                            </label>
                                        </div>
                                        <div class="submit" style="width: 100%">
                                            <button type="submit" style="width: 100%"
                                                class="btn btn-primary width-">ورود</button>
                                        </div>
                                    </form>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="button" class="btn btn-danger" disabled
                                            style="display: none">خروج</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Jquery js-->
    <script src="{{ asset('assets/js/jquery.min.js') }}"></script>

    <!-- Bootstrap4 js-->
    <script src="{{ asset('assets/plugins/bootstrap/popper.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/bootstrap/js/bootstrap.min.js') }}"></script>

    <!-- Select2 js -->
    <script src="{{ asset('assets/plugins/select2/select2.full.min.js') }}"></script>

    <!-- P-scroll js-->
    <script src="{{ asset('assets/plugins/p-scrollbar/p-scrollbar.js') }}"></script>

</body>

</html>
