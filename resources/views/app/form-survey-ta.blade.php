@extends('layouts.app')
@section('title','Form Survey Tugas Akhir')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-2">
    <h3 class="fw-bold mb-0">Survey Tugas Akhir</h3>
    <div class="fs-5">Hallo, <span class="fw-semibold">Dwi</span></div>
</div>

<hr>

<p class="text-muted mb-4">Lengkapi data pengajuan surat survey tugas akhir sesuai kebutuhan.</p>

<form id="formSurveyTA">
<div class="card card-soft p-4">

    <div id="successAlert" class="success-box d-none">
        <h5 class="fw-bold mb-2">Berhasil!</h5>
        <div>Data berhasil diajukan.</div>
    </div>

    <div class="row mb-3 align-items-center">
        <label class="col-md-3 fw-semibold">Nama Koordinator</label>
        <div class="col-md-9">
            <input type="text" class="form-control" value="Dia Bitari Mei Yuana, S.ST., M.Tr.Kom.">
        </div>
    </div>

    <div class="row mb-3 align-items-center">
        <label class="col-md-3 fw-semibold">Judul Penelitian</label>
        <div class="col-md-9">
            <input type="text" class="form-control" placeholder="Judul Penelitian">
        </div>
    </div>

    <div class="row mb-3 align-items-center">
        <label class="col-md-3 fw-semibold">Kepada</label>
        <div class="col-md-9">
            <input type="text" class="form-control" placeholder="Nama Orang yang Dituju (kosongi jika tidak perlu)">
        </div>
    </div>

    <div class="row mb-3 align-items-center">
        <label class="col-md-3 fw-semibold">Nama Mitra</label>
        <div class="col-md-9">
            <input type="text" class="form-control" placeholder="Nama Instansi / Perusahaan">
        </div>
    </div>

    <div class="row mb-3">
        <label class="col-md-3 fw-semibold">Alamat</label>
        <div class="col-md-9">
            <textarea class="form-control" placeholder="Alamat Instansi / Perusahaan"></textarea>
        </div>
    </div>

    <div class="row mb-3 align-items-center">
        <label class="col-md-3 fw-semibold">Tanggal</label>
        <div class="col-md-9">
            <input type="date" class="form-control">
        </div>
    </div>

    <div class="row mb-3 align-items-center">
        <label class="col-md-3 fw-semibold">Kebutuhan</label>
        <div class="col-md-9">
            <select class="form-select">
                <option selected>Eksternal (Dilaksanakan di luar kampus)</option>
                <option>Internal (Dilaksanakan di dalam kampus)</option>
            </select>
        </div>
    </div>

    <div class="row mb-4">
        <label class="col-md-3 fw-semibold">Keterangan</label>
        <div class="col-md-9">
            <textarea class="form-control" placeholder="Tambahkan keterangan untuk surat anda jika perlu"></textarea>
        </div>
    </div>

    <div class="section-divider"></div>

    <h5 class="fw-bold text-center text-jti mb-4">Data Anggota Kelompok</h5>

    <div id="anggota-container">
        <div class="member-box mb-4">
            <div class="fw-bold text-jti mb-3">Anggota ke-1</div>

            <div class="row mb-3 align-items-center">
                <label class="col-md-3 fw-semibold">NIM</label>
                <div class="col-md-9">
                    <input type="text" class="form-control" placeholder="E41220092">
                </div>
            </div>

            <div class="row mb-3 align-items-center">
                <label class="col-md-3 fw-semibold">Nama</label>
                <div class="col-md-9">
                    <input type="text" class="form-control" placeholder="Dwi Ratna Amelia">
                </div>
            </div>

            <div class="row mb-3 align-items-center">
                <label class="col-md-3 fw-semibold">Prodi</label>
                <div class="col-md-9">
                    <input type="text" class="form-control" placeholder="Teknik Informatika">
                </div>
            </div>

            <div class="row mb-3 align-items-center">
                <label class="col-md-3 fw-semibold">No Telp.</label>
                <div class="col-md-9">
                    <input type="text" class="form-control" placeholder="6285730440944">
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between flex-wrap gap-2 mt-4">
        <div>
            <button type="button" onclick="tambahAnggota()" class="btn btn-primary">
                Tambah Anggota
            </button>

            <button type="button" onclick="resetFormSurveyTA()" class="btn btn-secondary">
                Reset Form
            </button>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('pengajuan.ajukan-surat') }}" class="btn btn-secondary">
                Batal
            </a>

            <button type="button" onclick="openConfirmModal()" class="btn btn-jti">
                Ajukan Surat
            </button>
        </div>
    </div>

</div>
</form>

<div id="confirmOverlay" class="confirm-overlay d-none">
    <div class="confirm-box">
        <h4 class="fw-bold mb-4">Konfirmasi Pengajuan</h4>
        <p class="mb-4">Apakah Anda yakin ingin mengajukan surat ini?</p>

        <div class="d-flex justify-content-center gap-3">
            <button type="button" onclick="submitSurveyTA()" class="btn btn-jti px-4">
                Ajukan
            </button>

            <button type="button" onclick="closeConfirmModal()" class="btn btn-secondary px-4">
                Tidak
            </button>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
    .form-control,
    .form-select{
        height:46px;
        border-radius:8px;
    }

    textarea.form-control{
        height:auto;
        min-height:86px;
    }

    .text-jti{
        color:#0a1f6f;
    }

    .section-divider{
        height:1px;
        background:#e4e7f2;
        margin:10px 0 24px;
    }

    .member-box{
        background:#f8f9ff;
        border:1px solid #e6e9f5;
        border-radius:14px;
        padding:18px;
    }

    .btn-jti{
        background:#0a1f6f;
        color:#fff !important;
        border:none;
        padding:10px 26px;
        border-radius:8px;
        font-weight:500;
        display:inline-block;
    }

    .btn-jti:hover{
        background:#132b90;
        color:#fff !important;
    }

    .confirm-overlay{
        position:fixed;
        inset:0;
        background:rgba(0,0,0,.45);
        display:flex;
        align-items:center;
        justify-content:center;
        z-index:9999;
    }

    .confirm-box{
        background:#fff;
        width:min(520px, 90%);
        border-radius:16px;
        padding:34px 28px;
        text-align:center;
        box-shadow:0 18px 40px rgba(0,0,0,.2);
    }

    .success-box{
        border-left:6px solid #21c46b;
        background:#fff;
        border-radius:14px;
        padding:24px 28px;
        margin-bottom:24px;
        box-shadow:0 8px 22px rgba(0,0,0,.08);
    }
</style>
@endpush

@push('scripts')
<script>
    let nomorAnggota = 1;

    function templateAnggota(nomor){
        return `
            <div class="member-box mb-4">
                <div class="fw-bold text-jti mb-3">Anggota ke-${nomor}</div>

                <div class="row mb-3 align-items-center">
                    <label class="col-md-3 fw-semibold">NIM</label>
                    <div class="col-md-9">
                        <input type="text" class="form-control" placeholder="NIM">
                    </div>
                </div>

                <div class="row mb-3 align-items-center">
                    <label class="col-md-3 fw-semibold">Nama</label>
                    <div class="col-md-9">
                        <input type="text" class="form-control" placeholder="Nama Mahasiswa">
                    </div>
                </div>

                <div class="row mb-3 align-items-center">
                    <label class="col-md-3 fw-semibold">Prodi</label>
                    <div class="col-md-9">
                        <input type="text" class="form-control" placeholder="Program Studi">
                    </div>
                </div>

                <div class="row mb-3 align-items-center">
                    <label class="col-md-3 fw-semibold">No Telp.</label>
                    <div class="col-md-9">
                        <input type="text" class="form-control" placeholder="Nomor Telephone">
                    </div>
                </div>
            </div>
        `;
    }

    function tambahAnggota(){
        nomorAnggota++;
        document.getElementById('anggota-container')
            .insertAdjacentHTML('beforeend', templateAnggota(nomorAnggota));
    }

    function resetFormSurveyTA(){
        document.getElementById('formSurveyTA').reset();
        nomorAnggota = 1;
        document.getElementById('anggota-container').innerHTML = templateAnggota(1);
        document.getElementById('successAlert').classList.add('d-none');
        closeConfirmModal();
    }

    function openConfirmModal(){
        document.getElementById('confirmOverlay').classList.remove('d-none');
    }

    function closeConfirmModal(){
        document.getElementById('confirmOverlay').classList.add('d-none');
    }

    function submitSurveyTA(){
        closeConfirmModal();
        document.getElementById('successAlert').classList.remove('d-none');
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
</script>
@endpush