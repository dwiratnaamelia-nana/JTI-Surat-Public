@extends('layouts.auth')
@section('title','Login - JTI Surat')

@section('content')
<div class="row justify-content-center">
  <div class="col-lg-10">
    <div class="card card-soft overflow-hidden">
      <div class="row g-0">
        <div class="col-md-5 d-none d-md-block"
          style="background:url('{{ asset('img/gedung-ti.jpg') }}') center/cover; min-height:420px;">
        </div>
        <div class="col-md-7 p-4 p-md-5">
          <h4 class="fw-bold text-jti text-center mb-4">Selamat Datang</h4>

          @include('partials.messages')

          <form method="POST" action="{{ route('loginSubmit') }}">
            @csrf
            <div class="mb-3">
              <label class="form-label">Alamat Email</label>
              <input value="{{ session('email') }}" required type="email" name="email" class="form-control" placeholder="Masukkan email">
            </div>
            <div class="mb-3">
              <label class="form-label">Kata Sandi</label>
              <div class="input-group">
                  <input class="form-control" required type="password" name="password" id="password" placeholder="Masukkan kata sandi">
                  <button class="btn btn-outline-secondary" type="button" onclick="togglePassword()">
                      <i class="bi bi-eye" id="toggleIcon"></i>
                  </button>
              </div>
            </div>

            <div class="text-end mb-3 small">
              Lupa kata sandi?
              <a href="{{ route('forgot') }}" class="text-decoration-none text-primary fw-semibold">
                  Klik disini
              </a>
            </div>

            <button type="submit" class="btn btn-jti w-100">Masuk</button>
          </form>

          <div class="text-center mt-3 small">
            Belum memiliki akun? <a href="{{ route('register') }}">Daftar sekarang</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
    <script>
        function togglePassword() {
          const input = document.getElementById('password');
          const icon = document.getElementById('toggleIcon');
          if (input.type === 'password') {
              input.type = 'text';
              icon.classList.replace('bi-eye', 'bi-eye-slash');
          } else {
              input.type = 'password';
              icon.classList.replace('bi-eye-slash', 'bi-eye');
          }
        }
    </script>
@endpush
