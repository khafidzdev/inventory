@extends('templates.dashboard')
@section('title', 'Daftar Kategori Biaya')
@section('content')
      <main role="main" class="main-content">
        <div class="container-fluid">
          <div class="row justify-content-center">
            <div class="col-12">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="mb-0 page-title font-weight-bold" style="color: #1b68ff;">Daftar Kategori Biaya</h2>
              </div>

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

              <div class="row mb-4">
                <div class="col-md-12">
                  <div class="card shadow">
                    <div class="card-body">
                      <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="card-title my-0 font-weight-bold">Daftar Kategori Biaya</h5>
                        <a href="{{ route('expense-categories.create') }}" class="btn btn-primary">
                          <i class="fe fe-plus fe-12 mr-1"></i>Tambah Kategori
                        </a>
                      </div>
                      <div class="table-responsive">
                        <table class="table table-bordered datatables" id="dataTable-1" @if(auth()->user()?->isSuperAdmin()) data-bulk-delete-url="{{ route('expense-categories.bulk-destroy') }}" @endif>
                          <thead class="thead-light">
                            <tr>
                              @if(auth()->user()?->isSuperAdmin())
                                <th class="text-center" style="width: 40px;">
                                  <input type="checkbox" id="selectAllRows" aria-label="Pilih semua baris">
                                </th>
                              @endif
                              <th>Nama Kategori</th>
                              <th>Deskripsi</th>
                              <th class="text-center">Status</th>
                              <th class="text-center" style="width: 110px;">Action</th>
                            </tr>
                          </thead>
                          <tbody>
                            @foreach($categories as $category)
                              <tr>
                                @if(auth()->user()?->isSuperAdmin())
                                  <td class="text-center">
                                    <input type="checkbox" class="row-select-checkbox" value="{{ $category->id }}" aria-label="Pilih kategori biaya">
                                  </td>
                                @endif
                                <td>{{ $category->nama }}</td>
                                <td>{{ $category->deskripsi ?: '-' }}</td>
                                <td class="text-center">
                                  @if($category->aktif)
                                    <span class="badge badge-success">Active</span>
                                  @else
                                    <span class="badge badge-secondary">Inactive</span>
                                  @endif
                                </td>
                                <td class="text-center text-nowrap">
                                  <a href="{{ route('expense-categories.edit', $category) }}" class="btn btn-sm btn-primary mr-1">
                                    <i class="fe fe-edit fe-12 mr-1"></i>Edit
                                  </a>
                                  @if(auth()->user()?->isSuperAdmin())
                                    <button type="button"
                                            class="btn btn-sm btn-danger btn-delete"
                                            data-url="{{ route('expense-categories.destroy', $category) }}"
                                            data-name="{{ $category->nama }}">
                                      <i class="fe fe-trash-2 fe-12 mr-1"></i>Delete
                                    </button>
                                  @endif
                                </td>
                              </tr>
                            @endforeach
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </main>
@endsection

