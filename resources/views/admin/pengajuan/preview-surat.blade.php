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
            use App\Enums\Status;
        @endphp
        {{-- Header --}}
        <div class="mb-4">
            📄<strong>#{{ $submission->number }}</strong>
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
            <table class="kop" width="100%">
                <tr>
                    <td width="15%">
                        <img src="{{ asset('img/logo-polije.png') }}" style="width:85px;">
                    </td>
                    <td align="center">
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
                    {{-- <td
                        style="
               width:110px;
               vertical-align:top;
               text-align:left;
               font-size:9pt;
               ">
                        Dokumen Kode
                        <br>
                        FR-AUK-015
                        <br><br>
                        Revisi
                        <br>
                        0
                    </td> --}}
                </tr>
            </table>
            <div class="garis"></div>
            <table width="100%">
                <tr>
                    <td width="15%">Nomor</td>
                    <td width="3%">:</td>
                    {{-- <td>
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;/PL17/PP/2026
                    </td> --}}
                    <td>
                        {{ $submission->number }}/PL17/PP/{{ date('Y') }}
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
                        <b>Permohonan {{ $submission->type_label }}</b>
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
                Dalam rangka penyelenggaraan pendidikan vokasional di Politeknik Negeri Jember,
                maka mahasiswa wajib melaksanakan {{ $submission->type_label }} di
                {{ $submission->partner_name }} Pada
                <strong>{{ $submission->date_formatted ?: $submission->start_date_formatted }}
                    {{ !blank($submission->end_date_formatted) ? ' s.d. ' . $submission->end_date_formatted : '' }}</strong>
                sebagai salah satu syarat wajib kelulusan.
            </p>
            <p style="text-align:justify; line-height:1.4; margin-bottom:8px;">
                Sehubungan dengan hal tersebut, mohon perkenan untuk dapat mengijinkan
                mahasiswa kami dari Program Studi Sarjana Terapan-Teknik Informatika Jurusan
                Teknologi Informasi guna melaksanakan kegiatan tersebut di {{ $submission->partner_name }}.
            </p>
            <p style="margin-bottom:8px;">
                Adapun nama mahasiswa tersebut adalah :
            </p>
            <table
                style="margin-bottom:25px; width:100%; border-collapse: collapse; font-family: Arial, sans-serif; font-size: 14px;">
                <thead>
                    <tr style="background-color: #f2f2f2;">
                        <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">No</th>
                        <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Nama</th>
                        <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Program Studi</th>
                        <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">NIM</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($submission->members as $member)
                        <tr style="background-color: {{ $loop->even ? '#f9f9f9' : '#ffffff' }};">
                            <td style="border: 1px solid #ddd; padding: 8px;">{{ $loop->iteration }}.</td>
                            <td style="border: 1px solid #ddd; padding: 8px;">{{ $member->user->name }}</td>
                            <td style="border: 1px solid #ddd; padding: 8px;">{{ $member->studyProgram->name }}</td>
                            <td style="border: 1px solid #ddd; padding: 8px;">{{ $member->number }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <p style="text-align:justify; line-height:1.4; margin-bottom:10px;">
                Konfirmasi penerimaan kegiatan {{ $submission->type_label }} dapat disampaikan pada
                {{ $submission->lecturer->name }} selaku Koordinator atau dapat menghubungi ke No.HP
                081217539834 dan E-mail tif@polije.ac.id.
            </p>
            <p style="text-align:justify; line-height:1.4;">
                Demikian surat permohonan ini disampaikan, atas perhatian dan
                kerjasama yang baik diucapkan terima kasih.
            </p>
            {{-- ========================= TANDA TANGAN ========================= --}}
            <div style="width:280px; margin-left:auto; margin-top:25px;">
                @php
                    use Carbon\Carbon;
                @endphp
                <p style="margin-bottom:8px;">
                    Jember, {{ Carbon::now()->setTimezone('Asia/Jakarta')->locale('id')->isoFormat('D MMMM YYYY') }}
                </p>
                <p style="margin-bottom:60px;">
                    Ketua Jurusan Teknologi Informasi,
                </p>
                <strong>
                    Ir. Hendra Yufit Riskiawan, S.Kom., M.Cs
                </strong>
                <br>
                NIP. 19830203 200604 1 003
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
