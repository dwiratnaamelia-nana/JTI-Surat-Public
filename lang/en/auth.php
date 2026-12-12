<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Authentication Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines are used during authentication for various
    | messages that we need to display to the user. You are free to modify
    | these language lines according to your application's requirements.
    |
    */

    'failed' => 'These credentials do not match our records.',
    'password' => 'The provided password is incorrect.',
    'throttle' => 'Too many login attempts. Please try again in :seconds seconds.',

    'login' => [
        'incorrect_email_or_password' => "Email atau kata sandi yang Anda masukkan salah atau akun tersebut tidak ada."
    ],
    'register' => [
        'registered' => "Anda telah berhasil mendaftar. Sekarang Anda dapat masuk ke akun Anda.",
    ],
    "forgot_password" => [
        'not_found_by_email' => "Kami tidak dapat menemukan akun yang terkait dengan alamat email yang Anda masukkan.",
        'reset_password_email_sent' => "Kami telah mengirimkan email pengaturan ulang kata sandi. Silakan periksa kotak masuk Anda dan klik tautan untuk mengubah kata sandi Anda.",
        'already_sent_reset_password_email' => "Kami telah mengirimkan email pengaturan ulang kata sandi. Silakan periksa kotak masuk Anda dan klik tautan untuk mengubah kata sandi Anda. Anda dapat meminta pengaturan ulang kata sandi lagi dalam waktu :cooldown_time."
    ],
    "reset_password" => [
        "password_changed" => "Kata sandi Anda telah diubah. Sekarang Anda dapat masuk dengan kata sandi baru.",
    ],
    "invalid_token" => "Maaf, kami tidak dapat memverifikasi identitas Anda. Token verifikasi Anda tidak cocok atau tidak valid.",
    "resource_does_not_match" => "Kami tidak dapat mencocokkan data dengan token yang Anda berikan.",
];
