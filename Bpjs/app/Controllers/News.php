<?php

namespace App\Controllers;

use CodeIgniter\Exceptions\PageNotFoundException;

class News extends BaseController
{
    public function index()
    {
        $db       = \Config\Database::connect();
        $kategori = trim((string) $this->request->getGet('kategori'));

        $builder = $db->table('berita')->orderBy('id', 'DESC');
        if ($kategori !== '' && $kategori !== 'Semua') {
            $builder->where('kategori', $kategori);
        }

        return view('news/index', [
            'title'           => 'Berita & Pengumuman Resmi',
            'heading'         => 'Berita & Informasi Terkini',
            'berita'          => $builder->get()->getResultArray(),
            'active_kategori' => $kategori ?: 'Semua',
        ]);
    }

    public function pengumuman()
    {
        $db = \Config\Database::connect();

        $berita = $db->table('berita')
            ->where('kategori', 'Pengumuman Resmi')
            ->orderBy('id', 'DESC')
            ->get()
            ->getResultArray();

        return view('news/index', [
            'title'           => 'Pengumuman Resmi - BPJS Kesehatan',
            'heading'         => 'Pengumuman Resmi',
            'berita'          => $berita,
            'active_kategori' => 'Pengumuman Resmi',
        ]);
    }

    public function detail($id)
    {
        $db     = \Config\Database::connect();
        $berita = $db->table('berita')->where('id', (int) $id)->get()->getRowArray();

        if (!$berita) {
            throw PageNotFoundException::forPageNotFound('Berita atau pengumuman yang Anda cari tidak ditemukan.');
        }

        $terkait = $db->table('berita')
            ->where('id !=', (int) $id)
            ->orderBy('id', 'DESC')
            ->limit(4)
            ->get()
            ->getResultArray();

        return view('news/detail', [
            'title'   => $berita['judul'] . ' - BPJS Kesehatan',
            'berita'  => $berita,
            'terkait' => $terkait,
        ]);
    }
}