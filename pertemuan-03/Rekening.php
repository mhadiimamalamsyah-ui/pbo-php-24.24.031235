<?php

class Rekening
{
    private string $nomor;
    private string $pemilik;
    private float $saldo;
    private array $riwayat = [];

    public function __construct(string $nomor, string $pemilik, float $saldoAwal = 0)
    {
        $this->nomor = $nomor;
        $this->pemilik = $pemilik;
        $this->saldo = $saldoAwal >= 0 ? $saldoAwal : 0;
        $this->riwayat[] = "Rekening dibuka, saldo awal Rp{$this->saldo}";
    }

    public function getNomor(): string
    {
        return $this->nomor;
    }

    public function getPemilik(): string
    {
        return $this->pemilik;
    }

    public function getSaldo(): float
    {
        return $this->saldo;
    }

    public function getRiwayat(): array
    {
        return $this->riwayat;
    }

    public function setor(float $jumlah): bool
    {
        if ($jumlah <= 0) {
            echo "Setoran harus lebih dari 0\n";
            return false;
        }
        $this->saldo += $jumlah;
        $this->riwayat[] = "Setor Rp{$jumlah}, saldo Rp{$this->saldo}";
        return true;
    }

    public function tarik(float $jumlah): bool
    {
        if ($jumlah <= 0 || $jumlah > $this->saldo) {
            echo "Penarikan ditolak, saldo tidak cukup\n";
            return false;
        }
        $this->saldo -= $jumlah;
        $this->riwayat[] = "Tarik Rp{$jumlah}, saldo Rp{$this->saldo}";
        return true;
    }

    public function transfer(Rekening $tujuan, float $jumlah): bool
    {
        if ($jumlah <= 0 || $jumlah > $this->saldo) {
            echo "Transfer ditolak, saldo tidak cukup\n";
            return false;
        }
        $this->saldo -= $jumlah;
        $this->riwayat[] = "Transfer Rp{$jumlah} ke {$tujuan->getPemilik()}, saldo Rp{$this->saldo}";
        $tujuan->terimaTransfer($this, $jumlah);
        return true;
    }

    private function terimaTransfer(Rekening $pengirim, float $jumlah): void
    {
        $this->saldo += $jumlah;
        $this->riwayat[] = "Terima Rp{$jumlah} dari {$pengirim->getPemilik()}, saldo Rp{$this->saldo}";
    }

    public function info(): string
    {
        return "{$this->nomor} - {$this->pemilik}, saldo Rp{$this->saldo}";
    }
}