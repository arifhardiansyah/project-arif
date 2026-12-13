<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Database\BaseConnection;
use Config\Database;
use Config\Services;

class AdminPeserta extends BaseController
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
        $db = Database::connect();

        $keyword        = trim((string) $this->request->getGet('q'));
        $selectedCabang = strtoupper(trim((string) ($this->request->getGet('cabang') ?: 'SEMUA')));
        $selectedStatus = strtoupper(trim((string) ($this->request->getGet('status') ?: 'SEMUA')));

        $hasCabangTable     = $db->tableExists('kantor_cabang');
        $hasPendaftarTable  = $db->tableExists('pendaftar');
        $hasPendaftarCabang = $hasPendaftarTable && $db->fieldExists('kode_cabang', 'pendaftar');
        $hasPendaftarKelas  = $hasPendaftarTable && $db->fieldExists('kelas_rawat', 'pendaftar');
        $hasUserCabang      = $db->fieldExists('kode_cabang', 'users');

        $pendaftarNikCol = '';
        if ($hasPendaftarTable) {
            if ($db->fieldExists('nik_pendaftar', 'pendaftar')) {
                $pendaftarNikCol = 'nik_pendaftar';
            } elseif ($db->fieldExists('nik', 'pendaftar')) {
                $pendaftarNikCol = 'nik';
            }
        }

        $cabangList = $hasCabangTable
            ? $db->table('kantor_cabang')->orderBy('nama_cabang', 'ASC')->get()->getResultArray()
            : [];

        $cabangMap = [];
        foreach ($cabangList as $cb) {
            $kode             = strtoupper(trim((string) ($cb['kode_cabang'] ?? '')));
            $cabangMap[$kode] = (string) ($cb['nama_cabang'] ?? $kode);
        }

        $pendaftarMap = [];
        if ($hasPendaftarTable && $pendaftarNikCol !== '') {
            $selectCols = [$pendaftarNikCol];
            if ($hasPendaftarCabang) {
                $selectCols[] = 'kode_cabang';
            }
            if ($hasPendaftarKelas) {
                $selectCols[] = 'kelas_rawat';
            }

            $pRows = $db->table('pendaftar')->select(implode(', ', $selectCols))->get()->getResultArray();
            foreach ($pRows as $pr) {
                $nikKey = trim((string) ($pr[$pendaftarNikCol] ?? ''));
                if ($nikKey === '') {
                    continue;
                }
                $pendaftarMap[$nikKey] = [
                    'kode_cabang' => $hasPendaftarCabang ? strtoupper(trim((string) ($pr['kode_cabang'] ?? ''))) : '',
                    'kelas_rawat' => $hasPendaftarKelas ? trim((string) ($pr['kelas_rawat'] ?? '')) : '',
                ];
            }
        }

        $builder = $db->table('users');

        if ($keyword !== '') {
            $builder->groupStart()
                ->like('nik', $keyword)
                ->orLike('nama_lengkap', $keyword)
                ->orLike('email', $keyword)
                ->groupEnd();
        }

        $allUsers = $builder->orderBy('id', 'DESC')->get()->getResultArray();

        $counts = [
            'semua'        => 0,
            'aktif'        => 0,
            'proses'       => 0,
            'belum_daftar' => 0,
        ];

        $pesertaAktifByCabang = [];
        $pesertaProses        = [];
        $pesertaBelumDaftar   = [];
        $filteredTotal        = 0;

        foreach ($allUsers as $u) {
            if (strtolower(trim((string) ($u['role'] ?? 'user'))) !== 'user') {
                continue;
            }

            $uNik    = trim((string) ($u['nik'] ?? ''));
            $pInfo   = $pendaftarMap[$uNik] ?? null;
            $pCabang = $pInfo['kode_cabang'] ?? '';
            $uCabang = $hasUserCabang ? strtoupper(trim((string) ($u['kode_cabang'] ?? ''))) : '';
            $effCab  = $pCabang !== '' ? $pCabang : $uCabang;

            $isJknAktif   = (int) ($u['is_jkn_registered'] ?? 0) === 1;
            $hasPendaftar = $pInfo !== null;

            if ($isJknAktif) {
                $kategori = 'AKTIF';
            } elseif ($hasPendaftar) {
                $kategori = 'PROSES';
            } else {
                $kategori = 'BELUM_DAFTAR';
            }

            $u['effective_cabang'] = $effCab;
            $u['nama_cabang']      = $effCab !== '' ? ($cabangMap[$effCab] ?? $effCab) : 'Belum Pilih Cabang';
            $u['kelas_rawat']      = $pInfo['kelas_rawat'] ?? '';
            $u['kategori_jkn']     = $kategori;

            $counts['semua']++;
            if ($kategori === 'AKTIF') {
                $counts['aktif']++;
            } elseif ($kategori === 'PROSES') {
                $counts['proses']++;
            } else {
                $counts['belum_daftar']++;
            }

            if ($selectedStatus !== 'SEMUA' && $kategori !== $selectedStatus) {
                continue;
            }

            if ($selectedCabang === 'TANPA_CABANG') {
                if ($effCab !== '') {
                    continue;
                }
            } elseif ($selectedCabang !== 'SEMUA') {
                if ($effCab !== $selectedCabang) {
                    continue;
                }
            }

            $filteredTotal++;

            if ($kategori === 'AKTIF') {
                $groupKey = $effCab !== '' ? ($u['nama_cabang'] . ' (' . $effCab . ')') : 'Cabang Belum Ditentukan';
                $pesertaAktifByCabang[$groupKey][] = $u;
            } elseif ($kategori === 'PROSES') {
                $pesertaProses[] = $u;
            } else {
                $pesertaBelumDaftar[] = $u;
            }
        }

        ksort($pesertaAktifByCabang);

        return view('admin/peserta', [
            'title'                   => 'Data Peserta JKN',
            'keyword'                 => $keyword,
            'cabang_list'             => $cabangList,
            'selected_cabang'         => $selectedCabang,
            'selected_status'         => $selectedStatus,
            'counts'                  => $counts,
            'filtered_total'          => $filteredTotal,
            'peserta_aktif_by_cabang' => $pesertaAktifByCabang,
            'peserta_proses'          => $pesertaProses,
            'peserta_belum_daftar'    => $pesertaBelumDaftar,
        ]);
    }

    public function store()
    {
        if ($res = $this->checkAdmin()) {
            return $res;
        }

        return redirect()->to('/admin/peserta')->with(
            'error',
            'Administrator hanya mengelola data peserta. Pendaftaran akun peserta baru dilakukan mandiri melalui halaman registrasi.'
        );
    }

    public function update(int|string $id)
    {
        if ($res = $this->checkAdmin()) {
            return $res;
        }
        if ($res = $this->checkCrudPermission('update', '/admin/peserta')) {
            return $res;
        }

        $idInt     = (int) $id;
        $userModel = new UserModel();
        $existing  = $userModel->find($idInt);

        if (!$existing || strtolower((string) ($existing['role'] ?? '')) !== 'user') {
            return redirect()->to('/admin/peserta')->with('error', 'Data peserta tidak ditemukan atau bukan akun peserta (user).');
        }

        $rules = [
            'nik'          => [
                'rules'  => "required|numeric|min_length[16]|max_length[16]|is_unique[users.nik,id,{$idInt}]",
                'errors' => [
                    'is_unique'  => 'Gagal update: NIK tersebut sudah dipakai akun lain.',
                    'min_length' => 'NIK harus tepat 16 digit.',
                    'max_length' => 'NIK harus tepat 16 digit.',
                ],
            ],
            'nama_lengkap' => 'required|min_length[3]',
            'email'        => [
                'rules'  => "required|valid_email|is_unique[users.email,id,{$idInt}]",
                'errors' => [
                    'is_unique'   => 'Gagal update: Email tersebut sudah dipakai akun lain.',
                    'valid_email' => 'Format email tidak valid.',
                ],
            ],
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('/admin/peserta')->with('error', implode(' ', $this->validator->getErrors()));
        }

        $oldNik    = trim((string) ($existing['nik'] ?? ''));
        $oldActive = (int) ($existing['is_active'] ?? 1);
        $nik       = trim((string) $this->request->getPost('nik'));
        $nama      = trim((string) $this->request->getPost('nama_lengkap'));
        $email     = strtolower(trim((string) $this->request->getPost('email')));
        $isActive  = $this->request->getPost('is_active') ? 1 : 0;

        /** @var BaseConnection $db */
        $db = Database::connect();

        // Jangan izinkan ubah NIK bila sudah memiliki berkas pendaftaran 3NF agar relasi FK tidak putus
        if ($oldNik !== $nik && $db->tableExists('pendaftar') && $db->table('pendaftar')->where('nik_pendaftar', $oldNik)->countAllResults() > 0) {
            return redirect()->to('/admin/peserta')->with('error', 'NIK tidak dapat diubah karena akun ini sudah terhubung dengan data kepesertaan JKN-KIS.');
        }

        $data = [
            'nik'          => $nik,
            'nama_lengkap' => $nama,
            'email'        => $email,
            'is_active'    => $isActive,
        ];

        $newPass         = trim((string) $this->request->getPost('password'));
        $passwordChanged = false;
        if ($newPass !== '') {
            if (strlen($newPass) < 6) {
                return redirect()->to('/admin/peserta')->with('error', 'Kata sandi reset minimal 6 karakter.');
            }
            $data['password'] = password_hash($newPass, PASSWORD_DEFAULT);
            $passwordChanged  = true;
        }

        $userModel->update($idInt, $data);

        if ($db->tableExists('pendaftar') && $oldNik !== '') {
            $db->table('pendaftar')->where('nik_pendaftar', $oldNik)->update([
                'nama_pendaftar' => strtolower($nama),
                'email'          => $email,
            ]);
        }

        $this->recordAdminAudit(
            'UPDATE_PESERTA',
            'users',
            $idInt,
            'Memperbarui akun peserta: ' . $nama . ' (Status login: ' . ($isActive ? 'AKTIF' : 'NONAKTIF') . ')'
        );

        $mailNotes = [];
        if ($oldActive !== $isActive) {
            try {
                $sent = Services::notification()->notifyAccountStatusChanged(
                    $idInt,
                    $nik,
                    $nama,
                    $email,
                    $isActive === 1
                );
                if ($sent) {
                    $mailNotes[] = 'email status akun';
                }
            } catch (\Throwable $e) {
                log_message('warning', 'Gagal kirim email status akun peserta oleh admin: ' . $e->getMessage());
            }
        }

        if ($passwordChanged) {
            try {
                $sent = Services::notification()->notifyPasswordChanged(
                    $idInt,
                    $nik,
                    $nama,
                    $email,
                    'user',
                    'profil'
                );
                if ($sent) {
                    $mailNotes[] = 'email perubahan sandi';
                }
            } catch (\Throwable $e) {
                log_message('warning', 'Gagal kirim email ubah sandi peserta oleh admin: ' . $e->getMessage());
            }
        }

        $noteSuffix = !empty($mailNotes)
            ? (' Notifikasi ' . implode(' & ', $mailNotes) . ' telah dikirim ke peserta.')
            : '';

        return redirect()->to('/admin/peserta')->with('success', 'Data akun peserta berhasil diperbarui!' . $noteSuffix);
    }

    public function delete(int|string $id)
    {
        if ($res = $this->checkAdmin()) {
            return $res;
        }
        if ($res = $this->checkCrudPermission('delete', '/admin/peserta')) {
            return $res;
        }

        $idInt     = (int) $id;
        $userModel = new UserModel();
        $target    = $userModel->find($idInt);

        if (!$target || strtolower((string) ($target['role'] ?? '')) !== 'user') {
            return redirect()->to('/admin/peserta')->with('error', 'Hanya akun peserta (role user) yang dapat dihapus dari menu ini.');
        }

        $nik = trim((string) ($target['nik'] ?? ''));

        /** @var BaseConnection $db */
        $db = Database::connect();

        try {
            $db->transException(true)->transStart();

            // Bersihkan seluruh relasi anak agar tidak meninggalkan data yatim (orphaned records)
            if ($nik !== '') {
                $childRelations = [
                    ['notifikasi', 'target_nik'],
                    ['surat_rujukan', 'nik_peserta'],
                    ['antrean_fktp', 'nik_peserta'],
                    ['skrining_kesehatan', 'nik_peserta'],
                    ['payment_transactions', 'nik_pendaftar'],
                    ['pencetakan_kartu', 'nik_pendaftar'],
                    ['pembayaran_iuran', 'nik_pendaftar'],
                    ['verifikasi_pendaftaran', 'nik_pendaftar'],
                    ['detail_faskes_peserta', 'nik_peserta'],
                    ['alamat_peserta', 'nik_peserta'],
                    ['anggota_keluarga', 'nik_kepala'],
                    ['anggota_keluarga', 'nik_pendaftar'],
                    ['pendaftar', 'nik_pendaftar'],
                    ['peserta', 'nik_peserta'],
                ];

                foreach ($childRelations as [$tbl, $col]) {
                    if ($db->tableExists($tbl) && $db->fieldExists($col, $tbl)) {
                        $db->table($tbl)->where($col, $nik)->delete();
                    }
                }
            }

            if ($db->tableExists('notifikasi_read_state')) {
                $db->table('notifikasi_read_state')->where('user_id', $idInt)->delete();
            }

            if (!empty($target['foto_profil'])) {
                $fotoPath = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'profil' . DIRECTORY_SEPARATOR . basename((string) $target['foto_profil']);
                if (is_file($fotoPath)) {
                    @unlink($fotoPath);
                }
            }

            $userModel->delete($idInt);
            $db->transComplete();
        } catch (\Throwable $e) {
            return redirect()->to('/admin/peserta')->with('error', 'Gagal menghapus peserta beserta relasinya: ' . $e->getMessage());
        }

        $this->recordAdminAudit(
            'DELETE_USER',
            'users',
            $idInt,
            'Menghapus akun peserta beserta data JKN terkait: ' . ($target['nama_lengkap'] ?? '#' . $idInt) . ' (NIK: ' . ($nik !== '' ? $nik : '-') . ')'
        );

        return redirect()->to('/admin/peserta')->with('success', 'Data peserta beserta seluruh berkas terkait berhasil dihapus bersih!');
    }
}