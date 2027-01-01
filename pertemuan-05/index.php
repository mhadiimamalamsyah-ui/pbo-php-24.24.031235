<?php

declare(strict_types=1);

require 'Pegawai.php';
require 'Guru.php';
require 'Staf.php';
require 'Honorer.php';
require 'Sekolah.php';

$sekolah = new Sekolah();

$sekolah->tambahPegawai(new Guru('Bu Sari', 4000000, 24));
$sekolah->tambahPegawai(new Staf('Pak Budi', 3500000, 'Keuangan'));
$sekolah->tambahPegawai(new Honorer('Mbak Rina', 80, 25000));

$sekolah->tampilSemua();

echo "Total gaji: Rp" . number_format($sekolah->totalGaji()) . "\n";