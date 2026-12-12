<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PrototypeController extends Controller
{
    public function landing()
    {
        $jenis = [
            ['title'=>'Surat Pengantar PKL/Magang','desc'=>'Digunakan untuk pengajuan PKL/magang.'],
            ['title'=>'Surat Izin Penelitian','desc'=>'Digunakan untuk mahasiswa yang melakukan penelitian.'],
            ['title'=>'Surat Keterangan Aktif','desc'=>'Digunakan untuk keperluan akademik dan administrasi.'],
            ['title'=>'Surat Rekomendasi','desc'=>'Digunakan untuk pendukung kegiatan akademik/non-akademik.'],
        ];
        return view('pages.landing', compact('jenis'));
    }

    // Auth prototype (tanpa backend)

    public function dashboard()
    {
        $user = ['name' => 'Alya'];

        $stats = [
            'pengajuan' => 3,
            'diproses' => 2,
            'selesai' => 1,
        ];

        $table = [
            ['no'=>1,'jenis'=>'Surat Pengantar Magang','tanggal'=>'01-02-2026','status'=>'Selesai'],
            ['no'=>2,'jenis'=>'Surat Pengantar Magang','tanggal'=>'11-02-2026','status'=>'Diproses'],
        ];

        return view('app.dashboard', compact('user','stats','table'));
    }
}