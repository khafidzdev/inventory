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

              <!-- Row 1: 4 Stat Cards -->
              <div class="row mb-2">
                <div class="col-12 col-sm-6 col-xl-3 mb-3">
                  <div class="card stat-card shadow-sm">
                    <div class="card-body d-flex align-items-center p-3">
                      <div class="stat-icon-sq text-white mr-3" style="background-color: #1b68ff;">
                        <i class="fe fe-shopping-cart" style="font-size: 22px;"></i>
                      </div>
                      <div>
                        <div class="text-muted small text-uppercase">Transaksi Hari Ini</div>
                        <div class="font-weight-bold text-dark h5 mb-0">{{ $myTodayTransactions }}</div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="col-12 col-sm-6 col-xl-3 mb-3">
                  <div class="card stat-card shadow-sm">
                    <div class="card-body d-flex align-items-center p-3">
                      <div class="stat-icon-sq text-white mr-3" style="background-color: #198754;">
                        <i class="fe fe-dollar-sign" style="font-size: 22px;"></i>
                      </div>
                      <div>
                        <div class="text-muted small text-uppercase">Omzet Hari Ini</div>
                        <div class="font-weight-bold text-dark h5 mb-0">Rp {{ number_format($myTodayRevenue, 0, ',', '.') }}</div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="col-12 col-sm-6 col-xl-3 mb-3">
                  <div class="card stat-card shadow-sm">
                    <div class="card-body d-flex align-items-center p-3">
                      <div class="stat-icon-sq text-white mr-3" style="background-color: #f39c12;">
                        <i class="fe fe-box" style="font-size: 22px;"></i>
                      </div>
                      <div>
                        <div class="text-muted small text-uppercase">Total Barang</div>
                        <div class="font-weight-bold text-dark h5 mb-0">{{ $totalProducts }}</div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="col-12 col-sm-6 col-xl-3 mb-3">
                  <div class="card stat-card shadow-sm">
                    <div class="card-body d-flex align-items-center p-3">
                      <div class="stat-icon-sq text-white mr-3" style="background-color: {{ $activeShift ? '#198754' : '#6c757d' }};">
                        <i class="fe fe-clock" style="font-size: 22px;"></i>
                      </div>
                      <div>
                        <div class="text-muted small text-uppercase">Status Shift</div>
                        @if($activeShift)
                          <div class="font-weight-bold text-success h6 mb-0">Aktif</div>
                        @else
                          <div class="font-weight-bold text-secondary h6 mb-0">Belum Mulai</div>
                        @endif
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Row 2: 4 Colored KPI Cards -->
              <div class="row mb-4">
                <div class="col-12 col-sm-6 col-xl-3 mb-3">
                  <div class="kpi-box shadow-sm" style="background-color: #1b68ff;">
                    <div class="p-3 d-flex justify-content-between align-items-center">
                      <div>
                        <div class="h5 font-weight-bold text-white mb-1">POS</div>
                        <div class="small text-uppercase">Kasir Penjualan</div>
                      </div>
                      <i class="fe fe-shopping-cart" style="font-size: 36px; opacity: 0.3;"></i>
                    </div>
                    <a href="{{ route('cashier.index') }}" class="kpi-box-footer">VIEW <i class="fe fe-arrow-right-circle fe-12 ml-1"></i></a>
                  </div>
                </div>

                <div class="col-12 col-sm-6 col-xl-3 mb-3">
                  <div class="kpi-box shadow-sm" style="background-color: #008000;">
                    <div class="p-3 d-flex justify-content-between align-items-center">
                      <div>
                        <div class="h3 font-weight-bold text-white mb-0">{{ $myTotalTransactions }}</div>
                        <div class="small text-uppercase">Daftar Penjualan</div>
                      </div>
                      <i class="fe fe-file-text" style="font-size: 36px; opacity: 0.3;"></i>
                    </div>
                    <a href="{{ route('cashier.history') }}" class="kpi-box-footer">VIEW <i class="fe fe-arrow-right-circle fe-12 ml-1"></i></a>
                  </div>
                </div>

                <div class="col-12 col-sm-6 col-xl-3 mb-3">
                  <div class="kpi-box shadow-sm" style="background-color: #00c0ef;">
                    <div class="p-3 d-flex justify-content-between align-items-center">
                      <div>
                        <div class="h3 font-weight-bold text-white mb-0">{{ $totalProducts }}</div>
                        <div class="small text-uppercase">Daftar Barang</div>
                      </div>
                      <i class="fe fe-box" style="font-size: 36px; opacity: 0.3;"></i>
                    </div>
                    <a href="{{ route('products.index') }}" class="kpi-box-footer">VIEW <i class="fe fe-arrow-right-circle fe-12 ml-1"></i></a>
                  </div>
                </div>

                <div class="col-12 col-sm-6 col-xl-3 mb-3">
                  <div class="kpi-box shadow-sm" style="background-color: #9c27b0;">
                    <div class="p-3 d-flex justify-content-between align-items-center">
                      <div>
                        <div class="h3 font-weight-bold text-white mb-0">{{ $myMonthTransactions }}</div>
                        <div class="small text-uppercase">Lap. Penjualan</div>
                      </div>
                      <i class="fe fe-bar-chart-2" style="font-size: 36px; opacity: 0.3;"></i>
                    </div>
                    <a href="{{ route('reports.sales') }}" class="kpi-box-footer">VIEW <i class="fe fe-arrow-right-circle fe-12 ml-1"></i></a>
                  </div>
                </div>
              </div>

              <!-- Row 2: Grafik Penjualan Saya & Transaksi Hari Ini -->
              <div class="row">
                <div class="col-lg-7 mb-4">
                  <div class="card shadow border-0 h-100">
                    <div class="card-header bg-white border-0 pt-3 pb-0">
                      <strong class="card-title mb-0">Penjualan Saya ({{ now()->year }})</strong>
                    </div>
                    <div class="card-body">
                      <canvas id="cashierSalesChart" height="145"></canvas>
                    </div>
                  </div>
                </div>

                <div class="col-lg-5 mb-4">
                  <div class="card shadow border-0 h-100">
                    <div class="card-header bg-white border-0 pt-3 d-flex justify-content-between align-items-center">
                      <strong class="card-title mb-0">Transaksi Saya Hari Ini</strong>
                      <a href="{{ route('cashier.history') }}" class="small">Lihat Semua</a>
                    </div>
                    <div class="card-body p-0">
                      <div class="table-responsive">
                        <table class="table table-bordered mb-0">
                          <thead class="thead-light">
                            <tr>
                              <th>Invoice</th>
                              <th>Jam</th>
                              <th class="text-right">Total</th>
                            </tr>
                          </thead>
                          <tbody>
                            @forelse($recentMyTransactions as $trx)
                              <tr>
                                <td>{{ $trx->no_faktur }}</td>
                                <td>{{ $trx->created_at->format('H:i') }}</td>
                                <td class="text-right">Rp {{ number_format($trx->total, 0, ',', '.') }}</td>
                              </tr>
                            @empty
                              <tr>
                                <td colspan="3" class="text-center text-muted py-3">Belum ada transaksi hari ini.</td>
                              </tr>
                            @endforelse
                          </tbody>
                        </table>
                      </div>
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

          var ctx = document.getElementById('cashierSalesChart');
          if (ctx && typeof Chart !== 'undefined') {
            new Chart(ctx, {
              type: 'bar',
              data: {
                labels: ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'],
                datasets: [
                  {
                    label: 'Penjualan',
                    backgroundColor: '#1b68ff',
                    data: @json($myMonthlySales)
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
        });
      </script>
@endsection
