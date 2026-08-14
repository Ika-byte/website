<?php
// Namespace harus sesuai dengan struktur folder: src/makeupapp/Entity
namespace src\makeupapp\Entity;

/**
 * Parent Class: Produk
 * Entitas dasar untuk semua produk make-up.
 */
class Produk
{
    // Properti protected dapat diakses oleh kelas turunan (Lipstik, Foundation)
    protected string $nama;
    protected float $harga;
    protected string $brand;
    protected string $sku; // Stock Keeping Unit

    public function __construct(string $nama, float $harga, string $brand, string $sku)
    {
        $this->nama = $nama;
        $this->harga = $harga;
        $this->brand = $brand;
        $this->sku = $sku;
    }

    /**
     * Mengambil nama produk
     */
    public function getNama(): string
    {
        return $this->nama;
    }

    /**
     * Mengambil harga dasar produk
     */
    public function getHargaDasar(): float
    {
        return $this->harga;
    }
}
