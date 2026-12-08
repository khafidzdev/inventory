@extends('templates.dashboard')
@section('title', 'Daftar Pembelian')
@section('content')
      <main role="main" class="main-content">
        <div class="container-fluid">
          <div class="row justify-content-center">
            <div class="col-12">
              <h2 class="mb-2 page-title font-weight-bold" style="color: #1b68ff;">Data Pembelian</h2>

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

              @php
                $totalTransactions = $purchases->count();
                $totalPurchaseAmount = $purchases->sum('total');
                $totalPurchasedUnits = $purchases->sum(fn ($p) => $p->items->sum('jumlah'));
                $monthPurchaseAmount = $purchases->filter(fn ($p) => $p->tanggal_pembelian?->isCurrentMonth())->sum('total');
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
                        <div class="h4 font-weight-bold text-white mb-0">Rp {{ number_format($totalPurchaseAmount, 0, ',', '.') }}</div>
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
                        <div class="h3 font-weight-bold text-white mb-0">{{ number_format($totalPurchasedUnits, 0, ',', '.') }}</div>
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
                        <div class="h4 font-weight-bold text-white mb-0">Rp {{ number_format($monthPurchaseAmount, 0, ',', '.') }}</div>
                        <div class="small text-white mt-1">Pembelian Bulan Ini</div>
                      </div>
                      <i class="fe fe-calendar" style="font-size: 42px; color: rgba(0, 0, 0, 0.18);"></i>
                    </div>
                    <a href="{{ route('suppliers.index') }}" class="kpi-box-footer">Daftar Supplier <i class="fe fe-arrow-right-circle fe-12 ml-1"></i></a>
                  </div>
                </div>
              </div>

              <div class="row mb-4">
                <div class="col-md-12">
                  <div class="card shadow">
                    <div class="card-body">

                      <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                          <h5 class="card-title my-0 font-weight-bold">Daftar Pembelian</h5>
                        </div>
                        <a href="{{ route('purchases.create') }}" class="btn btn-primary">
                          <i class="fe fe-plus fe-12 mr-1"></i>Tambah
                        </a>
                      </div>

                      <div class="table-responsive">
                        <table class="table table-bordered datatables" id="dataTable-1" @if(auth()->user()?->isSuperAdmin()) data-bulk-delete-url="{{ route('purchases.bulk-destroy') }}" @endif>
                          <thead class="thead-light">
                            <tr>
                              @if(auth()->user()?->isSuperAdmin())
                              <th style="width: 36px;" class="text-center no-sort"><input type="checkbox" id="selectAllRows"></th>
                              @endif
                              <th style="width: 50px;" class="text-center">No</th>
                              <th>No. Pembelian</th>
                              <th>Tanggal</th>
                              <th>Supplier</th>
                              <th class="text-center">Total Item</th>
                              <th class="text-right">Total</th>
                              <th>Petugas</th>
                              <th style="width: 240px;" class="text-center">Action</th>
                            </tr>
                          </thead>
                          <tbody>
                            @forelse($purchases as $index => $p)
                              <tr>
                                @if(auth()->user()?->isSuperAdmin())
                                <td class="text-center"><input type="checkbox" class="row-checkbox" value="{{ $p->id }}"></td>
                                @endif
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td>{{ $p->no_pembelian }}</td>
                                <td>{{ $p->tanggal_pembelian->format('d/m/Y') }}</td>
                                <td>{{ $p->supplier->nama ?? '-' }}</td>
                                <td class="text-center">{{ $p->items->sum('quantity') }}</td>
                                <td class="text-right">Rp {{ number_format($p->total, 0, ',', '.') }}</td>
                                <td>{{ $p->user->nama ?? '-' }}</td>
                                <td class="text-center text-nowrap">
                                  <a href="{{ route('purchases.show', $p) }}" class="btn btn-sm btn-primary mr-1">
                                    <i class="fe fe-eye fe-12 mr-1"></i>Detail
                                  </a>
                                  <a href="{{ route('purchases.show', ['purchase' => $p, 'print' => 1]) }}" target="_blank" class="btn btn-sm btn-secondary mr-1">
                                    <i class="fe fe-printer fe-12 mr-1"></i>Cetak
                                  </a>
                                  @if(auth()->user()?->isSuperAdmin())
                                  <button type="button"
                                          class="btn btn-sm btn-danger btn-delete"
                                          data-url="{{ route('purchases.destroy', $p) }}"
                                          data-name="{{ $p->no_pembelian }}"
                                          data-warning="Stok barang terkait akan dikurangi kembali.">
                                    <i class="fe fe-trash-2 fe-12 mr-1"></i>Delete
                                  </button>
                                  @endif
                                </td>
                              </tr>
                            @empty
                              <tr>
                                <td colspan="8" class="text-center text-muted py-4">Belum ada data pembelian.</td>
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
          </div>
        </div>

      </main>
@endsection

