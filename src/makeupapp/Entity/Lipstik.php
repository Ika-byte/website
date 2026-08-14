<?php
// Namespace harus sama dengan Produk.php
namespace src\makeupapp\Entity;

/**
 * Child Class: Lipstik
 * Mewarisi properti dan metode dari Produk
 */
class Lipstik extends Produk
{
    private string $warna;
    private string $finishing; // Matte, Glossy, Satin

    public function __construct(
        string $nama,
        float  $harga,
        string $brand,
        string $sku,
        string $warna,
        string $finishing
    ) {
        // Memanggil constructor Produk
        parent::__construct($nama, $harga, $brand, $sku);

        $this->warna = $warna;
        $this->finishing = $finishing;
    }

    /**
     * Mengembalikan detail spesifik produk lipstik
     */
    public function getDetailProduk(): string
    {
        return "Jenis: Lipstik, Warna: {$this->warna}, Finishing: {$this->finishing}";
    }
}
