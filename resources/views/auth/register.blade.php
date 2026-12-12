@extends('layouts.auth')
@section('title','Daftar - JTI Surat')

@section('content')
<div class="row justify-content-center">
  <div class="col-lg-10">
    <div class="card card-soft overflow-hidden">
      <div class="row g-0">
        <div class="col-md-5 d-none d-md-block"
          style="background:url('{{ asset('img/gedung-ti.jpg') }}') center/cover; min-height:520px;">
        </div>
        <div class="col-md-7 p-4 p-md-5">
          <h4 class="fw-bold text-jti text-center mb-4">Daftar Sekarang</h4>

          @include('partials.messages')

          <form method="POST" action="{{ route('registerSubmit') }}">
              @csrf
              <div class="mb-3">
                <label class="form-label">Nama</label>
                <input value="{{ old('name') }}" name="name" type="text" required class="form-control" placeholder="Masukkan nama">
              </div>
              <div class="mb-3">
                <label class="form-label">Alamat Email</label>
                <input value="{{ old('email') }}" name="email" required type="email" class="form-control" placeholder="Masukkan email">
              </div>
              <div class="mb-3">
                <label class="form-label">Nomor HP</label>
                <input value="{{ old('phone') }}" name="phone" type="text" class="form-control" placeholder="08xxxxxxxxxx">
              </div>
              <div class="mb-3">
                <label class="form-label">NIM Mahasiswa</label>
                <input value="{{ old('number') }}" name="number" type="text" required class="form-control" placeholder="Masukkan NIM (diawali huruf E)">
              </div>
              <div class="mb-3">
                <label class="form-label">Program Studi</label>
                <select required name="study_program_id" class="form-select">
                  <option selected disabled>-- Pilih Program Studi --</option>
                  @foreach ($study_programs as $prodi)
                    <option value="{{ $prodi->id }}" {{ old('study_program_id') == $prodi->id ? 'selected' : '' }}>
                        {{ $prodi->name }}
                    </option>
                  @endforeach
                </select>
              </div>
              <div class="mb-3">
                  <label class="form-label">Kata Sandi</label>
                  <div class="input-group">
                      <input name="password" id="password" required type="password" class="form-control" placeholder="Masukkan kata sandi">
                      <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('password', 'iconPassword')">
                          <i class="bi bi-eye" id="iconPassword"></i>
                      </button>
                  </div>
              </div>
              <div class="mb-3">
                  <label class="form-label">Konfirmasi Kata Sandi</label>
                  <div class="input-group">
                      <input name="password_confirmation" id="password_confirmation" required type="password" class="form-control" placeholder="Masukkan ulang kata sandi">
                      <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('password_confirmation', 'iconConfirmation')">
                          <i class="bi bi-eye" id="iconConfirmation"></i>
                      </button>
                  </div>
              </div>
              <button type="submit" class="btn btn-jti w-100">Daftar</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
    <script>
        function togglePassword(inputId, iconId) {
          const input = document.getElementById(inputId);
          const icon = document.getElementById(iconId);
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
