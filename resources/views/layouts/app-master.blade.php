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
        .table th { vertical-align: middle !important; }
        .badge-status { font-size: 85%; padding: 5px 10px; border-radius: 4px; }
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
                                <span class="badge badge-primary text-uppercase">{{ auth()->user()->role }}</span>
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
            <div class="wrapper wrapper-content animated fadeInRight">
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

        // DataTables init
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

            if ($('.dataTables-example').length) {
                $('.dataTables-example').DataTable({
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
            if ($('.select2').length) {
                $('.select2').select2({ width: '100%' });
            }
        });
    </script>
    @stack('scripts')
</body>
</html>