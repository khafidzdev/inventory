@extends('templates.dashboard')
@section('title', 'Daftar Penjualan')
@section('content')
      <main role="main" class="main-content">
        <div class="container-fluid">
          <div class="row justify-content-center">
            <div class="col-12">
              <h2 class="mb-2 page-title font-weight-bold" style="color: #1b68ff;">Daftar Penjualan</h2>

              @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                  <i class="fe fe-check-circle mr-2"></i>{{ session('success') }}
                  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
              @endif

              @php
                $totalTransactions = $transactions->count();
                $totalAmount = $transactions->sum('total');
                $totalReceived = $transactions->sum('jumlah_bayar');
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
                    <a href="{{ auth()->user()?->canAccessPos() ? route('cashier.index') : '#dataTable-1' }}" class="kpi-box-footer">Penjualan Baru <i class="fe fe-arrow-right-circle fe-12 ml-1"></i></a>
                  </div>
                </div>
                <div class="col-md-6 col-xl-3 mb-3">
                  <div class="kpi-box shadow-sm" style="background: #00a65a;">
                    <div class="p-3 d-flex justify-content-between align-items-center">
                      <div>
                        <div class="h4 font-weight-bold text-white mb-0">Rp {{ number_format($totalAmount, 0, ',', '.') }}</div>
                        <div class="small text-white mt-1">Jumlah Total Transaksi</div>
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
                        <div class="h4 font-weight-bold text-white mb-0">Rp {{ number_format($totalReceived, 0, ',', '.') }}</div>
                        <div class="small text-white mt-1">Jumlah Total yang Diterima</div>
                      </div>
                      <i class="fe fe-rotate-ccw" style="font-size: 42px; color: rgba(0, 0, 0, 0.18);"></i>
                    </div>
                    <a href="{{ route('reports.stock') }}" class="kpi-box-footer">Laporan Stok <i class="fe fe-arrow-right-circle fe-12 ml-1"></i></a>
                  </div>
                </div>
                <div class="col-md-6 col-xl-3 mb-3">
                  <div class="kpi-box shadow-sm" style="background: #dd4b39;">
                    <div class="p-3 d-flex justify-content-between align-items-center">
                      <div>
                        <div class="h4 font-weight-bold text-white mb-0">Rp {{ number_format($todaySales, 0, ',', '.') }}</div>
                        <div class="small text-white mt-1">Penjualan Hari Ini</div>
                      </div>
                      <i class="fe fe-clock" style="font-size: 42px; color: rgba(0, 0, 0, 0.18);"></i>
                    </div>
                    <a href="{{ route('cashier.history') }}" class="kpi-box-footer">Semua Transaksi <i class="fe fe-arrow-right-circle fe-12 ml-1"></i></a>
                  </div>
                </div>
              </div>

              <div class="row mb-4">
                <div class="col-md-12">
                  <div class="card shadow">
                    <div class="card-body">
                      <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                          <h5 class="card-title my-0 font-weight-bold">Daftar Penjualan</h5>
                        </div>
                        @if(auth()->user()?->canAccessPos())
                        <a href="{{ route('cashier.index') }}" class="btn btn-primary">
                          <i class="fe fe-plus fe-12 mr-1"></i>Penjualan Baru
                        </a>
                        @endif
                      </div>

                      <form method="GET" action="{{ route('cashier.history') }}" class="form-row align-items-end mb-4 pb-3 border-bottom">
                        <div class="form-group col-md-3 mb-2 mb-md-0">
                          <label for="customer_id" class="small font-weight-bold">Pelanggan</label>
                          <select class="form-control" id="customer_id" name="customer_id" onchange="this.form.submit()">
                            <option value="">-Semua Pelanggan-</option>
                            <option value="walk-in" {{ request('customer_id') === 'walk-in' ? 'selected' : '' }}>Walk-in Customer</option>
                            @foreach($customers as $c)
                              <option value="{{ $c->id }}" {{ request('customer_id') === $c->id ? 'selected' : '' }}>{{ $c->nama }}</option>
                            @endforeach
                          </select>
                        </div>
                        @if(! auth()->user()?->isCashier())
                        <div class="form-group col-md-3 mb-2 mb-md-0">
                          <label for="user_id" class="small font-weight-bold">Dibuat oleh</label>
                          <select class="form-control" id="user_id" name="user_id" onchange="this.form.submit()">
                            <option value="">-All Users-</option>
                            @foreach($users as $u)
                              <option value="{{ $u->id }}" {{ request('user_id') === $u->id ? 'selected' : '' }}>{{ $u->nama }}</option>
                            @endforeach
                          </select>
                        </div>
                        @endif
                        <div class="form-group col-md-2 mb-2 mb-md-0">
                          <label for="start_date" class="small font-weight-bold">Dari tanggal</label>
                          <input type="date" class="form-control" id="start_date" name="start_date" value="{{ request('start_date') }}" onchange="this.form.submit()">
                        </div>
                        <div class="form-group col-md-2 mb-2 mb-md-0">
                          <label for="end_date" class="small font-weight-bold">Saat ini</label>
                          <input type="date" class="form-control" id="end_date" name="end_date" value="{{ request('end_date') }}" onchange="this.form.submit()">
                        </div>
                        <div class="form-group col-md-2 mb-0">
                          <a href="{{ route('cashier.history') }}" class="btn btn-outline-secondary" title="Reset Filter" aria-label="Reset Filter">
                            <i class="fe fe-refresh-cw fe-14"></i>
                          </a>
                        </div>
                      </form>

                      <div class="table-responsive">
                        <table class="table table-bordered datatables" id="dataTable-1" @if(auth()->user()?->isSuperAdmin()) data-bulk-delete-url="{{ route('cashier.bulk-destroy') }}" @endif>
                          <thead class="thead-light">
                          <tr>
                            @if(auth()->user()?->isSuperAdmin())
                            <th style="width: 36px;" class="text-center no-sort"><input type="checkbox" id="selectAllRows"></th>
                            @endif
                            <th>No. Invoice</th>
                            <th>Tanggal</th>
                            <th>Pelanggan</th>
                            <th>Kasir</th>
                            <th>Metode</th>
                            <th>Total Item</th>
                            <th>Total Belanja</th>
                            <th>Bayar</th>
                            <th>Kembalian</th>
                            <th style="width: 110px;" class="text-center">Action</th>
                          </tr>
                        </thead>
                        <tbody>
                          @foreach($transactions as $trx)
                            <tr>
                              @if(auth()->user()?->isSuperAdmin())
                              <td class="text-center"><input type="checkbox" class="row-checkbox" value="{{ $trx->id }}"></td>
                              @endif
                              <td>{{ $trx->no_faktur }}</td>
                              <td>{{ $trx->created_at->format('d/m/Y H:i') }}</td>
                              <td>{{ $trx->customer->nama ?? $trx->nama_pelanggan ?? 'Walk-in Customer' }}</td>
                              <td>{{ $trx->user->nama ?? '-' }}</td>
                              <td>
                                <span class="badge badge-info text-uppercase">{{ $trx->metode_pembayaran }}</span>
                              </td>
                              <td class="text-center">{{ $trx->items->sum('jumlah') }}</td>
                              <td>Rp {{ number_format($trx->total, 0, ',', '.') }}</td>
                              <td>Rp {{ number_format($trx->jumlah_bayar, 0, ',', '.') }}</td>
                              <td>Rp {{ number_format($trx->kembalian, 0, ',', '.') }}</td>
                              <td class="text-center text-nowrap">
                                <a href="{{ route('cashier.show', $trx) }}" class="btn btn-sm btn-primary mr-1">
                                  <i class="fe fe-eye fe-12 mr-1"></i>Detail
                                </a>
                                <a href="{{ route('cashier.show', ['transaction' => $trx, 'print' => 1]) }}" target="_blank" class="btn btn-sm btn-secondary mr-1">
                                  <i class="fe fe-printer fe-12 mr-1"></i>Cetak
                                </a>
                                @if(auth()->user()?->isSuperAdmin())
                                <button type="button"
                                        class="btn btn-sm btn-danger btn-delete"
                                        data-url="{{ route('cashier.destroy', $trx) }}"
                                        data-name="{{ $trx->no_faktur }}"
                                        data-warning="Stok barang terkait akan dikembalikan.">
                                  <i class="fe fe-trash-2 fe-12 mr-1"></i>Delete
                                </button>
                                @endif
                              </td>
                            </tr>
                          @endforeach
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
