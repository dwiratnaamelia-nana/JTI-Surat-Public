@php
    use App\Enums\Status;
    $statusLabels = array_map(function ($case) {
        return $case['label'];
    }, array_values($submissions_status_summary));
    $statusColors = array_map(function ($case) {
        return $case['color'];
    }, array_values($submissions_status_summary));
    $statusCounts = array_map(function ($case) {
        return $case['count'];
    }, array_values($submissions_status_summary));
@endphp
@extends('layouts.admin')
@section('title', 'Dashboard Admin')
@section('content')
    <div class="mb-4">
        <h2 class="fw-bold text-dark">
            Selamat Datang, Admin TI
        </h2>
        <p class="text-secondary mb-0">
            Berikut ringkasan pengajuan surat mahasiswa pada sistem JTI Surat.
        </p>
    </div>
    <div class="row g-4 mb-4">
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
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body text-center">
                    <h5 class="fw-bold mb-4">
                        Ringkasan Status
                    </h5>
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <div style="width:220px;height:220px;margin:auto;position:relative;">
                                <canvas id="statusChart"></canvas>
                                <div
                                    style="
                        position:absolute;
                        top:50%;
                        left:50%;
                        transform:translate(-50%,-50%);
                        text-align:center;
                        ">
                                    <h2 class="fw-bold mb-0">{{ $submissions_count }}</h2>
                                    <small class="text-muted">Total</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="small">
                                @foreach ($submissions_status_summary as $status => $summary)
                                    <div class="d-flex justify-content-between mb-3">
                                        <div>
                                            <span class="badge rounded-circle me-2"
                                                style="background: {{ $summary['color'] }};">&nbsp;</span>
                                            {{ $summary['label'] }}
                                        </div>
                                        <strong>{{ $summary['count'] }}
                                            ({{ ($summary['count'] / 100) * $submissions_count }}%)
                                        </strong>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row g-4">
        <div class="col-lg-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3">
                        <h5 class="fw-bold">
                            Pengajuan Terbaru
                        </h5>
                    </div>
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Tgl. Pengajuan</th>
                                <th>Nama</th>
                                <th>Jenis Surat</th>
                                <th>Dosen/Koordinator</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($submissions_latest as $submission)
                                <tr>
                                    <td><small>{{ $submission->created_at_formatted }}</small></td>
                                    <td>
                                        <span class="d-block">{{ $submission->student_user_name }}</span>
                                        <div class="profile-badge my-1">{{ $submission->study_program_name }}</div>
                                    </td>
                                    <td><small class="d-inline-block text-truncate"
                                            style="max-width: 150px;">{{ $submission->type_label }}</small></td>
                                    <td><small class="d-inline-block text-truncate"
                                            style="max-width: 150px;">{{ $submission->lecturer_name }}</small></td>
                                    <td>
                                        <span class="badge rounded-pill px-3 py-2"
                                            style="background: {{ Status::tryFrom($submission->status)?->getColor() }};">{{ $submission->status_label }}</span>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.pengajuan.detailPengajuanSurat', ['number' => $submission->number]) }}"
                                            class="btn btn-sm btn-light border rounded-3">
                                            <i class="bi bi-eye"></i>
                                            Lihat Detail
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('styles')
    <style>
        .profile-badge {
            display: inline-block;
            padding: 4px 6px;
            border-radius: 4px;
            background: #eef3ff;
            color: #0a1f6f;
            font-weight: 600;
        }
    </style>
@endpush
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const statusCtx = document.getElementById('statusChart');
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($statusLabels) !!},
                datasets: [{
                    data: {!! json_encode($statusCounts) !!},
                    backgroundColor: {!! json_encode($statusColors) !!},
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    </script>
@endpush
