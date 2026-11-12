<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Crushing Validation') }} - @yield('title', 'Dashboard')</title>

    <!-- Bootstrap 4.1.0 & Font Awesome -->
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('font-awesome/css/font-awesome.css') }}" rel="stylesheet">

    <!-- Inspinia & Animations -->
    <link href="{{ asset('css/animate.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">

    <!-- Plugins -->
    <link href="{{ asset('css/plugins/select2/select2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/jquery.dataTables.min.css') }}" rel="stylesheet">

    @stack('styles')
    <style>
        /* Global UI Scaling to fit more content (Standar PFMEA & Layar Dashboard) */
        html {
            zoom: 80%; /* Skala otomatis agar tampilan pada posisi 100% browser langsung pas & proporsional */
            font-size: 14px; /* Scales down all rem-based Bootstrap classes globally */
            background-color: #f3f3f4 !important;
        }
        body {
            font-size: 0.85rem; /* Ensures standard text is slightly smaller too */
            background-color: #f3f3f4 !important;
        }

        /* Layout wrapper & sidebar sizing (Standar PFMEA) */
        #wrapper {
            display: flex !important;
            width: 100% !important;
            min-height: 125vh !important; /* 125vh * 0.8 = 100vh di browser */
            background-color: #2f4050 !important;
            overflow-x: hidden !important;
        }
        .navbar-static-side {
            width: 220px !important;
            flex: 0 0 220px !important;
            min-width: 220px !important;
            max-width: 220px !important;
            background-color: #2f4050 !important;
            transition: all 0.25s ease !important;
        }
        #page-wrapper {
            width: calc(100% - 220px) !important;
            flex: 1 1 auto !important;
            margin: 0 !important;
            padding: 0 15px !important;
            transition: all 0.25s ease !important;
            min-height: 125vh !important; /* 125vh * 0.8 = 100vh di browser */
            display: flex !important;
            flex-direction: column !important;
            background-color: #f3f3f4 !important;
        }

        .wrapper-content {
            flex: 1 0 auto !important;
            padding: 20px 10px 40px !important;
        }

        .footer {
            position: relative !important;
            margin-top: auto !important;
            bottom: 0 !important;
            background: #ffffff !important;
            border-top: 1px solid #e7eaec !important;
            padding: 10px 20px !important;
        }

        /* COLLAPSED / MINI-NAVBAR STATE (Standar PFMEA) */
        body.mini-navbar .navbar-static-side {
            width: 70px !important;
            flex: 0 0 70px !important;
            min-width: 70px !important;
            max-width: 70px !important;
        }
        body.mini-navbar #page-wrapper {
            width: calc(100% - 70px) !important;
            flex: 1 1 auto !important;
            margin: 0 !important;
            min-height: 125vh !important;
            display: flex !important;
            flex-direction: column !important;
            background-color: #f3f3f4 !important;
        }
        body.mini-navbar .profile-element {
            display: none !important;
        }
        body.mini-navbar .nav-header {
            padding: 18px 0 !important;
            background-color: #2f4050 !important;
            text-align: center !important;
        }
        body.mini-navbar .logo-element {
            display: block !important;
            text-align: center !important;
            font-size: 18px !important;
            font-weight: 700 !important;
            color: #ffffff !important;
            background: transparent !important;
            padding: 0 !important;
            letter-spacing: 1px !important;
        }
        body.mini-navbar .nav-label,
        body.mini-navbar .arrow {
            display: none !important;
        }
        body.mini-navbar .nav > li > a {
            text-align: center !important;
            padding: 14px 0 !important;
            display: block !important;
        }
        body.mini-navbar .nav > li > a i {
            font-size: 18px !important;
            margin: 0 auto !important;
        }

        /* Matikan pop-up melayang di luar sidebar saat mini-navbar / collapsed */
        body.mini-navbar #side-menu > li > ul.nav-second-level,
        body.mini-navbar #side-menu > li:hover > ul.nav-second-level {
            display: none !important;
        }

        /* Style Sidebar Navigasi yang Bersih & Rapi (Standar PFMEA) */
        .navbar-static-side ul.nav-second-level {
            background: transparent !important;
            padding: 0 !important;
            margin: 0 !important;
        }
        .navbar-static-side .nav-second-level > li,
        .navbar-static-side .nav-second-level > li.active {
            background: transparent !important;
            border: none !important;
        }
        .navbar-static-side .nav-second-level > li > a {
            background: transparent !important;
            padding: 9px 20px 9px 38px !important;
            font-size: 13px !important;
            font-weight: 500 !important;
            color: #a7b5c6 !important;
            display: flex !important;
            align-items: center !important;
            gap: 10px !important;
            transition: all 0.2s ease !important;
        }
        .navbar-static-side .nav-second-level > li > a:hover,
        .navbar-static-side .nav-second-level > li.active > a:hover {
            color: #ffffff !important;
            background-color: #24303c !important;
        }
        .navbar-static-side .nav-second-level > li.active > a {
            color: #ffffff !important;
            background: transparent !important;
            font-weight: 600 !important;
        }
        .navbar-static-side .nav-second-level > li.active > a i.fa-circle-o {
            color: #1ab394 !important;
        }

        /* Global Flexbox Gap Utilities */
        .gap-1 { gap: 0.25rem !important; }
        .gap-2 { gap: 0.5rem !important; }
        .gap-3 { gap: 1rem !important; }
        .gap-4 { gap: 1.5rem !important; }

        /* Global DataTables Controls Polish (Tampil [ 25 v ] baris & Search) */
        div.dataTables_wrapper div.dataTables_length {
            margin-bottom: 12px;
        }
        div.dataTables_wrapper div.dataTables_length label,
        div.dataTables_wrapper div.dataTables_filter label {
            display: inline-flex !important;
            align-items: center !important;
            gap: 6px !important;
            font-size: 12px !important;
            color: #475569 !important;
            font-weight: 500 !important;
            margin-bottom: 0 !important;
        }
        div.dataTables_wrapper div.dataTables_length select {
            display: inline-block !important;
            width: auto !important;
            min-width: 60px !important;
            height: 28px !important;
            line-height: 1.4 !important;
            padding: 2px 24px 2px 8px !important;
            font-size: 12px !important;
            font-weight: 500 !important;
            color: #1e293b !important;
            background-color: #ffffff !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 4px !important;
            cursor: pointer !important;
            margin: 0 4px !important;
        }
        div.dataTables_wrapper div.dataTables_filter input {
            display: inline-block !important;
            height: 28px !important;
            padding: 2px 8px !important;
            font-size: 12px !important;
            font-weight: 500 !important;
            color: #1e293b !important;
            background-color: #ffffff !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 4px !important;
            outline: none !important;
            margin-left: 6px !important;
        }

        /* Table Clean Polish */
        .table th {
            vertical-align: middle !important;
            font-size: 12.5px;
            font-weight: 600;
        }
        .table td {
            vertical-align: middle !important;
            font-size: 12.5px;
        }

        /* Global Status Badges */
        .badge-status { font-size: 85%; padding: 4px 8px; border-radius: 4px; }
        .bg-pending { background-color: #f8ac59; color: #fff; }
        .bg-need-leader { background-color: #ed5565; color: #fff; }
        .bg-approved { background-color: #1ab394; color: #fff; }
        .bg-maris { background-color: #23c6c8; color: #fff; }
    </style>
</head>
<body>
    <div id="wrapper">
        <!-- Sidebar Navigation -->
        @include('layouts.nav-master')

        <!-- Page Content Wrapper -->
        <div id="page-wrapper" class="gray-bg">
            <!-- Top Navbar -->
            <div class="row border-bottom">
                <nav class="navbar navbar-static-top white-bg" role="navigation" style="margin-bottom: 0">
                    <div class="navbar-header">
                        <a class="navbar-minimalize minimalize-styl-2 btn btn-primary" href="#"><i class="fa fa-bars"></i></a>
                        <span class="m-r-sm text-muted welcome-message font-bold d-none d-sm-inline-block" style="padding: 14px 20px; font-size: 15px;">
                            <i class="fa fa-cube text-navy"></i> CRUSHING VALIDATION SYSTEM — PT ASTRA JUOKU INDONESIA
                        </span>
                    </div>
                    <ul class="nav navbar-top-links navbar-right">
                        <li>
                            <span class="m-r-sm text-muted">
                                <i class="fa fa-user-circle"></i> {{ auth()->user()->full_name ?? auth()->user()->username }} 
                                <span class="badge badge-primary">{{ auth()->user()->formatted_role ?: strtoupper(auth()->user()->role) }}</span>
                            </span>
                        </li>
                        <li>
                            <a href="{{ route('to.portal') }}" class="btn btn-link text-muted" style="text-decoration: none; padding: 14px 10px;">
                                <i class="fa fa-th-large text-navy"></i> Portal AJI
                            </a>
                        </li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST" id="logout-form" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-link text-muted" style="text-decoration: none; padding: 14px 10px;">
                                    <i class="fa fa-sign-out text-danger"></i> Log out
                                </button>
                            </form>
                        </li>
                    </ul>
                </nav>
            </div>

            <!-- Breadcrumbs / Page Header -->
            <div class="row wrapper border-bottom white-bg page-heading">
                <div class="col-lg-10">
                    <h2>@yield('header_title', 'Dashboard')</h2>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('dashboard') }}">Home</a>
                        </li>
                        @yield('breadcrumb')
                    </ol>
                </div>
            </div>

            <!-- Main Content Container -->
            <div class="wrapper wrapper-content">
                @yield('content')
            </div>

            <!-- Footer -->
            <div class="footer">
                <div class="float-right">
                    Crushing Validation System <strong>v2.0</strong>
                </div>
                <div>
                    <strong>Copyright</strong> PT Astra Juoku Indonesia &copy; {{ date('Y') }} (Anjar Suganda)
                </div>
            </div>
        </div>
    </div>


    <!-- Core Scripts (Matching PFMEA) -->
    <script src="{{ asset('js/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('js/popper.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.js') }}"></script>
    <script src="{{ asset('js/metisMenu.min.js') }}"></script>
    <script src="{{ asset('js/plugins/slimscroll/jquery.slimscroll.min.js') }}"></script>

    <!-- Plugins -->
    <script src="{{ asset('js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('js/plugins/chartJs/Chart.min.js') }}"></script>
    <script src="{{ asset('js/inspinia.js') }}"></script>
    <script>
        window.paceOptions = {
            ajax: false,
            restartOnRequestAfter: false,
            restartOnPushState: false
        };
    </script>
    <script src="{{ asset('js/plugins/pace/pace.min.js') }}"></script>
    <script src="{{ asset('js/plugins/select2/select2.full.min.js') }}"></script>
    <script src="{{ asset('js/sweetalert2.all.min.js') }}"></script>

    <script>
        // SweetAlert Toast & Flash Messages
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3500,
            timerProgressBar: true
        });

        @if(session('success'))
            Toast.fire({ icon: 'success', title: "{{ session('success') }}" });
        @endif
        @if(session('error'))
            Toast.fire({ icon: 'error', title: "{{ session('error') }}" });
        @endif
        @if(session('warning'))
            Toast.fire({ icon: 'warning', title: "{{ session('warning') }}" });
        @endif

        // Global Dynamic Plugin Initializer
        function initAppPlugins() {
            if ($.fn.DataTable) {
                $('.dataTables-example').each(function() {
                    if (!$.fn.DataTable.isDataTable(this)) {
                        $(this).DataTable({
                            pageLength: 25,
                            responsive: true,
                            language: {
                                search: "Cari:",
                                lengthMenu: "Tampilkan _MENU_ data",
                                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                                paginate: { first: "Awal", last: "Akhir", next: "Berikutnya", previous: "Sebelumnya" }
                            }
                        });
                    }
                });
            }
            if ($.fn.select2) {
                $('.select2').each(function() {
                    $(this).select2({ width: '100%' });
                });
            }
            if ($.fn.tooltip) {
                $('[data-toggle="tooltip"]').tooltip();
            }
        }

        $(document).ready(function() {
            // Toggle minimalize sidebar menu (tombol hijau di pojok kiri atas - Standar PFMEA)
            $(document).off('click', '.navbar-minimalize').on('click', '.navbar-minimalize', function (e) {
                e.preventDefault();
                e.stopPropagation();
                $('body').toggleClass('mini-navbar');
                if (typeof SmoothlyMenu === 'function') {
                    SmoothlyMenu();
                }
                if (typeof(Storage) !== "undefined") {
                    localStorage.setItem('collapse_menu', $('body').hasClass('mini-navbar') ? 'on' : 'off');
                }
            });

            initAppPlugins();
        });
    </script>

    @stack('scripts')
</body>
</html>