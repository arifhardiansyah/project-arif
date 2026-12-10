<?php

namespace App\Libraries;

class JknHelper
{
    /**
     * Memvalidasi format NIK/No. KK tepat 16 digit angka.
     */
    public static function isValidNik(string $nik): bool
    {
        return preg_match('/^\d{16}$/', trim($nik)) === 1;
    }

    /**
     * Menghitung Indeks Massa Tubuh (IMT) dari berat (kg) dan tinggi (cm).
     * Mengembalikan null jika input tidak valid (<= 0).
     */
    public static function hitungImt(float $beratKg, float $tinggiCm): ?float
    {
        if ($beratKg <= 0 || $tinggiCm <= 0) {
            return null;
        }

        $tinggiMeter = $tinggiCm / 100;
        return round($beratKg / ($tinggiMeter * $tinggiMeter), 1);
    }

    /**
     * Menentukan kategori IMT standar skrining kesehatan.
     */
    public static function kategoriImt(?float $imt): string
    {
        if ($imt === null || $imt <= 0) {
            return 'Tidak Valid';
        }
        if ($imt < 18.5) {
            return 'Berat Badan Kurang';
        }
        if ($imt < 25.0) {
            return 'Normal';
        }
        if ($imt < 30.0) {
            return 'Berat Badan Berlebih';
        }

        return 'Obesitas';
    }

    /**
     * Menentukan tingkat risiko skrining riwayat kesehatan dari skor jawaban.
     */
    public static function kategoriRisikoSkrining(int $skor): string
    {
        if ($skor <= 2) {
            return 'Risiko Rendah';
        }
        if ($skor <= 5) {
            return 'Risiko Sedang';
        }

        return 'Risiko Tinggi';
    }

    /**
     * Memformat nominal angka ke format Rupiah Indonesia.
     */
    public static function formatRupiah(int|float $nominal): string
    {
        $aman = (int) round(max(0, $nominal));
        return 'Rp ' . number_format($aman, 0, ',', '.');
    }
}