<?php

namespace App;

class Produk implements DapatDitampilkan
{
    public const PAJAK = 0.11;

    protected $kode;
    protected $nama;
    protected $harga;
    protected $stok;

    public function __construct($kode, $nama, $harga, $stok)
    {
        $this->kode = $kode;
        $this->nama = $nama;
        $this->setHarga($harga);
        $this->setStok($stok);
        echo "[INFO] Objek produk '{$this->nama}' berhasil dibuat.\n";
    }

    public function getKode()
    {
        return $this->kode;
    }

    public function getNama()
    {
        return $this->nama;
    }

    public function setNama($nama)
    {
        if (!empty(trim($nama))) {
            $this->nama = $nama;
        }
    }

    public function getHarga()
    {
        return $this->harga;
    }

    public function setHarga($harga)
    {
        if ($harga >= 0) {
            $this->harga = $harga;
        } else {
            echo "[WARNING] Harga tidak boleh negatif!\n";
        }
    }

    public function getStok()
    {
        return $this->stok;
    }

    public function setStok($stok)
    {
        if ($stok >= 0) {
            $this->stok = $stok;
        } else {
            echo "[WARNING] Stok tidak boleh negatif!\n";
        }
    }

    public function hitungTotalSetelahPajak()
    {
        $totalPajak = $this->harga * self::PAJAK;
        return $this->harga + $totalPajak;
    }

    public function tampilkanInfo()
    {
        echo "Kode: " . $this->kode . "\n";
        echo "Produk: " . $this->nama . "\n";
        echo "Harga: Rp" . number_format($this->harga, 0, ',', '.') . "\n";
        echo "Stok: " . $this->stok . "\n";
        echo "Pajak: " . (self::PAJAK * 100) . "%\n";
        echo "Total harga setelah pajak: Rp" . number_format($this->hitungTotalSetelahPajak(), 0, ',', '.') . "\n";
    }

    public static function getInfoKategori()
    {
        echo "Kategori: Elektronik & Gadget\n";
    }

    public function __destruct()
    {
        echo "[INFO] Objek produk '{$this->nama}' dihapus dari memori.\n";
    }
}