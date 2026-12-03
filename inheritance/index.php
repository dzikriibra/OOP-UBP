<?php

use App\Produk;
use App\ProdukDigital;

require_once 'App/Produk.php';
require_once 'App/ProdukDigital.php';

Produk::getInfoKategori();
echo "----------------------------------------\n";

$produkLaptop = new Produk("P001", "Laptop", 10000000, 5);
$produkLaptop->tampilkanInfo();
echo "----------------------------------------\n";

$produkSoftware = new ProdukDigital("D001", "Lisensi OS Pro", 1500000, 99, 4500);
$produkSoftware->tampilkanInfo();
echo "----------------------------------------\n";

?>