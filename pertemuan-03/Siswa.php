<?php

class Siswa
{
    private string $nama;
    private int $nilai;

    public function __construct(string $nama, int $nilai)
    {
        $this->setNama($nama);
        $this->setNilai($nilai);
    }

    public function getNama(): string
    {
        return $this->nama;
    }

    public function setNama(string $nama): void
    {
        if (trim($nama) === '') {
            echo "Nama tidak boleh kosong\n";
            return;
        }
        $this->nama = $nama;
    }

    public function getNilai(): int
    {
        return $this->nilai;
    }

    public function setNilai(int $nilai): void
    {
        if ($nilai < 0 || $nilai > 100) {
            echo "Nilai harus 0-100\n";
            return;
        }
        $this->nilai = $nilai;
    }

    public function info(): string
    {
        return "{$this->nama}, nilai {$this->nilai}";
    }
}