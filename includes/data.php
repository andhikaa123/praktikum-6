
<?php
// ============================================
// DATA TOKO
// ============================================

$namaToko = "Warung Digital Bali";

// ============================================
// DATA PRODUK
// ============================================

$produk = [
    "kopi" => [
        "nama" => "Kopi Bali",
        "harga" => 60000,
        "diskon" => 0,
        "stok" => 10,
        "ikon" => "☕"
    ],

    "pie" => [
        "nama" => "Pie Susu",
        "harga" => 35250,
        "diskon" => 0,
        "stok" => 10,
        "ikon" => "🥧"
    ],

    "endek" => [
        "nama" => "Kain Endek Motif Cepuk",
        "harga" => 50000,
        "diskon" => 0,
        "stok" => 3,
        "ikon" => "🧵"
    ],

    "sambal" => [
        "nama" => "Sambal Matah",
        "harga" => 25000,
        "diskon" => 0,
        "stok" => 10,
        "ikon" => "🌶️"
    ],

    "kopi-susu" => [
        "nama" => "Kopi Susu",
        "harga" => 30000,
        "diskon" => 0,
        "stok" => 10,
        "ikon" => "🥤"
    ]
];

// ============================================
// DATA PENGGUNA
// PASSWORD DISIMPAN DALAM BENTUK HASH
// ============================================

$pengguna = [
    "admin" => [
        "nama" => "Admin Toko",
        "password" => '$2y$10$3UEphsaJssIy7ukPL0G47eF5QdUqkX/u0KcBOTfjZB9qbl2435SZ2'
    ],

    "ayu" => [
        "nama" => "Putu Ayu",
        "password" => '$2y$10$bOdYxudqSySIIhY7AnrYyuLMkrTxpE6jEybgmTAHSJr48ajdv1WxS'
    ]
];
