<?php

// config/contact.php
// Semua data halaman Kontak ada di sini. Ganti nilai CONTOH dengan data asli Nature Eden.

return [
    // Format internasional tanpa + dan tanpa 0 di depan
    'whatsapp'      => '6281212823970',
    'whatsapp_show' => '+62 812-1282-3970',
    'wa_message'    => 'Halo Admin Nature Eden, saya mau konsultasi gratis seputar batu permata & lelang.',

    // CONTOH: ganti dengan asli
    'email'  => 'halo@natureeden.id',
    'status' => 'Admin online · biasanya membalas dalam 15 menit',

    // key harus salah satu: instagram, tiktok, youtube
    'socials' => [
        ['key' => 'instagram', 'name' => 'Instagram', 'handle' => '@natureeden.id',   'url' => 'https://instagram.com/natureeden.id'],
        ['key' => 'tiktok',    'name' => 'TikTok',    'handle' => '@natureeden.id',   'url' => 'https://tiktok.com/@natureeden.id'],
        ['key' => 'youtube',   'name' => 'YouTube',   'handle' => 'Nature Eden Gems', 'url' => 'https://youtube.com/@natureeden'],
    ],

    'hours' => [
        ['Senin – Jumat', '09.00 – 20.00 WIB'],
        ['Sabtu',         '09.00 – 17.00 WIB'],
        ['Minggu',        'Libur'],
    ],

    'address'      => ['Jl. Contoh No. 12', 'Kota, Provinsi 40000'],
    'address_note' => 'Kunjungan dengan janji temu',
];