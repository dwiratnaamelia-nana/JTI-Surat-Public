<?php

return [
    'user_forgot_password' => [
        'subject' => "Permintaan Reset Kata Sandi",
        'greeting' => "Hai :user_name,",
        'message' => "Anda memberi tahu kami bahwa Anda lupa kata sandi Anda.<br>Klik tombol di bawah ini untuk mengatur ulang kata sandi Anda. Jika Anda tidak meminta pengaturan ulang kata sandi, abaikan saja email ini; kata sandi Anda tidak akan berubah.",
        'reset_password' => "Reset kata sandi",
        'link_will_expired' => "Tautan tersebut akan kedaluwarsa dalam 30 menit.",
    ],
    'user_reset_password' => [
        "subject" => "Kata Sandi Anda Telah Diubah",
        "greeting" => "Hai :user_name,",
        "message" => "Email ini untuk mengkonfirmasi bahwa kata sandi akun Anda telah berhasil diubah. Jika Anda tidak meminta pengaturan ulang kata sandi, silakan hubungi kami segera.",
    ],
    'user_submission_rejected' => [
        "notification_message" => "Pengajuan Surat :type_label Ditolak",
        "subject" => "Pengajuan Surat :type_label (#:number) Ditolak",
        "greeting" => "Hai :user_name,",
        "message" => 'Pengajuan surat <strong>:type_label</strong> dengan nomor <strong>#:number</strong> Anda telah <strong style="color:#FF3B30">DITOLAK</strong> oleh admin.',
        "rejection_reason" => "Alasan Penolakan",
    ],
    'user_submission_on_process' => [
        "notification_message" => "Surat :type_label Sedang Diproses",
        "subject" => "Pengajuan Surat :type_label (#:number) Sedang Diproses",
        "greeting" => "Hai :user_name,",
        "message" => 'Pengajuan surat <strong>:type_label</strong> dengan nomor <strong>#:number</strong> Anda sedang <strong style="color:#2196F3">DIPROSES</strong> oleh admin.',
    ],
    'user_submission_printed' => [
        "notification_message" => "Surat :type_label Telah Dicetak",
        "subject" => "Pengajuan Surat :type_label (#:number) Telah Dicetak",
        "greeting" => "Hai :user_name,",
        "message" => 'Pengajuan surat <strong>:type_label</strong> dengan nomor <strong>#:number</strong> Anda telah <strong style="color:#22C55E">DICETAK</strong> oleh admin. <br/>Anda sudah bisa mengambilnya sekarang.',
    ],
    'admin_submission_created' => [
        "notification_message" => "Pengajuan :type_label Baru Saja Dibuat",
        "subject" => "Pengajuan Surat Baru: :type_label (#:number)",
        "greeting" => "Hai :admin_name,",
        "message" => 'Ada pengajuan surat <strong>:type_label</strong> dengan nomor <strong>#:number</strong> yang baru saja dibuat oleh :user_name dari prodi :study_program_name. <br/>Silakan proses sekarang.',
    ],
    "or" => "Atau",
    "paste_link_to_browser" => "Jika tombol di atas tidak berfungsi, tempel tautan ini ke URL web browser Anda:",
    "closing" => "Salam,<br>JTI Surat",
    "view_detail" => "Lihat Detail",
    "proceed_submission" => "Proses Pengajuan",
];
