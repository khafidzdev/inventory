@extends('templates.dashboard')
@section('title', 'Dashboard')
@section('content')
 <main role="main" class="main-content">
        <div class="container-fluid">
          <div class="row justify-content-center">
            <div class="col-12">
              @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                  <i class="fe fe-check-circle mr-2"></i>{{ session('success') }}
                  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
              @endif

              @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                  <i class="fe fe-alert-triangle mr-2"></i>{{ session('error') }}
                  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
              @endif

              <!-- Card SHIFT -->
              <div class="card shadow border-0 mb-4">
                <div class="card-body py-3">
                  <div class="text-muted small font-weight-bold text-uppercase mb-2">SHIFT</div>
                  <div class="text-center py-2">
                    <div class="font-weight-bold text-dark mb-2" id="liveShiftClock" style="font-size: 0.98rem;">
                      {{ now()->translatedFormat('l, d F Y | H:i:s') }}
                    </div>
                    @if($activeShift)
                      <div class="small text-success mb-2">
                        Shift Aktif (Kas Awal: Rp {{ number_format($activeShift->kas_awal, 0, ',', '.') }})
                      </div>
                      <div class="d-inline-flex">
                        <a href="{{ route('cashier.index') }}" class="btn btn-primary btn-sm mr-2">Buka Kasir</a>
                        <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#endShiftModal">Akhiri Shift</button>
                      </div>
                    @else
                      <button type="button" class="btn btn-primary btn-sm px-3" data-toggle="modal" data-target="#startShiftModal">
                        Mulai Shift
                      </button>
                    @endif
                  </div>
                </div>
              </div>

              <!-- Row 1: 4 Stat Cards (Total) -->
              <div class="row mb-2">
                <div class="col-12 col-sm-6 col-xl-3 mb-3">
                  <div class="card stat-card shadow-sm">
                    <div class="card-body d-flex align-items-center p-3">
                      <div class="stat-icon-sq text-white mr-3" style="background-color: #00c0ef;">
                        <i class="fe fe-shopping-bag" style="font-size: 22px;"></i>
                      </div>
                      <div>
                        <div class="text-muted small text-uppercase">Total Pembelian</div>
                        <div class="font-weight-bold text-dark">Rp {{ number_format($totalPurchases, 0, ',', '.') }}</div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="col-12 col-sm-6 col-xl-3 mb-3">
                  <div class="card stat-card shadow-sm">
                    <div class="card-body d-flex align-items-center p-3">
                      <div class="stat-icon-sq text-white mr-3" style="background-color: #198754;">
                        <i class="fe fe-shopping-cart" style="font-size: 22px;"></i>
                      </div>
                      <div>
                        <div class="text-muted small text-uppercase">Total Penjualan</div>
                        <div class="font-weight-bold text-dark">Rp {{ number_format($totalSales, 0, ',', '.') }}</div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="col-12 col-sm-6 col-xl-3 mb-3">
                  <div class="card stat-card shadow-sm">
                    <div class="card-body d-flex align-items-center p-3">
                      <div class="stat-icon-sq text-white mr-3" style="background-color: #dd4b39;">
                        <i class="fe fe-minus-circle" style="font-size: 22px;"></i>
                      </div>
                      <div>
                        <div class="text-muted small text-uppercase">Total Pengeluaran</div>
                        <div class="font-weight-bold text-dark">Rp {{ number_format($totalExpenses, 0, ',', '.') }}</div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="col-12 col-sm-6 col-xl-3 mb-3">
                  <div class="card stat-card shadow-sm">
                    <div class="card-body d-flex align-items-center p-3">
                      <div class="stat-icon-sq text-white mr-3" style="background-color: #6f42c1;">
                        <i class="fe fe-layers" style="font-size: 22px;"></i>
                      </div>
                      <div>
                        <div class="text-muted small text-uppercase">Total Unit Stok</div>
                        <div class="font-weight-bold text-dark">{{ number_format($totalStockUnits, 0, ',', '.') }} Unit ({{ $totalProducts }} Item)</div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Row 2: 4 Stat Cards (Hari Ini & Peringatan Gudang) -->
              <div class="row mb-2">
                <div class="col-12 col-sm-6 col-xl-3 mb-3">
                  <div class="card stat-card shadow-sm">
                    <div class="card-body d-flex align-items-center p-3">
                      <div class="stat-icon-sq text-white mr-3" style="background-color: #f39c12;">
                        <i class="fe fe-arrow-down-circle" style="font-size: 22px;"></i>
                      </div>
                      <div>
                        <div class="text-muted small text-uppercase">Pembelian Hari Ini</div>
                        <div class="font-weight-bold text-dark">Rp {{ number_format($todayPurchases, 0, ',', '.') }}</div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="col-12 col-sm-6 col-xl-3 mb-3">
                  <div class="card stat-card shadow-sm">
                    <div class="card-body d-flex align-items-center p-3">
                      <div class="stat-icon-sq text-white mr-3" style="background-color: #1b68ff;">
                        <i class="fe fe-trending-up" style="font-size: 22px;"></i>
                      </div>
                      <div>
                        <div class="text-muted small text-uppercase">Penjualan Hari Ini</div>
                        <div class="font-weight-bold text-dark">Rp {{ number_format($todayRevenue, 0, ',', '.') }} ({{ $todayTransactions }} Trx)</div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="col-12 col-sm-6 col-xl-3 mb-3">
                  <div class="card stat-card shadow-sm">
                    <div class="card-body d-flex align-items-center p-3">
                      <div class="stat-icon-sq text-white mr-3" style="background-color: #dc3545;">
                        <i class="fe fe-calendar" style="font-size: 22px;"></i>
                      </div>
                      <div>
                        <div class="text-muted small text-uppercase">Pengeluaran Hari Ini</div>
                        <div class="font-weight-bold text-dark">Rp {{ number_format($todayExpenses, 0, ',', '.') }}</div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="col-12 col-sm-6 col-xl-3 mb-3">
                  <div class="card stat-card shadow-sm">
                    <div class="card-body d-flex align-items-center p-3">
                      <div class="stat-icon-sq text-white mr-3" style="background-color: #fd7e14;">
                        <i class="fe fe-alert-triangle" style="font-size: 22px;"></i>
                      </div>
                      <div>
                        <div class="text-muted small text-uppercase">Stok Habis / Kadaluarsa</div>
                        <div class="font-weight-bold text-dark">{{ $outOfStockCount }} Habis &bull; {{ $expiringCount }} Kadaluarsa</div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Row 3: 4 Colored KPI Cards -->
              <div class="row mb-4">
                <div class="col-12 col-sm-6 col-xl-3 mb-3">
                  <div class="kpi-box shadow-sm" style="background-color: #e91e63;">
                    <div class="p-3 d-flex justify-content-between align-items-center">
                      <div>
                        <div class="h3 font-weight-bold text-white mb-0">{{ $totalCustomers }}</div>
                        <div class="small text-uppercase">Pelanggan</div>
                      </div>
                      <i class="fe fe-users" style="font-size: 36px; opacity: 0.3;"></i>
                    </div>
                    <a href="{{ route('customers.index') }}" class="kpi-box-footer">VIEW <i class="fe fe-arrow-right-circle fe-12 ml-1"></i></a>
                  </div>
                </div>

                <div class="col-12 col-sm-6 col-xl-3 mb-3">
                  <div class="kpi-box shadow-sm" style="background-color: #9c27b0;">
                    <div class="p-3 d-flex justify-content-between align-items-center">
                      <div>
                        <div class="h3 font-weight-bold text-white mb-0">{{ $totalSuppliers }}</div>
                        <div class="small text-uppercase">Supplier</div>
                      </div>
                      <i class="fe fe-truck" style="font-size: 36px; opacity: 0.3;"></i>
                    </div>
                    <a href="{{ route('suppliers.index') }}" class="kpi-box-footer">VIEW <i class="fe fe-arrow-right-circle fe-12 ml-1"></i></a>
                  </div>
                </div>

                <div class="col-12 col-sm-6 col-xl-3 mb-3">
                  <div class="kpi-box shadow-sm" style="background-color: #1b68ff;">
                    <div class="p-3 d-flex justify-content-between align-items-center">
                      <div>
                        <div class="h3 font-weight-bold text-white mb-0">{{ $totalPurchaseInvoices }}</div>
                        <div class="small text-uppercase">Faktur Pembelian</div>
                      </div>
                      <i class="fe fe-file-text" style="font-size: 36px; opacity: 0.3;"></i>
                    </div>
                    <a href="{{ route('purchases.index') }}" class="kpi-box-footer">VIEW <i class="fe fe-arrow-right-circle fe-12 ml-1"></i></a>
                  </div>
                </div>

                <div class="col-12 col-sm-6 col-xl-3 mb-3">
                  <div class="kpi-box shadow-sm" style="background-color: #008000;">
                    <div class="p-3 d-flex justify-content-between align-items-center">
                      <div>
                        <div class="h3 font-weight-bold text-white mb-0">{{ $totalSalesInvoices }}</div>
                        <div class="small text-uppercase">Faktur Penjualan</div>
                      </div>
                      <i class="fe fe-file" style="font-size: 36px; opacity: 0.3;"></i>
                    </div>
                    <a href="{{ route('cashier.history') }}" class="kpi-box-footer">VIEW <i class="fe fe-arrow-right-circle fe-12 ml-1"></i></a>
                  </div>
                </div>
              </div>

              <!-- Row 3: Bagan Bar & Item Baru Ditambahkan -->
              <div class="row">
                <div class="col-lg-7 mb-4">
                  <div class="card shadow-sm">
                    <div class="card-header bg-white">
                      <strong class="card-title mb-0 text-uppercase small">Bagan Bar Pembelian &amp; Penjualan</strong>
                    </div>
                    <div class="card-body">
                      <canvas id="salesPurchaseChart" height="140"></canvas>
                    </div>
                  </div>
                </div>

                <div class="col-lg-5 mb-4">
                  <div class="card shadow-sm">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                      <strong class="card-title mb-0 text-uppercase small">Barang Baru Ditambahkan</strong>
                      <a href="{{ route('products.index') }}" class="small">Lihat Semua</a>
                    </div>
                    <div class="card-body">
                      <div class="table-responsive">
                        <table class="table table-bordered table-hover mb-0">
                          <thead class="thead-light">
                            <tr>
                              <th>Nama Barang</th>
                              <th class="text-right">Harga Jual</th>
                            </tr>
                          </thead>
                          <tbody>
                            @forelse($recentProducts as $prod)
                              <tr>
                                <td>{{ $prod->nama }}</td>
                                <td class="text-right">Rp {{ number_format($prod->harga_jual, 0, ',', '.') }}</td>
                              </tr>
                            @empty
                              <tr>
                                <td colspan="2" class="text-center text-muted py-3">Belum ada barang.</td>
                              </tr>
                            @endforelse
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Row 4: Transaksi Penjualan Terbaru & Pembelian Terbaru -->
              <div class="row">
                <div class="col-lg-7 mb-4">
                  <div class="card shadow-sm h-100">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                      <strong class="card-title mb-0 text-uppercase small">Transaksi Penjualan Terbaru</strong>
                      <a href="{{ route('cashier.history') }}" class="small">Lihat Semua</a>
                    </div>
                    <div class="card-body">
                      <div class="table-responsive">
                        <table class="table table-bordered table-hover datatables" id="dataTable-1" data-no-export="1">
                          <thead class="thead-light">
                            <tr>
                              <th>Invoice</th>
                              <th>Kasir</th>
                              <th class="text-right">Total</th>
                            </tr>
                          </thead>
                          <tbody>
                            @foreach($recentTransactions as $trx)
                              <tr>
                                <td>{{ $trx->no_faktur }}</td>
                                <td>{{ $trx->user->nama ?? '-' }}</td>
                                <td class="text-right">Rp {{ number_format($trx->total, 0, ',', '.') }}</td>
                              </tr>
                            @endforeach
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="col-lg-5 mb-4">
                  <div class="card shadow-sm h-100">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                      <strong class="card-title mb-0 text-uppercase small">Pembelian Terbaru (Gudang)</strong>
                      <a href="{{ route('purchases.index') }}" class="small">Lihat Semua</a>
                    </div>
                    <div class="card-body">
                      <div class="table-responsive">
                        <table class="table table-bordered table-hover mb-0">
                          <thead class="thead-light">
                            <tr>
                              <th>No. Pembelian</th>
                              <th>Supplier</th>
                              <th class="text-right">Total</th>
                            </tr>
                          </thead>
                          <tbody>
                            @forelse($recentPurchases as $pur)
                              <tr>
                                <td>{{ $pur->no_pembelian }}</td>
                                <td>{{ $pur->supplier->nama ?? '-' }}</td>
                                <td class="text-right">Rp {{ number_format($pur->total, 0, ',', '.') }}</td>
                              </tr>
                            @empty
                              <tr>
                                <td colspan="3" class="text-center text-muted py-3">Belum ada pembelian.</td>
                              </tr>
                            @endforelse
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Row 5: 10 Item Tren Teratas % -->
              <div class="row">
                <div class="col-12 mb-4">
                  <div class="card shadow-sm">
                    <div class="card-header bg-white text-center">
                      <strong class="card-title mb-0">10 Item Tren Teratas %</strong>
                    </div>
                    <div class="card-body">
                      @if($topSellingItems->isEmpty())
                        <div class="text-center text-muted py-4">Belum ada data penjualan barang.</div>
                      @else
                        <div style="max-width: 420px; margin: 0 auto;">
                          <canvas id="topItemsPieChart" height="220"></canvas>
                        </div>
                      @endif
                    </div>
                  </div>
                </div>
              </div>
            </div> <!-- .col-12 -->
          </div> <!-- .row -->
        </div> <!-- .container-fluid -->

        <!-- Modal Mulai Shift -->
        <div class="modal fade" id="startShiftModal" tabindex="-1" role="dialog" aria-labelledby="startShiftModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title font-weight-normal" id="startShiftModalLabel">Mulai Shift</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <form action="{{ route('cashier.shift.start') }}" method="POST">
                @csrf
                <div class="modal-body">
                  <div class="form-group mb-0">
                    <label for="starting_cash" class="font-weight-bold">Starting Cash in Drawer</label>
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">Rp</span>
                      </div>
                      <input type="number" class="form-control" id="starting_cash" name="starting_cash" value="0" min="0" step="100" required>
                    </div>
                  </div>
                </div>
                <div class="modal-footer justify-content-between">
                  <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                  <button type="submit" class="btn btn-primary">Start</button>
                </div>
              </form>
            </div>
          </div>
        </div>

        <!-- Modal Selesai Shift -->
        @if($activeShift)
        <div class="modal fade" id="endShiftModal" tabindex="-1" role="dialog" aria-labelledby="endShiftModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title font-weight-normal" id="endShiftModalLabel">Selesai Shift</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <form action="{{ route('cashier.shift.end') }}" method="POST">
                @csrf
                <div class="modal-body">
                  <div class="form-group row align-items-center">
                    <label class="col-sm-5 col-form-label font-weight-bold text-sm-right">Total Transaksi</label>
                    <div class="col-sm-7">
                      <input type="text" class="form-control bg-light" value="{{ $shiftSummary['transactions'] }}" readonly>
                    </div>
                  </div>
                  <div class="form-group row align-items-center">
                    <label class="col-sm-5 col-form-label font-weight-bold text-sm-right">Starting in Cash Drawer (+)</label>
                    <div class="col-sm-7">
                      <div class="input-group">
                        <div class="input-group-prepend"><span class="input-group-text">Rp</span></div>
                        <input type="text" class="form-control bg-light" value="{{ number_format($activeShift->kas_awal, 0, ',', '.') }}" readonly>
                      </div>
                    </div>
                  </div>
                  <div class="form-group row align-items-center">
                    <label class="col-sm-5 col-form-label font-weight-bold text-sm-right">Paid Sales (+)</label>
                    <div class="col-sm-7">
                      <div class="input-group">
                        <div class="input-group-prepend"><span class="input-group-text">Rp</span></div>
                        <input type="text" class="form-control bg-light" value="{{ number_format($shiftSummary['paid_sales'], 0, ',', '.') }}" readonly>
                      </div>
                    </div>
                  </div>
                  <div class="form-group row align-items-center">
                    <label class="col-sm-5 col-form-label font-weight-bold text-sm-right">Expected Ending Cash</label>
                    <div class="col-sm-7">
                      <div class="input-group">
                        <div class="input-group-prepend"><span class="input-group-text">Rp</span></div>
                        <input type="text" class="form-control bg-light" value="{{ number_format($shiftSummary['expected_cash'], 0, ',', '.') }}" readonly>
                      </div>
                    </div>
                  </div>
                  <div class="form-group row align-items-center mb-0">
                    <label for="closing_cash" class="col-sm-5 col-form-label font-weight-bold text-sm-right">Actual Ending Cash</label>
                    <div class="col-sm-7">
                      <div class="input-group">
                        <div class="input-group-prepend"><span class="input-group-text">Rp</span></div>
                        <input type="number" class="form-control" id="closing_cash" name="closing_cash" value="{{ (int) $shiftSummary['expected_cash'] }}" min="0" step="100" required>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="modal-footer justify-content-between">
                  <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                  <button type="submit" class="btn btn-primary">End</button>
                </div>
              </form>
            </div>
          </div>
        </div>
        @endif
      </main> <!-- main -->

      <script>
        document.addEventListener('DOMContentLoaded', function () {
          function updateShiftClock() {
            var el = document.getElementById('liveShiftClock');
            if (!el) return;
            var now = new Date();
            var days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            var months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            var pad = function (n) { return n < 10 ? '0' + n : n; };
            el.textContent = days[now.getDay()] + ', ' + now.getDate() + ' ' + months[now.getMonth()] + ' ' + now.getFullYear() + ' | ' + pad(now.getHours()) + ':' + pad(now.getMinutes()) + ':' + pad(now.getSeconds());
          }
          updateShiftClock();
          setInterval(updateShiftClock, 1000);
          var ctx = document.getElementById('salesPurchaseChart');
          if (ctx && typeof Chart !== 'undefined') {
            new Chart(ctx, {
              type: 'bar',
              data: {
                labels: ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'],
                datasets: [
                  {
                    label: 'Pembelian',
                    backgroundColor: '#1b68ff',
                    data: @json($monthlyPurchases)
                  },
                  {
                    label: 'Penjualan',
                    backgroundColor: '#198754',
                    data: @json($monthlySales)
                  }
                ]
              },
              options: {
                responsive: true,
                scales: {
                  yAxes: [{ ticks: { beginAtZero: true } }]
                }
              }
            });
          }

          var pieCtx = document.getElementById('topItemsPieChart');
          if (pieCtx && typeof Chart !== 'undefined') {
            var topItems = @json($topSellingItems);
            var totalQty = topItems.reduce(function (sum, item) { return sum + Number(item.total_qty); }, 0);
            var labels = topItems.map(function (item) {
              var pct = totalQty > 0 ? ((Number(item.total_qty) / totalQty) * 100).toFixed(1) : '0.0';
              return item.name + ' (' + pct + '%)';
            });
            var data = topItems.map(function (item) { return Number(item.total_qty); });
            var palette = ['#1b68ff', '#198754', '#f39c12', '#e91e63', '#9c27b0', '#00c0ef', '#6c757d', '#fd7e14', '#20c997', '#6610f2'];

            new Chart(pieCtx, {
              type: 'pie',
              data: {
                labels: labels,
                datasets: [{
                  data: data,
                  backgroundColor: palette.slice(0, data.length)
                }]
              },
              options: {
                responsive: true,
                legend: { position: 'bottom' }
              }
            });
          }
        });
      </script>
@endsection
