<?php

declare(strict_types=1);

class Produk
{
    private static int $jumlah = 0;

    public function __construct(
        public string $nama,
        public int $harga,
        public int $stok,
    ) {
        self::$jumlah++;
    }

    public static function getJumlah(): int
    {
        return self::$jumlah;
    }

    public function totalNilai(): int
    {
        return $this->harga * $this->stok;
    }

    public function info(): string
    {
        return "{$this->nama} - Rp{$this->harga} x {$this->stok} = Rp{$this->totalNilai()}";
    }
}