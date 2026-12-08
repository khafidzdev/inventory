@extends('templates.dashboard')
@section('title', 'Tambah Kategori')
@section('content')
      <main role="main" class="main-content">
        <div class="container-fluid">
          <div class="row justify-content-center">
            <div class="col-12">
              <div class="mb-3">
                <h2 class="mb-0 page-title font-weight-bold" style="color: #1b68ff;">
                  Tambah Data Kategori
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
                  <form action="{{ route('categories.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                      <label for="code">Kode Kategori</label>
                      <input type="text" class="form-control" id="code" name="code" value="{{ old('code', $nextCode ?? '') }}" placeholder="Kosongkan untuk otomatis (mis. KT0001)" maxlength="50">
                      <small class="form-text text-muted">Jika dikosongkan, kode akan dibuat otomatis dalam huruf besar.</small>
                    </div>
                    <div class="form-group">
                      <label for="name">Nama Kategori <span class="text-danger">*</span></label>
                      <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" placeholder="Masukkan nama kategori" required maxlength="100">
                    </div>

                    <div class="border-top mt-4 pt-3 d-flex justify-content-end">
                      <a href="{{ route('categories.index') }}" class="btn btn-secondary mr-2">Batal</a>
                      <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </main>
@endsection

