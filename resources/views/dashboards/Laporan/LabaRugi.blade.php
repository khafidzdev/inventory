@extends('templates.dashboard')
@section('title', 'Lap. Untung & Rugi')
@section('content')
      <main role="main" class="main-content">
        <div class="container-fluid">
          <div class="row justify-content-center">
            <div class="col-12">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="mb-0 page-title font-weight-bold" style="color: #1b68ff;">Lap. Untung &amp; Rugi</h2>
              </div>

              <!-- Filter Tanggal -->
              <div class="card shadow mb-3 no-print">
                <div class="card-body py-3">
                  <form method="GET" action="{{ route('reports.profit-loss') }}" id="profitLossFilterForm" class="form-row align-items-end">
                    <input type="hidden" name="start_date" id="pl_start_date" value="{{ $startDate }}">
                    <input type="hidden" name="end_date" id="pl_end_date" value="{{ $endDate }}">

                    <div class="form-group col-auto mb-2 mb-md-0">
                      <label class="d-block">Pilih Tanggal</label>
                      <div class="dropdown d-inline-block">
                        <button class="btn btn-light border dropdown-toggle" type="button" id="dateRangeDropdownBtn" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                          <i class="fe fe-calendar fe-12 mr-1 text-muted"></i>
                          <span id="dateRangeLabel">{{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</span>
                        </button>
                        <div class="dropdown-menu p-2" aria-labelledby="dateRangeDropdownBtn" style="min-width: 220px;">
                          <button type="button" class="dropdown-item rounded preset-range-btn" data-range="today">Hari Ini</button>
                          <button type="button" class="dropdown-item rounded preset-range-btn" data-range="yesterday">Kemarin</button>
                          <button type="button" class="dropdown-item rounded preset-range-btn" data-range="last_7_days">7 Hari Terakhir</button>
                          <button type="button" class="dropdown-item rounded preset-range-btn" data-range="last_30_days">30 Hari Terakhir</button>
                          <button type="button" class="dropdown-item rounded preset-range-btn" data-range="this_month">Bulan Ini</button>
                          <button type="button" class="dropdown-item rounded preset-range-btn" data-range="last_month">Bulan Lalu</button>
                          <div class="dropdown-divider"></div>
                          <button type="button" class="dropdown-item rounded" id="customRangeToggleBtn">Custom Range</button>
                        </div>
                      </div>
                    </div>

                    <div class="form-group col-md-3 mb-2 mb-md-0 d-none custom-range-field">
                      <label for="custom_start_date">Dari Tanggal</label>
                      <input type="date" class="form-control" id="custom_start_date" value="{{ $startDate }}">
                    </div>
                    <div class="form-group col-md-3 mb-2 mb-md-0 d-none custom-range-field">
                      <label for="custom_end_date">Sampai Tanggal</label>
                      <input type="date" class="form-control" id="custom_end_date" value="{{ $endDate }}">
                    </div>
                    <div class="form-group col-auto mb-2 mb-md-0 d-none custom-range-field">
                      <button type="button" class="btn btn-success" id="applyCustomRangeBtn">Apply</button>
                    </div>

                    <div class="form-group col-auto mb-0">
                      <a href="{{ route('reports.profit-loss') }}" class="btn btn-secondary" title="Reset Filter" aria-label="Reset Filter">
                        <i class="fe fe-refresh-cw fe-14"></i>
                      </a>
                    </div>
                  </form>
                </div>
              </div>

              <!-- Ringkasan 2 Card -->
              <div class="row my-3">
                <div class="col-md-6 mb-3">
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
                <div class="col-md-6 mb-3">
                  <div class="kpi-box shadow-sm" style="background: #00a65a;">
                    <div class="p-3 d-flex justify-content-between align-items-center">
                      <div>
                        <div class="h4 font-weight-bold text-white mb-0">Rp {{ number_format($netProfit, 0, ',', '.') }}</div>
                        <div class="small text-white mt-1">Laba Bersih (Laba Kotor: Rp {{ number_format($grossProfit, 0, ',', '.') }})</div>
                      </div>
                      <i class="fe fe-trending-up" style="font-size: 42px; color: rgba(0, 0, 0, 0.18);"></i>
                    </div>
                    <a href="#dataTable-1" class="kpi-box-footer">Lihat Rincian <i class="fe fe-arrow-right-circle fe-12 ml-1"></i></a>
                  </div>
                </div>
              </div>

              <!-- Tabel Rincian Laba -->
              <div class="card shadow">
                <div class="card-body">
                  <h5 class="card-title font-weight-bold mb-3">Rincian Laba Penjualan ({{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }})</h5>

                  <div class="table-responsive">
                    <table class="table table-bordered datatables" id="dataTable-1" data-report-export="1">
                      <thead class="thead-light">
                        <tr>
                          <th style="width: 50px;" class="text-center">No</th>
                          <th>No. Faktur</th>
                          <th>Tanggal</th>
                          <th>Pelanggan</th>
                          <th class="text-right">Penjualan</th>
                          <th class="text-right">Modal (HPP)</th>
                          <th class="text-right">Laba</th>
                        </tr>
                      </thead>
                      <tbody>
                        @foreach($transactions as $index => $trx)
                          @php
                            $cost = $trx->items->sum(fn ($item) => (float) ($item->product->harga_beli ?? 0) * $item->jumlah);
                            $profit = $trx->total - $cost;
                            $customerName = $trx->customer->nama ?? ($trx->nama_pelanggan ?: 'Walk-in customer');
                          @endphp
                          <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>{{ $trx->no_faktur }}</td>
                            <td>{{ $trx->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $customerName }}</td>
                            <td class="text-right">Rp {{ number_format($trx->total, 0, ',', '.') }}</td>
                            <td class="text-right">Rp {{ number_format($cost, 0, ',', '.') }}</td>
                            <td class="text-right font-weight-bold {{ $profit >= 0 ? 'text-success' : 'text-danger' }}">
                              Rp {{ number_format($profit, 0, ',', '.') }}
                            </td>
                          </tr>
                        @endforeach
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
      </main>
      <script>
        document.addEventListener('DOMContentLoaded', function () {
          var form = document.getElementById('profitLossFilterForm');
          var startInput = document.getElementById('pl_start_date');
          var endInput = document.getElementById('pl_end_date');

          function fmt(date) {
            var y = date.getFullYear();
            var m = String(date.getMonth() + 1).padStart(2, '0');
            var d = String(date.getDate()).padStart(2, '0');
            return y + '-' + m + '-' + d;
          }

          document.querySelectorAll('.preset-range-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
              var now = new Date();
              var start = new Date(now);
              var end = new Date(now);
              var range = this.dataset.range;

              if (range === 'yesterday') {
                start.setDate(now.getDate() - 1);
                end.setDate(now.getDate() - 1);
              } else if (range === 'last_7_days') {
                start.setDate(now.getDate() - 6);
              } else if (range === 'last_30_days') {
                start.setDate(now.getDate() - 29);
              } else if (range === 'this_month') {
                start = new Date(now.getFullYear(), now.getMonth(), 1);
              } else if (range === 'last_month') {
                start = new Date(now.getFullYear(), now.getMonth() - 1, 1);
                end = new Date(now.getFullYear(), now.getMonth(), 0);
              }

              startInput.value = fmt(start);
              endInput.value = fmt(end);
              form.submit();
            });
          });

          document.getElementById('customRangeToggleBtn')?.addEventListener('click', function () {
            document.querySelectorAll('.custom-range-field').forEach(function (el) {
              el.classList.remove('d-none');
            });
          });

          document.getElementById('applyCustomRangeBtn')?.addEventListener('click', function () {
            startInput.value = document.getElementById('custom_start_date').value;
            endInput.value = document.getElementById('custom_end_date').value;
            form.submit();
          });
        });
      </script>
@endsection
