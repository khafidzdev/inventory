@extends('templates.dashboard')
@section('title', 'Lap. Pengeluaran')
@section('content')
      <main role="main" class="main-content">
        <div class="container-fluid">
          <div class="row justify-content-center">
            <div class="col-12">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="mb-0 page-title font-weight-bold" style="color: #1b68ff;">Lap. Pengeluaran</h2>
                <button type="button" class="btn btn-primary no-print" onclick="window.print()">
                  <i class="fe fe-printer fe-12 mr-1"></i>Cetak
                </button>
              </div>

              <!-- Filter Otomatis -->
              <div class="card shadow mb-3 no-print">
                <div class="card-body py-3">
                  <form method="GET" action="{{ route('reports.expenses') }}" class="form-row align-items-end">
                    <div class="form-group col-md-3 mb-md-0">
                      <label for="start_date">Dari Tanggal</label>
                      <input type="date" class="form-control" id="start_date" name="start_date" value="{{ $startDate }}" onchange="this.form.submit()">
                    </div>
                    <div class="form-group col-md-3 mb-md-0">
                      <label for="end_date">Sampai Tanggal</label>
                      <input type="date" class="form-control" id="end_date" name="end_date" value="{{ $endDate }}" onchange="this.form.submit()">
                    </div>
                    <div class="form-group col-md-4 mb-md-0">
                      <label for="category_id">Kategori Biaya</label>
                      <select class="form-control" id="category_id" name="category_id" onchange="this.form.submit()">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $category)
                          <option value="{{ $category->id }}" {{ request('category_id') === $category->id ? 'selected' : '' }}>{{ $category->nama }}</option>
                        @endforeach
                      </select>
                    </div>
                    <div class="form-group col-md-2 mb-0">
                      <a href="{{ route('reports.expenses') }}" class="btn btn-secondary" title="Reset Filter" aria-label="Reset Filter">
                        <i class="fe fe-refresh-cw fe-14"></i>
                      </a>
                    </div>
                  </form>
                </div>
              </div>

              <!-- Ringkasan -->
              <div class="row my-3">
                <div class="col-md-6 col-xl-3 mb-3">
                  <div class="kpi-box shadow-sm" style="background: #00b4d8;">
                    <div class="p-3 d-flex justify-content-between align-items-center">
                      <div>
                        <div class="h3 font-weight-bold text-white mb-0">{{ number_format($totalTransactions, 0, ',', '.') }}</div>
                        <div class="small text-white mt-1">Total Transaksi Biaya</div>
                      </div>
                      <i class="fe fe-file-text" style="font-size: 42px; color: rgba(0, 0, 0, 0.18);"></i>
                    </div>
                    <a href="{{ route('expenses.create') }}" class="kpi-box-footer">Biaya Baru <i class="fe fe-arrow-right-circle fe-12 ml-1"></i></a>
                  </div>
                </div>
                <div class="col-md-6 col-xl-3 mb-3">
                  <div class="kpi-box shadow-sm" style="background: #dd4b39;">
                    <div class="p-3 d-flex justify-content-between align-items-center">
                      <div>
                        <div class="h4 font-weight-bold text-white mb-0">Rp {{ number_format($totalAmount, 0, ',', '.') }}</div>
                        <div class="small text-white mt-1">Total Pengeluaran</div>
                      </div>
                      <i class="fe fe-minus-circle" style="font-size: 42px; color: rgba(0, 0, 0, 0.18);"></i>
                    </div>
                    <a href="{{ route('expenses.index') }}" class="kpi-box-footer">Daftar Biaya <i class="fe fe-arrow-right-circle fe-12 ml-1"></i></a>
                  </div>
                </div>
                <div class="col-md-6 col-xl-3 mb-3">
                  <div class="kpi-box shadow-sm" style="background: #f39c12;">
                    <div class="p-3 d-flex justify-content-between align-items-center">
                      <div>
                        <div class="h4 font-weight-bold text-white mb-0">Rp {{ number_format($avgAmount, 0, ',', '.') }}</div>
                        <div class="small text-white mt-1">Rata-rata Pengeluaran</div>
                      </div>
                      <i class="fe fe-bar-chart-2" style="font-size: 42px; color: rgba(0, 0, 0, 0.18);"></i>
                    </div>
                    <a href="{{ route('expense-categories.index') }}" class="kpi-box-footer">Kategori Biaya <i class="fe fe-arrow-right-circle fe-12 ml-1"></i></a>
                  </div>
                </div>
                <div class="col-md-6 col-xl-3 mb-3">
                  <div class="kpi-box shadow-sm" style="background: #00a65a;">
                    <div class="p-3 d-flex justify-content-between align-items-center">
                      <div>
                        <div class="h3 font-weight-bold text-white mb-0">{{ number_format($categoriesUsed, 0, ',', '.') }}</div>
                        <div class="small text-white mt-1">Kategori Terpakai</div>
                      </div>
                      <i class="fe fe-tag" style="font-size: 42px; color: rgba(0, 0, 0, 0.18);"></i>
                    </div>
                    <a href="#dataTable-1" class="kpi-box-footer">Lihat Tabel <i class="fe fe-arrow-right-circle fe-12 ml-1"></i></a>
                  </div>
                </div>
              </div>

              <!-- Tabel Laporan -->
              <div class="card shadow">
                <div class="card-body">
                  <h5 class="card-title font-weight-bold mb-3">Rincian Pengeluaran ({{ $startDate }} s/d {{ $endDate }})</h5>
                  <div class="table-responsive">
                    <table class="table table-bordered datatables" id="dataTable-1">
                      <thead class="thead-light">
                        <tr>
                          <th style="width: 50px;" class="text-center">No</th>
                          <th>Tanggal</th>
                          <th>Kategori</th>
                          <th>Nomor Referensi</th>
                          <th>Biaya Untuk</th>
                          <th class="text-right">Jumlah</th>
                          <th>Catatan</th>
                          <th>Dibuat Oleh</th>
                        </tr>
                      </thead>
                      <tbody>
                        @foreach($expenses as $index => $expense)
                          <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>{{ $expense->tanggal?->format('d/m/Y') ?? '-' }}</td>
                            <td>{{ $expense->category->nama ?? '-' }}</td>
                            <td>{{ $expense->nomor_referensi ?: '-' }}</td>
                            <td>{{ $expense->biaya_untuk }}</td>
                            <td class="text-right font-weight-bold">Rp {{ number_format($expense->jumlah, 0, ',', '.') }}</td>
                            <td>{{ $expense->catatan ?: '-' }}</td>
                            <td>{{ $expense->user->nama ?? '-' }}</td>
                          </tr>
                        @endforeach
                      </tbody>
                      @if($expenses->isNotEmpty())
                        <tfoot>
                          <tr class="font-weight-bold bg-light">
                            <td colspan="5" class="text-right">Total :</td>
                            <td class="text-right">Rp {{ number_format($totalAmount, 0, ',', '.') }}</td>
                            <td colspan="2"></td>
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
@endsection

