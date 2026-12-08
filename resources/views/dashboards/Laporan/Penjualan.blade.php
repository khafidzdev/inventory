@extends('templates.dashboard')
@section('title', 'Laporan Penjualan')
@section('content')
      <main role="main" class="main-content">
        <div class="container-fluid">
          <div class="row justify-content-center">
            <div class="col-12">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="mb-0 page-title font-weight-bold" style="color: #1b68ff;">Laporan Penjualan</h2>
                <button type="button" class="btn btn-primary no-print" onclick="window.print()">
                  <i class="fe fe-printer fe-12 mr-1"></i>Cetak
                </button>
              </div>

              <!-- Filter Tanggal -->
              <div class="card shadow mb-4 no-print">
                <div class="card-body py-3">
                  <form method="GET" action="{{ route('reports.sales') }}" class="form-row align-items-end">
                    <div class="form-group col-md-4 mb-md-0">
                      <label for="start_date">Dari Tanggal</label>
                      <input type="date" class="form-control" id="start_date" name="start_date" value="{{ $startDate }}" onchange="this.form.submit()">
                    </div>
                    <div class="form-group col-md-4 mb-md-0">
                      <label for="end_date">Sampai Tanggal</label>
                      <input type="date" class="form-control" id="end_date" name="end_date" value="{{ $endDate }}" onchange="this.form.submit()">
                    </div>
                    <div class="form-group col-md-4 mb-0">
                      <a href="{{ route('reports.sales') }}" class="btn btn-secondary" title="Reset Filter" aria-label="Reset Filter">
                        <i class="fe fe-refresh-cw fe-14"></i>
                      </a>
                    </div>
                  </form>
                </div>
              </div>

              <!-- Ringkasan -->
              @php
                $avgTransaction = $totalTransactions > 0 ? $totalRevenue / $totalTransactions : 0;
              @endphp
              <div class="row my-3">
                <div class="col-md-6 col-xl-3 mb-3">
                  <div class="kpi-box shadow-sm" style="background: #00b4d8;">
                    <div class="p-3 d-flex justify-content-between align-items-center">
                      <div>
                        <div class="h3 font-weight-bold text-white mb-0">{{ number_format($totalTransactions, 0, ',', '.') }}</div>
                        <div class="small text-white mt-1">Total Transaksi</div>
                      </div>
                      <i class="fe fe-shopping-bag" style="font-size: 42px; color: rgba(0, 0, 0, 0.18);"></i>
                    </div>
                    <a href="#dataTable-1" class="kpi-box-footer">Lihat Tabel <i class="fe fe-arrow-right-circle fe-12 ml-1"></i></a>
                  </div>
                </div>
                <div class="col-md-6 col-xl-3 mb-3">
                  <div class="kpi-box shadow-sm" style="background: #00a65a;">
                    <div class="p-3 d-flex justify-content-between align-items-center">
                      <div>
                        <div class="h4 font-weight-bold text-white mb-0">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
                        <div class="small text-white mt-1">Total Pendapatan</div>
                      </div>
                      <i class="fe fe-dollar-sign" style="font-size: 42px; color: rgba(0, 0, 0, 0.18);"></i>
                    </div>
                    <a href="{{ route('cashier.index') }}" class="kpi-box-footer">Buka Kasir <i class="fe fe-arrow-right-circle fe-12 ml-1"></i></a>
                  </div>
                </div>
                <div class="col-md-6 col-xl-3 mb-3">
                  <div class="kpi-box shadow-sm" style="background: #f39c12;">
                    <div class="p-3 d-flex justify-content-between align-items-center">
                      <div>
                        <div class="h3 font-weight-bold text-white mb-0">{{ number_format($totalItemsSold, 0, ',', '.') }}</div>
                        <div class="small text-white mt-1">Total Item Terjual</div>
                      </div>
                      <i class="fe fe-package" style="font-size: 42px; color: rgba(0, 0, 0, 0.18);"></i>
                    </div>
                    <a href="{{ route('reports.stock') }}" class="kpi-box-footer">Laporan Stok <i class="fe fe-arrow-right-circle fe-12 ml-1"></i></a>
                  </div>
                </div>
                <div class="col-md-6 col-xl-3 mb-3">
                  <div class="kpi-box shadow-sm" style="background: #dd4b39;">
                    <div class="p-3 d-flex justify-content-between align-items-center">
                      <div>
                        <div class="h4 font-weight-bold text-white mb-0">Rp {{ number_format($avgTransaction, 0, ',', '.') }}</div>
                        <div class="small text-white mt-1">Rata-rata Transaksi</div>
                      </div>
                      <i class="fe fe-bar-chart-2" style="font-size: 42px; color: rgba(0, 0, 0, 0.18);"></i>
                    </div>
                    <a href="{{ route('customers.index') }}" class="kpi-box-footer">Daftar Pelanggan <i class="fe fe-arrow-right-circle fe-12 ml-1"></i></a>
                  </div>
                </div>
              </div>

              <!-- Tabel Laporan -->
              <div class="card shadow">
                <div class="card-body">
                  <h5 class="card-title font-weight-bold mb-3">
                    Periode {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}
                  </h5>
                  <div class="table-responsive">
                    <table class="table table-bordered datatables" id="dataTable-1">
                      <thead class="thead-light">
                        <tr>
                          <th style="width: 50px;" class="text-center">No</th>
                          <th>No. Invoice</th>
                          <th>Tanggal</th>
                          <th>Kasir</th>
                          <th>Metode</th>
                          <th class="text-center">Total Item</th>
                          <th class="text-right">Total Belanja</th>
                        </tr>
                      </thead>
                      <tbody>
                        @forelse($transactions as $index => $trx)
                          <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>{{ $trx->no_faktur }}</td>
                            <td>{{ $trx->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $trx->user->nama ?? '-' }}</td>
                            <td class="text-uppercase">{{ $trx->metode_pembayaran }}</td>
                            <td class="text-center">{{ $trx->items->sum('quantity') }}</td>
                            <td class="text-right">Rp {{ number_format($trx->total, 0, ',', '.') }}</td>
                          </tr>
                        @empty
                          <tr>
                            <td colspan="7" class="text-center text-muted py-4">Tidak ada transaksi pada periode ini.</td>
                          </tr>
                        @endforelse
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>

            </div>
          </div>
        </div>
      </main>
@endsection

