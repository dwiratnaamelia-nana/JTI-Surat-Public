@extends('layouts.auth')
@section('title','Atur Ulang Kata Sandi - JTI Surat')

@section('content')
@php
  $backRoute = request('from') === 'profile' ? route('profile') : route('login');
@endphp

<div class="row justify-content-center">
  <div class="col-lg-10">
    <div class="card card-soft overflow-hidden">
      <div class="row g-0">

        <div class="col-md-5 d-none d-md-block"
          style="background:url('{{ asset('img/gedung-ti.jpg') }}') center/cover; min-height:420px;">
        </div>

        <div class="col-md-7 p-4 p-md-5">
          <h4 class="fw-bold text-jti text-center mb-4">
            Atur Ulang Kata Sandi
          </h4>
          @include('partials.messages')

          <form id="resetForm" method="POST" action="{{ route('resetSubmit') }}">
            @csrf
            <input
                type="hidden"
                name="token"
                value="{{ request()->query('token') }}"
            />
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

            <button type="button"
                    class="btn btn-jti w-100"
                    data-bs-toggle="modal"
                    data-bs-target="#confirmResetModal">
              Kirim
            </button>
          </form>
        </div>

      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="confirmResetModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content custom-modal">

      <div class="modal-header border-0">
        <h5 class="modal-title fw-bold">Konfirmasi</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body text-center">
        <p class="mb-0">Apakah Anda yakin ingin mengubah kata sandi?</p>
      </div>

      <div class="modal-footer border-0 justify-content-center gap-2">
        <button class="btn btn-secondary" data-bs-dismiss="modal">
          Batal
        </button>

        <button class="btn btn-jti" onclick="submitReset()">
          Simpan
        </button>
      </div>

    </div>
  </div>
</div>

<div class="toast-container position-fixed bottom-0 end-0 p-3">
  <div id="resetToast" class="toast success-toast">
    <div class="toast-body">
      <strong>Berhasil!</strong>
      <div class="small">Password berhasil diubah.</div>
    </div>
  </div>
</div>

@endsection

@push('styles')
<style>
  .form-control{
    height:46px;
    border-radius:8px;
  }

  .btn-jti{
    background:#0a1f6f;
    color:#fff !important;
    border:none;
    border-radius:8px;
    padding:10px;
    font-weight:500;
  }

  .btn-jti:hover{
    background:#132b90;
  }

  .custom-modal{
    border:0;
    border-radius:16px;
    box-shadow:0 20px 50px rgba(0,0,0,0.15);
  }

  .success-toast{
    border:0;
    border-radius:14px;
    box-shadow:0 14px 35px rgba(10,31,111,0.18);
  }

  .success-toast .toast-body{
    background:#fff;
    border-left:5px solid #198754;
    padding:14px 16px;
  }
</style>
@endpush

@push('scripts')
<script>
  function submitReset(){
      const modal = bootstrap.Modal.getInstance(document.getElementById('confirmResetModal'));
      modal.hide();
      document.getElementById('resetForm').submit();
      // const toast = new bootstrap.Toast(document.getElementById('resetToast'), {
      //     delay: 1500
      // });

      // toast.show();

      // setTimeout(() => {
      //   window.location.href = "{{ $backRoute }}";
      // }, 1500);
  }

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
