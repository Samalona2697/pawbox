<?php

return [

    /*
    | Jenis hewan yang dilayani. Key dipakai di URL (/paket/kucing).
    */
    'pets' => [
        'kucing' => ['name' => 'Kucing', 'image' => 'images/pets/kucing.svg', 'tint' => '#e9e2da'],
        'anjing' => ['name' => 'Anjing', 'image' => 'images/pets/anjing.svg', 'tint' => '#f3e1c6'],
        'burung' => ['name' => 'Burung', 'image' => 'images/pets/burung.svg', 'tint' => '#f4e6bf'],
        'ikan' => ['name' => 'Ikan', 'image' => 'images/pets/ikan.svg', 'tint' => '#dfecee'],
        'kelinci' => ['name' => 'Kelinci', 'image' => 'images/pets/kelinci.svg', 'tint' => '#f2e3d2'],
        'marmot' => ['name' => 'Marmot', 'image' => 'images/pets/marmot.svg', 'tint' => '#f1dccb'],
    ],

    'tiers' => [
        'basic' => ['name' => 'Basic Box', 'badge' => 'Paket Pemula'],
        'happy' => ['name' => 'Happy Box', 'badge' => 'Pilihan Terbaik'],
        'premium' => ['name' => 'Premium Box', 'badge' => 'Paket Premium'],
    ],

    /*
    | Lama langganan (bulan) => diskon persen untuk biaya paket.
    | Selama durasi ini box dikirim otomatis setiap bulan.
    */
    'durations' => [
        1 => 0,
        3 => 5,
        6 => 10,
        12 => 15,
    ],

    'tax_rate' => 0.10,

    'shipping_methods' => [
        'regular' => ['name' => 'Regular', 'description' => 'Estimasi 1 hari', 'cost' => 0],
        'express' => ['name' => 'Express', 'description' => 'Sampai di hari yang sama', 'cost' => 15000],
    ],

    'courier' => 'SiCepat Best Premium',

    /*
    | Metode pembayaran yang ditampilkan. Integrasi gateway sungguhan
    | (Midtrans/Xendit/dll.) dipasang belakangan lewat App\Services\Payment.
    */
    'payment_methods' => [
        'qris' => ['name' => 'QRIS', 'group' => 'qris', 'logo' => 'images/qris.png'],
        'va' => ['name' => 'Virtual Account', 'group' => 'va', 'logo' => 'images/bank-va.png'],
        'bca' => ['name' => 'BCA', 'group' => 'bank', 'logo' => 'images/bank-bca.png'],
        'mandiri' => ['name' => 'Mandiri', 'group' => 'bank', 'logo' => 'images/bank-mandiri.png'],
        'bni' => ['name' => 'BNI', 'group' => 'bank', 'logo' => 'images/bank-bni.png'],
    ],
];
