@extends('templates.dashboard')
@section('title', 'Laporan Shift Kasir')
@section('content')
      <main role="main" class="main-content">
        <div class="container-fluid">
          <div class="row justify-content-center">
            <div class="col-12">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="mb-0 page-title font-weight-bold" style="color: #1b68ff;">Laporan Shift Kasir</h2>
                <button type="button" class="btn btn-primary no-print" onclick="window.print()">
                  <i class="fe fe-printer fe-12 mr-1"></i>Cetak
                </button>
              </div>

              <!-- Filter Otomatis -->
              <div class="card shadow mb-4 no-print">
                <div class="card-body py-3">
                  <form method="GET" action="{{ route('reports.shifts') }}" class="form-row align-items-end">
                    <div class="form-group col-md-3 mb-md-0">
                      <label for="start_date">Dari Tanggal</label>
                      <input type="date" class="form-control" id="start_date" name="start_date" value="{{ $startDate }}" onchange="this.form.submit()">
                    </div>
                    <div class="form-group col-md-3 mb-md-0">
                      <label for="end_date">Sampai Tanggal</label>
                      <input type="date" class="form-control" id="end_date" name="end_date" value="{{ $endDate }}" onchange="this.form.submit()">
                    </div>
                    @if(auth()->user()?->isSuperAdmin())
                    <div class="form-group col-md-4 mb-md-0">
                      <label for="user_id">Kasir</label>
                      <select class="form-control" id="user_id" name="user_id" onchange="this.form.submit()">
                        <option value="">Semua Kasir</option>
                        @foreach($cashiers as $c)
                          <option value="{{ $c->id }}" {{ request('user_id') === $c->id ? 'selected' : '' }}>{{ $c->nama }}</option>
                        @endforeach
                      </select>
                    </div>
                    @endif
                    <div class="form-group col-md-2 mb-0">
                      <a href="{{ route('reports.shifts') }}" class="btn btn-secondary" title="Reset Filter" aria-label="Reset Filter">
                        <i class="fe fe-refresh-cw fe-14"></i>
                      </a>
                    </div>
                  </form>
                </div>
              </div>

              <!-- Ringkasan -->
              @php
                $totalShifts = $shifts->count();
                $openShifts = $shifts->where('status', 'open')->count();
                $closedShifts = $shifts->where('status', '!=', 'open')->count();
                $totalKasAwal = $shifts->sum('kas_awal');
              @endphp
              <div class="row my-3">
                <div class="col-md-6 col-xl-3 mb-3">
                  <div class="kpi-box shadow-sm" style="background: #00b4d8;">
                    <div class="p-3 d-flex justify-content-between align-items-center">
                      <div>
                        <div class="h3 font-weight-bold text-white mb-0">{{ number_format($totalShifts, 0, ',', '.') }}</div>
                        <div class="small text-white mt-1">Total Shift</div>
                      </div>
                      <i class="fe fe-clock" style="font-size: 42px; color: rgba(0, 0, 0, 0.18);"></i>
                    </div>
                    <a href="#dataTable-1" class="kpi-box-footer">Lihat Tabel <i class="fe fe-arrow-right-circle fe-12 ml-1"></i></a>
                  </div>
                </div>
                <div class="col-md-6 col-xl-3 mb-3">
                  <div class="kpi-box shadow-sm" style="background: #00a65a;">
                    <div class="p-3 d-flex justify-content-between align-items-center">
                      <div>
                        <div class="h3 font-weight-bold text-white mb-0">{{ number_format($openShifts, 0, ',', '.') }}</div>
                        <div class="small text-white mt-1">Shift Aktif</div>
                      </div>
                      <i class="fe fe-play-circle" style="font-size: 42px; color: rgba(0, 0, 0, 0.18);"></i>
                    </div>
                    <a href="{{ route('cashier.index') }}" class="kpi-box-footer">Buka Kasir <i class="fe fe-arrow-right-circle fe-12 ml-1"></i></a>
                  </div>
                </div>
                <div class="col-md-6 col-xl-3 mb-3">
                  <div class="kpi-box shadow-sm" style="background: #f39c12;">
                    <div class="p-3 d-flex justify-content-between align-items-center">
                      <div>
                        <div class="h3 font-weight-bold text-white mb-0">{{ number_format($closedShifts, 0, ',', '.') }}</div>
                        <div class="small text-white mt-1">Shift Selesai</div>
                      </div>
                      <i class="fe fe-check-square" style="font-size: 42px; color: rgba(0, 0, 0, 0.18);"></i>
                    </div>
                    <a href="{{ route('reports.sales') }}" class="kpi-box-footer">Laporan Penjualan <i class="fe fe-arrow-right-circle fe-12 ml-1"></i></a>
                  </div>
                </div>
                <div class="col-md-6 col-xl-3 mb-3">
                  <div class="kpi-box shadow-sm" style="background: #dd4b39;">
                    <div class="p-3 d-flex justify-content-between align-items-center">
                      <div>
                        <div class="h4 font-weight-bold text-white mb-0">Rp {{ number_format($totalKasAwal, 0, ',', '.') }}</div>
                        <div class="small text-white mt-1">Total Kas Awal</div>
                      </div>
                      <i class="fe fe-dollar-sign" style="font-size: 42px; color: rgba(0, 0, 0, 0.18);"></i>
                    </div>
                    <a href="#dataTable-1" class="kpi-box-footer">Rincian Shift <i class="fe fe-arrow-right-circle fe-12 ml-1"></i></a>
                  </div>
                </div>
              </div>

              <!-- Tabel Shift -->
              <div class="card shadow">
                <div class="card-body">
                  <h5 class="card-title font-weight-bold mb-3">Riwayat Shift ({{ $startDate }} s/d {{ $endDate }})</h5>
                  <div class="table-responsive">
                    <table class="table table-bordered datatables" id="dataTable-1">
                      <thead class="thead-light">
                        <tr>
                          <th style="width: 50px;" class="text-center">No</th>
                          <th>Kasir</th>
                          <th>Waktu Mulai</th>
                          <th>Waktu Selesai</th>
                          <th class="text-right">Kas Awal</th>
                          <th class="text-right">Kas Akhir</th>
                          <th class="text-center">Status</th>
                        </tr>
                      </thead>
                      <tbody>
                        @forelse($shifts as $index => $shift)
                          <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>{{ $shift->user->nama ?? '-' }}</td>
                            <td>{{ $shift->waktu_mulai?->format('d/m/Y H:i') ?? '-' }}</td>
                            <td>{{ $shift->waktu_selesai?->format('d/m/Y H:i') ?? '-' }}</td>
                            <td class="text-right">Rp {{ number_format($shift->kas_awal, 0, ',', '.') }}</td>
                            <td class="text-right">{{ $shift->kas_akhir !== null ? 'Rp ' . number_format($shift->kas_akhir, 0, ',', '.') : '-' }}</td>
                            <td class="text-center">
                              @if($shift->status === 'open')
                                <span class="badge badge-success">Aktif</span>
                              @else
                                <span class="badge badge-secondary">Selesai</span>
                              @endif
                            </td>
                          </tr>
                        @empty
                          <tr>
                            <td colspan="7" class="text-center text-muted py-4">Belum ada data shift pada periode ini.</td>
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

