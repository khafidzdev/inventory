@extends('templates.dashboard')
@section('title', 'Laporan Pembelian')
@section('content')
      <main role="main" class="main-content">
        <div class="container-fluid">
          <div class="row justify-content-center">
            <div class="col-12">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="mb-0 page-title font-weight-bold" style="color: #1b68ff;">Laporan Pembelian</h2>
                <button type="button" class="btn btn-primary no-print" onclick="window.print()">
                  <i class="fe fe-printer fe-12 mr-1"></i>Cetak
                </button>
              </div>

              <!-- Filter Otomatis -->
              <div class="card shadow mb-4 no-print">
                <div class="card-body py-3">
                  <form method="GET" action="{{ route('reports.purchases') }}" class="form-row align-items-end">
                    <div class="form-group col-md-3 mb-md-0">
                      <label for="start_date">Dari Tanggal</label>
                      <input type="date" class="form-control" id="start_date" name="start_date" value="{{ $startDate }}" onchange="this.form.submit()">
                    </div>
                    <div class="form-group col-md-3 mb-md-0">
                      <label for="end_date">Sampai Tanggal</label>
                      <input type="date" class="form-control" id="end_date" name="end_date" value="{{ $endDate }}" onchange="this.form.submit()">
                    </div>
                    <div class="form-group col-md-4 mb-md-0">
                      <label for="supplier_id">Supplier</label>
                      <select class="form-control" id="supplier_id" name="supplier_id" onchange="this.form.submit()">
                        <option value="">Semua Supplier</option>
                        @foreach($suppliers as $s)
                          <option value="{{ $s->id }}" {{ request('supplier_id') === $s->id ? 'selected' : '' }}>{{ $s->nama }}</option>
                        @endforeach
                      </select>
                    </div>
                    <div class="form-group col-md-2 mb-0">
                      <a href="{{ route('reports.purchases') }}" class="btn btn-secondary" title="Reset Filter" aria-label="Reset Filter">
                        <i class="fe fe-refresh-cw fe-14"></i>
                      </a>
                    </div>
                  </form>
                </div>
              </div>

              <!-- Ringkasan -->
              @php
                $avgPurchase = $totalTransactions > 0 ? $totalAmount / $totalTransactions : 0;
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
                    <a href="{{ route('purchases.create') }}" class="kpi-box-footer">Tambah Pembelian <i class="fe fe-arrow-right-circle fe-12 ml-1"></i></a>
                  </div>
                </div>
                <div class="col-md-6 col-xl-3 mb-3">
                  <div class="kpi-box shadow-sm" style="background: #00a65a;">
                    <div class="p-3 d-flex justify-content-between align-items-center">
                      <div>
                        <div class="h4 font-weight-bold text-white mb-0">Rp {{ number_format($totalAmount, 0, ',', '.') }}</div>
                        <div class="small text-white mt-1">Total Nilai Pembelian</div>
                      </div>
                      <i class="fe fe-plus-square" style="font-size: 42px; color: rgba(0, 0, 0, 0.18);"></i>
                    </div>
                    <a href="#dataTable-1" class="kpi-box-footer">Lihat Tabel <i class="fe fe-arrow-right-circle fe-12 ml-1"></i></a>
                  </div>
                </div>
                <div class="col-md-6 col-xl-3 mb-3">
                  <div class="kpi-box shadow-sm" style="background: #f39c12;">
                    <div class="p-3 d-flex justify-content-between align-items-center">
                      <div>
                        <div class="h3 font-weight-bold text-white mb-0">{{ number_format($totalItemsPurchased, 0, ',', '.') }}</div>
                        <div class="small text-white mt-1">Total Unit Dibeli</div>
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
                        <div class="h4 font-weight-bold text-white mb-0">Rp {{ number_format($avgPurchase, 0, ',', '.') }}</div>
                        <div class="small text-white mt-1">Rata-rata Pembelian</div>
                      </div>
                      <i class="fe fe-calendar" style="font-size: 42px; color: rgba(0, 0, 0, 0.18);"></i>
                    </div>
                    <a href="{{ route('suppliers.index') }}" class="kpi-box-footer">Daftar Supplier <i class="fe fe-arrow-right-circle fe-12 ml-1"></i></a>
                  </div>
                </div>
              </div>

              <!-- Tabel Laporan -->
              <div class="card shadow">
                <div class="card-body">
                  <h5 class="card-title font-weight-bold mb-3">Rincian Pembelian ({{ $startDate }} s/d {{ $endDate }})</h5>
                  <div class="table-responsive">
                    <table class="table table-bordered datatables" id="dataTable-1">
                      <thead class="thead-light">
                        <tr>
                          <th style="width: 50px;" class="text-center">No</th>
                          <th>No. Pembelian</th>
                          <th>Tanggal</th>
                          <th>Supplier</th>
                          <th>Petugas</th>
                          <th class="text-center">Total Item</th>
                          <th class="text-right">Total</th>
                        </tr>
                      </thead>
                      <tbody>
                        @forelse($purchases as $index => $p)
                          <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>{{ $p->no_pembelian }}</td>
                            <td>{{ $p->tanggal_pembelian->format('d/m/Y') }}</td>
                            <td>{{ $p->supplier->nama ?? '-' }}</td>
                            <td>{{ $p->user->nama ?? '-' }}</td>
                            <td class="text-center">{{ $p->items->sum('jumlah') }}</td>
                            <td class="text-right">Rp {{ number_format($p->total, 0, ',', '.') }}</td>
                          </tr>
                        @empty
                          <tr>
                            <td colspan="7" class="text-center text-muted py-4">Tidak ada pembelian pada periode ini.</td>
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

