@extends('layouts.app')
@section('title', 'Surat Saya - JTI Surat')
@section('content')
    <h2 class="fw-bold mb-1">Surat Saya</h2>
    <p class="text-muted mb-4">
        Lihat seluruh pengajuan surat yang pernah dibuat
    </p>
    <div class="row g-3 mb-4">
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
    @php
        use App\Enums\Status;
    @endphp
    <div class="mb-3 col-6 col-md-3">
        <label class="form-label"><strong>Tampilkan:</strong></label>
        <select id="statusPengajuan" name="status" class="form-select form-select-lg">
            <option value="" {{ request()->query('status') == '' ? 'selected' : '' }}>Semua Pengajuan Surat</option>
            <option value="{{ Status::WaitingForProcess->value }}"
                {{ request()->query('status') == Status::WaitingForProcess->value ? 'selected' : '' }}>
                {{ Status::WaitingForProcess->getLabel() }}</option>
            <option value="{{ Status::PartiallyProcessed->value }}"
                {{ request()->query('status') == Status::PartiallyProcessed->value ? 'selected' : '' }}>
                {{ Status::PartiallyProcessed->getLabel() }}</option>
            <option value="{{ Status::FullyProcessed->value }}"
                {{ request()->query('status') == Status::FullyProcessed->value ? 'selected' : '' }}>
                {{ Status::FullyProcessed->getLabel() }}</option>
            <option value="{{ Status::Processed->value }}"
                {{ request()->query('status') == Status::Processed->value ? 'selected' : '' }}>
                {{ Status::Processed->getLabel() }}</option>
            <option value="{{ Status::Rejected->value }}"
                {{ request()->query('status') == Status::Rejected->value ? 'selected' : '' }}>
                {{ Status::Rejected->getLabel() }}</option>
        </select>
    </div>
    @if (!count($submissions))
        <p><strong>Belum ada data.</strong> <a href="{{ route('pengajuan.ajukan-surat') }}"
                style="text-decoration:underline">Ajukan Surat Sekarang?</a></p>
    @endif
    @foreach ($submissions as $submission)
        <div class="surat-card" style="border-color: {{ Status::tryFrom($submission->status)?->getColor() }};">
            <div class="row align-items-center">
                <div class="col-md-3">
                    <h5 class="fw-bold">Pengajuan {{ $submission->type_label }}</h5>
                    <small class="text-muted">
                        <i class="bi bi-calendar-event"></i>
                        {{ $submission->created_at_formatted }}
                    </small>
                </div>
                <div class="col-md-6">
                    <span
                        class="badge" style="background: {{ Status::tryFrom($submission->status)?->getColor() }};">{{ $submission->status_label }}</span>
                    @if ($submission->status == Status::Rejected->value)
                        <p class="mt-2 mb-2">{{ Status::tryFrom($submission->status)?->getNotes() }}</p>
                        <div class="alert alert-danger py-2 mb-0">
                            <strong>Alasan Penolakan</strong><br>
                            {!! !blank($submission->notes) && $submission->notes != Status::tryFrom($submission->status)?->getNotes()
                                ? $submission->notes
                                : '-' !!}
                        </div>
                    @else
                        <p class="mt-2 mb-0">{!! $submission->notes ?: '-' !!}</p>
                    @endif
                </div>
                <div class="col-md-3 text-end">
                    <a href="{{ route('pengajuan.detail-surat', ['number' => $submission->number]) }}"
                        class="btn btn-outline-primary rounded-pill">
                        Lihat Detail
                    </a>
                </div>
            </div>
        </div>
    @endforeach
@endsection
@push('styles')
    <style>
        .summary-card {
            background: #fff;
            border-radius: 16px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, .05);
        }

        .summary-card i {
            font-size: 36px;
        }

        .total i {
            color: #f59e0b;
        }

        .proses i {
            color: #2563eb;
        }

        .selesai i {
            color: #16a34a;
        }

        .ditolak i {
            color: #ef4444;
        }

        .summary-card h3 {
            margin: 0;
            font-weight: 700;
        }

        .summary-card small {
            display: block;
            font-weight: 600;
        }

        .summary-card span {
            color: #6b7280;
            font-size: 13px;
        }

        .surat-card {
            background: #fff;
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 18px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, .05);
            border-left: 5px solid;
        }

        /* .border-proses {
            border-color: #2563eb;
        }

        .border-selesai {
            border-color: #16a34a;
        }

        .border-menunggu {
            border-color: #f59e0b;
        }

        .border-ditolak {
            border-color: #ef4444;
        } */

        /* .badge.badge-submission-proses {
            background-color: #2563eb !important;
            color: #fff !important;
        }

        .badge.badge-submission-selesai {
            background-color: #16a34a !important;
            color: #fff !important;
        }

        .badge.badge-submission-menunggu {
            background-color: #f59e0b !important;
            color: #fff !important;
        }

        .badge.badge-submission-ditolak {
            background-color: #ef4444 !important;
            color: #fff !important;
        } */

        .btn-outline-primary {
            border-radius: 30px;
            padding: 8px 20px;
        }
    </style>
@endpush
@push('scripts')
    <script>
        document.getElementById('statusPengajuan').addEventListener('change', function() {
            var url = new URL(window.location.href);
            url.searchParams.set('status', this.value);
            window.location.href = url.toString();
        });
    </script>
@endpush
