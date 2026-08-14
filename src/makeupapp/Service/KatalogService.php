<?php
// Namespace benar sesuai folder: src/makeupapp/Service
namespace src\makeupapp\Service;

// Import class Produk dari namespace Entity
use src\makeupapp\Entity\Produk;

/**
 * Service Class: KatalogService
 */
class KatalogService
{
    /**
     * Menghitung harga setelah diskon 15% untuk produk >= 200.000
     */
    public function hitungDiskon(Produk $produk): float
    {
        $harga = $produk->getHargaDasar();

        if ($harga >= 200000) {
            return $harga * 0.85;
        }

        return $harga;
    }
}
