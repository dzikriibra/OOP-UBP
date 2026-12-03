<?php

use App\Produk;

require_once 'App/Produk.php';

Produk::getInfoKategori();
echo "----------------------------------------\n";

$produkLaptop = new Produk("P001", "Laptop", 10000000, 5);
echo "----------------------------------------\n";

$produkLaptop->tampilkanInfo();
echo "----------------------------------------\n";

$produkLaptop->setHarga(11500000);
$produkLaptop->setHarga(-500); 
echo "Harga terbaru ({$produkLaptop->getNama()}): Rp" . number_format($produkLaptop->getHarga(), 0, ',', '.') . "\n";
echo "----------------------------------------\n";

?>