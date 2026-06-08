<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>@yield('title')</title>
    <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport"/>

    <link rel="icon" href="{{ asset('backend') }}/assets/img/kaiadmin/favicon.ico" type="image/x-icon"
    />

    {{-- link cdn font awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    {{-- link cdn Toastr css --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.css">
    {{-- Datatable css --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.8/css/dataTables.dataTables.css" />

    <!-- Fonts and icons -->
    <script src="{{ asset('backend') }}/assets/js/plugin/webfont/webfont.min.js"></script>
    <script>
      WebFont.load({
        google: { families: ["Public Sans:300,400,500,600,700"] },
        custom: {
          families: [
            "Font Awesome 5 Solid",
            "Font Awesome 5 Regular",
            "Font Awesome 5 Brands",
            "simple-line-icons",
          ],
          urls: ["{{ asset('backend') }}/assets/css/fonts.min.css"],
        },
        active: function () {
          sessionStorage.fonts = true;
        },
      });
    </script>

    <!-- CSS Files -->
    <link rel="stylesheet" href="{{ asset('backend') }}/assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="{{ asset('backend') }}/assets/css/plugins.min.css" />
    <link rel="stylesheet" href="{{ asset('backend') }}/assets/css/kaiadmin.min.css" />

    <!-- CSS Just for demo purpose, don't include it in your project -->
    <link rel="stylesheet" href="{{ asset('backend') }}/assets/css/demo.css" />
  </head>
  <body>
    <div class="wrapper">

      <!-- Sidebar -->
      @include('admin.body.sidebar')
      <!-- End Sidebar -->

      <div class="main-panel">
        {{-- navbar starts --}}
        
        @include('admin.body.navbar')

        {{-- navbar ends--}}    

        <div class="container">
          <div class="page-inner">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
              <div>
                <h3 class="fw-bold p-0 mt-2" style="margin-top: -1.5rem">@yield('title')</h3>
              </div>
            </div>
            <div class="row">

                {{-- content wrapper starts --}}
                <div class="content">

                   @yield('content')

                </div>
                {{-- content wrapper starts --}}
            </div>
           
            
          </div>
        </div>

        {{-- footer starts --}}

        @include('admin.body.footer')

        {{-- footer ends --}}
      </div>

    </div>
    <!--   Core JS Files   -->
    <script src="{{ asset('backend') }}/assets/js/core/jquery-3.7.1.min.js"></script>
    <script src="{{ asset('backend') }}/assets/js/core/popper.min.js"></script>
    <script src="{{ asset('backend') }}/assets/js/core/bootstrap.min.js"></script>

    <!-- jQuery Scrollbar -->
    <script src="{{ asset('backend') }}/assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>

    <!-- Chart JS -->
    <script src="{{ asset('backend') }}/assets/js/plugin/chart.js/chart.min.js"></script>

    <!-- jQuery Sparkline -->
    <script src="{{ asset('backend') }}/assets/js/plugin/jquery.sparkline/jquery.sparkline.min.js"></script>

    <!-- Chart Circle -->
    <script src="{{ asset('backend') }}/assets/js/plugin/chart-circle/circles.min.js"></script>

    <!-- Datatables -->
    <script src="{{ asset('backend') }}/assets/js/plugin/datatables/datatables.min.js"></script>

    <!-- Bootstrap Notify -->
    {{-- <script src="{{ asset('backend') }}/assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js"></script> --}}

    <!-- jQuery Vector Maps -->
    <script src="{{ asset('backend') }}/assets/js/plugin/jsvectormap/jsvectormap.min.js"></script>
    <script src="{{ asset('backend') }}/assets/js/plugin/jsvectormap/world.js"></script>

    <!-- Sweet Alert -->
    <script src="{{ asset('backend') }}/assets/js/plugin/sweetalert/sweetalert.min.js"></script>

    <!-- Kaiadmin JS -->
    <script src="{{ asset('backend') }}/assets/js/kaiadmin.min.js"></script>

    <!-- Kaiadmin DEMO methods, don't include it in your project! -->
    <script src="{{ asset('backend') }}/assets/js/setting-demo.js"></script>
    <script src="{{ asset('backend') }}/assets/js/demo.js"></script>

    {{-- Datatable js --}}
    <script src="https://cdn.datatables.net/2.3.8/js/dataTables.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.js"></script>
    <script>
      new DataTable('#myTable', {
        scrollX: true
      });
      
        @if (session('message'))
          toastr.success("{{ session('message') }}")
        @endif
    </script>

    <script>
      $("#lineChart").sparkline([102, 109, 120, 99, 110, 105, 115], {
        type: "line",
        height: "70",
        width: "100%",
        lineWidth: "2",
        lineColor: "#177dff",
        fillColor: "rgba(23, 125, 255, 0.14)",
      });

      $("#lineChart2").sparkline([99, 125, 122, 105, 110, 124, 115], {
        type: "line",
        height: "70",
        width: "100%",
        lineWidth: "2",
        lineColor: "#f3545d",
        fillColor: "rgba(243, 84, 93, .14)",
      });

      $("#lineChart3").sparkline([105, 103, 123, 100, 95, 105, 115], {
        type: "line",
        height: "70",
        width: "100%",
        lineWidth: "2",
        lineColor: "#ffa534",
        fillColor: "rgba(255, 165, 52, .14)",
      });
    </script>
  </body>
</html>
