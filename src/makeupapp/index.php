<?php

// Gunakan namespace sesuai struktur /src/makeupapp/*
use src\makeupapp\Entity\Lipstik;
use src\makeupapp\Entity\Foundation;
use src\makeupapp\Service\KatalogService;

/**
 * Autoloader sederhana untuk namespace App\
 * Memetakan ke direktori src/
 */
spl_autoload_register(function ($className) {

    $prefix = 'App\\';
    $base_dir = __DIR__ . '/src/';

    // Pastikan class memakai prefix App\
    $len = strlen($prefix);
    if (strncmp($prefix, $className, $len) !== 0) {
        return;
    }

    // Ambil sisa namespace setelah App\
    $relative_class = substr($className, $len);

    // Ubah \ menjadi /
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});


// =======================================================
// 1. Inisialisasi Objek Produk (Child Class)
// =======================================================

// Lipstik (harga > 200.000 → dapat diskon)
$lipstik1 = new Lipstik(
    "ColorStay Liquid Lipstick",
    250000.00,
    "Revlon",
    "LSTK001",
    "Red Velvet",
    "Matte"
);

// Foundation (harga < 200.000 → tidak dapat diskon)
$foundation1 = new Foundation(
    "Fit Me Matte + Poreless",
    185000.00,
    "Maybelline",
    "FND005",
    "Warm Nude 128",
    "Medium"
);


// =======================================================
// 2. Inisialisasi Service
// =======================================================
$katalogService = new KatalogService();

echo "===============================================\n";
echo "   Katalog Produk Kecantikan (PHP OOP)\n";
echo "===============================================\n\n";


// =======================================================
// Produk 1: Lipstik
// =======================================================
echo "--- Produk 1: Lipstik ---\n";
echo "Nama Produk: " . $lipstik1->getNama() . "\n";
echo "Harga Dasar: Rp " . number_format($lipstik1->getHargaDasar(), 0, ',', '.') . "\n";
echo "Detail Produk: " . $lipstik1->getDetailProduk() . "\n";

$hargaDiskon1 = $katalogService->hitungDiskon($lipstik1);
echo "Harga Setelah Diskon 15%: Rp " . number_format($hargaDiskon1, 0, ',', '.') . "\n\n";


// =======================================================
// Produk 2: Foundation
// =======================================================
echo "--- Produk 2: Foundation ---\n";
echo "Nama Produk: " . $foundation1->getNama() . "\n";
echo "Harga Dasar: Rp " . number_format($foundation1->getHargaDasar(), 0, ',', '.') . "\n";
echo "Shade: " . $foundation1->getShade() . "\n";

$hargaPajak = $foundation1->hitungHargaPajak();
echo "Harga dengan PPN 10%: Rp " . number_format($hargaPajak, 0, ',', '.') . "\n";

$hargaDiskon2 = $katalogService->hitungDiskon($foundation1);
echo "Harga Setelah Diskon 15%: Rp " . number_format($hargaDiskon2, 0, ',', '.') . "\n";

echo "\n===============================================\n";
