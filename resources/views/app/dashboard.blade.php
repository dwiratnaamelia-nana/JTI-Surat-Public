@extends('layouts.app')
@section('title','Dashboard - JTI Surat')

@section('page-title','Dashboard')

@section('page-subtitle')
Selamat datang, {{ Auth::user()->first_name }}! Kelola pengajuan suratmu dengan mudah.
@endsection
@section('content')

<div class="row g-4 mb-4">
    <div class="col-12">
        @include('partials.messages')
    </div>
    @foreach ($submissions_status_summary as $status => $summary)
        <div class="col-xl col-md-6">
            <div class="card border-0 rounded-4 shadow-sm overflow-hidden h-100">
                <div class="card-body p-4 position-relative">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="fw-bold mt-2">{{ $summary['count'] }}</h2>
                            <small class="text-muted">{{ $summary['label'] }}</small>
                        </div>
                        <div class="rounded-4 d-flex align-items-center justify-content-center"
                            style="
                            width:46px;
                            height:46px;
                            background: {{ $summary['color'] }};
                            opacity: 0.8;
                            color:white;
                            font-size:24px;
                        ">
                            <i class="bi {{ $summary['icon'] }}"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

</div>

<div class="row g-4 mb-4">

    <div class="col-lg-12">

        <div class="card-soft p-4 h-100">

            <h3 class="fw-bold mb-2">
                Ajukan Surat Baru
            </h3>

            <p class="text-secondary mb-4">
                Buat pengajuan surat secara online dengan memilih jenis surat yang dibutuhkan.
            </p>
            
            <div class="d-flex justify-content-between align-items-center">

                <a href="{{ route('pengajuan.ajukan-surat') }}"
                   class="btn btn-jti btn-lg rounded-4 px-4">

                    <i class="bi bi-plus-lg"></i>
                    Ajukan Surat

                </a>
                <div class="illustration">
                    <i class="bi bi-envelope-paper"></i>
                </div>

            </div>

        </div>

    </div>

</div>

<div class="card-soft p-4">

    <h5 class="fw-bold mb-4">
        Pengajuan Terbaru
    </h5>

    <div class="table-responsive">

        <table class="table align-middle">

            <thead>

                <tr>
                    <th>Tgl. Pengajuan</th>
                    <th>Jenis Surat</th>
                    <th>Mitra</th>
                    <th>Dosen/Koordinator</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>

            </thead>

            <tbody>

                @php
                    use App\Enums\Status;
                @endphp
                @foreach ($submissions_latest as $submission)
                    <tr>
                        <td><small>{{ $submission->created_at_formatted }}</small></td>
                        <td><small>{{ $submission->type_label }}</small></td>
                        <td><small>{{ $submission->partner_name }}</small></td>
                        <td><small class="d-inline-block text-truncate" style="max-width: 200px;">{{ $submission->lecturer_name }}</small></td>
                        <td>
                            <span class="badge rounded-pill px-3 py-2" style="background: {{ Status::tryFrom($submission->status)?->getColor() }};">{{ $submission->status_label }}</span>
                        </td>
                        <td>
                            <a href="{{ route('pengajuan.detail-surat', ['number' => $submission->number]) }}" class="btn btn-sm btn-light border rounded-3">
                                <i class="bi bi-eye"></i>
                                Lihat Detail
                            </a>
                        </td>
                    </tr>
                @endforeach

                {{-- <tr>

                    <td>1</td>
                    <td>Pengajuan PKL</td>
                    <td>01-02-2026</td>

                    <td>
                        <span class="badge bg-warning-subtle text-warning rounded-pill px-3 py-2">
                            Diproses
                        </span>
                    </td>

                    <td>
                        <button class="btn btn-light border rounded-3">
                            <i class="bi bi-eye"></i>
                            Lihat Detail
                        </button>
                    </td>

                </tr>

                <tr>

                    <td>2</td>
                    <td>Survey Tugas Akhir</td>
                    <td>05-02-2026</td>

                    <td>
                        <span class="badge bg-warning-subtle text-warning rounded-pill px-3 py-2">
                            Diproses
                        </span>
                    </td>

                    <td>
                        <button class="btn btn-light border rounded-3">
                            <i class="bi bi-eye"></i>
                            Lihat Detail
                        </button>
                    </td>

                </tr>

                <tr>

                    <td>3</td>
                    <td>Observasi Tugas Akhir</td>
                    <td>10-01-2026</td>

                    <td>
                        <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2">
                            Selesai
                        </span>
                    </td>

                    <td>
                        <button class="btn btn-light border rounded-3">
                            <i class="bi bi-eye"></i>
                            Lihat Detail
                        </button>
                    </td>

                </tr> --}}

            </tbody>

        </table>

    </div>

</div>

@endsection

@push('styles')

<style>

    .icon-box{
        width:60px;
        height:60px;
        border-radius:16px;
        display:flex;
        align-items:center;
        justify-content:center;
        font-size:28px;
    }

    .illustration{
        font-size:100px;
        color:#a7b8ff;
    }

    .popular-item{
        display:flex;
        justify-content:space-between;
        align-items:center;
        margin-bottom:24px;
    }

    table thead th{
        background:#f3f5fa !important;
        color:#555 !important;
        border:none !important;
        font-size:14px;
    }

    table tbody td{
        border-color:#f0f0f0;
    }
</style>

@endpush