<?php

namespace Tests\Unit;

use App\Libraries\JknHelper;
use CodeIgniter\Test\CIUnitTestCase;

final class JknHelperTest extends CIUnitTestCase
{
    public function testValidasiNikNormalDanEdgeCase(): void
    {
        $this->assertTrue(JknHelper::isValidNik('3201234567890001'));
        $this->assertTrue(JknHelper::isValidNik(' 9271011203900099 '));

        // Edge cases
        $this->assertFalse(JknHelper::isValidNik(''));
        $this->assertFalse(JknHelper::isValidNik('123456789012345'));     // 15 digit
        $this->assertFalse(JknHelper::isValidNik('12345678901234567'));   // 17 digit
        $this->assertFalse(JknHelper::isValidNik('320123456789000A'));    // mengandung huruf
    }

    public function testHitungImtDanKategori(): void
    {
        $imtNormal = JknHelper::hitungImt(65, 170);
        $this->assertSame(22.5, $imtNormal);
        $this->assertSame('Normal', JknHelper::kategoriImt($imtNormal));

        $imtKurus = JknHelper::hitungImt(45, 170);
        $this->assertSame('Berat Badan Kurang', JknHelper::kategoriImt($imtKurus));

        $imtBerlebih = JknHelper::hitungImt(78, 170);
        $this->assertSame('Berat Badan Berlebih', JknHelper::kategoriImt($imtBerlebih));

        $imtObesitas = JknHelper::hitungImt(95, 170);
        $this->assertSame('Obesitas', JknHelper::kategoriImt($imtObesitas));
    }

    public function testHitungImtEdgeCaseNolDanNegatif(): void
    {
        $this->assertNull(JknHelper::hitungImt(60, 0));
        $this->assertNull(JknHelper::hitungImt(0, 170));
        $this->assertNull(JknHelper::hitungImt(-50, 165));
        $this->assertSame('Tidak Valid', JknHelper::kategoriImt(null));
    }

    public function testKategoriRisikoSkrining(): void
    {
        $this->assertSame('Risiko Rendah', JknHelper::kategoriRisikoSkrining(0));
        $this->assertSame('Risiko Rendah', JknHelper::kategoriRisikoSkrining(2));
        $this->assertSame('Risiko Sedang', JknHelper::kategoriRisikoSkrining(3));
        $this->assertSame('Risiko Sedang', JknHelper::kategoriRisikoSkrining(5));
        $this->assertSame('Risiko Tinggi', JknHelper::kategoriRisikoSkrining(6));
    }

    public function testFormatRupiah(): void
    {
        $this->assertSame('Rp 35.000', JknHelper::formatRupiah(35000));
        $this->assertSame('Rp 150.000', JknHelper::formatRupiah(150000));
        $this->assertSame('Rp 0', JknHelper::formatRupiah(-5000));
    }
}