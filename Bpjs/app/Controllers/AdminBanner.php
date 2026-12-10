<?php

namespace App\Controllers;

use CodeIgniter\Database\BaseConnection;
use Config\Database;
use Config\Services;

class AdminBanner extends BaseController
{
    protected function checkAdmin()
    {
        $session = session();
        if (!$session->get('isLoggedIn') || strtolower((string) $session->get('role')) !== 'admin') {
            return redirect()->to('/login')->with('error', 'Akses ditolak. Khusus Administrator.');
        }
        return null;
    }

    protected function handleBannerUpload(?string $oldFile = null): array
    {
        $file = $this->request->getFile('banner_image');
        if (!$file || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return ['ok' => true, 'filename' => $oldFile, 'error' => ''];
        }

        $rules = [
            'banner_image' => [
                'rules'  => 'uploaded[banner_image]|is_image[banner_image]|mime_in[banner_image,image/jpg,image/jpeg,image/png,image/webp]|max_size[banner_image,3072]',
                'errors' => [
                    'is_image' => 'File banner harus berupa gambar.',
                    'mime_in'  => 'Format banner harus JPG, JPEG, PNG, atau WEBP.',
                    'max_size' => 'Ukuran file banner maksimal 3 MB.',
                ],
            ],
        ];

        if (!$this->validate($rules)) {
            return ['ok' => false, 'filename' => $oldFile, 'error' => implode(' ', $this->validator->getErrors())];
        }

        if (!$file->isValid() || $file->hasMoved()) {
            return ['ok' => false, 'filename' => $oldFile, 'error' => 'Gagal memproses file banner yang diunggah.'];
        }

        $uploadDir = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'banners';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $newName = 'bnr_' . date('YmdHis') . '_' . $file->getRandomName();
        $file->move($uploadDir, $newName);

        $oldSafe = basename((string) $oldFile);
        if ($oldSafe !== '' && $oldSafe !== $newName) {
            $oldPath = $uploadDir . DIRECTORY_SEPARATOR . $oldSafe;
            if (is_file($oldPath)) {
                @unlink($oldPath);
            }
        }

        return ['ok' => true, 'filename' => $newName, 'error' => ''];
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
        $db       = Database::connect();
        $hasTable = $db->tableExists('page_banners');
        $grouped  = [];
        $activeGroup = trim((string) ($this->request->getGet('group') ?: 'Semua'));

        if ($hasTable) {
            Services::pageBanner()->syncDefaultSections();

            $builder = $db->table('page_banners');
            if ($activeGroup !== '' && $activeGroup !== 'Semua') {
                $builder->where('page_group', $activeGroup);
            }

            $rows = $builder->orderBy('page_group', 'ASC')->orderBy('id', 'ASC')->get()->getResultArray();
            foreach ($rows as $row) {
                $grp             = (string) ($row['page_group'] ?: 'Umum');
                $grouped[$grp][] = $row;
            }
        }

        return view('admin/banners', [
            'title'        => 'Kelola Banner per Bagian',
            'has_table'    => $hasTable,
            'grouped'      => $grouped,
            'active_group' => $activeGroup,
            'groups'       => ['Semua', 'Jaminan Kesehatan', 'Layanan', 'Informasi Publik', 'Berita', 'Tautan', 'Umum'],
        ]);
    }

    public function save()
    {
        if ($res = $this->checkAdmin()) {
            return $res;
        }

        $id = (int) $this->request->getPost('id');
        if ($res = $this->checkCrudPermission($id > 0 ? 'update' : 'create', '/admin/banners')) {
            return $res;
        }

        /** @var BaseConnection $db */
        $db = Database::connect();
        if (!$db->tableExists('page_banners')) {
            return redirect()->to('/admin/banners')->with('error', 'Tabel page_banners belum tersedia. Jalankan php spark migrate.');
        }

        $sectionLabel = trim((string) $this->request->getPost('section_label'));
        $pageGroup    = trim((string) ($this->request->getPost('page_group') ?: 'Umum'));
        $altText      = trim((string) $this->request->getPost('alt_text'));
        $isActive     = $this->request->getPost('is_active') ? 1 : 0;

        if ($id > 0) {
            $existing = $db->table('page_banners')->where('id', $id)->get()->getRowArray();
            if (!$existing) {
                return redirect()->to('/admin/banners')->with('error', 'Bagian banner tidak ditemukan.');
            }

            $upload = $this->handleBannerUpload($existing['image_file'] ?? null);
            if (!$upload['ok']) {
                return redirect()->to('/admin/banners')->with('error', $upload['error']);
            }

            $db->table('page_banners')->where('id', $id)->update([
                'section_label' => $sectionLabel !== '' ? $sectionLabel : $existing['section_label'],
                'page_group'    => $pageGroup !== '' ? $pageGroup : $existing['page_group'],
                'image_file'    => $upload['filename'],
                'alt_text'      => $altText !== '' ? $altText : ('Banner ' . ($sectionLabel ?: $existing['section_label'])),
                'is_active'     => $isActive,
                'updated_at'    => date('Y-m-d H:i:s'),
            ]);

            Services::pageBanner()->clearCache();
            $this->recordAdminAudit(
                'UPDATE_BANNER',
                'page_banners',
                $id,
                'Memperbarui banner bagian "' . ($sectionLabel ?: $existing['section_label']) . '" (' . $existing['section_key'] . ')'
            );

            return redirect()->to('/admin/banners')->with('success', 'Banner untuk bagian "' . ($sectionLabel ?: $existing['section_label']) . '" berhasil diperbarui!');
        }

        // Tambah bagian banner baru
        $rawKey     = trim((string) $this->request->getPost('section_key'));
        $sectionKey = strtolower(preg_replace('/[^a-zA-Z0-9_]+/', '_', $rawKey !== '' ? $rawKey : $sectionLabel));
        $sectionKey = trim($sectionKey, '_');

        if ($sectionKey === '' || $sectionLabel === '') {
            return redirect()->to('/admin/banners')->with('error', 'Nama bagian dan kode bagian banner wajib diisi.');
        }

        if ($db->table('page_banners')->where('section_key', $sectionKey)->countAllResults() > 0) {
            return redirect()->to('/admin/banners')->with('error', 'Kode bagian "' . $sectionKey . '" sudah terdaftar. Ubah langsung pada kartunya di bawah.');
        }

        $upload = $this->handleBannerUpload(null);
        if (!$upload['ok']) {
            return redirect()->to('/admin/banners')->with('error', $upload['error']);
        }

        $now = date('Y-m-d H:i:s');
        $db->table('page_banners')->insert([
            'section_key'   => $sectionKey,
            'section_label' => $sectionLabel,
            'page_group'    => $pageGroup,
            'image_file'    => $upload['filename'],
            'alt_text'      => $altText !== '' ? $altText : ('Banner ' . $sectionLabel),
            'is_active'     => $isActive,
            'created_at'    => $now,
            'updated_at'    => $now,
        ]);

        Services::pageBanner()->clearCache();
        $this->recordAdminAudit(
            'CREATE_BANNER',
            'page_banners',
            $db->insertID(),
            'Menambah bagian banner baru "' . $sectionLabel . '" (' . $sectionKey . ')'
        );

        return redirect()->to('/admin/banners')->with('success', 'Bagian banner baru "' . $sectionLabel . '" berhasil ditambahkan!');
    }

    public function resetImage(int|string $id)
    {
        if ($res = $this->checkAdmin()) {
            return $res;
        }
        if ($res = $this->checkCrudPermission('update', '/admin/banners')) {
            return $res;
        }

        /** @var BaseConnection $db */
        $db       = Database::connect();
        $existing = $db->table('page_banners')->where('id', (int) $id)->get()->getRowArray();

        if (!$existing) {
            return redirect()->to('/admin/banners')->with('error', 'Data banner tidak ditemukan.');
        }

        if (!empty($existing['image_file'])) {
            $path = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'banners' . DIRECTORY_SEPARATOR . basename((string) $existing['image_file']);
            if (is_file($path)) {
                @unlink($path);
            }
        }

        $db->table('page_banners')->where('id', (int) $id)->update([
            'image_file' => null,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Services::pageBanner()->clearCache();
        $this->recordAdminAudit('RESET_BANNER', 'page_banners', (int) $id, 'Mereset banner ke bawaan untuk bagian ' . $existing['section_key']);

        return redirect()->to('/admin/banners')->with('success', 'Banner "' . $existing['section_label'] . '" dikembalikan ke gambar bawaan.');
    }

    public function delete(int|string $id)
    {
        if ($res = $this->checkAdmin()) {
            return $res;
        }
        if ($res = $this->checkCrudPermission('delete', '/admin/banners')) {
            return $res;
        }

        /** @var BaseConnection $db */
        $db       = Database::connect();
        $existing = $db->table('page_banners')->where('id', (int) $id)->get()->getRowArray();

        if (!$existing) {
            return redirect()->to('/admin/banners')->with('error', 'Data banner tidak ditemukan.');
        }

        if (isset(\App\Services\PageBannerService::DEFAULT_SECTIONS[(string) $existing['section_key']])) {
            return redirect()->to('/admin/banners')->with('error', 'Bagian bawaan portal tidak dihapus; gunakan tombol Reset untuk mengembalikan gambar bawaan.');
        }

        if (!empty($existing['image_file'])) {
            $path = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'banners' . DIRECTORY_SEPARATOR . basename((string) $existing['image_file']);
            if (is_file($path)) {
                @unlink($path);
            }
        }

        $db->table('page_banners')->where('id', (int) $id)->delete();

        Services::pageBanner()->clearCache();
        $this->recordAdminAudit('DELETE_BANNER', 'page_banners', (int) $id, 'Menghapus bagian banner tambahan: ' . $existing['section_key']);

        return redirect()->to('/admin/banners')->with('success', 'Bagian banner "' . $existing['section_label'] . '" berhasil dihapus.');
    }
}