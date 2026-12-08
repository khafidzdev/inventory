@extends('templates.dashboard')
@section('title', 'Edit Biaya Operasional')
@section('content')
      <main role="main" class="main-content">
        <div class="container-fluid">
          <div class="row justify-content-center">
            <div class="col-12">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="mb-0 page-title font-weight-bold" style="color: #1b68ff;">Edit Biaya Operasional</h2>
                <a href="{{ route('expenses.index') }}" class="btn btn-secondary">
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
                  <form method="POST" action="{{ route('expenses.update', $expense) }}">
                    @csrf
                    @method('PUT')
                    <div class="form-row">
                      <div class="form-group col-md-4">
                        <label for="date">Tanggal <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="date" name="date" value="{{ old('date', $expense->tanggal?->toDateString()) }}" required>
                      </div>
                      <div class="form-group col-md-4">
                        <label for="category_id">Kategori Biaya <span class="text-danger">*</span></label>
                        <select class="form-control" id="category_id" name="category_id" required>
                          <option value="">Pilih Kategori...</option>
                          @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $expense->kategori_biaya_id) === $category->id ? 'selected' : '' }}>{{ $category->nama }}</option>
                          @endforeach
                        </select>
                      </div>
                      <div class="form-group col-md-4">
                        <label for="reference_no">Nomor Referensi</label>
                        <input type="text" class="form-control" id="reference_no" name="reference_no" value="{{ old('reference_no', $expense->nomor_referensi) }}">
                      </div>
                    </div>
                    <div class="form-row">
                      <div class="form-group col-md-8">
                        <label for="expense_for">Biaya Untuk <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="expense_for" name="expense_for" value="{{ old('expense_for', $expense->biaya_untuk) }}" required>
                      </div>
                      <div class="form-group col-md-4">
                        <label for="amount">Jumlah (Rp) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" min="0" class="form-control" id="amount" name="amount" value="{{ old('amount', $expense->jumlah) }}" required>
                      </div>
                    </div>
                    <div class="form-group">
                      <label for="note">Catatan</label>
                      <textarea class="form-control" id="note" name="note" rows="3">{{ old('note', $expense->catatan) }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">
                      <i class="fe fe-save fe-12 mr-1"></i>Perbarui Biaya
                    </button>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </main>
@endsection

