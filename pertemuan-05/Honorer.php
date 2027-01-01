<?php

declare(strict_types=1);

require_once __DIR__ . '/Pegawai.php';

class Honorer extends Pegawai
{
    public function __construct(
        string $nama,
        private int $jamKerja,
        private float $gajiPerJam,
    ) {
        parent::__construct($nama, 0);
    }

    public function hitungGaji(): float
    {
        return $this->jamKerja * $this->gajiPerJam;
    }
}