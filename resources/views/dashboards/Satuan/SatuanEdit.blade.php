@extends('templates.dashboard')
@section('title', 'Edit Satuan')
@section('content')
      <main role="main" class="main-content">
        <div class="container-fluid">
          <div class="row justify-content-center">
            <div class="col-12">
              <div class="mb-3">
                <h2 class="mb-0 page-title font-weight-bold" style="color: #1b68ff;">
                  Edit Data Satuan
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
                  <form action="{{ route('units.update', $unit) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                      <label for="code">Kode / Simbol Satuan <span class="text-danger">*</span></label>
                      <input type="text" class="form-control" id="code" name="code" value="{{ old('code', $unit->kode) }}" placeholder="Contoh: PCS, BOX, KG, LUSIN" required maxlength="10">
                      <small class="form-text text-muted">Akan otomatis disimpan dalam huruf besar.</small>
                    </div>
                    <div class="form-group">
                      <label for="name">Nama Satuan <span class="text-danger">*</span></label>
                      <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $unit->nama) }}" placeholder="Contoh: Pieces, Box, Kilogram" required maxlength="50">
                    </div>

                    <div class="border-top mt-4 pt-3 d-flex justify-content-end">
                      <a href="{{ route('units.index') }}" class="btn btn-secondary mr-2">Batal</a>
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

