<?php

namespace App\Controllers;

use App\Models\SettingModel;
use App\Models\UserModel;
use CodeIgniter\Database\BaseConnection;
use Config\Database;
use Config\Services;

class DashboardController extends BaseController
{
    protected function jsonFeedback(bool $ok, string $message, array $extra = [], int $statusCode = 200)
    {
        return $this->response->setStatusCode($statusCode)->setJSON(array_merge([
            'ok'         => $ok,
            'message'    => $message,
            'csrf_token' => csrf_token(),
            'csrf_hash'  => csrf_hash(),
        ], $extra));
    }

    protected function requireLogin(string $featureLabel = 'halaman ini')
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            if ($this->request->isAJAX()) {
                return $this->jsonFeedback(false, 'Sesi login Anda telah berakhir. Silakan login kembali.', [], 401);
            }

            if (strtolower($this->request->getMethod()) === 'get') {
                $path = '/' . ltrim(uri_string(), '/');
                if (str_starts_with($path, '/dashboard')) {
                    $session->set('intended_url', $path);
                }
            }

            return redirect()->to('/login')->with(
                'error',
                'Silakan login terlebih dahulu untuk mengakses layanan ' . $featureLabel . '.'
            );
        }

        return null;
    }

    protected function loadMembershipState(string $nik): array
    {
        /** @var BaseConnection $db */
        $db             = Database::connect();
        $hasCabangTable = $db->tableExists('kantor_cabang');
        $hasCabangCol   = $db->fieldExists('kode_cabang', 'pendaftar');

        $billing  = Services::billingCycle();
        $midtrans = Services::midtrans();
        $billing->syncIfNeeded();

        $builder = $db->table('pendaftar')
            ->select('pendaftar.*, kelas.iuran_perbulan')
            ->join('kelas', 'kelas.kelas_rawat = pendaftar.kelas_rawat', 'left');

        if ($hasCabangTable && $hasCabangCol) {
            $builder->select('kc.nama_cabang, kc.kanwil, kc.alamat_cabang')
                ->join('kantor_cabang kc', 'kc.kode_cabang = pendaftar.kode_cabang', 'left');
        }

        $pendaftar           = $builder->where('pendaftar.nik_pendaftar', $nik)->get()->getRowArray();
        $verifikasi          = null;
        $pembayaran          = null;
        $riwayatTagihan      = [];
        $tagihanBelum        = [];
        $pendingTransactions = [];
        $cetakKartu          = null;
        $faskesAktif         = [];
        $alamatAktif         = null;
        $hasEverLunas        = false;
        $isAktif             = false;
        $isMenunggak         = false;
        $isMasaTunggu        = false;
        $tglBisaBayar        = null;
        $sisaHariTunggu      = 0;
        $isLewatTgl10        = false;
        $jumlahTunggakan     = 0;
        $totalTunggakan      = 0;
        $totalBelumBayar     = 0;
        $bulanTerbayarMuka   = 0;
        $lunasSampaiLabel    = null;
        $isPengawasanDenda45 = false;
        $denda45SampaiLabel  = null;
        $statusKepesertaan   = 'BELUM_DAFTAR';

        if ($pendaftar) {
            $verifikasi = $db->table('verifikasi_pendaftaran v')
                ->select('v.*, ptg.nama_petugas')
                ->join('petugas ptg', 'ptg.id_petugas = v.id_petugas_verifikator', 'left')
                ->where('v.nik_pendaftar', $nik)
                ->orderBy('v.tgl_verifikasi', 'DESC')
                ->get()
                ->getRowArray();

            $summary           = $billing->getParticipantBillingSummary($nik);
            $hasEverLunas      = !empty($summary['has_ever_lunas']);
            $pembayaran        = $summary['tagihan_prioritas'];
            $riwayatTagihan    = $summary['riwayat_tagihan'];
            $tagihanBelum      = $summary['tagihan_belum_lunas'];
            $isMasaTunggu      = !empty($summary['is_masa_tunggu']);
            $tglBisaBayar      = $summary['tgl_bisa_bayar'] ?? null;
            $sisaHariTunggu    = (int) ($summary['sisa_hari_tunggu'] ?? 0);
            $isLewatTgl10      = !empty($summary['is_lewat_tgl10']);
            $jumlahTunggakan   = (int) ($summary['jumlah_tunggakan'] ?? 0);
            $totalTunggakan    = (int) ($summary['total_tunggakan'] ?? 0);
            $totalBelumBayar   = (int) ($summary['total_belum_bayar'] ?? 0);
            $bulanTerbayarMuka = (int) ($summary['bulan_terbayar_muka'] ?? 0);
            $lunasSampaiLabel  = $summary['lunas_sampai_label'] ?? null;

            $todayTs = strtotime(date('Y-m-d'));
            foreach ($riwayatTagihan as $rt) {
                $stRt  = (string) ($rt['status_pembayaran'] ?? '');
                $perRt = (string) ($rt['periode_bulan'] ?? '');
                $byrRt = (string) ($rt['tgl_bayar'] ?? '');
                if ($stRt === 'lunas' && $perRt !== '' && $byrRt !== '') {
                    $paidYm = substr($byrRt, 0, 7);
                    if ($paidYm > $perRt) {
                        $untilTs = strtotime(date('Y-m-d', strtotime($byrRt)) . ' +45 days');
                        if ($untilTs >= $todayTs) {
                            $isPengawasanDenda45 = true;
                            $denda45SampaiLabel  = date('d M Y', $untilTs);
                            break;
                        }
                    }
                }
            }

            if ($db->tableExists('payment_transactions')) {
                $pendingTransactions = $db->table('payment_transactions')
                    ->where('nik_pendaftar', $nik)
                    ->where('transaction_status', 'pending')
                    ->orderBy('id', 'DESC')
                    ->limit(5)
                    ->get()
                    ->getResultArray();
            }

            $cetakKartu = $db->table('pencetakan_kartu c')
                ->select('c.*, ptg.nama_petugas')
                ->join('petugas ptg', 'ptg.id_petugas = c.id_petugas_pencetak', 'left')
                ->where('c.nik_pendaftar', $nik)
                ->orderBy('c.tgl_cetak', 'DESC')
                ->get()
                ->getRowArray();

            $faskesAktif = $db->table('detail_faskes_peserta d')
                ->select('d.*, f.nama_faskes, f.jenis_faskes, f.alamat')
                ->join('faskes f', 'f.kode_faskes = d.kode_faskes', 'inner')
                ->where('d.nik_peserta', $nik)
                ->where('d.tgl_selesai IS NULL', null, false)
                ->get()
                ->getResultArray();

            $alamatAktif = $db->table('alamat_peserta a')
                ->select('a.*, kel.nama_kelurahan, kel.kode_pos, kec.kode_kecamatan, kec.nama_kecamatan, kab.kode_kab_kota, kab.nama_kab_kota, prov.kode_provinsi, prov.nama_provinsi')
                ->join('kelurahan kel', 'kel.kode_kelurahan = a.kode_kelurahan', 'left')
                ->join('kecamatan kec', 'kec.kode_kecamatan = kel.kode_kecamatan', 'left')
                ->join('kabupaten_kota kab', 'kab.kode_kab_kota = kec.kode_kab_kota', 'left')
                ->join('provinsi prov', 'prov.kode_provinsi = kab.kode_provinsi', 'left')
                ->where('a.nik_peserta', $nik)
                ->where('a.jenis_alamat', 'tempat tinggal')
                ->get()
                ->getRowArray();

            $verifDiterima     = ($verifikasi !== null && ($verifikasi['status_verifikasi'] ?? '') === 'diterima');
            $isAktif           = $verifDiterima && !empty($summary['is_aktif']);
            $isMenunggak       = $verifDiterima && !empty($summary['is_menunggak']);
            $statusKepesertaan = $isAktif
                ? 'AKTIF'
                : ($isMenunggak ? 'NONAKTIF_MENUNGGAK' : 'MENUNGGU_AKTIVASI');
        }

        return [
            'pendaftar'              => $pendaftar,
            'verifikasi'             => $verifikasi,
            'pembayaran'             => $pembayaran,
            'riwayat_tagihan'        => $riwayatTagihan,
            'tagihan_belum_lunas'    => $tagihanBelum,
            'pending_transactions'   => $pendingTransactions,
            'cetak_kartu'            => $cetakKartu,
            'faskes_aktif'           => $faskesAktif,
            'alamat_aktif'           => $alamatAktif,
            'has_ever_lunas'         => $hasEverLunas,
            'is_aktif'               => $isAktif,
            'is_menunggak'           => $isMenunggak,
            'is_masa_tunggu'         => $isMasaTunggu,
            'tgl_bisa_bayar'         => $tglBisaBayar,
            'sisa_hari_tunggu'       => $sisaHariTunggu,
            'is_lewat_tgl10'         => $isLewatTgl10,
            'jumlah_tunggakan'       => $jumlahTunggakan,
            'total_tunggakan'        => $totalTunggakan,
            'total_belum_bayar'      => $totalBelumBayar,
            'bulan_terbayar_muka'    => $bulanTerbayarMuka,
            'lunas_sampai_label'     => $lunasSampaiLabel,
            'is_pengawasan_denda_45' => $isPengawasanDenda45 && $isAktif,
            'denda_45_sampai_label'  => $denda45SampaiLabel,
            'status_kepesertaan'     => $statusKepesertaan,
            'midtrans_ready'         => $midtrans->isConfigured(),
            'midtrans_client_key'    => $midtrans->getClientKey(),
            'midtrans_snap_js'       => $midtrans->getSnapJsUrl(),
        ];
    }

    public function index()
    {
        if ($res = $this->requireLogin('Dashboard Peserta')) {
            return $res;
        }

        $session   = session();
        $userModel = new UserModel();
        $user      = $userModel->find((int) $session->get('id'));
        $nik       = (string) ($user['nik'] ?? $session->get('nik'));

        $state           = $this->loadMembershipState($nik);
        $isJknRegistered = $state['pendaftar']
            ? ($state['is_aktif'] ? 1 : 0)
            : (int) ($user['is_jkn_registered'] ?? 0);

        $session->set([
            'is_jkn_registered' => $isJknRegistered,
            'foto_profil'       => (string) ($user['foto_profil'] ?? ''),
        ]);

        /** @var BaseConnection $db */
        $db            = Database::connect();
        $settingModel  = new SettingModel();
        $settings      = $settingModel->getSettingsArray();
        $beritaTerbaru = $db->tableExists('berita')
            ? $db->table('berita')->orderBy('id', 'DESC')->limit(3)->get()->getResultArray()
            : [];

        return view('dashboard/index', array_merge($state, [
            'title'             => 'Dashboard - Portal BPJS Kesehatan',
            'nama_lengkap'      => $user['nama_lengkap'] ?? $session->get('nama_lengkap'),
            'email'             => $user['email'] ?? $session->get('email'),
            'nik'               => $nik,
            'is_jkn_registered' => $isJknRegistered,
            'settings'          => $settings,
            'berita_terbaru'    => $beritaTerbaru,
        ]));
    }

    public function profil()
    {
        if ($res = $this->requireLogin('Profil Saya')) {
            return $res;
        }

        $session   = session();
        $userModel = new UserModel();
        $userId    = (int) $session->get('id');
        $user      = $userModel->find($userId);

        if (!$user) {
            return redirect()->to('/logout');
        }

        $nik = (string) ($user['nik'] ?? '');
        $session->set('foto_profil', (string) ($user['foto_profil'] ?? ''));

        $state     = $this->loadMembershipState($nik);
        $activeTab = strtolower(trim((string) ($this->request->getGet('tab') ?: 'profil')));
        if (!in_array($activeTab, ['profil', 'password', 'inbox', 'downloads'], true)) {
            $activeTab = 'profil';
        }

        // 1. Kotak Masuk (gabung status baca DB + cadangan sesi agar selalu sinkron)
        $inboxFeed = Services::notification()->getFeedForUser(
            $userId,
            strtolower((string) ($user['role'] ?? 'user')),
            $nik,
            30
        );

        $inboxItems      = $inboxFeed['items'] ?? [];
        $dbReadAt        = trim((string) ($inboxFeed['last_read_at'] ?? ''));
        $sessionReadAt   = trim((string) ($session->get('inbox_last_read_at_' . $userId) ?? ''));
        $effectiveReadAt = ($sessionReadAt !== '' && $sessionReadAt > $dbReadAt) ? $sessionReadAt : $dbReadAt;
        $nowStr          = date('Y-m-d H:i:s');
        $inboxUnread     = 0;

        foreach ($inboxItems as &$it) {
            $itemTime = (string) ($it['time'] ?? '');
            $isRead   = !empty($it['is_read']);

            if (!$isRead && $effectiveReadAt !== '' && $itemTime !== '') {
                if ($itemTime <= $effectiveReadAt) {
                    $isRead = true;
                } elseif ($itemTime > $nowStr && substr($itemTime, 0, 10) <= substr($effectiveReadAt, 0, 10)) {
                    $isRead = true;
                }
            }

            $it['is_read'] = $isRead;
            if (!$isRead) {
                $inboxUnread++;
            }
        }
        unset($it);

        // 2. Dokumen Resmi Siap Unduh milik peserta
        $downloadDocs = [];
        if (!empty($state['pendaftar'])) {
            $downloadDocs[] = [
                'title'    => 'Kartu Indonesia Sehat (KIS) Digital',
                'subtitle' => 'No. Kartu: ' . (string) ($state['pendaftar']['no_kartu_bpjs'] ?? '-') . ' • Format PNG (Depan & Belakang)',
                'badge'    => !empty($state['is_aktif']) ? 'Aktif' : 'Terdaftar',
                'url'      => base_url('dashboard/pendaftaran-jkn'),
                'action'   => 'Buka & Unduh PNG',
                'icon'     => 'bi-credit-card-2-front',
            ];
        }

        foreach (($state['riwayat_tagihan'] ?? []) as $bill) {
            if (strtolower((string) ($bill['status_pembayaran'] ?? '')) !== 'lunas') {
                continue;
            }
            $perLbl = (string) ($bill['periode_label'] ?? ($bill['periode_bulan'] ?? '-'));
            $nom    = number_format((int) ($bill['nominal_iuran'] ?? 0), 0, ',', '.');
            $tglLns = !empty($bill['tgl_konfirmasi'])
                ? date('d M Y', strtotime((string) $bill['tgl_konfirmasi']))
                : (!empty($bill['tgl_bayar']) ? date('d M Y', strtotime((string) $bill['tgl_bayar'])) : '-');

            $downloadDocs[] = [
                'title'    => 'Bukti Pembayaran Iuran — ' . $perLbl,
                'subtitle' => 'Rp ' . $nom . ' • Lunas ' . $tglLns . ' • ' . (string) ($bill['kode_iuran'] ?? '-'),
                'badge'    => 'Lunas',
                'url'      => base_url('dashboard/iuran'),
                'action'   => 'Lihat / Cetak',
                'icon'     => 'bi-receipt',
            ];
        }

        return view('dashboard/profil', [
            'title'              => 'Profil Saya - Portal BPJS Kesehatan',
            'user'               => $user,
            'pendaftar'          => $state['pendaftar'],
            'alamat_aktif'       => $state['alamat_aktif'],
            'is_aktif'           => $state['is_aktif'],
            'status_kepesertaan' => $state['status_kepesertaan'],
            'active_tab'         => $activeTab,
            'inbox_items'        => $inboxItems,
            'inbox_unread'       => $inboxUnread,
            'download_docs'      => $downloadDocs,
        ]);
    }

    public function updateProfil()
    {
        if ($res = $this->requireLogin('Profil Saya')) {
            return $res;
        }

        $isAjax    = $this->request->isAJAX();
        $session   = session();
        $userModel = new UserModel();
        $userId    = (int) $session->get('id');
        $user      = $userModel->find($userId);

        if (!$user) {
            if ($isAjax) {
                return $this->jsonFeedback(false, 'Akun tidak ditemukan.', [], 401);
            }
            return redirect()->to('/logout');
        }

        $uploadDir   = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'profil';
        $formSection = strtolower(trim((string) ($this->request->getPost('form_section') ?: 'all')));

        // 0. Aksi Tandai Semua Kotak Masuk Dibaca (mendukung AJAX tanpa refresh)
        if ($formSection === 'mark_inbox_read') {
            $role = strtolower((string) ($user['role'] ?? 'user'));
            $nik  = trim((string) ($user['nik'] ?? ''));

            Services::notification()->markAllAsRead($userId, $role, $nik);
            $session->set('inbox_last_read_at_' . $userId, date('Y-m-d H:i:s'));

            /** @var BaseConnection $db */
            $db = Database::connect();
            if ($db->tableExists('notifikasi')) {
                $upd = $db->table('notifikasi')
                    ->where('target_role', $role)
                    ->where('is_read', 0)
                    ->groupStart()
                    ->where('target_user', $userId);
                if ($nik !== '') {
                    $upd->orWhere('target_nik', $nik);
                }
                $upd->groupEnd()->update(['is_read' => 1]);
            }

            if ($isAjax) {
                return $this->jsonFeedback(true, 'Semua pesan telah ditandai dibaca.');
            }

            return redirect()->to('/dashboard/profil?tab=inbox')->with('success', 'Semua pesan telah ditandai dibaca.');
        }

        // 1. Aksi Hapus Foto Profil (mendukung AJAX tanpa refresh)
        if ($this->request->getPost('action_hapus_foto') === '1') {
            $oldName = basename((string) ($user['foto_profil'] ?? ''));
            if ($oldName !== '') {
                $oldPath = $uploadDir . DIRECTORY_SEPARATOR . $oldName;
                if (is_file($oldPath)) {
                    @unlink($oldPath);
                }
            }

            $userModel->update($userId, ['foto_profil' => null]);
            $session->set('foto_profil', '');

            if ($isAjax) {
                $inisial = strtoupper(mb_substr(trim((string) ($user['nama_lengkap'] ?? 'P')) ?: 'P', 0, 1));
                return $this->jsonFeedback(true, 'Foto profil berhasil dihapus.', [
                    'has_foto' => false,
                    'foto_url' => '',
                    'inisial'  => $inisial,
                ]);
            }

            return redirect()->to('/dashboard/profil')->with('success', 'Foto profil berhasil dihapus.');
        }

        // 2. Aksi Khusus Ubah Kata Sandi (mendukung AJAX tanpa refresh)
        if ($formSection === 'password') {
            $passLama     = (string) $this->request->getPost('password_lama');
            $passBaru     = (string) $this->request->getPost('password_baru');
            $konfPassBaru = (string) $this->request->getPost('konfirmasi_password');

            $passErr = '';
            if ($passLama === '' || !password_verify($passLama, (string) $user['password'])) {
                $passErr = 'Kata sandi lama tidak sesuai.';
            } elseif (strlen($passBaru) < 6) {
                $passErr = 'Kata sandi baru minimal 6 karakter.';
            } elseif ($passBaru !== $konfPassBaru) {
                $passErr = 'Konfirmasi kata sandi baru tidak cocok.';
            } elseif (password_verify($passBaru, (string) $user['password'])) {
                $passErr = 'Kata sandi baru tidak boleh sama dengan kata sandi lama.';
            }

            if ($passErr !== '') {
                if ($isAjax) {
                    return $this->jsonFeedback(false, $passErr, [], 422);
                }
                return redirect()->to('/dashboard/profil?tab=password')->with('error', $passErr);
            }

            $userModel->update($userId, [
                'password' => password_hash($passBaru, PASSWORD_DEFAULT),
            ]);

            try {
                Services::notification()->notifyPasswordChanged(
                    $userId,
                    (string) ($user['nik'] ?? ''),
                    (string) ($user['nama_lengkap'] ?? 'Peserta'),
                    (string) ($user['email'] ?? ''),
                    strtolower((string) ($user['role'] ?? 'user')),
                    'profil'
                );
            } catch (\Throwable $e) {
                log_message('warning', 'Gagal kirim email ubah sandi profil peserta: ' . $e->getMessage());
            }

            if ($isAjax) {
                return $this->jsonFeedback(true, 'Kata sandi baru berhasil dibuat.');
            }

            return redirect()->to('/dashboard/profil?tab=password')->with('success', 'Kata sandi baru berhasil dibuat.');
        }

        // 3. Aksi Perbarui Data Profil & Foto (mendukung AJAX tanpa refresh)
        $namaLengkap     = trim((string) $this->request->getPost('nama_lengkap'));
        $noHpInput       = trim((string) $this->request->getPost('no_hp'));
        $passLama        = (string) $this->request->getPost('password_lama');
        $passBaru        = (string) $this->request->getPost('password_baru');
        $konfPassBaru    = (string) $this->request->getPost('konfirmasi_password');
        $nameChanged     = ($namaLengkap !== trim((string) ($user['nama_lengkap'] ?? '')));
        $photoUpdated    = false;
        $hpUpdated       = false;
        $passwordChanged = false;

        if (strlen($namaLengkap) < 3) {
            if ($isAjax) {
                return $this->jsonFeedback(false, 'Nama lengkap minimal 3 karakter.', [], 422);
            }
            return redirect()->to('/dashboard/profil')->with('error', 'Nama lengkap minimal 3 karakter.');
        }

        if ($noHpInput !== '' && (strlen($noHpInput) < 10 || strlen($noHpInput) > 20)) {
            if ($isAjax) {
                return $this->jsonFeedback(false, 'Nomor HP harus antara 10 hingga 20 karakter.', [], 422);
            }
            return redirect()->to('/dashboard/profil')->with('error', 'Nomor HP harus antara 10 hingga 20 karakter.');
        }

        $updateData = ['nama_lengkap' => $namaLengkap];

        if ($passBaru !== '') {
            $passErr = '';
            if ($passLama === '' || !password_verify($passLama, (string) $user['password'])) {
                $passErr = 'Kata sandi lama tidak sesuai.';
            } elseif (strlen($passBaru) < 6) {
                $passErr = 'Kata sandi baru minimal 6 karakter.';
            } elseif ($passBaru !== $konfPassBaru) {
                $passErr = 'Konfirmasi kata sandi baru tidak cocok.';
            } elseif (password_verify($passBaru, (string) $user['password'])) {
                $passErr = 'Kata sandi baru tidak boleh sama dengan kata sandi lama.';
            }

            if ($passErr !== '') {
                if ($isAjax) {
                    return $this->jsonFeedback(false, $passErr, [], 422);
                }
                return redirect()->to('/dashboard/profil')->with('error', $passErr);
            }

            $updateData['password'] = password_hash($passBaru, PASSWORD_DEFAULT);
            $passwordChanged        = true;
        }

        $activeFotoName = basename((string) ($user['foto_profil'] ?? ''));
        $fileFoto       = $this->request->getFile('foto_profil');
        if ($fileFoto && $fileFoto->getError() !== UPLOAD_ERR_NO_FILE) {
            $imgRules = [
                'foto_profil' => [
                    'rules'  => 'uploaded[foto_profil]|is_image[foto_profil]|mime_in[foto_profil,image/jpg,image/jpeg,image/png,image/webp]|max_size[foto_profil,2048]',
                    'errors' => [
                        'is_image' => 'File yang diunggah harus berupa gambar.',
                        'mime_in'  => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
                        'max_size' => 'Ukuran foto maksimal 2 MB.',
                    ],
                ],
            ];

            if (!$this->validate($imgRules)) {
                $errText = implode(' ', $this->validator->getErrors());
                if ($isAjax) {
                    return $this->jsonFeedback(false, $errText, [], 422);
                }
                return redirect()->to('/dashboard/profil')->with('error', $errText);
            }

            if (!$fileFoto->isValid() || $fileFoto->hasMoved()) {
                if ($isAjax) {
                    return $this->jsonFeedback(false, 'Gagal memproses unggahan foto profil.', [], 422);
                }
                return redirect()->to('/dashboard/profil')->with('error', 'Gagal memproses unggahan foto profil.');
            }

            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $newFileName = 'usr_' . $userId . '_' . $fileFoto->getRandomName();
            $fileFoto->move($uploadDir, $newFileName);

            if ($activeFotoName !== '' && $activeFotoName !== $newFileName) {
                $oldPath = $uploadDir . DIRECTORY_SEPARATOR . $activeFotoName;
                if (is_file($oldPath)) {
                    @unlink($oldPath);
                }
            }

            $updateData['foto_profil'] = $newFileName;
            $session->set('foto_profil', $newFileName);
            $activeFotoName = $newFileName;
            $photoUpdated   = true;
        }

        $userModel->update($userId, $updateData);
        $session->set('nama_lengkap', $namaLengkap);

        /** @var BaseConnection $db */
        $db = Database::connect();
        if ($db->tableExists('pendaftar') && !empty($user['nik'])) {
            $pendaftarUpdate = ['nama_pendaftar' => strtolower($namaLengkap)];
            if ($noHpInput !== '') {
                $pendaftarUpdate['no_hp'] = $noHpInput;
                $hpUpdated                = true;
            }
            $db->table('pendaftar')
                ->where('nik_pendaftar', (string) $user['nik'])
                ->update($pendaftarUpdate);
        }

        if ($passwordChanged) {
            try {
                Services::notification()->notifyPasswordChanged(
                    $userId,
                    (string) ($user['nik'] ?? ''),
                    $namaLengkap,
                    (string) ($user['email'] ?? ''),
                    strtolower((string) ($user['role'] ?? 'user')),
                    'profil'
                );
            } catch (\Throwable $e) {
                log_message('warning', 'Gagal kirim email ubah sandi profil peserta: ' . $e->getMessage());
            }
        }

        if ($passwordChanged && !$nameChanged && !$photoUpdated && !$hpUpdated) {
            $msg = 'Kata sandi baru berhasil dibuat.';
        } elseif ($photoUpdated && !$nameChanged && !$hpUpdated && !$passwordChanged) {
            $msg = 'Foto profil berhasil diperbarui.';
        } else {
            $msg = 'Perubahan profil berhasil disimpan.';
        }

        if ($isAjax) {
            $hasFotoNow = $activeFotoName !== '' && is_file($uploadDir . DIRECTORY_SEPARATOR . $activeFotoName);
            return $this->jsonFeedback(true, $msg, [
                'nama_lengkap' => $namaLengkap,
                'has_foto'     => $hasFotoNow,
                'foto_url'     => $hasFotoNow ? base_url('uploads/profil/' . $activeFotoName) : '',
                'inisial'      => strtoupper(mb_substr($namaLengkap ?: 'P', 0, 1)),
            ]);
        }

        return redirect()->to('/dashboard/profil')->with('success', $msg);
    }

    public function pendaftaranJkn()
    {
        if ($res = $this->requireLogin('Cek Keaktifan & Pendaftaran JKN')) {
            return $res;
        }

        $session = session();
        /** @var BaseConnection $db */
        $db        = Database::connect();
        $userModel = new UserModel();
        $user      = $userModel->find((int) $session->get('id'));
        $nik       = (string) ($user['nik'] ?? $session->get('nik'));
        $state     = $this->loadMembershipState($nik);

        $cabangList = $db->tableExists('kantor_cabang')
            ? $db->table('kantor_cabang')->orderBy('nama_cabang', 'ASC')->get()->getResultArray()
            : [];

        $kelasList = $db->table('kelas')->orderBy('iuran_perbulan', 'DESC')->get()->getResultArray();

        $kelurahanList = $db->table('kelurahan kel')
            ->select('kel.kode_kelurahan, kel.nama_kelurahan, kel.kode_pos, kec.kode_kecamatan, kec.nama_kecamatan, kab.kode_kab_kota, kab.nama_kab_kota, prov.kode_provinsi, prov.nama_provinsi')
            ->join('kecamatan kec', 'kec.kode_kecamatan = kel.kode_kecamatan', 'inner')
            ->join('kabupaten_kota kab', 'kab.kode_kab_kota = kec.kode_kab_kota', 'inner')
            ->join('provinsi prov', 'prov.kode_provinsi = kab.kode_provinsi', 'inner')
            ->orderBy('prov.nama_provinsi', 'ASC')
            ->orderBy('kab.nama_kab_kota', 'ASC')
            ->orderBy('kec.nama_kecamatan', 'ASC')
            ->orderBy('kel.nama_kelurahan', 'ASC')
            ->get()
            ->getResultArray();

        $faskesTk1 = $db->table('faskes')
            ->where('kode_faskes IS NOT NULL', null, false)
            ->where('jenis_faskes !=', 'dokter gigi')
            ->orderBy('nama_faskes', 'ASC')
            ->get()
            ->getResultArray();

        $faskesGigi = $db->table('faskes')
            ->where('kode_faskes IS NOT NULL', null, false)
            ->where('jenis_faskes', 'dokter gigi')
            ->orderBy('nama_faskes', 'ASC')
            ->get()
            ->getResultArray();

        return view('dashboard/pendaftaran_jkn', array_merge($state, [
            'title'          => 'Pendaftaran & Aktivasi Kepesertaan BPJS Kesehatan',
            'nama_lengkap'   => $user['nama_lengkap'] ?? $session->get('nama_lengkap'),
            'email'          => $user['email'] ?? $session->get('email'),
            'nik'            => $nik,
            'cabang_list'    => $cabangList,
            'kelas_list'     => $kelasList,
            'kelurahan_list' => $kelurahanList,
            'faskes_tk1'     => $faskesTk1,
            'faskes_gigi'    => $faskesGigi,
        ]));
    }

    public function prosesPendaftaran()
    {
        if ($res = $this->requireLogin('Pendaftaran JKN')) {
            return $res;
        }

        $session = session();
        /** @var BaseConnection $db */
        $db             = Database::connect();
        $hasCabangTable = $db->tableExists('kantor_cabang');
        $hasCabangCol   = $db->fieldExists('kode_cabang', 'pendaftar');

        $rules = [
            'no_kk'               => 'required|numeric|min_length[16]|max_length[16]',
            'jenis_kelamin'       => 'required|in_list[l,p]',
            'agama'               => 'required|max_length[20]',
            'tempat_lahir'        => 'required|max_length[50]',
            'tgl_lahir_pendaftar' => 'required|valid_date[Y-m-d]',
            'status_pernikahan'   => 'required|in_list[kawin,belum kawin,janda,duda]',
            'golongan_darah'      => 'required|in_list[a,b,ab,o]',
            'no_hp'               => 'required|min_length[10]|max_length[20]',
            'jenis_pekerja'       => 'required|in_list[pekerja mandiri,investor,pemberi kerja]',
            'kelas_rawat'         => 'required',
            'alamat_jalan'        => 'required|max_length[150]',
            'rt_rw'               => 'required|max_length[10]',
            'kode_kelurahan'      => 'required',
            'kode_faskes_tk1'     => 'required',
        ];

        if ($hasCabangTable && $hasCabangCol) {
            $rules['kode_cabang'] = 'required|max_length[10]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $userModel = new UserModel();
        $userId    = (int) $session->get('id');
        $user      = $userModel->find($userId);

        if (!$user) {
            return redirect()->to('/login')->with('error', 'Data akun tidak ditemukan.');
        }

        $nik = (string) $user['nik'];

        if ($db->table('pendaftar')->where('nik_pendaftar', $nik)->countAllResults() > 0) {
            return redirect()->to('/dashboard/pendaftaran-jkn')->with('error', 'Pengajuan pendaftaran untuk NIK Anda sudah tercatat.');
        }

        $kodeCabang = strtoupper(trim((string) $this->request->getPost('kode_cabang')));
        if ($hasCabangTable && $hasCabangCol) {
            $cabValid = $db->table('kantor_cabang')->where('kode_cabang', $kodeCabang)->countAllResults() > 0;
            if (!$cabValid) {
                return redirect()->back()->withInput()->with('error', 'Kantor Cabang BPJS yang dipilih tidak valid.');
            }
        }

        do {
            $noKartu = '000' . (string) random_int(1000000000, 9999999999);
            $exists  = $db->table('pendaftar')->where('no_kartu_bpjs', $noKartu)->countAllResults() > 0;
        } while ($exists);

        $idAlamat    = 'al' . bin2hex(random_bytes(4));
        $idDetailTk1 = 'df' . bin2hex(random_bytes(4));
        $kodeFktp    = trim((string) $this->request->getPost('kode_faskes_tk1'));
        $kodeGigi    = trim((string) $this->request->getPost('kode_faskes_gigi'));
        $kelasRawat  = trim((string) $this->request->getPost('kelas_rawat'));
        $today       = date('Y-m-d');

        try {
            $db->transException(true)->transStart();

            if ($db->table('peserta')->where('nik_peserta', $nik)->countAllResults() === 0) {
                $db->table('peserta')->insert([
                    'nik_peserta'   => $nik,
                    'jenis_peserta' => 'pendaftar',
                ]);
            }

            $pendaftarInsert = [
                'nik_pendaftar'       => $nik,
                'no_kartu_bpjs'       => $noKartu,
                'no_kk'               => trim((string) $this->request->getPost('no_kk')),
                'nama_pendaftar'      => strtolower(trim((string) $user['nama_lengkap'])),
                'jenis_kelamin'       => $this->request->getPost('jenis_kelamin'),
                'agama'               => strtolower(trim((string) $this->request->getPost('agama'))),
                'tempat_lahir'        => strtolower(trim((string) $this->request->getPost('tempat_lahir'))),
                'tgl_lahir_pendaftar' => $this->request->getPost('tgl_lahir_pendaftar'),
                'status_pernikahan'   => $this->request->getPost('status_pernikahan'),
                'golongan_darah'      => $this->request->getPost('golongan_darah'),
                'no_hp'               => trim((string) $this->request->getPost('no_hp')),
                'email'               => strtolower(trim((string) $user['email'])),
                'jenis_pekerja'       => $this->request->getPost('jenis_pekerja'),
                'tgl_daftar'          => $today,
                'kelas_rawat'         => $kelasRawat,
            ];

            if ($hasCabangTable && $hasCabangCol && $kodeCabang !== '') {
                $pendaftarInsert['kode_cabang'] = $kodeCabang;
            }

            $db->table('pendaftar')->insert($pendaftarInsert);

            $db->table('alamat_peserta')->insert([
                'id_alamat'      => $idAlamat,
                'nik_peserta'    => $nik,
                'jenis_alamat'   => 'tempat tinggal',
                'alamat_jalan'   => strtolower(trim((string) $this->request->getPost('alamat_jalan'))),
                'rt_rw'          => trim((string) $this->request->getPost('rt_rw')),
                'kode_kelurahan' => $this->request->getPost('kode_kelurahan'),
            ]);

            $db->table('detail_faskes_peserta')->insert([
                'id_detail'   => $idDetailTk1,
                'nik_peserta' => $nik,
                'kode_faskes' => $kodeFktp,
                'tgl_mulai'   => $today,
                'tgl_selesai' => null,
            ]);

            if ($kodeGigi !== '') {
                $db->table('detail_faskes_peserta')->insert([
                    'id_detail'   => 'df' . bin2hex(random_bytes(4)),
                    'nik_peserta' => $nik,
                    'kode_faskes' => $kodeGigi,
                    'tgl_mulai'   => $today,
                    'tgl_selesai' => null,
                ]);
            }

            $userUpd = ['is_jkn_registered' => 0];
            if ($db->fieldExists('status_kepesertaan', 'users')) {
                $userUpd['status_kepesertaan'] = 'MENUNGGU_AKTIVASI';
            }
            $db->table('users')->where('id', $userId)->update($userUpd);
            $session->set('is_jkn_registered', 0);

            $db->transComplete();
        } catch (\Throwable $e) {
            log_message('error', 'Gagal simpan pendaftaran 3NF: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan pengajuan pendaftaran: ' . $e->getMessage());
        }

        $fktpRow        = $db->table('faskes')->select('nama_faskes')->where('kode_faskes', $kodeFktp)->get()->getRowArray();
        $fktpNama       = ucwords((string) ($fktpRow['nama_faskes'] ?? $kodeFktp));
        $isResubmission = (bool) $session->get('jkn_is_resubmission');
        $session->remove('jkn_is_resubmission');

        try {
            Services::notification()->notifyRegistrationSubmitted(
                $nik,
                $noKartu,
                $kelasRawat,
                $fktpNama,
                $kodeCabang,
                $isResubmission
            );
        } catch (\Throwable $e) {
            log_message('warning', 'Gagal kirim email tanda terima pendaftaran JKN: ' . $e->getMessage());
        }

        return redirect()->to('/dashboard/pendaftaran-jkn')->with(
            'success',
            'Pengajuan pendaftaran JKN berhasil dikirim ke Kantor Cabang pilihan Anda! Tanda terima telah dikirim ke email terdaftar.'
        );
    }

    public function ajukanUlang()
    {
        if ($res = $this->requireLogin('Pengajuan Ulang Pendaftaran')) {
            return $res;
        }

        $nik = (string) session()->get('nik');
        /** @var BaseConnection $db */
        $db = Database::connect();

        $verif = $db->table('verifikasi_pendaftaran')
            ->where('nik_pendaftar', $nik)
            ->orderBy('tgl_verifikasi', 'DESC')
            ->get()
            ->getRowArray();

        if (!$verif || ($verif['status_verifikasi'] ?? '') !== 'ditolak') {
            return redirect()->to('/dashboard/pendaftaran-jkn')->with('error', 'Pengajuan ulang hanya tersedia jika pendaftaran Anda sebelumnya ditolak.');
        }

        try {
            $db->transException(true)->transStart();

            if ($db->tableExists('pembayaran_iuran')) {
                $db->table('pembayaran_iuran')->where('nik_pendaftar', $nik)->delete();
            }
            $db->table('verifikasi_pendaftaran')->where('nik_pendaftar', $nik)->delete();
            $db->table('detail_faskes_peserta')->where('nik_peserta', $nik)->delete();
            $db->table('alamat_peserta')->where('nik_peserta', $nik)->delete();
            $db->table('pendaftar')->where('nik_pendaftar', $nik)->delete();

            $db->transComplete();
        } catch (\Throwable $e) {
            return redirect()->to('/dashboard/pendaftaran-jkn')->with('error', 'Gagal mereset pengajuan: ' . $e->getMessage());
        }

        session()->set('jkn_is_resubmission', true);

        return redirect()->to('/dashboard/pendaftaran-jkn')->with('success', 'Silakan perbaiki dan kirim ulang formulir pendaftaran Anda.');
    }

    public function ubahData()
    {
        if ($res = $this->requireLogin('Ubah Data Peserta')) {
            return $res;
        }

        /** @var BaseConnection $db */
        $db    = Database::connect();
        $nik   = (string) session()->get('nik');
        $state = $this->loadMembershipState($nik);

        $cabangList = $db->tableExists('kantor_cabang')
            ? $db->table('kantor_cabang')->orderBy('nama_cabang', 'ASC')->get()->getResultArray()
            : [];

        $kelasList = $db->table('kelas')->orderBy('iuran_perbulan', 'DESC')->get()->getResultArray();

        $kelurahanList = $db->table('kelurahan kel')
            ->select('kel.kode_kelurahan, kel.nama_kelurahan, kel.kode_pos, kec.kode_kecamatan, kec.nama_kecamatan, kab.kode_kab_kota, kab.nama_kab_kota, prov.kode_provinsi, prov.nama_provinsi')
            ->join('kecamatan kec', 'kec.kode_kecamatan = kel.kode_kecamatan', 'inner')
            ->join('kabupaten_kota kab', 'kab.kode_kab_kota = kec.kode_kab_kota', 'inner')
            ->join('provinsi prov', 'prov.kode_provinsi = kab.kode_provinsi', 'inner')
            ->orderBy('prov.nama_provinsi', 'ASC')
            ->orderBy('kab.nama_kab_kota', 'ASC')
            ->orderBy('kec.nama_kecamatan', 'ASC')
            ->orderBy('kel.nama_kelurahan', 'ASC')
            ->get()
            ->getResultArray();

        $faskesTk1 = $db->table('faskes')
            ->where('kode_faskes IS NOT NULL', null, false)
            ->where('jenis_faskes !=', 'dokter gigi')
            ->orderBy('nama_faskes', 'ASC')
            ->get()
            ->getResultArray();

        $faskesGigi = $db->table('faskes')
            ->where('kode_faskes IS NOT NULL', null, false)
            ->where('jenis_faskes', 'dokter gigi')
            ->orderBy('nama_faskes', 'ASC')
            ->get()
            ->getResultArray();

        return view('dashboard/ubah_data', array_merge($state, [
            'title'          => 'Ubah Data Peserta - Portal BPJS Kesehatan',
            'cabang_list'    => $cabangList,
            'kelas_list'     => $kelasList,
            'kelurahan_list' => $kelurahanList,
            'faskes_tk1'     => $faskesTk1,
            'faskes_gigi'    => $faskesGigi,
        ]));
    }

    public function updateDataPeserta()
    {
        if ($res = $this->requireLogin('Ubah Data Peserta')) {
            return $res;
        }

        $rules = [
            'no_hp'             => 'required|min_length[10]|max_length[20]',
            'status_pernikahan' => 'required|in_list[kawin,belum kawin,janda,duda]',
            'alamat_jalan'      => 'required|max_length[150]',
            'rt_rw'             => 'required|max_length[10]',
            'kode_kelurahan'    => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        /** @var BaseConnection $db */
        $db        = Database::connect();
        $nik       = (string) session()->get('nik');
        $state     = $this->loadMembershipState($nik);
        $pendaftar = $state['pendaftar'];

        if (!$pendaftar) {
            return redirect()->to('/dashboard/pendaftaran-jkn')->with('error', 'Anda belum terdaftar sebagai peserta JKN.');
        }

        $oldHp          = trim((string) ($pendaftar['no_hp'] ?? ''));
        $oldStatusNikah = strtolower(trim((string) ($pendaftar['status_pernikahan'] ?? '')));
        $oldCabang      = strtoupper(trim((string) ($pendaftar['kode_cabang'] ?? '')));
        $oldAlamatJalan = strtolower(trim((string) ($state['alamat_aktif']['alamat_jalan'] ?? '')));
        $oldRtRw        = trim((string) ($state['alamat_aktif']['rt_rw'] ?? ''));
        $oldKel         = trim((string) ($state['alamat_aktif']['kode_kelurahan'] ?? ''));

        $newHp          = trim((string) $this->request->getPost('no_hp'));
        $newStatusNikah = strtolower(trim((string) $this->request->getPost('status_pernikahan')));
        $newAlamatJalan = strtolower(trim((string) $this->request->getPost('alamat_jalan')));
        $newRtRw        = trim((string) $this->request->getPost('rt_rw'));

        $kelasLama      = trim((string) ($pendaftar['kelas_rawat'] ?? ''));
        $kelasBaru      = trim((string) $this->request->getPost('kelas_rawat'));
        $kodeKelBaru    = trim((string) $this->request->getPost('kode_kelurahan'));
        $kodeFaskesBaru = trim((string) $this->request->getPost('kode_faskes_tk1'));
        $kodeGigiBaru   = trim((string) $this->request->getPost('kode_faskes_gigi'));

        $kabLama    = (string) ($state['alamat_aktif']['kode_kab_kota'] ?? '');
        $kabBaruRow = $db->table('kelurahan kel')
            ->select('kec.kode_kab_kota')
            ->join('kecamatan kec', 'kec.kode_kecamatan = kel.kode_kecamatan', 'inner')
            ->where('kel.kode_kelurahan', $kodeKelBaru)
            ->get()
            ->getRowArray();
        $kabBaru          = (string) ($kabBaruRow['kode_kab_kota'] ?? '');
        $isPindahDomisili = ($kabLama !== '' && $kabBaru !== '' && $kabLama !== $kabBaru);

        $kelasRowNew = null;
        if ($kelasBaru !== '' && $kelasBaru !== $kelasLama) {
            if (!empty($state['is_menunggak'])) {
                return redirect()->back()->withInput()->with(
                    'error',
                    'Perubahan kelas perawatan tidak dapat dilakukan saat kepesertaan memiliki tunggakan iuran. Lunasi tunggakan terlebih dahulu.'
                );
            }

            if (!empty($state['pending_transactions'])) {
                return redirect()->back()->withInput()->with(
                    'error',
                    'Perubahan kelas perawatan ditahan sementara karena Anda masih memiliki transaksi Midtrans yang sedang menunggu pembayaran (pending).'
                );
            }

            if (!empty($state['has_ever_lunas']) && !empty($pendaftar['tgl_daftar'])) {
                $minUbahKelasTs = strtotime((string) $pendaftar['tgl_daftar'] . ' +1 year');
                if ($minUbahKelasTs > strtotime(date('Y-m-d'))) {
                    return redirect()->back()->withInput()->with(
                        'error',
                        'Sesuai ketentuan resmi BPJS Kesehatan, perubahan kelas perawatan hanya dapat dilakukan setelah terdaftar minimal 1 tahun (tersedia mulai ' . date('d M Y', $minUbahKelasTs) . ').'
                    );
                }
            }

            $kelasRowNew = $db->table('kelas')->where('kelas_rawat', $kelasBaru)->get()->getRowArray();
        }

        $faskesLama = $db->table('detail_faskes_peserta d')
            ->select('d.id_detail, d.kode_faskes, d.tgl_mulai')
            ->join('faskes f', 'f.kode_faskes = d.kode_faskes', 'inner')
            ->where('d.nik_peserta', $nik)
            ->where('d.tgl_selesai IS NULL', null, false)
            ->where('f.jenis_faskes !=', 'dokter gigi')
            ->get()
            ->getRowArray();

        if (
            $kodeFaskesBaru !== ''
            && $faskesLama
            && (string) $faskesLama['kode_faskes'] !== $kodeFaskesBaru
            && !empty($state['has_ever_lunas'])
            && !$isPindahDomisili
            && !empty($faskesLama['tgl_mulai'])
        ) {
            $minPindahFktpTs = strtotime((string) $faskesLama['tgl_mulai'] . ' +3 months');
            if ($minPindahFktpTs > strtotime(date('Y-m-d'))) {
                return redirect()->back()->withInput()->with(
                    'error',
                    'Sesuai ketentuan resmi BPJS Kesehatan, pemindahan FKTP dalam kota yang sama hanya dapat dilakukan minimal 3 bulan sejak terdaftar di FKTP sebelumnya (mulai ' . date('d M Y', $minPindahFktpTs) . '), kecuali Anda pindah domisili Kabupaten/Kota.'
                );
            }
        }

        $updatePendaftar = [
            'no_hp'             => $newHp,
            'status_pernikahan' => $newStatusNikah,
        ];

        if ($kelasRowNew) {
            $updatePendaftar['kelas_rawat'] = $kelasBaru;
        }

        $kodeCabang       = strtoupper(trim((string) $this->request->getPost('kode_cabang')));
        $newCabangApplied = '';
        if ($kodeCabang !== '' && $db->tableExists('kantor_cabang') && $db->fieldExists('kode_cabang', 'pendaftar')) {
            if ($db->table('kantor_cabang')->where('kode_cabang', $kodeCabang)->countAllResults() > 0) {
                $updatePendaftar['kode_cabang'] = $kodeCabang;
                $newCabangApplied               = $kodeCabang;
            }
        }

        $fktpChanged = false;
        $gigiChanged = false;

        try {
            $db->transException(true)->transStart();

            $db->table('pendaftar')->where('nik_pendaftar', $nik)->update($updatePendaftar);

            if ($kelasRowNew && $db->tableExists('pembayaran_iuran')) {
                $db->table('pembayaran_iuran')
                    ->where('nik_pendaftar', $nik)
                    ->where('status_pembayaran', 'belum bayar')
                    ->update([
                        'paket_program' => 'JKN-KIS (Kelas ' . strtoupper((string) $kelasRowNew['kelas_rawat']) . ')',
                        'nominal_iuran' => (int) $kelasRowNew['iuran_perbulan'],
                    ]);
            }

            $alamatRow = $db->table('alamat_peserta')
                ->where('nik_peserta', $nik)
                ->where('jenis_alamat', 'tempat tinggal')
                ->get()
                ->getRowArray();

            if ($alamatRow) {
                $db->table('alamat_peserta')->where('id_alamat', $alamatRow['id_alamat'])->update([
                    'alamat_jalan'   => $newAlamatJalan,
                    'rt_rw'          => $newRtRw,
                    'kode_kelurahan' => $kodeKelBaru,
                ]);
            }

            if ($kodeFaskesBaru !== '' && (!$faskesLama || (string) $faskesLama['kode_faskes'] !== $kodeFaskesBaru)) {
                $fktpChanged = true;
                if ($faskesLama) {
                    $db->table('detail_faskes_peserta')
                        ->where('id_detail', $faskesLama['id_detail'])
                        ->update(['tgl_selesai' => date('Y-m-d')]);
                }
                $db->table('detail_faskes_peserta')->insert([
                    'id_detail'   => 'df' . bin2hex(random_bytes(4)),
                    'nik_peserta' => $nik,
                    'kode_faskes' => $kodeFaskesBaru,
                    'tgl_mulai'   => date('Y-m-d'),
                    'tgl_selesai' => null,
                ]);
            }

            $gigiLama = $db->table('detail_faskes_peserta d')
                ->select('d.id_detail, d.kode_faskes')
                ->join('faskes f', 'f.kode_faskes = d.kode_faskes', 'inner')
                ->where('d.nik_peserta', $nik)
                ->where('d.tgl_selesai IS NULL', null, false)
                ->where('f.jenis_faskes', 'dokter gigi')
                ->get()
                ->getRowArray();

            if ($kodeGigiBaru === '') {
                if ($gigiLama) {
                    $gigiChanged = true;
                    $db->table('detail_faskes_peserta')
                        ->where('id_detail', $gigiLama['id_detail'])
                        ->update(['tgl_selesai' => date('Y-m-d')]);
                }
            } elseif (!$gigiLama || (string) $gigiLama['kode_faskes'] !== $kodeGigiBaru) {
                $gigiChanged = true;
                if ($gigiLama) {
                    $db->table('detail_faskes_peserta')
                        ->where('id_detail', $gigiLama['id_detail'])
                        ->update(['tgl_selesai' => date('Y-m-d')]);
                }
                $db->table('detail_faskes_peserta')->insert([
                    'id_detail'   => 'df' . bin2hex(random_bytes(4)),
                    'nik_peserta' => $nik,
                    'kode_faskes' => $kodeGigiBaru,
                    'tgl_mulai'   => date('Y-m-d'),
                    'tgl_selesai' => null,
                ]);
            }

            $db->transComplete();
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui data peserta: ' . $e->getMessage());
        }

        $changes = [];
        if ($newHp !== $oldHp) {
            $changes['Nomor HP'] = $newHp;
        }
        if ($newStatusNikah !== $oldStatusNikah) {
            $changes['Status Pernikahan'] = ucwords($newStatusNikah);
        }
        if ($kelasRowNew) {
            $changes['Kelas Perawatan'] = 'Kelas ' . strtoupper($kelasLama) . ' → Kelas ' . strtoupper($kelasBaru);
        }
        if ($newCabangApplied !== '' && $newCabangApplied !== $oldCabang) {
            $cbRow                    = $db->table('kantor_cabang')->select('nama_cabang')->where('kode_cabang', $newCabangApplied)->get()->getRowArray();
            $changes['Kantor Cabang'] = (string) ($cbRow['nama_cabang'] ?? $newCabangApplied);
        }
        if ($newAlamatJalan !== $oldAlamatJalan || $newRtRw !== $oldRtRw || $kodeKelBaru !== $oldKel) {
            $changes['Alamat Domisili'] = ucwords($newAlamatJalan) . ' RT/RW ' . $newRtRw;
        }
        if ($fktpChanged) {
            $fkRow                = $db->table('faskes')->select('nama_faskes')->where('kode_faskes', $kodeFaskesBaru)->get()->getRowArray();
            $changes['FKTP Umum'] = ucwords((string) ($fkRow['nama_faskes'] ?? $kodeFaskesBaru));
        }
        if ($gigiChanged) {
            if ($kodeGigiBaru === '') {
                $changes['Faskes Dokter Gigi'] = 'Tidak Dipilih / Dihapus';
            } else {
                $ggRow                         = $db->table('faskes')->select('nama_faskes')->where('kode_faskes', $kodeGigiBaru)->get()->getRowArray();
                $changes['Faskes Dokter Gigi'] = ucwords((string) ($ggRow['nama_faskes'] ?? $kodeGigiBaru));
            }
        }

        if (!empty($changes)) {
            try {
                Services::notification()->notifyParticipantDataUpdated($nik, $changes);
            } catch (\Throwable $e) {
                log_message('warning', 'Gagal kirim email konfirmasi perubahan data peserta: ' . $e->getMessage());
            }
        }

        return redirect()->to('/dashboard/ubah-data')->with('success', 'Perubahan data kepesertaan JKN berhasil disimpan dan disinkronkan ke Kartu KIS!');
    }

    public function skrining()
    {
        if ($res = $this->requireLogin('Skrining Riwayat Kesehatan')) {
            return $res;
        }

        $session = session();
        /** @var BaseConnection $db */
        $db          = Database::connect();
        $nik         = (string) $session->get('nik');
        $hasTable    = $db->tableExists('skrining_kesehatan');
        $riwayatList = $hasTable
            ? $db->table('skrining_kesehatan')->where('nik_peserta', $nik)->orderBy('id', 'DESC')->get()->getResultArray()
            : [];

        return view('dashboard/skrining', [
            'title'          => 'Skrining Riwayat Kesehatan - BPJS Kesehatan',
            'nama_lengkap'   => (string) ($session->get('nama_lengkap') ?? 'Peserta'),
            'nik'            => $nik,
            'has_table'      => $hasTable,
            'hasil_terakhir' => $riwayatList[0] ?? null,
            'riwayat'        => $riwayatList,
        ]);
    }

    public function simpanSkrining()
    {
        if ($res = $this->requireLogin('Skrining Riwayat Kesehatan')) {
            return $res;
        }

        /** @var BaseConnection $db */
        $db = Database::connect();
        if (!$db->tableExists('skrining_kesehatan')) {
            return redirect()->to('/dashboard/skrining')->with('error', 'Tabel skrining_kesehatan belum dibuat. Jalankan php spark migrate.');
        }

        $bb = (float) $this->request->getPost('berat_badan');
        $tb = (float) $this->request->getPost('tinggi_badan');

        if ($bb < 20 || $bb > 250 || $tb < 100 || $tb > 240) {
            return redirect()->back()->withInput()->with('error', 'Masukkan berat badan (20–250 kg) dan tinggi badan (100–240 cm) yang valid.');
        }

        $tinggiM    = $tb / 100;
        $imt        = round($bb / ($tinggiM * $tinggiM), 2);
        $diabetes   = $this->request->getPost('riwayat_diabetes') ? 1 : 0;
        $hipertensi = $this->request->getPost('riwayat_hipertensi') ? 1 : 0;
        $jantung    = $this->request->getPost('riwayat_jantung') ? 1 : 0;
        $ginjal     = $this->request->getPost('riwayat_ginjal') ? 1 : 0;
        $merokok    = $this->request->getPost('kebiasaan_merokok') ? 1 : 0;
        $aktivitas  = $this->request->getPost('kurang_aktivitas') ? 1 : 0;

        $skor = 0;
        if ($imt >= 27.0) {
            $skor += 20;
        } elseif ($imt >= 25.0) {
            $skor += 10;
        }
        $skor += ($diabetes * 20) + ($hipertensi * 20) + ($jantung * 20) + ($ginjal * 20) + ($merokok * 10) + ($aktivitas * 10);

        if ($skor >= 50) {
            $tingkat     = 'Risiko Tinggi';
            $rekomendasi = 'Disarankan segera melakukan konsultasi & pemeriksaan laboratorium lanjutan di FKTP terdaftar Anda melalui menu Antrean Online FKTP untuk pencegahan komplikasi Diabetes Mellitus, Hipertensi, Ginjal Kronis, atau Penyakit Jantung Koroner.';
        } elseif ($skor >= 25) {
            $tingkat     = 'Risiko Sedang';
            $rekomendasi = 'Perlu menjaga pola makan seimbang (kurangi gula, garam, lemak), rutin berolahraga minimal 30 menit per hari, serta jadwalkan pemeriksaan tekanan darah & gula darah berkala di FKTP terdaftar.';
        } else {
            $tingkat     = 'Risiko Rendah';
            $rekomendasi = 'Kondisi faktor risiko kesehatan Anda tergolong baik. Pertahankan gaya hidup sehat, cukup istirahat, dan lakukan skrining ulang secara berkala setiap tahun.';
        }

        $db->table('skrining_kesehatan')->insert([
            'nik_peserta'        => (string) session()->get('nik'),
            'berat_badan'        => $bb,
            'tinggi_badan'       => $tb,
            'imt'                => $imt,
            'riwayat_diabetes'   => $diabetes,
            'riwayat_hipertensi' => $hipertensi,
            'riwayat_jantung'    => $jantung,
            'riwayat_ginjal'     => $ginjal,
            'kebiasaan_merokok'  => $merokok,
            'kurang_aktivitas'   => $aktivitas,
            'skor_risiko'        => $skor,
            'tingkat_risiko'     => $tingkat,
            'rekomendasi'        => $rekomendasi,
            'tgl_skrining'       => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/dashboard/skrining')->with('success', 'Skrining Riwayat Kesehatan berhasil disimpan! Hasil analisis risiko Anda telah keluar.');
    }

    public function antrean()
    {
        if ($res = $this->requireLogin('Antrean Online FKTP')) {
            return $res;
        }

        /** @var BaseConnection $db */
        $db       = Database::connect();
        $nik      = (string) session()->get('nik');
        $state    = $this->loadMembershipState($nik);
        $hasTable = $db->tableExists('antrean_fktp');

        $riwayatAntrean = $hasTable
            ? $db->table('antrean_fktp')->where('nik_peserta', $nik)->orderBy('id', 'DESC')->get()->getResultArray()
            : [];

        $antreanAktif = null;
        foreach ($riwayatAntrean as $an) {
            if (($an['status_antrean'] ?? '') === 'Menunggu' && (string) ($an['tgl_kunjungan'] ?? '') >= date('Y-m-d')) {
                $antreanAktif = $an;
                break;
            }
        }

        return view('dashboard/antrean', array_merge($state, [
            'title'           => 'Pendaftaran Pelayanan (Antrean Online FKTP) - BPJS Kesehatan',
            'has_table'       => $hasTable,
            'antrean_aktif'   => $antreanAktif,
            'riwayat_antrean' => $riwayatAntrean,
        ]));
    }

    public function simpanAntrean()
    {
        if ($res = $this->requireLogin('Antrean Online FKTP')) {
            return $res;
        }

        /** @var BaseConnection $db */
        $db = Database::connect();
        if (!$db->tableExists('antrean_fktp')) {
            return redirect()->to('/dashboard/antrean')->with('error', 'Tabel antrean_fktp belum dibuat. Jalankan php spark migrate.');
        }

        $nik   = (string) session()->get('nik');
        $state = $this->loadMembershipState($nik);

        if (!empty($state['is_menunggak'])) {
            return redirect()->to('/dashboard/iuran')->with(
                'error',
                'Kartu KIS Anda sedang NONAKTIF SEMENTARA karena tunggakan ' . (int) $state['jumlah_tunggakan']
                . ' bulan (Rp ' . number_format((int) $state['total_tunggakan'], 0, ',', '.')
                . '). Lunasi tunggakan agar layanan Antrean Online FKTP aktif kembali.'
            );
        }

        if (!$state['is_aktif'] || empty($state['faskes_aktif'])) {
            return redirect()->to('/dashboard/antrean')->with('error', 'Pengambilan antrean online hanya tersedia untuk peserta JKN dengan status kepesertaan AKTIF.');
        }

        $poliValid = ['Poli Umum', 'Poli Gigi', 'Poli KIA / KB', 'Laboratorium'];
        $poli      = trim((string) $this->request->getPost('poli_tujuan'));
        $tgl       = trim((string) $this->request->getPost('tgl_kunjungan'));
        $keluhan   = trim((string) $this->request->getPost('keluhan'));

        if (!in_array($poli, $poliValid, true)) {
            return redirect()->back()->withInput()->with('error', 'Pilih poliklinik tujuan yang valid.');
        }
        if ($tgl < date('Y-m-d') || $tgl > date('Y-m-d', strtotime('+7 days'))) {
            return redirect()->back()->withInput()->with('error', 'Tanggal kunjungan harus antara hari ini sampai 7 hari ke depan.');
        }
        if (strlen($keluhan) < 5) {
            return redirect()->back()->withInput()->with('error', 'Tuliskan keluhan singkat minimal 5 karakter.');
        }

        $targetFaskes = $state['faskes_aktif'][0];
        foreach ($state['faskes_aktif'] as $fa) {
            $jenis = strtolower((string) ($fa['jenis_faskes'] ?? ''));
            if ($poli === 'Poli Gigi' && $jenis === 'dokter gigi') {
                $targetFaskes = $fa;
                break;
            }
            if ($poli !== 'Poli Gigi' && $jenis !== 'dokter gigi') {
                $targetFaskes = $fa;
                break;
            }
        }

        $kodeFaskes = (string) ($targetFaskes['kode_faskes'] ?? 'FKTP01');
        $namaFaskes = ucwords((string) ($targetFaskes['nama_faskes'] ?? 'FKTP Terdaftar'));

        $dup = $db->table('antrean_fktp')
            ->where('nik_peserta', $nik)
            ->where('tgl_kunjungan', $tgl)
            ->where('poli_tujuan', $poli)
            ->where('status_antrean', 'Menunggu')
            ->countAllResults();

        if ($dup > 0) {
            return redirect()->to('/dashboard/antrean')->with('error', 'Anda sudah memiliki nomor antrean aktif di ' . $poli . ' pada tanggal tersebut.');
        }

        $prefixMap = [
            'Poli Umum'     => 'A',
            'Poli Gigi'     => 'B',
            'Poli KIA / KB' => 'C',
            'Laboratorium'  => 'D',
        ];
        $prefix = $prefixMap[$poli] ?? 'A';

        $urutan = $db->table('antrean_fktp')
            ->where('kode_faskes', $kodeFaskes)
            ->where('poli_tujuan', $poli)
            ->where('tgl_kunjungan', $tgl)
            ->countAllResults() + 1;

        $nomorAntrean = $prefix . '-' . str_pad((string) $urutan, 3, '0', STR_PAD_LEFT);
        $kodeBooking  = 'JKN-' . date('Ymd', strtotime($tgl)) . '-' . strtoupper(bin2hex(random_bytes(3)));

        $db->table('antrean_fktp')->insert([
            'kode_booking'   => $kodeBooking,
            'nomor_antrean'  => $nomorAntrean,
            'nik_peserta'    => $nik,
            'kode_faskes'    => $kodeFaskes,
            'nama_faskes'    => $namaFaskes,
            'poli_tujuan'    => $poli,
            'tgl_kunjungan'  => $tgl,
            'keluhan'        => $keluhan,
            'status_antrean' => 'Menunggu',
            'created_at'     => date('Y-m-d H:i:s'),
        ]);

        try {
            Services::notification()->notifyAntreanTicket(
                $nik,
                $nomorAntrean,
                $namaFaskes,
                $poli,
                $tgl,
                $keluhan
            );
        } catch (\Throwable $e) {
            log_message('warning', 'Gagal kirim email tiket antrean FKTP: ' . $e->getMessage());
        }

        return redirect()->to('/dashboard/antrean')->with(
            'success',
            'Nomor antrean ' . $nomorAntrean . ' (' . $kodeBooking . ') di ' . $namaFaskes . ' berhasil diterbitkan! Bukti tiket juga telah dikirim ke email Anda.'
        );
    }

    public function batalAntrean(int|string $id)
    {
        if ($res = $this->requireLogin('Antrean Online FKTP')) {
            return $res;
        }

        /** @var BaseConnection $db */
        $db    = Database::connect();
        $nik   = (string) session()->get('nik');
        $idInt = (int) $id;

        if ($db->tableExists('antrean_fktp')) {
            $db->table('antrean_fktp')
                ->where('id', $idInt)
                ->where('nik_peserta', $nik)
                ->where('status_antrean', 'Menunggu')
                ->update(['status_antrean' => 'Dibatalkan']);
        }

        if ($this->request->isAJAX()) {
            return $this->jsonFeedback(true, 'Antrean layanan berhasil dibatalkan.', [
                'id'     => $idInt,
                'status' => 'Dibatalkan',
            ]);
        }

        return redirect()->to('/dashboard/antrean')->with('success', 'Antrean layanan berhasil dibatalkan.');
    }

    protected function renderRiwayatPage(string $activeTab)
    {
        if ($res = $this->requireLogin('Iuran, Autodebit & Riwayat Kepesertaan')) {
            return $res;
        }

        /** @var BaseConnection $db */
        $db    = Database::connect();
        $nik   = (string) session()->get('nik');
        $state = $this->loadMembershipState($nik);

        $riwayatVerif = $db->table('verifikasi_pendaftaran v')
            ->select('v.*, ptg.nama_petugas')
            ->join('petugas ptg', 'ptg.id_petugas = v.id_petugas_verifikator', 'left')
            ->where('v.nik_pendaftar', $nik)
            ->orderBy('v.tgl_verifikasi', 'DESC')
            ->get()
            ->getResultArray();

        $riwayatIuran = !empty($state['riwayat_tagihan'])
            ? $state['riwayat_tagihan']
            : ($db->tableExists('pembayaran_iuran')
                ? $db->table('pembayaran_iuran')->where('nik_pendaftar', $nik)->orderBy('tgl_terbit', 'DESC')->get()->getResultArray()
                : []);

        $riwayatKartu = $db->table('pencetakan_kartu c')
            ->select('c.*, ptg.nama_petugas')
            ->join('petugas ptg', 'ptg.id_petugas = c.id_petugas_pencetak', 'left')
            ->where('c.nik_pendaftar', $nik)
            ->orderBy('c.tgl_cetak', 'DESC')
            ->get()
            ->getResultArray();

        $riwayatPengaduan = $db->tableExists('pengaduan')
            ? $db->table('pengaduan')->where('nik', $nik)->orderBy('id', 'DESC')->get()->getResultArray()
            : [];

        $titles = [
            'semua' => 'Riwayat Kepesertaan & Layanan',
            'iuran' => 'Cek & Bayar Iuran JKN (Midtrans)',
            'kartu' => 'Lacak Pencetakan & Pengiriman Kartu KIS',
        ];

        return view('dashboard/riwayat', array_merge($state, [
            'title'             => ($titles[$activeTab] ?? 'Riwayat Kepesertaan') . ' - BPJS Kesehatan',
            'active_tab'        => $activeTab,
            'riwayat_verif'     => $riwayatVerif,
            'riwayat_iuran'     => $riwayatIuran,
            'riwayat_kartu'     => $riwayatKartu,
            'riwayat_pengaduan' => $riwayatPengaduan,
        ]));
    }

    public function riwayat()
    {
        return $this->renderRiwayatPage('semua');
    }

    public function iuranSaya()
    {
        return $this->renderRiwayatPage('iuran');
    }

    public function lacakKartu()
    {
        return $this->renderRiwayatPage('kartu');
    }

    public function simulasiRehab()
    {
        if ($res = $this->requireLogin('Simulasi Iuran JKN & Program REHAB')) {
            return $res;
        }

        return view('dashboard/simulasi_rehab', [
            'title' => 'Simulasi Iuran JKN & Program REHAB - BPJS Kesehatan',
        ]);
    }

    public function simulasiJht()
    {
        return redirect()->to('/dashboard/rehab');
    }
}