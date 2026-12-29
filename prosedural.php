<?php
$buku = [
    ['judul'=> 'Laskar Pelangi', 'penulis'=> 'Andrea Hirata', 'tahun'=> 2005],
    ['judul'=> 'Bumi', 'penulis'=> 'Tere Liye', 'tahun'=> 2014],
    ['judul'=> 'Negeri 5 Menara', 'penulis'=> 'Ahmad Fuadi', 'tahun'=> 2009]
];
function tampilBuku(array $b): void
{
    echo"{$b['judul']} - {$b['penulis']} ({$b['tahun']})\n";
}
foreach ($buku as $b) {
    tampilBuku($b);
}