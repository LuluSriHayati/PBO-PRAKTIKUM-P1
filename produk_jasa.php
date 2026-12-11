<?php

//panggil file PropertyConstant
require_once('./Jasa.php');
require_once('./VirtualAccount.php');
require_once('./Qris.php');

use pbo\marketplace\Jasa;
use pbo\marketplace\VirtualAccount;
use pbo\marketplace\Qris;

//object
$produk = new Jasa();

$produk->setKode("P0001")->setNama("Leptop")->setHarga(10000000)->setStok(5);
//hitung pajak
//$pajak = Produk::PAJAK * 100;
//$jumlahPajak = $produk->harga * Produk::PAJAK; //1.100.00


//hasil
echo "produk: ". $produk->getNama();
echo "<br/>";

echo "harga: Rp. ". $produk->getHarga();
echo "<br/>";

echo "stok: ". $produk->getStok();
echo "<br/>";

echo "Pajak: ". $produk->pajak()."%";
echo "<br/>";

echo "Total Harga Setelah Pajak: ". $produk->total() ;
echo "<br/>";

echo "Metode Pembayaran: ". $produk->payment(new VirtualAccount());
echo "<br/>";

echo "Metode Pembayaran: ". $produk->payment(new Qris());
echo "<br/>";
