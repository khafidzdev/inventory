@extends('templates.dashboard')
@section('title', 'Impor Barang')
@section('content')
      <main role="main" class="main-content">
        <div class="container-fluid">
          <div class="row justify-content-center">
            <div class="col-12">
              <div class="mb-3">
                <h2 class="mb-0 page-title font-weight-bold" style="color: #1b68ff;">
                  Impor Barang
                </h2>
              </div>

              @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                  <i class="fe fe-alert-triangle mr-2"></i>{{ session('error') }}
                  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
              @endif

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

              <!-- Card Upload CSV -->
              <div class="card shadow mb-4">
                <div class="card-body p-4">
                  <h5 class="card-title font-weight-bold mb-3">Unggah File CSV Barang</h5>
                  <form action="{{ route('products.import.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                      <label for="file">Impor Barang <span class="text-danger">*</span></label>
                      <div class="custom-file">
                        <input type="file" class="custom-file-input" id="file" name="file" accept=".csv,text/csv" required>
                        <label class="custom-file-label" for="file">Pilih file CSV...</label>
                      </div>
                      <small class="form-text text-danger mt-1">Catatan: File harus dalam format CSV (.csv).</small>
                    </div>
                    <div class="pt-2">
                      <button type="submit" class="btn btn-success mr-2">
                        <i class="fe fe-upload fe-12 mr-1"></i>Import
                      </button>
                      <a href="{{ route('products.index') }}" class="btn btn-secondary">
                        Tutup
                      </a>
                    </div>
                  </form>
                </div>
              </div>

              <!-- Card Petunjuk Impor -->
              <div class="card shadow">
                <div class="card-body p-4">
                  <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="card-title my-0 font-weight-bold">Petunjuk Impor</h5>
                    <a href="{{ route('products.import.template') }}" class="btn btn-info btn-sm text-white">
                      <i class="fe fe-download fe-12 mr-1"></i>Unduh Format Contoh
                    </a>
                  </div>
                  <div class="table-responsive">
                    <table class="table table-bordered mb-0">
                      <thead class="thead-light">
                        <tr>
                          <th style="width: 50px;" class="text-center">#</th>
                          <th>Nama Kolom</th>
                          <th style="width: 160px;" class="text-center">Nilai</th>
                          <th>Deskripsi</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <td class="text-center">1</td>
                          <td><code>nama</code></td>
                          <td class="text-center"><span class="badge badge-success">Wajib</span></td>
                          <td>Nama lengkap barang (maks. 255 karakter).</td>
                        </tr>
                        <tr>
                          <td class="text-center">2</td>
                          <td><code>kategori</code></td>
                          <td class="text-center"><span class="badge badge-success">Wajib</span></td>
                          <td>Nama atau kode kategori (dibuat otomatis jika belum ada).</td>
                        </tr>
                        <tr>
                          <td class="text-center">3</td>
                          <td><code>satuan</code></td>
                          <td class="text-center"><span class="badge badge-success">Wajib</span></td>
                          <td>Nama atau kode satuan, mis. <code>PCS</code> / <code>BOX</code> (dibuat otomatis jika belum ada).</td>
                        </tr>
                        <tr>
                          <td class="text-center">4</td>
                          <td><code>sku</code></td>
                          <td class="text-center"><span class="badge badge-secondary">Opsional</span></td>
                          <td>Kode SKU unik barang. Jika kosong akan dibuat otomatis (<code>PRD-0001</code>, dst).</td>
                        </tr>
                        <tr>
                          <td class="text-center">5</td>
                          <td><code>harga_beli</code></td>
                          <td class="text-center"><span class="badge badge-success">Wajib</span></td>
                          <td>Harga beli satuan dalam angka (tanpa titik/Rp).</td>
                        </tr>
                        <tr>
                          <td class="text-center">6</td>
                          <td><code>harga_jual</code></td>
                          <td class="text-center"><span class="badge badge-success">Wajib</span></td>
                          <td>Harga jual satuan dalam angka (tanpa titik/Rp).</td>
                        </tr>
                        <tr>
                          <td class="text-center">7</td>
                          <td><code>stok</code></td>
                          <td class="text-center"><span class="badge badge-secondary">Opsional</span></td>
                          <td>Stok awal barang (angka bulat, default: <code>0</code>).</td>
                        </tr>
                        <tr>
                          <td class="text-center">8</td>
                          <td><code>kadaluarsa</code></td>
                          <td class="text-center"><span class="badge badge-secondary">Opsional</span></td>
                          <td>Tanggal kadaluarsa format <code>YYYY-MM-DD</code> (kosongkan jika tidak ada).</td>
                        </tr>
                        <tr>
                          <td class="text-center">9</td>
                          <td><code>aktif</code></td>
                          <td class="text-center"><span class="badge badge-secondary">Opsional</span></td>
                          <td>Isi <code>1</code> untuk Aktif atau <code>0</code> untuk Nonaktif (default: <code>1</code>).</td>
                        </tr>
                      </tbody>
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
          $('#file').on('change', function () {
            var fileName = $(this).val().split('\\').pop();
            $(this).next('.custom-file-label').text(fileName || 'Pilih file CSV...');
          });
        });
      </script>
@endsection

