<div class="app-header header">
    <div class="container-fluid">
        <div class="d-flex">
            <a class="header-brand" href="index.html">
                <img src="{{ asset('images/favicon/logo.png') }}" class="header-brand-img desktop-lgo" alt="Dayonelogo">
                <img src="{{ asset('images/favicon/favicon.png') }}" class="header-brand-img mobile-logo"
                    alt="Dayonelogo">
            </a>
            <div class="app-sidebar__toggle" data-toggle="sidebar">
                <a class="open-toggle" href="#">
                    <i class="feather feather-menu"></i>
                </a>
                <a class="close-toggle" href="#">
                    <i class="feather feather-x"></i>
                </a>
            </div>
            <div class="d-flex order-lg-2 my-auto mr-auto">
                <a class="nav-link my-auto icon p-0 nav-link-lg d-md-none navsearch" href="#"
                    data-toggle="search">
                    <i class="feather feather-search search-icon header-icon"></i>
                </a>
                <div class="dropdown header-fullscreen">
                    <a class="nav-link icon full-screen-link">
                        <i class="feather feather-maximize fullscreen-button fullscreen header-icons"></i>
                        <i class="feather feather-minimize fullscreen-button exit-fullscreen header-icons"></i>
                    </a>
                </div>
                <div class="dropdown profile-dropdown">
                    <a href="#" class="nav-link pr-1 pl-0 leading-none" data-toggle="dropdown">
                        <span>
                            <img src="{{ asset('images/users/1.jpg') }}" alt="img"
                                class="avatar avatar-md bradius">
                        </span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-left dropdown-menu-arrow animated">
                        <div class="p-3 text-center border-bottom">
                            <a href="#" class="text-center user pb-0 font-weight-bold">John Thomson</a>
                            <p class="text-center user-semi-title">App Developer</p>
                        </div>
                        <a class="dropdown-item d-flex" href="#">
                            <i class="feather feather-user ml-3 fs-16 my-auto"></i>
                            <div class="mt-1">Profile</div>
                        </a>
                        <a class="dropdown-item d-flex" href="#">
                            <i class="feather feather-settings ml-3 fs-16 my-auto"></i>
                            <div class="mt-1">Settings</div>
                        </a>
                        <a class="dropdown-item d-flex" href="#">
                            <i class="feather feather-mail ml-3 fs-16 my-auto"></i>
                            <div class="mt-1">Messages</div>
                        </a>
                        <a class="dropdown-item d-flex" href="#" data-toggle="modal"
                            data-target="#changepasswordnmodal">
                            <i class="feather feather-edit-2 ml-3 fs-16 my-auto"></i>
                            <div class="mt-1">Change Password</div>
                        </a>
                        <a class="dropdown-item d-flex" href="#"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">

                            <i class="feather feather-power ml-3 fs-16 my-auto"></i>
                            <div class="mt-1">خروج</div>
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
