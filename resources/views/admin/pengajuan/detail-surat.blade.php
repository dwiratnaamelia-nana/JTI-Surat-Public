@php
    use App\Enums\SubmissionType;
    use App\Enums\Status;
    $subtitle = match ($submission->status) {
        Status::WaitingForProcess->value => 'Informasi lengkap pengajuan surat yang menunggu diproses oleh Admin.',
        Status::FullyProcessed->value
            => 'Informasi lengkap pengajuan surat yang sudah diproses oleh Admin dan siap diambil oleh Mahasiswa.',
        Status::Processed->value => Status::Processed->getNotes(),
        Status::Rejected->value => Status::Rejected->getNotes(),
        default => Status::tryFrom($submission->status)?->getNotes(),
    };
    $redirectRoute = match ($submission->status) {
        Status::WaitingForProcess->value => 'admin.pengajuan.menunggu',
        Status::FullyProcessed->value => 'admin.pengajuan.dapat-diambil',
        Status::Processed->value => 'admin.pengajuan.selesai',
        Status::Rejected->value => 'admin.pengajuan.ditolak',
        default => 'admin.pengajuan.menunggu',
    };
@endphp

@extends('layouts.admin')

@section('title', 'Pengajuan Surat ' . $submission->type_label)

@section('content')
    <div class="container-fluid py-4">
        {{-- Header --}}
        <div class="mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <div class="d-flex">
                    <div class="d-block">
                        <h3 class="fw-bold">Pengajuan {{ $submission->type_label }}</h3>
                        <p class="text-muted mb-0">
                            {!! $subtitle !!}
                        </p>
                    </div>
                </div>
                <div class="d-flex">
                    <span class="badge" style="background: {{ Status::tryFrom($submission->status)?->getColor() }};">
                        {{ $submission->status_label }}
                    </span>
                </div>
            </div>
        </div>
        @if (in_array($submission->status, [Status::Processed->value, Status::Rejected->value]))
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header text-white" style="background: {{ Status::tryFrom($submission->status)?->getColor() }};">
                    <h5><strong>Data Pengajuan</strong></h5>
                </div>
                <div class="card-body p-0">
                    <table class="table table-bordered mb-0">
                        <tr>
                            <th>Nama</th>
                            <td>{{ $submission->student->user->name }}</td>
                        </tr>
                        <tr>
                            <th>Program Studi</th>
                            <td>{{ $submission->student->studyProgram->name }}</td>
                        </tr>
                        <tr>
                            <th width="30%">NIM</th>
                            <td>{{ $submission->student->number }}</td>
                        </tr>
                        <tr>
                            <th>Nomor HP</th>
                            <td>{{ $submission->student->user->phone }}</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>{{ $submission->student->user->email }}</td>
                        </tr>
                        <tr>
                            <th>Jenis Surat</th>
                            <td>{{ $submission->type_label }}</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                <span class="badge"
                                    style="background: {{ Status::tryFrom($submission->status)?->getColor() }};">
                                    {{ $submission->status_label }}
                                </span>
                                @if ($submission->status == Status::Rejected->value)
                                    <div class="mt-2 alert alert-danger py-2 mb-0">
                                        <strong>Alasan Penolakan</strong><br>
                                        {!! !blank($submission->notes) && $submission->notes != Status::tryFrom($submission->status)?->getNotes()
                                            ? $submission->notes
                                            : '-' !!}
                                    </div>
                                @else
                                    <div class="mt-2 alert alert-success py-2 mb-0">
                                        <strong>Surat diambil pada: </strong>{{ $submission->updated_at_formatted }}
                                    </div>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        @else
            {{-- ========================= DATA MAHASISWA ========================== --}}
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header text-white" style="background: {{ Status::tryFrom($submission->status)?->getColor() }};">
                    <h5><strong>Data Mahasiswa</strong></h5>
                </div>
                <div class="card-body p-0">
                    <table class="table table-bordered mb-0">
                        <tr>
                            <th>Nama</th>
                            <td>{{ $submission->student->user->name }}</td>
                        </tr>
                        <tr>
                            <th>Program Studi</th>
                            <td>{{ $submission->student->studyProgram->name }}</td>
                        </tr>
                        <tr>
                            <th width="30%">NIM</th>
                            <td>{{ $submission->student->number }}</td>
                        </tr>
                        <tr>
                            <th>Nomor HP</th>
                            <td>{{ $submission->student->user->phone }}</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>{{ $submission->student->user->email }}</td>
                        </tr>
                    </table>
                </div>
            </div>
            {{-- ========================= DOSEN ========================== --}}
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header text-white" style="background: {{ Status::tryFrom($submission->status)?->getColor() }};">
                    <h5><strong>Data Dosen / Koordinator</strong></h5>
                </div>
                <div class="card-body p-0">
                    <table class="table table-bordered mb-0">
                        <tr>
                            <th width="30%">NIP/NIDN</th>
                            <td>{{ $submission->lecturer->number }}</td>
                        </tr>
                        <tr>
                            <th>Nama</th>
                            <td>{{ $submission->lecturer->name }}</td>
                        </tr>
                    </table>
                </div>
            </div>
            {{-- ========================= DATA SURAT ========================== --}}
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header text-white" style="background: {{ Status::tryFrom($submission->status)?->getColor() }};">
                    <h5><strong>Data Pengajuan</strong></h5>
                </div>
                <div class="card-body p-0">
                    <table class="table table-bordered mb-0">
                        <tr>
                            <th>Jenis Surat</th>
                            <td>{{ $submission->type_label }}</td>
                        </tr>
                        <tr>
                            <th width="30%">Tanggal Pengajuan</th>
                            <td>{{ $submission->created_at_formatted }}</td>
                        </tr>
                        @if (in_array($submission->type, $typesHasResearchTitle))
                            <tr>
                                <th>Judul Penelitian</th>
                                <td>{{ $submission->research_title }}</td>
                            </tr>
                        @endif
                        <tr>
                            <th>Kepada</th>
                            <td>{{ $submission->recipient_name ?: '-' }}</td>
                        </tr>
                        <tr>
                            <th>Nama Mitra</th>
                            <td>{{ $submission->partner_name }}</td>
                        </tr>
                        <tr>
                            <th>Kebutuhan (Pelaksanaan)</th>
                            <td>{{ $submission->placement_label }}</td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td>{!! $submission->address ?: '-' !!}</td>
                        </tr>
                        @if (in_array($submission->type, $typesHasDate))
                            <tr>
                                <th>Tanggal</th>
                                <td>{{ $submission->date_formatted }}</td>
                            </tr>
                        @endif
                        {{-- TODO: add $typesHasRangeDate --}}
                        @if ($submission->type == SubmissionType::Internship->value)
                            <tr>
                                <th>Tanggal Mulai</th>
                                <td>{{ $submission->start_date_formatted }}</td>
                            </tr>
                            <tr>
                                <th>Tanggal Selesai</th>
                                <td>{{ $submission->end_date_formatted }}</td>
                            </tr>
                        @endif
                        <tr>
                            <th>Deskripsi</th>
                            <td>{!! $submission->description ?: '-' !!}</td>
                        </tr>
                    </table>
                </div>
            </div>
            {{-- ========================= DATA ANGGOTA ========================== --}}
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header text-white" style="background: {{ Status::tryFrom($submission->status)?->getColor() }};">
                    <h5><strong>Data Anggota</strong></h5>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Program Studi</th>
                                <th>NIM</th>
                                <th>Email</th>
                                <th>No. HP</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($submission->members as $member)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $member->user->name }}</td>
                                    <td>{{ $member->studyProgram->name }}</td>
                                    <td>{{ $member->number }}</td>
                                    <td>{{ $member->user->email }}</td>
                                    <td>{{ $member->user->phone }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
        <div class="d-flex justify-content-between align-items-center">
            <div class="d-flex gap-2">
                <a href="{{ route($redirectRoute) }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i>
                    Kembali
                </a>
            </div>
            @if (in_array($submission->status, [Status::WaitingForProcess->value, Status::FullyProcessed->value]))
                <div class="d-flex gap-2">
                    @if ($submission->status == Status::WaitingForProcess->value)
                        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#modalReject">
                            <i class="bi bi-x-circle-fill"></i>
                            Tolak
                        </button>
                    @endif
                    @if ($submission->status == Status::WaitingForProcess->value)
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalProses">
                            <i class="bi bi-check-circle-fill"></i>
                            Proses Pengajuan
                        </button>
                    @endif
                    @if ($submission->status == Status::FullyProcessed->value)
                        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalAmbil">
                            <i class="bi bi-check-circle-fill"></i>
                            Tandai Sudah Diambil
                        </button>
                    @endif
                </div>
            @endif
        </div>
    </div>
    <!-- =========================== MODAL KONFIRMASI TOLAK =========================== -->
    <div class="modal fade" id="modalReject" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header border-0">
                    <h5 class="fw-bold">
                        Konfirmasi
                    </h5>
                    <button class="btn-close" data-bs-dismiss="modal">
                    </button>
                </div>
                <div class="modal-body text-center py-4">
                    <i class="bi bi-x-circle-fill text-danger" style="font-size:60px;"></i>
                    <h5 class="mt-3 fw-bold">
                        Tolak Pengajuan Surat?
                    </h5>
                    <p class="text-muted">
                        Apakah Anda ingin menolak pengajuan surat ini dan ingin mengubah status menjadi
                        <strong>Ditolak</strong>?
                    </p>
                </div>
                <div class="modal-footer border-0 justify-content-center">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button id="rejectConfirmButton" onclick="rejectPengajuan()" type="button" class="btn btn-danger">
                        Ya, Tolak
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- =========================== MODAL FORM ALASAN TOLAK =========================== -->
    <div class="modal fade" id="rejectReasonModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 id="rejectReasonModalFormTitle" class="modal-title">Tolak Pengajuan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="rejectReasonModalForm"
                    action="{{ route('admin.pengajuan.tolakPengajuanSurat', ['number' => $submission->number]) }}"
                    method="POST">
                    @csrf
                    <div class="modal-body">

                        @include('partials.messages')

                        <div class="mb-2">
                            <textarea name="notes" type="text" class="form-control" placeholder="Catatan alasan penolakan">
@if (!blank(old('notes')))
{!! old('notes') !!}
@endif
</textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-danger">
                            Tolak Pengajuan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- =========================== MODAL KONFIRMASI PROSES =========================== -->
    <div class="modal fade" id="modalProses" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header border-0">
                    <h5 class="fw-bold">
                        Konfirmasi
                    </h5>
                    <button class="btn-close" data-bs-dismiss="modal">
                    </button>
                </div>
                <form id="rejectConfirmForm"
                    action="{{ route('admin.pengajuan.prosesPengajuanSurat', ['number' => $submission->number]) }}"
                    method="POST">
                    @csrf
                    <div class="modal-body text-center py-4">
                        <i class="bi bi-check-circle-fill text-primary" style="font-size:60px;"></i>
                        <h5 class="mt-3 fw-bold">
                            Proses Pengajuan Surat?
                        </h5>
                        <p class="text-muted">
                            Apakah Anda ingin memproses pengajuan surat ini dan ingin mengubah status menjadi
                            <strong>Diproses</strong>?
                        </p>
                        @if ($submission->placement == 'internal')
                            <div class="mt-3 text-start">

                            <label class="form-label fw-semibold">
                                Tujuan Surat Internal
                            </label>

                            <select name="internal_destination" class="form-select">
                                <option value="">-- Pilih Tujuan --</option>
                                <option value="jurusan">Jurusan Teknologi Informasi</option>
                                <option value="tif">Program Studi Teknik Informatika</option>
                                <option value="tk">Program Studi Teknik Komputer</option>
                                <option value="mi">Program Studi Manajemen Informatika</option>
                                <option value="trk">Program Studi Teknologi Rekayasa Komputer</option>
                            </select>

                        </div>
                    @endif
                    </div>
                    <div class="modal-footer border-0 justify-content-center">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            Batal
                        </button>
                        <button type="submit" class="btn btn-primary">
                            Ya, Proses
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- =========================== MODAL KONFIRMASI DIAMBIL =========================== -->
    <div class="modal fade" id="modalAmbil" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header border-0">
                    <h5 class="fw-bold">
                        Konfirmasi
                    </h5>
                    <button class="btn-close" data-bs-dismiss="modal">
                    </button>
                </div>
                <form id="ambilConfirmForm"
                    action="{{ route('admin.pengajuan.ambilSurat', ['number' => $submission->number]) }}" method="POST">
                    @csrf
                    <div class="modal-body text-center py-4">
                        <i class="bi bi-check-circle-fill text-success" style="font-size:60px;"></i>
                        <h5 class="mt-3 fw-bold">
                            Apakah Surat Sudah Diambil?
                        </h5>
                        <p class="text-muted">
                            Apakah surat ini <strong>sudah diambil</strong> oleh mahasiswa?
                        </p>
                    </div>
                    <div class="modal-footer border-0 justify-content-center">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            Batal
                        </button>
                        <button type="submit" class="btn btn-success">
                            Ya, Selesaikan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function rejectPengajuan() {
            bootstrap.Modal.getInstance(document.getElementById('modalReject')).hide()
            new bootstrap.Modal(document.getElementById('rejectReasonModal')).show()
        }
    </script>
@endpush
