@extends('layouts.admin')
@section('title', 'Profil Admin - JTI Surat')

@section('content')
<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <h2 class="fw-semibold mb-1">Profile Admin</h2>
        <p class="text-muted mb-0">Kelola informasi akun admin program studi.</p>
    </div>

    <a href="{{ route('admin.dashboard') }}" class="btn btn-light border px-3 py-2">
        Kembali
    </a>
</div>

<div class="row g-4">

    {{-- CARD KIRI --}}
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4 text-center">

                <div class="rounded-circle mx-auto mb-4 d-flex align-items-center justify-content-center"
                     style="width:100px;height:100px;background:#1d55c9;color:white;font-size:40px;font-weight:700;">
                    {{ $user->alias }}
                </div>

                <h4 class="fw-semibold mb-1">{{ $user->name }}</h4>
                {{-- <p class="text-muted mb-3">Admin Prodi</p> --}}

                <div class="rounded-pill py-2 px-4 fw-semibold mb-4"
                     style="background:#eef2ff;color:#132b90;">
                    {{-- Teknik Informatika --}}
                    {{ ucwords($user->role) }}
                </div>

                <div class="text-start p-3 rounded-3 mb-3"
                     style="background:#f7f8ff;border:1px solid #e2e6f3;">
                    <p class="text-muted mb-1 small">Email</p>
                    <strong>{{ $user->email }}</strong>
                </div>

                <div class="text-start p-3 rounded-3"
                     style="background:#f7f8ff;border:1px solid #e2e6f3;">
                    <p class="text-muted mb-1 small">No HP</p>
                    <strong>{{ $user->phone }}</strong>
                </div>

            </div>
        </div>
    </div>

    {{-- CARD KANAN --}}
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">

                <h4 class="fw-semibold mb-1">Edit Profile</h4>
                <p class="text-muted mb-4">Perbarui data profile admin.</p>
                @include('partials.messages')

                <form id="adminProfileUpdateForm" action="/admin/profile/update" method="POST">
                    @csrf
                    <input type="hidden" name="_method" value="PUT">
                    <div class="row align-items-center mb-3">
                        <label class="col-md-3 fw-semibold">Nama</label>
                        <div class="col-md-9">
                            <input type="text" class="form-control" name="name" required value="{{ $user->name }}">
                        </div>
                    </div>

                    <div class="row align-items-center mb-3">
                        <label class="col-md-3 fw-semibold">Role</label>
                        <div class="col-md-9">
                            <input type="text" class="form-control" value="{{ ucwords($user->role) }}" disabled readonly>
                        </div>
                    </div>

                    {{-- <div class="row align-items-center mb-3">
                        <label class="col-md-3 fw-semibold">Program Studi</label>
                        <div class="col-md-9">
                            <select class="form-select">
                                <option selected>Teknik Informatika</option>
                                <option>Teknik Komputer</option>
                                <option>Manajemen Informatika</option>
                                <option>Teknik Rekayasa Perangkat Lunak</option>
                                <option>Internasional</option>
                            </select>
                        </div>
                    </div> --}}

                    <div class="row align-items-center mb-3">
                        <label class="col-md-3 fw-semibold">Email</label>
                        <div class="col-md-9">
                            <input type="email" class="form-control" name="email" required value="{{ $user->email }}">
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

                    <hr class="my-4">

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('reset', ['from' => 'profile']) }}" class="btn btn-outline-primary">
                            Ubah Password
                       </a>

                        <button type="button" class="btn text-white px-4"
                                style="background:#132b90;"
                                data-bs-toggle="modal"
                                data-bs-target="#confirmSaveModal">
                            Simpan Perubahan
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>

{{-- MODAL KONFIRMASI --}}
<div class="modal fade" id="confirmSaveModal">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0">

            <div class="modal-header border-0">
                <h5 class="fw-semibold">Konfirmasi Perubahan</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                Apakah Anda yakin ingin menyimpan perubahan profil admin?
            </div>

            <div class="modal-footer border-0">
                <button class="btn btn-light border" data-bs-dismiss="modal">Batal</button>

                <button class="btn text-white"
                        style="background:#132b90;"
                        onclick="showCustomToast()"
                        data-bs-dismiss="modal">
                    Simpan
                </button>
            </div>

        </div>
    </div>
</div>

{{-- TOAST CUSTOM --}}
<div id="customToast" class="custom-toast">
    <div>
        <strong>Berhasil!</strong>
        <div>Perubahan profile berhasil disimpan.</div>
    </div>
</div>

@endsection

@push('styles')
<style>
.custom-toast{
    position: fixed;
    bottom: 20px;
    right: 20px;
    background: #fff;
    padding: 16px 18px;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    display: none;
    min-width: 260px;
    border-left: 5px solid #22c55e;
    animation: fadeInUp 0.3s ease;
    z-index: 9999;
}

@keyframes fadeInUp{
    from{opacity:0; transform:translateY(20px);}
    to{opacity:1; transform:translateY(0);}
}
</style>
@endpush

@push('scripts')
<script>
function showCustomToast() {
    const form = document.getElementById('adminProfileUpdateForm');
    form.submit()
    // const toast = document.getElementById('customToast');
    // toast.style.display = 'block';

    // setTimeout(() => {
    //     toast.style.display = 'none';
    // }, 3000);
}
</script>
@endpush