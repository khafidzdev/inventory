@extends('templates.dashboard')
@section('title', 'Laporan Shift Kasir')
@section('content')
      <main role="main" class="main-content">
        <div class="container-fluid">
          <div class="row justify-content-center">
            <div class="col-12">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="mb-0 page-title font-weight-bold" style="color: #1b68ff;">Laporan Shift Kasir</h2>
              </div>

              <!-- Filter & Tabel Shift -->
              <div class="card shadow">
                <div class="card-body">
                  <h5 class="card-title font-weight-bold mb-3">Riwayat Shift ({{ \Carbon\Carbon::parse($date)->format('d/m/Y') }})</h5>

                  <form method="GET" action="{{ route('reports.shifts') }}" class="form-row align-items-end mb-3 no-print">
                    <div class="form-group col-md-4 mb-md-0">
                      <label for="date">Tanggal</label>
                      <input type="date" class="form-control" id="date" name="date" value="{{ $date }}" onchange="this.form.submit()">
                    </div>
                    <div class="form-group col-md-4 mb-0">
                      <a href="{{ route('reports.shifts') }}" class="btn btn-secondary" title="Reset Filter" aria-label="Reset Filter">
                        <i class="fe fe-refresh-cw fe-14"></i>
                      </a>
                    </div>
                  </form>

                  <div class="table-responsive">
                    <table class="table table-bordered datatables" id="dataTable-1" data-report-export="1">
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

