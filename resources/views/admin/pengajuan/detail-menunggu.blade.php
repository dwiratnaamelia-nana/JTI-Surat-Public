@extends('layouts.admin')

@section('title', 'Detail Surat Dapat Diambil')

@section('content')

<div class="container-fluid py-4">

    {{-- Header --}}
    <div class="mb-4">

        <h2 class="fw-bold">
            📄 Detail Surat Dapat Diambil
        </h2>

        <p class="text-muted mb-0">
            Informasi lengkap surat yang siap diambil oleh mahasiswa.
        </p>

    </div>

    {{-- =========================
            DATA MAHASISWA
    ========================== --}}

    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-header bg-success text-white fw-semibold">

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

                    <td>{{ $pengajuan['prodi'] ?? 'TIF' }}</td>

                </tr>

                <tr>

                    <th>Nomor HP</th>

                    <td>{{ $pengajuan['hp'] ?? '-' }}</td>

                </tr>

            </table>

        </div>

    </div>

    {{-- =========================
            DOSEN
    ========================== --}}

    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-header bg-success text-white fw-semibold">

            Dosen Mata Kuliah / Pembimbing

        </div>

        <div class="card-body p-0">

            <table class="table table-bordered mb-0">

                <tr>

                    <th width="30%">
                        Koordinator
                    </th>

                    <td>
                        {{ $pengajuan['koordinator'] ?? 'Arvita Agustina' }}
                    </td>

                </tr>

            </table>

        </div>

    </div>

    {{-- =========================
            DATA SURAT
    ========================== --}}

    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-header bg-success text-white fw-semibold">

            Data Surat

        </div>

        <div class="card-body p-0">

            <table class="table table-bordered mb-0">

                <tr>

                    <th width="30%">
                        Jenis Surat
                    </th>

                    <td>
                        {{ $pengajuan['jenis_surat'] }}
                    </td>

                </tr>

                <tr>

                    <th>
                        Nama Mitra
                    </th>

                    <td>
                        {{ $pengajuan['mitra'] ?? 'PT Telkom Indonesia' }}
                    </td>

                </tr>

                <tr>

                    <th>
                        Alamat
                    </th>

                    <td>
                        {{ $pengajuan['alamat'] ?? '-' }}
                    </td>

                </tr>

                <tr>

                    <th>
                        Tanggal Dibuat
                    </th>

                    <td>
                        {{ $pengajuan['tanggal'] }}
                    </td>

                </tr>

                <tr>

                    <th>
                        Status Surat
                    </th>

                    <td>

                        <span class="badge bg-success">

                            Dapat Diambil

                        </span>

                    </td>

                </tr>

            </table>

        </div>

    </div>

    {{-- =========================
            DATA ANGGOTA
    ========================== --}}

    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-header bg-success text-white fw-semibold">

            Data Anggota

        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <thead>

                    <tr>

                        <th width="10%">
                            No
                        </th>

                        <th>
                            Nama Anggota
                        </th>

                        <th width="25%">
                            NIM
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @foreach($pengajuan['anggota'] as $anggota)

                    <tr>

                        <td>

                            {{ $loop->iteration }}

                        </td>

                        <td>

                            {{ $anggota['nama'] }}

                        </td>

                        <td>

                            {{ $anggota['nim'] ?? '-' }}

                        </td>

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

            <i class="bi bi-arrow-left"></i>

            Kembali

        </a>

        <button
            type="button"
            class="btn btn-success"
            data-bs-toggle="modal"
            data-bs-target="#modalSelesai">

            <i class="bi bi-check-circle-fill"></i>

            Surat Sudah Diambil

        </button>

    </div>

</div>


<!-- ===========================
        MODAL KONFIRMASI
=========================== -->

<div class="modal fade"
     id="modalSelesai"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content rounded-4 border-0 shadow">

            <div class="modal-header border-0">

                <h5 class="fw-bold">

                    Konfirmasi

                </h5>

                <button
                    class="btn-close"
                    data-bs-dismiss="modal">
                </button>

            </div>

            <div class="modal-body text-center py-4">

                <i class="bi bi-check-circle-fill text-success"
                   style="font-size:60px;"></i>

                <h5 class="mt-3 fw-bold">

                    Surat Sudah Diambil?

                </h5>

                <p class="text-muted">

                    Apakah Anda yakin surat ini telah diambil oleh mahasiswa
                    dan ingin mengubah status menjadi
                    <strong>Selesai</strong>?

                </p>

            </div>

            <div class="modal-footer border-0 justify-content-center">

                <button
                    class="btn btn-secondary"
                    data-bs-dismiss="modal">

                    Batal

                </button>

                <a href="{{ route('admin.pengajuan.selesai') }}"
                   class="btn btn-success">

                    Ya, Selesaikan

                </a>

            </div>

        </div>

    </div>

</div>

@endsection
