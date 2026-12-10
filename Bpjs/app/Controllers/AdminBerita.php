<?php

namespace App\Controllers;

use CodeIgniter\Database\BaseConnection;
use Config\Database;

class AdminBerita extends BaseController
{
    protected function checkAdmin()
    {
        $session = session();
        if (!$session->get('isLoggedIn') || strtolower((string) $session->get('role')) !== 'admin') {
            return redirect()->to('/login')->with('error', 'Akses ditolak. Khusus Administrator.');
        }
        return null;
    }

    protected function handleImageUpload(?string $oldFilename = null): array
    {
        $file = $this->request->getFile('gambar');
        if (!$file || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return ['ok' => true, 'filename' => $oldFilename, 'error' => ''];
        }

        $rules = [
            'gambar' => [
                'rules'  => 'uploaded[gambar]|is_image[gambar]|mime_in[gambar,image/jpg,image/jpeg,image/png,image/webp]|max_size[gambar,2048]',
                'errors' => [
                    'is_image' => 'File foto berita harus berupa gambar.',
                    'mime_in'  => 'Format foto berita harus JPG, JPEG, PNG, atau WEBP.',
                    'max_size' => 'Ukuran foto berita maksimal 2 MB.',
                ],
            ],
        ];

        if (!$this->validate($rules)) {
            return ['ok' => false, 'filename' => $oldFilename, 'error' => implode(' ', $this->validator->getErrors())];
        }

        if (!$file->isValid() || $file->hasMoved()) {
            return ['ok' => false, 'filename' => $oldFilename, 'error' => 'Gagal memproses file foto berita.'];
        }

        $uploadDir = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'berita';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $newName = 'brt_' . date('YmdHis') . '_' . $file->getRandomName();
        $file->move($uploadDir, $newName);

        // Hapus foto lama jika sedang mengganti foto
        $oldSafe = basename((string) $oldFilename);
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
        $db     = Database::connect();
        $berita = $db->table('berita')->orderBy('id', 'DESC')->get()->getResultArray();

        return view('admin/berita', [
            'title'  => 'Berita & Pengumuman Resmi',
            'berita' => $berita,
        ]);
    }

    public function store()
    {
        if ($res = $this->checkAdmin()) {
            return $res;
        }
        if ($res = $this->checkCrudPermission('create', '/admin/berita')) {
            return $res;
        }

        $judul  = trim((string) $this->request->getPost('judul'));
        $konten = trim((string) $this->request->getPost('konten'));

        if ($judul === '' || $konten === '') {
            return redirect()->to('/admin/berita')->with('error', 'Judul dan isi konten berita wajib diisi.');
        }

        $upload = $this->handleImageUpload(null);
        if (!$upload['ok']) {
            return redirect()->to('/admin/berita')->with('error', $upload['error']);
        }

        /** @var BaseConnection $db */
        $db   = Database::connect();
        $data = [
            'judul'      => $judul,
            'slug'       => url_title($judul, '-', true),
            'kategori'   => (string) $this->request->getPost('kategori'),
            'konten'     => $konten,
            'created_at' => date('Y-m-d H:i:s'),
        ];

        if ($db->fieldExists('gambar', 'berita')) {
            $data['gambar'] = $upload['filename'];
        }

        $db->table('berita')->insert($data);

        $this->recordAdminAudit(
            'CREATE_BERITA',
            'berita',
            $db->insertID(),
            'Menerbitkan berita baru: ' . $judul
        );

        return redirect()->to('/admin/berita')->with('success', 'Berita beserta fotonya berhasil diterbitkan ke halaman publik!');
    }

    public function update(int|string $id)
    {
        if ($res = $this->checkAdmin()) {
            return $res;
        }
        if ($res = $this->checkCrudPermission('update', '/admin/berita')) {
            return $res;
        }

        $idInt = (int) $id;
        /** @var BaseConnection $db */
        $db       = Database::connect();
        $existing = $db->table('berita')->where('id', $idInt)->get()->getRowArray();

        if (!$existing) {
            return redirect()->to('/admin/berita')->with('error', 'Data berita tidak ditemukan.');
        }

        $judul  = trim((string) $this->request->getPost('judul'));
        $konten = trim((string) $this->request->getPost('konten'));

        $upload = $this->handleImageUpload($existing['gambar'] ?? null);
        if (!$upload['ok']) {
            return redirect()->to('/admin/berita')->with('error', $upload['error']);
        }

        $data = [
            'judul'    => $judul,
            'slug'     => url_title($judul, '-', true),
            'kategori' => (string) $this->request->getPost('kategori'),
            'konten'   => $konten,
        ];

        if ($db->fieldExists('gambar', 'berita')) {
            $data['gambar'] = $upload['filename'];
        }

        $db->table('berita')->where('id', $idInt)->update($data);

        $this->recordAdminAudit(
            'UPDATE_BERITA',
            'berita',
            $idInt,
            'Memperbarui artikel berita: ' . $judul
        );

        return redirect()->to('/admin/berita')->with('success', 'Berita berhasil diperbarui!');
    }

    public function delete(int|string $id)
    {
        if ($res = $this->checkAdmin()) {
            return $res;
        }
        if ($res = $this->checkCrudPermission('delete', '/admin/berita')) {
            return $res;
        }

        $idInt = (int) $id;
        /** @var BaseConnection $db */
        $db       = Database::connect();
        $existing = $db->table('berita')->where('id', $idInt)->get()->getRowArray();

        if ($existing && !empty($existing['gambar'])) {
            $filePath = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'berita' . DIRECTORY_SEPARATOR . basename((string) $existing['gambar']);
            if (is_file($filePath)) {
                @unlink($filePath);
            }
        }

        $db->table('berita')->where('id', $idInt)->delete();

        $this->recordAdminAudit(
            'DELETE_BERITA',
            'berita',
            $idInt,
            'Menghapus artikel berita: ' . ($existing['judul'] ?? ('#' . $idInt))
        );

        return redirect()->to('/admin/berita')->with('success', 'Berita berhasil dihapus!');
    }
}