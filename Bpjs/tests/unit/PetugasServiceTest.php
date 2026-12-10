<?php

namespace Tests\Unit;

use App\Services\PetugasOperationalService;
use CodeIgniter\Test\CIUnitTestCase;

final class PetugasServiceTest extends CIUnitTestCase
{
    public function testFormatAlamatLengkapDanKosong(): void
    {
        $service = new PetugasOperationalService();

        $this->assertSame('Alamat belum tercatat', $service->formatAlamat(null));
        $this->assertSame('Alamat belum tercatat', $service->formatAlamat([]));

        $hasil = $service->formatAlamat([
            'alamat_jalan'   => 'jl. merdeka no 10',
            'rt_rw'          => '01/02',
            'nama_kelurahan' => 'koya tengah',
            'nama_kecamatan' => 'muara tami',
            'nama_kab_kota'  => 'kota jayapura',
            'nama_provinsi'  => 'papua',
            'kode_pos'       => '99351',
        ]);

        $this->assertSame(
            'Jl. Merdeka No 10, RT/RW 01/02, Kel. Koya Tengah, Kec. Muara Tami, Kota Jayapura, Papua (99351)',
            $hasil
        );
    }

    public function testPaginateArrayNormalDanEdgeCase(): void
    {
        $service = new PetugasOperationalService();
        $rows    = range(1, 35);

        // Halaman 1 dari 3 (perPage 15)
        $p1 = $service->paginateArray($rows, 1, 15);
        $this->assertCount(15, $p1['items']);
        $this->assertSame(1, $p1['pagination']['from']);
        $this->assertSame(15, $p1['pagination']['to']);
        $this->assertSame(3, $p1['pagination']['total_pages']);

        // Halaman 3 (sisa 5 data)
        $p3 = $service->paginateArray($rows, 3, 15);
        $this->assertCount(5, $p3['items']);
        $this->assertSame(31, $p3['pagination']['from']);
        $this->assertSame(35, $p3['pagination']['to']);

        // Edge case: halaman melebihi batas & negatif
        $pOver = $service->paginateArray($rows, 99, 15);
        $this->assertSame(3, $pOver['pagination']['current_page']);

        $pNeg = $service->paginateArray($rows, -5, 15);
        $this->assertSame(1, $pNeg['pagination']['current_page']);

        // Edge case: data kosong
        $pEmpty = $service->paginateArray([], 1, 15);
        $this->assertSame([], $pEmpty['items']);
        $this->assertSame(0, $pEmpty['pagination']['from']);
        $this->assertSame(0, $pEmpty['pagination']['to']);
        $this->assertSame(1, $pEmpty['pagination']['total_pages']);
    }

    public function testFilterDaftarBerdasarkanModeDanKataKunci(): void
    {
        $service = new PetugasOperationalService();
        $sample  = [
            [
                'nik_pendaftar'  => '9171010000000001',
                'nama_pendaftar' => 'Budi Santoso',
                'verifikasi'     => null,
                'pembayaran'     => null,
                'cetak'          => null,
                'is_aktif'       => false,
            ],
            [
                'nik_pendaftar'  => '9171010000000002',
                'nama_pendaftar' => 'Siti Aminah',
                'verifikasi'     => ['status_verifikasi' => 'diterima'],
                'pembayaran'     => ['status_pembayaran' => 'lunas', 'kode_iuran' => 'VA-JKN-001'],
                'cetak'          => null,
                'is_aktif'       => true,
            ],
        ];

        $belumVerif = $service->filterDaftar($sample, '', 'belum', 'verifikasi');
        $this->assertCount(1, $belumVerif);
        $this->assertSame('Budi Santoso', $belumVerif[0]['nama_pendaftar']);

        $siapCetak = $service->filterDaftar($sample, 'siti', 'siap cetak', 'kartu');
        $this->assertCount(1, $siapCetak);
        $this->assertSame('Siti Aminah', $siapCetak[0]['nama_pendaftar']);
    }
}