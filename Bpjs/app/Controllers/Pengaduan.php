<?php

namespace App\Controllers;

use Config\Database;
use Config\Services;

class Pengaduan extends BaseController
{
    public function index()
    {
        $db      = Database::connect();
        $session = session();
        $riwayat = [];

        if ($session->get('isLoggedIn') && $session->get('nik')) {
            $riwayat = $db->table('pengaduan')
                ->where('nik', $session->get('nik'))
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
        $rules = [
            'nama_pelapor'  => 'required|min_length[3]',
            'nik'           => 'permit_empty|numeric|min_length[16]|max_length[16]',
            'kategori'      => 'required',
            'isi_pengaduan' => 'required|min_length[10]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $session       = session();
        $namaPelapor   = trim((string) $this->request->getPost('nama_pelapor'));
        $nikInput      = trim((string) $this->request->getPost('nik'));
        $nik           = $nikInput !== '' ? $nikInput : ($session->get('isLoggedIn') ? trim((string) $session->get('nik')) : '');
        $kategori      = trim((string) $this->request->getPost('kategori'));
        $isiPengaduan  = trim((string) $this->request->getPost('isi_pengaduan'));
        $fallbackEmail = $session->get('isLoggedIn') ? trim((string) $session->get('email')) : null;

        $db = Database::connect();
        $db->table('pengaduan')->insert([
            'nama_pelapor'  => $namaPelapor,
            'nik'           => $nik !== '' ? $nik : null,
            'kategori'      => $kategori,
            'isi_pengaduan' => $isiPengaduan,
            'status'        => 'Menunggu',
            'created_at'    => date('Y-m-d H:i:s'),
        ]);

        $ticketId = (int) $db->insertID();

        try {
            Services::notification()->notifyComplaintReceived(
                $ticketId,
                $nik,
                $namaPelapor,
                $kategori,
                $isiPengaduan,
                $fallbackEmail
            );
        } catch (\Throwable $e) {
            log_message('warning', 'Gagal kirim email tanda terima pengaduan: ' . $e->getMessage());
        }

        return redirect()->to('/pengaduan')->with(
            'success',
            'Pengaduan Anda berhasil dikirim dengan nomor tiket #ADU-' . str_pad((string) max(1, $ticketId), 5, '0', STR_PAD_LEFT) . ' dan akan segera ditindaklanjuti.'
        );
    }
}