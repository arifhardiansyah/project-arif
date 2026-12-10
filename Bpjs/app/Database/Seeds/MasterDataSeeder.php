<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\BaseConnection;
use CodeIgniter\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    public function run()
    {
        /** @var BaseConnection $db */
        $db = $this->db;

        $this->seedKantorCabang($db);
        $this->seedKelas($db);
        $this->seedPetugas($db);
        $this->seedSiteSettings($db);

        echo "MasterDataSeeder selesai dijalankan tanpa menimpa data lama.\n";
    }

    protected function filterColumns(BaseConnection $db, string $table, array $row): array
    {
        $fields = $db->getFieldNames($table);
        if (empty($fields)) {
            return $row;
        }

        return array_intersect_key($row, array_flip($fields));
    }

    protected function seedKantorCabang(BaseConnection $db): void
    {
        if (!$db->tableExists('kantor_cabang')) {
            return;
        }

        $cabangs = [
            [
                'kode_cabang'      => 'KC-JKP',
                'nama_cabang'      => 'KC Jakarta Pusat',
                'kanwil'           => 'Kedeputian Wilayah IV (Jabodetabek)',
                'provinsi_cakupan' => 'DKI Jakarta',
                'alamat'           => 'Jl. Proklamasi No. 94A, Pegangsaan, Jakarta Pusat',
                'telepon'          => '021-31924250',
            ],
            [
                'kode_cabang'      => 'KC-BDG',
                'nama_cabang'      => 'KC Bandung',
                'kanwil'           => 'Kedeputian Wilayah V (Jawa Barat)',
                'provinsi_cakupan' => 'Jawa Barat',
                'alamat'           => 'Jl. Pelajar Pejuang 45 No. 66, Bandung',
                'telepon'          => '022-7317056',
            ],
            [
                'kode_cabang'      => 'KC-SBY',
                'nama_cabang'      => 'KC Surabaya',
                'kanwil'           => 'Kedeputian Wilayah VII (Jawa Timur)',
                'provinsi_cakupan' => 'Jawa Timur',
                'alamat'           => 'Jl. Raya Dharmahusada Indah No. 2, Surabaya',
                'telepon'          => '031-5947747',
            ],
            [
                'kode_cabang'      => 'KC-MDN',
                'nama_cabang'      => 'KC Medan',
                'kanwil'           => 'Kedeputian Wilayah I (Sumatera Utara & Aceh)',
                'provinsi_cakupan' => 'Sumatera Utara',
                'alamat'           => 'Jl. Karya No. 135, Medan Barat, Medan',
                'telepon'          => '061-6613825',
            ],
            [
                'kode_cabang'      => 'KC-MKS',
                'nama_cabang'      => 'KC Makassar',
                'kanwil'           => 'Kedeputian Wilayah IX (Sulselbartra & Maluku)',
                'provinsi_cakupan' => 'Sulawesi Selatan',
                'alamat'           => 'Jl. A.P. Pettarani No. 78, Makassar',
                'telepon'          => '0411-447090',
            ],
            [
                'kode_cabang'      => 'KC-DPS',
                'nama_cabang'      => 'KC Denpasar',
                'kanwil'           => 'Kedeputian Wilayah XI (Bali, NTT & NTB)',
                'provinsi_cakupan' => 'Bali',
                'alamat'           => 'Jl. Panjaitan No. 6, Renon, Denpasar',
                'telepon'          => '0361-234886',
            ],
            [
                'kode_cabang'      => 'KC-JYP',
                'nama_cabang'      => 'KC Jayapura',
                'kanwil'           => 'Kedeputian Wilayah XII (Papua & Papua Barat)',
                'provinsi_cakupan' => 'Papua',
                'alamat'           => 'Jl. Raya Abepura Kotaraja, Jayapura',
                'telepon'          => '0967-581455',
            ],
        ];

        foreach ($cabangs as $cb) {
            $exists = $db->table('kantor_cabang')
                ->where('kode_cabang', $cb['kode_cabang'])
                ->countAllResults() > 0;

            if (!$exists) {
                $db->table('kantor_cabang')->insert($this->filterColumns($db, 'kantor_cabang', $cb));
            }
        }
    }

    protected function seedKelas(BaseConnection $db): void
    {
        if (!$db->tableExists('kelas')) {
            return;
        }

        $kelasList = [
            ['kelas_rawat' => '1', 'iuran_perbulan' => 150000],
            ['kelas_rawat' => '2', 'iuran_perbulan' => 100000],
            ['kelas_rawat' => '3', 'iuran_perbulan' => 35000],
        ];

        foreach ($kelasList as $item) {
            $exists = $db->table('kelas')
                ->where('kelas_rawat', $item['kelas_rawat'])
                ->countAllResults() > 0;

            if (!$exists) {
                $db->table('kelas')->insert($this->filterColumns($db, 'kelas', $item));
            }
        }
    }

    protected function seedPetugas(BaseConnection $db): void
    {
        if (!$db->tableExists('petugas')) {
            return;
        }

        $petugasList = [
            ['id_petugas' => 'PTG-V01', 'nama_petugas' => 'Rina Kusuma (Verifikator KYC)', 'peran_petugas' => 'verifikator'],
            ['id_petugas' => 'PTG-V02', 'nama_petugas' => 'Dimas Pratama (Verifikator KYC)', 'peran_petugas' => 'verifikator'],
            ['id_petugas' => 'PTG-C01', 'nama_petugas' => 'Hendra Wijaya (Petugas Cetak KIS)', 'peran_petugas' => 'petugas cetak'],
            ['id_petugas' => 'PTG-C02', 'nama_petugas' => 'Sari Lestari (Petugas Cetak KIS)', 'peran_petugas' => 'petugas cetak'],
        ];

        foreach ($petugasList as $ptg) {
            $exists = $db->table('petugas')
                ->where('id_petugas', $ptg['id_petugas'])
                ->countAllResults() > 0;

            if (!$exists) {
                $db->table('petugas')->insert($this->filterColumns($db, 'petugas', $ptg));
            }
        }
    }

    protected function seedSiteSettings(BaseConnection $db): void
    {
        if (!$db->tableExists('site_settings')) {
            return;
        }

        $defaults = [
            'show_home_chart'          => '1',
            'show_home_announcement'   => '1',
            'announcement_text'        => 'Layanan Antrean Online Mobile JKN kini aktif 24 jam di seluruh FKTP terdaftar.',
            'maintenance_mode'         => '0',
            'stat_sumber_tanggal'      => '31 Agustus 2026',
            'stat_peserta_total'       => '284.514.113',
            'stat_peserta_data'        => '40.9,7.5,11.6,16.0,21.6,1.2,0.5,0.7',
            'stat_fktp_total'          => '23.812',
            'stat_fktp_data'           => '18.2,2.5,29.0,3.1,5.0,42.1,0.1',
            'stat_rujukan_rs_total'    => '3.222',
            'stat_rujukan_apotek_total'=> '6.631',
            'stat_rujukan_data'        => '1.2,0.8,0.5,21.4,8.9,54.2,13.0',
        ];

        $now = date('Y-m-d H:i:s');

        foreach ($defaults as $key => $val) {
            $exists = $db->table('site_settings')
                ->where('setting_key', $key)
                ->countAllResults() > 0;

            if (!$exists) {
                $db->table('site_settings')->insert($this->filterColumns($db, 'site_settings', [
                    'setting_key'   => $key,
                    'setting_value' => $val,
                    'updated_at'    => $now,
                ]));
            }
        }
    }
}