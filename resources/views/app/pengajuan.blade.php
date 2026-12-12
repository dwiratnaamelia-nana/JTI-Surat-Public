@php
    use App\Enums\SubmissionType;
    $typeLabel = SubmissionType::tryFrom($type)->getLabel();
@endphp

@extends('layouts.app')
@section('title','Form Pengajuan ' . $typeLabel)

@push('styles')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/css/select2.min.css" rel="stylesheet"/>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/js/select2.min.js"></script>
@endpush

@section('content')

<h3 class="fw-bold mb-3">Pengajuan {{ $typeLabel }}</h3>
<p class="text-muted mb-4">Lengkapi data pengajuan {{ $typeLabel }}.</p>

<form id="formMataKuliah" action="/pengajuan/{{ $type }}" method="POST">
    @csrf
<div class="card card-soft p-4">

    @include('partials.messages')

    <div class="row mb-3 align-items-center">
        <label class="col-md-3 fw-semibold">Nama Dosen/Koordinator <span class="text-danger">*</span></label>
        <div class="col-md-9">
            <select required name="lecturer_id" class="form-select">
                <option selected disabled>-- Pilih Nama Dosen/Koordinator --</option>
                @foreach ($lecturers as $lecturer)
                    <option value="{{ $lecturer->id }}" {{ old('lecturer_id') == $lecturer->id ? 'selected' : '' }}>
                        {{ $lecturer->name }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    @if (in_array($type, $typesHasResearchTitle))
        <div class="row mb-3 align-items-center">
            <label class="col-md-3 fw-semibold">Judul Penelitian</label>
            <div class="col-md-9">
                <input value="{{ old('research_title') }}" name="research_title" type="text" class="form-control" placeholder="Judul Penelitian">
            </div>
        </div>
    @endif

    <div class="row mb-3 align-items-center">
        <label class="col-md-3 fw-semibold">Kepada</label>
        <div class="col-md-9">
            <input value="{{ old('recipient_name') }}" name="recipient_name" type="text" class="form-control" placeholder="Nama Orang yang Dituju (kosongi jika tidak perlu)">
        </div>
    </div>
    
    <div class="row mb-3 align-items-center">
        <label class="col-md-3 fw-semibold">Nama Mitra <span class="text-danger">*</span></label>
        <div class="col-md-9">
            <input value="{{ old('partner_name') }}" name="partner_name" type="text" required class="form-control" placeholder="Nama Jabatan / Instansi / Perusahaan (cth: Pimpinan PT Mitra Keluarga)">
        </div>
    </div>

    <div class="row mb-3 align-items-center">
        <label class="col-md-3 fw-semibold">Kebutuhan <span class="text-danger">*</span></label>
        <div class="col-md-9">
            <select required name="placement" class="form-select">
                <option selected disabled>-- Pilih Kebutuhan Pelaksanaan --</option>
                @foreach ($placements as $key => $value)
                    <option value="{{ $key }}" {{ old('placement') == $key ? 'selected' : '' }}>
                        {{ $value }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="row mb-3">
        <label class="col-md-3 fw-semibold">Alamat</label>
        <div class="col-md-9">
            <textarea name="address" type="text" class="form-control" placeholder="Alamat Instansi / Perusahaan">{!! old('address') !!}</textarea>
        </div>
    </div>

    @if (in_array($type, $typesHasDate))
        <div class="row mb-3 align-items-center">
            <label class="col-md-3 fw-semibold">Tanggal <span class="text-danger">*</span></label>
            <div class="col-md-9">
                <input value="{{ old('date') }}" name="date" required type="date" class="form-control">
            </div>
        </div>
    @endif

    @if ($type == SubmissionType::Internship->value)
        <div class="row mb-3 align-items-center">
            <label class="col-md-3 fw-semibold">Tanggal Mulai <span class="text-danger">*</span></label>
            <div class="col-md-9">
                <input value="{{ old('start_date') }}" name="start_date" required type="date" class="form-control">
            </div>
        </div>

        <div class="row mb-3 align-items-center">
            <label class="col-md-3 fw-semibold">Tanggal Selesai <span class="text-danger">*</span></label>
            <div class="col-md-9">
                <input value="{{ old('end_date') }}" name="end_date" required type="date" class="form-control">
            </div>
        </div>
    @endif

    <div class="row mb-4">
        <label class="col-md-3 fw-semibold">Keterangan</label>
        <div class="col-md-9">
            <textarea name="description" type="text" class="form-control" placeholder="Tambah keterangan untuk surat anda jika perlu">{!! old('description') !!}</textarea>
        </div>
    </div>

   @if (
    $type != SubmissionType::FinalProject->value
)
 
    <div class="row mb-4">
        <label class="col-md-3 fw-semibold">Anggota Kelompok <span class="text-danger">*</span></label>
        <div class="col-md-9">
            <select required id="members" multiple="multiple" name="members[]" class="form-select">
                @foreach ($students as $student)
                    <option value="{{ $student->id }}" {{ in_array($student->id, old('members', [])) || $userStudent->id == $student->id ? 'selected' : '' }}>
                        ({{ $student->number }}) {{ $student->name }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    @endif

    {{-- <div class="section-divider"></div>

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
    </div> --}}

    <div class="d-flex justify-content-between flex-wrap gap-2 mt-4">
        {{-- <div>
            <button type="button" onclick="tambahAnggota()" class="btn btn-primary">
                Tambah Anggota
            </button>

            <button type="button" onclick="resetFormMataKuliah()" class="btn btn-secondary">
                Reset Form
            </button>
        </div> --}}

        <button type="button" onclick="showConfirmPopup()" class="btn btn-jti">
            Ajukan Surat
        </button>
    </div>

</div>
</form>

<div id="confirmPopup" class="popup-overlay">
    <div class="popup-box">
        <h5 class="fw-bold mb-3">Konfirmasi Pengajuan</h5>
        <p class="mb-4">Apakah Anda yakin ingin mengajukan surat ini?</p>

        <div class="d-flex justify-content-center gap-2">
            <button type="button" onclick="ajukanSurat()" class="btn btn-jti">
                Ajukan
            </button>
            <button type="button" onclick="closeConfirmPopup()" class="btn btn-secondary">
                Tidak
            </button>
        </div>
    </div>
</div>

<div id="successToast" class="success-toast">
    <div class="toast-accent"></div>

    <div class="toast-content">
        <div class="toast-title">Berhasil!</div>
        <div class="toast-message">Data berhasil diajukan.</div>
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

    .popup-overlay{
        position:fixed;
        top:0;
        left:0;
        width:100%;
        height:100%;
        background:rgba(0,0,0,0.45);
        display:none;
        align-items:center;
        justify-content:center;
        z-index:9999;
    }

    .popup-box{
        background:#fff;
        width:90%;
        max-width:420px;
        padding:28px;
        border-radius:14px;
        text-align:center;
        box-shadow:0 10px 30px rgba(0,0,0,0.2);
    }

    .success-toast{
        position:fixed;
        right:32px;
        bottom:32px;
        width:420px;
        max-width:calc(100% - 64px);
        min-height:105px;
        background:#fff;
        border-radius:14px;
        box-shadow:0 10px 30px rgba(0,0,0,.15);
        overflow:hidden;
        z-index:10000;
        display:flex;
        opacity:0;
        visibility:hidden;
        transform:translateY(20px);
        transition:.3s ease;
    }

    .success-toast.show{
        opacity:1;
        visibility:visible;
        transform:translateY(0);
    }

    .toast-accent{
        width:6px;
        background:#22c55e;
        flex-shrink:0;
    }

    .toast-content{
        padding:22px 24px;
    }

    .toast-title{
        font-size:20px;
        font-weight:700;
        color:#222;
        margin-bottom:6px;
    }

    .toast-message{
        font-size:16px;
        color:#333;
    }
</style>
@endpush

@push('scripts')
<script>
    $(document).ready(function () {
        $('#members').select2({
            placeholder: '-- Pilih Anggota Kelompok --',
            width: '100%'
        });
    });
    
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

        const container = document.getElementById('anggota-container');
        container.insertAdjacentHTML('beforeend', templateAnggota(nomorAnggota));
    }

    function resetFormMataKuliah(){
        const form = document.getElementById('formMataKuliah');
        const container = document.getElementById('anggota-container');

        form.reset();

        nomorAnggota = 1;
        container.innerHTML = templateAnggota(1);
    }

    function showConfirmPopup(){
        document.getElementById('confirmPopup').style.display = 'flex';
    }

    function closeConfirmPopup(){
        document.getElementById('confirmPopup').style.display = 'none';
    }

    function ajukanSurat(){
        closeConfirmPopup();
        const form = document.getElementById('formMataKuliah');
        form.submit()

        // const toast = document.getElementById('successToast');
        // toast.classList.add('show');

        // setTimeout(function(){
        //     toast.classList.remove('show');
        // }, 3000);
    }
</script>
@endpush