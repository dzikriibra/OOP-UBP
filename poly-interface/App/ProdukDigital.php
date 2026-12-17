<?php

namespace App;

class ProdukDigital extends Produk
{
    protected $ukuranFileMB;

    public function __construct($kode, $nama, $harga, $stok, $ukuranFileMB)
    {
        parent::__construct($kode, $nama, $harga, $stok);
        $this->setUkuranFileMB($ukuranFileMB);
    }

    public function getUkuranFileMB()
    {
        return $this->ukuranFileMB;
    }

    public function setUkuranFileMB($ukuranFileMB)
    {
        if ($ukuranFileMB >= 0) {
            $this->ukuranFileMB = $ukuranFileMB;
        } else {
            echo "[WARNING] Ukuran file tidak boleh negatif!\n";
        }
    }

    public function tampilkanInfo()
    {
        parent::tampilkanInfo();
        echo "Ukuran File: " . $this->ukuranFileMB . " MB\n";
    }
}