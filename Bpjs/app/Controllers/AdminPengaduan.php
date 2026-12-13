<?php

namespace App\Controllers;

use Config\Database;
use Config\Services;

class AdminPengaduan extends BaseController
{
    protected function checkAdmin()
    {
        $session = session();
        if (!$session->get('isLoggedIn') || strtolower((string) $session->get('role')) !== 'admin') {
            return redirect()->to('/login')->with('error', 'Akses ditolak. Khusus Administrator.');
        }
        return null;
    }

    public function index()
    {
        if ($res = $this->checkAdmin()) {
            return $res;
        }
        if ($res = $this->checkCrudPermission('read', '/admin/dashboard')) {
            return $res;
        }

        $db     = Database::connect();
        $status = $this->request->getGet('status');

        $builder = $db->table('pengaduan')->orderBy('id', 'DESC');
        if (!empty($status) && $status !== 'Semua') {
            $builder->where('status', $status);
        }

        return view('admin/pengaduan', [
            'title'         => 'Pusat Pengaduan & Care Center',
            'pengaduan'     => $builder->get()->getResultArray(),
            'filter_status' => $status ?: 'Semua',
        ]);
    }

    public function balas(int|string $id)
    {
        if ($res = $this->checkAdmin()) {
            return $res;
        }
        if ($res = $this->checkCrudPermission('update', '/admin/pengaduan')) {
            return $res;
        }

        $db        = Database::connect();
        $aduan     = $db->table('pengaduan')->where('id', (int) $id)->get()->getRowArray();
        $status    = trim((string) $this->request->getPost('status'));
        $tanggapan = trim((string) $this->request->getPost('tanggapan_admin'));

        $payload = [
            'status'          => $status,
            'tanggapan_admin' => $tanggapan,
        ];
        if ($db->fieldExists('updated_at', 'pengaduan')) {
            $payload['updated_at'] = date('Y-m-d H:i:s');
        }

        $db->table('pengaduan')->where('id', (int) $id)->update($payload);

        $mailNote = '';
        if (!empty($aduan['nik']) && $tanggapan !== '') {
            $emailSent = Services::notification()->notifyComplaintReply(
                (string) $aduan['nik'],
                (string) ($aduan['kategori'] ?? 'Umum'),
                $status,
                $tanggapan
            );
            $mailNote = $emailSent ? ' Email tanggapan resmi telah dikirim ke peserta.' : '';
        }

        return redirect()->to('/admin/pengaduan')->with('success', 'Status dan tanggapan pengaduan berhasil disimpan!' . $mailNote);
    }

    public function delete(int|string $id)
    {
        if ($res = $this->checkAdmin()) {
            return $res;
        }
        if ($res = $this->checkCrudPermission('delete', '/admin/pengaduan')) {
            return $res;
        }

        $db = Database::connect();
        $db->table('pengaduan')->where('id', (int) $id)->delete();

        return redirect()->to('/admin/pengaduan')->with('success', 'Data pengaduan berhasil dihapus!');
    }
}