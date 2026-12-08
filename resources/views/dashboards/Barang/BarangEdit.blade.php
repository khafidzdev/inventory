@extends('templates.dashboard')
@section('title', 'Edit Barang')
@section('content')
      <main role="main" class="main-content">
        <div class="container-fluid">
          <div class="row justify-content-center">
            <div class="col-12">
              <div class="mb-3">
                <h2 class="mb-0 page-title font-weight-bold" style="color: #1b68ff;">
                  Edit Data Produk
                </h2>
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
                  <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row">
                      <div class="col-lg-8 pr-lg-4">
                        <div class="form-row">
                          <div class="form-group col-md-6">
                            <label for="code">Kode Barang</label>
                            <input type="text" class="form-control" id="code" name="code" value="{{ old('code', $product->kode) }}" placeholder="Kosongkan untuk otomatis (mis. BR0001)" maxlength="50">
                          </div>
                          <div class="form-group col-md-6">
                            <label for="sku">SKU (Kode Unik Produk) <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="sku" name="sku" value="{{ old('sku', $product->sku) }}" placeholder="Contoh: PRD-001" required maxlength="64">
                          </div>
                        </div>
                        <div class="form-group">
                          <label for="name">Nama Produk <span class="text-danger">*</span></label>
                          <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $product->nama) }}" placeholder="Masukkan nama lengkap produk" required maxlength="255">
                        </div>
                        <div class="form-row">
                          <div class="form-group col-md-6">
                            <label for="category_id">Kategori <span class="text-danger">*</span></label>
                            <select class="form-control" id="category_id" name="category_id" required>
                              <option value="">-- Pilih Kategori --</option>
                              @foreach($categories as $c)
                                <option value="{{ $c->id }}" {{ old('category_id', $product->kategori_id) == $c->id ? 'selected' : '' }}>
                                  {{ $c->nama }} ({{ $c->kode }})
                                </option>
                              @endforeach
                            </select>
                          </div>
                          <div class="form-group col-md-6">
                            <label for="unit_id">Satuan <span class="text-danger">*</span></label>
                            <select class="form-control" id="unit_id" name="unit_id" required>
                              <option value="">-- Pilih Satuan --</option>
                              @foreach($units as $u)
                                <option value="{{ $u->id }}" {{ old('unit_id', $product->satuan_id) == $u->id ? 'selected' : '' }}>
                                  {{ $u->nama }} ({{ $u->kode }})
                                </option>
                              @endforeach
                            </select>
                          </div>
                        </div>
                        <div class="form-row">
                          <div class="form-group col-md-6">
                            <label for="purchase_price">Harga Beli (Rp) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0" class="form-control" id="purchase_price" name="purchase_price" value="{{ old('purchase_price', $product->harga_beli) }}" required>
                          </div>
                          <div class="form-group col-md-6">
                            <label for="selling_price">Harga Jual (Rp) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0" class="form-control" id="selling_price" name="selling_price" value="{{ old('selling_price', $product->harga_jual) }}" required>
                          </div>
                        </div>
                        <div class="form-row">
                          <div class="form-group col-md-6">
                            <label for="stock">Stok Saat Ini <span class="text-danger">*</span></label>
                            <input type="number" step="1" min="0" class="form-control" id="stock" name="stock" value="{{ old('stock', $product->stok) }}" required>
                          </div>
                          <div class="form-group col-md-6">
                            <label for="expiry_date">Tanggal Kadaluarsa</label>
                            <input type="date" class="form-control" id="expiry_date" name="expiry_date" value="{{ old('expiry_date', $product->kadaluarsa?->format('Y-m-d')) }}">
                          </div>
                        </div>
                        <div class="form-group mb-0">
                          <label for="is_active">Status Produk <span class="text-danger">*</span></label>
                          @php $activeVal = old('is_active', $product->aktif ? '1' : '0'); @endphp
                          <select class="form-control" id="is_active" name="is_active" required>
                            <option value="1" {{ $activeVal == '1' ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ $activeVal === '0' ? 'selected' : '' }}>Nonaktif</option>
                          </select>
                        </div>
                      </div>

                      <div class="col-lg-4 border-left pl-lg-4 d-flex flex-column align-items-center justify-content-start pt-2">
                        <label class="w-100 font-weight-normal text-muted mb-2">Gambar Produk</label>
                        @php
                          $existingImageUrl = $product->gambar ? asset('storage/' . $product->gambar) : asset('no_image.png');
                        @endphp
                        <div class="w-100 text-center p-3 mb-3 border rounded bg-light" style="min-height: 220px; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                          <img id="imagePreview" src="{{ $existingImageUrl }}" onerror="this.onerror=null;this.src='{{ asset('no_image.png') }}';" alt="Pratinjau Gambar" style="max-width: 160px; max-height: 160px; object-fit: contain;" class="rounded shadow-sm">
                        </div>
                        <div class="custom-file w-100 mb-2">
                          <input type="file" class="custom-file-input" id="image" name="image" accept="image/*">
                          <label class="custom-file-label text-truncate" for="image">Ganti file gambar...</label>
                        </div>
                        <small class="form-text text-muted text-center">Format: JPG, PNG, WEBP, SVG (Maks. 10MB).</small>
                      </div>
                    </div>

                    <div class="border-top mt-4 pt-3 d-flex justify-content-end">
                      <a href="{{ route('products.index') }}" class="btn btn-secondary mr-2">Batal</a>
                      <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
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
          $('#image').on('change', function () {
            var fileName = $(this).val().split('\\').pop();
            $(this).next('.custom-file-label').text(fileName || 'Ganti file gambar...');
            if (this.files && this.files[0]) {
              var reader = new FileReader();
              reader.onload = function (e) {
                $('#imagePreview').attr('src', e.target.result).show();
              };
              reader.readAsDataURL(this.files[0]);
            }
          });
        });
      </script>
@endsection

