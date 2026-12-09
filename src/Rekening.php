<?php

declare(strict_types=1);

namespace App;

use App\Exceptions\SaldoTidakCukupException;

class Rekening
{
    public function __construct(
        private float $saldo = 0.0
    ) {
    }

    public function tarik(float $jumlah): void
    {
        if ($jumlah <= 0) {
            throw new SaldoTidakCukupException('Jumlah penarikan harus lebih dari 0.');
        }

        if ($jumlah > $this->saldo) {
            throw new SaldoTidakCukupException("Saldo tidak cukup. Saldo saat ini: {$this->saldo}, diminta: {$jumlah}.");
        }

        $this->saldo -= $jumlah;
    }

    public function getSaldo(): float
    {
        return $this->saldo;
    }
}
