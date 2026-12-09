<?php

return [
    'app_name' => 'trans family dashboard',
    'timezone' => 'Asia/Jakarta',
    'debug'    => true,   // set false saat dipakai sungguhan agar pesan error tidak tampil

    'db' => [
        'host'    => '127.0.0.1',
        'port'    => 3306,
        'name'    => 'transfamily_dashboard',
        'user'    => 'root',
        'pass'    => '',
        'charset' => 'utf8mb4',
    ],

    // Daftar pilihan (divalidasi di ContentController)
    'lists' => [
        'platforms' => ['Instagram', 'TikTok', 'Facebook', 'WhatsApp Status', 'YouTube', 'Website/Blog', 'Google Business Profile'],
        'pillars'   => ['Produk Showcase', 'Behind the Scenes', 'Edukasi & Tips', 'Promo & Penawaran', 'Testimoni Pelanggan', 'Momen & Hari Besar'],
        'statuses'  => ['Ide', 'Brief', 'Produksi', 'Review', 'Siap Tayang', 'Published'],
    ],

    // Saran hashtag cepat di form konten
    'hashtag_suggestions' => ['transfamily', 'kuehomemade', 'kueulangtahun', 'kuekering', 'brownies', 'cupcake', 'pesanantar', 'hampersnatal', 'bakerylokal', 'kuecustom'],
];
