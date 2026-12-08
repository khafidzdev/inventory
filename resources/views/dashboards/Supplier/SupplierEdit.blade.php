@extends('templates.dashboard')
@section('title', 'Edit Supplier')
@section('content')
      <main role="main" class="main-content">
        <div class="container-fluid">
          <div class="row justify-content-center">
            <div class="col-12">
              <div class="mb-3">
                <h2 class="mb-0 page-title font-weight-bold" style="color: #1b68ff;">
                  Edit Data Supplier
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
                  <form action="{{ route('suppliers.update', $supplier) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                      <label for="code">Kode Supplier <span class="text-danger">*</span></label>
                      <input type="text" class="form-control" id="code" name="code" value="{{ old('code', $supplier->kode) }}" placeholder="Kosongkan untuk otomatis (mis. SP0001)" required maxlength="50">
                    </div>
                    <div class="form-group">
                      <label for="name">Nama Supplier <span class="text-danger">*</span></label>
                      <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $supplier->nama) }}" placeholder="Masukkan nama supplier" required maxlength="150">
                    </div>
                    <div class="form-row">
                      <div class="form-group col-md-6">
                        <label for="phone">No. HP / Telepon</label>
                        <input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone', $supplier->no_telepon) }}" placeholder="08xxxxxxxxxx" maxlength="30">
                      </div>
                      <div class="form-group col-md-6">
                        <label for="email">E-mail</label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $supplier->email) }}" placeholder="supplier@email.com" maxlength="150">
                      </div>
                    </div>
                    <div class="form-group">
                      <label for="address">Alamat</label>
                      <textarea class="form-control" id="address" name="address" rows="3" placeholder="Masukkan alamat supplier" maxlength="500">{{ old('address', $supplier->alamat) }}</textarea>
                    </div>
                    <div class="form-group mb-0">
                      <label for="is_active">Status <span class="text-danger">*</span></label>
                      @php $activeVal = old('is_active', $supplier->aktif ? '1' : '0'); @endphp
                      <select class="form-control" id="is_active" name="is_active" required>
                        <option value="1" {{ $activeVal == '1' ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ $activeVal === '0' ? 'selected' : '' }}>Nonaktif</option>
                      </select>
                    </div>

                    <div class="border-top mt-4 pt-3 d-flex justify-content-end">
                      <a href="{{ route('suppliers.index') }}" class="btn btn-secondary mr-2">Batal</a>
                      <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </main>
@endsection

