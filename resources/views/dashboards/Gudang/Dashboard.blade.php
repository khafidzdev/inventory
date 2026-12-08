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

              <!-- Row 1: 4 Stat Cards -->
              <div class="row mb-2">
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
                      <div class="stat-icon-sq text-white mr-3" style="background-color: #1b68ff;">
                        <i class="fe fe-layers" style="font-size: 22px;"></i>
                      </div>
                      <div>
                        <div class="text-muted small text-uppercase">Total Unit Stok</div>
                        <div class="font-weight-bold text-dark h5 mb-0">{{ number_format($totalStockUnits, 0, ',', '.') }}</div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="col-12 col-sm-6 col-xl-3 mb-3">
                  <div class="card stat-card shadow-sm">
                    <div class="card-body d-flex align-items-center p-3">
                      <div class="stat-icon-sq text-white mr-3" style="background-color: #dc3545;">
                        <i class="fe fe-alert-triangle" style="font-size: 22px;"></i>
                      </div>
                      <div>
                        <div class="text-muted small text-uppercase">Stok Habis</div>
                        <div class="font-weight-bold text-dark h5 mb-0">{{ $outOfStockCount }}</div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="col-12 col-sm-6 col-xl-3 mb-3">
                  <div class="card stat-card shadow-sm">
                    <div class="card-body d-flex align-items-center p-3">
                      <div class="stat-icon-sq text-white mr-3" style="background-color: #198754;">
                        <i class="fe fe-shopping-bag" style="font-size: 22px;"></i>
                      </div>
                      <div>
                        <div class="text-muted small text-uppercase">Barang Masuk (Bulan Ini)</div>
                        <div class="font-weight-bold text-dark h5 mb-0">{{ $monthPurchasesCount }}</div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Row 2: 3 Colored KPI Cards -->
              <div class="row mb-4">
                <div class="col-12 col-md-4 mb-3">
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

                <div class="col-12 col-md-4 mb-3">
                  <div class="kpi-box shadow-sm" style="background-color: #00c0ef;">
                    <div class="p-3 d-flex justify-content-between align-items-center">
                      <div>
                        <div class="h3 font-weight-bold text-white mb-0">{{ $totalCategories }}</div>
                        <div class="small text-uppercase">Kategori</div>
                      </div>
                      <i class="fe fe-tag" style="font-size: 36px; opacity: 0.3;"></i>
                    </div>
                    <a href="{{ route('categories.index') }}" class="kpi-box-footer">VIEW <i class="fe fe-arrow-right-circle fe-12 ml-1"></i></a>
                  </div>
                </div>

                <div class="col-12 col-md-4 mb-3">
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
              </div>

              <!-- Row 3: Bagan Bar Pembelian & Pembelian Terbaru -->
              <div class="row">
                <div class="col-lg-7 mb-4">
                  <div class="card shadow-sm">
                    <div class="card-header bg-white">
                      <strong class="card-title mb-0 text-uppercase small">Bagan Bar Pembelian Barang</strong>
                    </div>
                    <div class="card-body">
                      <canvas id="warehousePurchaseChart" height="140"></canvas>
                    </div>
                  </div>
                </div>

                <div class="col-lg-5 mb-4">
                  <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                      <strong class="card-title mb-0 text-uppercase small">Pembelian Terbaru</strong>
                      <a href="{{ route('purchases.index') }}" class="small">Lihat Semua</a>
                    </div>
                    <div class="card-body p-0">
                      <div class="table-responsive">
                        <table class="table table-bordered mb-0">
                          <thead class="thead-light">
                            <tr>
                              <th>No. Pembelian</th>
                              <th>Tanggal</th>
                              <th>Supplier</th>
                            </tr>
                          </thead>
                          <tbody>
                            @forelse($recentPurchases as $pur)
                              <tr>
                                <td>{{ $pur->no_pembelian }}</td>
                                <td>{{ $pur->tanggal_pembelian->format('d/m/Y') }}</td>
                                <td>{{ $pur->supplier->nama ?? '-' }}</td>
                              </tr>
                            @empty
                              <tr>
                                <td colspan="3" class="text-center text-muted py-3">Belum ada pembelian masuk.</td>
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
      </main> <!-- main -->

      <script>
        document.addEventListener('DOMContentLoaded', function () {
          var ctx = document.getElementById('warehousePurchaseChart');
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
