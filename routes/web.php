<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PrototypeController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SubmissionController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Landing Page
|--------------------------------------------------------------------------
*/

Route::get('/', [PrototypeController::class, 'landing'])->name('landing');


Route::middleware('guest')->group(function () {
    Route::get('/daftar', [AuthController::class, 'register'])->name('register');
    Route::post('/daftar', [AuthController::class, 'registerSubmit'])->name('registerSubmit');
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'loginSubmit'])->middleware(['throttle:5,1'])->name('loginSubmit');

    Route::get('/admin/login', [AuthController::class, 'loginAdmin'])->name('admin.login');
});

Route::get('/lupa-kata-sandi', [AuthController::class, 'forgot'])->name('forgot');
Route::post('/lupa-kata-sandi', [AuthController::class, 'forgotSubmit'])->name('forgotSubmit');
Route::get('/atur-ulang-kata-sandi', [AuthController::class, 'reset'])->name('reset');
Route::post('/atur-ulang-kata-sandi', [AuthController::class, 'resetSubmit'])->name('resetSubmit');

Route::middleware('authenticated')->group(function () {
    Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/{id}/read', [NotificationController::class, 'read'])->name('notifications.read');

    Route::middleware('student')->group(function () {
        Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');

        Route::get('/profile', [UserController::class, 'profile'])->name('profile');
        Route::put('/profile/update', [UserController::class, 'updateProfile']);

        Route::get('/ajukan-surat', [SubmissionController::class, 'ajukanSurat'])->name('pengajuan.ajukan-surat');
        Route::get('/pengajuan/{type}', [SubmissionController::class, 'pengajuan'])->name('pengajuan');
        Route::post('/pengajuan/{type}', [SubmissionController::class, 'pengajuanSubmit'])->name('pengajuan.submit');
        Route::get('/pengajuan/surat/{number}', [SubmissionController::class, 'detailSurat'])->name('pengajuan.detail-surat');
        Route::get('/surat-saya', [SubmissionController::class, 'suratSaya'])->name('surat-saya');
    });

    Route::middleware('admin')->group(function () {
        Route::get('/admin/dashboard', [AdminController::class, 'adminDashboard'])->name('admin.dashboard');

        Route::get('/admin/profile', [AdminController::class, 'adminProfile'])->name('admin.profile');
        Route::put('/admin/profile/update', [AdminController::class, 'updateAdminProfile']);

        Route::get('/admin/pengajuan/menunggu', [AdminController::class, 'pengajuanMenunggu'])->name('admin.pengajuan.menunggu');
        Route::get('/admin/pengajuan/diproses', [AdminController::class, 'pengajuanDiproses'])->name('admin.pengajuan.diproses');
        Route::get('/admin/pengajuan/dapat-diambil', [AdminController::class,  'pengajuanDapatDiambil'])->name('admin.pengajuan.dapat-diambil');
        Route::get('/admin/pengajuan/selesai', [AdminController::class, 'pengajuanSelesai'])->name('admin.pengajuan.selesai');
        Route::get('/admin/pengajuan/ditolak', [AdminController::class, 'pengajuanDitolak'])->name('admin.pengajuan.ditolak');

        Route::get('/admin/pengajuan/surat/{number}', [AdminController::class, 'detailPengajuanSurat'])->name('admin.pengajuan.detailPengajuanSurat');
        Route::post('/admin/pengajuan/surat/{number}/proceed', [AdminController::class, 'prosesPengajuanSurat'])->name('admin.pengajuan.prosesPengajuanSurat');
        Route::get('/admin/pengajuan/surat/{number}/preview', [AdminController::class, 'previewSurat'])->name('admin.pengajuan.previewSurat');
        Route::post('/admin/pengajuan/surat/{number}/print', [AdminController::class, 'printSurat'])->name('admin.pengajuan.printSurat');
        Route::post('/admin/pengajuan/surat/{number}/finish', [AdminController::class, 'ambilSurat'])->name('admin.pengajuan.ambilSurat');
        Route::post('/admin/pengajuan/surat/{number}/reject', [AdminController::class, 'tolakPengajuanSurat'])->name('admin.pengajuan.tolakPengajuanSurat');

        Route::get('/admin/mahasiswa', [StudentController::class, 'index'])->name('admin.mahasiswa');
        Route::post('/admin/mahasiswa', [StudentController::class, 'create']);
        Route::put('/admin/mahasiswa/{id}', [StudentController::class, 'update']);
        Route::delete('/admin/mahasiswa/{id}', [StudentController::class, 'delete']);
        Route::post('/admin/mahasiswa/{id}/reset-password', [StudentController::class, 'resetPassword']);
    });
});

/*
|--------------------------------------------------------------------------
| Form Surat
|--------------------------------------------------------------------------
*/
Route::get('/form-mata-kuliah', function () {
    return view('app.form-mata-kuliah');
})->name('form-mata-kuliah');

Route::get('/form-observasi', function () {
    return view('app.form-observasi');
})->name('form-observasi');

Route::get('/form-pkl', function () {
    return view('app.form-pkl');
})->name('form-pkl');

Route::get('/form-survey-ta', function () {
    return view('app.form-survey-ta');
})->name('form-survey-ta');

Route::get('/admin/pengajuan/detail-menunggu/{id}', function ($id) {

    $pengajuan = [

        'id' => $id,

        'nim' => 'E41220092',

        'nama' => 'Dwi Ratna Amelia',

        'jenis_surat' => 'Pengajuan PKL',

        'tanggal' => '19 Mei 2026',

        'status' => 'menunggu',

        'anggota' => [

            [
                'nama' => 'Dwi Ratna Amelia'
            ],

            [
                'nama' => 'Alya Putri'
            ],

        ],

    ];

    return view('admin.pengajuan.detail-menunggu', compact('pengajuan'));
})->name('admin.pengajuan.detail-menunggu');

Route::get('/admin/pengajuan/detail-dapat-diambil/{id}', function ($id) {

    $pengajuan = [

        'id' => $id,
        'nim' => 'E41220092',
        'nama' => 'Dwi Ratna Amelia',
        'prodi' => 'TIF',
        'jenis_surat' => 'Survey Tugas Akhir',
        'tanggal' => '20 Mei 2026',
        'status' => 'dapat-diambil',

        'anggota' => [

            [
                'nama' => 'Dwi Ratna Amelia',
                'nim' => 'E41220092',
            ],

            [
                'nama' => 'Alya Putri',
                'nim' => 'E41220093',
            ],

        ],

    ];

    return view(
        'admin.pengajuan.detail-dapat-diambil',
        compact('pengajuan')
    );
})->name('admin.pengajuan.detail-dapat-diambil');

Route::get('/admin/pengajuan/detail-selesai/{id}', function ($id) {

    $pengajuan = [

        'id' => $id,

        'nim' => 'E41220092',

        'nama' => 'Dwi Ratna Amelia',

        'prodi' => 'TIF',

        'jenis_surat' => 'Survey Tugas Akhir',

        'tanggal' => '20 Mei 2026',

        'status' => 'selesai',

        'anggota' => [

            [
                'nama' => 'Dwi Ratna Amelia',
                'nim' => 'E41220092',
            ],

            [
                'nama' => 'Alya Putri',
                'nim' => 'E41220093',
            ],

        ],

    ];

    return view(
        'admin.pengajuan.detail-selesai',
        compact('pengajuan')
    );
})->name('admin.pengajuan.detail-selesai');

Route::get('/admin/pengajuan/preview/{id}', function ($id) {

    return view('admin.pengajuan.preview');
})->name('admin.pengajuan.preview');


// Route::middleware('auth')->group(function () {
//     Route::get('/dashboard', function () {
//         $user = [
//             'name' => 'Alya'
//         ];

//         $stats = [
//             'pengajuan' => 3,
//             'diproses' => 2,
//             'selesai' => 1
//         ];

//         $table = [
//             [
//                 'no' => 1,
//                 'jenis' => 'Pengajuan PKL',
//                 'tanggal' => '01-02-2026',
//                 'status' => 'Selesai'
//             ],
//             [
//                 'no' => 2,
//                 'jenis' => 'Survey Tugas Akhir',
//                 'tanggal' => '11-02-2026',
//                 'status' => 'Diproses'
//             ],
//         ];

//         return view('app.dashboard', compact('user', 'stats', 'table'));
//     })->name('dashboard');
// });
