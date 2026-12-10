<?php

namespace App\Controllers;

use CodeIgniter\Database\BaseConnection;
use Config\Database;
use Config\Services;

class Pengaduan extends BaseController
{
    public function index()
    {
        /** @var BaseConnection $db */
        $db      = Database::connect();
        $session = session();
        $riwayat = [];

        if ($session->get('isLoggedIn') && $session->get('nik')) {
            $riwayat = $db->table('pengaduan')
                ->where('nik', (string) $session->get('nik'))
                ->orderBy('id', 'DESC')
                ->get()
                ->getResultArray();
        }

        return view('pengaduan/index', [
            'title'   => 'Layanan Pengaduan Peserta - BPJS Kesehatan',
            'riwayat' => $riwayat,
        ]);
    }

    public function store()
    {
        $throttler = Services::throttler();
        $rateKey   = 'pengaduan_store_' . md5((string) $this->request->getIPAddress());
        if ($throttler->check($rateKey, 5, 600) === false) {
            return redirect()->back()->withInput()->with(
                'error',
                'Terlalu banyak pengiriman pengaduan dalam waktu singkat. Silakan tunggu beberapa menit sebelum mengirim kembali.'
            );
        }

        $rules = [
            'nama_pelapor'  => 'required|min_length[3]|max_length[120]',
            'nik'           => 'permit_empty|numeric|min_length[16]|max_length[16]',
            'kategori'      => 'required|max_length[100]',
            'isi_pengaduan' => 'required|min_length[10]|max_length[2000]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        /** @var BaseConnection $db */
        $db = Database::connect();
        $db->table('pengaduan')->insert([
            'nama_pelapor'  => trim((string) $this->request->getPost('nama_pelapor')),
            'nik'           => trim((string) $this->request->getPost('nik')) ?: null,
            'kategori'      => trim((string) $this->request->getPost('kategori')),
            'isi_pengaduan' => trim((string) $this->request->getPost('isi_pengaduan')),
            'status'        => 'Menunggu',
            'created_at'    => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/pengaduan')->with('success', 'Pengaduan Anda berhasil dikirim dan akan segera ditindaklanjuti oleh tim kami.');
    }
}