@extends('templates.dashboard')
@section('title', 'Daftar Supplier')
@section('content')
      <main role="main" class="main-content">
        <div class="container-fluid">
          <div class="row justify-content-center">
            <div class="col-12">
              <h2 class="mb-2 page-title font-weight-bold" style="color: #1b68ff;">Data Supplier</h2>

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
                          <h5 class="card-title my-0 font-weight-bold">Daftar Supplier</h5>
                        </div>
                        <a href="{{ route('suppliers.create') }}" class="btn btn-primary">
                          <i class="fe fe-plus fe-12 mr-1"></i>Tambah
                        </a>
                      </div>

                      <div class="table-responsive">
                        <table class="table table-bordered datatables" id="dataTable-1" @if(auth()->user()?->isSuperAdmin()) data-bulk-delete-url="{{ route('suppliers.bulk-destroy') }}" @endif>
                          <thead class="thead-light">
                            <tr>
                              @if(auth()->user()?->isSuperAdmin())
                              <th style="width: 36px;" class="text-center no-sort"><input type="checkbox" id="selectAllRows"></th>
                              @endif
                              <th>Kode Supplier</th>
                              <th>Nama Supplier</th>
                              <th>No. HP / Telepon</th>
                              <th>E-mail</th>
                              <th>Alamat</th>
                              <th class="text-center">Status</th>
                              <th style="width: 170px;" class="text-center">Action</th>
                            </tr>
                          </thead>
                          <tbody>
                            @forelse($suppliers as $s)
                              <tr>
                                @if(auth()->user()?->isSuperAdmin())
                                <td class="text-center"><input type="checkbox" class="row-checkbox" value="{{ $s->id }}"></td>
                                @endif
                                <td>{{ $s->kode }}</td>
                                <td>{{ $s->nama }}</td>
                                <td>{{ $s->no_telepon ?: '-' }}</td>
                                <td>{{ $s->email ?: '-' }}</td>
                                <td>{{ $s->alamat ?: '-' }}</td>
                                <td class="text-center">
                                  @if($s->aktif)
                                    <span class="badge badge-success badge-status">Aktif</span>
                                  @else
                                    <span class="badge badge-secondary badge-status">Nonaktif</span>
                                  @endif
                                </td>
                                <td class="text-center">
                                  <a href="{{ route('suppliers.edit', $s) }}" class="btn btn-sm btn-primary mr-1">
                                    <i class="fe fe-edit fe-12 mr-1"></i>Edit
                                  </a>
                                  @if(auth()->user()?->isSuperAdmin())
                                  <button type="button"
                                          class="btn btn-sm btn-danger btn-delete"
                                          data-url="{{ route('suppliers.destroy', $s) }}"
                                          data-name="{{ $s->nama }}">
                                    <i class="fe fe-trash-2 fe-12 mr-1"></i>Delete
                                  </button>
                                  @endif
                                </td>
                              </tr>
                            @empty
                              <tr>
                                <td colspan="8" class="text-center text-muted py-4">Belum ada data supplier.</td>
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

