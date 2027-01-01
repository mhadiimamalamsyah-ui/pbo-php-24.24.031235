<?php

declare(strict_types=1);

require_once 'Semester.php';
require_once 'Predikat.php';

class Mahasiswa
{
    public const BATAS_SKS = 24;

    private static int $jumlah = 0;

    public function __construct(
        public readonly string $nim,
        public string $nama,
        public string $prodi,
        public float $ipk,
        public Semester $semester = Semester::Ganjil,
    ) {
        self::$jumlah++;
    }

    public static function getJumlah(): int
    {
        return self::$jumlah;
    }

    public function info(): string
    {
        return "{$this->nim} - {$this->nama} ({$this->prodi}) "
            . "IPK: {$this->ipk} | Semester: {$this->semester->label()}";
    }

    public function predikat(): Predikat
    {
        if ($this->ipk >= 3.5) {
            return Predikat::Cumlaude;
        } elseif ($this->ipk >= 3.0) {
            return Predikat::SangatMemuaskan;
        } else {
            return Predikat::Memuaskan;
        }
    }
}