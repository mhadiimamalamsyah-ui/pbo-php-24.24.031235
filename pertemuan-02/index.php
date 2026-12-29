<?php

require 'Mahasiswa.php';
require 'Produk.php';

$m1 = new Mahasiswa('231001', 'Imam', 'Pendidikan Teknologi Informasi', 3.75);
$m2 = new Mahasiswa('231002', 'Budi', 'Pendidikan Teknologi Informasi', 3.25);
$m3 = new Mahasiswa('231003', 'Sari', 'Pendidikan Teknologi Informasi', 2.85);

echo $m1->info() . " | " . $m1->predikat() . "\n";
echo $m2->info() . " | " . $m2->predikat() . "\n";
echo $m3->info() . " | " . $m3->predikat() . "\n";

echo "\n";

$p1 = new Produk('Keyboard', 150000, 10);
$p2 = new Produk('Mouse', 75000, 20);

echo $p1->info() . "\n";
echo $p2->info() . "\n";