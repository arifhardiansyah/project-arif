<?php

namespace App\Controllers;

use CodeIgniter\Database\BaseConnection;
use Config\Database;

class Sitemap extends BaseController
{
    public function index()
    {
        $urls = [
            ['loc' => base_url('/'),                  'priority' => '1.0', 'changefreq' => 'daily'],
            ['loc' => base_url('tentang-kami'),       'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => base_url('program/jkn-kis'),    'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => base_url('program/manfaat'),    'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => base_url('program/iuran'),      'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => base_url('faskes'),             'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => base_url('berita'),             'priority' => '0.9', 'changefreq' => 'daily'],
            ['loc' => base_url('berita/pengumuman'),  'priority' => '0.8', 'changefreq' => 'daily'],
            ['loc' => base_url('informasi/regulasi'), 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => base_url('informasi/faq'),      'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => base_url('layanan/edabu'),      'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => base_url('layanan/karir'),      'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => base_url('pengaduan'),          'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => base_url('kebijakan-privasi'),  'priority' => '0.6', 'changefreq' => 'yearly'],
        ];

        try {
            /** @var BaseConnection $db */
            $db = Database::connect();
            if ($db->tableExists('berita')) {
                $beritaRows = $db->table('berita')
                    ->select('id, created_at, updated_at')
                    ->orderBy('id', 'DESC')
                    ->limit(200)
                    ->get()
                    ->getResultArray();

                foreach ($beritaRows as $row) {
                    $rawDate = !empty($row['updated_at']) ? $row['updated_at'] : ($row['created_at'] ?? null);
                    $lastmod = $rawDate ? date('Y-m-d', strtotime((string) $rawDate)) : date('Y-m-d');

                    $urls[] = [
                        'loc'        => base_url('news-detail/' . (int) $row['id']),
                        'lastmod'    => $lastmod,
                        'priority'   => '0.7',
                        'changefreq' => 'weekly',
                    ];
                }
            }
        } catch (\Throwable $e) {
            log_message('error', 'Sitemap::index gagal membaca tabel berita: ' . $e->getMessage());
        }

        $xml  = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($urls as $item) {
            $xml .= "    <url>\n";
            $xml .= '        <loc>' . htmlspecialchars($item['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</loc>\n";
            if (!empty($item['lastmod'])) {
                $xml .= '        <lastmod>' . htmlspecialchars($item['lastmod'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</lastmod>\n";
            }
            $xml .= '        <changefreq>' . htmlspecialchars($item['changefreq'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</changefreq>\n";
            $xml .= '        <priority>' . htmlspecialchars($item['priority'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</priority>\n";
            $xml .= "    </url>\n";
        }

        $xml .= '</urlset>';

        return $this->response
            ->setHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->setBody($xml);
    }
}