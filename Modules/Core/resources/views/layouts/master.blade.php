<!DOCTYPE html>
<html lang="en" dir="rtl">

<head>

    <!-- Meta data -->
    <meta charset="UTF-8">
    <meta http-equiv="x-ua-compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- Title -->
    <title>{{$app_name}} - @yield('title')</title>

    <!--Favicon -->
    <link rel="icon" href="{{ asset('images/favicon/favicon.ico') }}" type="image/x-icon" />
    <!-- Bootstrap css -->
    <link href="{{ asset('assets/plugins/bootstrap/css/bootstrap.css') }}" rel="stylesheet" />
    <!-- Style css -->
    <link href="{{ asset('assets/css-rtl/style.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/css-rtl/dark.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/css-rtl/skin-modes.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/css-rtl/style-rtl.css') }}" rel="stylesheet" />

    <!-- Animate css -->
    <link href="{{ asset('assets/css-rtl/animated.css') }}" rel="stylesheet" />

    <!--Sidemenu css -->
    <link href="{{ asset('assets/css-rtl/sidemenu.css') }}" rel="stylesheet">

    <!-- P-scroll bar css-->
    <link href="{{ asset('assets/plugins/p-scrollbar/p-scrollbar.css') }}" rel="stylesheet" />

    <!---Icons css-->
    <link href="{{ asset('assets/css-rtl/icons.css') }}" rel="stylesheet" />

    <!---Sidebar css-->
    <link href="{{ asset('assets/plugins/sidebar/sidebar.css') }}" rel="stylesheet" />

    <!-- Select2 css -->
    <link href="{{ asset('assets/plugins/select2/select2.min.css') }}" rel="stylesheet" />

    {{-- persianDatepicker --}}
    <link href="{{ asset('assets/plugins/persian-datepicker/css/persianDatepicker-default.css') }}" rel="stylesheet" />

    {{-- dropify --}}
    <link href="{{ asset('assets/css/dropify.css') }}" rel="stylesheet">

    <!-- INTERNAL Time picker css -->
    <link href="{{ asset('assets/plugins/time-picker/jquery.timepicker.css') }}" rel="stylesheet" />

    {{-- Vazir-Fonts --}}
    <link href="{{ asset('assets/css/vazirmatn-font-face.css') }}" rel="stylesheet" />

    <link href="{{ asset('assets/css/custom.css') }}" rel="stylesheet" />

    @yield('styles')
</head>

<body class="app sidebar-mini">

    <!---Global-loader-->
    <div id="global-loader">
        <img src="{{ asset('images/favicon/loader.svg') }}" alt="loader">
    </div>

    <div class="page">
        <div class="page-main">
            <!--aside open-->
            @include('core::layouts._sidebar')
            <!--aside closed-->
            <div class="app-content main-content">
                <div class="side-app">
                    <!--app header-->
                    @include('core::layouts._header')
                    <!--/app header-->
                    <!--Page header-->
                    <div class="page-header  d-block" style="width: 100%">
                        <ol class="breadcrumb1" style="align-items: baseline;">
                            @yield('breadcrumb')
                        </ol>
                    </div>
                    <!--End Page header-->
                    {{-- notifications --}}
                    @include('core::includes._notifications')
                    {{-- end notifications --}}
                    <!--Row-->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    @yield('content')
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End Row-->
                </div>
            </div>
            <!-- end app-content-->
        </div>

        @include('core::layouts._footer')

    </div>

    <!-- Back to top -->
    <a href="#top" id="back-to-top"><span class="feather feather-chevrons-up"></span></a>

    <!-- Jquery js-->
    <script src="{{ asset('assets/plugins/jquery/jquery.min.js') }}"></script>

    <!-- Bootstrap4 js-->
    <script src="{{ asset('assets/plugins/bootstrap/popper.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/bootstrap/js/bootstrap.min.js') }}"></script>

    <!--Othercharts js-->
    <script src="{{ asset('assets/plugins/othercharts/jquery.sparkline.min.js') }}"></script>

    <!--Sidemenu js-->
    <script src="{{ asset('assets/plugins/sidemenu/sidemenu.js') }}"></script>

    <!-- P-scroll js-->
    <script src="{{ asset('assets/plugins/p-scrollbar/p-scrollbar.js') }}"></script>
    <script src="{{ asset('assets/plugins/p-scrollbar/p-scroll1.js') }}"></script>

    <!--Sidebar js-->
    <script src="{{ asset('assets/plugins/sidebar/sidebar.js') }}"></script>

    <!-- Select2 js -->
    <script src="{{ asset('assets/plugins/select2/select2.full.min.js') }}"></script>

    <script src="{{ asset('assets/js/custom.js') }}"></script>

    <script src="{{ asset('assets/plugins/persian-datepicker/js/jquery-1.10.1.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/persian-datepicker/js/persianDatepicker.min.js') }}"></script>
    <!-- INTERNAL Timepicker js -->
    <script src="{{ asset('assets/plugins/time-picker/jquery.timepicker.js') }}"></script>
    <script src="{{ asset('assets/plugins/time-picker/toggles.min.js') }}"></script>

    <script src="{{ asset('assets/js/sweetalert2.js') }}"></script>

    <!-- Ckeditor  -->
    <script src="{{ asset('assets/editor/ckeditor/ckeditor.js') }}"></script>

    <script src="{{ asset('assets/js/dropify.js') }}"></script>

    <script src="{{ asset('assets/js/main.js') }}"></script>

    @stack('scripts')

    @yield('scripts')

</body>

</html>
