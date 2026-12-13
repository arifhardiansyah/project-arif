<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Database\BaseConnection;
use Config\Database;
use Config\Services;

class Petugas extends BaseController
{
    protected function checkPetugas()
    {
        $session = session();
        $role    = strtolower(trim((string) $session->get('role')));

        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }
        if (!in_array($role, ['petugas', 'admin'], true)) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak. Khusus Petugas Administrasi.');
        }
        if ($res = $this->checkCrudPermission('read', '/login')) {
            return $res;
        }

        return null;
    }

    protected function buildBaseData(string $activeMenu, string $pageTitle, string $pageSubtitle): array
    {
        $service   = Services::petugasOperational();
        $reqCabang = (string) ($this->request->getGet('cabang') ?: 'SEMUA');
        $branchCtx = $service->resolveOfficerBranchContext($reqCabang);
        $opData    = $service->collectOperationalData($branchCtx);
        $officer   = $service->getLoggedOfficer();

        $selectedCabang = (string) ($branchCtx['selected_cabang'] ?? 'SEMUA');
        $branchQuery    = $selectedCabang !== 'SEMUA'
            ? ('?cabang=' . urlencode($selectedCabang))
            : '';

        $keyword      = trim((string) $this->request->getGet('q'));
        $searchBy     = strtolower(trim((string) ($this->request->getGet('by') ?: 'all')));
        $statusFilter = trim((string) ($this->request->getGet('status') ?: 'Semua'));

        return [
            'service'    => $service,
            'branch_ctx' => $branchCtx,
            'op_data'    => $opData,
            'view_data'  => [
                'title'              => $pageTitle . ' - Petugas BPJS Kesehatan',
                'page_title'         => $pageTitle,
                'page_subtitle'      => $pageSubtitle,
                'active_menu'        => $activeMenu,
                'officer'            => $officer,
                'nama_petugas'       => (string) ($officer['nama_lengkap'] ?? 'Petugas Administrasi'),
                'has_cabang_table'   => (bool) ($branchCtx['has_cabang_table'] ?? false),
                'cabang_list'        => $branchCtx['cabang_list'] ?? [],
                'branch_locked'      => (bool) ($branchCtx['branch_locked'] ?? false),
                'selected_cabang'    => $selectedCabang,
                'active_cabang_info' => $branchCtx['active_cabang_info'] ?? null,
                'branch_query'       => $branchQuery,
                'has_iuran_table'    => (bool) ($opData['has_iuran_table'] ?? false),
                'stats'              => $opData['stats'] ?? [],
                'keyword'            => $keyword,
                'search_by'          => $searchBy,
                'status_filter'      => $statusFilter,
            ],
        ];
    }

    public function dashboard()
    {
        if ($res = $this->checkPetugas()) {
            return $res;
        }

        Services::billingCycle()->syncIfNeeded();

        $ctx      = $this->buildBaseData('ringkasan', 'Ringkasan Operasional Cabang', 'Pantau antrean verifikasi KYC, rekonsiliasi iuran otomatis, pencetakan Kartu KIS, dan pengaduan peserta.');
        $viewData = $ctx['view_data'];
        $opData   = $ctx['op_data'];

        if ($viewData['keyword'] !== '') {
            $params = array_filter([
                'cabang' => $viewData['selected_cabang'] !== 'SEMUA' ? $viewData['selected_cabang'] : null,
                'q'      => $viewData['keyword'],
                'by'     => $viewData['search_by'] !== 'all' ? $viewData['search_by'] : null,
            ]);
            return redirect()->to('/petugas/verifikasi?' . http_build_query($params));
        }

        $scoped      = $opData['scoped_daftar'] ?? [];
        $urgentVerif = array_values(array_filter($scoped, static fn (array $d): bool => empty($d['verifikasi'])));
        $urgentBayar = array_values(array_filter($scoped, static fn (array $d): bool => !empty($d['is_menunggak'])));
        $urgentCetak = array_values(array_filter($scoped, static fn (array $d): bool => !empty($d['is_aktif']) && empty($d['cetak'])));

        $activeCab                 = $viewData['active_cabang_info']['nama_cabang'] ?? 'Nasional (Semua Cabang)';
        $viewData['page_subtitle'] = 'Cakupan: ' . $activeCab . ' — Ringkasan verifikasi berkas, monitoring iuran otomatis (Payment Gateway), dan distribusi Kartu KIS.';

        return view('petugas/ringkasan', array_merge($viewData, [
            'daftar'         => $scoped,
            'cabang_summary' => $opData['cabang_summary'] ?? [],
            'weekly_chart'   => $opData['weekly_chart'] ?? ['pendaftaran' => [], 'iuran' => []],
            'urgent_verif'   => $urgentVerif,
            'urgent_bayar'   => $urgentBayar,
            'urgent_cetak'   => $urgentCetak,
        ]));
    }

    public function verifikasiIndex()
    {
        if ($res = $this->checkPetugas()) {
            return $res;
        }

        $ctx      = $this->buildBaseData('verifikasi', 'Verifikasi Berkas Pendaftaran (KYC)', 'Periksa kecocokan NIK, No. KK, alamat domisili, dan pilihan FKTP pendaftar JKN-KIS.');
        $service  = $ctx['service'];
        $viewData = $ctx['view_data'];
        $opData   = $ctx['op_data'];

        $activeCab                 = $viewData['active_cabang_info']['nama_cabang'] ?? 'Nasional (Semua Cabang)';
        $viewData['page_subtitle'] = 'Cakupan: ' . $activeCab . ' — Pemeriksaan kelengkapan berkas kepesertaan JKN-KIS.';

        $page      = (int) ($this->request->getGet('page') ?: 1);
        $filtered  = $service->filterDaftar($opData['scoped_daftar'] ?? [], $viewData['keyword'], $viewData['status_filter'], 'verifikasi', $viewData['search_by']);
        $paginated = $service->paginateArray($filtered, $page, 15);

        return view('petugas/verifikasi', array_merge($viewData, [
            'daftar'       => $paginated['items'],
            'pagination'   => $paginated['pagination'],
            'verifikators' => $service->getPetugasByPeran('verifikator'),
        ]));
    }

    public function iuranIndex()
    {
        if ($res = $this->checkPetugas()) {
            return $res;
        }

        Services::billingCycle()->syncIfNeeded();

        $ctx      = $this->buildBaseData('iuran', 'Monitoring Iuran & Aktivasi KIS', 'Rekonsiliasi pembayaran otomatis real-time dari Payment Gateway (Midtrans).');
        $service  = $ctx['service'];
        $viewData = $ctx['view_data'];
        $opData   = $ctx['op_data'];

        $activeCab                 = $viewData['active_cabang_info']['nama_cabang'] ?? 'Nasional (Semua Cabang)';
        $viewData['page_subtitle'] = 'Cakupan: ' . $activeCab . ' — Mode pemantauan (Read-Only). Pelunasan & aktivasi KIS diproses otomatis melalui sistem pembayaran bank/QRIS.';

        $page      = (int) ($this->request->getGet('page') ?: 1);
        $filtered  = $service->filterDaftar($opData['scoped_daftar'] ?? [], $viewData['keyword'], $viewData['status_filter'], 'iuran', $viewData['search_by']);
        $paginated = $service->paginateArray($filtered, $page, 15);

        return view('petugas/iuran', array_merge($viewData, [
            'daftar'     => $paginated['items'],
            'pagination' => $paginated['pagination'],
        ]));
    }

    public function kartuIndex()
    {
        if ($res = $this->checkPetugas()) {
            return $res;
        }

        $ctx      = $this->buildBaseData('kartu', 'Cetak & Pengiriman Kartu KIS', 'Kelola pencetakan fisik Kartu Indonesia Sehat (KIS) dan pembaruan status pengiriman kurir.');
        $service  = $ctx['service'];
        $viewData = $ctx['view_data'];
        $opData   = $ctx['op_data'];

        $activeCab                 = $viewData['active_cabang_info']['nama_cabang'] ?? 'Nasional (Semua Cabang)';
        $viewData['page_subtitle'] = 'Cakupan: ' . $activeCab . ' — Antrean pencetakan dan distribusi fisik Kartu KIS bagi peserta aktif.';

        $page      = (int) ($this->request->getGet('page') ?: 1);
        $filtered  = $service->filterDaftar($opData['scoped_daftar'] ?? [], $viewData['keyword'], $viewData['status_filter'], 'kartu', $viewData['search_by']);
        $paginated = $service->paginateArray($filtered, $page, 15);

        return view('petugas/kartu', array_merge($viewData, [
            'daftar'     => $paginated['items'],
            'pagination' => $paginated['pagination'],
            'pencetaks'  => $service->getPetugasByPeran('petugas cetak'),
        ]));
    }

    public function pengaduanIndex()
    {
        if ($res = $this->checkPetugas()) {
            return $res;
        }

        $ctx      = $this->buildBaseData('pengaduan', 'Pengaduan Peserta (Care Center 165)', 'Tindak lanjuti laporan, kendala layanan faskes, dan pertanyaan administrasi peserta.');
        $service  = $ctx['service'];
        $viewData = $ctx['view_data'];
        $opData   = $ctx['op_data'];

        $keyword      = $viewData['keyword'];
        $searchBy     = $viewData['search_by'];
        $statusFilter = $viewData['status_filter'];
        $allPengaduan = $opData['all_pengaduan'] ?? [];

        $filtered = array_values(array_filter($allPengaduan, static function (array $pg) use ($keyword, $searchBy, $statusFilter): bool {
            if ($statusFilter !== 'Semua' && strtolower((string) ($pg['status'] ?? '')) !== strtolower($statusFilter)) {
                return false;
            }
            if ($keyword !== '') {
                $q    = strtolower($keyword);
                $nik  = strtolower((string) ($pg['nik'] ?? ''));
                $nama = strtolower((string) ($pg['nama_pelapor'] ?? ''));
                if ($searchBy === 'nik') {
                    return str_contains($nik, $q);
                }
                if ($searchBy === 'nama') {
                    return str_contains($nama, $q);
                }
                $hay = $nik . ' ' . $nama . ' ' . strtolower((string) ($pg['kategori'] ?? '')) . ' ' . strtolower((string) ($pg['isi_pengaduan'] ?? ''));
                return str_contains($hay, $q);
            }
            return true;
        }));

        $page      = (int) ($this->request->getGet('page') ?: 1);
        $paginated = $service->paginateArray($filtered, $page, 15);

        return view('petugas/pengaduan', array_merge($viewData, [
            'pengaduan'  => $paginated['items'],
            'pagination' => $paginated['pagination'],
        ]));
    }

    public function profil()
    {
        if ($res = $this->checkPetugas()) {
            return $res;
        }

        $ctx      = $this->buildBaseData('profil', 'Profil & Riwayat Aktivitas Petugas', 'Kelola informasi akun, foto profil, kata sandi, dan pantau catatan aktivitas operasional Anda.');
        $service  = $ctx['service'];
        $viewData = $ctx['view_data'];
        $officer  = $viewData['officer'];

        $logInfo = $service->getRecentLogsForOfficer((int) ($officer['id'] ?? 0), 30);

        return view('petugas/profil', array_merge($viewData, [
            'petugas_user'  => $officer,
            'has_log_table' => $logInfo['has_log_table'],
            'logs'          => $logInfo['logs'],
            'my_logs'       => $logInfo['logs'],
        ]));
    }

    public function updateProfil()
    {
        if ($res = $this->checkPetugas()) {
            return $res;
        }

        $session = session();
        $userId  = (int) $session->get('id');
        if ($userId <= 0) {
            return redirect()->to('/login')->with('error', 'Sesi tidak valid.');
        }

        $userModel = new UserModel();
        $existing  = $userModel->find($userId);
        if (!$existing) {
            return redirect()->to('/petugas/profil')->with('error', 'Akun petugas tidak ditemukan.');
        }

        $dir         = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'profil';
        $formSection = strtolower(trim((string) ($this->request->getPost('form_section') ?: 'all')));

        // 1. Aksi Hapus Foto Profil
        if ($this->request->getPost('action_hapus_foto') === '1') {
            $oldFoto = basename((string) ($existing['foto_profil'] ?? ''));
            if ($oldFoto !== '' && is_file($dir . DIRECTORY_SEPARATOR . $oldFoto)) {
                @unlink($dir . DIRECTORY_SEPARATOR . $oldFoto);
            }

            $userModel->update($userId, ['foto_profil' => null]);
            $session->set('foto_profil', '');

            Services::petugasOperational()->recordActivity(
                'Hapus Foto Profil',
                'Menghapus foto profil akun petugas.',
                (string) $this->request->getIPAddress()
            );

            return redirect()->to('/petugas/profil')->with('success', 'Foto profil berhasil dihapus.');
        }

        // 2. Aksi Khusus Ubah Kata Sandi
        if ($formSection === 'password') {
            $oldPass  = (string) $this->request->getPost('password_lama');
            $newPass  = (string) ($this->request->getPost('password_baru') ?? $this->request->getPost('password') ?? '');
            $confPass = (string) $this->request->getPost('konfirmasi_password');

            if ($oldPass === '' || !password_verify($oldPass, (string) ($existing['password'] ?? ''))) {
                return redirect()->to('/petugas/profil')->with('error', 'Kata sandi lama tidak sesuai.');
            }
            if (strlen($newPass) < 6) {
                return redirect()->to('/petugas/profil')->with('error', 'Kata sandi baru minimal 6 karakter.');
            }
            if ($newPass !== $confPass) {
                return redirect()->to('/petugas/profil')->with('error', 'Konfirmasi kata sandi baru tidak cocok.');
            }
            if (password_verify($newPass, (string) ($existing['password'] ?? ''))) {
                return redirect()->to('/petugas/profil')->with('error', 'Kata sandi baru tidak boleh sama dengan kata sandi lama.');
            }

            $userModel->update($userId, [
                'password' => password_hash($newPass, PASSWORD_DEFAULT),
            ]);

            Services::petugasOperational()->recordActivity(
                'Ubah Kata Sandi',
                'Memperbarui kata sandi akun petugas.',
                (string) $this->request->getIPAddress()
            );

            try {
                Services::notification()->notifyPasswordChanged(
                    $userId,
                    (string) ($existing['nik'] ?? ''),
                    (string) ($existing['nama_lengkap'] ?? 'Petugas'),
                    (string) ($existing['email'] ?? ''),
                    strtolower((string) ($existing['role'] ?? 'petugas')),
                    'profil'
                );
            } catch (\Throwable $e) {
                log_message('warning', 'Gagal kirim email ubah sandi profil petugas: ' . $e->getMessage());
            }

            return redirect()->to('/petugas/profil')->with('success', 'Kata sandi baru berhasil dibuat.');
        }

        // 3. Aksi Perbarui Profil (Nama, Email, Foto, dan opsional Sandi)
        $rules = [
            'nama_lengkap' => 'required|min_length[3]|max_length[120]',
            'email'        => "required|valid_email|is_unique[users.email,id,{$userId}]",
        ];

        $oldPass         = (string) $this->request->getPost('password_lama');
        $newPass         = (string) ($this->request->getPost('password_baru') ?? $this->request->getPost('password') ?? '');
        $confPass        = (string) $this->request->getPost('konfirmasi_password');
        $passwordChanged = false;

        if ($newPass !== '') {
            $rules['password'] = 'permit_empty|min_length[6]';
        }

        if (!$this->validate($rules)) {
            return redirect()->to('/petugas/profil')->with('error', implode(' ', $this->validator->getErrors()));
        }

        $namaBaru  = trim((string) $this->request->getPost('nama_lengkap'));
        $emailBaru = strtolower(trim((string) $this->request->getPost('email')));

        $profileChanged = ($namaBaru !== trim((string) ($existing['nama_lengkap'] ?? '')))
            || ($emailBaru !== strtolower(trim((string) ($existing['email'] ?? ''))));
        $photoChanged = false;

        $updateData = [
            'nama_lengkap' => $namaBaru,
            'email'        => $emailBaru,
        ];

        if ($newPass !== '') {
            if ($oldPass === '' || !password_verify($oldPass, (string) ($existing['password'] ?? ''))) {
                return redirect()->to('/petugas/profil')->with('error', 'Kata sandi lama tidak sesuai.');
            }
            if (strlen($newPass) < 6) {
                return redirect()->to('/petugas/profil')->with('error', 'Kata sandi baru minimal 6 karakter.');
            }
            if ($confPass !== '' && $newPass !== $confPass) {
                return redirect()->to('/petugas/profil')->with('error', 'Konfirmasi kata sandi baru tidak cocok.');
            }
            if (password_verify($newPass, (string) ($existing['password'] ?? ''))) {
                return redirect()->to('/petugas/profil')->with('error', 'Kata sandi baru tidak boleh sama dengan kata sandi lama.');
            }
            $updateData['password'] = password_hash($newPass, PASSWORD_DEFAULT);
            $passwordChanged        = true;
        }

        $fotoFile = $this->request->getFile('foto_profil');
        if ($fotoFile && $fotoFile->getError() !== UPLOAD_ERR_NO_FILE) {
            $fotoRules = [
                'foto_profil' => 'uploaded[foto_profil]|is_image[foto_profil]|mime_in[foto_profil,image/jpg,image/jpeg,image/png,image/webp]|max_size[foto_profil,2048]',
            ];
            if (!$this->validate($fotoRules)) {
                return redirect()->to('/petugas/profil')->with('error', 'Foto profil harus berupa JPG/PNG/WEBP maksimal 2 MB.');
            }
            if ($fotoFile->isValid() && !$fotoFile->hasMoved()) {
                if (!is_dir($dir)) {
                    mkdir($dir, 0755, true);
                }
                $newName = 'ptg_' . $userId . '_' . $fotoFile->getRandomName();
                $fotoFile->move($dir, $newName);

                $oldFoto = basename((string) ($existing['foto_profil'] ?? ''));
                if ($oldFoto !== '' && $oldFoto !== $newName && is_file($dir . DIRECTORY_SEPARATOR . $oldFoto)) {
                    @unlink($dir . DIRECTORY_SEPARATOR . $oldFoto);
                }
                $updateData['foto_profil'] = $newName;
                $photoChanged              = true;
            }
        }

        $userModel->update($userId, $updateData);

        $session->set([
            'nama_lengkap' => $updateData['nama_lengkap'],
            'email'        => $updateData['email'],
            'foto_profil'  => $updateData['foto_profil'] ?? ($existing['foto_profil'] ?? ''),
        ]);

        Services::petugasOperational()->recordActivity(
            'Perbarui Profil',
            'Memperbarui data akun profil petugas (' . $updateData['nama_lengkap'] . ')',
            (string) $this->request->getIPAddress()
        );

        if ($passwordChanged) {
            try {
                Services::notification()->notifyPasswordChanged(
                    $userId,
                    (string) ($existing['nik'] ?? ''),
                    $updateData['nama_lengkap'],
                    $updateData['email'],
                    strtolower((string) ($existing['role'] ?? 'petugas')),
                    'profil'
                );
            } catch (\Throwable $e) {
                log_message('warning', 'Gagal kirim email ubah sandi profil petugas: ' . $e->getMessage());
            }
        }

        $msg = ($passwordChanged && !$profileChanged && !$photoChanged)
            ? 'Kata sandi baru berhasil dibuat.'
            : 'Profil petugas berhasil diperbarui.';

        return redirect()->to('/petugas/profil')->with('success', $msg);
    }

    public function verifikasi()
    {
        if ($res = $this->checkPetugas()) {
            return $res;
        }
        if ($res = $this->checkCrudPermission('update', '/petugas/verifikasi')) {
            return $res;
        }

        $rules = [
            'nik_pendaftar'          => 'required|min_length[16]|max_length[16]',
            'id_petugas_verifikator' => 'required',
            'status_verifikasi'      => 'required|in_list[diterima,ditolak]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('/petugas/verifikasi')->with('error', implode(' ', $this->validator->getErrors()));
        }

        /** @var BaseConnection $db */
        $db      = Database::connect();
        $nik     = trim((string) $this->request->getPost('nik_pendaftar'));
        $status  = (string) $this->request->getPost('status_verifikasi');
        $catatan = trim((string) ($this->request->getPost('keterangan_verifikasi') ?? $this->request->getPost('catatan_verifikasi') ?? ''));

        if ($status === 'ditolak' && $catatan === '') {
            return redirect()->to('/petugas/verifikasi')->with('error', 'Wajib mengisi catatan alasan penolakan agar peserta tahu bagian yang harus diperbaiki.');
        }

        $tglVerif    = date('Y-m-d');
        $initialBill = null;

        try {
            $db->transException(true)->transStart();

            $verifRow = [
                'id_verifikasi'          => 'vf' . bin2hex(random_bytes(4)),
                'nik_pendaftar'          => $nik,
                'id_petugas_verifikator' => trim((string) $this->request->getPost('id_petugas_verifikator')),
                'tgl_verifikasi'         => $tglVerif,
                'status_verifikasi'      => $status,
            ];

            $noteText = $catatan !== '' ? $catatan : 'Berkas KYC & kepesertaan JKN-KIS valid.';
            if ($db->fieldExists('keterangan_verifikasi', 'verifikasi_pendaftaran')) {
                $verifRow['keterangan_verifikasi'] = $noteText;
            } elseif ($db->fieldExists('catatan_verifikasi', 'verifikasi_pendaftaran')) {
                $verifRow['catatan_verifikasi'] = $noteText;
            }

            $db->table('verifikasi_pendaftaran')->insert($verifRow);

            if ($status === 'diterima') {
                $initialBill = Services::billingCycle()->createInitialBill($nik, $tglVerif);
            }

            $db->transComplete();
        } catch (\Throwable $e) {
            return redirect()->to('/petugas/verifikasi')->with('error', 'Gagal memverifikasi pendaftaran: ' . $e->getMessage());
        }

        Services::petugasOperational()->recordActivity(
            'Verifikasi Berkas (' . strtoupper($status) . ')',
            'Memverifikasi pendaftaran NIK ' . $nik . ' dengan hasil: ' . strtoupper($status),
            (string) $this->request->getIPAddress(),
            $nik
        );

        $mailNote = '';
        try {
            $emailSent = Services::notification()->notifyKycResult($nik, $status, $catatan, $initialBill);
            if ($emailSent) {
                $mailNote = ' Email pemberitahuan otomatis telah dikirim ke peserta.';
            }
        } catch (\Throwable $e) {
            log_message('warning', 'Gagal kirim email hasil verifikasi KYC petugas: ' . $e->getMessage());
        }

        if ($status === 'diterima') {
            $tglBayarLbl = !empty($initialBill['tgl_bisa_bayar'])
                ? date('d M Y', strtotime((string) $initialBill['tgl_bisa_bayar']))
                : date('d M Y', strtotime('+14 days'));

            return redirect()->to('/petugas/verifikasi')->with(
                'success',
                'Berkas disetujui! Tagihan iuran pertama otomatis diterbitkan sesuai aturan resmi (mulai ' . $tglBayarLbl . ' / H+14).' . $mailNote
            );
        }

        return redirect()->to('/petugas/verifikasi')->with('success', 'Berkas ditolak dengan catatan perbaikan untuk peserta.' . $mailNote);
    }

    public function cetakKartu()
    {
        if ($res = $this->checkPetugas()) {
            return $res;
        }
        if ($res = $this->checkCrudPermission('create', '/petugas/kartu')) {
            return $res;
        }

        $rules = [
            'nik_pendaftar'       => 'required|min_length[16]|max_length[16]',
            'id_petugas_pencetak' => 'required',
            'status_cetak'        => 'required|in_list[dicetak,dikirim via kurir,diterima peserta]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('/petugas/kartu')->with('error', implode(' ', $this->validator->getErrors()));
        }

        /** @var BaseConnection $db */
        $db  = Database::connect();
        $nik = trim((string) $this->request->getPost('nik_pendaftar'));

        $summary = Services::billingCycle()->getParticipantBillingSummary($nik);
        if (empty($summary['is_aktif'])) {
            return redirect()->to('/petugas/kartu')->with('error', 'Kartu KIS fisik hanya dapat dicetak untuk peserta yang berstatus AKTIF tanpa tunggakan.');
        }

        $statusCetak = (string) $this->request->getPost('status_cetak');

        try {
            $db->table('pencetakan_kartu')->insert([
                'id_cetak'            => 'ct' . bin2hex(random_bytes(4)),
                'nik_pendaftar'       => $nik,
                'id_petugas_pencetak' => trim((string) $this->request->getPost('id_petugas_pencetak')),
                'tgl_cetak'           => date('Y-m-d'),
                'status_cetak'        => $statusCetak,
            ]);
        } catch (\Throwable $e) {
            return redirect()->to('/petugas/kartu')->with('error', 'Gagal memproses pencetakan kartu: ' . $e->getMessage());
        }

        Services::petugasOperational()->recordActivity(
            'Cetak Kartu KIS',
            'Mencatat cetak kartu fisik NIK ' . $nik . ' (status: ' . $statusCetak . ')',
            (string) $this->request->getIPAddress(),
            $nik
        );

        $mailNote = '';
        try {
            $emailSent = Services::notification()->notifyCardStatus($nik, $statusCetak);
            if ($emailSent) {
                $mailNote = ' Email pembaruan status kartu dikirim ke peserta.';
            }
        } catch (\Throwable $e) {
            log_message('warning', 'Gagal kirim email status cetak kartu petugas: ' . $e->getMessage());
        }

        return redirect()->to('/petugas/kartu')->with('success', 'Proses pencetakan Kartu KIS fisik berhasil dicatat!' . $mailNote);
    }

    public function updateCetak(string $idCetak)
    {
        if ($res = $this->checkPetugas()) {
            return $res;
        }
        if ($res = $this->checkCrudPermission('update', '/petugas/kartu')) {
            return $res;
        }

        $status = (string) $this->request->getPost('status_cetak');
        if (!in_array($status, ['dicetak', 'dikirim via kurir', 'diterima peserta'], true)) {
            return redirect()->to('/petugas/kartu')->with('error', 'Status logistik kartu tidak valid.');
        }

        /** @var BaseConnection $db */
        $db  = Database::connect();
        $row = $db->table('pencetakan_kartu')->where('id_cetak', $idCetak)->get()->getRowArray();
        $db->table('pencetakan_kartu')
            ->where('id_cetak', $idCetak)
            ->update(['status_cetak' => $status]);

        Services::petugasOperational()->recordActivity(
            'Update Logistik Kartu',
            'Memperbarui status pengiriman Kartu KIS #' . $idCetak . ' menjadi: ' . $status,
            (string) $this->request->getIPAddress(),
            $row['nik_pendaftar'] ?? null
        );

        $mailNote = '';
        if (!empty($row['nik_pendaftar'])) {
            try {
                $emailSent = Services::notification()->notifyCardStatus((string) $row['nik_pendaftar'], $status);
                if ($emailSent) {
                    $mailNote = ' Email pemberitahuan dikirim ke peserta.';
                }
            } catch (\Throwable $e) {
                log_message('warning', 'Gagal kirim email update logistik kartu petugas: ' . $e->getMessage());
            }
        }

        return redirect()->to('/petugas/kartu')->with('success', 'Status logistik / pengiriman Kartu KIS berhasil diperbarui!' . $mailNote);
    }

    public function balasPengaduan(int|string $id)
    {
        if ($res = $this->checkPetugas()) {
            return $res;
        }
        if ($res = $this->checkCrudPermission('update', '/petugas/pengaduan')) {
            return $res;
        }

        $rules = [
            'status'          => 'required|in_list[Menunggu,Diproses,Selesai]',
            'tanggapan_admin' => 'required|min_length[5]|max_length[2000]',
        ];
        if (!$this->validate($rules)) {
            return redirect()->to('/petugas/pengaduan')->with('error', implode(' ', $this->validator->getErrors()));
        }

        /** @var BaseConnection $db */
        $db     = Database::connect();
        $idInt  = (int) $id;
        $aduan  = $db->table('pengaduan')->where('id', $idInt)->get()->getRowArray();
        $status = trim((string) $this->request->getPost('status'));
        $balas  = trim((string) $this->request->getPost('tanggapan_admin'));

        $payload = [
            'status'          => $status,
            'tanggapan_admin' => $balas,
        ];
        if ($db->fieldExists('updated_at', 'pengaduan')) {
            $payload['updated_at'] = date('Y-m-d H:i:s');
        }

        $db->table('pengaduan')->where('id', $idInt)->update($payload);

        Services::petugasOperational()->recordActivity(
            'Tanggapi Pengaduan',
            'Membalas pengaduan peserta #' . $idInt . ' dengan status: ' . $status,
            (string) $this->request->getIPAddress(),
            $aduan['nik'] ?? null
        );

        $mailNote = '';
        if (!empty($aduan['nik']) && $balas !== '') {
            try {
                $emailSent = Services::notification()->notifyComplaintReply(
                    (string) $aduan['nik'],
                    (string) ($aduan['kategori'] ?? 'Umum'),
                    $status,
                    $balas
                );
                if ($emailSent) {
                    $mailNote = ' Email tanggapan resmi telah dikirim ke peserta.';
                }
            } catch (\Throwable $e) {
                log_message('warning', 'Gagal kirim email balasan pengaduan petugas: ' . $e->getMessage());
            }
        }

        return redirect()->to('/petugas/pengaduan')->with('success', 'Tanggapan pengaduan peserta berhasil disimpan!' . $mailNote);
    }

    public function exportReport()
    {
        if ($res = $this->checkPetugas()) {
            return $res;
        }
        if ($res = $this->checkCrudPermission('read', '/petugas/dashboard')) {
            return $res;
        }

        $service   = Services::petugasOperational();
        $reqCabang = (string) ($this->request->getGet('cabang') ?: 'SEMUA');
        $branchCtx = $service->resolveOfficerBranchContext($reqCabang);
        $opData    = $service->collectOperationalData($branchCtx);
        $officer   = $service->getLoggedOfficer();

        $jenis    = strtolower(trim((string) ($this->request->getGet('jenis') ?: 'rekap')));
        $format   = strtolower(trim((string) ($this->request->getGet('format') ?: 'print')));
        $status   = trim((string) ($this->request->getGet('status') ?: 'Semua'));
        $keyword  = trim((string) $this->request->getGet('q'));
        $searchBy = strtolower(trim((string) ($this->request->getGet('by') ?: 'all')));
        $dateFrom = trim((string) $this->request->getGet('dari'));
        $dateTo   = trim((string) $this->request->getGet('sampai'));

        $report = $service->buildReportDataset(
            $opData,
            $branchCtx,
            $jenis,
            $status,
            $keyword,
            $searchBy,
            $dateFrom,
            $dateTo
        );

        $activeCab   = $branchCtx['active_cabang_info'] ?? null;
        $cabangLabel = $activeCab ? (string) $activeCab['nama_cabang'] : 'Nasional (Semua Cabang)';
        $kanwilLabel = $activeCab ? (string) ($activeCab['kanwil'] ?? 'Kantor Cabang BPJS Kesehatan') : 'Kantor Pusat BPJS Kesehatan';

        $periodeText = 'Seluruh Periode';
        if ($dateFrom !== '' && $dateTo !== '') {
            $periodeText = date('d M Y', strtotime($dateFrom)) . ' s.d. ' . date('d M Y', strtotime($dateTo));
        } elseif ($dateFrom !== '') {
            $periodeText = 'Mulai ' . date('d M Y', strtotime($dateFrom));
        } elseif ($dateTo !== '') {
            $periodeText = 'Sampai ' . date('d M Y', strtotime($dateTo));
        }

        $service->recordActivity(
            'Ekspor Laporan (' . strtoupper($format) . ')',
            'Membuat laporan ' . strtoupper($report['jenis']) . ' cabang ' . $cabangLabel . ' (' . $report['total_count'] . ' data)',
            (string) $this->request->getIPAddress()
        );

        if ($format === 'excel') {
            return $this->renderExcelReport($report, $cabangLabel, $kanwilLabel, $periodeText, (string) ($officer['nama_lengkap'] ?? 'Petugas'));
        }

        if ($format === 'csv') {
            return $this->renderCsvReport($report, (string) ($branchCtx['selected_cabang'] ?? 'SEMUA'));
        }

        $baseParams = array_filter([
            'cabang' => $branchCtx['selected_cabang'] !== 'SEMUA' ? $branchCtx['selected_cabang'] : null,
            'jenis'  => $report['jenis'],
            'status' => $status !== 'Semua' ? $status : null,
            'q'      => $keyword !== '' ? $keyword : null,
            'by'     => $searchBy !== 'all' ? $searchBy : null,
            'dari'   => $dateFrom !== '' ? $dateFrom : null,
            'sampai' => $dateTo !== '' ? $dateTo : null,
        ]);

        return view('petugas/report_print', [
            'report'        => $report,
            'cabang_label'  => $cabangLabel,
            'kanwil_label'  => $kanwilLabel,
            'periode_text'  => $periodeText,
            'status_filter' => $status,
            'keyword'       => $keyword,
            'officer_name'  => (string) ($officer['nama_lengkap'] ?? 'Petugas Administrasi'),
            'printed_at'    => date('d M Y H:i') . ' WIT',
            'excel_url'     => base_url('petugas/export?' . http_build_query(array_merge($baseParams, ['format' => 'excel']))),
            'csv_url'       => base_url('petugas/export?' . http_build_query(array_merge($baseParams, ['format' => 'csv']))),
            'back_url'      => base_url('petugas/' . ($report['jenis'] === 'rekap' ? 'dashboard' : $report['jenis'])),
        ]);
    }

    protected function renderExcelReport(
        array $report,
        string $cabangLabel,
        string $kanwilLabel,
        string $periodeText,
        string $officerName
    ) {
        $filename = 'Laporan_' . strtoupper($report['jenis']) . '_BPJS_' . date('Ymd_His') . '.xls';
        $columns  = $report['columns'] ?? [];
        $rows     = $report['rows'] ?? [];
        $colSpan  = max(1, count($columns));

        $html  = '<html xmlns:x="urn:schemas-microsoft-com:office:excel"><head><meta charset="UTF-8">';
        $html .= '<style>table{border-collapse:collapse;font-family:Calibri,Arial,sans-serif;font-size:11pt;}';
        $html .= 'th{background:#16467e;color:#ffffff;font-weight:bold;border:1px solid #16467e;padding:6px 8px;}';
        $html .= 'td{border:1px solid #cbd5e1;padding:5px 8px;vertical-align:top;}';
        $html .= '.id-text{mso-number-format:"\@";} .num-rp{mso-number-format:"\"Rp \"#,##0";text-align:right;}</style></head><body>';
        $html .= '<table>';
        $html .= '<tr><td colspan="' . $colSpan . '" style="font-size:14pt;font-weight:bold;color:#16467e;border:none;">' . esc((string) $report['title']) . '</td></tr>';
        $html .= '<tr><td colspan="' . $colSpan . '" style="border:none;">BPJS Kesehatan — ' . esc($cabangLabel) . ' (' . esc($kanwilLabel) . ')</td></tr>';
        $html .= '<tr><td colspan="' . $colSpan . '" style="border:none;">No. Dokumen: ' . esc((string) $report['doc_code']) . ' | Periode: ' . esc($periodeText) . ' | Petugas: ' . esc($officerName) . ' | Dicetak: ' . date('d/m/Y H:i') . '</td></tr>';
        $html .= '<tr><td colspan="' . $colSpan . '" style="border:none;"></td></tr>';

        $html .= '<thead><tr>';
        foreach ($columns as $col) {
            $html .= '<th>' . esc((string) $col['label']) . '</th>';
        }
        $html .= '</tr></thead><tbody>';

        foreach ($rows as $row) {
            $html .= '<tr>';
            foreach ($row as $cIdx => $val) {
                $type = (string) ($columns[$cIdx]['type'] ?? 'text');
                if ($type === 'id') {
                    $html .= '<td class="id-text">' . esc((string) $val) . '</td>';
                } elseif ($type === 'currency') {
                    $html .= '<td class="num-rp">' . (int) $val . '</td>';
                } else {
                    $html .= '<td>' . esc((string) $val) . '</td>';
                }
            }
            $html .= '</tr>';
        }

        if (!empty($report['totals_row'])) {
            $html .= '<tr>';
            foreach ($report['totals_row'] as $tVal) {
                $html .= '<td style="background:#eaf1fb;font-weight:bold;">' . esc((string) $tVal) . '</td>';
            }
            $html .= '</tr>';
        }

        $html .= '</tbody></table></body></html>';

        return $this->response
            ->setHeader('Content-Type', 'application/vnd.ms-excel; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody("\xEF\xBB\xBF" . $html);
    }

    protected function renderCsvReport(array $report, string $cabangCode)
    {
        $filename = 'Laporan_' . strtoupper($report['jenis']) . '_' . $cabangCode . '_' . date('Ymd_His') . '.csv';
        $columns  = $report['columns'] ?? [];
        $rows     = $report['rows'] ?? [];

        $sanitize = static function (string $val, string $type): string {
            if ($type === 'id' && $val !== '' && $val !== '-') {
                $clean = str_replace('"', '', $val);
                return '="' . $clean . '"';
            }
            if ($val !== '' && in_array($val[0], ['=', '+', '-', '@'], true)) {
                return "'" . $val;
            }
            return $val;
        };

        $fh = fopen('php://temp', 'r+');
        fwrite($fh, "\xEF\xBB\xBF");

        $headers = array_map(static fn (array $c): string => (string) $c['label'], $columns);
        fputcsv($fh, $headers, ';');

        foreach ($rows as $row) {
            $line = [];
            foreach ($row as $cIdx => $val) {
                $type   = (string) ($columns[$cIdx]['type'] ?? 'text');
                $line[] = $sanitize((string) $val, $type);
            }
            fputcsv($fh, $line, ';');
        }

        rewind($fh);
        $csvContent = (string) stream_get_contents($fh);
        fclose($fh);

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($csvContent);
    }
}