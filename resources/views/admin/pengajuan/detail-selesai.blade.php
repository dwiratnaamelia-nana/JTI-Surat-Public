@extends('layouts.admin')

@section('title', 'Detail Surat Selesai')

@section('content')

<div class="container py-4">

    <h2 class="fw-bold mb-3">
        Detail Surat Selesai
    </h2>

    <div class="card shadow-sm">

        <div class="card-body">

            <p><strong>NIM:</strong> {{ $pengajuan['nim'] }}</p>

            <p><strong>Nama:</strong> {{ $pengajuan['nama'] }}</p>

            <p><strong>Jenis Surat:</strong> {{ $pengajuan['jenis_surat'] }}</p>

            <p>
                <strong>Status:</strong>
                <span class="badge bg-success">
                    Selesai
                </span>
            </p>

            <a href="{{ route('admin.pengajuan.selesai') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </div>

    </div>

</div>

@endsection