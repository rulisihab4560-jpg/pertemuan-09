<?php

declare(strict_types=1);

namespace Tests;

use App\Exceptions\NilaiTidakValidException;
use App\Exceptions\SaldoTidakCukupException;
use App\Rekening;
use App\Siswa;
use PHPUnit\Framework\TestCase;

class PenilaianDanRekeningTest extends TestCase
{
    public function testSetNilaiValidBerhasil(): void
    {
        $siswa = new Siswa();
        $siswa->setNilai(85);

        $this->assertSame(85, $siswa->getNilai());
    }

    public function testTarikSaldoValidBerhasil(): void
    {
        $rekening = new Rekening(100000.0);
        $rekening->tarik(40000.0);

        $this->assertSame(60000.0, $rekening->getSaldo());
    }

    public function testGetSaldoAwalBerhasil(): void
    {
        $rekening = new Rekening(50000.0);

        $this->assertSame(50000.0, $rekening->getSaldo());
    }

    public function testSetNilaiDiLuarBatasMelemparException(): void
    {
        $siswa = new Siswa();

        $this->expectException(NilaiTidakValidException::class);
        $siswa->setNilai(150);
    }

    public function testTarikMelebihiSaldoMelemparException(): void
    {
        $rekening = new Rekening(30000.0);

        $this->expectException(SaldoTidakCukupException::class);
        $rekening->tarik(50000.0);
    }
}
