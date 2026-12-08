@extends('templates.dashboard')
@section('title', 'Laporan Stok')
@section('content')
      <main role="main" class="main-content">
        <div class="container-fluid">
          <div class="row justify-content-center">
            <div class="col-12">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="mb-0 page-title font-weight-bold" style="color: #1b68ff;">Laporan Stok Barang</h2>
                <button type="button" class="btn btn-primary no-print" onclick="window.print()">
                  <i class="fe fe-printer fe-12 mr-1"></i>Cetak
                </button>
              </div>

              <!-- Filter Stok -->
              <div class="card shadow mb-4 no-print">
                <div class="card-body py-3">
                  <form method="GET" action="{{ route('reports.stock') }}" class="form-row align-items-end">
                    <div class="form-group col-md-4 mb-md-0">
                      <label for="filter">Filter Kondisi Stok</label>
                      <select class="form-control" id="filter" name="filter" onchange="this.form.submit()">
                        <option value="all" {{ $filter === 'all' ? 'selected' : '' }}>Semua Barang</option>
                        <option value="out" {{ $filter === 'out' ? 'selected' : '' }}>Stok Habis</option>
                      </select>
                    </div>
                    <div class="form-group col-md-4 mb-0">
                      <a href="{{ route('reports.stock') }}" class="btn btn-secondary" title="Reset Filter" aria-label="Reset Filter">
                        <i class="fe fe-refresh-cw fe-14"></i>
                      </a>
                    </div>
                  </form>
                </div>
              </div>

              <!-- Ringkasan -->
              @php
                $availableProducts = max(0, $totalProducts - $outOfStockCount);
              @endphp
              <div class="row my-3">
                <div class="col-md-6 col-xl-3 mb-3">
                  <div class="kpi-box shadow-sm" style="background: #00b4d8;">
                    <div class="p-3 d-flex justify-content-between align-items-center">
                      <div>
                        <div class="h3 font-weight-bold text-white mb-0">{{ number_format($totalProducts, 0, ',', '.') }}</div>
                        <div class="small text-white mt-1">Total Produk</div>
                      </div>
                      <i class="fe fe-box" style="font-size: 42px; color: rgba(0, 0, 0, 0.18);"></i>
                    </div>
                    <a href="{{ route('products.index') }}" class="kpi-box-footer">Daftar Barang <i class="fe fe-arrow-right-circle fe-12 ml-1"></i></a>
                  </div>
                </div>
                <div class="col-md-6 col-xl-3 mb-3">
                  <div class="kpi-box shadow-sm" style="background: #00a65a;">
                    <div class="p-3 d-flex justify-content-between align-items-center">
                      <div>
                        <div class="h3 font-weight-bold text-white mb-0">{{ number_format($totalStockUnits, 0, ',', '.') }}</div>
                        <div class="small text-white mt-1">Total Unit Stok</div>
                      </div>
                      <i class="fe fe-layers" style="font-size: 42px; color: rgba(0, 0, 0, 0.18);"></i>
                    </div>
                    <a href="#dataTable-1" class="kpi-box-footer">Lihat Tabel <i class="fe fe-arrow-right-circle fe-12 ml-1"></i></a>
                  </div>
                </div>
                <div class="col-md-6 col-xl-3 mb-3">
                  <div class="kpi-box shadow-sm" style="background: #f39c12;">
                    <div class="p-3 d-flex justify-content-between align-items-center">
                      <div>
                        <div class="h3 font-weight-bold text-white mb-0">{{ number_format($availableProducts, 0, ',', '.') }}</div>
                        <div class="small text-white mt-1">Produk Tersedia</div>
                      </div>
                      <i class="fe fe-check-circle" style="font-size: 42px; color: rgba(0, 0, 0, 0.18);"></i>
                    </div>
                    <a href="{{ route('reports.stock', ['filter' => 'all']) }}" class="kpi-box-footer">Semua Barang <i class="fe fe-arrow-right-circle fe-12 ml-1"></i></a>
                  </div>
                </div>
                <div class="col-md-6 col-xl-3 mb-3">
                  <div class="kpi-box shadow-sm" style="background: #dd4b39;">
                    <div class="p-3 d-flex justify-content-between align-items-center">
                      <div>
                        <div class="h3 font-weight-bold text-white mb-0">{{ number_format($outOfStockCount, 0, ',', '.') }}</div>
                        <div class="small text-white mt-1">Stok Habis</div>
                      </div>
                      <i class="fe fe-alert-triangle" style="font-size: 42px; color: rgba(0, 0, 0, 0.18);"></i>
                    </div>
                    <a href="{{ route('reports.stock', ['filter' => 'out']) }}" class="kpi-box-footer">Filter Stok Habis <i class="fe fe-arrow-right-circle fe-12 ml-1"></i></a>
                  </div>
                </div>
              </div>

              <!-- Tabel Laporan -->
              <div class="card shadow">
                <div class="card-body">
                  <h5 class="card-title font-weight-bold mb-3">Daftar Stok Barang</h5>
                  <div class="table-responsive">
                    <table class="table table-bordered datatables" id="dataTable-1">
                      <thead class="thead-light">
                        <tr>
                          <th style="width: 50px;" class="text-center">No</th>
                          <th>SKU</th>
                          <th>Nama Barang</th>
                          <th>Kategori</th>
                          <th class="text-center">Stok</th>
                          <th class="text-center">Status Stok</th>
                        </tr>
                      </thead>
                      <tbody>
                        @forelse($products as $index => $p)
                          <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>{{ $p->sku }}</td>
                            <td>{{ $p->nama }}</td>
                            <td>{{ $p->category->nama ?? '-' }}</td>
                            <td class="text-center">{{ number_format($p->stok, 0, ',', '.') }} {{ $p->unit->kode ?? '' }}</td>
                            <td class="text-center">
                              @if($p->stok <= 0)
                                <span class="badge badge-danger">Habis</span>
                              @else
                                <span class="badge badge-success">Tersedia</span>
                              @endif
                            </td>
                          </tr>
                        @empty
                          <tr>
                            <td colspan="6" class="text-center text-muted py-4">Tidak ada data stok barang.</td>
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
