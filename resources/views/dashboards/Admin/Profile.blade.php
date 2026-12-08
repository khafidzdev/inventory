@extends('templates.dashboard')
@section('title', 'Profile Admin')
@section('content')
      <main role="main" class="main-content">
        <div class="container-fluid">
          <div class="row justify-content-center">
            <div class="col-12">
              <div class="mb-3">
                <h2 class="mb-0 page-title font-weight-bold" style="color: #1b68ff;">
                  Profile Admin
                </h2>
              </div>

              @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                  <i class="fe fe-check-circle mr-2"></i>{{ session('success') }}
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

              <div class="card shadow">
                <div class="card-body p-4">
                  <div class="d-flex align-items-center mb-4 pb-3 border-bottom">
                    <img src="{{ asset('default.webp') }}" alt="Profile" class="rounded-circle mr-3" style="width: 64px; height: 64px; object-fit: cover;">
                    <div>
                      <h5 class="mb-1 font-weight-bold text-dark">{{ $user->nama }}</h5>
                      <span class="badge badge-primary">Super Admin</span>
                    </div>
                  </div>

                  <form action="{{ route('admin.profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-row">
                      <div class="form-group col-md-6">
                        <label for="name">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $user->nama) }}" required maxlength="150">
                      </div>
                      <div class="form-group col-md-6">
                        <label for="username">Username <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="username" name="username" value="{{ old('username', $user->username) }}" required maxlength="50">
                      </div>
                    </div>
                    <div class="form-row">
                      <div class="form-group col-md-6">
                        <label for="email">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $user->email) }}" required maxlength="100">
                      </div>
                      <div class="form-group col-md-6">
                        <label for="phone">No. Telepon</label>
                        <input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone', $user->no_telepon) }}" placeholder="08xxxxxxxxxx (opsional)" maxlength="20">
                      </div>
                    </div>
                    <div class="form-row">
                      <div class="form-group col-md-6">
                        <label for="password">Password Baru</label>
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
                        <label for="password_confirmation">Konfirmasi Password Baru</label>
                        <div class="input-group">
                          <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password baru" minlength="6" style="border-right: 0;">
                          <div class="input-group-append">
                            <button class="btn btn-outline-secondary bg-transparent border-left-0 toggle-password-btn" type="button" data-target="#password_confirmation" style="border-color: #ced4da;" aria-label="Toggle password confirmation visibility">
                              <i class="fe fe-eye fe-16 text-muted"></i>
                            </button>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="border-top mt-3 pt-3 d-flex justify-content-end">
                      <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary mr-2">Kembali</a>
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

