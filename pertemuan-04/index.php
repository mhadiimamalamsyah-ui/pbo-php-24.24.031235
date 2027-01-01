<?php

declare(strict_types=1);

require 'Mahasiswa.php';
require 'Produk.php';

$m1 = new Mahasiswa('231001', 'Imam', 'Pendidikan Teknologi Informasi', 3.75, Semester::Ganjil);
$m2 = new Mahasiswa('231002', 'Budi', 'Pendidikan Teknologi Informasi', 3.25, Semester::Genap);
$m3 = new Mahasiswa('231003', 'Sari', 'Pendidikan Teknologi Informasi', 2.85);

echo $m1->info() . ' | ' . $m1->predikat()->label() . "\n";
echo $m2->info() . ' | ' . $m2->predikat()->label() . "\n";
echo $m3->info() . ' | ' . $m3->predikat()->label() . "\n";

echo "\n";
echo 'Jumlah mahasiswa: ' . Mahasiswa::getJumlah() . "\n";
echo 'Batas SKS: ' . Mahasiswa::BATAS_SKS . "\n";

echo "\n";

$p1 = new Produk('Keyboard', 150000, 10);
$p2 = new Produk('Mouse', 75000, 20);

echo $p1->info() . "\n";
echo $p2->info() . "\n";
echo 'Jumlah produk: ' . Produk::getJumlah() . "\n";

echo "\n";

// Bukti readonly: baris di bawah ini kalau dibuka komentarnya akan Error
// $m1->nim = '999999';

try {
    $m1->nim = '999999';
} catch (Error $e) {
    echo 'Error readonly: ' . $e->getMessage() . "\n";
}