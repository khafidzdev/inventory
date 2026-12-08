@extends('templates.dashboard')
@section('title', 'Lap. Untung & Rugi')
@section('content')
      <main role="main" class="main-content">
        <div class="container-fluid">
          <div class="row justify-content-center">
            <div class="col-12">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="mb-0 page-title font-weight-bold" style="color: #1b68ff;">Lap. Untung &amp; Rugi</h2>
                <button type="button" class="btn btn-primary no-print" onclick="window.print()">
                  <i class="fe fe-printer fe-12 mr-1"></i>Cetak
                </button>
              </div>

              <!-- Filter Otomatis -->
              <div class="card shadow mb-3 no-print">
                <div class="card-body py-3">
                  <form method="GET" action="{{ route('reports.profit-loss') }}" class="form-row align-items-end">
                    <div class="form-group col-md-4 mb-md-0">
                      <label for="start_date">Dari Tanggal</label>
                      <input type="date" class="form-control" id="start_date" name="start_date" value="{{ $startDate }}" onchange="this.form.submit()">
                    </div>
                    <div class="form-group col-md-4 mb-md-0">
                      <label for="end_date">Sampai Tanggal</label>
                      <input type="date" class="form-control" id="end_date" name="end_date" value="{{ $endDate }}" onchange="this.form.submit()">
                    </div>
                    <div class="form-group col-md-4 mb-0">
                      <a href="{{ route('reports.profit-loss') }}" class="btn btn-secondary" title="Reset Filter" aria-label="Reset Filter">
                        <i class="fe fe-refresh-cw fe-14"></i>
                      </a>
                    </div>
                  </form>
                </div>
              </div>

              <!-- Ringkasan Card -->
              <div class="row my-3">
                <div class="col-md-6 col-xl-3 mb-3">
                  <div class="kpi-box shadow-sm" style="background: #00b4d8;">
                    <div class="p-3 d-flex justify-content-between align-items-center">
                      <div>
                        <div class="h4 font-weight-bold text-white mb-0">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
                        <div class="small text-white mt-1">Total Penjualan</div>
                      </div>
                      <i class="fe fe-shopping-bag" style="font-size: 42px; color: rgba(0, 0, 0, 0.18);"></i>
                    </div>
                    <a href="{{ route('reports.sales') }}" class="kpi-box-footer">Lap. Penjualan <i class="fe fe-arrow-right-circle fe-12 ml-1"></i></a>
                  </div>
                </div>
                <div class="col-md-6 col-xl-3 mb-3">
                  <div class="kpi-box shadow-sm" style="background: #00a65a;">
                    <div class="p-3 d-flex justify-content-between align-items-center">
                      <div>
                        <div class="h4 font-weight-bold text-white mb-0">Rp {{ number_format($netProfit, 0, ',', '.') }}</div>
                        <div class="small text-white mt-1">Laba Bersih (Kotor: Rp {{ number_format($grossProfit, 0, ',', '.') }})</div>
                      </div>
                      <i class="fe fe-trending-up" style="font-size: 42px; color: rgba(0, 0, 0, 0.18);"></i>
                    </div>
                    <a href="#profitLossTabs" class="kpi-box-footer">Lihat Rincian <i class="fe fe-arrow-right-circle fe-12 ml-1"></i></a>
                  </div>
                </div>
                <div class="col-md-6 col-xl-3 mb-3">
                  <div class="kpi-box shadow-sm" style="background: #f39c12;">
                    <div class="p-3 d-flex justify-content-between align-items-center">
                      <div>
                        <div class="h4 font-weight-bold text-white mb-0">Rp {{ number_format($totalCostOfGoods, 0, ',', '.') }}</div>
                        <div class="small text-white mt-1">Modal Terjual (HPP)</div>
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
                        <div class="h4 font-weight-bold text-white mb-0">Rp {{ number_format($totalExpenses, 0, ',', '.') }}</div>
                        <div class="small text-white mt-1">Biaya Operasional</div>
                      </div>
                      <i class="fe fe-minus-circle" style="font-size: 42px; color: rgba(0, 0, 0, 0.18);"></i>
                    </div>
                    <a href="{{ route('expenses.index') }}" class="kpi-box-footer">Daftar Biaya <i class="fe fe-arrow-right-circle fe-12 ml-1"></i></a>
                  </div>
                </div>
              </div>

              <!-- Tab Rincian Keuntungan -->
              <div class="card shadow">
                <div class="card-header bg-white border-bottom-0 pt-3 pb-0">
                  <ul class="nav nav-tabs" id="profitLossTabs" role="tablist">
                    <li class="nav-item">
                      <a class="nav-link active font-weight-bold" id="item-profit-tab" data-toggle="tab" href="#item-profit" role="tab" aria-controls="item-profit" aria-selected="true">
                        Keuntungan Berdasarkan Item
                      </a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link font-weight-bold" id="invoice-profit-tab" data-toggle="tab" href="#invoice-profit" role="tab" aria-controls="invoice-profit" aria-selected="false">
                        Keuntungan Berdasarkan Transaksi Selesai
                      </a>
                    </li>
                  </ul>
                </div>

                <div class="card-body">
                  <div class="tab-content" id="profitLossTabsContent">
                    <!-- Tab 1: Berdasarkan Item -->
                    <div class="tab-pane fade show active" id="item-profit" role="tabpanel" aria-labelledby="item-profit-tab">
                      <div class="table-responsive">
                        <table class="table table-bordered datatables" id="dataTable-1">
                          <thead class="thead-light">
                            <tr>
                              <th style="width: 50px;" class="text-center">No</th>
                              <th>Nama Barang</th>
                              <th class="text-center">Qty Penjualan</th>
                              <th class="text-right">Harga Jual</th>
                              <th class="text-right">Harga Pembelian</th>
                              <th class="text-right">Laba Kotor</th>
                            </tr>
                          </thead>
                          <tbody>
                            @forelse($itemProfits as $index => $item)
                              <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td>{{ $item['nama'] }}</td>
                                <td class="text-center">{{ $item['qty'] }}</td>
                                <td class="text-right">Rp {{ number_format($item['harga_jual'], 0, ',', '.') }}</td>
                                <td class="text-right">Rp {{ number_format($item['harga_beli'], 0, ',', '.') }}</td>
                                <td class="text-right font-weight-bold {{ $item['laba_kotor'] >= 0 ? 'text-success' : 'text-danger' }}">
                                  Rp {{ number_format($item['laba_kotor'], 0, ',', '.') }}
                                </td>
                              </tr>
                            @empty
                              <tr>
                                <td colspan="6" class="text-center text-muted py-4">Tidak ada penjualan item pada periode ini.</td>
                              </tr>
                            @endforelse
                          </tbody>
                          @if($itemProfits->isNotEmpty())
                            <tfoot>
                              <tr class="font-weight-bold bg-light">
                                <td colspan="2" class="text-right">Total :</td>
                                <td class="text-center">{{ $itemProfits->sum('qty') }}</td>
                                <td class="text-right">Rp {{ number_format($itemProfits->sum('harga_jual'), 0, ',', '.') }}</td>
                                <td class="text-right">Rp {{ number_format($itemProfits->sum('harga_beli'), 0, ',', '.') }}</td>
                                <td class="text-right {{ $itemProfits->sum('laba_kotor') >= 0 ? 'text-success' : 'text-danger' }}">
                                  Rp {{ number_format($itemProfits->sum('laba_kotor'), 0, ',', '.') }}
                                </td>
                              </tr>
                            </tfoot>
                          @endif
                        </table>
                      </div>
                    </div>

                    <!-- Tab 2: Berdasarkan Transaksi Selesai -->
                    <div class="tab-pane fade" id="invoice-profit" role="tabpanel" aria-labelledby="invoice-profit-tab">
                      <div class="table-responsive">
                        <table class="table table-bordered datatables" id="dataTable-2">
                          <thead class="thead-light">
                            <tr>
                              <th style="width: 50px;" class="text-center">No</th>
                              <th>Nomor Faktur</th>
                              <th>Tanggal Penjualan</th>
                              <th>Nama Pelanggan</th>
                              <th class="text-right">Harga Jual</th>
                              <th class="text-right">Harga Pembelian</th>
                              <th class="text-right">Laba Kotor</th>
                            </tr>
                          </thead>
                          <tbody>
                            @forelse($transactions as $index => $trx)
                              @php
                                $cost = $trx->items->sum(fn ($item) => (float) ($item->product->harga_beli ?? 0) * $item->jumlah);
                                $profit = $trx->total - $cost;
                                $customerName = $trx->customer->nama ?? ($trx->nama_pelanggan ?: 'Walk-in customer');
                              @endphp
                              <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td>{{ $trx->no_faktur }}</td>
                                <td>{{ $trx->created_at->format('d-m-Y') }}</td>
                                <td>{{ $customerName }}</td>
                                <td class="text-right">Rp {{ number_format($trx->total, 0, ',', '.') }}</td>
                                <td class="text-right">Rp {{ number_format($cost, 0, ',', '.') }}</td>
                                <td class="text-right font-weight-bold {{ $profit >= 0 ? 'text-success' : 'text-danger' }}">
                                  Rp {{ number_format($profit, 0, ',', '.') }}
                                </td>
                              </tr>
                            @empty
                              <tr>
                                <td colspan="7" class="text-center text-muted py-4">Tidak ada transaksi pada periode ini.</td>
                              </tr>
                            @endforelse
                          </tbody>
                          @if($transactions->isNotEmpty())
                            <tfoot>
                              <tr class="font-weight-bold bg-light">
                                <td colspan="4" class="text-right">Total :</td>
                                <td class="text-right">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</td>
                                <td class="text-right">Rp {{ number_format($totalCostOfGoods, 0, ',', '.') }}</td>
                                <td class="text-right {{ $grossProfit >= 0 ? 'text-success' : 'text-danger' }}">
                                  Rp {{ number_format($grossProfit, 0, ',', '.') }}
                                </td>
                              </tr>
                            </tfoot>
                          @endif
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
