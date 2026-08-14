<?php
// Namespace harus sama dengan Produk & Lipstik
namespace src\makeupapp\Entity;

/**
 * Child Class: Foundation
 * Mewarisi properti dan metode dari Produk
 */
class Foundation extends Produk
{
    private string $shade;
    private string $coverage; // Light, Medium, Full

    public function __construct(
        string $nama,
        float  $harga,
        string $brand,
        string $sku,
        string $shade,
        string $coverage
    ) {
        // Panggil constructor Produk
        parent::__construct($nama, $harga, $brand, $sku);

        $this->shade = $shade;
        $this->coverage = $coverage;
    }

    /**
     * Mengambil informasi shade foundation
     */
    public function getShade(): string
    {
        return $this->shade;
    }

    /**
     * Mengambil tipe coverage foundation
     */
    public function getCoverage(): string
    {
        return $this->coverage;
    }

    /**
     * Menghitung harga setelah ditambah PPN 10%
     */
    public function hitungHargaPajak(): float
    {
        // Properti $harga adalah protected → aman diakses di child class
        return $this->harga * 1.10;
    }
}
