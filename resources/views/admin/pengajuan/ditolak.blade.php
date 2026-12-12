@extends('layouts.admin')

@section('title', 'Surat Ditolak')

@section('content')
    <div class="container-fluid py-4">
        {{-- HEADER --}}
        <div class="mb-4">
            <h2 class="fw-bold mb-1">
                Surat Ditolak
            </h2>
            <p class="text-muted mb-0">
                Daftar pengajuan surat yang ditolak oleh admin.
            </p>
        </div>

        @include('partials.messages')

        {{-- SEARCH --}}
        @php
            $search = request()->query('search');
            $perPage = request()->query('per_page', 15);
        @endphp
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body">
                <form method="GET" action="{{ request()->url() }}">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" class="form-control border-start-0" name="search" value="{{ $search }}"
                            placeholder="jenis surat / nama mahasiswa / nama dosen/koordinator ">
                    </div>
                </form>
            </div>
        </div>
        @php
            use App\Enums\Status;
        @endphp
        {{-- TABLE --}}
        <div class="card border-0 shadow rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-danger" style="--bs-table-color: #fff; --bs-table-bg: {{ Status::Rejected->getColor() }};">
                        <tr>
                            <th>Jenis Surat</th>
                            <th>Tgl. Pengajuan</th>
                            <th>Nama</th>
                            <th>Dosen/Koordinator</th>
                            <th>Alasan Penolakan</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($submissions as $submission)
                            <tr>
                                <td><small>{{ $submission->type_label }}</small></td>
                                <td><small>{{ $submission->created_at_formatted }}</small></td>
                                <td>
                                    <span class="d-block">{{ $submission->student_user_name }}</span>
                                    <div class="profile-badge my-1">{{ $submission->study_program_name }}</div>
                                </td>
                                <td><small class="d-inline-block text-truncate"
                                        style="max-width: 150px;">{{ $submission->lecturer_name }}</small></td>
                                <td><small class="d-inline-block text-truncate" style="max-width: 200px;">
                                        {!! !blank($submission->notes) && $submission->notes != Status::tryFrom($submission->status)?->getNotes()
                                            ? $submission->notes
                                            : '-' !!}
                                    </small></td>
                                <td>
                                    <a href="{{ route('admin.pengajuan.detailPengajuanSurat', ['number' => $submission->number]) }}"
                                        class="btn btn-sm btn-light border rounded-3" style="background: #f8d7da;">
                                        <i class="bi bi-eye"></i>
                                        Lihat Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white">
                <div class="d-flex justify-content-between align-items-center">
                    <small class="text-muted">
                        Menampilkan {{ count($submissions) }} pengajuan
                    </small>
                    <nav aria-label="Page navigation">
                        <ul class="pagination">
                            {{-- Previous --}}
                            <li class="page-item mx-1 {{ $submissions->onFirstPage() ? 'disabled' : '' }}">
                                <a class="page-link"
                                    href="{{ $submissions->previousPageUrl() }}&search={{ $search }}&per_page={{ $perPage }}">Previous</a>
                            </li>
                            {{-- Page numbers --}}
                            @for ($i = 1; $i <= $submissions->lastPage(); $i++)
                                <li class="page-item mx-1 {{ $submissions->currentPage() == $i ? 'active' : '' }}">
                                    <a class="page-link"
                                        href="{{ $submissions->currentPage() == $i ? '#' : $submissions->url($i) }}&search={{ $search }}&per_page={{ $perPage }}">{{ $i }}</a>
                                </li>
                            @endfor
                            {{-- Next --}}
                            <li class="page-item mx-1 {{ !$submissions->hasMorePages() ? 'disabled' : '' }}">
                                <a class="page-link"
                                    href="{{ $submissions->nextPageUrl() }}&search={{ $search }}&per_page={{ $perPage }}">Next</a>
                            </li>
                        </ul>
                    </nav>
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
