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
        /* Global UI Scaling to fit more content (Standar PFMEA) */
        html {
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
            min-height: 100vh !important;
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
            min-height: 100vh !important;
            display: flex !important;
            flex-direction: column !important;
            background-color: #f3f3f4 !important;
        }

        .wrapper-content {
            flex: 1 0 auto !important;
            padding: 10px 10px 20px !important;
        }

        /* Compact Page Heading & Breadcrumb */
        .page-heading {
            padding: 8px 15px !important;
            border-bottom: 1px solid #e2e8f0 !important;
        }
        .page-heading h2 {
            font-size: 18px !important;
            font-weight: 700 !important;
            margin-top: 3px !important;
            margin-bottom: 3px !important;
            color: #1e293b !important;
        }
        .page-heading .breadcrumb {
            padding: 0 !important;
            margin-bottom: 0 !important;
            background: transparent !important;
            font-size: 11.5px !important;
        }

        /* Compact Ibox Card Sizing */
        .ibox {
            margin-bottom: 14px !important;
        }
        .ibox-title {
            min-height: 36px !important;
            padding: 8px 14px !important;
            border-bottom: 1px solid #edf2f7 !important;
        }
        .ibox-title h5 {
            font-size: 13px !important;
            font-weight: 600 !important;
            margin: 0 !important;
            line-height: 1.4 !important;
        }
        .ibox-content {
            padding: 12px 14px !important;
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
            min-height: 100vh !important;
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

        /* Ensure all action buttons inside ibox-tools have bright white text & icons */
        .ibox-tools a.btn,
        .ibox-tools a.btn i {
            color: #ffffff !important;
        }

        /* Global Form Controls & Select2 Polish (Standar PFMEA Compact) */
        .form-group {
            margin-bottom: 0.5rem;
        }
        .form-group label {
            font-size: 11.5px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 2px;
        }
        .form-control {
            height: 29px !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 4px !important;
            font-size: 11.5px !important;
            color: #1e293b !important;
            background-color: #ffffff !important;
            padding: 2px 8px !important;
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out !important;
        }
        textarea.form-control {
            height: auto !important;
        }
        .form-control:focus {
            border-color: #1ab394 !important;
            outline: 0 !important;
            box-shadow: 0 0 0 0.15rem rgba(26, 179, 148, 0.2) !important;
        }
        .form-control:disabled,
        .form-control[readonly] {
            background-color: #f1f5f9 !important;
            border-color: #e2e8f0 !important;
            color: #94a3b8 !important;
            cursor: not-allowed !important;
        }

        /* Direct Photo Thumbnail Preview in Tables */
        .photo-thumb-link {
            display: inline-block;
            text-decoration: none !important;
            line-height: 1;
        }
        .photo-thumb-link:hover img {
            transform: scale(1.12);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2) !important;
            border-color: #1ab394 !important;
        }

        /* Select2 Single Selection Styling */
        .select2-container {
            width: 100% !important;
            display: block !important;
        }
        .select2-container--open {
            z-index: 99999 !important;
        }
        .select2-container .select2-selection--single {
            height: 29px !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 4px !important;
            padding: 1px 8px !important;
            font-size: 11.5px !important;
            background-color: #ffffff !important;
            display: flex !important;
            align-items: center !important;
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out !important;
        }
        .select2-container--default.select2-container--focus .select2-selection--single,
        .select2-container--default.select2-container--open .select2-selection--single {
            border-color: #1ab394 !important;
            outline: 0 !important;
            box-shadow: 0 0 0 0.15rem rgba(26, 179, 148, 0.2) !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 25px !important;
            color: #1e293b !important;
            font-size: 11.5px !important;
            padding-left: 0 !important;
            padding-right: 18px !important;
            font-weight: 500 !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__placeholder {
            color: #64748b !important;
            font-size: 11.5px !important;
            font-weight: 400 !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 27px !important;
            right: 6px !important;
            top: 1px !important;
            width: 16px !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow b {
            border-color: #64748b transparent transparent transparent !important;
            border-width: 4px 4px 0 4px !important;
        }
        .select2-container--default.select2-container--open .select2-selection--single .select2-selection__arrow b {
            border-color: transparent transparent #1ab394 transparent !important;
            border-width: 0 4px 4px 4px !important;
        }
        .select2-dropdown {
            border: 1px solid #cbd5e1 !important;
            border-radius: 4px !important;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.12) !important;
            font-size: 11.5px !important;
            z-index: 99999 !important;
            background-color: #ffffff !important;
        }
        .select2-container--default .select2-search--dropdown {
            padding: 4px 5px !important;
        }
        .select2-container--default .select2-search--dropdown .select2-search__field {
            border: 1px solid #cbd5e1 !important;
            border-radius: 3px !important;
            padding: 3px 6px !important;
            font-size: 11.5px !important;
            height: 25px !important;
            outline: none !important;
        }
        .select2-container--default .select2-search--dropdown .select2-search__field:focus {
            border-color: #1ab394 !important;
        }
        .select2-results__option {
            padding: 4px 8px !important;
            font-size: 11.5px !important;
            line-height: 1.35 !important;
            color: #1e293b !important;
        }
        .select2-results__options {
            max-height: 140px !important;
            overflow-y: auto !important;
        }
        .select2-container--default .select2-results__option--highlighted[aria-selected] {
            background-color: #1ab394 !important;
            color: #ffffff !important;
        }
        .select2-container--default .select2-results__option[aria-selected="true"] {
            background-color: #f1f5f9 !important;
            color: #1e293b !important;
            font-weight: 600 !important;
        }
        .select2-container--default.select2-container--disabled .select2-selection--single {
            background-color: #f1f5f9 !important;
            border-color: #e2e8f0 !important;
            cursor: not-allowed !important;
            opacity: 0.75 !important;
        }
        .select2-container--default.select2-container--disabled .select2-selection--single .select2-selection__rendered {
            color: #94a3b8 !important;
        }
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
                            <i class="fa fa-cube text-navy"></i> CRUSHING VALIDATION SYSTEM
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
    <script src="{{ asset('js/plugins/pace/pace.min.js') }}"></script>
    <script src="{{ asset('js/plugins/select2/select2.full.min.js') }}"></script>
    <script src="{{ asset('js/sweetalert2.all.min.js') }}"></script>

    <script>
        // Ensure Select2 dropdown always opens downwards (never flips above)
        if (typeof $ !== 'undefined' && $.fn.select2 && $.fn.select2.amd) {
            try {
                $.fn.select2.amd.require(['select2/dropdown/attachBody'], function(AttachBody) {
                    var origPosition = AttachBody.prototype._positionDropdown;
                    AttachBody.prototype._positionDropdown = function() {
                        origPosition.apply(this, arguments);

                        if (this.$dropdown && this.$dropdown.hasClass('select2-dropdown--above')) {
                            this.$dropdown.removeClass('select2-dropdown--above').addClass('select2-dropdown--below');
                            this.$container.removeClass('select2-container--above').addClass('select2-container--below');
                            var top = this.$container.offset().top + this.$container.outerHeight(false);
                            this.$dropdownContainer.css('top', top + 'px');
                        }
                    };
                });
            } catch (err) {
                console.warn('Select2 attachBody patch could not be applied:', err);
            }
        }

        // Auto-scroll viewport seamlessly if dropdown extends near bottom of screen
        $(document).on('select2:open', function() {
            setTimeout(function() {
                var $dropdown = $('.select2-dropdown:visible');
                if ($dropdown.length) {
                    var dropdownBottom = $dropdown.offset().top + $dropdown.outerHeight();
                    var windowBottom = $(window).scrollTop() + $(window).height();
                    if (dropdownBottom > windowBottom - 10) {
                        var diff = dropdownBottom - windowBottom + 20;
                        $('html, body').animate({
                            scrollTop: $(window).scrollTop() + diff
                        }, 120);
                    }
                }
            }, 60);
        });

        // SweetAlert Utility Popup (Kotak di Tengah Layar)
        const Toast = Swal.mixin({
            position: 'center',
            showConfirmButton: false,
            timer: 1600,
            timerProgressBar: true,
            width: '350px',
            padding: '24px 20px',
            customClass: {
                popup: 'rounded-lg shadow'
            }
        });

        // Flash Notification Modals (Selaras di tengah layar dengan tombol konfirmasi)
        @if(session('success'))
            Swal.fire({
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                icon: 'success',
                confirmButtonColor: '#1ab394',
                confirmButtonText: '<i class="fa fa-check"></i> OK',
                timer: 3500,
                timerProgressBar: true,
                customClass: {
                    confirmButton: 'btn btn-primary px-4 py-2 font-bold'
                },
                buttonsStyling: false
            });
        @endif
        @if(session('error'))
            Swal.fire({
                title: 'Gagal!',
                text: "{{ session('error') }}",
                icon: 'error',
                confirmButtonColor: '#ed5565',
                confirmButtonText: 'Tutup',
                customClass: {
                    confirmButton: 'btn btn-danger px-4 py-2 font-bold'
                },
                buttonsStyling: false
            });
        @endif
        @if(session('warning'))
            Swal.fire({
                title: 'Peringatan!',
                text: "{{ session('warning') }}",
                icon: 'warning',
                confirmButtonColor: '#f8ac59',
                confirmButtonText: 'Mengerti',
                customClass: {
                    confirmButton: 'btn btn-warning px-4 py-2 font-bold'
                },
                buttonsStyling: false
            });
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
                    var $this = $(this);
                    if ($this.hasClass('select2-hidden-accessible')) {
                        return;
                    }
                    var minSearch = $this.data('minimum-results-for-search');
                    var options = {
                        width: '100%'
                    };
                    var $modal = $this.closest('.modal');
                    if ($modal.length) {
                        options.dropdownParent = $modal;
                    }
                    if (minSearch !== undefined) {
                        options.minimumResultsForSearch = minSearch;
                    }
                    $this.select2(options);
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