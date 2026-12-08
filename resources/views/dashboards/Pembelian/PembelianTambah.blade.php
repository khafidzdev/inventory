@extends('templates.dashboard')
@section('title', 'Tambah Pembelian')
@section('content')
      <main role="main" class="main-content">
        <div class="container-fluid">
          <div class="row justify-content-center">
            <div class="col-12">
              <div class="mb-3">
                <h2 class="mb-0 page-title font-weight-bold" style="color: #1b68ff;">Tambah Data Pembelian</h2>
              </div>

              @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                  <div class="mb-1"><i class="fe fe-alert-circle mr-2"></i>Terjadi kesalahan pengisian formulir:</div>
                  <ul class="mb-0 pl-3">
                    @foreach($errors->all() as $err)
                      <li>{{ $err }}</li>
                    @endforeach
                  </ul>
                  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
              @endif

              <div class="card shadow">
                <div class="card-body p-4">
                  <form action="{{ route('purchases.store') }}" method="POST">
                    @csrf
                    <div class="form-row">
                      <div class="form-group col-md-6">
                        <label for="supplier_id">Supplier <span class="text-danger">*</span></label>
                        <select class="form-control" id="supplier_id" name="supplier_id" required>
                          <option value="">-- Pilih Supplier --</option>
                          @foreach($suppliers as $s)
                            <option value="{{ $s->id }}" {{ old('supplier_id') == $s->id ? 'selected' : '' }}>
                              {{ $s->kode }} - {{ $s->nama }}
                            </option>
                          @endforeach
                        </select>
                      </div>
                      <div class="form-group col-md-6">
                        <label for="purchase_date">Tanggal Pembelian <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="purchase_date" name="purchase_date" value="{{ old('purchase_date', now()->toDateString()) }}" required>
                      </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-2 mt-3">
                      <h5 class="font-weight-bold mb-0">Daftar Barang</h5>
                      <button type="button" class="btn btn-sm btn-primary" id="addRowBtn">
                        <i class="fe fe-plus fe-12 mr-1"></i>Tambah Baris
                      </button>
                    </div>

                    <div class="table-responsive">
                      <table class="table table-bordered" id="itemsTable">
                        <thead class="thead-light">
                          <tr>
                            <th>Barang</th>
                            <th style="width: 110px;">Qty</th>
                            <th style="width: 170px;">Harga Beli (Rp)</th>
                            <th style="width: 170px;">Harga Jual (Rp)</th>
                            <th style="width: 160px;" class="text-right">Subtotal</th>
                            <th style="width: 70px;" class="text-center">Aksi</th>
                          </tr>
                        </thead>
                        <tbody id="itemsBody">
                          <tr class="item-row">
                            <td>
                              <select class="form-control product-select" name="items[0][product_id]" required>
                                <option value="">-- Pilih Barang --</option>
                                @foreach($products as $p)
                                  <option value="{{ $p->id }}" data-price="{{ (float) $p->harga_beli }}" data-selling-price="{{ (float) $p->harga_jual }}">
                                    {{ $p->sku }} - {{ $p->nama }} (Stok: {{ $p->stok }} {{ $p->unit->kode ?? '' }})
                                  </option>
                                @endforeach
                              </select>
                            </td>
                            <td>
                              <input type="number" min="1" step="1" class="form-control qty-input" name="items[0][quantity]" value="1" required>
                            </td>
                            <td>
                              <input type="number" min="0" step="0.01" class="form-control price-input" name="items[0][price]" value="0" required>
                              <small class="price-diff-hint d-block mt-1"></small>
                            </td>
                            <td>
                              <input type="number" min="0" step="0.01" class="form-control selling-price-input" name="items[0][selling_price]" value="0" placeholder="Harga jual">
                            </td>
                            <td class="text-right align-middle subtotal-cell">Rp 0</td>
                            <td class="text-center align-middle">
                              <button type="button" class="btn btn-sm btn-danger remove-row-btn" disabled>
                                <i class="fe fe-trash-2 fe-12"></i>
                              </button>
                            </td>
                          </tr>
                        </tbody>
                        <tfoot>
                          <tr>
                            <th colspan="4" class="text-right">Total Pembelian</th>
                            <th class="text-right text-primary" id="grandTotalCell">Rp 0</th>
                            <th></th>
                          </tr>
                        </tfoot>
                      </table>
                    </div>

                    <div class="row mt-3">
                      <div class="col-md-7">
                        <div class="form-group mb-0">
                          <label for="notes">Catatan</label>
                          <textarea class="form-control" id="notes" name="notes" rows="2" placeholder="Catatan pembelian (opsional)" maxlength="500">{{ old('notes') }}</textarea>
                        </div>
                      </div>
                      <div class="col-md-5 d-flex flex-column justify-content-end text-md-right mt-3 mt-md-0">
                        <div class="text-muted small">Jumlah Total Item: <strong id="totalQtyCell">1</strong></div>
                        <div class="h4 font-weight-bold text-primary mb-0" id="grandTotalSummary">Rp 0</div>
                      </div>
                    </div>

                    <div class="border-top mt-4 pt-3 d-flex justify-content-end">
                      <a href="{{ route('purchases.index') }}" class="btn btn-secondary mr-2">Batal</a>
                      <button type="submit" class="btn btn-primary">Simpan Pembelian</button>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </main>

      <script>
        document.addEventListener('DOMContentLoaded', function () {
          var rowIndex = 1;

          function formatRupiah(num) {
            return 'Rp ' + Math.round(num).toLocaleString('id-ID');
          }

          function recalc() {
            var grandTotal = 0;
            var totalQty = 0;
            $('#itemsBody .item-row').each(function () {
              var qty = parseFloat($(this).find('.qty-input').val()) || 0;
              var price = parseFloat($(this).find('.price-input').val()) || 0;
              var oldPrice = parseFloat($(this).find('.product-select option:selected').data('price'));
              var hint = $(this).find('.price-diff-hint');

              if (!isNaN(oldPrice) && $(this).find('.product-select').val()) {
                if (price > oldPrice) {
                  hint.html('<span class="text-danger">Naik dari ' + formatRupiah(oldPrice) + '</span>');
                } else if (price < oldPrice) {
                  hint.html('<span class="text-success">Turun dari ' + formatRupiah(oldPrice) + '</span>');
                } else {
                  hint.text('');
                }
              } else {
                hint.text('');
              }

              var sub = qty * price;
              totalQty += qty;
              grandTotal += sub;
              $(this).find('.subtotal-cell').text(formatRupiah(sub));
            });
            $('#grandTotalCell').text(formatRupiah(grandTotal));
            $('#grandTotalSummary').text(formatRupiah(grandTotal));
            $('#totalQtyCell').text(totalQty);

            var rowCount = $('#itemsBody .item-row').length;
            $('#itemsBody .remove-row-btn').prop('disabled', rowCount <= 1);
          }

          $('#addRowBtn').on('click', function () {
            var firstRow = $('#itemsBody .item-row:first').clone();
            firstRow.find('select').attr('name', 'items[' + rowIndex + '][product_id]').val('');
            firstRow.find('.qty-input').attr('name', 'items[' + rowIndex + '][quantity]').val(1);
            firstRow.find('.price-input').attr('name', 'items[' + rowIndex + '][price]').val(0);
            firstRow.find('.selling-price-input').attr('name', 'items[' + rowIndex + '][selling_price]').val(0);
            firstRow.find('.price-diff-hint').text('');
            firstRow.find('.subtotal-cell').text('Rp 0');
            $('#itemsBody').append(firstRow);
            rowIndex++;
            recalc();
          });

          $(document).on('click', '.remove-row-btn', function () {
            if ($('#itemsBody .item-row').length > 1) {
              $(this).closest('.item-row').remove();
              recalc();
            }
          });

          $(document).on('change', '.product-select', function () {
            var selected = $(this).find('option:selected');
            var price = selected.data('price');
            var sellingPrice = selected.data('selling-price');
            var row = $(this).closest('.item-row');
            if (price !== undefined) {
              row.find('.price-input').val(price);
            }
            if (sellingPrice !== undefined) {
              row.find('.selling-price-input').val(sellingPrice);
            }
            recalc();
          });

          $(document).on('input', '.qty-input, .price-input', recalc);
          recalc();
        });
      </script>
@endsection

