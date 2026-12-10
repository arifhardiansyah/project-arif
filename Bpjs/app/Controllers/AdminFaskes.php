<?php

namespace App\Controllers;

use CodeIgniter\Database\BaseConnection;
use Config\Database;

class AdminFaskes extends BaseController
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
        $db   = Database::connect();
        $rows = $db->table('faskes')->get()->getResultArray();

        $faskes = array_map(static function (array $row): array {
            return [
                'id'          => $row['id'] ?? $row['id_faskes'] ?? 0,
                'kode_faskes' => $row['kode_faskes'] ?? '-',
                'nama_faskes' => $row['nama_faskes'] ?? $row['nama'] ?? '-',
                'jenis'       => $row['jenis_faskes'] ?? $row['jenis'] ?? $row['tipe'] ?? $row['kategori'] ?? '-',
                'alamat'      => $row['alamat'] ?? $row['lokasi'] ?? '-',
                'telepon'     => $row['telepon'] ?? $row['no_telp'] ?? '',
            ];
        }, array_reverse($rows));

        return view('admin/faskes', [
            'title'  => 'Fasilitas Kesehatan',
            'faskes' => $faskes,
        ]);
    }

    public function store()
    {
        if ($res = $this->checkAdmin()) {
            return $res;
        }
        if ($res = $this->checkCrudPermission('create', '/admin/faskes')) {
            return $res;
        }

        $rules = [
            'nama_faskes' => 'required|min_length[3]|max_length[150]',
            'jenis'       => 'required|in_list[Puskesmas,Klinik Pratama,Dokter Praktik,Dokter Gigi,Rumah Sakit,puskesmas,klinik pratama,dokter praktik,dokter gigi,rumah sakit]',
            'alamat'      => 'required|min_length[5]|max_length[255]',
            'telepon'     => 'permit_empty|max_length[30]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('/admin/faskes')->with('error', implode(' ', $this->validator->getErrors()));
        }

        /** @var BaseConnection $db */
        $db     = Database::connect();
        $sample = $db->table('faskes')->limit(1)->get()->getRowArray();

        $nameCol  = ($sample && array_key_exists('nama', $sample)) ? 'nama' : 'nama_faskes';
        $typeCol  = ($sample && array_key_exists('jenis_faskes', $sample)) ? 'jenis_faskes' : 'jenis';
        $phoneCol = ($sample && array_key_exists('no_telp', $sample)) ? 'no_telp' : 'telepon';

        $namaFaskes = trim((string) $this->request->getPost('nama_faskes'));
        $jenisRaw   = trim((string) $this->request->getPost('jenis'));
        $jenisSave  = strtolower($jenisRaw) === 'dokter gigi' ? 'dokter gigi' : $jenisRaw;

        $data = [
            $nameCol  => $namaFaskes,
            $typeCol  => $jenisSave,
            'alamat'  => trim((string) $this->request->getPost('alamat')),
            $phoneCol => trim((string) $this->request->getPost('telepon')),
        ];

        if ($db->fieldExists('kode_faskes', 'faskes')) {
            $prefix = strtolower($jenisSave) === 'dokter gigi' ? 'FG' : 'FK';
            do {
                $kode   = $prefix . strtoupper(bin2hex(random_bytes(3)));
                $exists = $db->table('faskes')->where('kode_faskes', $kode)->countAllResults() > 0;
            } while ($exists);
            $data['kode_faskes'] = $kode;
        }

        if ($sample && array_key_exists('status_bpjs', $sample)) {
            $data['status_bpjs'] = 'Aktif';
        }

        $db->table('faskes')->insert($data);

        $this->recordAdminAudit(
            'CREATE_FASKES',
            'faskes',
            $db->insertID(),
            'Menambah faskes mitra: ' . $namaFaskes . ' (' . $jenisSave . ')'
        );

        return redirect()->to('/admin/faskes')->with('success', 'Fasilitas kesehatan berhasil ditambahkan dan langsung tersedia di portal peserta!');
    }

    public function update(int|string $id)
    {
        if ($res = $this->checkAdmin()) {
            return $res;
        }
        if ($res = $this->checkCrudPermission('update', '/admin/faskes')) {
            return $res;
        }

        $rules = [
            'nama_faskes' => 'required|min_length[3]|max_length[150]',
            'jenis'       => 'required|in_list[Puskesmas,Klinik Pratama,Dokter Praktik,Dokter Gigi,Rumah Sakit,puskesmas,klinik pratama,dokter praktik,dokter gigi,rumah sakit]',
            'alamat'      => 'required|min_length[5]|max_length[255]',
            'telepon'     => 'permit_empty|max_length[30]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('/admin/faskes')->with('error', implode(' ', $this->validator->getErrors()));
        }

        /** @var BaseConnection $db */
        $db     = Database::connect();
        $sample = $db->table('faskes')->limit(1)->get()->getRowArray();

        $pkCol    = ($sample && array_key_exists('id_faskes', $sample)) ? 'id_faskes' : 'id';
        $nameCol  = ($sample && array_key_exists('nama', $sample)) ? 'nama' : 'nama_faskes';
        $typeCol  = ($sample && array_key_exists('jenis_faskes', $sample)) ? 'jenis_faskes' : 'jenis';
        $phoneCol = ($sample && array_key_exists('no_telp', $sample)) ? 'no_telp' : 'telepon';

        $namaFaskes = trim((string) $this->request->getPost('nama_faskes'));
        $jenisRaw   = trim((string) $this->request->getPost('jenis'));
        $jenisSave  = strtolower($jenisRaw) === 'dokter gigi' ? 'dokter gigi' : $jenisRaw;

        $db->table('faskes')->where($pkCol, (int) $id)->update([
            $nameCol  => $namaFaskes,
            $typeCol  => $jenisSave,
            'alamat'  => trim((string) $this->request->getPost('alamat')),
            $phoneCol => trim((string) $this->request->getPost('telepon')),
        ]);

        $this->recordAdminAudit(
            'UPDATE_FASKES',
            'faskes',
            (int) $id,
            'Memperbarui faskes mitra: ' . $namaFaskes . ' (' . $jenisSave . ')'
        );

        return redirect()->to('/admin/faskes')->with('success', 'Data fasilitas kesehatan berhasil diperbarui!');
    }

    public function delete(int|string $id)
    {
        if ($res = $this->checkAdmin()) {
            return $res;
        }
        if ($res = $this->checkCrudPermission('delete', '/admin/faskes')) {
            return $res;
        }

        /** @var BaseConnection $db */
        $db       = Database::connect();
        $sample   = $db->table('faskes')->limit(1)->get()->getRowArray();
        $pkCol    = ($sample && array_key_exists('id_faskes', $sample)) ? 'id_faskes' : 'id';
        $existing = $db->table('faskes')->where($pkCol, (int) $id)->get()->getRowArray();

        $db->table('faskes')->where($pkCol, (int) $id)->delete();

        $this->recordAdminAudit(
            'DELETE_FASKES',
            'faskes',
            (int) $id,
            'Menghapus faskes mitra: ' . ($existing['nama_faskes'] ?? $existing['nama'] ?? ('#' . $id))
        );

        return redirect()->to('/admin/faskes')->with('success', 'Fasilitas kesehatan berhasil dihapus!');
    }
}