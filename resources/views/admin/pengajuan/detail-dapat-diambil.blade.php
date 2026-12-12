@extends('layouts.admin')

@section('title', 'Detail Surat Dapat Diambil')

@section('content')

<div class="container-fluid py-4">

    {{-- Header --}}
    <div class="mb-4">
        <h2 class="fw-bold">📄 Detail Surat Dapat Diambil</h2>
        <p class="text-muted mb-0">
            Informasi lengkap surat yang sudah selesai diproses dan siap diambil.
        </p>
    </div>

    {{-- Data Mahasiswa --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-header bg-primary text-white fw-semibold">
            Data Mahasiswa
        </div>

        <div class="card-body p-0">

            <table class="table table-bordered mb-0">

                <tr>
                    <th width="30%">NIM</th>
                    <td>{{ $pengajuan['nim'] }}</td>
                </tr>

                <tr>
                    <th>Nama Mahasiswa</th>
                    <td>{{ $pengajuan['nama'] }}</td>
                </tr>

                <tr>
                    <th>Program Studi</th>
                    <td>{{ $pengajuan['prodi'] }}</td>
                </tr>

            </table>

        </div>

    </div>

    {{-- Data Surat --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-header bg-primary text-white fw-semibold">
            Data Surat
        </div>

        <div class="card-body p-0">

            <table class="table table-bordered mb-0">

                <tr>
                    <th width="30%">Jenis Surat</th>
                    <td>{{ $pengajuan['jenis_surat'] }}</td>
                </tr>

                <tr>
                    <th>Tanggal Pengajuan</th>
                    <td>{{ $pengajuan['tanggal'] }}</td>
                </tr>

                <tr>
                    <th>Status</th>
                    <td>
                        <span class="badge bg-success px-3 py-2">
                            Dapat Diambil
                        </span>
                    </td>
                </tr>

            </table>

        </div>

    </div>

    {{-- Data Anggota --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-header bg-primary text-white fw-semibold">
            Data Anggota
        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <thead>

                    <tr>

                        <th width="10%">No</th>
                        <th>Nama Anggota</th>
                        <th width="25%">NIM</th>

                    </tr>

                </thead>

                <tbody>

                    @foreach($pengajuan['anggota'] as $anggota)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $anggota['nama'] }}</td>

                        <td>{{ $anggota['nim'] }}</td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

    {{-- Tombol --}}
    <div class="d-flex gap-2">

        <a href="{{ route('admin.pengajuan.dapat-diambil') }}"
           class="btn btn-secondary">

            Kembali

        </a>

        <button
            class="btn btn-success"
            data-bs-toggle="modal"
            data-bs-target="#modalSelesai">

            <i class="bi bi-check-circle-fill"></i>
            Tandai Sudah Diambil

        </button>

    </div>

</div>

<!-- Modal -->
<div class="modal fade"
     id="modalSelesai"
     tabindex="-1">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content rounded-4 border-0">

            <div class="modal-header">

                <h5 class="modal-title fw-bold">
                    Konfirmasi
                </h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal">
                </button>

            </div>

            <div class="modal-body text-center">

                <i class="bi bi-check-circle-fill text-success fs-1"></i>

                <p class="mt-3 mb-0">
                    Apakah surat ini sudah diambil oleh mahasiswa?
                </p>

            </div>

            <div class="modal-footer justify-content-center border-0">

                <button
                    class="btn btn-secondary"
                    data-bs-dismiss="modal">

                    Batal

                </button>

                <a href="{{ route('admin.pengajuan.selesai') }}"
                   class="btn btn-success">

                    Ya, Sudah

                </a>

            </div>

        </div>

    </div>

</div>

@endsection