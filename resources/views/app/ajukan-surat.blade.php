@extends('layouts.app')

@section('title','Ajukan Surat')

@section('page-title','Ajukan Surat')

@section('page-subtitle')
Pilih jenis surat yang ingin diajukan
@endsection

@section('content')

<div class="card-soft p-4">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="text-center mb-4">

                <div class="surat-icon mb-3">
                    <i class="bi bi-envelope-paper"></i>
                </div>

                <h3 class="fw-bold">
                    Form Pengajuan Surat
                </h3>

                <p class="text-muted">
                    Silahkan pilih jenis surat terlebih dahulu
                </p>

            </div>

            <div class="mb-4">

                <label class="form-label fw-semibold mb-2">
                    Jenis Surat
                </label>

                <select id="jenisSurat" class="form-select form-select-lg">
                    <option selected disabled>-- Pilih Jenis Surat --</option>
                    @foreach ($types as $key => $type)
                        <option value="{{ route('pengajuan', ['type' => $key]) }}">{{ $type }}</option>
                    @endforeach
                </select>
                
                {{-- <select
                    id="jenisSurat"
                    class="form-select form-select-lg">

                    <option selected disabled>
                        -- Pilih Jenis Surat --
                    </option>

                    <option value="{{ route('form-mata-kuliah') }}">
                        Mata Kuliah
                    </option>

                    <option value="{{ route('form-observasi') }}">
                        Observasi Penelitian
                    </option>

                    <option value="{{ route('form-pkl') }}">
                        Pengajuan PKL
                    </option>

                    <option value="{{ route('form-survey-ta') }}">
                        Survey Tugas Akhir
                    </option>

                </select> --}}

            </div>

            <div class="info-box">

                <div class="d-flex align-items-start gap-3">

                    <div class="info-icon">
                        <i class="bi bi-info-circle-fill"></i>
                    </div>

                    <div>

                        <div class="fw-semibold mb-1">
                            Informasi
                        </div>

                        <small class="text-muted">
                            Setelah memilih jenis surat,
                            sistem akan mengarahkan anda
                            ke halaman form pengajuan.
                        </small>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection

@push('styles')

<style>

    .surat-icon{
        width:90px;
        height:90px;
        margin:auto;
        border-radius:24px;
        background:#eef2ff;
        color:#16288f;
        display:flex;
        align-items:center;
        justify-content:center;
        font-size:42px;
    }

    .form-select{
        height:58px;
        border-radius:14px;
        border:1px solid #dbe2f0;
        font-size:16px;
    }

    .form-select:focus{
        border-color:#16288f;
        box-shadow:0 0 0 .2rem rgba(22,40,143,.12);
    }

    .info-box{
        background:#f8f9ff;
        border:1px solid #e6ebff;
        border-radius:16px;
        padding:18px;
    }

    .info-icon{
        color:#16288f;
        font-size:22px;
    }

</style>

@endpush

@push('scripts')

<script>

    document
    .getElementById('jenisSurat')
    .addEventListener('change', function(){

        const url = this.value;

        if(url){
            window.location.href = url;
        }

    });

</script>

@endpush