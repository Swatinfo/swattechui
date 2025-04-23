<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SwatTechUI Builder')</title>

    <!-- Vuexy Theme CSS -->
    <link rel="stylesheet" href="{{ asset('vendor/swattech-ui/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/swattech-ui/css/bootstrap-extended.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/swattech-ui/css/colors.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/swattech-ui/css/components.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/swattech-ui/css/themes/dark-layout.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/swattech-ui/css/themes/bordered-layout.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/swattech-ui/css/themes/semi-dark-layout.min.css') }}">

    <!-- Page CSS -->
    <link rel="stylesheet" href="{{ asset('vendor/swattech-ui/css/core/menu/menu-types/vertical-menu.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/swattech-ui/css/builder.css') }}">

    <!-- Fonts -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Custom CSS -->
    @stack('styles')
</head>

<body class="vertical-layout vertical-menu-modern navbar-floating footer-static" data-open="click"
    data-menu="vertical-menu-modern" data-col="">

    <!-- Begin: Header -->
    <nav
        class="header-navbar navbar navbar-expand-lg align-items-center floating-nav navbar-light navbar-shadow container-xxl">
        <div class="navbar-container d-flex content">
            <div class="bookmark-wrapper d-flex align-items-center">
                <ul class="nav navbar-nav d-xl-none">
                    <li class="nav-item">
                        <a class="nav-link menu-toggle" href="javascript:void(0);">
                            <i class="fas fa-bars"></i>
                        </a>
                    </li>
                </ul>
            </div>
            <ul class="nav navbar-nav align-items-center ms-auto">
                <li class="nav-item dropdown dropdown-user">
                    <a class="nav-link dropdown-toggle dropdown-user-link" id="dropdown-user" href="javascript:void(0);"
                        data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <div class="user-nav d-sm-flex d-none">
                            <span class="user-name fw-bolder">SwatTech UI</span>
                            <span class="user-status">Builder</span>
                        </div>
                        <span class="avatar">
                            <span class="avatar-initial rounded-circle bg-primary">S</span>
                        </span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdown-user">
                        <a class="dropdown-item" href="{{ route('swattech-ui.builder') }}">
                            <i class="fas fa-home me-50"></i> Dashboard
                        </a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="javascript:void(0);" id="toggle-dark-mode">
                            <i class="fas fa-moon me-50"></i> Dark Mode
                        </a>
                    </div>
                </li>
            </ul>
        </div>
    </nav>
    <!-- End: Header -->

    <!-- Begin: Main Menu -->
    <div class="main-menu menu-fixed menu-light menu-accordion menu-shadow" data-scroll-to-active="true">
        <div class="navbar-header">
            <ul class="nav navbar-nav flex-row">
                <li class="nav-item me-auto">
                    <a class="navbar-brand" href="{{ route('swattech-ui.builder') }}">
                        <span class="brand-logo">
                            <span class="brand-text text-primary fs-3 fw-bold">SwatTechUI</span>
                        </span>
                    </a>
                </li>
                <li class="nav-item nav-toggle">
                    <a class="nav-link modern-nav-toggle pe-0" data-bs-toggle="collapse">
                        <i class="fas fa-times d-block d-xl-none toggle-icon font-medium-4"></i>
                    </a>
                </li>
            </ul>
        </div>

        <div class="shadow-bottom"></div>

        <div class="main-menu-content">
            <ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation">
                <li class="nav-item {{ Route::is('swattech-ui.builder') ? 'active' : '' }}">
                    <a class="d-flex align-items-center" href="{{ route('swattech-ui.builder') }}">
                        <i class="fas fa-home"></i>
                        <span class="menu-title text-truncate">Builder</span>
                    </a>
                </li>
                <li class="nav-item {{ Route::is('swattech-ui.components.*') ? 'active' : '' }}">
                    <a class="d-flex align-items-center" href="{{ route('swattech-ui.components.index') }}">
                        <i class="fas fa-cubes"></i>
                        <span class="menu-title text-truncate">Components</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="d-flex align-items-center" href="javascript:void(0);">
                        <i class="fas fa-info-circle"></i>
                        <span class="menu-title text-truncate">Documentation</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
    <!-- End: Main Menu -->

    <!-- Begin: Content -->
    <div class="app-content content">
        <div class="content-overlay"></div>
        <div class="header-navbar-shadow"></div>
        <div class="content-wrapper container-xxl p-0">
            <div class="content-header row">
                <div class="content-header-left col-md-9 col-12 mb-2">
                    <div class="row breadcrumbs-top">
                        <div class="col-12">
                            <h2 class="content-header-title float-start mb-0">@yield('title', 'SwatTechUI Builder')</h2>
                            <div class="breadcrumb-wrapper">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item">
                                        <a href="{{ route('swattech-ui.builder') }}">SwatTechUI</a>
                                    </li>
                                    <li class="breadcrumb-item active">
                                        @yield('title', 'Builder')
                                    </li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="content-body">
                @yield('content')
            </div>
        </div>
    </div>
    <!-- End: Content -->

    <!-- Begin: Footer -->
    <footer class="footer footer-static footer-light">
        <p class="clearfix mb-0">
            <span class="float-md-start d-block d-md-inline-block mt-25">
                &copy; {{ date('Y') }} <a href="javascript:void(0);">SwatTechUI</a>
            </span>
            <span class="float-md-end d-none d-md-block">
                Built with <i class="fas fa-heart text-danger"></i>
            </span>
        </p>
    </footer>
    <button class="btn btn-primary btn-icon scroll-top" type="button">
        <i class="fas fa-arrow-up"></i>
    </button>
    <!-- End: Footer -->

    <!-- Scripts -->
    <script src="{{ asset('vendor/swattech-ui/js/vendors.min.js') }}"></script>
    <script src="{{ asset('vendor/swattech-ui/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('vendor/swattech-ui/js/app-menu.min.js') }}"></script>
    <script src="{{ asset('vendor/swattech-ui/js/app.min.js') }}"></script>

    <script>
        $(window).on('load', function() {
            if (feather) {
                feather.replace({
                    width: 14,
                    height: 14
                });
            }

            // Dark mode toggle
            $('#toggle-dark-mode').on('click', function() {
                $('html').toggleClass('dark-layout');
            });
        });
    </script>

    @stack('scripts')
</body>

</html>
