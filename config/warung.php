<?php

return [

    /*
    | Passkey untuk masuk halaman admin (/admin).
    | Isi di file .env:  ADMIN_PASSKEY=isi-passkey-kamu
    */
    'admin_passkey' => env('ADMIN_PASSKEY', ''),

    /*
    | Kelipatan tombol + dan - untuk menu "beli berapa pun" (dalam Rupiah).
    */
    'flex_step' => 1000,

    /*
    | Nilai awal pengaturan warung. Semuanya bisa diubah dari
    | halaman admin > Pengaturan (tersimpan di database).
    */
    'defaults' => [
        'name'          => 'Warung Pagi',
        'tagline'       => 'Sarapan Hangat, Harga Bersahabat!',
        'whatsapp'      => env('WARUNG_WA', '6281330551433'),
        'address'       => 'Tulis alamat warung kamu di sini',
        'maps_url'      => '',
        'open'          => '04:00',
        'close'         => '07:00',
        'announcement'  => '',
        'delivery_note' => 'Jarak dekat diantar gratis, tidak perlu repot. Jarak lebih jauh kami konfirmasi lewat WhatsApp.',
    ],

    'categories' => [
        'bubur'    => ['label' => 'Bubur',        'icon' => '🥣'],
        'sayur'    => ['label' => 'Sayur Matang', 'icon' => '🥬'],
        'gorengan' => ['label' => 'Gorengan',     'icon' => '🍤'],
        'lauk'     => ['label' => 'Lauk',         'icon' => '🍗'],
    ],

    /* Pilihan satuan di form menu (admin boleh mengetik satuan lain). */
    'units' => ['porsi', 'bungkus', 'mangkok', 'biji', 'potong', 'butir', 'buah', 'ikat', 'plastik', 'gelas'],
];
