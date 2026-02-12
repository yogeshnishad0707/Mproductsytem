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

 <!-- Sweet Alert -->
 <script src="{{ asset('assets/js/plugin/sweetalert/sweetalert.min.js') }}"></script>
