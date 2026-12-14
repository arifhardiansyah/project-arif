<?php

namespace App\Controllers;

use App\Models\SettingModel;
use App\Models\UserModel;
use CodeIgniter\Database\BaseConnection;
use Config\Database;
use Config\Services;

class Admin extends BaseController
{
    protected function jsonFeedback(bool $ok, string $message, array $extra = [], int $statusCode = 200)
    {
        return $this->response->setStatusCode($statusCode)->setJSON(array_merge([
            'ok'         => $ok,
            'status'     => $ok ? 'success' : 'error',
            'message'    => $message,
            'csrf_token' => csrf_token(),
            'csrf_hash'  => csrf_hash(),
        ], $extra));
    }

    protected function checkAdmin()
    {
        $session = session();
        if (!$session->get('isLoggedIn') || strtolower((string) $session->get('role')) !== 'admin') {
            if ($this->request->isAJAX()) {
                return $this->jsonFeedback(false, 'Akses ditolak. Khusus Administrator.', [], 401);
            }
            return redirect()->to('/login')->with('error', 'Akses ditolak. Khusus Administrator.');
        }
        return null;
    }

    public function index()
    {
        if ($res = $this->checkAdmin()) {
            return $res;
        }

        /** @var BaseConnection $db */
        $db           = Database::connect();
        $settingModel = new SettingModel();
        $settings     = $settingModel->getSettingsArray();

        $hasCabangTable     = $db->tableExists('kantor_cabang');
        $hasPendaftarTable  = $db->tableExists('pendaftar');
        $hasPendaftarCabang = $hasPendaftarTable && $db->fieldExists('kode_cabang', 'pendaftar');
        $hasUserCabang      = $db->fieldExists('kode_cabang', 'users');
        $hasCreatedAtUsers  = $db->fieldExists('created_at', 'users');
        $hasLogTable        = $db->tableExists('log_aktivitas_petugas');

        $cabangList = $hasCabangTable
            ? $db->table('kantor_cabang')->orderBy('nama_cabang', 'ASC')->get()->getResultArray()
            : [];

        $cabangMap = [];
        foreach ($cabangList as $cb) {
            $kode             = strtoupper(trim((string) ($cb['kode_cabang'] ?? '')));
            $cabangMap[$kode] = $cb;
        }

        $reqCabang      = strtoupper(trim((string) ($this->request->getGet('cabang') ?: 'SEMUA')));
        $selectedCabang = ($reqCabang !== 'SEMUA' && isset($cabangMap[$reqCabang])) ? $reqCabang : 'SEMUA';
        $activeCabang   = $selectedCabang !== 'SEMUA' ? $cabangMap[$selectedCabang] : null;
        $isNasional     = ($selectedCabang === 'SEMUA');

        $allUsers  = $db->table('users')->orderBy('id', 'DESC')->get()->getResultArray();
        $userByNik = [];
        foreach ($allUsers as $u) {
            $uNik = trim((string) ($u['nik'] ?? ''));
            if ($uNik !== '') {
                $userByNik[$uNik] = $u;
            }
        }

        $pendaftarRows = $hasPendaftarTable
            ? $db->table('pendaftar')->orderBy('tgl_daftar', 'DESC')->get()->getResultArray()
            : [];

        $pendaftarByCabang = [];
        foreach ($pendaftarRows as $pr) {
            $kdCb = $hasPendaftarCabang ? strtoupper(trim((string) ($pr['kode_cabang'] ?? ''))) : '';
            if ($kdCb !== '') {
                $pendaftarByCabang[$kdCb][] = $pr;
            }
        }

        $cabangRekap = [];
        foreach ($cabangList as $cb) {
            $kode     = strtoupper(trim((string) ($cb['kode_cabang'] ?? '')));
            $pList    = $pendaftarByCabang[$kode] ?? [];
            $jmlAktif = 0;

            foreach ($pList as $pr) {
                $nikKey = trim((string) ($pr['nik_pendaftar'] ?? ''));
                if ($nikKey !== '' && !empty($userByNik[$nikKey]) && (int) ($userByNik[$nikKey]['is_jkn_registered'] ?? 0) === 1) {
                    $jmlAktif++;
                }
            }

            $jmlPetugas = 0;
            if ($hasUserCabang) {
                foreach ($allUsers as $u) {
                    if (
                        strtolower(trim((string) ($u['role'] ?? ''))) === 'petugas'
                        && strtoupper(trim((string) ($u['kode_cabang'] ?? ''))) === $kode
                    ) {
                        $jmlPetugas++;
                    }
                }
            }

            $jmlLog = $hasLogTable
                ? (int) $db->table('log_aktivitas_petugas')->where('kode_cabang', $kode)->countAllResults()
                : 0;

            $cabangRekap[] = [
                'kode_cabang'   => $kode,
                'nama_cabang'   => (string) ($cb['nama_cabang'] ?? $kode),
                'kanwil'        => (string) ($cb['kanwil'] ?? '-'),
                'jml_petugas'   => $jmlPetugas,
                'jml_pendaftar' => count($pList),
                'jml_aktif'     => $jmlAktif,
                'jml_log'       => $jmlLog,
            ];
        }

        if ($isNasional) {
            $totalUsers   = count($allUsers);
            $totalPeserta = count(array_filter($allUsers, static fn (array $u): bool => strtolower((string) ($u['role'] ?? '')) === 'user' && (int) ($u['is_jkn_registered'] ?? 0) === 1));
            $totalPetugas = count(array_filter($allUsers, static fn (array $u): bool => strtolower((string) ($u['role'] ?? '')) === 'petugas'));
            $recentUsers  = array_slice($allUsers, 0, 6);
        } else {
            $cabPendaftar = $pendaftarByCabang[$selectedCabang] ?? [];
            $cabNikSet    = [];
            $totalPeserta = 0;
            foreach ($cabPendaftar as $pr) {
                $nk = trim((string) ($pr['nik_pendaftar'] ?? ''));
                if ($nk !== '') {
                    $cabNikSet[$nk] = true;
                    if (!empty($userByNik[$nk]) && (int) ($userByNik[$nk]['is_jkn_registered'] ?? 0) === 1) {
                        $totalPeserta++;
                    }
                }
            }

            $totalUsers   = count($cabPendaftar);
            $totalPetugas = $hasUserCabang
                ? count(array_filter($allUsers, static fn (array $u): bool => strtolower((string) ($u['role'] ?? '')) === 'petugas' && strtoupper(trim((string) ($u['kode_cabang'] ?? ''))) === $selectedCabang))
                : 0;

            $scopedUsers = array_values(array_filter($allUsers, static function (array $u) use ($cabNikSet, $hasUserCabang, $selectedCabang): bool {
                $nk = trim((string) ($u['nik'] ?? ''));
                if ($nk !== '' && isset($cabNikSet[$nk])) {
                    return true;
                }
                if ($hasUserCabang && strtoupper(trim((string) ($u['kode_cabang'] ?? ''))) === $selectedCabang) {
                    return true;
                }
                return false;
            }));
            $recentUsers = array_slice($scopedUsers, 0, 6);
        }

        $todayYmd   = date('Y-m-d');
        $logHariIni = 0;
        $recentLogs = [];

        if ($hasLogTable) {
            $logTodayBuilder = $db->table('log_aktivitas_petugas')
                ->where('created_at >=', $todayYmd . ' 00:00:00')
                ->where('created_at <=', $todayYmd . ' 23:59:59');
            if (!$isNasional) {
                $logTodayBuilder->where('kode_cabang', $selectedCabang);
            }
            $logHariIni = (int) $logTodayBuilder->countAllResults();

            $recentLogBuilder = $db->table('log_aktivitas_petugas');
            if (!$isNasional) {
                $recentLogBuilder->where('kode_cabang', $selectedCabang);
            }
            $recentLogs = $recentLogBuilder->orderBy('id', 'DESC')->limit(6)->get()->getResultArray();
        }

        $chartData       = [];
        $chartCategories = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-{$i} days"));
            if ($isNasional) {
                $count = $hasCreatedAtUsers
                    ? (int) $db->table('users')->like('created_at', $date, 'after')->countAllResults()
                    : 0;
            } else {
                $count = ($hasPendaftarTable && $hasPendaftarCabang)
                    ? (int) $db->table('pendaftar')
                        ->where('kode_cabang', $selectedCabang)
                        ->like('tgl_daftar', $date, 'after')
                        ->countAllResults()
                    : 0;
            }

            $chartData[]       = $count;
            $chartCategories[] = date('d M', strtotime($date));
        }

        $totalFaskes    = $db->tableExists('faskes') ? $db->table('faskes')->countAllResults() : 0;
        $totalBerita    = $db->tableExists('berita') ? $db->table('berita')->countAllResults() : 0;
        $totalRegulasi  = $db->tableExists('regulasi') ? $db->table('regulasi')->countAllResults() : 0;
        $totalFaq       = $db->tableExists('faq') ? $db->table('faq')->countAllResults() : 0;
        $totalPengaduan = $db->tableExists('pengaduan')
            ? $db->table('pengaduan')->where('status !=', 'Selesai')->countAllResults()
            : 0;

        return view('admin/dashboard', [
            'title'             => 'Dashboard Admin',
            'cabang_list'       => $cabangList,
            'selected_cabang'   => $selectedCabang,
            'active_cabang'     => $activeCabang,
            'cabang_rekap'      => $cabangRekap,
            'total_users'       => $totalUsers,
            'total_peserta'     => $totalPeserta,
            'total_petugas'     => $totalPetugas,
            'log_hari_ini'      => $logHariIni,
            'total_pendaftar'   => count($pendaftarRows),
            'total_faskes'      => $totalFaskes,
            'total_berita'      => $totalBerita,
            'total_regulasi'    => $totalRegulasi,
            'total_faq'         => $totalFaq,
            'total_pengaduan'   => $totalPengaduan,
            'recent_users'      => $recentUsers,
            'has_log_table'     => $hasLogTable,
            'recent_logs'       => $recentLogs,
            'settings'          => $settings,
            'chart_data'        => json_encode($chartData),
            'chart_categories'  => json_encode($chartCategories),
        ]);
    }

    public function profil()
    {
        if ($res = $this->checkAdmin()) {
            return $res;
        }

        $session   = session();
        $userId    = (int) $session->get('id');
        $userModel = new UserModel();
        $adminUser = $userModel->find($userId);

        if (!$adminUser) {
            return redirect()->to('/logout');
        }

        $session->set('foto_profil', (string) ($adminUser['foto_profil'] ?? ''));

        /** @var BaseConnection $db */
        $db            = Database::connect();
        $hasAuditTable = $db->tableExists('audit_logs');
        $myAudits      = [];

        if ($hasAuditTable) {
            $builder = $db->table('audit_logs');
            if ($db->fieldExists('actor_id', 'audit_logs')) {
                $builder->where('actor_id', $userId);
            }
            $myAudits = $builder->orderBy('id', 'DESC')->limit(15)->get()->getResultArray();
        }

        return view('admin/profil', [
            'title'           => 'Profil Administrator',
            'admin_user'      => $adminUser,
            'has_audit_table' => $hasAuditTable,
            'my_audits'       => $myAudits,
        ]);
    }

    public function updateProfil()
    {
        if ($res = $this->checkAdmin()) {
            return $res;
        }

        $session   = session();
        $userId    = (int) $session->get('id');
        $userModel = new UserModel();
        $existing  = $userModel->find($userId);

        if (!$existing) {
            return redirect()->to('/logout');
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
            $this->recordAdminAudit('UPDATE_PROFIL_ADMIN', 'users', $userId, 'Menghapus foto profil Administrator.');

            return redirect()->to('/admin/profil')->with('success', 'Foto profil berhasil dihapus.');
        }

        // 2. Aksi Khusus Ubah Kata Sandi
        if ($formSection === 'password') {
            $oldPass  = (string) $this->request->getPost('password_lama');
            $newPass  = (string) $this->request->getPost('password_baru');
            $confPass = (string) $this->request->getPost('konfirmasi_password');

            if ($oldPass === '' || !password_verify($oldPass, (string) ($existing['password'] ?? ''))) {
                return redirect()->to('/admin/profil')->with('error', 'Kata sandi lama tidak sesuai.');
            }
            if (strlen($newPass) < 6) {
                return redirect()->to('/admin/profil')->with('error', 'Kata sandi baru minimal 6 karakter.');
            }
            if ($newPass !== $confPass) {
                return redirect()->to('/admin/profil')->with('error', 'Konfirmasi kata sandi baru tidak cocok.');
            }
            if (password_verify($newPass, (string) ($existing['password'] ?? ''))) {
                return redirect()->to('/admin/profil')->with('error', 'Kata sandi baru tidak boleh sama dengan kata sandi lama.');
            }

            $userModel->update($userId, [
                'password' => password_hash($newPass, PASSWORD_DEFAULT),
            ]);

            $this->recordAdminAudit('UPDATE_PASSWORD_ADMIN', 'users', $userId, 'Memperbarui kata sandi akun Administrator.');

            try {
                Services::notification()->notifyPasswordChanged(
                    $userId,
                    (string) ($existing['nik'] ?? ''),
                    (string) ($existing['nama_lengkap'] ?? 'Administrator'),
                    (string) ($existing['email'] ?? ''),
                    'admin',
                    'profil'
                );
            } catch (\Throwable $e) {
                log_message('warning', 'Gagal kirim email ubah sandi profil admin: ' . $e->getMessage());
            }

            return redirect()->to('/admin/profil')->with('success', 'Kata sandi baru berhasil dibuat.');
        }

        // 3. Aksi Perbarui Data Profil & Foto
        $rules = [
            'nama_lengkap' => 'required|min_length[3]|max_length[120]',
            'email'        => "required|valid_email|is_unique[users.email,id,{$userId}]",
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('/admin/profil')->with('error', implode(' ', $this->validator->getErrors()));
        }

        $updateData = [
            'nama_lengkap' => trim((string) $this->request->getPost('nama_lengkap')),
            'email'        => strtolower(trim((string) $this->request->getPost('email'))),
        ];

        $fotoFile = $this->request->getFile('foto_profil');
        if ($fotoFile && $fotoFile->getError() !== UPLOAD_ERR_NO_FILE) {
            $fotoRules = [
                'foto_profil' => 'uploaded[foto_profil]|is_image[foto_profil]|mime_in[foto_profil,image/jpg,image/jpeg,image/png,image/webp]|max_size[foto_profil,2048]',
            ];
            if (!$this->validate($fotoRules)) {
                return redirect()->to('/admin/profil')->with('error', 'Foto profil harus berupa JPG/PNG/WEBP maksimal 2 MB.');
            }
            if ($fotoFile->isValid() && !$fotoFile->hasMoved()) {
                if (!is_dir($dir)) {
                    mkdir($dir, 0755, true);
                }
                $newName = 'adm_' . $userId . '_' . $fotoFile->getRandomName();
                $fotoFile->move($dir, $newName);

                $oldFoto = basename((string) ($existing['foto_profil'] ?? ''));
                if ($oldFoto !== '' && $oldFoto !== $newName && is_file($dir . DIRECTORY_SEPARATOR . $oldFoto)) {
                    @unlink($dir . DIRECTORY_SEPARATOR . $oldFoto);
                }
                $updateData['foto_profil'] = $newName;
            }
        }

        $userModel->update($userId, $updateData);

        $session->set([
            'nama_lengkap' => $updateData['nama_lengkap'],
            'email'        => $updateData['email'],
            'foto_profil'  => $updateData['foto_profil'] ?? ($existing['foto_profil'] ?? ''),
        ]);

        $this->recordAdminAudit(
            'UPDATE_PROFIL_ADMIN',
            'users',
            $userId,
            'Memperbarui profil Administrator (' . $updateData['nama_lengkap'] . ' / ' . $updateData['email'] . ')'
        );

        return redirect()->to('/admin/profil')->with('success', 'Profil Administrator berhasil diperbarui.');
    }

    public function statistik()
    {
        if ($res = $this->checkAdmin()) {
            return $res;
        }

        $settingModel = new SettingModel();
        $settings     = $settingModel->getSettingsArray();

        $parseList = static function (string $raw, array $defaults): array {
            if (trim($raw) === '') {
                return $defaults;
            }
            $parts = array_map(static fn ($v) => (float) str_replace(',', '.', trim($v)), explode(',', $raw));
            return count($parts) === count($defaults) ? $parts : $defaults;
        };

        return view('admin/statistik', [
            'title'                => 'Statistik Data JKN',
            'sumber_tanggal'       => (string) ($settings['stat_sumber_tanggal'] ?? '31 Agustus 2026'),
            'peserta_total'        => (string) ($settings['stat_peserta_total'] ?? '284.514.113'),
            'peserta_vals'         => $parseList((string) ($settings['stat_peserta_data'] ?? ''), [40.9, 7.5, 11.6, 16.0, 21.6, 1.2, 0.5, 0.7]),
            'fktp_total'           => (string) ($settings['stat_fktp_total'] ?? '23.812'),
            'fktp_vals'            => $parseList((string) ($settings['stat_fktp_data'] ?? ''), [18.2, 2.5, 29.0, 3.1, 5.0, 42.1, 0.1]),
            'rujukan_rs_total'     => (string) ($settings['stat_rujukan_rs_total'] ?? '3.222'),
            'rujukan_apotek_total' => (string) ($settings['stat_rujukan_apotek_total'] ?? '6.631'),
            'rujukan_vals'         => $parseList((string) ($settings['stat_rujukan_data'] ?? ''), [1.2, 0.8, 0.5, 21.4, 8.9, 54.2, 13.0]),
        ]);
    }

    public function updateStatistik()
    {
        if ($res = $this->checkAdmin()) {
            return $res;
        }
        if ($res = $this->checkCrudPermission('update', '/admin/statistik')) {
            return $res;
        }

        $settingModel = new SettingModel();

        $sumberTanggal = trim((string) $this->request->getPost('stat_sumber_tanggal'));
        $pesertaTotal  = trim((string) $this->request->getPost('stat_peserta_total'));
        $fktpTotal     = trim((string) $this->request->getPost('stat_fktp_total'));
        $rsTotal       = trim((string) $this->request->getPost('stat_rujukan_rs_total'));
        $apotekTotal   = trim((string) $this->request->getPost('stat_rujukan_apotek_total'));

        $formatPct = static function ($arr): string {
            if (!is_array($arr)) {
                return '';
            }
            $nums = array_map(static fn ($v) => (string) round((float) $v, 1), $arr);
            return implode(',', $nums);
        };

        $settingModel->setSetting('stat_sumber_tanggal', $sumberTanggal !== '' ? $sumberTanggal : '31 Agustus 2026');
        $settingModel->setSetting('stat_peserta_total', $pesertaTotal !== '' ? $pesertaTotal : '284.514.113');
        $settingModel->setSetting('stat_fktp_total', $fktpTotal !== '' ? $fktpTotal : '23.812');
        $settingModel->setSetting('stat_rujukan_rs_total', $rsTotal !== '' ? $rsTotal : '3.222');
        $settingModel->setSetting('stat_rujukan_apotek_total', $apotekTotal !== '' ? $apotekTotal : '6.631');

        $pesertaCsv = $formatPct($this->request->getPost('peserta_pct'));
        $fktpCsv    = $formatPct($this->request->getPost('fktp_pct'));
        $rujukanCsv = $formatPct($this->request->getPost('rujukan_pct'));

        if ($pesertaCsv !== '') {
            $settingModel->setSetting('stat_peserta_data', $pesertaCsv);
        }
        if ($fktpCsv !== '') {
            $settingModel->setSetting('stat_fktp_data', $fktpCsv);
        }
        if ($rujukanCsv !== '') {
            $settingModel->setSetting('stat_rujukan_data', $rujukanCsv);
        }

        $this->recordAdminAudit(
            'UPDATE_STATISTIK',
            'site_settings',
            'statistik_jkn',
            'Memperbarui Statistik Data JKN (Sumber s.d. ' . ($sumberTanggal ?: '-') . ', Total Peserta: ' . ($pesertaTotal ?: '-') . ')'
        );

        return redirect()->to('/admin/statistik')->with('success', 'Data Statistik JKN berhasil disimpan dan diterbitkan!');
    }

    public function aktivitas()
    {
        if ($res = $this->checkAdmin()) {
            return $res;
        }

        /** @var BaseConnection $db */
        $db           = Database::connect();
        $hasLogTable  = $db->tableExists('log_aktivitas_petugas');
        $keyword      = trim((string) $this->request->getGet('q'));
        $petugasId    = trim((string) $this->request->getGet('petugas'));
        $cabangFilter = strtoupper(trim((string) ($this->request->getGet('cabang') ?: 'SEMUA')));
        $tanggal      = trim((string) $this->request->getGet('tanggal'));
        $periode      = strtoupper(trim((string) ($this->request->getGet('periode') ?: 'SEMUA')));
        $page         = (int) ($this->request->getGet('page') ?: 1);
        $perPage      = 30;

        if ($tanggal !== '') {
            $periode = 'SEMUA';
        }

        $logs        = [];
        $groupedLogs = [];
        $totalItems  = 0;
        $totalPages  = 1;
        $offset      = 0;

        if ($hasLogTable) {
            $builder      = $db->table('log_aktivitas_petugas');
            $hasCreatedAt = $db->fieldExists('created_at', 'log_aktivitas_petugas');

            if ($petugasId !== '' && ctype_digit($petugasId)) {
                $builder->where('user_id', (int) $petugasId);
            }

            if ($cabangFilter === 'NASIONAL') {
                $builder->groupStart()
                    ->where('kode_cabang', 'NASIONAL')
                    ->orWhere('kode_cabang', '')
                    ->orWhere('kode_cabang IS NULL', null, false)
                    ->groupEnd();
            } elseif ($cabangFilter !== '' && $cabangFilter !== 'SEMUA') {
                $builder->where('kode_cabang', $cabangFilter);
            }

            if ($hasCreatedAt) {
                if ($tanggal !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
                    $builder->where('created_at >=', $tanggal . ' 00:00:00')
                        ->where('created_at <=', $tanggal . ' 23:59:59');
                } elseif ($periode === 'HARI_INI') {
                    $today = date('Y-m-d');
                    $builder->where('created_at >=', $today . ' 00:00:00')
                        ->where('created_at <=', $today . ' 23:59:59');
                } elseif ($periode === 'KEMARIN') {
                    $yesterday = date('Y-m-d', strtotime('-1 day'));
                    $builder->where('created_at >=', $yesterday . ' 00:00:00')
                        ->where('created_at <=', $yesterday . ' 23:59:59');
                } elseif ($periode === '7_HARI') {
                    $builder->where('created_at >=', date('Y-m-d', strtotime('-6 days')) . ' 00:00:00');
                } elseif ($periode === '30_HARI') {
                    $builder->where('created_at >=', date('Y-m-d', strtotime('-29 days')) . ' 00:00:00');
                }
            }

            if ($keyword !== '') {
                $builder->groupStart()
                    ->like('nama_petugas', $keyword)
                    ->orLike('email_petugas', $keyword)
                    ->orLike('aktivitas', $keyword)
                    ->orLike('target_nik', $keyword)
                    ->orLike('detail', $keyword)
                    ->groupEnd();
            }

            $totalItems = (int) $builder->countAllResults(false);
            $totalPages = max(1, (int) ceil($totalItems / $perPage));
            $page       = min(max(1, $page), $totalPages);
            $offset     = ($page - 1) * $perPage;

            if ($hasCreatedAt) {
                $builder->orderBy('created_at', 'DESC');
            }

            $logs = $builder
                ->orderBy('id', 'DESC')
                ->limit($perPage, $offset)
                ->get()
                ->getResultArray();

            foreach ($logs as $row) {
                $dayKey = !empty($row['created_at'])
                    ? date('Y-m-d', strtotime((string) $row['created_at']))
                    : 'Tanpa Tanggal';
                $groupedLogs[$dayKey][] = $row;
            }
        }

        $petugasList = $db->table('users')
            ->whereIn('role', ['petugas', 'admin'])
            ->orderBy('nama_lengkap', 'ASC')
            ->get()
            ->getResultArray();

        $cabangList = $db->tableExists('kantor_cabang')
            ? $db->table('kantor_cabang')->orderBy('nama_cabang', 'ASC')->get()->getResultArray()
            : [];

        return view('admin/aktivitas', [
            'title'            => 'Log Aktivitas Petugas',
            'has_log_table'    => $hasLogTable,
            'logs'             => $logs,
            'grouped_logs'     => $groupedLogs,
            'petugas_list'     => $petugasList,
            'cabang_list'      => $cabangList,
            'keyword'          => $keyword,
            'selected_petugas' => $petugasId,
            'selected_cabang'  => $cabangFilter,
            'tanggal'          => $tanggal,
            'periode'          => $periode,
            'pagination'       => [
                'current_page' => $page,
                'per_page'     => $perPage,
                'total_items'  => $totalItems,
                'total_pages'  => $totalPages,
                'from'         => $totalItems > 0 ? ($offset + 1) : 0,
                'to'           => $totalItems > 0 ? ($offset + count($logs)) : 0,
            ],
        ]);
    }

    public function updateSettings()
    {
        if ($res = $this->checkAdmin()) {
            return $res;
        }

        $settingModel = new SettingModel();
        $maintActive  = (bool) $this->request->getPost('maintenance_mode');

        $settingModel->setSetting('show_home_chart', $this->request->getPost('show_home_chart') ? '1' : '0');
        $settingModel->setSetting('show_home_announcement', $this->request->getPost('show_home_announcement') ? '1' : '0');
        $settingModel->setSetting('maintenance_mode', $maintActive ? '1' : '0');

        if ($this->request->getPost('announcement_text') !== null) {
            $settingModel->setSetting('announcement_text', trim((string) $this->request->getPost('announcement_text')));
        }

        $maintStatus = $maintActive ? 'AKTIF' : 'NONAKTIF';
        $this->recordAdminAudit(
            $maintActive ? 'MAINTENANCE_ON' : 'UPDATE_SETTINGS',
            'site_settings',
            'home',
            'Memperbarui pengaturan portal (Maintenance Mode: ' . $maintStatus . ')'
        );

        if ($this->request->isAJAX()) {
            return $this->jsonFeedback(true, 'Pengaturan halaman Home berhasil disimpan.');
        }

        return redirect()->to('/admin/dashboard')->with('success', 'Pengaturan halaman Home berhasil diperbarui!');
    }

    public function roles()
    {
        if ($res = $this->checkAdmin()) {
            return $res;
        }
        if ($res = $this->checkCrudPermission('read', '/admin/dashboard')) {
            return $res;
        }

        /** @var BaseConnection $db */
        $db = Database::connect();

        $selectedCabang = strtoupper(trim((string) ($this->request->getGet('cabang') ?: 'SEMUA')));
        $selectedRole   = strtolower(trim((string) ($this->request->getGet('role') ?: 'semua')));
        $keyword        = trim((string) $this->request->getGet('q'));

        $hasCabangTable     = $db->tableExists('kantor_cabang');
        $hasPendaftarTable  = $db->tableExists('pendaftar');
        $hasPendaftarCabang = $hasPendaftarTable && $db->fieldExists('kode_cabang', 'pendaftar');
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

        $pendaftarCabangMap = [];
        if ($hasPendaftarCabang && $pendaftarNikCol !== '') {
            $pRows = $db->table('pendaftar')
                ->select($pendaftarNikCol . ', kode_cabang')
                ->get()
                ->getResultArray();

            foreach ($pRows as $pr) {
                $nikKey = trim((string) ($pr[$pendaftarNikCol] ?? ''));
                $kdCb   = strtoupper(trim((string) ($pr['kode_cabang'] ?? '')));
                if ($nikKey !== '' && $kdCb !== '') {
                    $pendaftarCabangMap[$nikKey] = $kdCb;
                }
            }
        }

        $builder = $db->table('users');

        if ($keyword !== '') {
            $builder->groupStart()
                ->like('nama_lengkap', $keyword)
                ->orLike('email', $keyword)
                ->orLike('nik', $keyword)
                ->groupEnd();
        }

        $rawUsers = $builder->orderBy('id', 'DESC')->get()->getResultArray();
        $users    = [];

        foreach ($rawUsers as $u) {
            $uRole = strtolower(trim((string) ($u['role'] ?? 'user')));

            if ($selectedRole !== '' && $selectedRole !== 'semua' && $uRole !== $selectedRole) {
                continue;
            }

            $uNik    = trim((string) ($u['nik'] ?? ''));
            $uCabang = $hasUserCabang ? strtoupper(trim((string) ($u['kode_cabang'] ?? ''))) : '';
            $pCabang = $pendaftarCabangMap[$uNik] ?? '';
            $effCab  = $uCabang !== '' ? $uCabang : $pCabang;

            if ($selectedCabang === 'NASIONAL') {
                if ($effCab !== '') {
                    continue;
                }
            } elseif ($selectedCabang !== 'SEMUA') {
                if ($effCab !== $selectedCabang) {
                    continue;
                }
            }

            $u['effective_cabang'] = $effCab;
            $u['nama_cabang']      = $effCab !== ''
                ? ($cabangMap[$effCab] ?? $effCab)
                : ($uRole === 'admin' ? 'Kantor Pusat' : ($uRole === 'petugas' ? 'Nasional (Semua Cabang)' : 'Belum pilih cabang'));

            $users[] = $u;
        }

        return view('admin/roles', [
            'title'           => 'Manajemen Role, Penugasan Cabang & Kontrol CRUD',
            'users'           => $users,
            'cabang_list'     => $cabangList,
            'selected_cabang' => $selectedCabang,
            'selected_role'   => $selectedRole,
            'keyword'         => $keyword,
        ]);
    }

    public function storeUser()
    {
        if ($res = $this->checkAdmin()) {
            return $res;
        }
        if ($res = $this->checkCrudPermission('create', '/admin/roles')) {
            return $res;
        }

        $rules = [
            'nik'          => [
                'rules'  => 'required|numeric|min_length[16]|max_length[16]|is_unique[users.nik]',
                'errors' => [
                    'is_unique'  => 'NIK tersebut sudah terdaftar pada akun lain.',
                    'min_length' => 'NIK harus tepat 16 digit.',
                    'max_length' => 'NIK harus tepat 16 digit.',
                ],
            ],
            'nama_lengkap' => 'required|min_length[3]',
            'email'        => [
                'rules'  => 'required|valid_email|is_unique[users.email]',
                'errors' => [
                    'is_unique'   => 'Email tersebut sudah digunakan akun lain.',
                    'valid_email' => 'Format email tidak valid.',
                ],
            ],
            'role'         => 'required|in_list[admin,petugas,user]',
            'password'     => 'required|min_length[5]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('/admin/roles')->with('error', implode(' ', $this->validator->getErrors()));
        }

        /** @var BaseConnection $db */
        $db         = Database::connect();
        $role       = strtolower(trim((string) $this->request->getPost('role')));
        $kodeCabang = strtoupper(trim((string) $this->request->getPost('kode_cabang')));

        $insertData = [
            'nik'               => trim((string) $this->request->getPost('nik')),
            'nama_lengkap'      => trim((string) $this->request->getPost('nama_lengkap')),
            'email'             => strtolower(trim((string) $this->request->getPost('email'))),
            'role'              => $role,
            'password'          => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'is_jkn_registered' => $role === 'user' ? 0 : 1,
            'is_active'         => 1,
            'is_verified'       => 1,
            'email_verified_at' => date('Y-m-d H:i:s'),
            'can_create'        => 1,
            'can_read'          => 1,
            'can_update'        => 1,
            'can_delete'        => 1,
        ];

        if ($db->fieldExists('kode_cabang', 'users')) {
            $insertData['kode_cabang'] = ($role === 'petugas' && $kodeCabang !== '' && $kodeCabang !== 'NASIONAL')
                ? $kodeCabang
                : null;
        }

        $userModel = new UserModel();
        $userModel->save($insertData);

        $this->recordAdminAudit(
            'CREATE_USER',
            'users',
            $userModel->getInsertID(),
            'Menambah akun baru ' . $insertData['nama_lengkap'] . ' (role: ' . strtoupper($role) . ')'
        );

        return redirect()->to('/admin/roles')->with('success', 'Akun baru dan penugasan cabang berhasil ditambahkan!');
    }

    public function updateUserCabang(int|string $id)
    {
        if ($res = $this->checkAdmin()) {
            return $res;
        }

        $isAjax = $this->request->isAJAX();

        if ($res = $this->checkCrudPermission('update', '/admin/roles')) {
            if ($isAjax) {
                return $this->jsonFeedback(false, 'Akses UPDATE sedang dinonaktifkan (OFF) untuk akun Anda.', [], 403);
            }
            return $res;
        }

        /** @var BaseConnection $db */
        $db = Database::connect();
        if (!$db->fieldExists('kode_cabang', 'users')) {
            $msg = 'Kolom kode_cabang pada tabel users belum dibuat.';
            return $isAjax
                ? $this->jsonFeedback(false, $msg, [], 500)
                : redirect()->to('/admin/roles')->with('error', $msg);
        }

        $userModel = new UserModel();
        $user      = $userModel->find((int) $id);
        if (!$user) {
            $msg = 'Akun pengguna tidak ditemukan.';
            return $isAjax
                ? $this->jsonFeedback(false, $msg, [], 404)
                : redirect()->to('/admin/roles')->with('error', $msg);
        }

        $kodeCabang = strtoupper(trim((string) $this->request->getPost('kode_cabang')));
        $val        = ($kodeCabang === '' || $kodeCabang === 'NASIONAL') ? null : $kodeCabang;

        $userModel->update((int) $id, ['kode_cabang' => $val]);

        $this->recordAdminAudit(
            'UPDATE_CABANG',
            'users',
            (int) $id,
            'Mengubah penugasan cabang ' . ($user['nama_lengkap'] ?? '#' . $id) . ' menjadi ' . ($val ?: 'NASIONAL')
        );

        $label = $val ?: 'Nasional (Semua Cabang)';
        $msg   = 'Penugasan cabang untuk ' . $user['nama_lengkap'] . ' diperbarui ke: ' . $label . '.';

        if ($isAjax) {
            return $this->jsonFeedback(true, $msg, [
                'user_id'     => (int) $id,
                'kode_cabang' => $val ?? '',
                'label'       => $label,
            ]);
        }

        return redirect()->to('/admin/roles')->with('success', $msg);
    }

    public function toggleCrud(int|string $id, string $action)
    {
        if ($res = $this->checkAdmin()) {
            return $res;
        }

        $isAjax   = $this->request->isAJAX();
        $targetId = (int) $id;

        if ($targetId === (int) session()->get('id')) {
            $msg = 'Demi keamanan, hak akses CRUD akun Administrator yang sedang login tidak dapat dimatikan sendiri.';
            return $isAjax
                ? $this->jsonFeedback(false, $msg, [], 422)
                : redirect()->to('/admin/roles')->with('error', $msg);
        }

        $map = [
            'create' => 'can_create',
            'read'   => 'can_read',
            'update' => 'can_update',
            'delete' => 'can_delete',
        ];

        if (!isset($map[$action])) {
            $msg = 'Jenis izin CRUD tidak valid.';
            return $isAjax
                ? $this->jsonFeedback(false, $msg, [], 422)
                : redirect()->to('/admin/roles')->with('error', $msg);
        }

        $userModel = new UserModel();
        $user      = $userModel->find($targetId);

        if (!$user) {
            $msg = 'Akun pengguna tidak ditemukan.';
            return $isAjax
                ? $this->jsonFeedback(false, $msg, [], 404)
                : redirect()->to('/admin/roles')->with('error', $msg);
        }

        $col         = $map[$action];
        $currentVal  = (!empty($user[$col]) && (int) $user[$col] === 1) ? 0 : 1;
        $statusLabel = $currentVal === 1 ? 'ON' : 'OFF';

        $userModel->update($targetId, [$col => $currentVal]);

        $this->recordAdminAudit(
            'TOGGLE_CRUD',
            'users',
            $targetId,
            'Mengubah izin ' . strtoupper($action) . ' akun ' . ($user['nama_lengkap'] ?? '#' . $targetId) . ' menjadi ' . $statusLabel
        );

        $msg = 'Izin ' . strtoupper($action) . ' untuk ' . ($user['nama_lengkap'] ?? '#' . $targetId) . ' diubah ke ' . $statusLabel . '.';

        if ($isAjax) {
            return $this->jsonFeedback(true, $msg, [
                'user_id' => $targetId,
                'action'  => $action,
                'value'   => $currentVal,
                'label'   => $statusLabel,
            ]);
        }

        return redirect()->to('/admin/roles')->with('success', $msg);
    }
}