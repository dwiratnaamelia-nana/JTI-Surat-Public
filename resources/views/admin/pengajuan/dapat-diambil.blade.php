@extends('layouts.admin')

@section('title', 'Surat Dapat Diambil')

@section('content')
    <div class="container-fluid py-4">
        {{-- HEADER --}}
        <div class="mb-4">
            <h2 class="fw-bold mb-1">
                Surat Dapat Diambil
            </h2>
            <p class="text-muted mb-0">
                Daftar surat yang sudah selesai diproses dan siap diambil mahasiswa.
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
                            placeholder="jenis surat / nama mahasiswa / nama mitra / nama dosen/koordinator ">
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
                    <thead class="table-success" style="--bs-table-color: #fff; --bs-table-bg: {{ Status::FullyProcessed->getColor() }};">
                        <tr>
                            <th>Jenis Surat</th>
                            <th>Tgl. Pengajuan</th>
                            <th>Nama</th>
                            <th>Nama Mitra</th>
                            <th>Dosen/Koordinator</th>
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
                                        style="max-width: 150px;">{{ $submission->partner_name }}</small></td>
                                <td><small class="d-inline-block text-truncate"
                                        style="max-width: 150px;">{{ $submission->lecturer_name }}</small></td>
                                <td>
                                    <a href="{{ route('admin.pengajuan.detailPengajuanSurat', ['number' => $submission->number]) }}"
                                        class="btn btn-sm btn-light border rounded-3" style="background: #d1e7dd;">
                                        <i class="bi bi-eye"></i>
                                        Lihat Detail
                                    </a>
                                    <button class="btn btn-success btn-sm" data-bs-toggle="modal"
                                        data-number="{{ $submission->number }}" data-bs-target="#modalAmbil">
                                        <i class="bi bi-check-circle-fill"></i>
                                    </button>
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

    <!-- Modal Konfirmasi Surat Selesai -->
    <div class="modal fade" id="modalAmbil" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header border-0">
                    <h5 class="fw-bold">
                        Konfirmasi
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal">
                    </button>
                </div>
                <form id="modalAmbilForm" method="POST">
                    @csrf
                    <div class="modal-body text-center py-4">
                        <i class="bi bi-check-circle-fill text-success" style="font-size:60px;">
                        </i>
                        <h5 class="mt-3 fw-bold">
                            Apakah Surat Sudah Diambil?
                        </h5>
                        <p class="text-muted">
                            Apakah surat ini <strong>sudah diambil</strong> oleh mahasiswa?
                        </p>
                    </div>
                    <div class="modal-footer border-0 justify-content-center">
                        <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">
                            Batal
                        </button>
                        <button type="submit" class="btn btn-success px-4">
                            Ya, Selesaikan
                        </button>
                    </div>
                </form>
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
    <script>
        const formModal = document.getElementById('modalAmbil')
        formModal.addEventListener('show.bs.modal', e => {
            const btn = e.relatedTarget
            const form = document.getElementById('modalAmbilForm')
            const number = btn?.dataset.number

            if (number) {
                // Selesaikan data
                form.action = `/admin/pengajuan/surat/${number}/finish`
            }
        })
    </script>
@endpush
