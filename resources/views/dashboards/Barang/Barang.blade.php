@extends('templates.dashboard')
@section('title', 'Daftar Barang')
@section('content')
      <main role="main" class="main-content">
        <div class="container-fluid">
          <div class="row justify-content-center">
            <div class="col-12">
              <h2 class="mb-2 page-title font-weight-bold" style="color: #1b68ff;">Data Produk</h2>

              <!-- Flash Messages -->
              @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                  <i class="fe fe-check-circle mr-2"></i>{{ session('success') }}
                  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
              @endif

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

              <div class="row my-4">
                <div class="col-md-12">
                  <div class="card shadow">
                    <div class="card-body">

                      <!-- Header Bagian Atas Tabel & Tombol Add -->
                      <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                          <h5 class="card-title my-0 font-weight-bold">Daftar Produk</h5>
                        </div>
                        @if(auth()->user()?->canManageInventory())
                        <a href="{{ route('products.create') }}" class="btn btn-primary">
                          <i class="fe fe-plus fe-12 mr-1"></i>Tambah
                        </a>
                        @endif
                      </div>

                      <div class="table-responsive">
                        <table class="table table-bordered datatables" id="dataTable-1" @if(auth()->user()?->isSuperAdmin()) data-bulk-delete-url="{{ route('products.bulk-destroy') }}" @endif>
                          <thead class="thead-light">
                            <tr>
                              @if(auth()->user()?->isSuperAdmin())
                              <th style="width: 36px;" class="text-center no-sort"><input type="checkbox" id="selectAllRows"></th>
                              @endif
                              <th style="width: 60px;" class="text-center">Gambar</th>
                              <th>Kode Barang</th>
                              <th>SKU</th>
                              <th>Nama Produk</th>
                              <th class="text-center">Kategori</th>
                              <th>Satuan</th>
                              <th class="text-right">Harga Beli</th>
                              <th class="text-right">Harga Jual</th>
                              <th class="text-center">Stok</th>
                              <th class="text-center">Kadaluarsa</th>
                              <th class="text-center">Status</th>
                              @if(auth()->user()?->canManageInventory())
                              <th style="width: 170px;" class="text-center">Action</th>
                              @endif
                            </tr>
                          </thead>
                          <tbody>
                            @forelse($products as $p)
                              <tr>
                                @if(auth()->user()?->isSuperAdmin())
                                <td class="text-center"><input type="checkbox" class="row-checkbox" value="{{ $p->id }}"></td>
                                @endif
                                <td class="text-center">
                                  <img src="{{ $p->gambar ? asset('storage/' . $p->gambar) : asset('no_image.png') }}" onerror="this.onerror=null;this.src='{{ asset('no_image.png') }}';" alt="{{ $p->nama }}" class="product-img-thumb">
                                </td>
                                <td>{{ $p->kode ?? '-' }}</td>
                                <td>{{ $p->sku }}</td>
                                <td>{{ $p->nama }}</td>
                                <td class="text-center">
                                  <span class="badge badge-info badge-status text-white">
                                    {{ $p->category->nama ?? '-' }}
                                  </span>
                                </td>
                                <td>{{ $p->unit->nama ?? '-' }} ({{ $p->unit->kode ?? '-' }})</td>
                                <td class="text-right">Rp {{ number_format($p->harga_beli, 0, ',', '.') }}</td>
                                <td class="text-right">Rp {{ number_format($p->harga_jual, 0, ',', '.') }}</td>
                                <td class="text-center">{{ $p->stok }}</td>
                                <td class="text-center">
                                  @if($p->kadaluarsa)
                                    @if($p->kadaluarsa->isPast())
                                      <span class="badge badge-danger badge-status">{{ $p->kadaluarsa->format('d/m/Y') }}</span>
                                    @elseif($p->kadaluarsa->lte(now()->addDays(30)))
                                      <span class="badge badge-warning badge-status">{{ $p->kadaluarsa->format('d/m/Y') }}</span>
                                    @else
                                      {{ $p->kadaluarsa->format('d/m/Y') }}
                                    @endif
                                  @else
                                    -
                                  @endif
                                </td>
                                <td class="text-center">
                                  @if($p->aktif)
                                    <span class="badge badge-success badge-status text-white">Aktif</span>
                                  @else
                                    <span class="badge badge-secondary badge-status">Nonaktif</span>
                                  @endif
                                </td>
                                @if(auth()->user()?->canManageInventory())
                                <td class="text-center">
                                  <a href="{{ route('products.edit', $p) }}" class="btn btn-sm btn-primary mr-1">
                                    <i class="fe fe-edit fe-12 mr-1"></i>Edit
                                  </a>
                                  @if(auth()->user()?->isSuperAdmin())
                                  <button type="button"
                                          class="btn btn-sm btn-danger btn-delete"
                                          data-url="{{ route('products.destroy', $p) }}"
                                          data-name="{{ $p->nama }}">
                                    <i class="fe fe-trash-2 fe-12 mr-1"></i>Delete
                                  </button>
                                  @endif
                                </td>
                                @endif
                              </tr>
                            @empty
                              <tr>
                                <td colspan="11" class="text-center text-muted py-4">Belum ada data produk.</td>
                              </tr>
                            @endforelse
                          </tbody>
                        </table>
                      </div>

                    </div>
                  </div>
                </div> <!-- simple table -->
              </div> <!-- end section -->
            </div> <!-- .col-12 -->
          </div> <!-- .row -->
        </div> <!-- .container-fluid -->

      </main> <!-- main -->
@endsection
