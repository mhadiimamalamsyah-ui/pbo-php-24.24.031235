<?php

class Buku
{
    public function __construct(
        private string $judul,
        private string $penulis,
        private int $tahun,
    ) {}

    public function tampil(): void
    {
        echo "{$this->judul} - {$this->penulis} ({$this->tahun})\n";
    }
}

$buku = [
    new Buku('Laskar Pelangi', 'Andrea Hirata', 2005),
    new Buku('Bumi', 'Tere Liye', 2014),
    new Buku('Negeri 5 Menara', 'Ahmad Fuadi', 2009),
];

foreach ($buku as $b) {
    $b->tampil();
}