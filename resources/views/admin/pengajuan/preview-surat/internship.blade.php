@extends('layouts.admin')

@section('title', 'Preview Surat ' . $submission->type_label)

@section('content')
    <style>
        @media print {
            body {
                background: #fff !important;
            }

            .no-print {
                display: none !important;
            }

            .card-preview {
                box-shadow: none !important;
                border: none !important;
            }
        }

        .surat {
            width: 190mm;
            min-height: 270mm;
            margin: auto;
            background: #fff;
            padding: 10mm 12mm;
            box-sizing: border-box;
            font-family: "Times New Roman", serif;
            font-size: 11pt;
            line-height: 1.25;
        }

        .kop td {
            vertical-align: middle;
        }

        .garis {
            border-top: 3px solid black;
            margin-top: 5px;
            margin-bottom: 8px;
            width: 100%;
        }
    </style>
    <div class="container-fluid py-4">
        @php
            use App\Enums\SubmissionType;
            use App\Enums\Status;
        @endphp
        <div class="mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <div class="d-flex">
                    <div class="d-block">
                        <h3 class="fw-bold">Pengajuan {{ $submission->type_label }}</h3>
                        <p class="text-muted mb-0">
                            Preview pengajuan surat yang siap dicetak oleh Admin.
                        </p>
                    </div>
                </div>
                <div class="d-flex">
                    <span
                        class="badge" style="background: {{ Status::tryFrom($submission->status)?->getColor() }};">
                        {{ $submission->status_label }}
                    </span>
                </div>
            </div>
        </div>
        <div class="d-flex justify-content-between align-items-center mb-4 no-print">
            <div>
                <a href="{{ route('admin.pengajuan.diproses') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i>
                    Kembali
                </a>
            </div>
            <div class="no-print">
                <button onclick="cetak()" class="btn btn-primary">
                    <i class="bi bi-printer-fill"></i>
                    Cetak
                </button>
                <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalCetakAmbil">
                    <i class="bi bi-check-circle-fill"></i>
                    Tandai Dapat Diambil
                </button>
            </div>
        </div>
        <div id="previewSurat" class="surat card-preview">
            {{-- Kode Dokumen dihapus --}}
            
            <table class="kop" width="100%">
                <tr style="border-bottom: 3pt solid black;">
                    <td width="15%">
                        <img src="{{ asset('img/logo-polije.png') }}" style="width:90px;">
                    </td>
                    <td align="center" style="padding-bottom: 8px;">
                        <div style="font-size:12pt;font-weight:bold;">
                            KEMENTERIAN PENDIDIKAN TINGGI, SAINS,
                        </div>
                        <div style="font-size:12pt;font-weight:bold;"> DAN TEKNOLOGI
                        </div>
                        <div style="font-size:14pt;font-weight:bold;">
                            POLITEKNIK NEGERI JEMBER
                        </div>
                        <div style="font-size:10pt">
                            Jalan Mastrip Kotak Pos 164 Jember 68121 Telp. (0331) 333532-34
                        </div>
                        <div style="font-size:10pt">
                            <b>Email :</b> politeknik@polije.ac.id
                            &nbsp;
                            <b>Website :</b> https://www.polije.ac.id
                        </div>
                    </td>
                </tr>
            </table>
            {{-- <div class="garis"></div> --}}
           @php
            $kodeSurat = 'PL17';

            if ($submission->placement == 'internal') {
                switch ($submission->internal_destination) {
                    case 'jurusan':
                        $kodeSurat = 'PL17.3.5';
                        break;

                    case 'mi':
                        $kodeSurat = 'PL17.3.5.1';
                        break;

                    case 'tk':
                        $kodeSurat = 'PL17.3.5.2';
                        break;

                    case 'tif':
                        $kodeSurat = 'PL17.3.5.3';
                        break;

                    case 'trk':
                        $kodeSurat = 'PL17.3.5.6';
                        break;
                }
            }

            $kodeJenisSurat = match ($submission->type) {
                SubmissionType::Internship->value => 'PP.01.10',
                SubmissionType::ResearchObservasion->value => 'DV.01.10',
                SubmissionType::FinalProject->value => 'DV.01.10',
                SubmissionType::SubjectEnrollment->value => 'DV.01.10',
                default => 'DV.01.10',
            };
        @endphp
            <table width="100%">
                <tr>
                    <td width="15%" style="padding-top: 8px;">Nomor</td>
                    <td width="3%">:</td>
                    <td style="padding-left: 120px;">
                        /DST/{{ $kodeSurat }}/{{ $kodeJenisSurat }}/{{ date('Y') }}
                    </td>
                </tr>
                <tr>
                    <td>
                        Lampiran
                    </td>
                    <td>
                        :
                    </td>
                    <td>
                        -
                    </td>
                </tr>
                <tr>
                    <td>
                        Perihal
                    </td>
                    <td>
                        :
                    </td>
                    <td>
                        <b>Permohonan izin {{ $submission->type_label }}</b>
                    </td>
                </tr>
            </table>
            <br>
            <p style="margin-bottom:10px;">
                Kepada Yth.<br>
                {{ $submission->recipient_name }}<br>
                {!! $submission->address !!}
            </p>
            <p style="margin-bottom:8px;">
                Dengan hormat,
            </p>
            <p style="text-align:justify; line-height:1.4; margin-bottom:15px;">
                Dalam rangka penyelenggaraan pendidikan di Politeknik Negeri Jember yang berorientasi pada
                pendidikan vokasional, mahasiswa Politeknik Negeri Jember wajib melaksanakan {{ $submission->type_label }}
                di perusahaan/industri/<i>strategic business unit</i> lainnya selama 1 semester dengan bobot 20 SKS pada
                semester akhir
                sebagai salah satu syarat wajib kelulusan.
            </p>
            <p style="text-align:justify; line-height:1.4; margin-bottom:15px;">
                Sehubungan dengan hal tersebut, mohon Bapak/Ibu berkenan mengizinkan beberapa mahasiswa kami
                dari Program Studi {{ $submission->student->studyProgram->name }} melakukan kegiatan
                {{ $submission->type_label }}
                guna melaksanakan kegiatan tersebut di perusahaan/instansi yang Bapak/Ibu pimpin dari tanggal
                <strong>{{ $submission->date_formatted ?: $submission->start_date_formatted }}
                    {{ !blank($submission->end_date_formatted) ? ' s.d. ' . $submission->end_date_formatted : '' }}</strong>
                dengan materi yang akan dipelajari sesuai disiplin ilmu diperoleh (sesuai dengan <i>Curriculum Vitae</i>).
            </p>
            <p style="margin-bottom:8px;">
                Adapun nama mahasiswa yang dimaksud adalah:
            </p>
            <table
                style="margin-bottom:25px; width:100%; border-collapse: collapse; font-family: Arial, sans-serif; font-size: 14px; border: 1pt solid #eee;">
                <thead>
                    <tr style="background-color: #f2f2f2;">
                        <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">No.</th>
                        <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Nama Mahasiswa</th>
                        <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">NIM</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($submission->members as $member)
                        <tr style="background-color: {{ $loop->even ? '#f9f9f9' : '#ffffff' }};">
                            <td style="border: 1px solid #ddd; padding: 8px;">{{ $loop->iteration }}.</td>
                            <td style="border: 1px solid #ddd; padding: 8px;">{{ $member->user->name }}</td>
                            <td style="border: 1px solid #ddd; padding: 8px;">{{ $member->number }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <p style="text-align:justify; line-height:1.4; margin-bottom:10px;">
                Konfirmasi kesediaan Bapak/Ibu untuk menerima izin kegiatan {{ $submission->type_label }} mahasiswa kami
                dapat disampaikan pada
                {{ $submission->lecturer->name }} selaku Koordinator Magang Program Studi
                {{ $submission->student->studyProgram->name }} Politeknik Negeri Jember
                melalui nomor telepon {{ $submission->lecturer->phone }} dan email {{ $submission->lecturer->email }}.
            </p>
            <p style="text-align:justify; line-height:1.4;">
                Demikian atas kebijakan dan kerjasama yang baik dari Bapak/Ibu dalam turut serta menunjang peningkatan
                keterampilan anak didik kami, diucapkan terima kasih.
            </p>
            {{-- ========================= TANDA TANGAN ========================= --}}
            <div style="width:280px; margin-left:auto; margin-top:25px;">
                @php
                    use Carbon\Carbon;
                @endphp
                <p style="margin-bottom:60px;">
                    A.n. Direktur,
                    <br />
                    Wakil Direktur Bidang Akademik dan Perencanaan,
                </p>
                <strong>
                    Ir. Surateno, S.Kom., M.Kom
                </strong>
                <br>
                NIP. 19790703 200312 1 001
            </div>
            {{-- ========================= LOGO BLU ========================= --}}
            <div
                style="
            display:flex;
            justify-content:flex-end;
            align-items:flex-end;
            gap:8px;
            margin-top:55px;
            ">
                <span
                    style="
                font-family:'Brush Script MT', cursive;
                font-size:14px;
                font-style:italic;
                ">
                    Smart, Innovative, Professional
                </span>
                <img src="{{ asset('img/logo-blu.png') }}" style="width:32px;height:auto;">
            </div>
        </div>
    </div>
    </div>
    {{-- ========================= MODAL ========================= --}}
    <div class="modal fade" id="modalCetakAmbil" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header border-0">
                    <h5 class="fw-bold">
                        Konfirmasi
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal">
                    </button>
                </div>
                <form action="{{ route('admin.pengajuan.printSurat', ['number' => $submission->number]) }}" method="POST">
                    @csrf
                    <div class="modal-body text-center py-4">
                        <i class="bi bi-check-circle-fill text-success" style="font-size:60px;">
                        </i>
                        <h5 class="mt-3 fw-bold">
                            Surat Siap Diambil?
                        </h5>
                        <p class="text-muted">
                            Apakah Anda yakin surat ini telah selesai dicetak dan siap diambil oleh mahasiswa?
                        </p>
                    </div>
                    <div class="modal-footer border-0 justify-content-center">
                        <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">
                            Batal
                        </button>
                        <button type="submit" class="btn btn-success px-4">
                            Ya, Ubah Status
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function cetak() {
            const content = document.getElementById('previewSurat').innerHTML
            const original = document.body.innerHTML
            document.body.innerHTML = content
            window.print()
            document.body.innerHTML = original
            window.location.reload()
        }
    </script>
@endpush
