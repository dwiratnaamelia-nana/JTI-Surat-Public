@extends('layouts.main')
@section('title', 'JTI Surat - Landing')

@push('styles')

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

:root{
    --primary:#142B8C;
    --bg:#F4F7FF;
}

body{
    background:var(--bg);
    overflow-x:hidden;
    font-family:'Poppins',sans-serif;
}

.landing-page{
    width:100%;
    overflow:hidden;
}

/* ================= HERO ================= */

.hero-section{
    min-height:430px;

    background:
    linear-gradient(90deg,
    rgba(20,43,140,.95) 0%,
    rgba(20,43,140,.85) 35%,
    rgba(20,43,140,.35) 70%,
    rgba(20,43,140,.10) 100%),

    url("{{ asset('img/gedung-ti.jpg') }}");

    background-size:cover;
    background-position:center;

    display:flex;
    align-items:center;

    padding:60px 0;
}

.hero-content{
    max-width:420px;
}

.hero-title{
    font-size:30px;
    font-weight:700;
    line-height:1.25;
    color:#fff;
    margin-bottom:16px;
}

.hero-tag{
    display:inline-block;
    background:#fff;
    color:#111;
    padding:6px 12px;
    font-size:11px;
    font-weight:700;
    margin-bottom:18px;
}

.hero-desc{
    color:#fff;
    font-size:13px;
    line-height:1.8;
    margin-bottom:24px;
}

.hero-buttons{
    display:flex;
    gap:12px;
}

.btn-custom{
    padding:10px 22px;
    border-radius:12px;
    font-size:13px;
    font-weight:600;
    text-decoration:none;
    transition:.3s;
}

.btn-white{
    background:#fff;
    color:var(--primary);
}

.btn-outline{
    border:2px solid #fff;
    color:#fff;
}

.btn-outline:hover{
    background:#fff;
    color:var(--primary);
}

/* ================= SECTION ================= */

.section-padding{
    padding:65px 0;
}

.section-title{
    text-align:center;
    font-size:28px;
    font-weight:800;
    color:var(--primary);
    margin-bottom:8px;
}

.section-subtitle{
    text-align:center;
    font-size:15px;
    margin-bottom:40px;
}

/* ================= SERVICE ================= */

.service-card{
    background:#fff;
    border-radius:14px;
    padding:18px;
    box-shadow:0 5px 15px rgba(0,0,0,.08);
    display:flex;
    gap:14px;
    align-items:flex-start;
    height:100%;
}

.service-card.dark{
    background:var(--primary);
    color:#fff;
}

.service-card.dark .service-desc{
    color:#fff;
}

.service-icon{
    width:50px;
    height:50px;
    border-radius:12px;
    background:#dbe6ff;
    display:flex;
    align-items:center;
    justify-content:center;
    flex-shrink:0;
}

.service-icon i{
    font-size:22px;
    color:var(--primary);
}

.service-title{
    font-size:15px;
    font-weight:700;
    margin-bottom:4px;
}

.service-desc{
    font-size:12px;
    line-height:1.5;
    color:#444;
}

/* ================= FLOW ================= */

.alur-section{
    background:#fff;
}

.alur-header{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:18px;
    margin-bottom:40px;
}

.alur-line{
    width:120px;
    height:2px;
    background:var(--primary);
}

.alur-title{
    font-size:26px;
    font-weight:800;
    color:var(--primary);
}

.alur-card{
    position:relative;
    background:#fff;
    border-radius:14px;
    padding:22px 18px;
    border:1px solid #dce5ff;
    box-shadow:0 5px 15px rgba(0,0,0,.05);
    height:100%;
}

.step-number{
    position:absolute;
    top:16px;
    left:16px;
    width:34px;
    height:34px;
    background:#1352ff;
    color:#fff;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:13px;
    font-weight:700;
}

.alur-icon{
    width:72px;
    height:72px;
    border-radius:50%;
    background:#eef3ff;
    display:flex;
    align-items:center;
    justify-content:center;
    margin:auto;
    margin-bottom:16px;
}

.alur-icon i{
    font-size:34px;
    color:#1352ff;
}

.alur-card h4{
    text-align:center;
    font-size:16px;
    font-weight:700;
    color:var(--primary);
    margin-bottom:14px;
}

.alur-card ul{
    padding-left:18px;
    font-size:12px;
    line-height:1.9;
}

.alur-note{
    margin-top:18px;
    background:#eef4ff;
    padding:10px;
    border-radius:10px;
    font-size:11px;
}

.alur-note.success{
    background:#e8f7ec;
    color:#157347;
}

/* ================= IMPORTANT ================= */

.important-note{
    background:#eaf1ff;
    padding:14px;
    border-radius:12px;
    display:flex;
    gap:14px;
    align-items:center;
    margin-top:40px;
    font-size:12px;
}

.important-note i{
    font-size:24px;
    color:#1352ff;
}

/* ================= ABOUT ================= */

.about-section{
    background:#eef3ff;
    border-top:2px solid var(--primary);
}

.about-title{
    text-align:center;
    font-size:28px;
    font-weight:800;
    color:var(--primary);
    margin-bottom:24px;
}

.about-desc{
    max-width:760px;
    margin:auto;
    text-align:center;
    font-size:16px;
    line-height:1.8;
}

/* ================= INFO ================= */

.info-section{
    background:var(--primary);
    color:#fff;
    padding:50px 0;
}

.info-title{
    text-align:center;
    font-size:30px;
    font-weight:800;
    margin-bottom:22px;
}

.info-list{
    max-width:900px;
    margin:auto;
    font-size:14px;
    line-height:1.8;
}

/* ================= FOOTER ================= */

.footer{
    background:#fff;
    text-align:center;
    padding:18px;
    font-size:13px;
}

/* ================= MOBILE ================= */

@media(max-width:768px){

    .hero-section{
        min-height:auto;
        padding:60px 0;
    }

    .hero-title{
        font-size:28px;
    }

    .hero-tag{
        font-size:11px;
    }

    .hero-desc{
        font-size:13px;
    }

    .hero-buttons{
        flex-direction:column;
    }

    .btn-custom{
        width:100%;
        text-align:center;
    }

    .section-title,
    .alur-title,
    .about-title,
    .info-title{
        font-size:24px;
    }

    .section-subtitle{
        font-size:14px;
    }

    .alur-line{
        width:40px;
    }

    .about-desc{
        font-size:14px;
    }

    .info-list{
        font-size:13px;
    }

}

</style>
@endpush

@section('content')

<div class="landing-page">

    <!-- HERO -->
    <section class="hero-section">

        <div class="container">

            <div class="hero-content">

                <h1 class="hero-title">
                    Layanan Surat Mandiri
                </h1>

                <div class="hero-tag">
                    Jurusan Teknologi Informasi - Politeknik Negeri Jember
                </div>

                <div class="hero-desc">
                    JTI-Surat adalah website pengajuan surat online untuk mahasiswa
                    Jurusan Teknologi Informasi, seperti surat PKL, survey,
                    dan administrasi lainnya.
                </div>

                <div class="hero-buttons">

                    <a href="{{ route('login') }}" class="btn-custom btn-white">
                        Ajukan Surat
                    </a>

                    <a href="{{ route('login') }}" class="btn-custom btn-outline">
                        Cek Surat
                    </a>

                </div>

            </div>

        </div>

    </section>

    <!-- SERVICE -->
    <section class="section-padding">

        <div class="container">

            <h2 class="section-title">
                Jenis Layanan Surat Online
            </h2>

            <div class="section-subtitle">
                Pilih jenis surat yang anda butuhkan, lalu ajukan surat anda secara online
            </div>

            <div class="row g-4">

                <div class="col-lg-6">
                    <div class="service-card dark">

                        <div class="service-icon">
                            <i class="bi bi-envelope-check"></i>
                        </div>

                        <div>
                            <div class="service-title">
                                Surat Pengantar PKL/ Magang
                            </div>

                            <div class="service-desc">
                                Digunakan sebagai pengantar resmi magang atau praktik kerja lapangan
                            </div>
                        </div>

                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="service-card">

                        <div class="service-icon">
                            <i class="bi bi-file-earmark-medical"></i>
                        </div>

                        <div>
                            <div class="service-title">
                                Surat Survey Tugas Akhir
                            </div>

                            <div class="service-desc">
                                Digunakan untuk memperoleh izin melakukan survei, pengumpulan data, atau penelitian sebagai kebutuhan Tugas Akhir.
                            </div>
                        </div>

                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="service-card">

                        <div class="service-icon">
                            <i class="bi bi-file-earmark-text"></i>
                        </div>

                        <div>
                            <div class="service-title">
                                Surat Mata Kuliah
                            </div>

                            <div class="service-desc">
                                Digunakan sebagai surat pengantar atau keterangan terkait pelaksanaan tugas, praktikum, maupun kegiatan yang berkaitan dengan mata kuliah.
                            </div>
                        </div>

                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="service-card dark">

                        <div class="service-icon">
                            <i class="bi bi-card-checklist"></i>
                        </div>

                        <div>
                            <div class="service-title">
                                Surat Observasi Penelitian
                            </div>

                            <div class="service-desc">
                                Digunakan untuk mengajukan izin observasi atau pengamatan di instansi, perusahaan, maupun lembaga sebagai bagian dari kegiatan penelitian.
                            </div>
                        </div>

                    </div>
                </div>

            </div>

        </div>

    </section>

    <!-- ALUR -->
    <section class="alur-section section-padding">

        <div class="container">

            <div class="alur-header">

                <div class="alur-line"></div>

                <h2 class="alur-title">
                    Alur Pengajuan Surat
                </h2>

                <div class="alur-line"></div>

            </div>

            <div class="row g-4">

                <div class="col-lg-4">

                    <div class="alur-card">

                        <div class="step-number">1</div>

                        <div class="alur-icon">
                            <i class="bi bi-pencil-square"></i>
                        </div>

                        <h4>Pembuatan Surat</h4>

                        <ul>
                            <li>Pilih jenis surat yang dibutuhkan</li>
                            <li>Isi form pengajuan dengan data yang benar</li>
                            <li>Ajukan surat</li>
                        </ul>

                        <div class="alur-note">
                            Pastikan semua data terisi dengan lengkap dan benar sebelum mengajukan surat.
                        </div>

                    </div>

                </div>

                <div class="col-lg-4">

                    <div class="alur-card">

                        <div class="step-number">2</div>

                        <div class="alur-icon">
                            <i class="bi bi-search"></i>
                        </div>

                        <h4>Cek Status Surat</h4>

                        <ul>
                            <li>Pantau proses surat yang telah diajukan</li>
                            <li>Lihat status pengajuan surat</li>
                            <li>Tunggu konfirmasi dari admin prodi</li>
                        </ul>

                        <div class="alur-note">
                            Status surat akan berubah sesuai dengan proses yang berjalan.
                        </div>

                    </div>

                </div>

                <div class="col-lg-4">

                    <div class="alur-card">

                        <div class="step-number">3</div>

                        <div class="alur-icon">
                            <i class="bi bi-file-earmark-check"></i>
                        </div>

                        <h4>Surat Selesai</h4>

                        <ul>
                            <li>Surat telah disetujui oleh admin prodi</li>
                            <li>Ambil surat di admin prodi</li>
                            <li>Surat siap digunakan</li>
                        </ul>

                        <div class="alur-note success">
                            Surat selesai dapat diambil langsung di admin prodi.
                        </div>

                    </div>

                </div>

            </div>

            <div class="important-note">

                <i class="bi bi-info-circle-fill"></i>

                <div>
                    <strong>Catatan Penting</strong><br>
                    Pastikan semua data yang diisi sudah benar sebelum mengajukan surat.
                    Surat akan diproses oleh admin jurusan sesuai dengan ketentuan yang berlaku.
                </div>

            </div>

        </div>

    </section>

    <!-- ABOUT -->
    <section class="about-section section-padding">

        <div class="container">

            <h2 class="about-title">
                Tentang JTI Surat
            </h2>

            <div class="about-desc">
                JTI Surat hadir sebagai solusi digital untuk mempermudah proses administrasi
                surat menyurat di Jurusan Teknologi Informasi. Mahasiswa dapat mengajukan
                surat kapan saja dan di mana saja tanpa harus datang langsung ke kantor jurusan.
            </div>

        </div>

    </section>

    <!-- INFO -->
    <section class="info-section">

        <div class="container">

            <h2 class="info-title">
                Informasi Layanan
            </h2>

            <ul class="info-list">
                <li>Proses surat dilakukan pada hari kerja</li>
                <li>Estimasi pengerjaan: 2-3 hari kerja</li>
                <li>Pastikan data yang diinput sudah benar</li>
                <li>Bila terjadi masalah segera hubungi admin prodi</li>
            </ul>

        </div>

    </section>

    <!-- FOOTER -->
    <div class="footer">
        © 2026 JTI-Surat | Jurusan Teknologi Informasi
    </div>

</div>

@endsection
