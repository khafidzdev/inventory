@extends('templates.dashboard')
@section('title', 'Daftar User')
@section('content')
      <main role="main" class="main-content">
        <div class="container-fluid">
          <div class="row justify-content-center">
            <div class="col-12">
              <h2 class="mb-2 page-title font-weight-bold" style="color: #1b68ff;">Data User</h2>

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
                          <h5 class="card-title my-0 font-weight-bold">Daftar User</h5>
                        </div>
                        <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                          <i class="fe fe-plus fe-12 mr-1"></i>Tambah
                        </a>
                      </div>

                      <div class="table-responsive">
                        <table class="table table-bordered datatables" id="dataTable-1" data-bulk-delete-url="{{ route('admin.users.bulk-destroy') }}">
                        <thead class="thead-light">
                          <tr>
                            <th style="width: 36px;" class="text-center no-sort"><input type="checkbox" id="selectAllRows"></th>
                            <th style="width: 50px;" class="text-center">No</th>
                            <th>Nama</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th class="text-center">Role</th>
                            <th>No. Telepon</th>
                            <th class="text-center">Status</th>
                            <th style="width: 170px;" class="text-center">Action</th>
                          </tr>
                        </thead>
                        <tbody>
                          @forelse($users as $index => $u)
                            <tr>
                              <td class="text-center"><input type="checkbox" class="row-checkbox" value="{{ $u->id }}"></td>
                              <td class="text-center">{{ $index + 1 }}</td>
                              <td>{{ $u->nama }}</td>
                              <td>{{ $u->username }}</td>
                              <td>{{ $u->email }}</td>
                              <td class="text-center">
                                @if($u->peran === 'warehouse_staff')
                                  <span class="badge badge-info badge-role text-white">Staff Gudang</span>
                                @elseif($u->peran === 'cashier')
                                  <span class="badge badge-warning badge-role text-dark">Kasir</span>
                                @else
                                  <span class="badge badge-secondary badge-role">{{ $u->peran }}</span>
                                @endif
                              </td>
                              <td>{{ $u->no_telepon ?? '-' }}</td>
                              <td class="text-center">
                                @if($u->aktif)
                                  <span class="badge badge-success badge-status text-white">Aktif</span>
                                @else
                                  <span class="badge badge-secondary badge-status">Nonaktif</span>
                                @endif
                              </td>
                              <td class="text-center">
                                <a href="{{ route('admin.users.edit', $u) }}" class="btn btn-sm btn-primary mr-1">
                                  <i class="fe fe-edit fe-12 mr-1"></i>Edit
                                </a>
                                <button type="button"
                                        class="btn btn-sm btn-danger btn-delete"
                                        data-url="{{ route('admin.users.destroy', $u) }}"
                                        data-name="{{ $u->nama }}">
                                  <i class="fe fe-trash-2 fe-12 mr-1"></i>Delete
                                </button>
                              </td>
                            </tr>
                          @empty
                            <tr>
                              <td colspan="8" class="text-center text-muted py-4">Belum ada data user.</td>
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
