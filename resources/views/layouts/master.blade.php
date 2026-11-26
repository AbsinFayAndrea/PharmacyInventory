<!DOCTYPE html>
<html lang="en" dir="ltr" data-nav-layout="vertical" class="light" data-header-styles="light"
    data-menu-styles="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Pharmacy Inventory System')</title>

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('backend/assets/images/brand-logos/favicon.ico') }}">

    <!-- Main JS -->
    <script src="{{ asset('backend/assets/js/main.js') }}"></script>

    <!-- Style Css -->
    <link rel="stylesheet" href="{{ asset('backend/assets/css/style.css') }}">

    <!-- Simplebar Css -->
    <link rel="stylesheet" href="{{ asset('backend/assets/libs/simplebar/simplebar.min.css') }}">

    <!-- Color Picker Css -->
    <link rel="stylesheet" href="{{ asset('backend/assets/libs/@simonwep/pickr/themes/nano.min.css') }}">

    @vite(['resources/js/app.js'])

    <style>
        @media print {
            .app-header, .app-sidebar, .footer, .no-print, #hs-overlay-switcher, .scrollToTop {
                display: none !important;
            }
            .content, .main-content {
                margin: 0 !important;
                padding: 0 !important;
            }
            body {
                background: #fff !important;
            }
            .box {
                box-shadow: none !important;
                border: 1px solid #e2e8f0 !important;
            }
        }
    </style>
    @stack('styles')
</head>

<body>
    <!-- ========== Switcher ========== -->
    <div id="hs-overlay-switcher" class="hs-overlay hidden ti-offcanvas ti-offcanvas-right !border-0 no-print" tabindex="-1">
        <div class="relative z-10 ti-offcanvas-header">
            <h5 class="ti-offcanvas-title">Theme Switcher</h5>
            <button type="button"
                class="flex-shrink-0 p-0 transition-none ti-btn text-defaulttextcolor dark:text-defaulttextcolor/70 hover:text-gray-700"
                data-hs-overlay="#hs-overlay-switcher">
                <span class="sr-only">Close modal</span>
                <i class="text-lg leading-none ri-close-circle-line"></i>
            </button>
        </div>
        <div class="ti-offcanvas-body !h-full overflow-auto" id="switcher-body">
            <div class="space-y-6">
                <div>
                    <p class="switcher-style-head">Theme Color Mode:</p>
                    <div class="grid grid-cols-2 switcher-style">
                        <div class="flex items-center">
                            <input type="radio" name="theme-style" class="ti-form-radio" id="switcher-light-theme" checked>
                            <label for="switcher-light-theme" class="font-semibold text-defaultsize text-defaulttextcolor ms-2">Light</label>
                        </div>
                        <div class="flex items-center">
                            <input type="radio" name="theme-style" class="ti-form-radio" id="switcher-dark-theme">
                            <label for="switcher-dark-theme" class="font-semibold text-defaultsize text-defaulttextcolor ms-2">Dark</label>
                        </div>
                    </div>
                </div>
                <div class="!mt-0">
                    <p class="switcher-style-head">Menu Colors:</p>
                    <div class="flex space-x-3 switcher-style">
                        <div class="ti-form-radio switch-select">
                            <input class="ti-form-radio color-input color-white" type="radio" name="menu-colors" id="switcher-menu-light" checked>
                        </div>
                        <div class="ti-form-radio switch-select">
                            <input class="ti-form-radio color-input color-dark" type="radio" name="menu-colors" id="switcher-menu-dark">
                        </div>
                        <div class="ti-form-radio switch-select">
                            <input class="ti-form-radio color-input color-primary" type="radio" name="menu-colors" id="switcher-menu-primary">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="justify-between ti-offcanvas-footer sm:flex">
            <a href="javascript:void(0);" id="reset-all" class="w-full m-1 ti-btn ti-btn-danger-full">Reset</a>
        </div>
    </div>
    <!-- ========== END Switcher ========== -->

    <div class="page">
        <!-- Start::Header -->
        <header class="app-header no-print">
            @include('layouts.navbar')
        </header>
        <!-- End::Header -->

        <!-- Start::app-sidebar -->
        <aside class="app-sidebar no-print" id="sidebar">
            @include('layouts.sidebar')
        </aside>
        <!-- End::app-sidebar -->

        <div class="content">
            <!-- Start::main-content -->
            <div class="main-content">
                @if (session('success'))
                    <div class="alert alert-success mt-4 mb-2 flex items-center justify-between no-print" role="alert">
                        <span><i class="ri-checkbox-circle-line me-2"></i>{{ session('success') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger mt-4 mb-2 no-print" role="alert">
                        <div class="font-semibold mb-1"><i class="ri-error-warning-line me-1"></i>Please fix the following errors:</div>
                        <ul class="mb-0 list-disc ps-5 text-xs">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('contents')
            </div>
        </div>

        <!-- Footer Start -->
        @include('layouts.footer')
        <!-- Footer End -->
    </div>

    <!-- Back To Top -->
    <div class="scrollToTop no-print">
        <span class="arrow"><i class="text-xl ri-arrow-up-s-fill"></i></span>
    </div>

    <div id="responsive-overlay"></div>

    <!-- popperjs -->
    <script src="{{ asset('backend/assets/libs/@popperjs/core/umd/popper.min.js') }}"></script>
    <!-- Color Picker JS -->
    <script src="{{ asset('backend/assets/libs/@simonwep/pickr/pickr.es5.min.js') }}"></script>
    <!-- sidebar JS -->
    <script src="{{ asset('backend/assets/js/defaultmenu.js') }}"></script>
    <!-- Switch JS -->
    <script src="{{ asset('backend/assets/js/switch.js') }}"></script>
    <!-- sticky JS -->
    <script src="{{ asset('backend/assets/js/sticky.js') }}"></script>
    <!-- Simplebar JS -->
    <script src="{{ asset('backend/assets/libs/simplebar/simplebar.min.js') }}"></script>
    <!-- Preline JS -->
    <script src="{{ asset('backend/assets/libs/preline/preline.js') }}"></script>
    <!-- Custom-Switcher JS -->
    <script src="{{ asset('backend/assets/js/custom-switcher.js') }}"></script>
    <!-- Custom JS -->
    <script src="{{ asset('backend/assets/js/custom.js') }}"></script>

    @stack('scripts')
</body>

</html>
