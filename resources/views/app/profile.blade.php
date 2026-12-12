@extends('layouts.app')
@section('title','Profile')

@section('content')

<div class="profile-wrapper">

    <div class="profile-header mb-4">
        <div>
            <h3 class="fw-bold mb-1">Profile Saya</h3>
            <p class="text-muted mb-0">Kelola informasi akun dan data mahasiswa.</p>
        </div>

        <a href="{{ route('dashboard') }}" class="btn btn-light border">
            Kembali
        </a>
    </div>

    <div class="row g-4">

        <div class="col-lg-4">
            <div class="card card-soft profile-card text-center p-4">

                <div class="avatar mx-auto mb-3">
                    {{ $user->alias }}
                </div>

                <h4 class="fw-bold mb-1">{{ $user->name }}</h4>
                <p class="text-muted mb-3">{{ $user->number }}</p>

                <div class="profile-badge mb-3">
                    {{ $user->student->studyProgram->name }}
                </div>

                <div class="profile-info text-start mt-4">
                    <div class="info-item">
                        <span>Email</span>
                        <strong>{{ $user->email }}</strong>
                    </div>

                    <div class="info-item">
                        <span>No HP</span>
                        <strong>{{ $user->phone }}</strong>
                    </div>
                </div>

            </div>
        </div>

        <div class="col-lg-8">
            <div class="card card-soft p-4">

                <div class="mb-4">
                    <h5 class="fw-bold mb-1">Edit Profile</h5>
                    <p class="text-muted mb-0">Perbarui data profile kamu.</p>
                </div>

                @include('partials.messages')

                <form id="profileUpdateForm" action="/profile/update" method="POST">
                    @csrf
                    <input type="hidden" name="_method" value="PUT">

                    <div class="row mb-3 align-items-center">
                        <label class="col-md-3 fw-semibold">NIM</label>
                        <div class="col-md-9">
                            <input type="text" class="form-control" value="{{ $user->student->number }}" disabled readonly>
                        </div>
                    </div>

                    <div class="row mb-3 align-items-center">
                        <label class="col-md-3 fw-semibold">Nama</label>
                        <div class="col-md-9">
                            <input type="text" class="form-control" name="name" value="{{ $user->name }}">
                        </div>
                    </div>

                    <div class="row mb-3 align-items-center">
                        <label class="col-md-3 fw-semibold">Program Studi</label>
                        <div class="col-md-9">
                            <input type="text" class="form-control" value="{{ $user->student->studyProgram->name }}" disabled readonly>
                        </div>
                    </div>

                    <div class="row mb-3 align-items-center">
                        <label class="col-md-3 fw-semibold">Email</label>
                        <div class="col-md-9">
                            <input type="email" class="form-control" name="email" value="{{ $user->email }}">
                        </div>
                    </div>

                    <div class="row align-items-center mb-4">
                        <label class="col-md-3 fw-semibold">No HP</label>
                        <div class="col-md-9">
                            <div class="input-group">
                                {{-- <span class="input-group-text">+62</span> --}}
                                <input type="text" class="form-control" name="phone" required value="{{ $user->phone }}">
                            </div>
                        </div>
                    </div>

                    <div class="section-divider"></div>

                    <div class="d-flex justify-content-between flex-wrap gap-2">
                       <a href="{{ route('reset', ['from' => 'profile']) }}" class="btn btn-outline-primary">
                             Ubah Password
                       </a>

                        <button type="button" class="btn btn-jti" data-bs-toggle="modal" data-bs-target="#confirmSaveModal">
                            Simpan Perubahan
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>

</div>

<div class="modal fade" id="confirmSaveModal" tabindex="-1" aria-labelledby="confirmSaveModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content custom-modal">

            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold" id="confirmSaveModalLabel">Konfirmasi Simpan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body text-center px-4">
                <div class="modal-icon mx-auto mb-3">?</div>
                <h5 class="fw-bold mb-2">Simpan perubahan profile?</h5>
                <p class="text-muted mb-0">
                    Pastikan data yang kamu ubah sudah benar sebelum disimpan.
                </p>
            </div>

            <div class="modal-footer border-0 d-flex justify-content-center gap-2 pb-4">
                <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">
                    Batal
                </button>

                <button type="button" class="btn btn-jti px-4" onclick="submitProfile()">
                    Simpan
                </button>
            </div>

        </div>
    </div>
</div>

<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="successToast" class="toast success-toast" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="toast-body">
            <strong>Berhasil!</strong>
            <div class="small">Perubahan profile berhasil disimpan.</div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
    .profile-wrapper{
        max-width: 1100px;
    }

    .profile-header{
        display:flex;
        justify-content:space-between;
        align-items:center;
        gap:16px;
        flex-wrap:wrap;
    }

    .profile-card{
        min-height:100%;
    }

    .avatar{
        width:96px;
        height:96px;
        border-radius:50%;
        background:linear-gradient(135deg, #0a1f6f, #1976ff);
        color:#fff;
        display:flex;
        align-items:center;
        justify-content:center;
        font-size:42px;
        font-weight:700;
        box-shadow:0 14px 30px rgba(10,31,111,0.25);
    }

    .profile-badge{
        display:inline-block;
        padding:8px 18px;
        border-radius:999px;
        background:#eef3ff;
        color:#0a1f6f;
        font-weight:600;
    }

    .profile-info{
        display:flex;
        flex-direction:column;
        gap:12px;
    }

    .info-item{
        padding:14px;
        border-radius:12px;
        background:#f8f9ff;
        border:1px solid #e6e9f5;
    }

    .info-item span{
        display:block;
        font-size:13px;
        color:#6c757d;
        margin-bottom:4px;
    }

    .info-item strong{
        font-size:14px;
        color:#212529;
        word-break:break-word;
    }

    .form-control,
    .input-group-text{
        height:46px;
        border-radius:8px;
    }

    .input-group .input-group-text{
        border-top-right-radius:0;
        border-bottom-right-radius:0;
    }

    .input-group .form-control{
        border-top-left-radius:0;
        border-bottom-left-radius:0;
    }

    .form-control[readonly]{
        background:#f1f3f8;
        color:#6c757d;
    }

    .section-divider{
        height:1px;
        background:#e4e7f2;
        margin:22px 0;
    }

    .btn-jti{
        background:#0a1f6f;
        color:#fff !important;
        border:none;
        padding:10px 24px;
        border-radius:8px;
        font-weight:500;
    }

    .btn-jti:hover{
        background:#132b90;
        color:#fff !important;
    }

    .custom-modal{
        border:0;
        border-radius:18px;
        box-shadow:0 24px 60px rgba(0,0,0,0.18);
    }

    .modal-icon{
        width:58px;
        height:58px;
        border-radius:50%;
        background:#eef3ff;
        color:#0a1f6f;
        display:flex;
        align-items:center;
        justify-content:center;
        font-size:28px;
        font-weight:700;
    }

    .success-toast{
        border:0;
        border-radius:14px;
        box-shadow:0 14px 35px rgba(10,31,111,0.18);
        overflow:hidden;
    }

    .success-toast .toast-body{
        background:#fff;
        color:#212529;
        padding:16px 18px;
        border-left:5px solid #198754;
    }

    @media(max-width:768px){
        .profile-wrapper{
            max-width:100%;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    function submitProfile(){
        const form = document.getElementById('profileUpdateForm');
        form.submit()
        // const modalElement = document.getElementById('confirmSaveModal');
        // const modal = bootstrap.Modal.getInstance(modalElement);
        // modal.hide();

        // const toastElement = document.getElementById('successToast');
        // const toast = new bootstrap.Toast(toastElement, {
        //     delay: 3000
        // });

        // toast.show();
    }
</script>
@endpush