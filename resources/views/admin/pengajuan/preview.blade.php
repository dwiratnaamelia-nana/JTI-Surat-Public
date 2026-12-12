@extends('layouts.admin')

@section('title', 'Preview Surat')

@section('content')

<style>

    @media print{

        body{
            background:#fff !important;
        }

        .no-print{
            display:none !important;
        }

        .card-preview{
            box-shadow:none !important;
            border:none !important;
        }

    }

        .surat{
            width:190mm;
            min-height:270mm;
            margin:auto;
            background:#fff;
            padding:10mm 12mm;
            box-sizing:border-box;
            font-family:"Times New Roman", serif;
            font-size:11pt;
            line-height:1.25;
        }

        .kop td{

            vertical-align:middle;

        }

       .garis{
            border-top:3px solid black;
            margin-top:5px;
            margin-bottom:8px;
            width:100%;
        }

</style>

    <div class="py-4">

    <div class="d-flex justify-content-between align-items-center mb-4 no-print">

    <div>

        <h2 class="fw-bold">
            Preview Surat
        </h2>

        <p class="text-muted mb-0">
            Preview surat sebelum dicetak.
        </p>

    </div>

    <div class="no-print">

        <a href="{{ route('admin.pengajuan.diproses') }}"
           class="btn btn-secondary">

            <i class="bi bi-arrow-left"></i>

            Kembali

        </a>

        <button
            onclick="window.print()"
            class="btn btn-success">

            <i class="bi bi-printer-fill"></i>

            Cetak

        </button>

        <button
            class="btn btn-primary"
            data-bs-toggle="modal"
            data-bs-target="#modalDapatDiambil">

            <i class="bi bi-check-circle-fill"></i>

            Tandai Dapat Diambil

        </button>

    </div>

</div>


<div class="surat card-preview">

    <table class="kop" width="100%">

<tr>

<td width="15%">

<img src="{{ asset('img/logo-polije.png') }}"
    style="width:90px;">
</td>

<td align="center">
    <div style="font-size:13pt;font-weight:bold;">
        KEMENTERIAN PENDIDIKAN TINGGI, SAINS,
    </div>

<div style="font-size:13pt;font-weight:bold;">        DAN TEKNOLOGI
    </div>

    <div style="font-size:16pt;font-weight:bold;">
        POLITEKNIK NEGERI JEMBER
    </div>

    <div style="font-size:11pt">
        Jalan Mastrip Kotak Pos 164 Jember 68121 Telp. (0331) 333532-34
    </div>

    <div style="font-size:11pt">
    <b>Email :</b> politeknik@polije.ac.id
    &nbsp;
    <b>Website :</b> https://www.polije.ac.id
    </div>
</td>

   <td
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

</td>

</tr>

</table>

<div class="garis"></div>

<table width="100%">

<tr>
    <td width="15%">Nomor</td>
    <td width="3%">:</td>
    <td>
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;/PL17/PP/2026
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

<b>Permohonan Izin Survei</b>

</td>

</tr>

</table>

<br>

<p style="margin-bottom:15px;">
    KepadaYth.<br>
    Pimpinan PT. Aptikma Teknologi Indonesia<br>
    Jl. Raya Wonorejo No. 39, RT. 02/RW. 04, Arjowinangun,
    Kec. Kedungkandang, Kota Malang,<br>
    Jawa Timur 65132
</p>

<p style="margin-bottom:10px;">
    Dengan hormat,
</p>

<p style="text-align:justify; line-height:1.4; margin-bottom:15px;">
    Dalam rangka penyelenggaraan pendidikan vokasional di Politeknik Negeri Jember,
    maka mahasiswa wajib melaksanakan Magang/Praktek Kerja Lapangan (PKL) di
    perusahaan/industri/instansi/<i>strategic business unit</i> selama 1 (satu)
    semester sebagai salah satu syarat wajib kelulusan.
</p>

<p style="text-align:justify; line-height:1.4; margin-bottom:15px;">
    Sehubungan dengan hal tersebut, mohon perkenan untuk dapat mengijinkan
    mahasiswa kami dari Program Studi Sarjana Terapan-Teknik Informatika Jurusan
    Teknologi Informasi guna melaksanakan Magang di perusahaan yang Bapak/Ibu
    pimpin mulai tanggal 04 Agustus - 05 Desember 2025.
</p>

<p style="margin-bottom:8px;">
    Adapun nama mahasiswa tersebut adalah :
</p>

<table
    style="
    width:70%;
    margin-left:50px;
    border-collapse:collapse;
    font-size:12pt;
    margin-top:5px;
    margin-bottom:20px;
    ">

    <thead>
    <tr>

    <th style="
        border-top:1px solid #000;
        border-bottom:1px solid #000;
        border-left:1px solid #000;
        border-right:1px solid #000;
        padding:3px;
        width:15%;
        text-align:center;
        font-weight:normal;
        ">
        No.
    </th>

    <th style="
        border-top:1px solid #000;
        border-bottom:1px solid #000;
        border-right:1px solid #000;
        padding:3px;
        text-align:center;
        font-weight:normal;
        ">
        Nama Mahasiswa
    </th>

    <th style="
        border-top:1px solid #000;
        border-bottom:1px solid #000;
        border-right:1px solid #000;
        padding:3px;
        width:30%;
        text-align:center;
        font-weight:normal;
        ">
        NIM
    </th>

    </tr>
</thead>

<tbody>

    <tr>

        <td style="
            border-left:1px solid #000;
            border-right:1px solid #000;
            padding-top:12px;
            padding-bottom:6px;
            text-align:center;
            vertical-align:top;
            ">
        1.
        </td>

    <td style="
        border-right:1px solid #000;
        padding-top:12px;
        padding-bottom:6px;
        padding-left:12px;
        ">
        Dwi Ratna Amelia
    </td>

    <td style="
        border-right:1px solid #000;
        padding-top:12px;
        padding-bottom:6px;
        text-align:center;
        ">
        E41220092
        </td>

    </tr>

<tr>

        <td style="
            border-left:1px solid #000;
            border-right:1px solid #000;
            padding-top:8px;
            padding-bottom:12px;
            text-align:center;
            vertical-align:top;
            ">
            2.
        </td>

    <td style="
        border-right:1px solid #000;
        padding-top:8px;
        padding-bottom:12px;
        padding-left:12px;
        ">
        Alya Putri
    </td>

    <td style="
        border-right:1px solid #000;
        padding-top:8px;
        padding-bottom:12px;
        text-align:center;
        ">
        E41220093
    </td>

</tr>

        <td style="
            border-left:1px solid #000;
            border-right:1px solid #000;
            padding-top:8px;
            padding-bottom:12px;
            text-align:center;
            vertical-align:top;
            ">
            3.
        </td>

    <td style="
        border-right:1px solid #000;
        padding-top:8px;
        padding-bottom:12px;
        padding-left:12px;
        ">
        Aprilia Dwi
    </td>

    <td style="
        border-right:1px solid #000;
        padding-top:8px;
        padding-bottom:12px;
        text-align:center;
        ">
        E41220045
    </td>

</tr>
<tr>

    <td style="
        border-left:1px solid #000;
        border-right:1px solid #000;
        border-bottom:1px solid #000;
        height:15px;
        "></td>

    <td style="
        border-right:1px solid #000;
        border-bottom:1px solid #000;
    "></td>

    <td style="
        border-right:1px solid #000;
        border-bottom:1px solid #000;
    "></td>

    </tr>

</tbody>

</table>

<p style="text-align:justify; line-height:1.4; margin-bottom:15px;">
    Konfirmasi penerimaan kegiatan Magang/PKL dapat disampaikan pada Bpk.
    Choirul Huda, S.Kom., M.Kom. selaku Koordinator Bidang Magang Program Studi
    Sarjana Terapan-Teknik Informatika Jurusan Teknologi Informasi No.HP
    081217539834 dan E-mail tif@polije.ac.id.
</p>

<p style="text-align:justify; line-height:1.4;">
    Demikian surat permohonan ijin magang ini disampaikan, atas perhatian dan
    kerjasama yang baik diucapkan terima kasih.
</p>
{{-- =========================
        TANDA TANGAN
========================= --}}

<div style="width:280px; margin-left:auto; margin-top:45px;">

    <p style="margin-bottom:8px;">
        Jember, 20 Mei 2026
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

{{-- =========================
        LOGO BLU
========================= --}}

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

    <img
        src="{{ asset('img/logo-blu.png') }}"
        style="width:32px;height:auto;">

</div>

</div>

</div>

</div>

{{-- =========================
        MODAL
========================= --}}

<div
    class="modal fade"
    id="modalDapatDiambil"
    tabindex="-1"
    aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content rounded-4 border-0 shadow">

            <div class="modal-header border-0">

                <h5 class="fw-bold">

                    Konfirmasi

                </h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal">
                </button>

            </div>

            <div class="modal-body text-center py-4">

                <i
                    class="bi bi-check-circle-fill text-success"
                    style="font-size:60px;">
                </i>

                <h5 class="mt-3 fw-bold">

                    Surat Siap Diambil?

                </h5>

                <p class="text-muted">

                    Apakah Anda yakin surat ini telah selesai dibuat
                    dan siap diambil oleh mahasiswa?

                </p>

            </div>

            <div class="modal-footer border-0 justify-content-center">

                <button
                    type="button"
                    class="btn btn-secondary px-4"
                    data-bs-dismiss="modal">

                    Batal

                </button>

                <a
                    href="{{ route('admin.pengajuan.dapat-diambil') }}"
                    class="btn btn-success px-4">

                    Ya, Ubah Status

                </a>

            </div>

        </div>

    </div>

</div>

@endsection
