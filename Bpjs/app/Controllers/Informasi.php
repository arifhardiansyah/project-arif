<?php

namespace App\Controllers;

class Informasi extends BaseController
{
    public function tentangKami()
    {
        $db         = \Config\Database::connect();
        $cabangList = $db->tableExists('kantor_cabang')
            ? $db->table('kantor_cabang')->orderBy('nama_cabang', 'ASC')->get()->getResultArray()
            : [];

        $totalFaskes = $db->tableExists('faskes') ? $db->table('faskes')->countAllResults() : 0;

        return view('informasi/tentang_kami', [
            'title'        => 'Tentang Kami - BPJS Kesehatan',
            'cabang_list'  => $cabangList,
            'total_faskes' => $totalFaskes,
        ]);
    }

    public function profil()
    {
        return $this->tentangKami();
    }

    public function regulasi()
    {
        $cache    = \Config\Services::cache();
        $regulasi = $cache->get('bpjs_public_regulasi');

        if (!is_array($regulasi)) {
            $db       = \Config\Database::connect();
            $regulasi = $db->table('regulasi')->orderBy('id', 'DESC')->get()->getResultArray();
            $cache->save('bpjs_public_regulasi', $regulasi, 600);
        }

        return view('informasi/regulasi', [
            'title'            => 'Regulasi JKN - BPJS Kesehatan',
            'meta_description' => 'Kumpulan dasar hukum, Peraturan Presiden, Undang-Undang, dan regulasi resmi JKN-KIS BPJS Kesehatan.',
            'regulasi'         => $regulasi,
        ]);
    }

    public function faq()
    {
        $cache = \Config\Services::cache();
        $faq   = $cache->get('bpjs_public_faq');

        if (!is_array($faq)) {
            $db  = \Config\Database::connect();
            $faq = $db->table('faq')->orderBy('urutan', 'ASC')->get()->getResultArray();
            $cache->save('bpjs_public_faq', $faq, 600);
        }

        return view('informasi/faq', [
            'title'            => 'FAQ (Tanya Jawab) - BPJS Kesehatan',
            'meta_description' => 'Jawaban resmi pertanyaan seputar pendaftaran JKN-KIS, iuran bulanan, dan pelayanan fasilitas kesehatan.',
            'faq'              => $faq,
        ]);
    }

    public function edabu()
    {
        return view('informasi/layanan_publik', [
            'title'    => 'e-Dabu Badan Usaha - BPJS Kesehatan',
            'section'  => 'edabu',
            'badge'    => 'LAYANAN BADAN USAHA',
            'heading'  => 'e-Dabu Badan Usaha',
            'subtitle' => 'Elektronik Data Badan Usaha (e-Dabu) memudahkan HRD/Perusahaan mendaftarkan pekerja, memperbarui data gaji, dan memantau tagihan iuran PPU secara online.',
        ]);
    }

    public function karir()
    {
        return view('informasi/layanan_publik', [
            'title'    => 'Karir & Rekrutmen - BPJS Kesehatan',
            'section'  => 'karir',
            'badge'    => 'KARIR BPJS KESEHATAN',
            'heading'  => 'Informasi Karir & Rekrutmen',
            'subtitle' => 'Bergabung bersama Duta BPJS Kesehatan untuk membangun ekosistem Jaminan Kesehatan Nasional yang berkualitas dan berkelanjutan.',
        ]);
    }
    public function kebijakanPrivasi()
        {
            return view('informasi/kebijakan_privasi', [
                'title'            => 'Kebijakan Privasi - BPJS Kesehatan',
                'meta_description' => 'Kebijakan privasi, tujuan pemrosesan, keamanan, dan hak pemilik data pribadi pada portal BPJS Kesehatan.',
            ]);
        }
    }