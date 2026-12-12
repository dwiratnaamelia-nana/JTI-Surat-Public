<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title','JTI Surat Admin')</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>

        :root{

            --primary:#132b90;
            --primary-dark:#0f2276;

            --bg:#f5f7fb;

            --sidebar-width:280px;

        }

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{

            background:var(--bg);

            font-family:Arial, Helvetica, sans-serif;

        }

        a{

            text-decoration:none;

        }

        /* =======================
                SIDEBAR
        ======================== */

        .sidebar{

            position:fixed;

            left:0;
            top:0;

            width:var(--sidebar-width);

            height:100vh;

            background:linear-gradient(
                180deg,
                #1236b2 0%,
                #132b90 60%,
                #0d226f 100%
            );

            color:white;

            overflow-y:auto;

            z-index:999;

        }

        .sidebar-header{

            padding:28px;

            display:flex;

            align-items:center;

            gap:14px;

            border-bottom:1px solid rgba(255,255,255,.08);

        }

        .logo-box{

            width:56px;
            height:56px;

            border-radius:16px;

            background:white;

            color:var(--primary);

            display:flex;

            align-items:center;

            justify-content:center;

            font-size:28px;

        }

        .logo-title{

            font-size:34px;

            font-weight:700;

            line-height:1;

        }

        .logo-sub{

            opacity:.8;

            font-size:16px;

        }

        .menu{

            padding:20px;

        }

        .menu a{

            display:flex;

            align-items:center;

            gap:14px;

            padding:14px 16px;

            border-radius:16px;

            color:white;

            transition:.2s;

            margin-bottom:8px;

            font-size:16px;

            font-weight:500;

        }

        .menu a:hover{

            background:rgba(255,255,255,.12);

        }

        .menu a.active{

            background:white;

            color:var(--primary);

            font-weight:700;

        }

        .submenu{

            margin-left:10px;

            margin-top:10px;

            margin-bottom:18px;

        }

        .submenu a{

            background:none;

            padding:10px 14px;

            font-size:15px;

            border-radius:12px;

            display:flex;

            justify-content:space-between;

        }

        .submenu a:hover{

            background:rgba(255,255,255,.08);

        }

        .badge-count{

            background:white;

            color:var(--primary);

            font-size:11px;

            border-radius:50px;

            padding:3px 9px;

            font-weight:bold;

        }

        .admin-card{

            margin:20px;

            padding:18px;

            border-radius:18px;

            background:rgba(255,255,255,.08);

            display:flex;

            gap:12px;

            align-items:center;

        }

        .admin-avatar{

            width:52px;

            height:52px;

            border-radius:50%;

            background:white;

            color:var(--primary);

            display:flex;

            align-items:center;

            justify-content:center;

            font-size:24px;

        }

        .admin-name{

            font-weight:700;

            font-size:16px;

        }

        .admin-role{

            opacity:.8;

            font-size:13px;

        }

        /* ==========================
                CONTENT
        =========================== */

        .content{

            margin-left:var(--sidebar-width);

            min-height:100vh;

        }

        .topbar{

            height:82px;

            background:white;

            border-bottom:1px solid #e8edf6;

            display:flex;

            align-items:center;

            justify-content:flex-end;

            padding:0 40px;

        }

        .notif{

            position:relative;

            margin-right:30px;

            font-size:24px;

            cursor:pointer;

        }

        .notif-dot{

            position:absolute;

            top:-5px;

            right:-6px;

            width:16px;

            height:16px;

            background:red;

            border-radius:50%;

            color:white;

            font-size:10px;

            display:flex;

            align-items:center;

            justify-content:center;

        }

        .profile{

            display:flex;

            align-items:center;

            gap:12px;

        }

        .profile-avatar{

            width:52px;

            height:52px;

            border-radius:50%;

            background:#eef3ff;

            color:var(--primary);

            display:flex;

            align-items:center;

            justify-content:center;

            font-size:28px;

        }

        .profile-name{

            font-size:18px;

            font-weight:700;

        }

        .profile-role{

            font-size:14px;

            color:#666;

        }

        .page-content{

            padding:34px;

        }

        @media(max-width:992px){

            .sidebar{

                display:none;

            }

            .content{

                margin-left:0;

            }

        }

    /* ===========================
        SUBMENU PENGAJUAN
=========================== */

.submenu{
    margin-left: 10px;
    margin-top: 8px;
}

.submenu-item{

    display: flex !important;

    justify-content: space-between;

    align-items: center;

    padding: 10px 14px !important;

    border-radius: 12px;

    color: #fff !important;

    font-size: 14px;

    margin-bottom: 5px;

    transition: .2s;

}

.submenu-item:hover{

    background: rgba(255,255,255,.08);

}

.submenu-item.active{

    background: rgba(255,255,255,.08) !important;

}

.dot{

    width: 10px;

    height: 10px;

    border-radius: 50%;

    display: inline-block;

    margin-right: 10px;

}

.dot.yellow{
    background:#FFC107;
}

.dot.blue{
    background:#2196F3;
}

.dot.green{
    background:#22C55E;
}

.dot.red{
    background:#FF3B30;
}

.dot.dark-green{
    background:#105a2b;
}

    </style>

    @stack('styles')

</head>

<body>

    {{-- SIDEBAR --}}

    <aside class="sidebar">

        <div class="sidebar-header">

            <div class="logo-box">

                <i class="bi bi-envelope-fill"></i>

            </div>

            <div>

                <div class="logo-title">
                    JTI Surat
                </div>

                <div class="logo-sub">
                    Admin Panel
                </div>

            </div>

        </div>

        <div class="menu">

            <a href="{{ route('admin.dashboard') }}"
               class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">

                <i class="bi bi-house-door-fill"></i>

                Dashboard

            </a>
            <a href="{{ route('admin.mahasiswa') }}"
                class="{{ request()->routeIs('admin.mahasiswa') ? 'active' : '' }}">

                <i class="bi bi-people-fill"></i>

                Data Mahasiswa

            </a>
            
          {{-- Pengajuan Surat --}}
<a
    class="d-flex justify-content-between align-items-center {{ request()->routeIs('admin.pengajuan.*') ? 'active' : '' }}"
    data-bs-toggle="collapse"
    href="#menuPengajuan"
    role="button"
    aria-expanded="true">

    <span>
        <i class="bi bi-folder-fill me-2"></i>
        Pengajuan Surat
    </span>

    <i class="bi bi-chevron-down"></i>

</a>

<div class="{{ request()->routeIs('admin.pengajuan.*') ? 'show' : 'collapse' }} submenu" id="menuPengajuan">


    {{-- Menunggu --}}
    <a class="submenu-item {{ request()->routeIs('admin.pengajuan.menunggu') ? 'active' : '' }}"
   href="{{ route('admin.pengajuan.menunggu') }}">

    <span>

        <span class="dot yellow"></span>

        Menunggu Persetujuan

    </span>

    {{-- <span class="badge-count">

        12

    </span> --}}

</a>

    {{-- Diproses --}}
    <a class="submenu-item {{ request()->routeIs('admin.pengajuan.diproses') ? 'active' : '' }}"
   href="{{ route('admin.pengajuan.diproses') }}">

    <span>

        <span class="dot blue"></span>

        Sedang Diproses

    </span>

    {{-- <span class="badge-count">
        5
    </span> --}}

</a>

    {{-- Dapat Diambil --}}
    <a class="submenu-item {{ request()->routeIs('admin.pengajuan.dapat-diambil') ? 'active' : '' }}"
        href="{{ route('admin.pengajuan.dapat-diambil') }}">

    <span>

    <span class="dot green"></span>

        Dapat Diambil

    </span>

    {{-- <span class="badge-count">

        18

    </span> --}}

</a>

    {{-- Ditolak --}}
    <a class="submenu-item {{ request()->routeIs('admin.pengajuan.ditolak') ? 'active' : '' }}" 
        href="{{ route('admin.pengajuan.ditolak') }}">

    <span>
        <span class="dot red"></span>
        Surat Ditolak
    </span>

    {{-- <span class="badge-count">2</span> --}}

</a>

    {{-- Selesai --}}
    <a class="submenu-item {{ request()->routeIs('admin.pengajuan.selesai') ? 'active' : '' }}" 
        href="{{ route('admin.pengajuan.selesai') }}">

    <span>
        <span class="dot dark-green"></span>
        Surat Selesai
    </span>

    {{-- <span class="badge-count">195</span> --}}

</a>

</div>
            <a href="{{ route('admin.profile') }}"
                class="{{ request()->routeIs('admin.profile') ? 'active' : '' }}">

                <i class="bi bi-person-fill"></i>
                Profil

            </a>

            <a href="#" class="navlink" onclick="document.getElementById('logoutForm').submit()">
                <i class="bi bi-box-arrow-left"></i>
                Logout
            </a>
            <form id="logoutForm" action="{{ route('logout') }}" method="POST" style="display:none">
                @csrf
            </form>
            
        </div>

    </aside>

    {{-- CONTENT --}}

    <section class="content">

    <div class="topbar">

        @if (isset($notifications))
                <!-- Notifikasi -->
                <div class="dropdown me-4">

                    <button class="btn border-0 position-relative p-0" data-bs-toggle="dropdown">
                        <i class="bi bi-bell fs-4"></i>
                        @if (count($notifications))
                            <span
                                class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">{{ count($notifications) }}</span>
                        @endif
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow rounded-4 p-2" style="width:560px;">

                        <li class="px-3 py-2">
                            <h6 class="fw-bold mb-0">Notifikasi</h6>
                            <small class="text-muted">
                                @if (count($notifications))
                                    {{ count($notifications) }} notifikasi terbaru
                                @endif
                            </small>
                        </li>

                        <li>
                            <hr class="my-2">
                        </li>

                        @if (count($notifications))
                            @foreach ($notifications as $notification)
                                <li class="my-1">
                                    <a href="{{ $notification->data['redirect_url'] }}?nid={{ $notification->id }}"
                                        class="dropdown-item rounded-3 py-2 d-flex align-items-start gap-3">
                                        <div class="bg-warning bg-opacity-10 rounded-circle p-2">
                                            <i class="bi bi-file-earmark-text text-warning fs-5"></i>
                                        </div>
                                        <div>
                                            <div class="fw-semibold text-truncate" style="max-width: 460px;">
                                                {{ $notification->data['message'] ?? '' }}</div>
                                            <small
                                                class="text-muted d-block">({{ $notification->data['study_program_name'] ?? '' }})
                                                {{ $notification->data['student_name'] ?? '' }}</small>
                                            <small class="text-muted">{{ $notification->created_at_readable }}</small>
                                        </div>
                                    </a>
                                </li>
                            @endforeach
                        @else
                            Tidak ada notifikasi.
                        @endif

                        {{-- <li>
        <a href="#" class="dropdown-item rounded-4 p-3 d-flex align-items-start gap-3">

            <div class="rounded-circle d-flex align-items-center justify-content-center"
                 style="width:48px;height:48px;background:#EEF4FF;">

                <i class="bi bi-file-earmark-text text-primary fs-5"></i>

            </div>

            <div>

                <div class="fw-semibold">
                    Dwi Ratna Amelia
                </div>

                <small class="text-muted d-block">
                    Mengajukan Surat PKL
                </small>

                <small style="color:#0d6efd;">
                    3 menit lalu
                </small>


            </div>

        </a>
    </li>

    <li>
        <a href="#" class="dropdown-item rounded-4 p-3 d-flex align-items-start gap-3">

            <div class="rounded-circle d-flex align-items-center justify-content-center"
                style="width:48px;height:48px;background:#EEF4FF;">

                <i class="bi bi-file-earmark-text text-primary fs-5"></i>

            </div>

            <div>

                <div class="fw-semibold">
                    Alya Putri
                </div>

                <small class="text-muted d-block">
                    Mengajukan Survey Tugas Akhir
                </small>

                <small style="color:#0d6efd;">
                    15 menit lalu
                </small>

            </div>

        </a>
    </li>

    <li>
        <a href="#" class="dropdown-item rounded-4 p-3 d-flex align-items-start gap-3">

            <div class="rounded-circle d-flex align-items-center justify-content-center"
                style="width:48px;height:48px;background:#EEF4FF;">

                <i class="bi bi-file-earmark-text text-primary fs-5"></i>

            </div>

            <div>

                <div class="fw-semibold">
                    Budi Santoso
                </div>

                <small class="text-muted d-block">
                    Mengajukan Observasi Tugas Akhir
                </small>

               <small style="color:#0d6efd;">
                    35 menit lalu
                </small>

            </div>

        </a>
    </li>

    <li><hr class="my-2"></li>

    <li class="px-2 pb-2">

        <button
            type="button"
            class="btn btn-primary w-100 rounded-3 fw-semibold"
            onclick="window.location.href='{{ route('admin.pengajuan.menunggu') }}'">

            Lihat Semua

        </button>

    </li> --}}

                    </ul>

                </div>
            @endif
        <!-- Profile -->
        <div class="profile">

            <div class="profile-avatar">
                <i class="bi bi-person-circle"></i>
            </div>

            <div>

                <div class="profile-name">{{ Auth::user()->name }}</div>
                <div class="profile-role">Admin</div>

            </div>

        </div>

    </div>

    <div class="page-content">

        @yield('content')

    </div>

</section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>

</html>