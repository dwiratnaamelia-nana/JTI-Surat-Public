@extends('layouts.auth')
@section('title','Lupa Kata Sandi - JTI Surat')

@section('content')
<div class="row justify-content-center">
  <div class="col-lg-10">
    <div class="card card-soft overflow-hidden">
      <div class="row g-0">
        <div class="col-md-5 d-none d-md-block"
          style="background:url('{{ asset('img/gedung-ti.jpg') }}') center/cover; min-height:420px;">
        </div>
        <div class="col-md-7 p-4 p-md-5">
          <h4 class="fw-bold text-jti text-center mb-3">Lupa Kata Sandi?</h4>

          @include('partials.messages')

          <p class="text-muted small">
            Silahkan masukkan alamat email yang terdaftar untuk menerima tautan atur ulang kata sandi.
          </p>
          <form method="POST" action="{{ route('forgotSubmit') }}">
            @csrf
            <div class="mb-3">
              <label class="form-label">Alamat Email</label>
              <input value="{{ old('email') }}" required type="email" name="email" class="form-control" placeholder="Masukkan email">
            </div>
            <button type="submit" class="btn btn-jti w-100">Kirim</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection