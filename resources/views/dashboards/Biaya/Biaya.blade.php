@extends('templates.dashboard')
@section('title', 'Daftar Biaya')
@section('content')
      <main role="main" class="main-content">
        <div class="container-fluid">
          <div class="row justify-content-center">
            <div class="col-12">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="mb-0 page-title font-weight-bold" style="color: #1b68ff;">Daftar Biaya</h2>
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
                        <h5 class="card-title my-0 font-weight-bold">Daftar Biaya Operasional</h5>
                        <a href="{{ route('expenses.create') }}" class="btn btn-primary">
                          <i class="fe fe-plus fe-12 mr-1"></i>Biaya Baru
                        </a>
                      </div>
                      <div class="table-responsive">
                        <table class="table table-bordered datatables" id="dataTable-1" @if(auth()->user()?->isSuperAdmin()) data-bulk-delete-url="{{ route('expenses.bulk-destroy') }}" @endif>
                          <thead class="thead-light">
                            <tr>
                              @if(auth()->user()?->isSuperAdmin())
                                <th class="text-center" style="width: 40px;">
                                  <input type="checkbox" id="selectAllRows" aria-label="Pilih semua baris">
                                </th>
                              @endif
                              <th>Tanggal</th>
                              <th>Kategori</th>
                              <th>Nomor Referensi</th>
                              <th>Biaya Untuk</th>
                              <th class="text-right">Jumlah</th>
                              <th>Catatan</th>
                              <th>Dibuat Oleh</th>
                              <th class="text-center" style="width: 110px;">Action</th>
                            </tr>
                          </thead>
                          <tbody>
                            @foreach($expenses as $expense)
                              <tr>
                                @if(auth()->user()?->isSuperAdmin())
                                  <td class="text-center">
                                    <input type="checkbox" class="row-select-checkbox" value="{{ $expense->id }}" aria-label="Pilih biaya">
                                  </td>
                                @endif
                                <td>{{ $expense->tanggal?->format('d/m/Y') ?? '-' }}</td>
                                <td>{{ $expense->category->nama ?? '-' }}</td>
                                <td>{{ $expense->nomor_referensi ?: '-' }}</td>
                                <td>{{ $expense->biaya_untuk }}</td>
                                <td class="text-right font-weight-bold">Rp {{ number_format($expense->jumlah, 0, ',', '.') }}</td>
                                <td>{{ $expense->catatan ?: '-' }}</td>
                                <td>{{ $expense->user->nama ?? '-' }}</td>
                                <td class="text-center text-nowrap">
                                  <a href="{{ route('expenses.edit', $expense) }}" class="btn btn-sm btn-primary mr-1">
                                    <i class="fe fe-edit fe-12 mr-1"></i>Edit
                                  </a>
                                  @if(auth()->user()?->isSuperAdmin())
                                    <button type="button"
                                            class="btn btn-sm btn-danger btn-delete"
                                            data-url="{{ route('expenses.destroy', $expense) }}"
                                            data-name="{{ $expense->biaya_untuk }}">
                                      <i class="fe fe-trash-2 fe-12 mr-1"></i>Delete
                                    </button>
                                  @endif
                                </td>
                              </tr>
                            @endforeach
                          </tbody>
                          <tfoot>
                            <tr class="font-weight-bold bg-light">
                              <td colspan="{{ auth()->user()?->isSuperAdmin() ? 5 : 4 }}" class="text-right">Total</td>
                              <td class="text-right">Rp {{ number_format($expenses->sum('jumlah'), 0, ',', '.') }}</td>
                              <td colspan="3"></td>
                            </tr>
                          </tfoot>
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

