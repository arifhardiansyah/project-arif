<?php

namespace App\Controllers;

use CodeIgniter\Database\BaseConnection;
use Config\Database;
use Config\Services;

class PortalPages extends BaseController
{
    protected function renderPortalPage(array $cfg)
    {
        $tabs         = $cfg['tabs'] ?? [];
        $validSlugs   = array_map(static fn (array $t): string => (string) $t['slug'], $tabs);
        $requestedTab = strtolower(trim((string) $this->request->getGet('tab')));
        $activeTab    = in_array($requestedTab, $validSlugs, true) ? $requestedTab : ($validSlugs[0] ?? 'utama');

        return view('portal/page_template', [
            'title'            => $cfg['title'],
            'meta_description' => $cfg['meta_description'] ?? $cfg['title'],
            'hero_title'       => $cfg['hero_title'],
            'group_label'      => $cfg['group_label'],
            'banner_url'       => Services::pageBanner()->getBannerUrl($cfg['banner_key']),
            'active_tab'       => $activeTab,
            'tabs'             => $tabs,
            'extra_type'       => $cfg['extra_type'] ?? null,
            'extra_data'       => $cfg['extra_data'] ?? [],
        ]);
    }

    // ==================== 1. MENU LAYANAN ====================

    public function alamatBpjs()
    {
        $regions = [
            'kantor-pusat' => [
                'slug'         => 'kantor-pusat',
                'tab_label'    => 'Kantor Pusat',
                'title'        => 'Kantor Pusat BPJS Kesehatan',
                'coverage'     => 'Tingkat Nasional — Republik Indonesia',
                'head_address' => 'Jl. Letjen Suprapto Kav. 20 No. 14, Kel. Cempaka Putih Timur, Kec. Cempaka Putih, Kota Jakarta Pusat - Daerah Khusus Jakarta 10510',
                'head_phone'   => '(021) 4212938 / Care Center 165',
                'offices'      => [
                    [
                        'kode'     => 'KP-001',
                        'nama'     => 'Kantor Pusat BPJS Kesehatan',
                        'provinsi' => 'Daerah Khusus Jakarta',
                        'alamat'   => 'Jl. Letjen Suprapto Kav. 20 No. 14, Kel. Cempaka Putih Timur, Kec. Cempaka Putih, Kota Jakarta Pusat - Daerah Khusus Jakarta 10510',
                        'telepon'  => '(021) 4212938 / Care Center 165',
                        'from_db'  => false,
                    ],
                ],
            ],
            'kedeputian-wilayah-i' => [
                'slug'         => 'kedeputian-wilayah-i',
                'tab_label'    => 'Kedeputian Wilayah I',
                'title'        => 'Kedeputian Wilayah I (Sumatera Utara & Aceh)',
                'coverage'     => 'Aceh & Sumatera Utara',
                'head_address' => 'Jl. Karya No. 135, Karang Berombak, Kec. Medan Barat, Kota Medan, Sumatera Utara',
                'head_phone'   => '061-6613825 / Care Center 165',
                'offices'      => [
                    ['kode' => 'KC-BNA', 'nama' => 'KC Banda Aceh', 'provinsi' => 'Aceh', 'alamat' => 'Jl. Cut Nyak Dhien No. 60, Lamteumen Timur, Kota Banda Aceh, Aceh', 'telepon' => 'Care Center 165', 'from_db' => false],
                ],
            ],
            'kedeputian-wilayah-ii' => [
                'slug'         => 'kedeputian-wilayah-ii',
                'tab_label'    => 'Kedeputian Wilayah II',
                'title'        => 'Kedeputian Wilayah II (Riau, Kepri, Sumbar & Jambi)',
                'coverage'     => 'Riau, Kepulauan Riau, Sumatera Barat & Jambi',
                'head_address' => 'Jl. Jend. Sudirman, Kota Pekanbaru, Riau',
                'head_phone'   => 'Care Center 165',
                'offices'      => [
                    ['kode' => 'KC-PKU', 'nama' => 'KC Pekanbaru', 'provinsi' => 'Riau', 'alamat' => 'Jl. Jend. Sudirman, Kota Pekanbaru, Riau', 'telepon' => 'Care Center 165', 'from_db' => false],
                    ['kode' => 'KC-PDG', 'nama' => 'KC Padang', 'provinsi' => 'Sumatera Barat', 'alamat' => 'Jl. Khatib Sulaiman, Kota Padang, Sumatera Barat', 'telepon' => 'Care Center 165', 'from_db' => false],
                    ['kode' => 'KC-BTM', 'nama' => 'KC Batam', 'provinsi' => 'Kepulauan Riau', 'alamat' => 'Jl. Gurindam, Batam Centre, Kota Batam, Kepulauan Riau', 'telepon' => 'Care Center 165', 'from_db' => false],
                    ['kode' => 'KC-JMB', 'nama' => 'KC Jambi', 'provinsi' => 'Jambi', 'alamat' => 'Jl. Jend. Sudirman, Thehok, Kota Jambi, Jambi', 'telepon' => 'Care Center 165', 'from_db' => false],
                ],
            ],
            'kedeputian-wilayah-iii' => [
                'slug'         => 'kedeputian-wilayah-iii',
                'tab_label'    => 'Kedeputian Wilayah III',
                'title'        => 'Kedeputian Wilayah III (Sumbagsel & Babel)',
                'coverage'     => 'Sumatera Selatan, Kep. Bangka Belitung, Bengkulu & Lampung',
                'head_address' => 'Jl. R. Soekamto, Ilir Timur II, Kota Palembang, Sumatera Selatan',
                'head_phone'   => 'Care Center 165',
                'offices'      => [
                    ['kode' => 'KC-PLG', 'nama' => 'KC Palembang', 'provinsi' => 'Sumatera Selatan', 'alamat' => 'Jl. R. Soekamto, Ilir Timur II, Kota Palembang, Sumatera Selatan', 'telepon' => 'Care Center 165', 'from_db' => false],
                    ['kode' => 'KC-BDL', 'nama' => 'KC Bandar Lampung', 'provinsi' => 'Lampung', 'alamat' => 'Jl. ZA. Pagar Alam, Kedaton, Kota Bandar Lampung, Lampung', 'telepon' => 'Care Center 165', 'from_db' => false],
                    ['kode' => 'KC-BKL', 'nama' => 'KC Bengkulu', 'provinsi' => 'Bengkulu', 'alamat' => 'Jl. Pembangunan, Padang Harapan, Kota Bengkulu, Bengkulu', 'telepon' => 'Care Center 165', 'from_db' => false],
                    ['kode' => 'KC-PGK', 'nama' => 'KC Pangkalpinang', 'provinsi' => 'Kepulauan Bangka Belitung', 'alamat' => 'Jl. Jend. Sudirman, Kota Pangkalpinang, Kep. Bangka Belitung', 'telepon' => 'Care Center 165', 'from_db' => false],
                ],
            ],
            'kedeputian-wilayah-iv' => [
                'slug'         => 'kedeputian-wilayah-iv',
                'tab_label'    => 'Kedeputian Wilayah IV',
                'title'        => 'Kedeputian Wilayah IV (DKI Jakarta & Banten)',
                'coverage'     => 'DKI Jakarta, Banten & Bogor/Depok/Bekasi',
                'head_address' => 'Jl. Proklamasi No. 94A, Pegangsaan, Kec. Menteng, Kota Jakarta Pusat',
                'head_phone'   => '021-31924250 / Care Center 165',
                'offices'      => [
                    ['kode' => 'KC-TNG', 'nama' => 'KC Tangerang', 'provinsi' => 'Banten', 'alamat' => 'Jl. Perintis Kemerdekaan, Kota Tangerang, Banten', 'telepon' => 'Care Center 165', 'from_db' => false],
                ],
            ],
            'kedeputian-wilayah-v' => [
                'slug'         => 'kedeputian-wilayah-v',
                'tab_label'    => 'Kedeputian Wilayah V',
                'title'        => 'Kedeputian Wilayah V (Jawa Barat)',
                'coverage'     => 'Jawa Barat',
                'head_address' => 'Jl. Pelajar Pejuang 45 No. 66, Kota Bandung, Jawa Barat',
                'head_phone'   => '022-7317056 / Care Center 165',
                'offices'      => [
                    ['kode' => 'KC-CRB', 'nama' => 'KC Cirebon', 'provinsi' => 'Jawa Barat', 'alamat' => 'Jl. Dr. Sudarsono, Kota Cirebon, Jawa Barat', 'telepon' => 'Care Center 165', 'from_db' => false],
                ],
            ],
            'kedeputian-wilayah-vi' => [
                'slug'         => 'kedeputian-wilayah-vi',
                'tab_label'    => 'Kedeputian Wilayah VI',
                'title'        => 'Kedeputian Wilayah VI (Jawa Tengah & DIY)',
                'coverage'     => 'Jawa Tengah & DI Yogyakarta',
                'head_address' => 'Jl. Sultan Agung No. 144, Kota Semarang, Jawa Tengah',
                'head_phone'   => 'Care Center 165',
                'offices'      => [
                    ['kode' => 'KC-YOG', 'nama' => 'KC Yogyakarta', 'provinsi' => 'DI Yogyakarta', 'alamat' => 'Jl. Gedong Kuning Selatan, Kota Yogyakarta, DI Yogyakarta', 'telepon' => 'Care Center 165', 'from_db' => false],
                    ['kode' => 'KC-SLO', 'nama' => 'KC Surakarta', 'provinsi' => 'Jawa Tengah', 'alamat' => 'Jl. Prof. Dr. Soeharso, Kota Surakarta, Jawa Tengah', 'telepon' => 'Care Center 165', 'from_db' => false],
                ],
            ],
            'kedeputian-wilayah-vii' => [
                'slug'         => 'kedeputian-wilayah-vii',
                'tab_label'    => 'Kedeputian Wilayah VII',
                'title'        => 'Kedeputian Wilayah VII (Jawa Timur)',
                'coverage'     => 'Jawa Timur',
                'head_address' => 'Jl. Raya Dharmahusada Indah No. 2, Kota Surabaya, Jawa Timur',
                'head_phone'   => '031-5947747 / Care Center 165',
                'offices'      => [
                    ['kode' => 'KC-MLG', 'nama' => 'KC Malang', 'provinsi' => 'Jawa Timur', 'alamat' => 'Jl. Tumenggung Suryo, Kota Malang, Jawa Timur', 'telepon' => 'Care Center 165', 'from_db' => false],
                ],
            ],
            'kedeputian-wilayah-viii' => [
                'slug'         => 'kedeputian-wilayah-viii',
                'tab_label'    => 'Kedeputian Wilayah VIII',
                'title'        => 'Kedeputian Wilayah VIII (Kalimantan)',
                'coverage'     => 'Kalimantan Timur, Selatan, Tengah, Utara & Barat',
                'head_address' => 'Jl. Jend. Sudirman, Kota Balikpapan, Kalimantan Timur',
                'head_phone'   => 'Care Center 165',
                'offices'      => [
                    ['kode' => 'KC-BPN', 'nama' => 'KC Balikpapan', 'provinsi' => 'Kalimantan Timur', 'alamat' => 'Jl. Jend. Sudirman, Kota Balikpapan, Kalimantan Timur', 'telepon' => 'Care Center 165', 'from_db' => false],
                    ['kode' => 'KC-BJM', 'nama' => 'KC Banjarmasin', 'provinsi' => 'Kalimantan Selatan', 'alamat' => 'Jl. Ahmad Yani, Kota Banjarmasin, Kalimantan Selatan', 'telepon' => 'Care Center 165', 'from_db' => false],
                    ['kode' => 'KC-PTK', 'nama' => 'KC Pontianak', 'provinsi' => 'Kalimantan Barat', 'alamat' => 'Jl. Alianyang, Kota Pontianak, Kalimantan Barat', 'telepon' => 'Care Center 165', 'from_db' => false],
                ],
            ],
            'kedeputian-wilayah-ix' => [
                'slug'         => 'kedeputian-wilayah-ix',
                'tab_label'    => 'Kedeputian Wilayah IX',
                'title'        => 'Kedeputian Wilayah IX (Sulselbartra & Maluku)',
                'coverage'     => 'Sulawesi Selatan, Sulawesi Barat, Sulawesi Tenggara & Maluku',
                'head_address' => 'Jl. A.P. Pettarani No. 78, Kota Makassar, Sulawesi Selatan',
                'head_phone'   => '0411-447090 / Care Center 165',
                'offices'      => [
                    ['kode' => 'KC-KDI', 'nama' => 'KC Kendari', 'provinsi' => 'Sulawesi Tenggara', 'alamat' => 'Jl. Sao-Sao, Kota Kendari, Sulawesi Tenggara', 'telepon' => 'Care Center 165', 'from_db' => false],
                    ['kode' => 'KC-AMQ', 'nama' => 'KC Ambon', 'provinsi' => 'Maluku', 'alamat' => 'Jl. Dr. Tamaela, Kota Ambon, Maluku', 'telepon' => 'Care Center 165', 'from_db' => false],
                ],
            ],
            'kedeputian-wilayah-x' => [
                'slug'         => 'kedeputian-wilayah-x',
                'tab_label'    => 'Kedeputian Wilayah X',
                'title'        => 'Kedeputian Wilayah X (Suluttenggomalut)',
                'coverage'     => 'Sulawesi Utara, Sulawesi Tengah, Gorontalo & Maluku Utara',
                'head_address' => 'Jl. Tololiu Supit, Kota Manado, Sulawesi Utara',
                'head_phone'   => 'Care Center 165',
                'offices'      => [
                    ['kode' => 'KC-MDC', 'nama' => 'KC Manado', 'provinsi' => 'Sulawesi Utara', 'alamat' => 'Jl. Tololiu Supit, Kota Manado, Sulawesi Utara', 'telepon' => 'Care Center 165', 'from_db' => false],
                    ['kode' => 'KC-PLW', 'nama' => 'KC Palu', 'provinsi' => 'Sulawesi Tengah', 'alamat' => 'Jl. Moh. Yamin, Kota Palu, Sulawesi Tengah', 'telepon' => 'Care Center 165', 'from_db' => false],
                    ['kode' => 'KC-GTO', 'nama' => 'KC Gorontalo', 'provinsi' => 'Gorontalo', 'alamat' => 'Jl. Prof. Dr. J.A. Katili, Kota Gorontalo, Gorontalo', 'telepon' => 'Care Center 165', 'from_db' => false],
                ],
            ],
            'kedeputian-wilayah-xi' => [
                'slug'         => 'kedeputian-wilayah-xi',
                'tab_label'    => 'Kedeputian Wilayah XI',
                'title'        => 'Kedeputian Wilayah XI (Bali, NTB & NTT)',
                'coverage'     => 'Bali, Nusa Tenggara Barat & Nusa Tenggara Timur',
                'head_address' => 'Jl. Panjaitan No. 6, Renon, Kota Denpasar, Bali',
                'head_phone'   => '0361-234886 / Care Center 165',
                'offices'      => [
                    ['kode' => 'KC-MTR', 'nama' => 'KC Mataram', 'provinsi' => 'Nusa Tenggara Barat', 'alamat' => 'Jl. Majapahit, Kota Mataram, NTB', 'telepon' => 'Care Center 165', 'from_db' => false],
                    ['kode' => 'KC-KPG', 'nama' => 'KC Kupang', 'provinsi' => 'Nusa Tenggara Timur', 'alamat' => 'Jl. Polisi Militer, Kota Kupang, NTT', 'telepon' => 'Care Center 165', 'from_db' => false],
                ],
            ],
            'kedeputian-wilayah-xii' => [
                'slug'         => 'kedeputian-wilayah-xii',
                'tab_label'    => 'Kedeputian Wilayah XII',
                'title'        => 'Kedeputian Wilayah XII (Tanah Papua)',
                'coverage'     => 'Papua, Papua Barat, Papua Tengah, Papua Selatan, Papua Pegunungan & Papua Barat Daya',
                'head_address' => 'Jl. Raya Abepura Kotaraja, Kota Jayapura, Papua',
                'head_phone'   => '0967-581455 / Care Center 165',
                'offices'      => [
                    ['kode' => 'KC-SOQ', 'nama' => 'KC Sorong', 'provinsi' => 'Papua Barat Daya', 'alamat' => 'Jl. Basuki Rahmat, Kota Sorong, Papua Barat Daya', 'telepon' => 'Care Center 165', 'from_db' => false],
                    ['kode' => 'KC-MKQ', 'nama' => 'KC Merauke', 'provinsi' => 'Papua Selatan', 'alamat' => 'Jl. Raya Mandala, Merauke, Papua Selatan', 'telepon' => 'Care Center 165', 'from_db' => false],
                ],
            ],
        ];

        // Deteksi wilayah akurat untuk baris tabel kantor_cabang (berdasar romawi, nama kota/provinsi, atau kode telepon)
        $detectRegion = static function (array $cb): string {
            $haystack = strtolower(
                ($cb['kanwil'] ?? '') . ' ' .
                ($cb['provinsi_cakupan'] ?? '') . ' ' .
                ($cb['nama_cabang'] ?? '') . ' ' .
                ($cb['kode_cabang'] ?? '') . ' ' .
                ($cb['alamat'] ?? $cb['alamat_cabang'] ?? $cb['alamat_kantor'] ?? '')
            );
            $telp = preg_replace('/[^0-9]/', '', (string) ($cb['telepon'] ?? ''));

            if (preg_match('/wilayah\s+(xii|xi|ix|x|viii|vii|vi|iv|v|iii|ii|i)\b/i', $haystack, $m)) {
                return 'kedeputian-wilayah-' . strtolower($m[1]);
            }

            $rules = [
                'kedeputian-wilayah-xii'  => ['papua', 'jayapura', 'sorong', 'merauke', 'manokwari', 'timika', 'biak', '0967'],
                'kedeputian-wilayah-xi'   => ['bali', 'denpasar', 'ntb', 'ntt', 'mataram', 'kupang', 'nusra', '0361'],
                'kedeputian-wilayah-x'    => ['sulawesi utara', 'sulawesi tengah', 'gorontalo', 'maluku utara', 'manado', 'palu', 'ternate'],
                'kedeputian-wilayah-ix'   => ['sulawesi selatan', 'sulawesi barat', 'sulawesi tenggara', 'makassar', 'kendari', 'ambon', 'maluku', '0411'],
                'kedeputian-wilayah-viii' => ['kalimantan', 'balikpapan', 'samarinda', 'banjarmasin', 'pontianak', 'palangkaraya'],
                'kedeputian-wilayah-vii'  => ['jawa timur', 'jatim', 'surabaya', 'malang', 'sidoarjo', 'kediri', 'jember', '031'],
                'kedeputian-wilayah-vi'   => ['jawa tengah', 'jateng', 'semarang', 'yogyakarta', 'diy', 'surakarta', 'solo', '024'],
                'kedeputian-wilayah-v'    => ['jawa barat', 'jabar', 'bandung', 'cirebon', 'tasikmalaya', 'sukabumi', '022'],
                'kedeputian-wilayah-iv'   => ['jakarta', 'dki', 'banten', 'jabodetabek', 'tangerang', 'bekasi', 'depok', 'bogor', '021'],
                'kedeputian-wilayah-iii'  => ['sumatera selatan', 'sumsel', 'palembang', 'lampung', 'bengkulu', 'bangka', 'pangkalpinang', 'sumbagsel'],
                'kedeputian-wilayah-ii'   => ['riau', 'pekanbaru', 'padang', 'sumatera barat', 'sumbar', 'batam', 'jambi', 'kepri'],
                'kedeputian-wilayah-i'    => ['sumatera utara', 'sumut', 'aceh', 'medan', 'banda aceh', 'sumbagut', '061'],
            ];

            foreach ($rules as $slug => $keywords) {
                foreach ($keywords as $kw) {
                    if ($kw !== '' && (str_contains($haystack, $kw) || ($telp !== '' && str_starts_with($telp, $kw)))) {
                        return $slug;
                    }
                }
            }

            return 'kedeputian-wilayah-iv';
        };

        // Alamat cadangan bila kolom alamat di tabel kantor_cabang kosong
        $knownAddresses = [
            'surabaya'  => 'Jl. Raya Dharmahusada Indah No. 2, Kec. Mulyorejo, Kota Surabaya, Jawa Timur',
            'semarang'  => 'Jl. Sultan Agung No. 144, Kec. Gajahmungkur, Kota Semarang, Jawa Tengah',
            'jayapura'  => 'Jl. Raya Abepura Kotaraja, Kec. Abepura, Kota Jayapura, Papua',
            'medan'     => 'Jl. Karya No. 135, Karang Berombak, Kec. Medan Barat, Kota Medan, Sumatera Utara',
            'makassar'  => 'Jl. A.P. Pettarani No. 78, Kec. Panakkukang, Kota Makassar, Sulawesi Selatan',
            'jakarta'   => 'Jl. Proklamasi No. 94A, Pegangsaan, Kec. Menteng, Kota Jakarta Pusat, DKI Jakarta',
            'bandung'   => 'Jl. Pelajar Pejuang 45 No. 66, Kec. Lengkong, Kota Bandung, Jawa Barat',
            'denpasar'  => 'Jl. Panjaitan No. 6, Sumerta Kelod, Renon, Kota Denpasar, Bali',
        ];

        /** @var BaseConnection $db */
        $db = Database::connect();
        if ($db->tableExists('kantor_cabang')) {
            $rows = $db->table('kantor_cabang')->orderBy('nama_cabang', 'ASC')->get()->getResultArray();
            foreach ($rows as $cb) {
                $target = $detectRegion($cb);
                if (!isset($regions[$target]) || $target === 'kantor-pusat') {
                    continue;
                }

                $nama     = trim((string) ($cb['nama_cabang'] ?? 'Kantor Cabang BPJS Kesehatan'));
                $provinsi = trim((string) ($cb['provinsi_cakupan'] ?? $regions[$target]['coverage']));

                // Cari alamat di beberapa kemungkinan nama kolom tabel
                $alamatRaw = '';
                foreach (['alamat', 'alamat_cabang', 'alamat_kantor', 'lokasi'] as $col) {
                    $val = trim((string) ($cb[$col] ?? ''));
                    if ($val !== '' && $val !== '-') {
                        $alamatRaw = $val;
                        break;
                    }
                }

                if ($alamatRaw === '') {
                    $namaLower = strtolower($nama . ' ' . $provinsi);
                    foreach ($knownAddresses as $cityKey => $cityAddr) {
                        if (str_contains($namaLower, $cityKey)) {
                            $alamatRaw = $cityAddr;
                            break;
                        }
                    }
                }

                if ($alamatRaw === '') {
                    $alamatRaw = $nama . ($provinsi !== '' ? ' — Wilayah ' . $provinsi : '');
                }

                $entry = [
                    'kode'     => (string) ($cb['kode_cabang'] ?? 'KC'),
                    'nama'     => $nama,
                    'provinsi' => $provinsi,
                    'alamat'   => $alamatRaw,
                    'telepon'  => trim((string) ($cb['telepon'] ?? '')) ?: 'Care Center 165',
                    'from_db'  => true,
                ];

                array_unshift($regions[$target]['offices'], $entry);
            }
        }

        $requestedTab = strtolower(trim((string) $this->request->getGet('tab')));
        $activeTab    = isset($regions[$requestedTab]) ? $requestedTab : 'kantor-pusat';

        return view('portal/alamat_bpjs', [
            'title'            => 'Alamat BPJS Kesehatan - Layanan',
            'meta_description' => 'Direktori lengkap Kantor Pusat dan Kedeputian Wilayah I hingga XII BPJS Kesehatan di seluruh Indonesia.',
            'banner_url'       => Services::pageBanner()->getBannerUrl('layanan_alamat'),
            'active_tab'       => $activeTab,
            'regions'          => array_values($regions),
        ]);
    }
    public function autodebit()
    {
        return $this->renderPortalPage([
            'title'       => 'Layanan Autodebit - BPJS Kesehatan',
            'hero_title'  => 'Layanan Autodebit',
            'group_label' => 'Layanan',
            'banner_key'  => 'layanan_autodebit',
            'tabs'        => [
                [
                    'slug'  => 'ketentuan-autodebit',
                    'label' => 'Ketentuan Autodebit',
                    'items' => [
                        [
                            'title' => 'Apa Itu Layanan Autodebit BPJS Kesehatan?',
                            'body'  => '<p class="mb-3">Layanan Autodebit adalah mekanisme pendebetan iuran JKN-KIS secara otomatis setiap bulan dari rekening bank atau dompet digital peserta PBPU dan Bukan Pekerja (Mandiri) agar status kepesertaan selalu aktif tanpa khawatir lupa bayar.</p>'
                                . '<ul class="mb-3"><li>Pendebetan dilakukan otomatis setiap bulan pada tanggal 5 s.d. tanggal 20 (percobaan ulang otomatis bila saldo awal kurang).</li><li>Peserta baru PBPU/BP wajib mendaftarkan autodebit untuk seluruh anggota keluarga dalam satu Kartu Keluarga.</li></ul>'
                                . '<a href="' . base_url('dashboard/iuran') . '" class="btn btn-sm rounded-pill px-3 fw-semibold text-white" style="background-color:#16467e;">Cek Status Iuran Anda</a>',
                        ],
                    ],
                ],
                [
                    'slug'  => 'kanal-pendaftaran',
                    'label' => 'Kanal Pendaftaran Autodebit',
                    'items' => [
                        [
                            'title' => 'Bank Mitra & Kanal Non-Bank',
                            'body'  => '<ul class="mb-0">'
                                . '<li class="mb-2"><strong>Perbankan (Debit Rekening):</strong> Bank Mandiri, BRI, BNI, BTN, BCA, dan BSI melalui aplikasi Mobile JKN maupun kantor cabang bank.</li>'
                                . '<li class="mb-0"><strong>Kanal Non-Bank:</strong> Finpay, i.Saku, GoPay, DANA, OVO, dan mitra fintech resmi yang terhubung pada menu Pendaftaran Autodebit di aplikasi Mobile JKN.</li>'
                                . '</ul>',
                        ],
                        [
                            'title' => 'Cara Daftar Autodebit di Mobile JKN',
                            'body'  => '<ol class="mb-0">'
                                . '<li>Buka aplikasi Mobile JKN dan pilih menu <strong>Pendaftaran Autodebit</strong>.</li>'
                                . '<li>Pilih kanal bank atau non-bank yang diinginkan lalu baca dan setujui syarat ketentuan.</li>'
                                . '<li>Masukkan nomor rekening / nomor ponsel akun, verifikasi kode OTP, dan aktivasi autodebit selesai.</li>'
                                . '</ol>',
                        ],
                    ],
                ],
            ],
        ]);
    }

    public function programRehab()
    {
        return $this->renderPortalPage([
            'title'       => 'Program Rehab - Layanan BPJS Kesehatan',
            'hero_title'  => 'Program Rehab',
            'group_label' => 'Layanan',
            'banner_key'  => 'layanan_rehab',
            'tabs'        => [
                [
                    'slug'  => 'tentang-rehab',
                    'label' => 'Tentang Program REHAB',
                    'items' => [
                        [
                            'title' => 'Rencana Pembayaran Bertahap (REHAB)',
                            'body'  => '<p class="mb-3">Program REHAB (Rencana Pembayaran Bertahap) adalah program keringanan dari BPJS Kesehatan bagi peserta segmen PBPU dan BP yang memiliki tunggakan iuran agar dapat melunasi tunggakan secara dicicil setiap bulan hingga status kepesertaan aktif kembali.</p>'
                                . '<a href="' . base_url('dashboard/rehab') . '" class="btn btn-sm rounded-pill px-3 fw-semibold text-white" style="background-color:#16467e;">Buka Kalkulator Simulasi REHAB</a>',
                        ],
                    ],
                ],
                [
                    'slug'  => 'syarat-ketentuan',
                    'label' => 'Syarat & Ketentuan',
                    'items' => [
                        [
                            'title' => 'Kriteria Peserta Program REHAB',
                            'body'  => '<ul class="mb-0">'
                                . '<li>Peserta segmen PBPU / BP yang memiliki tunggakan iuran <strong>4 sampai dengan 24 bulan</strong>.</li>'
                                . '<li>Pendaftaran dilakukan melalui aplikasi Mobile JKN atau Care Center 165 hingga tanggal 28 bulan berjalan.</li>'
                                . '<li>Maksimal periode cicilan adalah <strong>setengah dari jumlah bulan tertunggak</strong> (maksimal 12 siklus pembayaran).</li>'
                                . '<li>Status kepesertaan otomatis aktif kembali segera setelah seluruh cicilan dan iuran bulan berjalan dilunasi.</li>'
                                . '</ul>',
                        ],
                    ],
                ],
            ],
        ]);
    }

    public function programPesiar()
    {
        return $this->renderPortalPage([
            'title'       => 'Program Pesiar - Layanan BPJS Kesehatan',
            'hero_title'  => 'Program Pesiar',
            'group_label' => 'Layanan',
            'banner_key'  => 'layanan_pesiar',
            'tabs'        => [
                [
                    'slug'  => 'tentang-pesiar',
                    'label' => 'Tentang Program PESIAR',
                    'items' => [
                        [
                            'title' => 'Petakan, Sisir, Advokasi, dan Registrasi (PESIAR)',
                            'body'  => '<p class="mb-3">Program PESIAR merupakan kegiatan pemasaran sosial terencana BPJS Kesehatan bersama Pemerintah Desa/Kelurahan untuk memetakan penduduk yang belum terdaftar JKN, menyisir kepesertaan non-aktif, mengadvokasi pembiayaan daerah/mandiri, hingga membantu proses registrasi warga desa secara langsung.</p>'
                                . '<ul class="mb-0">'
                                . '<li><strong>Petakan:</strong> Mengidentifikasi penduduk desa yang belum menjadi peserta JKN atau berstatus non-aktif.</li>'
                                . '<li><strong>Sisir:</strong> Agen PESIAR mendatangi rumah warga untuk verifikasi data kependudukan dan sosialisasi manfaat JKN.</li>'
                                . '<li><strong>Advokasi:</strong> Berkoordinasi dengan perangkat desa, Dinas Sosial, atau Pemda terkait pengusulan bantuan iuran.</li>'
                                . '<li><strong>Registrasi:</strong> Membantu pendaftaran langsung kepesertaan JKN-KIS bagi warga desa.</li>'
                                . '</ul>',
                        ],
                    ],
                ],
                [
                    'slug'  => 'manfaat-desa',
                    'label' => 'Peran Agen & Desa',
                    'items' => [
                        [
                            'title' => 'Sinergi Menuju Universal Health Coverage (UHC) Desa',
                            'body'  => '<p class="mb-0">Melalui agen PESIAR yang direkomendasikan oleh Kepala Desa/Lurah, masyarakat di wilayah pelosok mendapatkan akses pendampingan administrasi kepesertaan tanpa harus menempuh jarak jauh ke Kantor Cabang BPJS Kesehatan.</p>',
                        ],
                    ],
                ],
            ],
        ]);
    }

    // ==================== 2. MENU INFORMASI PUBLIK ====================

    public function infoBerkala()
    {
        /** @var BaseConnection $db */
        $db       = Database::connect();
        $regulasi = $db->tableExists('regulasi')
            ? $db->table('regulasi')->orderBy('id', 'DESC')->limit(8)->get()->getResultArray()
            : [];

        return $this->renderPortalPage([
            'title'       => 'Informasi Diumumkan Secara Berkala - Informasi Publik',
            'hero_title'  => 'Diumumkan Secara Berkala',
            'group_label' => 'Informasi Publik',
            'banner_key'  => 'info_berkala',
            'extra_type'  => 'regulasi_list',
            'extra_data'  => ['regulasi' => $regulasi],
            'tabs'        => [
                [
                    'slug'  => 'profil-kinerja',
                    'label' => 'Profil & Laporan Kinerja',
                    'items' => [
                        [
                            'title' => 'Informasi Profil Badan Publik & Struktur Organisasi',
                            'body'  => '<p class="mb-2">Informasi mengenai kedudukan, domisili, alamat lengkap, visi-misi, tugas fungsi, serta susunan Direksi dan Dewan Pengawas BPJS Kesehatan yang diperbarui secara berkala minimal setiap 6 bulan sekali.</p>'
                                . '<a href="' . base_url('tentang-kami') . '" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold">Lihat Profil &amp; Struktur Organisasi</a>',
                        ],
                        [
                            'title' => 'Laporan Pengelolaan Program & Laporan Keuangan Tahunan',
                            'body'  => '<p class="mb-0">Ringkasan laporan keuangan Dana Jaminan Sosial (DJS) Kesehatan dan BPJS Kesehatan yang telah diaudit oleh Kantor Akuntan Publik independen dengan opini Wajar Tanpa Modifikasian (WTM), beserta laporan tahunan kinerja kepesertaan dan pelayanan.</p>',
                        ],
                    ],
                ],
                [
                    'slug'  => 'regulasi-tarif',
                    'label' => 'Regulasi & Statistik JKN',
                    'items' => [
                        [
                            'title' => 'Daftar Peraturan & Kebijakan JKN Terkini',
                            'body'  => '<p class="mb-2">Seluruh Undang-Undang, Peraturan Presiden, Peraturan Menteri Kesehatan, dan Peraturan BPJS Kesehatan yang menjadi dasar penyelenggaraan Program JKN-KIS tersedia pada daftar regulasi di bawah atau halaman khusus <a href="' . base_url('informasi/regulasi') . '" class="fw-semibold">Regulasi JKN</a>.</p>',
                        ],
                    ],
                ],
            ],
        ]);
    }

    public function infoSetiapSaat()
    {
        /** @var BaseConnection $db */
        $db  = Database::connect();
        $faq = $db->tableExists('faq')
            ? $db->table('faq')->orderBy('urutan', 'ASC')->limit(8)->get()->getResultArray()
            : [];

        return $this->renderPortalPage([
            'title'       => 'Informasi Tersedia Setiap Saat - Informasi Publik',
            'hero_title'  => 'Tersedia Setiap Saat',
            'group_label' => 'Informasi Publik',
            'banner_key'  => 'info_setiap_saat',
            'extra_type'  => 'faq_list',
            'extra_data'  => ['faq' => $faq],
            'tabs'        => [
                [
                    'slug'  => 'daftar-informasi',
                    'label' => 'Daftar Informasi Publik (DIP)',
                    'items' => [
                        [
                            'title' => 'Dokumen yang Tersedia Setiap Saat',
                            'body'  => '<ul class="mb-0">'
                                . '<li>Daftar Informasi Publik (DIP) BPJS Kesehatan terbaru.</li>'
                                . '<li>Pedoman pengelolaan organisasi, administrasi kepesertaan, kepegawaian, dan standar operasional pelayanan publik.</li>'
                                . '<li>Data fasilitas kesehatan mitra (FKTP dan FKRTL) yang bekerja sama dengan BPJS Kesehatan di seluruh Indonesia (<a href="' . base_url('faskes') . '">Lihat Direktori Faskes</a>).</li>'
                                . '<li>Ringkasan perjanjian kerja sama dan kebijakan privasi perlindungan data pribadi (<a href="' . base_url('kebijakan-privasi') . '">Lihat Kebijakan Privasi</a>).</li>'
                                . '</ul>',
                        ],
                    ],
                ],
                [
                    'slug'  => 'layanan-ppid',
                    'label' => 'Prosedur Permohonan Informasi',
                    'items' => [
                        [
                            'title' => 'Tata Cara Memperoleh Informasi Publik',
                            'body'  => '<p class="mb-2">Masyarakat dapat mengajukan permohonan informasi publik secara tertulis maupun daring melalui kanal e-PPID atau layanan pengaduan resmi dengan menyertakan identitas pemohon dan rincian informasi yang dibutuhkan.</p>'
                                . '<a href="' . base_url('pengaduan') . '" class="btn btn-sm rounded-pill px-3 fw-semibold text-white" style="background-color:#16467e;">Ajukan Permohonan / Pertanyaan</a>',
                        ],
                    ],
                ],
            ],
        ]);
    }

    public function infoSertaMerta()
    {
        return $this->renderPortalPage([
            'title'       => 'Informasi Diumumkan Serta Merta - Informasi Publik',
            'hero_title'  => 'Diumumkan Serta Merta',
            'group_label' => 'Informasi Publik',
            'banner_key'  => 'info_serta_merta',
            'tabs'        => [
                [
                    'slug'  => 'pengumuman-darurat',
                    'label' => 'Ketentuan Informasi Serta Merta',
                    'items' => [
                        [
                            'title' => 'Informasi yang Mengancam Hajat Hidup Orang Banyak & Ketertiban Umum',
                            'body'  => '<p class="mb-3">BPJS Kesehatan mengumumkan secara serta-merta tanpa penundaan setiap informasi penting terkait kelangsungan layanan jaminan kesehatan pada kondisi darurat, bencana alam, kejadian luar biasa (KLB), maupun gangguan layanan sistem nasional.</p>'
                                . '<ul class="mb-3"><li>Informasi mekanisme pelayanan peserta JKN di wilayah terdampak bencana alam (tetap dilayani menggunakan NIK/KTP di faskes terdekat).</li><li>Pemberitahuan pemeliharaan darurat sistem dan alternatif kanal layanan (PANDAWA, Care Center 165, dan loket darurat).</li><li>Peringatan resmi terkait hoaks, tautan palsu, atau modus penipuan mengatasnamakan BPJS Kesehatan.</li></ul>'
                                . '<a href="' . base_url('berita/pengumuman') . '" class="btn btn-sm rounded-pill px-3 fw-semibold text-white" style="background-color:#16467e;">Lihat Pengumuman Resmi Terkini</a>',
                        ],
                    ],
                ],
            ],
        ]);
    }

    public function infoDikecualikan()
    {
        return $this->renderPortalPage([
            'title'       => 'Informasi Yang Dikecualikan - Informasi Publik',
            'hero_title'  => 'Yang Dikecualikan',
            'group_label' => 'Informasi Publik',
            'banner_key'  => 'info_dikecualikan',
            'tabs'        => [
                [
                    'slug'  => 'daftar-dikecualikan',
                    'label' => 'Kategori Informasi Dikecualikan',
                    'items' => [
                        [
                            'title' => 'Dasar Hukum & Uji Konsekuensi (UU KIP & UU PDP)',
                            'body'  => '<p class="mb-3">Sesuai Pasal 17 Undang-Undang Nomor 14 Tahun 2008 tentang Keterbukaan Informasi Publik (UU KIP) dan Undang-Undang Perlindungan Data Pribadi (UU PDP), informasi tertentu dikecualikan dari akses publik terbuka untuk melindungi hak pribadi dan keamanan sistem:</p>'
                                . '<ul class="mb-0">'
                                . '<li class="mb-1"><strong>Data Pribadi &amp; Rekam Medis Peserta:</strong> NIK, No. KK, alamat rumah, riwayat diagnosa penyakit, tindakan medis, dan hasil skrining kesehatan individu peserta.</li>'
                                . '<li class="mb-1"><strong>Data Keuangan &amp; Pengupahan Individu/Badan Usaha:</strong> Rincian gaji pekerja, rekening autodebit, serta data pelaporan iuran spesifik per perusahaan.</li>'
                                . '<li class="mb-1"><strong>Keamanan Infrastruktur TI:</strong> Konfigurasi jaringan, kredensial akses, kode sumber keamanan internal, dan log audit keamanan.</li>'
                                . '<li class="mb-0"><strong>Proses Hukum &amp; Pengawasan Internal:</strong> Dokumen investigasi kecurangan (<em>anti-fraud</em>) atau laporan Whistleblowing System yang masih dalam proses pemeriksaan.</li>'
                                . '</ul>',
                        ],
                    ],
                ],
            ],
        ]);
    }

    public function goodGovernance()
    {
        return $this->renderPortalPage([
            'title'       => 'Good Governance - Informasi Publik BPJS Kesehatan',
            'hero_title'  => 'Good Governance',
            'group_label' => 'Informasi Publik',
            'banner_key'  => 'info_governance',
            'tabs'        => [
                [
                    'slug'  => 'prinsip-tata-kelola',
                    'label' => 'Tata Kelola yang Baik',
                    'items' => [
                        [
                            'title' => 'Penerapan Prinsip Good Governance BPJS Kesehatan',
                            'body'  => '<p class="mb-2">BPJS Kesehatan menerapkan tata kelola organisasi yang baik berlandaskan prinsip <strong>Transparansi, Akuntabilitas, Pertanggungjawaban, Independensi, dan Kewajaran (TARIF)</strong> serta telah tersertifikasi standar internasional ISO 9001, ISO 27001, ISO 20000-1, dan ISO 27701.</p>'
                                . '<ul class="mb-0">'
                                . '<li><strong>Sistem Manajemen Anti Penyuapan (SMAP) &amp; Pengendalian Gratifikasi:</strong> Penolakan tegas terhadap segala bentuk gratifikasi dan benturan kepentingan di seluruh lini pelayanan.</li>'
                                . '<li><strong>Pencegahan Kecurangan (Anti-Fraud JKN):</strong> Pengawasan bersama Tim Pencegahan Kecurangan JKN dari hulu ke hilir.</li>'
                                . '<li><strong>Pengelolaan Risiko &amp; Audit Internal:</strong> Evaluasi berkala kepatuhan regulasi dan keamanan data peserta.</li>'
                                . '</ul>',
                        ],
                    ],
                ],
                [
                    'slug'  => 'wbs',
                    'label' => 'Whistleblowing System (WBS)',
                    'items' => [
                        [
                            'title' => 'Pelaporan Dugaan Pelanggaran & Kode Etik',
                            'body'  => '<p class="mb-3">Masyarakat, peserta, maupun mitra faskes yang mengetahui adanya indikasi pelanggaran kode etik, penyalahgunaan wewenang, pungutan liar, atau kecurangan layanan dapat melaporkannya dengan jaminan kerahasiaan identitas pelapor.</p>'
                                . '<a href="' . base_url('pengaduan') . '" class="btn btn-sm rounded-pill px-3 fw-semibold text-white" style="background-color:#16467e;">Kirim Laporan Pengaduan</a>',
                        ],
                    ],
                ],
            ],
        ]);
    }

    // ==================== 3. MENU BERITA ====================

    public function jamkesnews()
    {
        /** @var BaseConnection $db */
        $db     = Database::connect();
        $berita = $db->tableExists('berita')
            ? $db->table('berita')->orderBy('id', 'DESC')->get()->getResultArray()
            : [];

        return $this->renderPortalPage([
            'title'       => 'Jamkesnews - Berita BPJS Kesehatan',
            'hero_title'  => 'Jamkesnews',
            'group_label' => 'Berita',
            'banner_key'  => 'berita_jamkesnews',
            'extra_type'  => 'jamkesnews_grid',
            'extra_data'  => ['berita' => $berita],
            'tabs'        => [
                [
                    'slug'  => 'semua-berita',
                    'label' => 'Berita Terkini',
                    'items' => [
                        [
                            'title' => 'Portal Berita Resmi Jaminan Kesehatan Nasional',
                            'body'  => '<p class="mb-0">Menyajikan liputan terkini mengenai kebijakan JKN-KIS, inovasi layanan digital Mobile JKN, kisah inspiratif peserta, dan pengumuman resmi BPJS Kesehatan. Pilih artikel di bawah untuk membaca isi lengkapnya.</p>',
                        ],
                    ],
                ],
            ],
        ]);
    }

    public function videoFoto()
    {
        /** @var BaseConnection $db */
        $db     = Database::connect();
        $berita = $db->tableExists('berita')
            ? $db->table('berita')->orderBy('id', 'DESC')->limit(9)->get()->getResultArray()
            : [];

        return $this->renderPortalPage([
            'title'       => 'Video dan Foto - Berita BPJS Kesehatan',
            'hero_title'  => 'Video dan Foto',
            'group_label' => 'Berita',
            'banner_key'  => 'berita_video_foto',
            'extra_type'  => 'media_gallery',
            'extra_data'  => ['berita' => $berita],
            'tabs'        => [
                [
                    'slug'  => 'galeri-foto',
                    'label' => 'Galeri Foto',
                    'items' => [
                        [
                            'title' => 'Dokumentasi Foto Kegiatan & Layanan BPJS Kesehatan',
                            'body'  => '<p class="mb-0">Koleksi foto resmi kegiatan edukasi, inovasi fasilitas kesehatan mitra, dan layanan kepesertaan JKN-KIS di seluruh Indonesia.</p>',
                        ],
                    ],
                ],
                [
                    'slug'  => 'galeri-video',
                    'label' => 'Galeri Video Edukasi',
                    'items' => [
                        [
                            'title' => 'Video Tutorial Mobile JKN, PANDAWA & Program REHAB',
                            'body'  => '<ul class="mb-0">'
                                . '<li><strong>Tutorial Pendaftaran &amp; Antrean Online di Mobile JKN:</strong> Panduan ambil antrean FKTP langsung dari ponsel.</li>'
                                . '<li><strong>Panduan Skrining Riwayat Kesehatan Mandiri:</strong> Deteksi dini risiko penyakit kronis dalam 5 menit.</li>'
                                . '<li><strong>Sosialisasi Program REHAB &amp; Autodebit:</strong> Solusi mudah menjaga status kepesertaan tetap aktif.</li>'
                                . '</ul>',
                        ],
                    ],
                ],
            ],
        ]);
    }

    // ==================== 4. MENU TAUTAN ====================

    public function ePpid()
    {
        return $this->renderPortalPage([
            'title'       => 'e-PPID - Tautan BPJS Kesehatan',
            'hero_title'  => 'e-PPID',
            'group_label' => 'Tautan',
            'banner_key'  => 'tautan_eppid',
            'tabs'        => [
                [
                    'slug'  => 'layanan-eppid',
                    'label' => 'Layanan e-PPID',
                    'items' => [
                        [
                            'title' => 'Pejabat Pengelola Informasi dan Dokumentasi Elektronik (e-PPID)',
                            'body'  => '<p class="mb-3">Portal e-PPID menyediakan akses daring bagi masyarakat untuk mengajukan permohonan informasi publik, memantau status permohonan, mengajukan keberatan, serta mengunduh dokumen Daftar Informasi Publik BPJS Kesehatan.</p>'
                                . '<div class="d-flex flex-wrap gap-2">'
                                . '<a href="https://e-ppid.bpjs-kesehatan.go.id" target="_blank" rel="noopener noreferrer" class="btn btn-sm rounded-pill px-3 fw-semibold text-white" style="background-color:#16467e;">Buka Portal e-PPID Resmi ↗</a>'
                                . '<a href="' . base_url('informasi-publik/berkala') . '" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold">Lihat Informasi Publik</a>'
                                . '</div>',
                        ],
                    ],
                ],
            ],
        ]);
    }

    public function eLhkpn()
    {
        return $this->renderPortalPage([
            'title'       => 'e-LHKPN - Tautan BPJS Kesehatan',
            'hero_title'  => 'e-LHKPN',
            'group_label' => 'Tautan',
            'banner_key'  => 'tautan_elhkpn',
            'tabs'        => [
                [
                    'slug'  => 'transparansi-lhkpn',
                    'label' => 'Kepatuhan e-LHKPN',
                    'items' => [
                        [
                            'title' => 'Laporan Harta Kekayaan Penyelenggara Negara (e-LHKPN)',
                            'body'  => '<p class="mb-3">Sebagai bentuk komitmen transparansi dan akuntabilitas tata kelola yang baik, jajaran Dewan Pengawas, Direksi, serta pejabat wajib lapor di lingkungan BPJS Kesehatan menyampaikan laporan harta kekayaan secara berkala melalui sistem e-LHKPN KPK RI.</p>'
                                . '<a href="https://elhkpn.kpk.go.id" target="_blank" rel="noopener noreferrer" class="btn btn-sm rounded-pill px-3 fw-semibold text-white" style="background-color:#16467e;">Akses Portal e-LHKPN KPK ↗</a>',
                        ],
                    ],
                ],
            ],
        ]);
    }

    public function eDabuTautan()
    {
        return $this->renderPortalPage([
            'title'       => 'e-DABU - Tautan BPJS Kesehatan',
            'hero_title'  => 'e-DABU',
            'group_label' => 'Tautan',
            'banner_key'  => 'tautan_edabu',
            'tabs'        => [
                [
                    'slug'  => 'portal-edabu',
                    'label' => 'Elektronik Data Badan Usaha (e-DABU)',
                    'items' => [
                        [
                            'title' => 'Pengelolaan Kepesertaan Pekerja Badan Usaha Secara Online',
                            'body'  => '<p class="mb-3">Aplikasi e-DABU digunakan oleh HRD / PIC perusahaan untuk mendaftarkan karyawan baru beserta anggota keluarga, memutakhirkan data gaji dan kelas perawatan, menonaktifkan pekerja yang berhenti, serta mengunduh tagihan iuran bulanan secara mandiri.</p>'
                                . '<div class="d-flex flex-wrap gap-2">'
                                . '<a href="https://edabu.bpjs-kesehatan.go.id" target="_blank" rel="noopener noreferrer" class="btn btn-sm rounded-pill px-3 fw-semibold text-white" style="background-color:#16467e;">Buka Aplikasi e-DABU ↗</a>'
                                . '<a href="' . base_url('jaminan-kesehatan/prosedur-pendaftaran?tab=ppu') . '" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold">Prosedur Pendaftaran PPU</a>'
                                . '</div>',
                        ],
                    ],
                ],
            ],
        ]);
    }

    public function pendaftaranFaskes()
    {
        return $this->renderPortalPage([
            'title'       => 'Layanan Pendaftaran Faskes - Tautan BPJS Kesehatan',
            'hero_title'  => 'Layanan Pendaftaran Faskes',
            'group_label' => 'Tautan',
            'banner_key'  => 'tautan_daftar_faskes',
            'tabs'        => [
                [
                    'slug'  => 'syarat-faskes',
                    'label' => 'Persyaratan Kerja Sama Faskes',
                    'items' => [
                        [
                            'title' => 'Pengajuan Kemitraan Fasilitas Kesehatan (HFIS)',
                            'body'  => '<p class="mb-2">Fasilitas Kesehatan Tingkat Pertama (Puskesmas, Klinik Pratama, Dokter Praktik Perorangan, Praktik Dokter Gigi) maupun Fasilitas Kesehatan Rujukan Tingkat Lanjutan (Rumah Sakit, Klinik Utama, Apotek PRB) dapat mengajukan kerja sama dengan melengkapi dokumen berikut:</p>'
                                . '<ul class="mb-3">'
                                . '<li>Surat Izin Operasional fasilitas kesehatan dan SIP seluruh tenaga medis yang masih berlaku.</li>'
                                . '<li>NPWP badan/perorangan, profil faskes, serta sertifikat akreditasi faskes sesuai ketentuan Kementerian Kesehatan.</li>'
                                . '<li>Surat pernyataan kesediaan mematuhi standar mutu pelayanan dan sistem antrean online BPJS Kesehatan.</li>'
                                . '</ul>'
                                . '<a href="' . base_url('faskes') . '" class="btn btn-sm rounded-pill px-3 fw-semibold text-white" style="background-color:#16467e;">Lihat Daftar Faskes Mitra</a>',
                        ],
                    ],
                ],
            ],
        ]);
    }

    public function monitorFaskes()
    {
        return $this->renderPortalPage([
            'title'       => 'Layanan Monitor Pendaftaran Faskes - Tautan',
            'hero_title'  => 'Layanan Monitor Pendaftaran Faskes',
            'group_label' => 'Tautan',
            'banner_key'  => 'tautan_monitor_faskes',
            'tabs'        => [
                [
                    'slug'  => 'tahapan-kredensialing',
                    'label' => 'Tahapan Monitoring & Kredensialing',
                    'items' => [
                        [
                            'title' => 'Alur Pemantauan Pengajuan Kemitraan Faskes',
                            'body'  => '<ol class="mb-3">'
                                . '<li class="mb-1"><strong>Registrasi &amp; Unggah Berkas:</strong> Faskes menginput profil serta dokumen legalitas pada aplikasi pendaftaran mitra.</li>'
                                . '<li class="mb-1"><strong>Verifikasi Administrasi Kantor Cabang:</strong> Pemeriksaan kelengkapan izin operasional, SIP dokter, dan akreditasi.</li>'
                                . '<li class="mb-1"><strong>Kredensialing / Kunjungan Lapangan:</strong> Penilaian kesesuaian sarana prasarana, peralatan medis, serta komitmen mutu pelayanan.</li>'
                                . '<li class="mb-0"><strong>Penandatanganan PKS &amp; Aktivasi Kode Faskes:</strong> Faskes aktif pada sistem Aplicares dan dapat dipilih peserta JKN-KIS.</li>'
                                . '</ol>'
                                . '<a href="' . base_url('pengaduan') . '" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold">Hubungi Kantor Cabang / Bantuan</a>',
                        ],
                    ],
                ],
            ],
        ]);
    }

    public function manualMobileJkn()
    {
        return $this->renderPortalPage([
            'title'       => 'User Manual Mobile JKN - Tautan BPJS Kesehatan',
            'hero_title'  => 'User Manual Mobile JKN',
            'group_label' => 'Tautan',
            'banner_key'  => 'tautan_manual_jkn',
            'tabs'        => [
                [
                    'slug'  => 'panduan-pengguna',
                    'label' => 'Panduan Fitur Utama',
                    'items' => [
                        [
                            'title' => 'Registrasi & Login Aplikasi Mobile JKN',
                            'body'  => '<ol class="mb-0">'
                                . '<li>Unduh aplikasi <strong>Mobile JKN</strong> resmi di Google Play Store atau Apple App Store.</li>'
                                . '<li>Pilih menu <strong>Daftar</strong>, masukkan NIK, nama lengkap, tanggal lahir, dan kode verifikasi OTP.</li>'
                                . '<li>Buat kata sandi akun, lalu masuk menggunakan NIK/Nomor Kartu JKN beserta kata sandi Anda.</li>'
                                . '</ol>',
                        ],
                        [
                            'title' => 'Panduan Menu Utama Peserta di Portal & Mobile JKN',
                            'body'  => '<ul class="mb-3">'
                                . '<li><strong>Kartu Peserta Digital:</strong> Tampilkan KIS digital depan-belakang saat berobat di faskes (<a href="' . base_url('dashboard/pendaftaran-jkn') . '">Buka Kartu KIS</a>).</li>'
                                . '<li><strong>Pendaftaran Pelayanan (Antrean):</strong> Ambil nomor antrean poliklinik FKTP tanpa antre lama (<a href="' . base_url('dashboard/antrean') . '">Ambil Antrean</a>).</li>'
                                . '<li><strong>Perubahan Data Peserta:</strong> Ubah kelas perawatan, alamat, nomor HP, atau pindah FKTP (<a href="' . base_url('dashboard/ubah-data') . '">Ubah Data</a>).</li>'
                                . '<li><strong>Info Iuran &amp; REHAB:</strong> Pantau tagihan bulanan dan simulasi cicilan tunggakan (<a href="' . base_url('dashboard/iuran') . '">Info Iuran</a>).</li>'
                                . '</ul>',
                        ],
                    ],
                ],
            ],
        ]);
    }

    public function skriningMental()
    {
        return $this->renderPortalPage([
            'title'       => 'Skrining Kesehatan Mental - Tautan BPJS Kesehatan',
            'hero_title'  => 'Skrining Kesehatan Mental',
            'group_label' => 'Tautan',
            'banner_key'  => 'tautan_skrining_mental',
            'tabs'        => [
                [
                    'slug'  => 'skrining-mandiri',
                    'label' => 'Deteksi Dini & Layanan Konsultasi',
                    'items' => [
                        [
                            'title' => 'Pentingnya Skrining Kesehatan Fisik & Mental Berkala',
                            'body'  => '<p class="mb-3">BPJS Kesehatan mendukung deteksi dini kesehatan jiwa maupun penyakit kronis (Diabetes, Hipertensi, Ginjal Kronis, dan Jantung Koroner). Peserta yang terindikasi memerlukan pendampingan lebih lanjut dapat berkonsultasi langsung di FKTP terdaftar dan dirujuk ke dokter spesialis kedokteran jiwa (psikiater) atau psikolog klinis sesuai indikasi medis.</p>'
                                . '<div class="d-flex flex-wrap gap-2">'
                                . '<a href="' . base_url('dashboard/skrining') . '" class="btn btn-sm rounded-pill px-3 fw-semibold text-white" style="background-color:#16467e;">Mulai Skrining Riwayat Kesehatan</a>'
                                . '<a href="' . base_url('dashboard/antrean') . '" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold">Ambil Antrean Konsultasi FKTP</a>'
                                . '</div>',
                        ],
                    ],
                ],
            ],
        ]);
    }
}