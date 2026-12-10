<?php

namespace App\Controllers;

use CodeIgniter\Database\BaseConnection;
use Config\Database;
use Config\Services;

class Program extends BaseController
{
    public function peserta()
    {
        $requestedTab = strtolower(trim((string) $this->request->getGet('tab')));
        $validTabs    = ['pekerja-penerima-upah', 'pbpu-pemda', 'pbpu-bp', 'penerima-bantuan-iuran'];
        $activeTab    = in_array($requestedTab, $validTabs, true) ? $requestedTab : 'pekerja-penerima-upah';

        return view('program/peserta', [
            'title'            => 'Peserta - Jaminan Kesehatan BPJS Kesehatan',
            'meta_description' => 'Informasi lengkap segmen kepesertaan JKN-KIS: PPU, PBPU Pemda, PBPU & Bukan Pekerja, serta PBI.',
            'active_tab'       => $activeTab,
            'banner_url'       => Services::pageBanner()->getBannerUrl('peserta', [
                'assets/images/banner-peserta.png',
                'assets/images/banner-peserta.jpg',
            ]),
        ]);
    }

    public function jknKis()
    {
        return $this->peserta();
    }

    public function manfaat()
    {
        $requestedTab = strtolower(trim((string) $this->request->getGet('tab')));
        $validTabs    = ['fktp', 'fkrtl', 'non-medis', 'tidak-dijamin'];
        $activeTab    = in_array($requestedTab, $validTabs, true) ? $requestedTab : 'fktp';

        return view('program/manfaat', [
            'title'            => 'Manfaat - Jaminan Kesehatan BPJS Kesehatan',
            'meta_description' => 'Rincian manfaat JKN-KIS di FKTP, FKRTL, manfaat non medis, dan pelayanan tidak dijamin.',
            'active_tab'       => $activeTab,
            'banner_url'       => Services::pageBanner()->getBannerUrl('manfaat', [
                'assets/images/banner-manfaat.png',
                'assets/images/banner-manfaat.jpg',
                'assets/images/banner-peserta.png',
            ]),
        ]);
    }

    public function iuran()
    {
        $requestedTab = strtolower(trim((string) $this->request->getGet('tab')));
        $validTabs    = ['pbpu-bp', 'ppu', 'pbi', 'pembayaran-denda'];
        $activeTab    = in_array($requestedTab, $validTabs, true) ? $requestedTab : 'pbpu-bp';

        /** @var BaseConnection $db */
        $db    = Database::connect();
        $kelas = $db->tableExists('kelas')
            ? $db->table('kelas')->orderBy('iuran_perbulan', 'DESC')->get()->getResultArray()
            : [];

        return view('program/iuran', [
            'title'            => 'Iuran - Jaminan Kesehatan BPJS Kesehatan',
            'meta_description' => 'Besaran iuran JKN-KIS PBPU, PPU, PBI, batas pembayaran, Program REHAB, dan denda layanan.',
            'active_tab'       => $activeTab,
            'banner_url'       => Services::pageBanner()->getBannerUrl('iuran', [
                'assets/images/banner-iuran.png',
                'assets/images/banner-iuran.jpg',
                'assets/images/banner-peserta.png',
            ]),
            'kelas'            => $kelas,
        ]);
    }

    public function prosedurPendaftaran()
    {
        $requestedTab = strtolower(trim((string) $this->request->getGet('tab')));
        $validTabs    = ['pbpu-bp', 'ppu', 'bayi-baru-lahir', 'pbi-pemda'];
        $activeTab    = in_array($requestedTab, $validTabs, true) ? $requestedTab : 'pbpu-bp';

        return view('program/prosedur_pendaftaran', [
            'title'            => 'Prosedur Pendaftaran - Jaminan Kesehatan BPJS Kesehatan',
            'meta_description' => 'Syarat dokumen dan tata cara pendaftaran peserta JKN-KIS untuk semua segmen.',
            'active_tab'       => $activeTab,
            'banner_url'       => Services::pageBanner()->getBannerUrl('prosedur_pendaftaran', [
                'assets/images/banner-prosedur.png',
                'assets/images/banner-prosedur.jpg',
                'assets/images/banner-peserta.png',
            ]),
        ]);
    }
}