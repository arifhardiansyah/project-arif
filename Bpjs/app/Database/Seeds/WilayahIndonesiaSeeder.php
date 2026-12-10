<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\BaseConnection;
use CodeIgniter\Database\Seeder;

class WilayahIndonesiaSeeder extends Seeder
{
    public function run()
    {
        /** @var BaseConnection $db */
        $db = $this->db;

        if (
            !$db->tableExists('provinsi')
            || !$db->tableExists('kabupaten_kota')
            || !$db->tableExists('kecamatan')
            || !$db->tableExists('kelurahan')
        ) {
            echo "Tabel wilayah (provinsi/kabupaten_kota/kecamatan/kelurahan) belum tersedia.\n";
            return;
        }

        // 1. Dataset wilayah Indonesia berjenjang (Provinsi -> Kab/Kota -> Kecamatan -> Kelurahan & Kode Pos)
        $wilayah = [
            '11' => [
                'nama' => 'Aceh',
                'kab'  => [
                    '1171' => [
                        'nama' => 'Kota Banda Aceh',
                        'kec'  => [
                            '117101' => ['nama' => 'Baiturrahman', 'kel' => [['11710101', 'Peuniti', '23241'], ['11710102', 'Kampung Baru', '23242']]],
                            '117102' => ['nama' => 'Syiah Kuala', 'kel' => [['11710201', 'Kopelma Darussalam', '23111'], ['11710202', 'Jeulingke', '23114']]],
                        ],
                    ],
                ],
            ],
            '12' => [
                'nama' => 'Sumatera Utara',
                'kab'  => [
                    '1271' => [
                        'nama' => 'Kota Medan',
                        'kec'  => [
                            '127101' => ['nama' => 'Medan Barat', 'kel' => [['12710101', 'Karang Berombak', '20117'], ['12710102', 'Kesawan', '20111']]],
                            '127102' => ['nama' => 'Medan Baru', 'kel' => [['12710201', 'Petisah Hulu', '20153'], ['12710202', 'Babura', '20154']]],
                        ],
                    ],
                    '1207' => [
                        'nama' => 'Kabupaten Deli Serdang',
                        'kec'  => [
                            '120701' => ['nama' => 'Lubuk Pakam', 'kel' => [['12070101', 'Lubuk Pakam Pekan', '20511'], ['12070102', 'Cemara', '20516']]],
                        ],
                    ],
                ],
            ],
            '13' => [
                'nama' => 'Sumatera Barat',
                'kab'  => [
                    '1371' => [
                        'nama' => 'Kota Padang',
                        'kec'  => [
                            '137101' => ['nama' => 'Padang Barat', 'kel' => [['13710101', 'Purus', '25115'], ['13710102', 'Rimbo Kaluang', '25111']]],
                            '137102' => ['nama' => 'Padang Utara', 'kel' => [['13710201', 'Ulak Karang Selatan', '25134'], ['13710202', 'Air Tawar Barat', '25132']]],
                        ],
                    ],
                ],
            ],
            '14' => [
                'nama' => 'Riau',
                'kab'  => [
                    '1471' => [
                        'nama' => 'Kota Pekanbaru',
                        'kec'  => [
                            '147101' => ['nama' => 'Sukajadi', 'kel' => [['14710101', 'Jadirejo', '28126'], ['14710102', 'Kampung Tengah', '28128']]],
                            '147102' => ['nama' => 'Marpoyan Damai', 'kel' => [['14710201', 'Tangkerang Tengah', '28282'], ['14710202', 'Wonorejo', '28125']]],
                        ],
                    ],
                ],
            ],
            '16' => [
                'nama' => 'Sumatera Selatan',
                'kab'  => [
                    '1671' => [
                        'nama' => 'Kota Palembang',
                        'kec'  => [
                            '167101' => ['nama' => 'Ilir Timur II', 'kel' => [['16710101', 'Duku', '30114'], ['16710102', '5 Ilir', '30115']]],
                            '167102' => ['nama' => 'Ilir Barat I', 'kel' => [['16710201', 'Bukit Lama', '30139'], ['16710202', 'Lorok Pakjo', '30137']]],
                        ],
                    ],
                ],
            ],
            '18' => [
                'nama' => 'Lampung',
                'kab'  => [
                    '1871' => [
                        'nama' => 'Kota Bandar Lampung',
                        'kec'  => [
                            '187101' => ['nama' => 'Kedaton', 'kel' => [['18710101', 'Kedaton', '35141'], ['18710102', 'Sidodadi', '35147']]],
                            '187102' => ['nama' => 'Tanjung Karang Pusat', 'kel' => [['18710201', 'Palapa', '35116'], ['18710202', 'Gotong Royong', '35119']]],
                        ],
                    ],
                ],
            ],
            '31' => [
                'nama' => 'DKI Jakarta',
                'kab'  => [
                    '3171' => [
                        'nama' => 'Kota Jakarta Pusat',
                        'kec'  => [
                            '317101' => ['nama' => 'Cempaka Putih', 'kel' => [['31710101', 'Cempaka Putih Timur', '10510'], ['31710102', 'Cempaka Putih Barat', '10520']]],
                            '317102' => ['nama' => 'Menteng', 'kel' => [['31710201', 'Pegangsaan', '10320'], ['31710202', 'Menteng', '10310']]],
                            '317103' => ['nama' => 'Gambir', 'kel' => [['31710301', 'Gambir', '10110'], ['31710302', 'Cideng', '10150']]],
                        ],
                    ],
                    '3174' => [
                        'nama' => 'Kota Jakarta Selatan',
                        'kec'  => [
                            '317401' => ['nama' => 'Kebayoran Baru', 'kel' => [['31740101', 'Senayan', '12190'], ['31740102', 'Melawai', '12160']]],
                            '317402' => ['nama' => 'Tebet', 'kel' => [['31740201', 'Tebet Barat', '12810'], ['31740202', 'Tebet Timur', '12820']]],
                        ],
                    ],
                ],
            ],
            '32' => [
                'nama' => 'Jawa Barat',
                'kab'  => [
                    '3273' => [
                        'nama' => 'Kota Bandung',
                        'kec'  => [
                            '327301' => ['nama' => 'Lengkong', 'kel' => [['32730101', 'Lingkar Selatan', '40263'], ['32730102', 'Turangga', '40264']]],
                            '327302' => ['nama' => 'Coblong', 'kel' => [['32730201', 'Dago', '40135'], ['32730202', 'Lebak Gede', '40132']]],
                        ],
                    ],
                    '3275' => [
                        'nama' => 'Kota Bekasi',
                        'kec'  => [
                            '327501' => ['nama' => 'Bekasi Selatan', 'kel' => [['32750101', 'Pekayon Jaya', '17148'], ['32750102', 'Kayuringin Jaya', '17144']]],
                        ],
                    ],
                    '3271' => [
                        'nama' => 'Kota Bogor',
                        'kec'  => [
                            '327101' => ['nama' => 'Bogor Tengah', 'kel' => [['32710101', 'Paledang', '16122'], ['32710102', 'Babakan', '16128']]],
                        ],
                    ],
                ],
            ],
            '33' => [
                'nama' => 'Jawa Tengah',
                'kab'  => [
                    '3374' => [
                        'nama' => 'Kota Semarang',
                        'kec'  => [
                            '337401' => ['nama' => 'Gajahmungkur', 'kel' => [['33740101', 'Gajahmungkur', '50232'], ['33740102', 'Lempongsari', '50231']]],
                            '337402' => ['nama' => 'Semarang Tengah', 'kel' => [['33740201', 'Pandansari', '50139'], ['33740202', 'Sekayu', '50132']]],
                        ],
                    ],
                    '3372' => [
                        'nama' => 'Kota Surakarta',
                        'kec'  => [
                            '337201' => ['nama' => 'Laweyan', 'kel' => [['33720101', 'Sriwedari', '57141'], ['33720102', 'Purwosari', '57142']]],
                        ],
                    ],
                ],
            ],
            '34' => [
                'nama' => 'DI Yogyakarta',
                'kab'  => [
                    '3471' => [
                        'nama' => 'Kota Yogyakarta',
                        'kec'  => [
                            '347101' => ['nama' => 'Gondokusuman', 'kel' => [['34710101', 'Kotabaru', '55224'], ['34710102', 'Demangan', '55221']]],
                            '347102' => ['nama' => 'Umbulharjo', 'kel' => [['34710201', 'Muja Muju', '55165'], ['34710202', 'Tahunan', '55167']]],
                        ],
                    ],
                    '3404' => [
                        'nama' => 'Kabupaten Sleman',
                        'kec'  => [
                            '340401' => ['nama' => 'Depok', 'kel' => [['34040101', 'Caturtunggal', '55281'], ['34040102', 'Condongcatur', '55283']]],
                        ],
                    ],
                ],
            ],
            '35' => [
                'nama' => 'Jawa Timur',
                'kab'  => [
                    '3578' => [
                        'nama' => 'Kota Surabaya',
                        'kec'  => [
                            '357801' => ['nama' => 'Mulyorejo', 'kel' => [['35780101', 'Mulyorejo', '60115'], ['35780102', 'Kalisari', '60112']]],
                            '357802' => ['nama' => 'Gubeng', 'kel' => [['35780201', 'Airlangga', '60286'], ['35780202', 'Kertajaya', '60282']]],
                        ],
                    ],
                    '3573' => [
                        'nama' => 'Kota Malang',
                        'kec'  => [
                            '357301' => ['nama' => 'Klojen', 'kel' => [['35730101', 'Rampal Celaket', '65111'], ['35730102', 'Kauman', '65119']]],
                        ],
                    ],
                ],
            ],
            '36' => [
                'nama' => 'Banten',
                'kab'  => [
                    '3671' => [
                        'nama' => 'Kota Tangerang',
                        'kec'  => [
                            '367101' => ['nama' => 'Tangerang', 'kel' => [['36710101', 'Sukasari', '15118'], ['36710102', 'Babakan', '15118']]],
                            '367102' => ['nama' => 'Karawaci', 'kel' => [['36710201', 'Karawaci', '15115'], ['36710202', 'Nusa Jaya', '15116']]],
                        ],
                    ],
                ],
            ],
            '51' => [
                'nama' => 'Bali',
                'kab'  => [
                    '5171' => [
                        'nama' => 'Kota Denpasar',
                        'kec'  => [
                            '517101' => ['nama' => 'Denpasar Selatan', 'kel' => [['51710101', 'Renon', '80226'], ['51710102', 'Sanur', '80228']]],
                            '517102' => ['nama' => 'Denpasar Timur', 'kel' => [['51710201', 'Sumerta Kelod', '80239'], ['51710202', 'Dangin Puri', '80232']]],
                        ],
                    ],
                ],
            ],
            '52' => [
                'nama' => 'Nusa Tenggara Barat',
                'kab'  => [
                    '5271' => [
                        'nama' => 'Kota Mataram',
                        'kec'  => [
                            '527101' => ['nama' => 'Selaparang', 'kel' => [['52710101', 'Gomong', '83126'], ['52710102', 'Dasan Agung', '83125']]],
                        ],
                    ],
                ],
            ],
            '53' => [
                'nama' => 'Nusa Tenggara Timur',
                'kab'  => [
                    '5371' => [
                        'nama' => 'Kota Kupang',
                        'kec'  => [
                            '537101' => ['nama' => 'Oebobo', 'kel' => [['53710101', 'Oebobo', '85111'], ['53710102', 'Kayu Putih', '85111']]],
                        ],
                    ],
                ],
            ],
            '61' => [
                'nama' => 'Kalimantan Barat',
                'kab'  => [
                    '6171' => [
                        'nama' => 'Kota Pontianak',
                        'kec'  => [
                            '617101' => ['nama' => 'Pontianak Kota', 'kel' => [['61710101', 'Tengah', '78111'], ['61710102', 'Sungai Bangkong', '78116']]],
                        ],
                    ],
                ],
            ],
            '63' => [
                'nama' => 'Kalimantan Selatan',
                'kab'  => [
                    '6371' => [
                        'nama' => 'Kota Banjarmasin',
                        'kec'  => [
                            '637101' => ['nama' => 'Banjarmasin Tengah', 'kel' => [['63710101', 'Kertak Baru Ilir', '70111'], ['63710102', 'Teluk Dalam', '70117']]],
                        ],
                    ],
                ],
            ],
            '64' => [
                'nama' => 'Kalimantan Timur',
                'kab'  => [
                    '6471' => [
                        'nama' => 'Kota Balikpapan',
                        'kec'  => [
                            '647101' => ['nama' => 'Balikpapan Kota', 'kel' => [['64710101', 'Klandasan Ulu', '76112'], ['64710102', 'Damai', '76114']]],
                        ],
                    ],
                    '6472' => [
                        'nama' => 'Kota Samarinda',
                        'kec'  => [
                            '647201' => ['nama' => 'Samarinda Kota', 'kel' => [['64720101', 'Bugis', '75121'], ['64720102', 'Pasar Pagi', '75111']]],
                        ],
                    ],
                ],
            ],
            '71' => [
                'nama' => 'Sulawesi Utara',
                'kab'  => [
                    '7171' => [
                        'nama' => 'Kota Manado',
                        'kec'  => [
                            '717101' => ['nama' => 'Wenang', 'kel' => [['71710101', 'Pinaesaan', '95122'], ['71710102', 'Tikala Kumaraka', '95124']]],
                        ],
                    ],
                ],
            ],
            '73' => [
                'nama' => 'Sulawesi Selatan',
                'kab'  => [
                    '7371' => [
                        'nama' => 'Kota Makassar',
                        'kec'  => [
                            '737101' => ['nama' => 'Panakkukang', 'kel' => [['73710101', 'Masale', '90231'], ['73710102', 'Panaikang', '90231']]],
                            '737102' => ['nama' => 'Rappocini', 'kel' => [['73710201', 'Banta-Bantaeng', '90222'], ['73710202', 'Tidung', '90222']]],
                        ],
                    ],
                ],
            ],
            '81' => [
                'nama' => 'Maluku',
                'kab'  => [
                    '8171' => [
                        'nama' => 'Kota Ambon',
                        'kec'  => [
                            '817101' => ['nama' => 'Sirimau', 'kel' => [['81710101', 'Honipopu', '97126'], ['81710102', 'Batu Merah', '97128']]],
                        ],
                    ],
                ],
            ],
            '91' => [
                'nama' => 'Papua',
                'kab'  => [
                    '9171' => [
                        'nama' => 'Kota Jayapura',
                        'kec'  => [
                            '917101' => ['nama' => 'Jayapura Utara', 'kel' => [['91710101', 'Gurabesi', '99112'], ['91710102', 'Bhayangkara', '99112'], ['91710103', 'Angkasapura', '99115']]],
                            '917102' => ['nama' => 'Jayapura Selatan', 'kel' => [['91710201', 'Hamadi', '99222'], ['91710202', 'Entrop', '99224'], ['91710203', 'Ardipura', '99223']]],
                            '917103' => ['nama' => 'Abepura', 'kel' => [['91710301', 'Kota Baru', '99351'], ['91710302', 'Wai Mhorock', '99351'], ['91710303', 'Awiyo', '99351']]],
                            '917104' => ['nama' => 'Heram', 'kel' => [['91710401', 'Waena', '99358'], ['91710402', 'Yabansai', '99358']]],
                            '917105' => ['nama' => 'Muara Tami', 'kel' => [['91710501', 'Koya Tengah', '99354'], ['91710502', 'Koya Barat', '99354'], ['91710503', 'Koya Timur', '99354']]],
                        ],
                    ],
                    '9103' => [
                        'nama' => 'Kabupaten Jayapura',
                        'kec'  => [
                            '910301' => ['nama' => 'Sentani', 'kel' => [['91030101', 'Sentani Kota', '99352'], ['91030102', 'Hinekombe', '99352']]],
                        ],
                    ],
                ],
            ],
            '92' => [
                'nama' => 'Papua Barat',
                'kab'  => [
                    '9202' => [
                        'nama' => 'Kabupaten Manokwari',
                        'kec'  => [
                            '920201' => ['nama' => 'Manokwari Barat', 'kel' => [['92020101', 'Manokwari Barat', '98312'], ['92020102', 'Wosi', '98312']]],
                        ],
                    ],
                ],
            ],
            '93' => [
                'nama' => 'Papua Selatan',
                'kab'  => [
                    '9301' => [
                        'nama' => 'Kabupaten Merauke',
                        'kec'  => [
                            '930101' => ['nama' => 'Merauke', 'kel' => [['93010101', 'Mandala', '99616'], ['93010102', 'Rimbu Jaya', '99615']]],
                        ],
                    ],
                ],
            ],
            '96' => [
                'nama' => 'Papua Barat Daya',
                'kab'  => [
                    '9671' => [
                        'nama' => 'Kota Sorong',
                        'kec'  => [
                            '967101' => ['nama' => 'Sorong', 'kel' => [['96710101', 'Klasuur', '98414'], ['96710102', 'Remu Utara', '98412']]],
                            '967102' => ['nama' => 'Sorong Timur', 'kel' => [['96710201', 'Kladufu', '98417'], ['96710202', 'Klawuyuk', '98417']]],
                        ],
                    ],
                ],
            ],
        ];

        $addedProv = 0;
        $addedKab  = 0;
        $addedKec  = 0;
        $addedKel  = 0;

        foreach ($wilayah as $provCode => $provData) {
            $provName     = (string) $provData['nama'];
            $existingProv = $db->table('provinsi')
                ->where('LOWER(TRIM(nama_provinsi))', strtolower($provName))
                ->get()
                ->getRowArray();

            if ($existingProv) {
                $useProvCode = (string) $existingProv['kode_provinsi'];
            } else {
                $useProvCode = (string) $provCode;
                if ($db->table('provinsi')->where('kode_provinsi', $useProvCode)->countAllResults() > 0) {
                    $useProvCode = 'P' . $provCode;
                }
                $db->table('provinsi')->insert([
                    'kode_provinsi' => $useProvCode,
                    'nama_provinsi' => $provName,
                ]);
                $addedProv++;
            }

            foreach ($provData['kab'] as $kabCode => $kabData) {
                $kabName     = (string) $kabData['nama'];
                $existingKab = $db->table('kabupaten_kota')
                    ->where('kode_provinsi', $useProvCode)
                    ->where('LOWER(TRIM(nama_kab_kota))', strtolower($kabName))
                    ->get()
                    ->getRowArray();

                if ($existingKab) {
                    $useKabCode = (string) $existingKab['kode_kab_kota'];
                } else {
                    $useKabCode = (string) $kabCode;
                    if ($db->table('kabupaten_kota')->where('kode_kab_kota', $useKabCode)->countAllResults() > 0) {
                        $useKabCode = 'K' . $kabCode;
                    }
                    $db->table('kabupaten_kota')->insert([
                        'kode_kab_kota' => $useKabCode,
                        'kode_provinsi' => $useProvCode,
                        'nama_kab_kota' => $kabName,
                    ]);
                    $addedKab++;
                }

                foreach ($kabData['kec'] as $kecCode => $kecData) {
                    $kecName     = (string) $kecData['nama'];
                    $existingKec = $db->table('kecamatan')
                        ->where('kode_kab_kota', $useKabCode)
                        ->where('LOWER(TRIM(nama_kecamatan))', strtolower($kecName))
                        ->get()
                        ->getRowArray();

                    if ($existingKec) {
                        $useKecCode = (string) $existingKec['kode_kecamatan'];
                    } else {
                        $useKecCode = (string) $kecCode;
                        if ($db->table('kecamatan')->where('kode_kecamatan', $useKecCode)->countAllResults() > 0) {
                            $useKecCode = 'C' . $kecCode;
                        }
                        $db->table('kecamatan')->insert([
                            'kode_kecamatan' => $useKecCode,
                            'kode_kab_kota'  => $useKabCode,
                            'nama_kecamatan' => $kecName,
                        ]);
                        $addedKec++;
                    }

                    foreach ($kecData['kel'] as $kelItem) {
                        [$kelCode, $kelName, $kodePos] = $kelItem;

                        $existingKel = $db->table('kelurahan')
                            ->where('kode_kecamatan', $useKecCode)
                            ->where('LOWER(TRIM(nama_kelurahan))', strtolower($kelName))
                            ->get()
                            ->getRowArray();

                        if (!$existingKel) {
                            $useKelCode = (string) $kelCode;
                            if ($db->table('kelurahan')->where('kode_kelurahan', $useKelCode)->countAllResults() > 0) {
                                $useKelCode = 'L' . substr($kelCode, -7);
                            }
                            $db->table('kelurahan')->insert([
                                'kode_kelurahan' => $useKelCode,
                                'kode_kecamatan' => $useKecCode,
                                'nama_kelurahan' => $kelName,
                                'kode_pos'       => $kodePos,
                            ]);
                            $addedKel++;
                        }
                    }
                }
            }
        }

        // 2. Lengkapi kantor_cabang untuk provinsi yang belum memiliki cabang di DB
        $addedCabang = 0;
        if ($db->tableExists('kantor_cabang')) {
            $hasAlamatCabang = $db->fieldExists('alamat_cabang', 'kantor_cabang');
            $hasAlamat       = $db->fieldExists('alamat', 'kantor_cabang');
            $hasTelepon      = $db->fieldExists('telepon', 'kantor_cabang');
            $hasKanwil       = $db->fieldExists('kanwil', 'kantor_cabang');
            $hasCakupan      = $db->fieldExists('provinsi_cakupan', 'kantor_cabang');

            $existingCabangs = $db->table('kantor_cabang')->get()->getResultArray();
            $existingCodes   = [];
            $existingCakupan = [];
            foreach ($existingCabangs as $ec) {
                $existingCodes[strtoupper(trim((string) ($ec['kode_cabang'] ?? '')))] = true;
                $cak = strtolower(trim((string) ($ec['provinsi_cakupan'] ?? '')));
                if ($cak !== '') {
                    $existingCakupan[$cak] = true;
                }
            }

            $cabangSeed = [
                ['KC-BNA', 'KC Banda Aceh', 'Kedeputian Wilayah I', 'Aceh', 'Jl. Cut Nyak Dhien No. 60, Banda Aceh', '0651-41234'],
                ['KC-MDN', 'KC Medan', 'Kedeputian Wilayah I', 'Sumatera Utara', 'Jl. Karya No. 135, Medan Barat', '061-6613825'],
                ['KC-PDG', 'KC Padang', 'Kedeputian Wilayah II', 'Sumatera Barat', 'Jl. Khatib Sulaiman, Padang', '0751-7054111'],
                ['KC-PKU', 'KC Pekanbaru', 'Kedeputian Wilayah II', 'Riau', 'Jl. Jend. Sudirman, Pekanbaru', '0761-31234'],
                ['KC-PLG', 'KC Palembang', 'Kedeputian Wilayah III', 'Sumatera Selatan', 'Jl. R. Soekamto, Ilir Timur II, Palembang', '0711-352165'],
                ['KC-BDL', 'KC Bandar Lampung', 'Kedeputian Wilayah III', 'Lampung', 'Jl. ZA. Pagar Alam, Kedaton, Bandar Lampung', '0721-701165'],
                ['KC-JKT', 'KC Jakarta Pusat', 'Kedeputian Wilayah IV', 'DKI Jakarta', 'Jl. Proklamasi No. 94A, Menteng, Jakarta Pusat', '021-31924250'],
                ['KC-TNG', 'KC Tangerang', 'Kedeputian Wilayah IV', 'Banten', 'Jl. Perintis Kemerdekaan, Kota Tangerang', '021-5521165'],
                ['KC-BDG', 'KC Bandung', 'Kedeputian Wilayah V', 'Jawa Barat', 'Jl. Pelajar Pejuang 45 No. 66, Bandung', '022-7317056'],
                ['KC-SMG', 'KC Semarang', 'Kedeputian Wilayah VI', 'Jawa Tengah', 'Jl. Sultan Agung No. 144, Semarang', '024-8441165'],
                ['KC-YOG', 'KC Yogyakarta', 'Kedeputian Wilayah VI', 'DI Yogyakarta', 'Jl. Gedong Kuning Selatan, Yogyakarta', '0274-371165'],
                ['KC-SBY', 'KC Surabaya', 'Kedeputian Wilayah VII', 'Jawa Timur', 'Jl. Raya Dharmahusada Indah No. 2, Surabaya', '031-5947747'],
                ['KC-DPS', 'KC Denpasar', 'Kedeputian Wilayah XI', 'Bali', 'Jl. Panjaitan No. 6, Renon, Denpasar', '0361-234886'],
                ['KC-MTR', 'KC Mataram', 'Kedeputian Wilayah XI', 'Nusa Tenggara Barat', 'Jl. Majapahit, Kota Mataram', '0370-631165'],
                ['KC-KPG', 'KC Kupang', 'Kedeputian Wilayah XI', 'Nusa Tenggara Timur', 'Jl. Polisi Militer, Kota Kupang', '0380-821165'],
                ['KC-PTK', 'KC Pontianak', 'Kedeputian Wilayah VIII', 'Kalimantan Barat', 'Jl. Alianyang, Kota Pontianak', '0561-731165'],
                ['KC-BJM', 'KC Banjarmasin', 'Kedeputian Wilayah VIII', 'Kalimantan Selatan', 'Jl. Ahmad Yani, Kota Banjarmasin', '0511-3251165'],
                ['KC-BPN', 'KC Balikpapan', 'Kedeputian Wilayah VIII', 'Kalimantan Timur', 'Jl. Jend. Sudirman, Kota Balikpapan', '0542-731165'],
                ['KC-MDC', 'KC Manado', 'Kedeputian Wilayah X', 'Sulawesi Utara', 'Jl. Tololiu Supit, Kota Manado', '0431-851165'],
                ['KC-MKS', 'KC Makassar', 'Kedeputian Wilayah IX', 'Sulawesi Selatan', 'Jl. A.P. Pettarani No. 78, Makassar', '0411-447090'],
                ['KC-AMQ', 'KC Ambon', 'Kedeputian Wilayah IX', 'Maluku', 'Jl. Dr. Tamaela, Kota Ambon', '0911-351165'],
                ['KC-JYP', 'KC Papua Jayapura', 'Kedeputian Wilayah XII', 'Papua', 'Jl. Raya Abepura Kotaraja, Jayapura', '0967-581455'],
                ['KC-MKW', 'KC Manokwari', 'Kedeputian Wilayah XII', 'Papua Barat', 'Jl. Merdeka, Manokwari Barat', '0986-211165'],
                ['KC-MKQ', 'KC Merauke', 'Kedeputian Wilayah XII', 'Papua Selatan', 'Jl. Raya Mandala, Merauke', '0971-321165'],
                ['KC-SOQ', 'KC Sorong', 'Kedeputian Wilayah XII', 'Papua Barat Daya', 'Jl. Basuki Rahmat, Kota Sorong', '0951-321165'],
            ];

            foreach ($cabangSeed as $c) {
                [$kode, $nama, $kanwil, $cakupan, $alamat, $telp] = $c;
                $cakLower = strtolower($cakupan);

                if (isset($existingCodes[$kode]) || isset($existingCakupan[$cakLower])) {
                    continue;
                }

                $row = [
                    'kode_cabang' => $kode,
                    'nama_cabang' => $nama,
                ];
                if ($hasKanwil) {
                    $row['kanwil'] = $kanwil;
                }
                if ($hasCakupan) {
                    $row['provinsi_cakupan'] = $cakupan;
                }
                if ($hasAlamatCabang) {
                    $row['alamat_cabang'] = $alamat;
                } elseif ($hasAlamat) {
                    $row['alamat'] = $alamat;
                }
                if ($hasTelepon) {
                    $row['telepon'] = $telp;
                }

                $db->table('kantor_cabang')->insert($row);
                $existingCodes[$kode]       = true;
                $existingCakupan[$cakLower] = true;
                $addedCabang++;
            }
        }

        // 3. Lengkapi Faskes Tingkat I (FKTP Umum & Dokter Gigi) per provinsi agar sinkron dengan domisili
        $addedFaskes = 0;
        if ($db->tableExists('faskes') && $db->fieldExists('kode_faskes', 'faskes')) {
            $hasTelp   = $db->fieldExists('telepon', 'faskes');
            $hasNoTelp = $db->fieldExists('no_telp', 'faskes');
            $hasStatus = $db->fieldExists('status_bpjs', 'faskes');

            $faskesSeed = [
                // Aceh
                ['FK1101', 'Puskesmas Baiturrahman', 'puskesmas', 'Jl. Teuku Umar No. 18, Baiturrahman, Kota Banda Aceh, Aceh', '0651-41101'],
                ['FK1102', 'Klinik Pratama Syiah Kuala', 'klinik pratama', 'Jl. Teuku Nyak Arief No. 45, Syiah Kuala, Kota Banda Aceh, Aceh', '0651-41102'],
                ['FG1101', 'Klinik Gigi Seulanga', 'dokter gigi', 'Jl. Cut Nyak Dhien No. 22, Kota Banda Aceh, Aceh', '0651-41103'],
                // Sumatera Utara
                ['FK1201', 'Puskesmas Medan Barat', 'puskesmas', 'Jl. Karya No. 88, Medan Barat, Kota Medan, Sumatera Utara', '061-661201'],
                ['FK1202', 'Klinik Pratama Petisah Medika', 'klinik pratama', 'Jl. Gatot Subroto No. 50, Medan Baru, Kota Medan, Sumatera Utara', '061-661202'],
                ['FK1203', 'Puskesmas Lubuk Pakam', 'puskesmas', 'Jl. Sudirman No. 14, Lubuk Pakam, Kabupaten Deli Serdang, Sumatera Utara', '061-7951203'],
                ['FG1201', 'Praktik Dokter Gigi Deli Sehat', 'dokter gigi', 'Jl. Iskandar Muda No. 31, Kota Medan, Sumatera Utara', '061-661204'],
                // Sumatera Barat
                ['FK1301', 'Puskesmas Padang Barat', 'puskesmas', 'Jl. Veteran No. 20, Padang Barat, Kota Padang, Sumatera Barat', '0751-701301'],
                ['FK1302', 'Klinik Pratama Ulak Karang', 'klinik pratama', 'Jl. S. Parman No. 65, Padang Utara, Kota Padang, Sumatera Barat', '0751-701302'],
                ['FG1301', 'Klinik Gigi Ranah Minang', 'dokter gigi', 'Jl. Khatib Sulaiman No. 19, Kota Padang, Sumatera Barat', '0751-701303'],
                // Riau
                ['FK1401', 'Puskesmas Sukajadi Pekanbaru', 'puskesmas', 'Jl. Rajawali No. 12, Sukajadi, Kota Pekanbaru, Riau', '0761-31401'],
                ['FK1402', 'Klinik Pratama Marpoyan Sehat', 'klinik pratama', 'Jl. Kaharuddin Nasution No. 44, Marpoyan Damai, Kota Pekanbaru, Riau', '0761-31402'],
                ['FG1401', 'Klinik Gigi Lancang Kuning', 'dokter gigi', 'Jl. Jend. Sudirman No. 72, Kota Pekanbaru, Riau', '0761-31403'],
                // Sumatera Selatan
                ['FK1601', 'Puskesmas Ilir Timur II', 'puskesmas', 'Jl. R. Soekamto No. 30, Ilir Timur II, Kota Palembang, Sumatera Selatan', '0711-351601'],
                ['FK1602', 'Klinik Pratama Musi Sehat', 'klinik pratama', 'Jl. Demang Lebar Daun No. 15, Ilir Barat I, Kota Palembang, Sumatera Selatan', '0711-351602'],
                ['FG1601', 'Klinik Gigi Sriwijaya Dental', 'dokter gigi', 'Jl. Kapten A. Rivai No. 25, Kota Palembang, Sumatera Selatan', '0711-351603'],
                // Lampung
                ['FK1801', 'Puskesmas Kedaton', 'puskesmas', 'Jl. Teuku Umar No. 40, Kedaton, Kota Bandar Lampung, Lampung', '0721-701801'],
                ['FK1802', 'Klinik Pratama Tanjung Karang', 'klinik pratama', 'Jl. Raden Intan No. 55, Tanjung Karang Pusat, Kota Bandar Lampung, Lampung', '0721-701802'],
                ['FG1801', 'Klinik Gigi Sai Bumi Lampung', 'dokter gigi', 'Jl. ZA. Pagar Alam No. 28, Kedaton, Kota Bandar Lampung, Lampung', '0721-701803'],
                // DKI Jakarta
                ['FK3101', 'Puskesmas Kecamatan Cempaka Putih', 'puskesmas', 'Jl. Rawasari Selatan No. 1, Cempaka Putih, Kota Jakarta Pusat, DKI Jakarta', '021-4243101'],
                ['FK3102', 'Puskesmas Kecamatan Gambir', 'puskesmas', 'Jl. Tanah Abang I No. 10, Gambir, Kota Jakarta Pusat, DKI Jakarta', '021-3843102'],
                ['FK3103', 'Klinik Pratama Kebayoran Sehat', 'klinik pratama', 'Jl. Dharmawangsa Raya No. 8, Kebayoran Baru, Kota Jakarta Selatan, DKI Jakarta', '021-7203103'],
                ['FG3101', 'Klinik Gigi Menteng Medika', 'dokter gigi', 'Jl. Proklamasi No. 42, Menteng, Kota Jakarta Pusat, DKI Jakarta', '021-3193104'],
                // Jawa Barat
                ['FK3201', 'Puskesmas Lengkong Bandung', 'puskesmas', 'Jl. Pelajar Pejuang 45 No. 32, Lengkong, Kota Bandung, Jawa Barat', '022-7303201'],
                ['FK3202', 'Klinik Pratama Dago Medika', 'klinik pratama', 'Jl. Ir. H. Juanda No. 108, Coblong, Kota Bandung, Jawa Barat', '022-2503202'],
                ['FK3203', 'Puskesmas Pekayon Jaya', 'puskesmas', 'Jl. Raya Pekayon No. 19, Bekasi Selatan, Kota Bekasi, Jawa Barat', '021-8243203'],
                ['FK3204', 'Puskesmas Bogor Tengah', 'puskesmas', 'Jl. Dewi Sartika No. 12, Bogor Tengah, Kota Bogor, Jawa Barat', '0251-8323204'],
                ['FG3201', 'Klinik Gigi Parahyangan', 'dokter gigi', 'Jl. Buah Batu No. 75, Kota Bandung, Jawa Barat', '022-7303205'],
                // Jawa Tengah
                ['FK3301', 'Puskesmas Gajahmungkur', 'puskesmas', 'Jl. Sultan Agung No. 92, Gajahmungkur, Kota Semarang, Jawa Tengah', '024-8443301'],
                ['FK3302', 'Klinik Pratama Pandansari', 'klinik pratama', 'Jl. Pemuda No. 48, Semarang Tengah, Kota Semarang, Jawa Tengah', '024-3543302'],
                ['FK3303', 'Puskesmas Laweyan Surakarta', 'puskesmas', 'Jl. Dr. Radjiman No. 210, Laweyan, Kota Surakarta, Jawa Tengah', '0271-713303'],
                ['FG3301', 'Klinik Gigi Simpang Lima', 'dokter gigi', 'Jl. Ahmad Yani No. 30, Kota Semarang, Jawa Tengah', '024-8443304'],
                // DI Yogyakarta
                ['FK3401', 'Puskesmas Gondokusuman I', 'puskesmas', 'Jl. Tunjung No. 1, Gondokusuman, Kota Yogyakarta, DI Yogyakarta', '0274-513401'],
                ['FK3402', 'Klinik Pratama Umbulharjo', 'klinik pratama', 'Jl. Veteran No. 64, Umbulharjo, Kota Yogyakarta, DI Yogyakarta', '0274-373402'],
                ['FK3403', 'Puskesmas Depok III Sleman', 'puskesmas', 'Jl. Ring Road Utara, Depok, Kabupaten Sleman, DI Yogyakarta', '0274-883403'],
                ['FG3401', 'Klinik Gigi Kotabaru', 'dokter gigi', 'Jl. Suroto No. 16, Gondokusuman, Kota Yogyakarta, DI Yogyakarta', '0274-513404'],
                // Jawa Timur
                ['FK3501', 'Puskesmas Mulyorejo Surabaya', 'puskesmas', 'Jl. Mulyorejo Utara No. 201, Mulyorejo, Kota Surabaya, Jawa Timur', '031-5943501'],
                ['FK3502', 'Klinik Pratama Gubeng Sehat', 'klinik pratama', 'Jl. Dharmawangsa No. 44, Gubeng, Kota Surabaya, Jawa Timur', '031-5023502'],
                ['FK3503', 'Puskesmas Klojen Malang', 'puskesmas', 'Jl. Jaksa Agung Suprapto No. 22, Klojen, Kota Malang, Jawa Timur', '0341-363503'],
                ['FG3501', 'Klinik Gigi Airlangga Dental', 'dokter gigi', 'Jl. Airlangga No. 18, Gubeng, Kota Surabaya, Jawa Timur', '031-5023504'],
                // Banten
                ['FK3601', 'Puskesmas Sukasari Tangerang', 'puskesmas', 'Jl. Perintis Kemerdekaan No. 11, Tangerang, Kota Tangerang, Banten', '021-5523601'],
                ['FK3602', 'Klinik Pratama Karawaci Medika', 'klinik pratama', 'Jl. Imam Bonjol No. 60, Karawaci, Kota Tangerang, Banten', '021-5573602'],
                ['FG3601', 'Klinik Gigi Cisadane Dental', 'dokter gigi', 'Jl. Kisamaun No. 27, Kota Tangerang, Banten', '021-5523603'],
                // Bali
                ['FK5101', 'Puskesmas I Denpasar Selatan', 'puskesmas', 'Jl. Raya Sesetan No. 20, Denpasar Selatan, Kota Denpasar, Bali', '0361-235101'],
                ['FK5102', 'Klinik Pratama Renon Medika', 'klinik pratama', 'Jl. Puputan Renon No. 50, Denpasar Timur, Kota Denpasar, Bali', '0361-235102'],
                ['FG5101', 'Klinik Gigi Dewata Dental', 'dokter gigi', 'Jl. Panjaitan No. 15, Denpasar Selatan, Kota Denpasar, Bali', '0361-235103'],
                // Nusa Tenggara Barat
                ['FK5201', 'Puskesmas Selaparang Mataram', 'puskesmas', 'Jl. Airlangga No. 14, Selaparang, Kota Mataram, Nusa Tenggara Barat', '0370-635201'],
                ['FK5202', 'Klinik Pratama Sasak Sehat', 'klinik pratama', 'Jl. Pejanggik No. 38, Kota Mataram, Nusa Tenggara Barat', '0370-635202'],
                ['FG5201', 'Klinik Gigi Rinjani Dental', 'dokter gigi', 'Jl. Majapahit No. 20, Kota Mataram, Nusa Tenggara Barat', '0370-635203'],
                // Nusa Tenggara Timur
                ['FK5301', 'Puskesmas Oebobo Kupang', 'puskesmas', 'Jl. W.J. Lalamentik No. 12, Oebobo, Kota Kupang, Nusa Tenggara Timur', '0380-825301'],
                ['FK5302', 'Klinik Pratama Flobamora', 'klinik pratama', 'Jl. El Tari No. 29, Oebobo, Kota Kupang, Nusa Tenggara Timur', '0380-825302'],
                ['FG5301', 'Klinik Gigi Cendana Dental', 'dokter gigi', 'Jl. Polisi Militer No. 10, Kota Kupang, Nusa Tenggara Timur', '0380-825303'],
                // Kalimantan Barat
                ['FK6101', 'Puskesmas Pontianak Kota', 'puskesmas', 'Jl. Alianyang No. 25, Pontianak Kota, Kota Pontianak, Kalimantan Barat', '0561-736101'],
                ['FK6102', 'Klinik Pratama Khatulistiwa', 'klinik pratama', 'Jl. Gajah Mada No. 40, Kota Pontianak, Kalimantan Barat', '0561-736102'],
                ['FG6101', 'Klinik Gigi Kapuas Dental', 'dokter gigi', 'Jl. Ahmad Yani No. 18, Kota Pontianak, Kalimantan Barat', '0561-736103'],
                // Kalimantan Selatan
                ['FK6301', 'Puskesmas Teluk Dalam', 'puskesmas', 'Jl. Sutoyo S No. 33, Banjarmasin Tengah, Kota Banjarmasin, Kalimantan Selatan', '0511-326301'],
                ['FK6302', 'Klinik Pratama Lambung Mangkurat', 'klinik pratama', 'Jl. Lambung Mangkurat No. 15, Kota Banjarmasin, Kalimantan Selatan', '0511-326302'],
                ['FG6301', 'Klinik Gigi Barito Dental', 'dokter gigi', 'Jl. Ahmad Yani Km 2, Kota Banjarmasin, Kalimantan Selatan', '0511-326303'],
                // Kalimantan Timur
                ['FK6401', 'Puskesmas Klandasan Ilir', 'puskesmas', 'Jl. Jend. Sudirman No. 48, Balikpapan Kota, Kota Balikpapan, Kalimantan Timur', '0542-736401'],
                ['FK6402', 'Puskesmas Samarinda Kota', 'puskesmas', 'Jl. Bhayangkara No. 20, Samarinda Kota, Kota Samarinda, Kalimantan Timur', '0541-746402'],
                ['FG6401', 'Klinik Gigi Mahakam Dental', 'dokter gigi', 'Jl. MT Haryono No. 35, Kota Balikpapan, Kalimantan Timur', '0542-736403'],
                // Sulawesi Utara
                ['FK7101', 'Puskesmas Wenang Manado', 'puskesmas', 'Jl. Sam Ratulangi No. 60, Wenang, Kota Manado, Sulawesi Utara', '0431-857101'],
                ['FK7102', 'Klinik Pratama Bunaken Sehat', 'klinik pratama', 'Jl. Piere Tendean No. 14, Kota Manado, Sulawesi Utara', '0431-857102'],
                ['FG7101', 'Klinik Gigi Klabat Dental', 'dokter gigi', 'Jl. Tololiu Supit No. 22, Kota Manado, Sulawesi Utara', '0431-857103'],
                // Sulawesi Selatan
                ['FK7301', 'Puskesmas Panakkukang', 'puskesmas', 'Jl. A.P. Pettarani No. 55, Panakkukang, Kota Makassar, Sulawesi Selatan', '0411-447301'],
                ['FK7302', 'Klinik Pratama Rappocini Medika', 'klinik pratama', 'Jl. Sultan Alauddin No. 82, Rappocini, Kota Makassar, Sulawesi Selatan', '0411-867302'],
                ['FG7301', 'Klinik Gigi Losari Dental', 'dokter gigi', 'Jl. Pengayoman No. 19, Panakkukang, Kota Makassar, Sulawesi Selatan', '0411-447303'],
                // Maluku
                ['FK8101', 'Puskesmas Sirimau Ambon', 'puskesmas', 'Jl. Dr. Tamaela No. 14, Sirimau, Kota Ambon, Maluku', '0911-358101'],
                ['FK8102', 'Klinik Pratama Pattimura', 'klinik pratama', 'Jl. A.Y. Patty No. 28, Sirimau, Kota Ambon, Maluku', '0911-358102'],
                ['FG8101', 'Klinik Gigi Manise Dental', 'dokter gigi', 'Jl. Diponegoro No. 11, Kota Ambon, Maluku', '0911-358103'],
                // Papua
                ['FK9101', 'Puskesmas Jayapura Utara', 'puskesmas', 'Jl. Sam Ratulangi No. 12, Jayapura Utara, Kota Jayapura, Papua', '0967-539101'],
                ['FK9102', 'Puskesmas Hamadi Jayapura', 'puskesmas', 'Jl. Raya Hamadi No. 20, Jayapura Selatan, Kota Jayapura, Papua', '0967-539102'],
                ['FK9103', 'Puskesmas Koya Barat', 'puskesmas', 'Jl. Poros Koya, Muara Tami, Kota Jayapura, Papua', '0967-589103'],
                ['FK9104', 'Puskesmas Sentani Kota', 'puskesmas', 'Jl. Kemiri Sentani, Kabupaten Jayapura, Papua', '0967-599104'],
                ['FG9101', 'Klinik Gigi Cenderawasih Jayapura', 'dokter gigi', 'Jl. Raya Abepura Kotaraja, Kota Jayapura, Papua', '0967-589105'],
                // Papua Barat
                ['FK9201', 'Puskesmas Manokwari Barat', 'puskesmas', 'Jl. Merdeka No. 18, Manokwari Barat, Kabupaten Manokwari, Papua Barat', '0986-219201'],
                ['FK9202', 'Klinik Pratama Wosi Sehat', 'klinik pratama', 'Jl. Trikora Wosi No. 32, Kabupaten Manokwari, Papua Barat', '0986-219202'],
                ['FG9201', 'Klinik Gigi Arfak Dental', 'dokter gigi', 'Jl. Yos Sudarso No. 14, Manokwari Barat, Papua Barat', '0986-219203'],
                // Papua Selatan
                ['FK9301', 'Puskesmas Mandala Merauke', 'puskesmas', 'Jl. Raya Mandala No. 25, Merauke, Kabupaten Merauke, Papua Selatan', '0971-329301'],
                ['FK9302', 'Klinik Pratama Rimbu Jaya', 'klinik pratama', 'Jl. Brawijaya No. 40, Kabupaten Merauke, Papua Selatan', '0971-329302'],
                ['FG9301', 'Klinik Gigi Anim Ha Dental', 'dokter gigi', 'Jl. Ahmad Yani No. 15, Kabupaten Merauke, Papua Selatan', '0971-329303'],
                // Papua Barat Daya
                ['FK9601', 'Puskesmas Sorong Barat', 'puskesmas', 'Jl. Basuki Rahmat No. 30, Sorong, Kota Sorong, Papua Barat Daya', '0951-329601'],
                ['FK9602', 'Klinik Pratama Remu Medika', 'klinik pratama', 'Jl. Jend. Ahmad Yani No. 55, Sorong Timur, Kota Sorong, Papua Barat Daya', '0951-329602'],
                ['FG9601', 'Klinik Gigi Raja Ampat Dental', 'dokter gigi', 'Jl. Sam Ratulangi No. 17, Kota Sorong, Papua Barat Daya', '0951-329603'],
            ];

            foreach ($faskesSeed as $f) {
                [$kode, $nama, $jenis, $alamat, $telp] = $f;

                $exists = $db->table('faskes')
                    ->groupStart()
                        ->where('kode_faskes', $kode)
                        ->orWhere('LOWER(TRIM(nama_faskes))', strtolower($nama))
                    ->groupEnd()
                    ->countAllResults() > 0;

                if ($exists) {
                    continue;
                }

                $row = [
                    'kode_faskes'  => $kode,
                    'nama_faskes'  => $nama,
                    'jenis_faskes' => $jenis,
                    'alamat'       => $alamat,
                ];
                if ($hasTelp) {
                    $row['telepon'] = $telp;
                } elseif ($hasNoTelp) {
                    $row['no_telp'] = $telp;
                }
                if ($hasStatus) {
                    $row['status_bpjs'] = 'Aktif';
                }

                $db->table('faskes')->insert($row);
                $addedFaskes++;
            }
        }

        echo "Seeder Wilayah & Faskes Nasional selesai: +{$addedProv} provinsi, +{$addedKab} kab/kota, +{$addedKec} kecamatan, +{$addedKel} kelurahan, +{$addedCabang} kantor cabang, +{$addedFaskes} faskes.\n";
    }
}