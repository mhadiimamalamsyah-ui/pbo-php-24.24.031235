<?php

declare(strict_types=1);

require_once __DIR__ . '/Pegawai.php';

class Staf extends Pegawai
{
    public function __construct(
        string $nama,
        float $gajiPokok,
        private string $bagian,
    ) {
        parent::__construct($nama, $gajiPokok);
    }

    public function hitungGaji(): float
    {
        $tunjangan = match ($this->bagian) {
            'Tata Usaha' => 500000,
            'Keuangan' => 750000,
            'Perpustakaan' => 400000,
            default => 300000,
        };

        return parent::hitungGaji() + $tunjangan;
    }
}