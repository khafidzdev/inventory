@extends('templates.dashboard')
@section('title', 'Edit User')
@section('content')
      <main role="main" class="main-content">
        <div class="container-fluid">
          <div class="row justify-content-center">
            <div class="col-12">
              <div class="mb-3">
                <h2 class="mb-0 page-title font-weight-bold" style="color: #1b68ff;">
                  Edit Data User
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
                  <form action="{{ route('admin.users.update', $user) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                      <label for="name">Nama Lengkap <span class="text-danger">*</span></label>
                      <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $user->nama) }}" placeholder="Masukkan nama lengkap" required maxlength="150">
                    </div>
                    <div class="form-row">
                      <div class="form-group col-md-6">
                        <label for="username">Username <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="username" name="username" value="{{ old('username', $user->username) }}" placeholder="Contoh: kasir1" required maxlength="50">
                      </div>
                      <div class="form-group col-md-6">
                        <label for="email">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $user->email) }}" placeholder="user@inventory.com" required maxlength="100">
                      </div>
                    </div>
                    <div class="form-row">
                      <div class="form-group col-md-6">
                        <label for="password">Password</label>
                        <div class="input-group">
                          <input type="password" class="form-control" id="password" name="password" placeholder="Kosongkan jika tidak ingin mengubah" minlength="6" style="border-right: 0;">
                          <div class="input-group-append">
                            <button class="btn btn-outline-secondary bg-transparent border-left-0 toggle-password-btn" type="button" data-target="#password" style="border-color: #ced4da;" aria-label="Toggle password visibility">
                              <i class="fe fe-eye fe-16 text-muted"></i>
                            </button>
                          </div>
                        </div>
                      </div>
                      <div class="form-group col-md-6">
                        <label for="phone">No. Telepon</label>
                        <input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone', $user->no_telepon) }}" placeholder="Contoh: 081234567890 (opsional)" maxlength="20">
                      </div>
                    </div>
                    <div class="form-row">
                      <div class="form-group col-md-6">
                        <label for="role">Role <span class="text-danger">*</span></label>
                        @php $roleVal = old('role', $user->peran); @endphp
                        <select class="form-control" id="role" name="role" required>
                          @foreach($roles as $roleKey => $roleLabel)
                            <option value="{{ $roleKey }}" {{ $roleVal === $roleKey ? 'selected' : '' }}>{{ $roleLabel }}</option>
                          @endforeach
                        </select>
                      </div>
                      <div class="form-group col-md-6">
                        <label for="is_active">Status <span class="text-danger">*</span></label>
                        @php $activeVal = old('is_active', $user->aktif ? '1' : '0'); @endphp
                        <select class="form-control" id="is_active" name="is_active" required>
                          <option value="1" {{ $activeVal == '1' ? 'selected' : '' }}>Aktif</option>
                          <option value="0" {{ $activeVal === '0' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                      </div>
                    </div>

                    <div class="border-top mt-4 pt-3 d-flex justify-content-end">
                      <a href="{{ route('admin.users') }}" class="btn btn-secondary mr-2">Batal</a>
                      <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </main>

      <script>
        document.addEventListener('DOMContentLoaded', function () {
          document.querySelectorAll('.toggle-password-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
              var input = document.querySelector(this.dataset.target);
              var icon = this.querySelector('i');
              if (!input || !icon) return;
              if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fe-eye');
                icon.classList.add('fe-eye-off');
              } else {
                input.type = 'password';
                icon.classList.remove('fe-eye-off');
                icon.classList.add('fe-eye');
              }
            });
          });
        });
      </script>
@endsection

