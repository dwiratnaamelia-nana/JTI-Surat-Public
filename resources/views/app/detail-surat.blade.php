@php
    use App\Enums\SubmissionType;
    use App\Enums\Status;
    $subtitle = match ($submission->status) {
        Status::WaitingForProcess->value => 'Pengajuan Surat ' . $submission->type_label . ' menunggu diproses oleh Admin.',
        Status::FullyProcessed->value => 'Pengajuan Surat ' . $submission->type_label . ' sudah diproses oleh Admin dan siap diambil oleh Mahasiswa.',
        Status::Processed->value => Status::Processed->getNotes(),
        Status::Rejected->value => Status::Rejected->getNotes(),
        default => Status::tryFrom($submission->status)?->getNotes(),
    };
@endphp
@extends('layouts.app')
@section('title','Pengajuan Surat ' . $submission->type_label)

@section('content')

<div class="surat-card d-flex justify-content-between align-items-center mb-4" style="border-color: {{ Status::tryFrom($submission->status)?->getColor() }};">

<div>
    <a href="{{ route('surat-saya') }}"
       class="btn btn-light border mb-3">
        <i class="bi bi-arrow-left"></i>
        Kembali
    </a>

    <h2 class="fw-bold mb-1">
        Pengajuan {{ $submission->type_label }}
    </h2>

    {{-- <div class="text-secondary">
        Detail informasi pengajuan surat {{ $submission->type_label }}
    </div> --}}
    @if ($submission->status == Status::Rejected->value)
        <p class="mt-2 mb-2">{{ Status::tryFrom($submission->status)?->getNotes() }}</p>
        <div class="alert alert-danger py-2 mb-0">
            <strong>Alasan Penolakan:</strong><br>
            {!! !blank($submission->notes) && $submission->notes != Status::tryFrom($submission->status)?->getNotes() ? $submission->notes : '-' !!}
        </div>
    @else
        <p class="mt-2 mb-0">{!! $submission->notes ?: '-' !!}</p>
    @endif
</div>

{{-- <span class="badge status-badge"> --}}
<span class="badge" style="background: {{ Status::tryFrom($submission->status)?->getColor() }};">
    {{ $submission->status_label }}
</span>

</div>

<!-- Detail Pengajuan -->

<div class="card-soft p-4 mb-4">

<h5 class="section-title">
    <i class="bi bi-file-earmark-text me-2"></i>
    Detail Surat
</h5>

<div class="row g-4">

    <div class="col-md-6">
        <div class="field-label">Tanggal Pengajuan</div>
        <div class="field-value">{{ $submission->created_at_formatted }}</div>
    </div>

    <div class="col-md-6">
        <div class="field-label">Nama Dosen</div>
        <div class="field-value">
            {{ $submission->lecturer->name }}
        </div>
    </div>

    @if (in_array($submission->type, $typesHasResearchTitle))
        <div class="col-md-6">
            <div class="field-label">Judul Penelitian</div>
            <div class="field-value">{{ $submission->research_title }}</div>
        </div>
    @endif

    <div class="col-md-6">
        <div class="field-label">Kepada</div>
        <div class="field-value">
            {{ $submission->recipient_name ?: '-' }}
        </div>
    </div>

    <div class="col-md-6">
        <div class="field-label">Nama Mitra</div>
        <div class="field-value">
            {{ $submission->partner_name }}
        </div>
    </div>

    <div class="col-md-6">
        <div class="field-label">Kebutuhan</div>
        <div class="field-value">{{ $submission->placement_label }}</div>
    </div>

    <div class="col-12">
        <div class="field-label">Alamat</div>
        <div class="field-value">
            {!! $submission->address ?: '-' !!}
        </div>
    </div>

    @if (in_array($submission->type, $typesHasDate))
        <div class="col-md-6">
            <div class="field-label">Tanggal</div>
            <div class="field-value">
                {{ $submission->date_formatted }}
            </div>
        </div>
    @endif

    @if ($submission->type == SubmissionType::Internship->value)
        <div class="col-md-6">
            <div class="field-label">Tanggal Mulai</div>
            <div class="field-value">
                {{ $submission->start_date_formatted }}
            </div>
        </div>

        <div class="col-md-6">
            <div class="field-label">Tanggal Selesai</div>
            <div class="field-value">
                {{ $submission->end_date_formatted }}
            </div>
        </div>
    @endif

    <div class="col-12">
        <div class="field-label">Keterangan</div>
        <div class="field-value">
            {!! $submission->description ?: '-' !!}
        </div>
    </div>

</div>

</div>

<!-- Anggota Kelompok -->

<div class="card-soft p-4 mb-4">

<h5 class="section-title">
    <i class="bi bi-people-fill me-2"></i>
    Data Pengaju
</h5>

<div class="table-responsive">

    <table class="table align-middle">

        <thead>
            <tr>
                <th>No</th>
                <th>Program Studi</th>
                <th>NIM</th>
                <th>Nama</th>
                <th>Email</th>
                <th>No. HP</th>
            </tr>
        </thead>

        <tbody>
            @foreach($submission->members as $member)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $member->studyProgram->name }}</td>
                <td>{{ $member->number }}</td>
                <td>{{ $member->user->name }}</td>
                <td>{{ $member->user->email }}</td>
                <td>{{ $member->user->phone }}</td>
            </tr>
            @endforeach
        </tbody>

    </table>

</div>

</div>

<!-- Informasi -->

<div class="card-soft p-4">

<div class="d-flex align-items-center gap-3">

    <div class="info-icon">
        <i class="bi bi-info-circle-fill"></i>
    </div>

    <div>

        <div class="fw-bold mb-1">
            Informasi Pengajuan
        </div>

        <div class="text-secondary">
            {!! $subtitle !!}
        </div>

    </div>

</div>

</div>

@endsection

@push('styles')

<style>

.section-title{
    color:#132b90;
    font-weight:700;
    margin-bottom:24px;
}

.field-label{
    color:#6c757d;
    font-size:14px;
    margin-bottom:4px;
}

.field-value{
    font-size:16px;
    font-weight:600;
    color:#212529;
}

.status-badge{
    background:#fff3cd;
    color:#856404;
    padding:10px 18px;
    border-radius:12px;
    font-size:14px;
    font-weight:600;
}

.surat-card{
    background:#fff;
    border-radius:16px;
    padding:24px;
    margin-bottom:18px;
    box-shadow:0 3px 12px rgba(0,0,0,.05);
    border-left:5px solid;
}

.border-proses{
    border-color:#2563eb;
}

.border-selesai{
    border-color:#16a34a;
}

.border-menunggu{
    border-color:#f59e0b;
}

.border-ditolak{
    border-color:#ef4444;
}

.badge.badge-submission-proses{
    background-color: #2563eb !important;
    color: #fff !important;
}

.badge.badge-submission-selesai{
    background-color: #16a34a !important;
    color: #fff !important;
}

.badge.badge-submission-menunggu{
    background-color: #f59e0b !important;
    color: #fff !important;
}

.badge.badge-submission-ditolak{
    background-color: #ef4444 !important;
    color: #fff !important;
}

.info-icon{
    width:56px;
    height:56px;
    border-radius:16px;
    background:#eaf0ff;
    color:#132b90;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:24px;
}

.card-soft{
    background:#fff;
    border-radius:20px;
    box-shadow:0 4px 20px rgba(0,0,0,.05);
}

.table th{
    color:#132b90;
    font-weight:700;
}

.table td{
    vertical-align:middle;
}

</style>

@endpush
