@extends('templates.dashboard')
@section('title', 'Edit Kategori Biaya')
@section('content')
      <main role="main" class="main-content">
        <div class="container-fluid">
          <div class="row justify-content-center">
            <div class="col-12">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="mb-0 page-title font-weight-bold" style="color: #1b68ff;">Edit Kategori Biaya</h2>
                <a href="{{ route('expense-categories.index') }}" class="btn btn-secondary">
                  <i class="fe fe-arrow-left fe-12 mr-1"></i>Kembali
                </a>
              </div>

              @if($errors->any())
                <div class="alert alert-danger">
                  <ul class="mb-0 pl-3">
                    @foreach($errors->all() as $error)
                      <li>{{ $error }}</li>
                    @endforeach
                  </ul>
                </div>
              @endif

              <div class="card shadow">
                <div class="card-body">
                  <form method="POST" action="{{ route('expense-categories.update', $expenseCategory) }}">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                      <label for="name">Nama Kategori <span class="text-danger">*</span></label>
                      <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $expenseCategory->nama) }}" required>
                    </div>
                    <div class="form-group">
                      <label for="description">Deskripsi</label>
                      <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $expenseCategory->deskripsi) }}</textarea>
                    </div>
                    <div class="form-group">
                      <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1" {{ old('is_active', $expenseCategory->aktif) ? 'checked' : '' }}>
                        <label class="custom-control-label" for="is_active">Aktif</label>
                      </div>
                    </div>
                    <button type="submit" class="btn btn-primary">
                      <i class="fe fe-save fe-12 mr-1"></i>Perbarui Kategori
                    </button>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </main>
@endsection

