@extends('templates.dashboard')
@section('title', 'Faktur Penjualan')
@section('content')
<main role="main" class="main-content">
  <div class="container-fluid">
    <div class="row justify-content-center">
      <div class="col-12">
        @if(session('success'))
          <div class="alert alert-success alert-dismissible fade show no-print" role="alert">
            <i class="fe fe-check-circle mr-2"></i>{{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
        @endif

        <div class="card shadow receipt-card">
          <div class="card-body p-4">
            <!-- Header Faktur -->
            <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
              <div>
                <h4 class="font-weight-bold text-primary mb-0">
                  <i class="fe fe-file-text mr-2"></i>Faktur Penjualan
                </h4>
                <small class="text-muted">STRUK PEMBAYARAN</small>
              </div>
              <div class="text-right small text-muted">
                Tanggal: <strong>{{ $transaction->created_at->format('d-m-Y H:i:s') }}</strong>
              </div>
            </div>

            <!-- 3 Kolom Info -->
            <div class="row small mb-4">
              <div class="col-md-6 mb-2 mb-md-0">
                <div class="text-muted font-italic">Kasir / Petugas</div>
                <div class="font-weight-bold text-dark">{{ $transaction->user->nama ?? '-' }}</div>
                <div class="text-muted font-italic mt-2">Pelanggan</div>
                <div class="font-weight-bold text-dark">{{ $transaction->nama_pelanggan ?? 'Walk-in Customer' }}</div>
              </div>
              <div class="col-md-6 text-md-right">
                <div class="font-weight-bold text-dark">Faktur #{{ $transaction->no_faktur }}</div>
                <div>Status Penjualan: <strong>Selesai</strong></div>
                <div>Metode Pembayaran: <strong class="text-uppercase">{{ $transaction->metode_pembayaran }}</strong></div>
              </div>
            </div>

            <!-- Tabel Item -->
            <div class="table-responsive mb-4">
              <table class="table table-bordered mb-0">
                <thead class="thead-light">
                  <tr>
                    <th style="width: 50px;" class="text-center">#</th>
                    <th>Nama Barang</th>
                    <th class="text-right">Harga Satuan</th>
                    <th class="text-center">Kuantitas</th>
                    <th class="text-right">Jumlah Total</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($transaction->items as $idx => $item)
                    <tr>
                      <td class="text-center">{{ $idx + 1 }}</td>
                      <td>
                        <div class="text-dark">{{ $item->product->nama ?? 'Produk' }}</div>
                        @if($item->product?->sku)
                          <small class="text-muted">{{ $item->product->sku }}</small>
                        @endif
                      </td>
                      <td class="text-right">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                      <td class="text-center">{{ $item->jumlah }} {{ $item->product->unit->kode ?? '' }}</td>
                      <td class="text-right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                  @endforeach
                </tbody>
                <tfoot>
                  <tr class="bg-light font-weight-bold">
                    <td colspan="3" class="text-center">Total</td>
                    <td class="text-center">{{ $transaction->items->sum('quantity') }}</td>
                    <td class="text-right">Rp {{ number_format($transaction->total, 0, ',', '.') }}</td>
                  </tr>
                </tfoot>
              </table>
            </div>

            <!-- Bawah: Catatan & Informasi Pembayaran di Kiri, Ringkasan di Kanan -->
            <div class="row">
              <div class="col-md-7 mb-3 mb-md-0">
                <div class="small mb-3">
                  <strong>Catatan:</strong> {{ $transaction->catatan ?: '-' }}
                </div>
                <div class="text-primary small font-weight-bold mb-2">Informasi Pembayaran :</div>
                <div class="table-responsive">
                  <table class="table table-sm table-bordered mb-0">
                    <thead class="thead-light">
                      <tr>
                        <th style="width: 40px;" class="text-center">#</th>
                        <th>Tanggal</th>
                        <th>Tipe Pembayaran</th>
                        <th class="text-right">Pembayaran</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <td class="text-center">1</td>
                        <td>{{ $transaction->created_at->format('d-m-Y') }}</td>
                        <td class="text-uppercase">{{ $transaction->metode_pembayaran }}</td>
                        <td class="text-right">Rp {{ number_format($transaction->jumlah_bayar, 0, ',', '.') }}</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>

              <div class="col-md-5">
                <table class="table table-sm table-borderless mb-0">
                  <tr>
                    <td class="text-right text-muted">Subtotal</td>
                    <td class="text-right font-weight-bold" style="width: 150px;">Rp {{ number_format($transaction->total, 0, ',', '.') }}</td>
                  </tr>
                  <tr>
                    <td class="text-right text-muted">Total Keseluruhan</td>
                    <td class="text-right font-weight-bold text-primary">Rp {{ number_format($transaction->total, 0, ',', '.') }}</td>
                  </tr>
                  <tr>
                    <td class="text-right text-muted">Jumlah Bayar</td>
                    <td class="text-right font-weight-bold">Rp {{ number_format($transaction->jumlah_bayar, 0, ',', '.') }}</td>
                  </tr>
                  <tr>
                    <td class="text-right text-muted">Kembalian</td>
                    <td class="text-right font-weight-bold text-success">Rp {{ number_format($transaction->kembalian, 0, ',', '.') }}</td>
                  </tr>
                </table>
              </div>
            </div>

            <!-- Action Buttons -->
            <div class="border-top mt-4 pt-3 no-print">
              <a href="{{ route('cashier.history') }}" class="btn btn-secondary btn-sm mr-1">
                <i class="fe fe-x fe-12 mr-1"></i>Close
              </a>
              <button type="button" class="btn btn-primary btn-sm" onclick="window.print()">
                <i class="fe fe-printer fe-12 mr-1"></i>Print
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
@if(request()->boolean('print'))
<script>
  document.addEventListener('DOMContentLoaded', function () {
    window.print();
  });
</script>
@endif
@endsection
