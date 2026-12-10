<!doctype html>
<html lang="en">
  <head>
    <base href="{{ url('/') }}/">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>@yield('title', 'POS Kasir')</title>
    <!-- Simple bar CSS -->
    <link rel="stylesheet" href="css/simplebar.css">
    <!-- Fonts CSS -->
    <link href="https://fonts.googleapis.com/css2?family=Overpass:ital,wght@0,100;0,200;0,300;0,400;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <!-- Icons CSS -->
    <link rel="stylesheet" href="css/feather.css">
    <!-- App CSS -->
    <link rel="stylesheet" href="css/app-light.css" id="lightTheme">
    <link rel="stylesheet" href="css/app-dark.css" id="darkTheme" disabled>
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
  </head>
  <body class="horizontal light">
    <div class="wrapper">
      <nav class="navbar navbar-expand-lg navbar-light bg-white flex-row border-bottom shadow pos-navbar">
        <div class="container-fluid">
          <a class="navbar-brand mx-lg-1 mr-3" href="{{ route('cashier.index') }}">
            <svg version="1.1" id="logo" class="navbar-brand-img brand-sm" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 120 120" xml:space="preserve">
              <g>
                <polygon class="st0" points="78,105 15,105 24,87 87,87 	" />
                <polygon class="st0" points="96,69 33,69 42,51 105,51 	" />
                <polygon class="st0" points="78,33 15,33 24,15 87,15 	" />
              </g>
            </svg>
          </a>
          <button class="navbar-toggler mt-2 mr-auto toggle-sidebar text-muted" type="button" data-toggle="collapse" data-target="#posNavbarContent" aria-controls="posNavbarContent" aria-expanded="false" aria-label="Toggle navigation">
            <i class="fe fe-menu navbar-toggler-icon"></i>
          </button>

          <div class="collapse navbar-collapse" id="posNavbarContent">
            <ul class="navbar-nav mr-auto">
              <li class="nav-item {{ request()->routeIs('cashier.index') ? 'active' : '' }}">
                <a class="nav-link pl-lg-2" href="{{ route('cashier.index') }}">
                  <i class="fe fe-shopping-cart fe-14 mr-1"></i><span>POS Kasir</span>
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link pl-lg-2" href="{{ route('cashier.history') }}">
                  <i class="fe fe-list fe-14 mr-1"></i><span>Daftar Penjualan</span>
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link pl-lg-2" href="{{ route('products.index') }}">
                  <i class="fe fe-box fe-14 mr-1"></i><span>Daftar Barang</span>
                </a>
              </li>
            </ul>

            <ul class="navbar-nav ml-auto align-items-lg-center">
              <li class="nav-item mr-2">
                <a class="nav-link pl-lg-2" href="{{ auth()->user()?->isSuperAdmin() ? route('admin.dashboard') : route('dashboard') }}">
                  <i class="fe fe-home fe-14 mr-1"></i><span>Dashboard</span>
                </a>
              </li>
              <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle text-muted pr-0 d-flex align-items-center" href="#" id="posUserDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  <span class="avatar avatar-sm mr-2">
                    <img src="{{ asset('default.webp') }}" alt="Profile" class="avatar-img rounded-circle">
                  </span>
                  <span>{{ auth()->user()->nama ?? 'User' }}</span>
                </a>
                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="posUserDropdown">
                  @auth
                  <form action="{{ route('logout') }}" method="POST" class="js-logout-form">
                    @csrf
                    <button type="submit" class="dropdown-item text-danger">
                      <i class="fe fe-log-out fe-12 mr-2"></i>Logout
                    </button>
                  </form>
                  @endauth
                </div>
              </li>
            </ul>
          </div>
        </div>
      </nav>

      @yield('content')
    </div> <!-- .wrapper -->

    <script src="js/jquery.min.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="js/moment.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/simplebar.min.js"></script>
    <script src="js/tinycolor-min.js"></script>
    <script src="js/config.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
      document.addEventListener('DOMContentLoaded', function () {
        $(document).on('submit', '.js-logout-form', function (e) {
          var form = this;
          if (form.dataset.confirmed === '1') return;
          e.preventDefault();

          if (typeof Swal === 'undefined') {
            if (confirm('Apakah Anda yakin ingin keluar dari sistem?')) {
              form.dataset.confirmed = '1';
              form.submit();
            }
            return;
          }

          Swal.fire({
            title: 'Konfirmasi Logout',
            text: 'Apakah Anda yakin ingin keluar dari sistem?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Logout',
            cancelButtonText: 'Batal'
          }).then(function (result) {
            if (result.isConfirmed) {
              form.dataset.confirmed = '1';
              form.submit();
            }
          });
        });
      });
    </script>
    <script src="js/apps.js"></script>
    @include('templates.partials.feather_svg')
  </body>
</html>

