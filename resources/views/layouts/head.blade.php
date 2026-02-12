<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>@yield('title', 'My App')</title>
    <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
      <script src="{{ asset('assets/js/core/jquery-3.7.1.min.js') }}"></script>
    <link rel="icon" href="../assets/img/kaiadmin/favicon.ico" type="image/x-icon" />
    <link rel="icon" href="{{ asset('assets/img/kaiadmin/favicon.ico') }}" type="image/x-icon" />

    <!-- Fonts and icons -->
    <script src="{{ asset('assets/js/plugin/webfont/webfont.min.js') }}"></script>
    <script>
        WebFont.load({
            google: {
                families: ["Public Sans:300,400,500,600,700"]
            },
            custom: {
                families: [
                    "Font Awesome 5 Solid",
                    "Font Awesome 5 Regular",
                    "Font Awesome 5 Brands",
                    "simple-line-icons",
                ],
                urls: ["{{ asset('assets/css/fonts.min.css') }}"],
            },
            active: function() {
                sessionStorage.fonts = true;
            },
        });
    </script>
    <!-- Sweet Alert -->
    <script src="{{ asset('assets/js/plugin/sweetalert/sweetalert.min.js') }}"></script>
    <!-- Datatables -->
    <script src="{{ asset('assets/js/plugin/datatables/datatables.min.js') }}"></script>
   
      <script src="{{ asset('assets/js/plugin/select2/select2.full.min.js') }}"></script>

<script>
    $('#addProductModal').on('shown.bs.modal', function () {
        $('.select2-me').select2({
            dropdownParent: $('#addProductModal'),
            width: '100%',
            allowClear: true
        });
    });
</script>

    <!-- CSS Files -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/plugins.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/kaiadmin.min.css') }}" />

    <!-- CSS Just for demo purpose, don't include it in your project -->
    <link rel="stylesheet" href="{{ asset('assets/css/demo.css') }}" />


    <style>
        /* Sidebar main background */
        .sidebar,
        .sidebar-wrapper,
        .sidebar-content,
        .logo-header {
            background-color: #ffffff !important;
        }

        /* Nav items text color (dark for white bg) */
        .sidebar .nav-item a,
        .sidebar .nav-item p,
        .sidebar .sub-item {
            color: #1f2937 !important;
        }

        /* Icons color */
        .sidebar i {
            color: #1f2937 !important;
        }

        /* Active / Hover state */
        .sidebar .nav-item.active>a,
        .sidebar .nav-item a:hover {
            background-color: #f3f4f6 !important;
            color: #111827 !important;
        }

        /* Section heading */
        .sidebar .nav-section h4,
        .sidebar .nav-section span {
            color: #6b7280 !important;
        }

        /* Badges visibility */
        .sidebar .badge {
            background-color: #2563eb !important;
            color: #fff !important;
        }


        /* Logo header background white */
        .logo-header,
        .sidebar-logo {
            background-color: #ffffff !important;
        }

        /* Agar data-background-color="dark" apply ho raha ho */
        .logo-header[data-background-color="dark"] {
            background-color: #ffffff !important;
        }

        /* Icon & text color dark for white bg */
        .logo-header .logo,
        .logo-header i {
            color: #1f2937 !important;
        }

        /* Toggle buttons visible */
        .logo-header .btn-toggle i {
            color: #1f2937 !important;
        }
    </style>



    <style>
        .mt {
            margin-top: -20px;
        }

        .card-title {
            font-size: 14px;
        }

        .page-header {
            margin-left: -60px;
            margin-top: -21px;
        }

        .card-width {
            padding: 4px 14px !important;
        }

        .small-label {
            font-size: 13px !important;
            margin-bottom: 3px;
            display: block;
            margin-top: -10px;
        }

        .small-form {
            padding: 4px 18px !important;
        }

        /* Desktop & Tablet */
        @media (min-width: 768px) {
            .custom-row {
                margin-left: -27px;
                margin-right: -27px;
            }
        }

        /* Mobile */
        @media (max-width: 767px) {
            .custom-row {
                margin-left: -25px;
                margin-right: -25px;
            }

            .header-mobile {
                margin-left: -14px;
                margin-top: -30px;
            }

            .small-label {
                font-size: 12px !important;
                margin-top: 10px;
            }

            .mt-mobile {
                margin-top: -16px;
            }
        }
    </style>
    {{-- second section css --}}
    <style>
        .compact-card-top {
            margin-top: -10px;
        }

        /* Card Header */
        .compact-card .card-header {
            padding: 6px 10px;
        }

        /* Card Title */
        .compact-card .card-title {
            font-size: 14px;
        }

        /* Card Body */
        .compact-card .card-body {
            padding: 8px;
        }

        /* Table */
        .compact-card table {
            font-size: 13px;
        }

        /* Table head */
        .compact-card thead th {
            padding: 6px;
            font-size: 12px;
        }

        /* Table body */
        .compact-card tbody td {
            padding: 6px;
            vertical-align: middle;
        }

        /* Badge */
        .compact-card .badge {
            font-size: 11px;
            padding: 4px 10px;
        }

        /* Action buttons */
        .compact-card .btn-sm {
            padding: 2px 6px;
            font-size: 11px;
        }


        @media (max-width: 576px) {
            .compact-card table {
                font-size: 12px;
            }

            .compact-card .card-title {
                font-size: 13px;
            }

            .compact-card .badge {
                font-size: 10px;
            }

            .compact-card .btn-sm {
                padding: 2px 5px;
            }
        }
    </style>
    {{-- second section table --}}
    <style>
        #datatables tbody tr td {
            padding: 6px 8px !important;
            font-size: 14px;
            line-height: 1.2;
        }

        #datatables tbody tr {
            height: 38px;
        }

        #datatables .badge {
            padding: 4px 10px;
            font-size: 12px;
        }

        #datatables .btn-sm {
            padding: 4px 8px;
            font-size: 12px;
        }

        .timeline {
            position: relative;
            padding-left: 30px;
        }

        .timeline:before {
            content: '';
            position: absolute;
            left: 15px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #dee2e6;
        }

        .timeline-item {
            position: relative;
            margin-bottom: 20px;
        }

        .timeline-marker {
            position: absolute;
            left: -28px;
            top: 5px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #4e73df;
            border: 2px solid white;
            box-shadow: 0 0 0 3px #4e73df;
        }

        .timeline-content {
            background: white;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .required:after {
            content: " *";
            color: #dc3545;
        }

        .table-hover tbody tr {
            transition: all 0.2s;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(78, 115, 223, 0.05);
            transform: translateX(2px);
        }
      
      /* COLLAPSED SIDEBAR */
body.sidebar-collapsed .sidebar {
    transform: translateX(-260px);
}

/* Optional smooth animation */
.sidebar {
    transition: transform 0.3s ease;
}

/* Mobile fix */
@media (max-width: 991px) {
    body.sidebar-collapsed .sidebar {
        transform: translateX(-100%);
    }
}
      body.sidebar-collapsed .main-panel {
    margin-left: 0;
}


    </style>
  

</head>
