<?php

namespace App\Services;

use CodeIgniter\Database\BaseConnection;
use Config\Database;

class PageBannerService
{
    public const CACHE_KEY = 'bpjs_page_banners_map';
    public const CACHE_TTL = 300;

    /**
     * Daftar bagian banner bawaan seluruh menu portal.
     * Admin tetap dapat menambah bagian baru secara bebas dari panel /admin/banners.
     *
     * @var array<string, array{label: string, group: string, fallback: string}>
     */
    public const DEFAULT_SECTIONS = [
        // Jaminan Kesehatan
        'peserta'               => ['label' => 'Peserta', 'group' => 'Jaminan Kesehatan', 'fallback' => 'assets/images/banner-peserta.png'],
        'manfaat'               => ['label' => 'Manfaat', 'group' => 'Jaminan Kesehatan', 'fallback' => 'assets/images/banner-peserta.png'],
        'iuran'                 => ['label' => 'Iuran', 'group' => 'Jaminan Kesehatan', 'fallback' => 'assets/images/banner-peserta.png'],
        'prosedur_pendaftaran'  => ['label' => 'Prosedur Pendaftaran', 'group' => 'Jaminan Kesehatan', 'fallback' => 'assets/images/banner-peserta.png'],

        // Layanan
        'layanan_alamat'        => ['label' => 'Alamat BPJS Kesehatan', 'group' => 'Layanan', 'fallback' => 'assets/images/banner-peserta.png'],
        'layanan_autodebit'     => ['label' => 'Layanan Autodebit', 'group' => 'Layanan', 'fallback' => 'assets/images/banner-peserta.png'],
        'layanan_rehab'         => ['label' => 'Program Rehab', 'group' => 'Layanan', 'fallback' => 'assets/images/banner-peserta.png'],
        'layanan_pesiar'        => ['label' => 'Program Pesiar', 'group' => 'Layanan', 'fallback' => 'assets/images/banner-peserta.png'],

        // Informasi Publik
        'info_berkala'          => ['label' => 'Diumumkan Secara Berkala', 'group' => 'Informasi Publik', 'fallback' => 'assets/images/banner-peserta.png'],
        'info_setiap_saat'      => ['label' => 'Tersedia Setiap Saat', 'group' => 'Informasi Publik', 'fallback' => 'assets/images/banner-peserta.png'],
        'info_serta_merta'      => ['label' => 'Diumumkan Serta Merta', 'group' => 'Informasi Publik', 'fallback' => 'assets/images/banner-peserta.png'],
        'info_dikecualikan'     => ['label' => 'Yang Dikecualikan', 'group' => 'Informasi Publik', 'fallback' => 'assets/images/banner-peserta.png'],
        'info_governance'       => ['label' => 'Good Governance', 'group' => 'Informasi Publik', 'fallback' => 'assets/images/banner-peserta.png'],

        // Berita
        'berita_jamkesnews'     => ['label' => 'Jamkesnews', 'group' => 'Berita', 'fallback' => 'assets/images/banner-peserta.png'],
        'berita_video_foto'     => ['label' => 'Video dan Foto', 'group' => 'Berita', 'fallback' => 'assets/images/banner-peserta.png'],

        // Tautan & Halaman Utama
        'tautan_eppid'          => ['label' => 'e-PPID', 'group' => 'Tautan', 'fallback' => 'assets/images/banner-peserta.png'],
        'tautan_elhkpn'         => ['label' => 'e-LHKPN', 'group' => 'Tautan', 'fallback' => 'assets/images/banner-peserta.png'],
        'tautan_edabu'          => ['label' => 'e-DABU', 'group' => 'Tautan', 'fallback' => 'assets/images/banner-peserta.png'],
        'tautan_daftar_faskes'  => ['label' => 'Layanan Pendaftaran Faskes', 'group' => 'Tautan', 'fallback' => 'assets/images/banner-peserta.png'],
        'tautan_monitor_faskes' => ['label' => 'Layanan Monitor Pendaftaran Faskes', 'group' => 'Tautan', 'fallback' => 'assets/images/banner-peserta.png'],
        'tautan_manual_jkn'     => ['label' => 'User Manual Mobile JKN', 'group' => 'Tautan', 'fallback' => 'assets/images/banner-peserta.png'],
        'tautan_skrining_mental'=> ['label' => 'Skrining Kesehatan Mental', 'group' => 'Tautan', 'fallback' => 'assets/images/banner-peserta.png'],
    ];

    public function __construct(
        protected ?BaseConnection $db = null
    ) {
    }

    protected function db(): BaseConnection
    {
        if ($this->db === null) {
            $this->db = Database::connect();
        }

        return $this->db;
    }

    public function clearCache(): void
    {
        try {
            \Config\Services::cache()->delete(self::CACHE_KEY);
        } catch (\Throwable $e) {
            log_message('warning', 'PageBannerService::clearCache dilewati: ' . $e->getMessage());
        }
    }

    /**
     * Mengambil peta semua record page_banners (indexed by section_key).
     *
     * @return array<string, array<string, mixed>>
     */
    public function getAllMap(): array
    {
        try {
            $cached = \Config\Services::cache()->get(self::CACHE_KEY);
            if (is_array($cached)) {
                return $cached;
            }
        } catch (\Throwable $e) {
            log_message('warning', 'PageBannerService cache read dilewati: ' . $e->getMessage());
        }

        $db  = $this->db();
        $map = [];

        if ($db->tableExists('page_banners')) {
            $rows = $db->table('page_banners')->orderBy('page_group', 'ASC')->orderBy('id', 'ASC')->get()->getResultArray();
            foreach ($rows as $row) {
                $key = strtolower(trim((string) ($row['section_key'] ?? '')));
                if ($key !== '') {
                    $map[$key] = $row;
                }
            }
        }

        try {
            \Config\Services::cache()->save(self::CACHE_KEY, $map, self::CACHE_TTL);
        } catch (\Throwable $e) {
            log_message('warning', 'PageBannerService cache write dilewati: ' . $e->getMessage());
        }

        return $map;
    }

    /**
     * Mengembalikan URL banner aktif untuk section_key tertentu.
     * Prioritas: Upload Admin (uploads/banners/) -> Kandidat statis -> Fallback bawaan.
     *
     * @param list<string> $staticCandidates
     */
    public function getBannerUrl(string $sectionKey, array $staticCandidates = [], string $fallback = 'assets/images/banner-peserta.png'): string
    {
        $key = strtolower(trim($sectionKey));
        $map = $this->getAllMap();

        if (isset($map[$key]) && (int) ($map[$key]['is_active'] ?? 1) === 1) {
            $file = basename((string) ($map[$key]['image_file'] ?? ''));
            if ($file !== '' && is_file(FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'banners' . DIRECTORY_SEPARATOR . $file)) {
                return base_url('uploads/banners/' . $file);
            }
        }

        foreach ($staticCandidates as $relPath) {
            if (is_file(FCPATH . str_replace('/', DIRECTORY_SEPARATOR, $relPath))) {
                return base_url($relPath);
            }
        }

        if (isset(self::DEFAULT_SECTIONS[$key])) {
            $defRel = self::DEFAULT_SECTIONS[$key]['fallback'];
            if (is_file(FCPATH . str_replace('/', DIRECTORY_SEPARATOR, $defRel))) {
                return base_url($defRel);
            }
        }

        if (is_file(FCPATH . str_replace('/', DIRECTORY_SEPARATOR, $fallback))) {
            return base_url($fallback);
        }

        return base_url('assets/images/benner1.png');
    }

    /**
     * Memastikan seluruh bagian bawaan tersedia di tabel page_banners agar siap dikelola Admin.
     */
    public function syncDefaultSections(): void
    {
        $db = $this->db();
        if (!$db->tableExists('page_banners')) {
            return;
        }

        $now     = date('Y-m-d H:i:s');
        $changed = false;

        foreach (self::DEFAULT_SECTIONS as $key => $meta) {
            $exists = $db->table('page_banners')->where('section_key', $key)->countAllResults() > 0;
            if (!$exists) {
                $db->table('page_banners')->insert([
                    'section_key'   => $key,
                    'section_label' => $meta['label'],
                    'page_group'    => $meta['group'],
                    'image_file'    => null,
                    'alt_text'      => 'Banner ' . $meta['label'] . ' BPJS Kesehatan',
                    'is_active'     => 1,
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ]);
                $changed = true;
            }
        }

        if ($changed) {
            $this->clearCache();
        }
    }
}