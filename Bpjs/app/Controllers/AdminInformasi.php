<?php

namespace App\Controllers;

use CodeIgniter\Database\BaseConnection;
use Config\Database;

class AdminInformasi extends BaseController
{
    public const CACHE_REGULASI = 'bpjs_public_regulasi';
    public const CACHE_FAQ      = 'bpjs_public_faq';

    protected function checkAdmin()
    {
        $session = session();
        if (!$session->get('isLoggedIn') || strtolower((string) $session->get('role')) !== 'admin') {
            return redirect()->to('/login')->with('error', 'Akses ditolak. Khusus Administrator.');
        }
        return null;
    }

    protected function clearPublicInfoCache(string $key): void
    {
        try {
            \Config\Services::cache()->delete($key);
        } catch (\Throwable $e) {
            log_message('warning', 'Gagal menghapus cache informasi publik: ' . $e->getMessage());
        }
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
        $db = Database::connect();

        return view('admin/informasi', [
            'title'    => 'Informasi Publik, Regulasi & FAQ',
            'regulasi' => $db->table('regulasi')->orderBy('id', 'DESC')->get()->getResultArray(),
            'faq'      => $db->table('faq')->orderBy('urutan', 'ASC')->get()->getResultArray(),
        ]);
    }

    public function storeRegulasi()
    {
        if ($res = $this->checkAdmin()) {
            return $res;
        }
        if ($res = $this->checkCrudPermission('create', '/admin/informasi')) {
            return $res;
        }

        $nomor = trim((string) $this->request->getPost('nomor_regulasi'));
        $judul = trim((string) $this->request->getPost('judul'));

        /** @var BaseConnection $db */
        $db = Database::connect();
        $db->table('regulasi')->insert([
            'nomor_regulasi' => $nomor,
            'judul'          => $judul,
            'kategori'       => trim((string) $this->request->getPost('kategori')),
            'ringkasan'      => trim((string) $this->request->getPost('ringkasan')),
        ]);

        $this->clearPublicInfoCache(self::CACHE_REGULASI);
        $this->recordAdminAudit('CREATE_REGULASI', 'regulasi', $db->insertID(), 'Menambah regulasi: ' . $nomor . ' - ' . $judul);

        return redirect()->to('/admin/informasi')->with('success', 'Regulasi baru berhasil ditambahkan!');
    }

    public function deleteRegulasi(int|string $id)
    {
        if ($res = $this->checkAdmin()) {
            return $res;
        }
        if ($res = $this->checkCrudPermission('delete', '/admin/informasi')) {
            return $res;
        }

        $idInt = (int) $id;
        /** @var BaseConnection $db */
        $db       = Database::connect();
        $existing = $db->table('regulasi')->where('id', $idInt)->get()->getRowArray();

        $db->table('regulasi')->where('id', $idInt)->delete();

        $this->clearPublicInfoCache(self::CACHE_REGULASI);
        $this->recordAdminAudit(
            'DELETE_REGULASI',
            'regulasi',
            $idInt,
            'Menghapus regulasi: ' . ($existing['nomor_regulasi'] ?? ('#' . $idInt))
        );

        return redirect()->to('/admin/informasi')->with('success', 'Regulasi berhasil dihapus!');
    }

    public function storeFaq()
    {
        if ($res = $this->checkAdmin()) {
            return $res;
        }
        if ($res = $this->checkCrudPermission('create', '/admin/informasi')) {
            return $res;
        }

        $pertanyaan = trim((string) $this->request->getPost('pertanyaan'));

        /** @var BaseConnection $db */
        $db = Database::connect();
        $db->table('faq')->insert([
            'pertanyaan' => $pertanyaan,
            'jawaban'    => trim((string) $this->request->getPost('jawaban')),
            'kategori'   => trim((string) $this->request->getPost('kategori')),
            'urutan'     => (int) ($this->request->getPost('urutan') ?: 1),
        ]);

        $this->clearPublicInfoCache(self::CACHE_FAQ);
        $this->recordAdminAudit('CREATE_FAQ', 'faq', $db->insertID(), 'Menambah FAQ: ' . $pertanyaan);

        return redirect()->to('/admin/informasi')->with('success', 'FAQ baru berhasil ditambahkan!');
    }

    public function deleteFaq(int|string $id)
    {
        if ($res = $this->checkAdmin()) {
            return $res;
        }
        if ($res = $this->checkCrudPermission('delete', '/admin/informasi')) {
            return $res;
        }

        $idInt = (int) $id;
        /** @var BaseConnection $db */
        $db       = Database::connect();
        $existing = $db->table('faq')->where('id', $idInt)->get()->getRowArray();

        $db->table('faq')->where('id', $idInt)->delete();

        $this->clearPublicInfoCache(self::CACHE_FAQ);
        $this->recordAdminAudit(
            'DELETE_FAQ',
            'faq',
            $idInt,
            'Menghapus FAQ: ' . ($existing['pertanyaan'] ?? ('#' . $idInt))
        );

        return redirect()->to('/admin/informasi')->with('success', 'FAQ berhasil dihapus!');
    }
}