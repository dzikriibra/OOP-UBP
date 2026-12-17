<?php

use App\DapatDitampilkan;
use App\Produk;
use App\ProdukDigital;

require_once 'App/DapatDitampilkan.php';
require_once 'App/Produk.php';
require_once 'App/ProdukDigital.php';

function cetakDetailItem(DapatDitampilkan $item)
{
    $item->tampilkanInfo();
    echo "----------------------------------------\n";
}

Produk::getInfoKategori();
echo "----------------------------------------\n";

$produkLaptop = new Produk("P001", "Laptop", 10000000, 5);
$produkSoftware = new ProdukDigital("D001", "Lisensi OS Pro", 1500000, 99, 4500);
echo "----------------------------------------\n";

$daftarItem = [$produkLaptop, $produkSoftware];
foreach ($daftarItem as $item) {
    cetakDetailItem($item);
}