@extends('layouts.admin')

@section('title','Data Mahasiswa')

@section('content')

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold mb-1">
                Data Mahasiswa
            </h2>

            <p class="text-muted mb-0">
                Kelola data mahasiswa Program Studi Teknik Informatika
            </p>

        </div>

    </div>
    @include('partials.messages')

    @php
        $search = request()->query('search');
        $perPage = request()->query('per_page', 15);
    @endphp

    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-body p-3">
            <form method="GET" action="{{ request()->url() }}">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0">
                        <i class="bi bi-search"></i>
                    </span>
                    <input
                        class="form-control border-start-0"
                        type="text"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Cari berdasarkan NIM atau Nama Mahasiswa">
                </div>
            </form>
            {{--
            <div class="ml-auto">
                <button class="btn btn-lg btn-primary mt-3" data-bs-toggle="modal" data-bs-target="#studentModal">
                    <i class="bi bi-plus-lg"></i>
                    Buat Mahasiswa
                </button>
            </div>
            --}}
        </div>

    </div>



    <div class="card border-0 shadow rounded-4 overflow-hidden">

        <div class="table-responsive">

            <table class="table align-middle mb-0">

        <thead
            style="
            background: linear-gradient(90deg,#1664ff,#0b45ff);
            ">

            <tr>

                {{-- <th width="80" class="text-white ps-4">
                No
                </th> --}}
                <th class="text-white">
                NIM
                </th>
                <th class="text-white">
                Prodi
                </th>

                <th class="text-white">
                 Nama Mahasiswa
                </th>
                <th class="text-white">
                Email
                </th>
                <th class="text-white">
                Nomor HP
                </th>

                <th width="220" class="text-center text-white">
                 Action
                 </th>

                </tr>

        </thead>

                <tbody>

                    @foreach($mahasiswa as $item)

                    <tr>

                        {{-- <td>

                            {{ $loop->iteration }}

                        </td> --}}

                        <td>

                            {{ $item['number'] }}

                        </td>

                        <td>
                            {{ $item['study_program_name'] }}
                        </td>

                        <td>

                            {{ $item['name'] }}

                        </td>
                        <td>
                            {{ $item['email'] }}
                        </td>

                        <td>

                            {{ $item['phone'] }}

                        </td>

                        <td>

                            <div class="d-flex justify-content-center gap-2">

                                {{-- <button

                                    class="btn btn-info btn-sm text-white rounded-3"

                                    title="Detail">

                                    <i class="bi bi-eye-fill"></i>

                                </button> --}}

                                {{-- <button

                                    class="btn btn-primary btn-sm rounded-3"

                                    data-bs-toggle="modal"

                                    data-bs-target="#modalEdit">

                                    <i class="bi bi-pencil-fill"></i>

                                </button> --}}
                                <button
                                    class="btn btn-primary btn-sm rounded-3"
                                    data-bs-toggle="modal"
                                    data-bs-target="#studentModal"
                                    data-id="{{ $item->id }}"
                                    data-name="{{ $item->name }}"
                                    data-email="{{ $item->email }}"
                                    data-phone="{{ $item->phone }}"
                                    data-number="{{ $item->number }}"
                                    data-user_id="{{ $item->user_id }}"
                                    data-study_program_id="{{ $item->study_program_id }}">
                                    <i class="bi bi-pencil-fill"></i>
                                </button>

                                <button
                                    class="btn btn-warning btn-sm text-white rounded-3"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalReset"
                                    data-id="{{ $item->id }}">
                                    <i class="bi bi-key-fill"></i>
                                </button>

                                <button
                                    class="btn btn-danger btn-sm rounded-3"
                                    data-bs-toggle="modal"
                                    data-id="{{ $item->id }}"
                                    data-bs-target="#modalDelete">
                                    <i class="bi bi-trash-fill"></i>
                                </button>

                            </div>

                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

        <div class="card-footer bg-white">
            <div class="d-flex justify-content-between align-items-center">

                <small class="text-muted">

                    Menampilkan {{ count($mahasiswa) }} mahasiswa

                </small>

                <nav aria-label="Page navigation">
                    <ul class="pagination">
                        {{-- Previous --}}
                        <li class="page-item mx-1 {{ $mahasiswa->onFirstPage() ? 'disabled' : '' }}">
                            <a class="page-link" href="{{ $mahasiswa->previousPageUrl() }}&search={{ $search }}&per_page={{ $perPage }}">Previous</a>
                        </li>
                        {{-- Page numbers --}}
                        @for ($i = 1; $i <= $mahasiswa->lastPage(); $i++)
                            <li class="page-item mx-1 {{ $mahasiswa->currentPage() == $i ? 'active' : '' }}">
                                <a class="page-link" href="{{ $mahasiswa->currentPage() == $i ? '#' : $mahasiswa->url($i) }}&search={{ $search }}&per_page={{ $perPage }}">{{ $i }}</a>
                            </li>
                        @endfor
                        {{-- Next --}}
                        <li class="page-item mx-1 {{ !$mahasiswa->hasMorePages() ? 'disabled' : '' }}">
                            <a class="page-link" href="{{ $mahasiswa->nextPageUrl() }}&search={{ $search }}&per_page={{ $perPage }}">Next</a>
                        </li>
                    </ul>
                </nav>
            </div>

        </div>

    </div>

    {{-- ========================= --}}
    {{-- MODAL TAMBAH MAHASISWA --}}
    {{-- ========================= --}}

    <div class="modal fade" id="modalTambah" tabindex="-1">

        <div class="modal-dialog modal-lg modal-dialog-centered">

            <div class="modal-content rounded-4 border-0">

                <div class="modal-header">

                    <h5 class="fw-bold">

                        Tambah Mahasiswa

                    </h5>

                    <button
                        class="btn-close"
                        data-bs-dismiss="modal">
                    </button>

                </div>

                <div class="modal-body">

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label class="form-label">

                                NIM

                            </label>

                            <input
                                class="form-control"
                                placeholder="Masukkan NIM">

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">

                                Nama Mahasiswa

                            </label>

                            <input
                                class="form-control"
                                placeholder="Masukkan Nama">

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">

                                Email

                            </label>

                            <input
                                class="form-control"
                                placeholder="Masukkan Email">

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">

                                Nomor HP

                            </label>

                            <input
                                class="form-control"
                                placeholder="08xxxxxxxxxx">

                        </div>

                    </div>

                </div>

                <div class="modal-footer">

                    <button
                        class="btn btn-light border"
                        data-bs-dismiss="modal">

                        Batal

                    </button>

                    <button
                        class="btn btn-primary">

                        Simpan

                    </button>

                </div>

            </div>

        </div>

    </div>



    {{-- ========================= --}}
    {{-- MODAL EDIT --}}
    {{-- ========================= --}}

    <div class="modal fade" id="modalEdit" tabindex="-1">

        <div class="modal-dialog modal-lg modal-dialog-centered">

            <div class="modal-content rounded-4 border-0">

                <div class="modal-header">

                    <h5 class="fw-bold">

                        Edit Mahasiswa

                    </h5>

                    <button
                        class="btn-close"
                        data-bs-dismiss="modal">
                    </button>

                </div>

                <div class="modal-body">

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label>NIM</label>

                            <input
                                class="form-control"
                                value="E41220092">

                        </div>

                        <div class="col-md-6 mb-3">

                            <label>Nama</label>

                            <input
                                class="form-control"
                                value="Dwi Ratna Amelia">

                        </div>

                        <div class="col-md-6 mb-3">

                            <label>Email</label>

                            <input
                                class="form-control"
                                value="dwi@student.polije.ac.id">

                        </div>

                        <div class="col-md-6 mb-3">

                            <label>No HP</label>

                            <input
                                class="form-control"
                                value="085231501261">

                        </div>

                    </div>

                </div>

                <div class="modal-footer">

                    <button
                        class="btn btn-light border"
                        data-bs-dismiss="modal">

                        Batal

                    </button>

                    <button
                        class="btn btn-primary">

                        Simpan Perubahan

                    </button>

                </div>

            </div>

        </div>

    </div>



    {{-- ========================= --}}
    {{-- MODAL RESET PASSWORD --}}
    {{-- ========================= --}}

    <div class="modal fade" id="modalReset" tabindex="-1">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content rounded-4 border-0">

                <div class="modal-header">

                    <h5 class="fw-bold">

                        Reset Password

                    </h5>

                    <button
                        class="btn-close"
                        data-bs-dismiss="modal">
                    </button>

                </div>

                <form id="studentResetPasswordConfirmForm" method="POST">
                    @csrf
                    <div class="modal-body text-center">
                        <i class="bi bi-key-fill fs-1 text-warning"></i>
                        <h5 class="mt-3">
                            Reset Password Mahasiswa?
                        </h5>
                        <p class="text-muted">
                            Password akan dikembalikan ke default sesuai NIM mahasiswa.
                        </p>
                    </div>
                    <div class="modal-footer">
                        <button
                            type="button"
                            class="btn btn-light border"
                            data-bs-dismiss="modal">
                            Batal
                        </button>
                        <button
                            type="submit"
                            class="btn btn-warning text-white">
                            Reset Password
                        </button>
                    </div>
                </form>
            </div>

        </div>

    </div>



    {{-- ========================= --}}
    {{-- MODAL HAPUS --}}
    {{-- ========================= --}}

    <div class="modal fade" id="modalDelete" tabindex="-1">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content rounded-4 border-0">

                <div class="modal-header">

                    <h5 class="fw-bold">

                        Hapus Mahasiswa

                    </h5>

                    <button
                        class="btn-close"
                        data-bs-dismiss="modal">
                    </button>

                </div>

                <form id="studentDeleteConfirmForm" method="POST">
                    @csrf
                    <span id="studentDeleteConfirmFormMethod"></span>
                    <div class="modal-body text-center">
                        <i class="bi bi-trash-fill text-danger fs-1"></i>
                        <h5 class="mt-3">
                            Yakin ingin menghapus?
                        </h5>
                        <p class="text-muted">
                            Data mahasiswa yang dihapus tidak dapat dikembalikan.
                        </p>
                    </div>
                    <div class="modal-footer">
                        <button
                            type="button"
                            class="btn btn-light border"
                            data-bs-dismiss="modal">
                            Batal
                        </button>
                        <button
                            type="submit"
                            class="btn btn-danger">
                            Hapus
                        </button>
                    </div>
                </form>
            </div>

        </div>

    </div>

    {{-- Modal edit/buat mahasiswa --}}
    <div class="modal fade" id="studentModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 id="studentModalFormTitle" class="modal-title">Form Mahasiswa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="studentModalForm" method="POST">
                    @csrf
                    <span id="studentModalFormMethod"></span>
                    <div class="modal-body">

                        @include('partials.messages')

                        <div class="mb-3">
                            <label>Nama</label>
                            <input required type="text" name="name" class="form-control" value="{{ old('name') }}">
                        </div>
                        <div class="mb-3">
                            <label>Email</label>
                            <input required type="email" name="email" class="form-control" value="{{ old('email') }}">
                        </div>
                        <div class="mb-3">
                            <label>No. HP</label>
                            <input required type="phone" name="phone" class="form-control" value="{{ old('phone') }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Program Studi</label>
                            <select required name="study_program_id" class="form-select">
                            <option selected disabled>-- Pilih Program Studi --</option>
                            @foreach ($studyPrograms as $prodi)
                                <option value="{{ $prodi->id }}" {{ old('study_program_id') == $prodi->id ? 'selected' : '' }}>
                                    {{ $prodi->name }}
                                </option>
                            @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>NIM</label>
                            <input required type="text" name="number" class="form-control" value="{{ old('number') }}">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('styles')

<style>

body{

    background:#f5f7fb;

}

/* CARD */

.card{

    border-radius:20px !important;

    transition:.25s;

}

.card:hover{

    transform:translateY(-2px);

}

/* TABLE */

.table{

    margin-bottom:0;

}

.table thead{

    background: linear-gradient(90deg,#1664ff,#0b45ff);

}

.table thead th{

    background: transparent !important;

    color: #fff !important;

    border: none;

    padding: 18px;

    font-weight: 600;

    vertical-align: middle;

}

.table tbody td{

    padding:18px;

    border-color:#eef2f7;

    vertical-align:middle;

}

.table tbody tr{

    transition:.2s;

}

.table tbody tr:hover{

    background:#f8fbff;

}

/* BUTTON */

.btn-primary{

    background:#1664ff;

    border:none;

}

.btn-primary:hover{

    background:#0b45ff;

}

.btn-warning{

    border:none;

}

.btn-info{

    border:none;

}

/* SEARCH */

.input-group-text{

    border-radius:12px 0 0 12px;

}

.form-control{

    border-radius:0 12px 12px 0;

    box-shadow:none !important;

}

.form-control:focus{

    border-color:#1664ff;

}

/* MODAL */

.modal-content{

    border-radius:20px;

}

.modal-header{

    border-bottom:1px solid #edf1f7;

}

.modal-footer{

    border-top:1px solid #edf1f7;

}

/* PAGINATION */

.pagination .page-link{

    border:none;

    color:#1664ff;

    border-radius:10px;

    margin:0 3px;

}

.pagination .active .page-link{

    background:#1664ff;

    color:white;

}

/* ICON BUTTON */

.btn-sm{

    width:38px;

    height:38px;

    display:flex;

    justify-content:center;

    align-items:center;

}

/* RESPONSIVE */

@media(max-width:768px){

    .table{

        min-width:700px;

    }

}

</style>

@endpush

@push('scripts')
<script>
    const formModal = document.getElementById('studentModal')
    formModal.addEventListener('show.bs.modal', e => {
        const btn = e.relatedTarget
        const form = document.getElementById('studentModalForm')
        const id = btn?.dataset.id

        if (id) {
            // Edit data
            form.action = `/admin/mahasiswa/${id}`
            document.getElementById('studentModalFormMethod').innerHTML = '<input type="hidden" name="_method" value="PUT">'
            document.getElementById('studentModalFormTitle').innerHTML = 'Edit mahasiswa'
            // form.user_id.value = btn.dataset.user_id
            form.name.value = btn.dataset.name ?? ''
            form.email.value = btn.dataset.email ?? ''
            form.phone.value = btn.dataset.phone ?? ''
            form.study_program_id.value = btn.dataset.study_program_id ?? '' // prodi
            form.number.value = btn.dataset.number ?? '' // nim
        } else {
            // Buat data
            form.action = '/admin/mahasiswa'
            document.getElementById('studentModalFormMethod').innerHTML = ''
            document.getElementById('studentModalFormTitle').innerHTML = 'Buat mahasiswa'
            // form.user_id.value = ''
            form.name.value = ''
            form.email.value = ''
            form.phone.value = ''
            form.study_program_id.value = '' // prodi
            form.number.value = '' // nim
        }
    })
    @if($errors->any())
        new bootstrap.Modal(document.getElementById('studentModal')).show()
    @endif

    const deleteConfirmModal = document.getElementById('modalDelete')
    deleteConfirmModal.addEventListener('show.bs.modal', e => {
        const btn = e.relatedTarget
        const form = document.getElementById('studentDeleteConfirmForm')
        const id = btn?.dataset.id

        if (id) {
            // Hapus data
            form.action = `/admin/mahasiswa/${id}`
            document.getElementById('studentDeleteConfirmFormMethod').innerHTML = '<input type="hidden" name="_method" value="DELETE">'
        }
    })
    const resetPasswordConfirmModal = document.getElementById('modalReset')
    resetPasswordConfirmModal.addEventListener('show.bs.modal', e => {
        const btn = e.relatedTarget
        const form = document.getElementById('studentResetPasswordConfirmForm')
        const id = btn?.dataset.id

        if (id) {
            // Reset password akun user mahasiswa
            form.action = `/admin/mahasiswa/${id}/reset-password`
        }
    })
</script>
@endpush
