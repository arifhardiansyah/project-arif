<?php

namespace App\Controllers;

use CodeIgniter\Database\BaseConnection;
use Config\Database;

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

        /** @var BaseConnection $db */
        $db     = Database::connect();
        $status = trim((string) $this->request->getGet('status'));

        $builder = $db->table('pengaduan')->orderBy('id', 'DESC');
        if ($status !== '' && $status !== 'Semua') {
            $builder->where('status', $status);
        }

        return view('admin/pengaduan', [
            'title'         => 'Pusat Pengaduan & Care Center',
            'pengaduan'     => $builder->get()->getResultArray(),
            'filter_status' => $status !== '' ? $status : 'Semua',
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

        $rules = [
            'status'          => 'required|in_list[Menunggu,Diproses,Selesai]',
            'tanggapan_admin' => 'required|min_length[5]|max_length[2000]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('/admin/pengaduan')->with('error', implode(' ', $this->validator->getErrors()));
        }

        $idInt  = (int) $id;
        $status = trim((string) $this->request->getPost('status'));

        /** @var BaseConnection $db */
        $db = Database::connect();
        $db->table('pengaduan')->where('id', $idInt)->update([
            'status'          => $status,
            'tanggapan_admin' => trim((string) $this->request->getPost('tanggapan_admin')),
        ]);

        $this->recordAdminAudit(
            'BALAS_PENGADUAN',
            'pengaduan',
            $idInt,
            'Menanggapi tiket pengaduan #' . $idInt . ' (Status: ' . $status . ')'
        );

        return redirect()->to('/admin/pengaduan')->with('success', 'Status dan tanggapan pengaduan berhasil disimpan!');
    }

    public function delete(int|string $id)
    {
        if ($res = $this->checkAdmin()) {
            return $res;
        }
        if ($res = $this->checkCrudPermission('delete', '/admin/pengaduan')) {
            return $res;
        }

        $idInt = (int) $id;
        /** @var BaseConnection $db */
        $db       = Database::connect();
        $existing = $db->table('pengaduan')->where('id', $idInt)->get()->getRowArray();

        $db->table('pengaduan')->where('id', $idInt)->delete();

        $this->recordAdminAudit(
            'DELETE_PENGADUAN',
            'pengaduan',
            $idInt,
            'Menghapus tiket pengaduan #' . $idInt . ' dari ' . ($existing['nama_pelapor'] ?? '-')
        );

        return redirect()->to('/admin/pengaduan')->with('success', 'Data pengaduan berhasil dihapus!');
    }
}