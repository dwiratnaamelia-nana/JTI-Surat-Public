@php
  use App\Enums\Status;
@endphp
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title','Dashboard - JTI Surat')</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

  <style>

    :root{
      --jti-navy:#16288f;
      --jti-bg:#f5f7fb;
    }

    body{
      background:var(--jti-bg);
      margin:0;
      font-family: Arial, Helvetica, sans-serif;
    }

    .sidebar{
      width:240px;
      min-height:100vh;
      background:var(--jti-navy);
      color:#fff;
      position:fixed;
      top:0;
      left:0;
      padding:24px 18px;
    }

    .brand{
      display:flex;
      align-items:center;
      gap:12px;
      margin-bottom:40px;
    }

    .brand-icon{
      width:48px;
      height:48px;
      background:#fff;
      border-radius:14px;
      color:var(--jti-navy);
      display:flex;
      align-items:center;
      justify-content:center;
      font-size:24px;
    }

    .brand h4{
      margin:0;
      font-weight:700;
      font-size:28px;
    }

    .brand small{
      opacity:.8;
    }

    .navlink{
      display:block;
      padding:12px 14px;
      border-radius:12px;
      color:rgba(255,255,255,.9);
      text-decoration:none;
      margin-bottom:8px;
      transition:.2s;
      font-size:16px;
    }

    .navlink:hover,
    .navlink.active{
      background:rgba(255,255,255,.16);
      color:#fff;
    }

    .nav-arrow{
      font-size:18px;
      display:inline-block;
      transition:transform 0.3s ease;
    }

    .navlink[aria-expanded="true"] .nav-arrow{
      transform:rotate(90deg);
    }

    .collapse .navlink{
      font-size:14px;
      padding:10px 12px;
      margin-bottom:4px;
      background:rgba(255,255,255,.06);
    }

    .content{
      margin-left:240px;
      padding:28px;
    }

    .topbar{
      display:flex;
      justify-content:space-between;
      align-items:flex-start;
      margin-bottom:28px;
    }

    .topbar-left{
      max-width:70%;
    }

    .notif{
      position:relative;
      font-size:22px;
    }

    .notif::after{
      content:'';
      width:8px;
      height:8px;
      background:red;
      border-radius:50%;
      position:absolute;
      top:2px;
      right:-2px;
    }

    .profile-box{
      display:flex;
      align-items:center;
      gap:12px;
    }

    .profile-icon{
      width:48px;
      height:48px;
      border-radius:50%;
      border:3px solid #000;
      display:flex;
      align-items:center;
      justify-content:center;
      font-size:22px;
    }

    .help-box{
      margin-top:160px;
      background:rgba(255,255,255,.08);
      border-radius:18px;
      padding:18px;
    }

    .help-box h6{
      font-weight:700;
    }

    .help-box p{
      font-size:14px;
      opacity:.8;
    }

    /* FIX BOX PUTIH */
    .card-soft{
      background:#fff;
      border-radius:20px;
      box-shadow:0 4px 20px rgba(0,0,0,.05);
    }

    .btn-jti{
      background:var(--jti-navy);
      color:#fff;
      border:none;
    }

    .btn-jti:hover{
      background:#10206f;
      color:#fff;
    }

    /* ===== MODAL ADMIN ===== */

.admin-modal .modal-content{
    border:none;
    border-radius:24px;
    overflow:hidden;
    box-shadow:0 20px 50px rgba(0,0,0,.15);
}

.admin-modal .modal-header{
    background:var(--jti-navy);
    color:white;
    border:none;
    padding:20px 24px;
}

.admin-modal .modal-title{
    font-weight:700;
}

.admin-modal .btn-close{
    filter:brightness(0) invert(1);
}

.admin-list{
    display:flex;
    flex-direction:column;
    gap:12px;
}

.admin-btn{
    display:flex;
    align-items:center;
    gap:14px;
    padding:14px 18px;
    border-radius:16px;
    text-decoration:none;
    background:#f5f7fb;
    border:1px solid #e9edf5;
    color:#222;
    transition:.25s;
}

.admin-btn:hover{
    background:var(--jti-navy);
    color:white;
    transform:translateY(-2px);
}

.admin-icon{
    width:46px;
    height:46px;
    border-radius:12px;
    background:#25D366;
    color:white;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:20px;
}

    @media(max-width:768px){

      .sidebar{
        width:100%;
        min-height:auto;
        position:relative;
      }

      .content{
        margin-left:0;
      }

      .help-box{
        margin-top:20px;
      }

      .topbar{
        flex-direction:column;
        align-items:flex-start;
        gap:20px;
      }

    }

  </style>

  @stack('styles')
</head>

<body>

  <aside class="sidebar">

    <div class="brand">

      <div class="brand-icon">
        <i class="bi bi-envelope-fill"></i>
      </div>

      <div>
        <h4>JTI Surat</h4>
        <small>Mahasiswa</small>
      </div>

    </div>

    <a class="navlink {{ request()->routeIs('dashboard') ? 'active' : '' }}"
       href="{{ route('dashboard') }}">
      Dashboard
    </a>

    <a class="navlink {{ request()->routeIs('pengajuan.ajukan-surat') ? 'active' : '' }}"
       href="{{ route('pengajuan.ajukan-surat') }}">
      Ajukan Surat
    </a>

    <a class="navlink {{ request()->routeIs('surat-saya') ? 'active' : '' }}"
       href="{{ route('surat-saya') }}">
      Riwayat Surat
    </a>

    <a class="navlink d-flex justify-content-between align-items-center {{ request()->routeIs('profile') ? 'active' : '' }}"
       data-bs-toggle="collapse"
       href="#pengaturanMenu"
       aria-expanded="false">

      <span>Pengaturan</span>
      <span class="nav-arrow">›</span>

    </a>

    <div class="{{ request()->routeIs('profile') ? 'show' : 'collapse' }} ps-3" id="pengaturanMenu">

      <a class="navlink {{ request()->routeIs('profile') ? 'active' : '' }}"
         href="{{ route('profile') }}">
        Profil
      </a>

      <a href="#" class="navlink" onclick="document.getElementById('logoutForm').submit()">Logout</a>
      <form id="logoutForm" action="{{ route('logout') }}" method="POST" style="display:none">
          @csrf
      </form>

    </div>

    <div class="help-box">

      <h6>Butuh Bantuan?</h6>

      <p>
        Jika ada kendala atau pertanyaan,
        silahkan hubungi admin
      </p>

      <button
         class="btn btn-primary w-100 rounded-3"
         data-bs-toggle="modal"
         data-bs-target="#adminModal">
         Hubungi Admin
      </button>

    </div>

  </aside>

  <main class="content">

   <div class="topbar"> 
    <div class="topbar-left"> 
      <h2 class="fw-bold mb-1">
         @yield('page-title') </h2> 
         <div class="text-secondary"> 
          @yield('page-subtitle') 
        </div> 
      </div> 
      @if(request()->routeIs('dashboard'))

<div class="d-flex align-items-center gap-4">
@if (isset($notifications))
                        <!-- Notifikasi -->
                        <div class="dropdown">

                            <button class="btn border-0 position-relative p-0" data-bs-toggle="dropdown">
                                <i class="bi bi-bell fs-4"></i>
                                @if (count($notifications))
                                    <span
                                        class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">{{ count($notifications) }}</span>
                                @endif
                            </button>



                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg p-3 rounded-4"
                                style="width:560px;">

                                <li class="mb-2">
                                    <h6 class="fw-bold mb-0">
                                        Notifikasi
                                    </h6>
                                    <small class="text-muted">
                                        @if (count($notifications))
                                            {{ count($notifications) }} notifikasi terbaru
                                        @endif
                                    </small>
                                </li>

                                <hr>

                                @if (count($notifications))
                                    @foreach ($notifications as $notification)
                                        <li class="my-1">
                                            <a href="{{ $notification->data['redirect_url'] }}?nid={{ $notification->id }}"
                                                class="dropdown-item rounded-3 py-2 d-flex align-items-start gap-3">
                                                @if (($notification->data['status'] ?? '') == Status::PartiallyProcessed->value)
                                                    <div class="bg-primary bg-opacity-10 rounded-circle p-2">
                                                        <i class="bi bi-hourglass text-primary"></i>
                                                    </div>
                                                @elseif (($notification->data['status'] ?? '') == Status::FullyProcessed->value)
                                                    <div class="bg-success bg-opacity-10 rounded-circle p-2">
                                                        <i class="bi bi-check-circle text-success"></i>
                                                    </div>
                                                @elseif (($notification->data['status'] ?? '') == Status::Rejected->value)
                                                    <div class="bg-danger bg-opacity-10 rounded-circle p-2">
                                                        <i class="bi bi-x-circle text-danger"></i>
                                                    </div>
                                                @endif
                                                <div>
                                                    <div class="fw-semibold text-truncate" style="max-width: 460px;">
                                                        {{ $notification->data['message'] ?? '' }}</div>
                                                    <small
                                                        class="text-muted">{{ $notification->created_at_readable }}</small>
                                                </div>
                                            </a>
                                        </li>
                                    @endforeach
                                @else
                                    Tidak ada notifikasi.
                                @endif

                                {{-- <li>
        <a href="#" class="dropdown-item rounded-3 py-2 d-flex align-items-start gap-3">

            <div class="bg-primary bg-opacity-10 rounded-circle p-2">
                <i class="bi bi-file-earmark-text text-primary"></i>
            </div>

            <div>
                <div class="fw-semibold">
                    Pengajuan PKL berhasil dikirim
                </div>

                <small class="text-muted">
                    2 menit lalu
                </small>
            </div>

        </a>
    </li>

    <li class="mt-2">
        <a href="#" class="dropdown-item rounded-3 py-2 d-flex align-items-start gap-3">

            <div class="bg-warning bg-opacity-10 rounded-circle p-2">
                <i class="bi bi-hourglass text-warning"></i>
            </div>

            <div>
                <div class="fw-semibold">
                    Survey TA sedang diproses
                </div>

                <small class="text-muted">
                    1 jam lalu
                </small>
            </div>

        </a>
    </li>

    <li class="mt-2">
        <a href="#" class="dropdown-item rounded-3 py-2 d-flex align-items-start gap-3">

            <div class="bg-success bg-opacity-10 rounded-circle p-2">
                <i class="bi bi-check-circle text-success"></i>
            </div>

            <div>
                <div class="fw-semibold">
                    Observasi TA telah selesai
                </div>

                <small class="text-muted">
                    Kemarin
                </small>
            </div>

        </a>
    </li> --}}

                                {{-- <hr>

    <li>
        <a href="{{ route('surat-saya') }}"
          class="dropdown-item text-center fw-semibold text-primary rounded-3">
          Lihat Semua
        </a>
    </li> --}}

                            </ul>

                        </div>
                    @endif
    <!-- Profile -->
    <div class="profile-box">

        <div class="profile-icon">
            <i class="bi bi-person"></i>
        </div>

        <div>
            <div class="fw-bold">{{ Auth::user()->first_name }}</div>
            <small class="text-secondary">Mahasiswa</small>
        </div>

    </div>

</div>

@endif

      </div>

    </div>

    @yield('content')

    <!-- Modal Hubungi Admin -->
<div class="modal fade admin-modal" id="adminModal" tabindex="-1">

    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-headset me-2"></i>
                    Hubungi Admin
                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                </button>
            </div>

            <div class="modal-body p-4">

                <div class="admin-list">

                    <a href="https://wa.me/6285236113224"
                       target="_blank"
                       class="admin-btn">

                        <div class="admin-icon">
                            <i class="bi bi-whatsapp"></i>
                        </div>

                        <div>
                            <strong>Teknologi Rekayasa Komputer</strong><br>
                            <small>Admin TRK</small>
                        </div>

                    </a>

                    <a href="https://wa.me/6285231501261"
                       target="_blank"
                       class="admin-btn">

                        <div class="admin-icon">
                            <i class="bi bi-whatsapp"></i>
                        </div>

                        <div>
                            <strong>Teknik Informatika</strong><br>
                            <small>Admin TIF</small>
                        </div>

                    </a>

                    <a href="https://wa.me/6285330217423"
                       target="_blank"
                       class="admin-btn">

                        <div class="admin-icon">
                            <i class="bi bi-whatsapp"></i>
                        </div>

                        <div>
                            <strong>Manajemen Informatika</strong><br>
                            <small>Admin MIF</small>
                        </div>

                    </a>

                    <a href="https://wa.me/6282331504590"
                       target="_blank"
                       class="admin-btn">

                        <div class="admin-icon">
                            <i class="bi bi-whatsapp"></i>
                        </div>

                        <div>
                            <strong>Teknik Komputer</strong><br>
                            <small>Admin TKK</small>
                        </div>

                    </a>

                    <a href="https://wa.me/6282331504590"
                       target="_blank"
                       class="admin-btn">

                        <div class="admin-icon">
                            <i class="bi bi-whatsapp"></i>
                        </div>

                        <div>
                            <strong>Inter</strong><br>
                            <small>Admin International</small>
                        </div>

                    </a>

                </div>

            </div>

        </div>
    </div>

</div>

  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  @stack('scripts')

</body>
</html>
