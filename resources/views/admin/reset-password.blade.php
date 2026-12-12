@extends('layouts.auth')

@section('title','Atur Ulang Kata Sandi')

@section('content')

<div class="row justify-content-center">

    <div class="col-lg-10">

        <div class="card card-soft overflow-hidden">

            <div class="row g-0">

                <div class="col-md-5 d-none d-md-block"
                    style="background:url('{{ asset('img/gedung-ti.jpg') }}') center/cover; min-height:420px;">
                </div>

                <div class="col-md-7 p-5">

                    <h2 class="fw-bold text-jti text-center mb-5">
                        Atur Ulang Kata Sandi
                    </h2>

                    <div class="mb-4">

                        <label class="form-label">
                            Kata Sandi
                        </label>

                        <input
                            type="password"
                            class="form-control"
                            placeholder="Masukkan kata sandi baru">

                    </div>

                    <div class="mb-4">

                        <label class="form-label">
                            Konfirmasi Kata Sandi
                        </label>

                        <input
                            type="password"
                            class="form-control"
                            placeholder="Masukkan ulang kata sandi">

                    </div>

                    <button
                        class="btn btn-jti w-100"
                        data-bs-toggle="modal"
                        data-bs-target="#modalKonfirmasi">

                        Simpan

                    </button>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- Modal -->
<div class="modal fade" id="modalKonfirmasi" tabindex="-1">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content rounded-4">

            <div class="modal-header border-0">

                <h4 class="fw-bold">
                    Konfirmasi
                </h4>

                <button class="btn-close"
                    data-bs-dismiss="modal">
                </button>

            </div>

            <div class="modal-body text-center py-4">

                Yakin ingin mengubah kata sandi?

            </div>

            <div class="modal-footer border-0 justify-content-center">

                <button class="btn btn-secondary"
                    data-bs-dismiss="modal">

                    Batal

                </button>

                <a href="{{ route('admin.login') }}"
                    class="btn btn-jti">

                    Simpan

                </a>

            </div>

        </div>

    </div>

</div>

@endsection