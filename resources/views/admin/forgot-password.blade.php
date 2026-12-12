@extends('layouts.auth')

@section('title','Lupa Kata Sandi Admin')

@section('content')

<div class="row justify-content-center">

    <div class="col-lg-10">

        <div class="card card-soft overflow-hidden">

            <div class="row g-0">

                <div class="col-md-5 d-none d-md-block"
                    style="background:url('{{ asset('img/gedung-ti.jpg') }}') center/cover; min-height:420px;">
                </div>

                <div class="col-md-7 p-5">

                    <h2 class="fw-bold text-jti text-center mb-4">
                        Lupa Kata Sandi?
                    </h2>

                    <p class="text-muted mb-4">
                        Silakan masukkan alamat email admin yang terdaftar untuk menerima tautan atur ulang kata sandi.
                    </p>

                    <div class="mb-3">

                        <label class="form-label">
                            Alamat Email
                        </label>

                        <input
                            type="email"
                            class="form-control"
                            placeholder="Masukkan email">

                    </div>

                    <a href="{{ route('admin.reset-password') }}"
                       class="btn btn-jti w-100">

                        Kirim

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection