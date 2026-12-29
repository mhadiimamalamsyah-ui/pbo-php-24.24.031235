<?php

require_once 'Rekening.php';
require_once 'Siswa.php';

$rek1 = new Rekening('001', 'Imam', 500000);
$rek2 = new Rekening('002', 'Aping', 100000);

$rek1->setor(200000);
$rek1->tarik(100000);
$rek1->transfer($rek2, 150000);
$rek1->tarik(999999);

echo $rek1->info() . "\n";
echo $rek2->info() . "\n";

echo "Riwayat Imam:\n";
foreach ($rek1->getRiwayat() as $r) {
    echo "- {$r}\n";
}

$siswa = new Siswa('Imam', 85);
$siswa->setNilai(150);
$siswa->setNama('');
echo $siswa->info() . "\n";

// Contoh akses ilegal yang ditolak PHP:

// $rek1->saldo = -500000; // Error: Cannot access private property Rekening::$saldo
// $siswa->nilai = 150;    // Error: Cannot access private property Siswa::$nilai