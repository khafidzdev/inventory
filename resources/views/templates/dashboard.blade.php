<!doctype html>
<html lang="en">
  <head>
    <base href="{{ url('/') }}/">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>@yield('title', 'Dashboard')</title>
    <!-- Simple bar CSS -->
    <link rel="stylesheet" href="css/simplebar.css">
    <!-- Fonts CSS -->
    <link href="https://fonts.googleapis.com/css2?family=Overpass:ital,wght@0,100;0,200;0,300;0,400;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <!-- Icons CSS -->
    <link rel="stylesheet" href="css/feather.css">
    <link rel="stylesheet" href="css/dataTables.bootstrap4.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap4.min.css">
    <!-- App CSS -->
    <link rel="stylesheet" href="css/app-light.css" id="lightTheme">
    <link rel="stylesheet" href="css/app-dark.css" id="darkTheme" disabled>
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
  </head>
  <body class="vertical  light  ">
    <div class="wrapper">
      <nav class="topnav navbar navbar-light">
        <button type="button" class="navbar-toggler text-muted mt-2 p-0 mr-3 collapseSidebar">
          <i class="fe fe-menu navbar-toggler-icon"></i>
        </button>
        <ul class="nav">
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-muted pr-0" href="#" id="navbarDropdownMenuLink" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              <span class="avatar avatar-sm mt-2">
                <img src="{{ asset('default.webp') }}" alt="Profile" class="avatar-img rounded-circle">
              </span>
            </a>
            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdownMenuLink">
              <a class="dropdown-item" href="#">Profile</a> 
              <a class="dropdown-item" href="#">Settings</a>
              @auth
              <div class="dropdown-divider"></div>
              <form action="{{ route('logout') }}" method="POST" class="d-inline js-logout-form">
                @csrf
                <button type="submit" class="dropdown-item text-danger border-0 bg-transparent">
                  <i class="fe fe-log-out fe-12 mr-2"></i>Logout
                </button>
              </form>
              @endauth
            </div>
          </li>
        </ul>
      </nav>
      <aside class="sidebar-left border-right bg-white shadow" id="leftSidebar" data-simplebar>
        <a href="#" class="btn collapseSidebar toggle-btn d-lg-none text-muted ml-2 mt-3" data-toggle="toggle">
          <i class="fe fe-x"><span class="sr-only"></span></i>
        </a>
        <nav class="vertnav navbar navbar-light">
          <!-- nav bar -->
          <div class="w-100 mb-4 d-flex">
            <a class="navbar-brand mx-auto mt-2 flex-fill text-center" href="{{ auth()->user()?->isSuperAdmin() ? route('admin.dashboard') : route('dashboard') }}">
              <svg version="1.1" id="logo" class="navbar-brand-img brand-sm" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 120 120" xml:space="preserve">
                <g>
                  <polygon class="st0" points="78,105 15,105 24,87 87,87 	" />
                  <polygon class="st0" points="96,69 33,69 42,51 105,51 	" />
                  <polygon class="st0" points="78,33 15,33 24,15 87,15 	" />
                </g>
              </svg>
            </a>
          </div>
          <ul class="navbar-nav flex-fill w-100 mb-2" id="sidebarMenu">
            <li class="nav-item {{ request()->routeIs('admin.dashboard') || request()->routeIs('dashboard') ? 'active' : '' }}">
              <a class="nav-link" href="{{ auth()->user()?->isSuperAdmin() ? route('admin.dashboard') : route('dashboard') }}">
                <i class="fe fe-home fe-16"></i>
                <span class="ml-3 item-text">Dashboard</span>
              </a>
            </li>
            @auth
            @php
              $user = auth()->user();
              $isSalesActive = request()->routeIs('cashier.*');
              $isCustomerActive = request()->routeIs('customers.*');
              $isPurchaseActive = request()->routeIs('purchases.*');
              $isItemActive = request()->routeIs('products.*') || request()->routeIs('categories.*') || request()->routeIs('units.*');
              $isSupplierActive = request()->routeIs('suppliers.*');
              $isExpenseActive = request()->routeIs('expenses.*') || request()->routeIs('expense-categories.*');
              $isReportActive = request()->routeIs('reports.*');
              $isSettingActive = request()->routeIs('admin.users*') || request()->routeIs('admin.profile*');
            @endphp
            <li class="nav-item dropdown {{ $isSalesActive ? 'active' : '' }}">
              <a href="#salesMenu" data-toggle="collapse" aria-expanded="{{ $isSalesActive ? 'true' : 'false' }}" class="dropdown-toggle nav-link">
                <i class="fe fe-shopping-cart fe-16"></i>
                <span class="ml-3 item-text">Penjualan</span>
              </a>
              <ul class="collapse list-unstyled pl-4 w-100 {{ $isSalesActive ? 'show' : '' }}" id="salesMenu" data-parent="#sidebarMenu">
                @if($user?->canAccessPos())
                <li class="nav-item {{ request()->routeIs('cashier.index') ? 'active' : '' }}">
                  <a class="nav-link pl-3" href="{{ route('cashier.index') }}">
                    <i class="fe fe-monitor fe-14"></i>
                    <span class="ml-2 item-text">POS</span>
                  </a>
                </li>
                @endif
                <li class="nav-item {{ request()->routeIs('cashier.history') || request()->routeIs('cashier.show') ? 'active' : '' }}">
                  <a class="nav-link pl-3" href="{{ route('cashier.history') }}">
                    <i class="fe fe-list fe-14"></i>
                    <span class="ml-2 item-text">Daftar Penjualan</span>
                  </a>
                </li>
              </ul>
            </li>

            @if($user?->canAccessPos())
            <li class="nav-item dropdown {{ $isCustomerActive ? 'active' : '' }}">
              <a href="#customerMenu" data-toggle="collapse" aria-expanded="{{ $isCustomerActive ? 'true' : 'false' }}" class="dropdown-toggle nav-link">
                <i class="fe fe-users fe-16"></i>
                <span class="ml-3 item-text">Pelanggan</span>
              </a>
              <ul class="collapse list-unstyled pl-4 w-100 {{ $isCustomerActive ? 'show' : '' }}" id="customerMenu" data-parent="#sidebarMenu">
                <li class="nav-item {{ request()->routeIs('customers.index') || request()->routeIs('customers.create') || request()->routeIs('customers.edit') ? 'active' : '' }}">
                  <a class="nav-link pl-3" href="{{ route('customers.index') }}">
                    <i class="fe fe-list fe-14"></i>
                    <span class="ml-2 item-text">Daftar Pelanggan</span>
                  </a>
                </li>
                <li class="nav-item {{ request()->routeIs('customers.import*') ? 'active' : '' }}">
                  <a class="nav-link pl-3" href="{{ route('customers.import') }}">
                    <i class="fe fe-upload fe-14"></i>
                    <span class="ml-2 item-text">Impor Pelanggan</span>
                  </a>
                </li>
              </ul>
            </li>
            @endif

            @if($user?->canManageInventory())
            <li class="nav-item dropdown {{ $isPurchaseActive ? 'active' : '' }}">
              <a href="#purchaseMenu" data-toggle="collapse" aria-expanded="{{ $isPurchaseActive ? 'true' : 'false' }}" class="dropdown-toggle nav-link">
                <i class="fe fe-shopping-bag fe-16"></i>
                <span class="ml-3 item-text">Pembelian</span>
              </a>
              <ul class="collapse list-unstyled pl-4 w-100 {{ $isPurchaseActive ? 'show' : '' }}" id="purchaseMenu" data-parent="#sidebarMenu">
                <li class="nav-item {{ request()->routeIs('purchases.*') ? 'active' : '' }}">
                  <a class="nav-link pl-3" href="{{ route('purchases.index') }}">
                    <i class="fe fe-file-text fe-14"></i>
                    <span class="ml-2 item-text">Daftar Pembelian</span>
                  </a>
                </li>
              </ul>
            </li>
            @endif

            <li class="nav-item dropdown {{ $isItemActive ? 'active' : '' }}">
              <a href="#itemMenu" data-toggle="collapse" aria-expanded="{{ $isItemActive ? 'true' : 'false' }}" class="dropdown-toggle nav-link">
                <i class="fe fe-box fe-16"></i>
                <span class="ml-3 item-text">Barang</span>
              </a>
              <ul class="collapse list-unstyled pl-4 w-100 {{ $isItemActive ? 'show' : '' }}" id="itemMenu" data-parent="#sidebarMenu">
                <li class="nav-item {{ request()->routeIs('products.index') || request()->routeIs('products.create') || request()->routeIs('products.edit') ? 'active' : '' }}">
                  <a class="nav-link pl-3" href="{{ route('products.index') }}">
                    <i class="fe fe-package fe-14"></i>
                    <span class="ml-2 item-text">Daftar Barang</span>
                  </a>
                </li>
                @if($user?->canManageInventory())
                <li class="nav-item {{ request()->routeIs('products.import*') ? 'active' : '' }}">
                  <a class="nav-link pl-3" href="{{ route('products.import') }}">
                    <i class="fe fe-upload fe-14"></i>
                    <span class="ml-2 item-text">Impor Barang</span>
                  </a>
                </li>
                <li class="nav-item {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                  <a class="nav-link pl-3" href="{{ route('categories.index') }}">
                    <i class="fe fe-tag fe-14"></i>
                    <span class="ml-2 item-text">Daftar Kategori</span>
                  </a>
                </li>
                <li class="nav-item {{ request()->routeIs('units.*') ? 'active' : '' }}">
                  <a class="nav-link pl-3" href="{{ route('units.index') }}">
                    <i class="fe fe-layers fe-14"></i>
                    <span class="ml-2 item-text">Daftar Satuan</span>
                  </a>
                </li>
                @endif
              </ul>
            </li>

            @if($user?->canManageInventory())
            <li class="nav-item dropdown {{ $isSupplierActive ? 'active' : '' }}">
              <a href="#supplierMenu" data-toggle="collapse" aria-expanded="{{ $isSupplierActive ? 'true' : 'false' }}" class="dropdown-toggle nav-link">
                <i class="fe fe-truck fe-16"></i>
                <span class="ml-3 item-text">Supplier</span>
              </a>
              <ul class="collapse list-unstyled pl-4 w-100 {{ $isSupplierActive ? 'show' : '' }}" id="supplierMenu" data-parent="#sidebarMenu">
                <li class="nav-item {{ request()->routeIs('suppliers.index') || request()->routeIs('suppliers.create') || request()->routeIs('suppliers.edit') ? 'active' : '' }}">
                  <a class="nav-link pl-3" href="{{ route('suppliers.index') }}">
                    <i class="fe fe-list fe-14"></i>
                    <span class="ml-2 item-text">Daftar Supplier</span>
                  </a>
                </li>
                <li class="nav-item {{ request()->routeIs('suppliers.import*') ? 'active' : '' }}">
                  <a class="nav-link pl-3" href="{{ route('suppliers.import') }}">
                    <i class="fe fe-upload fe-14"></i>
                    <span class="ml-2 item-text">Impor Supplier</span>
                  </a>
                </li>
              </ul>
            </li>
            @endif

            @if($user?->canManageInventory())
            <li class="nav-item dropdown {{ $isExpenseActive ? 'active' : '' }}">
              <a href="#expenseMenu" data-toggle="collapse" aria-expanded="{{ $isExpenseActive ? 'true' : 'false' }}" class="dropdown-toggle nav-link">
                <i class="fe fe-minus-circle fe-16"></i>
                <span class="ml-3 item-text">Biaya Operasional</span>
              </a>
              <ul class="collapse list-unstyled pl-4 w-100 {{ $isExpenseActive ? 'show' : '' }}" id="expenseMenu" data-parent="#sidebarMenu">
                <li class="nav-item {{ request()->routeIs('expenses.*') ? 'active' : '' }}">
                  <a class="nav-link pl-3" href="{{ route('expenses.index') }}">
                    <i class="fe fe-file-text fe-14"></i>
                    <span class="ml-2 item-text">Daftar Biaya</span>
                  </a>
                </li>
                <li class="nav-item {{ request()->routeIs('expense-categories.*') ? 'active' : '' }}">
                  <a class="nav-link pl-3" href="{{ route('expense-categories.index') }}">
                    <i class="fe fe-tag fe-14"></i>
                    <span class="ml-2 item-text">Daftar Kategori</span>
                  </a>
                </li>
              </ul>
            </li>
            @endif

            <li class="nav-item dropdown {{ $isReportActive ? 'active' : '' }}">
              <a href="#reportMenu" data-toggle="collapse" aria-expanded="{{ $isReportActive ? 'true' : 'false' }}" class="dropdown-toggle nav-link">
                <i class="fe fe-bar-chart-2 fe-16"></i>
                <span class="ml-3 item-text">Laporan</span>
              </a>
              <ul class="collapse list-unstyled pl-4 w-100 {{ $isReportActive ? 'show' : '' }}" id="reportMenu" data-parent="#sidebarMenu">
                @if($user?->isSuperAdmin())
                <li class="nav-item {{ request()->routeIs('reports.profit-loss') ? 'active' : '' }}">
                  <a class="nav-link pl-3" href="{{ route('reports.profit-loss') }}">
                    <i class="fe fe-dollar-sign fe-14"></i>
                    <span class="ml-2 item-text">Lap. Untung &amp; Rugi</span>
                  </a>
                </li>
                @endif
                @if($user?->canAccessPos())
                <li class="nav-item {{ request()->routeIs('reports.shifts') ? 'active' : '' }}">
                  <a class="nav-link pl-3" href="{{ route('reports.shifts') }}">
                    <i class="fe fe-clock fe-14"></i>
                    <span class="ml-2 item-text">Lap. Shift</span>
                  </a>
                </li>
                <li class="nav-item {{ request()->routeIs('reports.sales') ? 'active' : '' }}">
                  <a class="nav-link pl-3" href="{{ route('reports.sales') }}">
                    <i class="fe fe-trending-up fe-14"></i>
                    <span class="ml-2 item-text">Lap. Penjualan</span>
                  </a>
                </li>
                @endif
                @if($user?->canManageInventory())
                <li class="nav-item {{ request()->routeIs('reports.purchases') ? 'active' : '' }}">
                  <a class="nav-link pl-3" href="{{ route('reports.purchases') }}">
                    <i class="fe fe-shopping-bag fe-14"></i>
                    <span class="ml-2 item-text">Lap. Pembelian</span>
                  </a>
                </li>
                <li class="nav-item {{ request()->routeIs('reports.expenses') ? 'active' : '' }}">
                  <a class="nav-link pl-3" href="{{ route('reports.expenses') }}">
                    <i class="fe fe-minus-circle fe-14"></i>
                    <span class="ml-2 item-text">Lap. Pengeluaran</span>
                  </a>
                </li>
                <li class="nav-item {{ request()->routeIs('reports.expired') ? 'active' : '' }}">
                  <a class="nav-link pl-3" href="{{ route('reports.expired') }}">
                    <i class="fe fe-alert-circle fe-14"></i>
                    <span class="ml-2 item-text">Lap. Item Kadaluarsa</span>
                  </a>
                </li>
                @endif
                <li class="nav-item {{ request()->routeIs('reports.stock') ? 'active' : '' }}">
                  <a class="nav-link pl-3" href="{{ route('reports.stock') }}">
                    <i class="fe fe-clipboard fe-14"></i>
                    <span class="ml-2 item-text">Lap. Stok</span>
                  </a>
                </li>
              </ul>
            </li>

            @if($user?->isSuperAdmin())
            <li class="nav-item dropdown {{ $isSettingActive ? 'active' : '' }}">
              <a href="#settingMenu" data-toggle="collapse" aria-expanded="{{ $isSettingActive ? 'true' : 'false' }}" class="dropdown-toggle nav-link">
                <i class="fe fe-settings fe-16"></i>
                <span class="ml-3 item-text">Setting</span>
              </a>
              <ul class="collapse list-unstyled pl-4 w-100 {{ $isSettingActive ? 'show' : '' }}" id="settingMenu" data-parent="#sidebarMenu">
                <li class="nav-item {{ request()->routeIs('admin.profile*') ? 'active' : '' }}">
                  <a class="nav-link pl-3" href="{{ route('admin.profile') }}">
                    <i class="fe fe-user fe-14"></i>
                    <span class="ml-2 item-text">Profile</span>
                  </a>
                </li>
                <li class="nav-item {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
                  <a class="nav-link pl-3" href="{{ route('admin.users') }}">
                    <i class="fe fe-users fe-14"></i>
                    <span class="ml-2 item-text">User</span>
                  </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link pl-3" href="{{ route('admin.backup-database') }}">
                    <i class="fe fe-database fe-14"></i>
                    <span class="ml-2 item-text">Backup Database</span>
                  </a>
                </li>
              </ul>
            </li>
            @endif
            @endauth
          </ul>
        </nav>
      </aside>
      @yield('content')
    </div> <!-- .wrapper -->
    <script src="js/jquery.min.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="js/moment.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/simplebar.min.js"></script>
    <script src='js/jquery.stickOnScroll.js'></script>
    <script src="js/tinycolor-min.js"></script>
    <script src="js/config.js"></script>
    <script src="js/Chart.min.js"></script>
    <script>
      Chart.defaults.global.defaultFontFamily = base.defaultFontFamily;
      Chart.defaults.global.defaultFontColor = colors.mutedColor;
    </script>
    <script src='js/jquery.dataTables.min.js'></script>
    <script src='js/dataTables.bootstrap4.min.js'></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap4.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.colVis.min.js"></script>
    <script>
      if ($('#dataTable-1').length) {
        var bulkDeleteUrl = $('#dataTable-1').data('bulk-delete-url');
        var noExport = Boolean($('#dataTable-1').data('no-export'));
        var reportExport = Boolean($('#dataTable-1').data('report-export'));
        var hasCheckboxCol = $('#dataTable-1 thead th').first().find('#selectAllRows').length > 0;
        var lastHeader = $('#dataTable-1 thead th').last().text().trim().toLowerCase();
        var hasActionCol = (lastHeader === 'action' || lastHeader === 'aksi');

        var columnDefs = [{ orderable: false, targets: -1 }];
        if (hasCheckboxCol) {
          columnDefs.push({ orderable: false, targets: 0 });
        }

        var dtOptions = {
          autoWidth: true,
          "lengthMenu": [
            [16, 32, 64, -1],
            [16, 32, 64, "All"]
          ],
          columnDefs: columnDefs
        };

        if ($.fn.dataTable && $.fn.dataTable.Buttons) {
          var exportSelector = ':visible';
          var colvisSelector = '';
          if (hasCheckboxCol && hasActionCol) {
            exportSelector = ':visible:not(:first-child):not(:last-child)';
            colvisSelector = ':not(:first-child):not(:last-child)';
          } else if (hasCheckboxCol) {
            exportSelector = ':visible:not(:first-child)';
            colvisSelector = ':not(:first-child)';
          } else if (hasActionCol) {
            exportSelector = ':visible:not(:last-child)';
            colvisSelector = ':not(:last-child)';
          }

          var exportOpts = { columns: exportSelector };
          var buttonsList = [];

          if (bulkDeleteUrl) {
            buttonsList.push({
              text: 'Delete',
              className: 'dt-bulk-delete-btn d-none',
              action: function () {
                var selectedIds = $('.row-checkbox:checked').map(function () { return this.value; }).get();
                if (!selectedIds.length) return;

                var submitBulkDelete = function () {
                  var form = document.createElement('form');
                  form.method = 'POST';
                  form.action = bulkDeleteUrl;

                  var csrf = document.createElement('input');
                  csrf.type = 'hidden';
                  csrf.name = '_token';
                  csrf.value = '{{ csrf_token() }}';
                  form.appendChild(csrf);

                  var method = document.createElement('input');
                  method.type = 'hidden';
                  method.name = '_method';
                  method.value = 'DELETE';
                  form.appendChild(method);

                  selectedIds.forEach(function (id) {
                    var input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'ids[]';
                    input.value = id;
                    form.appendChild(input);
                  });

                  document.body.appendChild(form);
                  form.submit();
                };

                if (typeof Swal === 'undefined') {
                  if (confirm('Hapus ' + selectedIds.length + ' data yang dipilih?')) {
                    submitBulkDelete();
                  }
                  return;
                }

                Swal.fire({
                  title: 'Hapus ' + selectedIds.length + ' Data Terpilih?',
                  text: 'Data yang dihapus tidak dapat dikembalikan.',
                  icon: 'warning',
                  showCancelButton: true,
                  confirmButtonColor: '#dc3545',
                  cancelButtonColor: '#6c757d',
                  confirmButtonText: 'Ya, Hapus',
                  cancelButtonText: 'Batal'
                }).then(function (result) {
                  if (result.isConfirmed) {
                    submitBulkDelete();
                  }
                });
              }
            });
          }

          if (reportExport) {
            buttonsList.push({
              extend: 'collection',
              text: '<i class="fe fe-menu fe-12 mr-1"></i>Export',
              className: 'btn-primary',
              buttons: [
                { extend: 'excel', text: '<i class="fe fe-file-text fe-12 mr-2 text-success"></i>Excel', exportOptions: exportOpts },
                { extend: 'pdf', text: '<i class="fe fe-file fe-12 mr-2 text-danger"></i>PDF', exportOptions: exportOpts }
              ]
            });
          } else if (!noExport) {
            buttonsList.push(
              { extend: 'copy', text: 'Copy', exportOptions: exportOpts },
              { extend: 'excel', text: 'Excel', exportOptions: exportOpts },
              { extend: 'pdf', text: 'PDF', exportOptions: exportOpts },
              { extend: 'print', text: 'Print', exportOptions: exportOpts },
              { extend: 'csv', text: 'CSV', exportOptions: exportOpts },
              colvisSelector ? { extend: 'colvis', text: 'Columns', columns: colvisSelector, collectionLayout: 'two-column' } : { extend: 'colvis', text: 'Columns', collectionLayout: 'two-column' }
            );
          }

          if (buttonsList.length) {
            dtOptions.dom = "<'row align-items-center mb-2'<'col-sm-12 col-md-4'l><'col-sm-12 col-md-8 d-flex justify-content-md-end align-items-center flex-wrap'Bf>>rt<'row mt-2'<'col-md-6'i><'col-md-6'p>>";
            dtOptions.buttons = buttonsList;
          }
        }

        $('#dataTable-1').DataTable(dtOptions);

        // sinkronisasi ceklis semua & tampil/sembunyikan tombol Delete
        var syncBulkDeleteButton = function () {
          var total = $('.row-checkbox').length;
          var checked = $('.row-checkbox:checked').length;
          $('.dt-bulk-delete-btn').toggleClass('d-none', checked === 0);
          $('#selectAllRows').prop('checked', total > 0 && checked === total);
        };

        $(document).on('change', '#selectAllRows', function () {
          $('.row-checkbox').prop('checked', this.checked);
          syncBulkDeleteButton();
        });

        $(document).on('change', '.row-checkbox', syncBulkDeleteButton);
      }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
      document.addEventListener('DOMContentLoaded', function () {
        // konfirmasi logout dengan SweetAlert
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

        // konfirmasi hapus data dengan SweetAlert
        $(document).on('click', '.btn-delete', function () {
          var url = $(this).data('url');
          var name = $(this).data('name') || 'data ini';
          var count = parseInt($(this).data('products-count') || 0, 10);
          var warning = $(this).data('warning') || 'Tindakan ini tidak dapat dibatalkan.';

          if (count > 0) {
            if (typeof Swal !== 'undefined') {
              Swal.fire({
                icon: 'error',
                title: 'Tidak Dapat Dihapus',
                text: 'Data "' + name + '" sedang digunakan oleh ' + count + ' produk.'
              });
            } else {
              alert('Data "' + name + '" sedang digunakan oleh ' + count + ' produk.');
            }
            return;
          }

          var submitDelete = function () {
            var form = document.createElement('form');
            form.method = 'POST';
            form.action = url;

            var csrf = document.createElement('input');
            csrf.type = 'hidden';
            csrf.name = '_token';
            csrf.value = '{{ csrf_token() }}';

            var method = document.createElement('input');
            method.type = 'hidden';
            method.name = '_method';
            method.value = 'DELETE';

            form.appendChild(csrf);
            form.appendChild(method);
            document.body.appendChild(form);
            form.submit();
          };

          if (typeof Swal === 'undefined') {
            if (confirm('Apakah Anda yakin ingin menghapus "' + name + '"?')) {
              submitDelete();
            }
            return;
          }

          Swal.fire({
            title: 'Hapus "' + name + '"?',
            text: warning,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
          }).then(function (result) {
            if (result.isConfirmed) {
              submitDelete();
            }
          });
        });
      });
    </script>
    <script>
      document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.custom-file-input').forEach(function (input) {
          var wrapper = input.closest('.custom-file');
          if (!wrapper || wrapper.dataset.dropzoneInit === '1') {
            return;
          }
          wrapper.dataset.dropzoneInit = '1';

          var label = wrapper.querySelector('.custom-file-label');
          var defaultText = label ? label.textContent.trim() : 'Pilih file...';

          input.addEventListener('change', function () {
            if (!label) return;
            label.textContent = (input.files && input.files.length) ? input.files[0].name : defaultText;
          });

          ['dragenter', 'dragover'].forEach(function (evtName) {
            wrapper.addEventListener(evtName, function (e) {
              e.preventDefault();
              e.stopPropagation();
              wrapper.classList.add('is-dragover');
            });
          });

          ['dragleave', 'drop'].forEach(function (evtName) {
            wrapper.addEventListener(evtName, function (e) {
              e.preventDefault();
              e.stopPropagation();
              wrapper.classList.remove('is-dragover');
            });
          });

          wrapper.addEventListener('drop', function (e) {
            var files = e.dataTransfer ? e.dataTransfer.files : null;
            if (!files || !files.length) {
              return;
            }
            if (typeof DataTransfer !== 'undefined') {
              var dt = new DataTransfer();
              for (var i = 0; i < files.length; i++) {
                dt.items.add(files[i]);
                if (!input.multiple) break;
              }
              input.files = dt.files;
            }
            input.dispatchEvent(new Event('change', { bubbles: true }));
          });
        });
      });
    </script>
    <script src="js/apps.js"></script>
    @include('templates.partials.feather_svg')
  </body>
</html>