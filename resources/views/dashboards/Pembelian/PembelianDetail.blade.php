@extends('templates.dashboard')
@section('title', 'Detail Pembelian')
@section('content')
<main role="main" class="main-content">
  <div class="container-fluid">
    <div class="row justify-content-center">
      <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-3 no-print">
          <a href="{{ route('purchases.index') }}" class="btn btn-secondary btn-sm">
            <i class="fe fe-arrow-left fe-12 mr-1"></i>Daftar Pembelian
          </a>
          <button type="button" class="btn btn-primary btn-sm" onclick="window.print()">
            <i class="fe fe-printer fe-12 mr-1"></i>Cetak
          </button>
        </div>

        <div class="card shadow receipt-card">
          <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-start mb-4 border-bottom pb-3">
              <div>
                <h4 class="font-weight-bold text-primary mb-1">BUKTI PEMBELIAN</h4>
                <div class="text-muted small">{{ $purchase->no_pembelian }}</div>
              </div>
              <div class="text-right small">
                <div><strong>Tanggal:</strong> {{ $purchase->tanggal_pembelian->format('d/m/Y') }}</div>
                <div><strong>Supplier:</strong> {{ $purchase->supplier->nama ?? '-' }}</div>
                <div><strong>Petugas:</strong> {{ $purchase->user->nama ?? '-' }}</div>
              </div>
            </div>

            <table class="table table-sm table-bordered mb-3">
              <thead class="thead-light">
                <tr>
                  <th>Barang</th>
                  <th class="text-center">Qty</th>
                  <th class="text-right">Harga Beli</th>
                  <th class="text-right">Subtotal</th>
                </tr>
              </thead>
              <tbody>
                @foreach($purchase->items as $item)
                  <tr>
                    <td>
                      <div class="font-weight-bold">{{ $item->product->nama ?? 'Barang' }}</div>
                      <div class="text-muted small">{{ $item->product->sku ?? '' }}</div>
                    </td>
                    <td class="text-center">{{ $item->jumlah }} {{ $item->product->unit->kode ?? '' }}</td>
                    <td class="text-right">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                  </tr>
                @endforeach
              </tbody>
              <tfoot>
                <tr>
                  <th colspan="3" class="text-right">Total Pembelian</th>
                  <th class="text-right text-primary">Rp {{ number_format($purchase->total, 0, ',', '.') }}</th>
                </tr>
              </tfoot>
            </table>

            @if($purchase->catatan)
              <div class="small text-muted border-top pt-2">
                <strong>Catatan:</strong> {{ $purchase->catatan }}
              </div>
            @endif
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

