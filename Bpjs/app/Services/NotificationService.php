<?php

namespace App\Services;

use CodeIgniter\Database\BaseConnection;
use Config\Database;

class NotificationService
{
    public function __construct(
        protected ?BaseConnection $db = null
    ) {
    }

    protected function db(): BaseConnection
    {
        if ($this->db === null) {
            $this->db = Database::connect();
        }

        return $this->db;
    }

    /**
     * Menyimpan notifikasi eksplisit ke tabel notifikasi (muncul di widget melayang).
     */
    public function push(array $payload): bool
    {
        try {
            $db = $this->db();
            if (!$db->tableExists('notifikasi')) {
                return false;
            }

            $db->table('notifikasi')->insert([
                'target_role' => strtolower(trim((string) ($payload['target_role'] ?? 'user'))),
                'target_user' => isset($payload['target_user']) ? (int) $payload['target_user'] : null,
                'target_nik'  => !empty($payload['target_nik']) ? trim((string) $payload['target_nik']) : null,
                'kode_cabang' => !empty($payload['kode_cabang']) ? strtoupper(trim((string) $payload['kode_cabang'])) : null,
                'kategori'    => strtolower(trim((string) ($payload['kategori'] ?? 'sistem'))),
                'judul'       => mb_strimwidth((string) ($payload['judul'] ?? 'Notifikasi'), 0, 138, '...'),
                'pesan'       => mb_strimwidth((string) ($payload['pesan'] ?? ''), 0, 250, '...'),
                'tautan'      => !empty($payload['tautan']) ? (string) $payload['tautan'] : null,
                'is_read'     => 0,
                'created_at'  => date('Y-m-d H:i:s'),
            ]);

            return true;
        } catch (\Throwable $e) {
            log_message('error', 'NotificationService::push gagal: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Memeriksa apakah alamat email aktif/valid (bukan email dummy .local).
     */
    protected function isSendableEmail(string $email): bool
    {
        $email = strtolower(trim($email));
        return $email !== ''
            && filter_var($email, FILTER_VALIDATE_EMAIL) !== false
            && !str_ends_with($email, '.local');
    }

    /**
     * Mengambil data kontak (email, nama, user_id, no kartu) peserta berdasarkan NIK.
     */
    protected function resolveParticipantContact(string $nik): array
    {
        $nik = trim($nik);
        if ($nik === '') {
            return [
                'user_id'       => null,
                'nama'          => 'Peserta JKN',
                'email'         => '',
                'valid_email'   => false,
                'no_kartu_bpjs' => '-',
                'kelas_rawat'   => '3',
                'kode_cabang'   => '',
            ];
        }

        $db      = $this->db();
        $userRow = $db->tableExists('users')
            ? $db->table('users')->select('id, nama_lengkap, email')->where('nik', $nik)->get()->getRowArray()
            : null;
        $pendRow = $db->tableExists('pendaftar')
            ? $db->table('pendaftar')->select('nama_pendaftar, no_kartu_bpjs, kelas_rawat, kode_cabang')->where('nik_pendaftar', $nik)->get()->getRowArray()
            : null;

        $email = strtolower(trim((string) ($userRow['email'] ?? '')));

        return [
            'user_id'       => isset($userRow['id']) ? (int) $userRow['id'] : null,
            'nama'          => (string) ($pendRow['nama_pendaftar'] ?? $userRow['nama_lengkap'] ?? 'Peserta JKN'),
            'email'         => $email,
            'valid_email'   => $this->isSendableEmail($email),
            'no_kartu_bpjs' => (string) ($pendRow['no_kartu_bpjs'] ?? '-'),
            'kelas_rawat'   => strtoupper((string) ($pendRow['kelas_rawat'] ?? '3')),
            'kode_cabang'   => (string) ($pendRow['kode_cabang'] ?? ''),
        ];
    }

    /**
     * Mencari lokasi fisik file logo BPJS Kesehatan di folder public/assets/images.
     */
    protected function resolveLogoPath(): ?string
    {
        $candidates = [
            FCPATH . 'assets/images/BPJSL.png',
            ROOTPATH . 'public/assets/images/BPJSL.png',
            FCPATH . 'assets/images/bpjsl.png',
        ];

        foreach ($candidates as $path) {
            $real = realpath($path);
            if ($real !== false && is_file($real) && is_readable($real)) {
                return $real;
            }
        }

        return null;
    }

    /**
     * Pengirim email terpusat berformat surat resmi instansi BPJS Kesehatan
     * lengkap dengan inline logo (CID) agar tampil di Gmail meski dari localhost.
     */
    public function sendInstitutionalEmail(
        string $toEmail,
        string $subject,
        string $categoryLabel,
        string $headline,
        string $bodyHtml,
        ?string $ctaUrl = null,
        ?string $ctaLabel = null
    ): array {
        if (ENVIRONMENT === 'testing') {
            return ['ok' => false, 'error' => 'Pengiriman SMTP dilewati pada mode testing.'];
        }

        $toEmail = strtolower(trim($toEmail));
        if (!$this->isSendableEmail($toEmail)) {
            return ['ok' => false, 'error' => 'Alamat email penerima tidak valid atau menggunakan domain lokal.'];
        }

        try {
            $emailConfig  = config('Email');
            $emailService = \Config\Services::email();
            $emailService->clear(true);
            $emailService->setMailType('html');
            $emailService->setWordWrap(false);

            $fromEmail = trim((string) ($emailConfig->fromEmail ?: $emailConfig->SMTPUser));
            $fromName  = trim((string) ($emailConfig->fromName ?: 'BPJS Kesehatan'));
            if ($fromEmail !== '') {
                $emailService->setFrom($fromEmail, $fromName);
            }

            $logoRealPath = $this->resolveLogoPath();
            $logoBlock    = '<div style="font-size:16px; font-weight:700; color:#0252ad; letter-spacing:0.2px;">BPJS Kesehatan</div>';

            if ($logoRealPath !== null) {
                $attached = $emailService->attach($logoRealPath, 'inline');
                if ($attached !== false) {
                    $cid = $emailService->setAttachmentCID($logoRealPath);
                    if (is_string($cid) && $cid !== '') {
                        $logoBlock = '<img src="cid:' . esc($cid, 'attr') . '" alt="BPJS Kesehatan" height="40" style="display:block; height:40px; max-width:210px; width:auto; border:0;">';
                    }
                }
            }

            $ctaBlock = '';
            if (!empty($ctaUrl) && !empty($ctaLabel)) {
                $ctaBlock = '
                    <table role="presentation" cellspacing="0" cellpadding="0" border="0" style="margin:24px 0 8px 0;">
                        <tr>
                            <td style="border-radius:6px; background-color:#0252ad;">
                                <a href="' . esc($ctaUrl, 'attr') . '" target="_blank" style="display:inline-block; padding:11px 22px; font-family:Arial,Helvetica,sans-serif; font-size:13.5px; font-weight:700; color:#ffffff; text-decoration:none; border-radius:6px;">
                                    ' . esc($ctaLabel) . '
                                </a>
                            </td>
                        </tr>
                    </table>';
            }

            $tanggalKirim = date('d/m/Y H:i') . ' WIT';

            $html = '<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>' . esc($subject) . '</title>
</head>
<body style="margin:0; padding:0; background-color:#f3f5f8; font-family:Arial,Helvetica,sans-serif; color:#1e293b; -webkit-font-smoothing:antialiased;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#f3f5f8; padding:28px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellspacing="0" cellpadding="0" border="0" style="width:100%; max-width:600px; background-color:#ffffff; border:1px solid #dce3ec; border-radius:8px; overflow:hidden;">
                    <tr>
                        <td style="padding:0; font-size:0; line-height:0;">
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                                <tr>
                                    <td width="68%" height="4" style="background-color:#0252ad; font-size:0; line-height:0;">&nbsp;</td>
                                    <td width="32%" height="4" style="background-color:#0c8f4a; font-size:0; line-height:0;">&nbsp;</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:20px 28px 16px 28px; border-bottom:1px solid #e5ebf2; background-color:#ffffff;">
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                                <tr>
                                    <td align="left" valign="middle">' . $logoBlock . '</td>
                                    <td align="right" valign="middle" style="font-family:Arial,Helvetica,sans-serif; font-size:11px; color:#64748b; line-height:1.45;">
                                        <strong style="color:#0f172a; font-size:11.5px; text-transform:uppercase; letter-spacing:0.4px;">Layanan Digital JKN-KIS</strong><br>
                                        ' . esc($categoryLabel) . '
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:24px 28px 8px 28px;">
                            <h1 style="margin:0; font-family:Arial,Helvetica,sans-serif; font-size:18px; font-weight:700; color:#0f172a; line-height:1.35;">
                                ' . esc($headline) . '
                            </h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:10px 28px 24px 28px; font-family:Arial,Helvetica,sans-serif; font-size:14px; line-height:1.68; color:#334155;">
                            ' . $bodyHtml . '
                            ' . $ctaBlock . '
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:18px 28px; background-color:#f8fafc; border-top:1px solid #e5ebf2; font-family:Arial,Helvetica,sans-serif; font-size:12px; line-height:1.6; color:#64748b;">
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                                <tr>
                                    <td style="padding-bottom:8px; color:#334155;">
                                        <strong>BPJS Kesehatan &mdash; Layanan Kepesertaan JKN-KIS</strong><br>
                                        Care Center 24 Jam: <strong>165</strong> &nbsp;|&nbsp; PANDAWA WhatsApp: <strong>0811-8165-165</strong>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="font-size:11px; color:#64748b; border-top:1px solid #e2e8f0; padding-top:8px;">
                                        Pesan ini dikirim secara otomatis oleh sistem pada ' . esc($tanggalKirim) . '. Mohon tidak membalas email ini.
                                        Jika Anda tidak merasa melakukan permintaan terkait, abaikan pesan ini atau segera hubungi Care Center 165.
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>';

            $emailService->setTo($toEmail);
            $emailService->setSubject($subject);
            $emailService->setMessage($html);

            if ($emailService->send(false)) {
                return ['ok' => true, 'error' => ''];
            }

            return [
                'ok'    => false,
                'error' => $emailService->printDebugger(['headers']),
            ];
        } catch (\Throwable $e) {
            return [
                'ok'    => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Wrapper singkat untuk notifikasi email umum.
     */
    public function sendEmailNotice(
        string $toEmail,
        string $subject,
        string $headline,
        string $bodyHtml,
        ?string $ctaUrl = null,
        ?string $ctaLabel = null,
        string $categoryLabel = 'Pemberitahuan Kepesertaan'
    ): bool {
        $res = $this->sendInstitutionalEmail($toEmail, $subject, $categoryLabel, $headline, $bodyHtml, $ctaUrl, $ctaLabel);
        if (!$res['ok']) {
            if (ENVIRONMENT !== 'testing') {
                log_message('warning', 'Email notifikasi gagal ke ' . $toEmail . ': ' . $res['error']);
            }
            return false;
        }
        return true;
    }

    /**
     * Helper internal pembuat tabel detail key-value seragam.
     */
    protected function buildKeyValueTable(array $rows): string
    {
        $total = count($rows);
        $i     = 0;
        $trs   = '';

        foreach ($rows as $label => $value) {
            $i++;
            $border = ($i < $total) ? 'border-bottom:1px solid #e2e8f0;' : '';
            $trs   .= '
                <tr>
                    <td width="40%" style="padding:8px 14px; ' . $border . ' color:#475569;">' . esc((string) $label) . '</td>
                    <td style="padding:8px 14px; ' . $border . ' color:#0f172a; font-weight:600;">' . esc((string) $value) . '</td>
                </tr>';
        }

        return '<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin:16px 0; font-size:13px; border-collapse:collapse; background:#f8fafc; border:1px solid #e2e8f0; border-radius:6px;">' . $trs . '</table>';
    }

    // ==================== A. KEAMANAN & AUTENTIKASI ====================

    /**
     * OTP Registrasi & OTP Reset Kata Sandi.
     */
    public function sendOtpCode(
        string $toEmail,
        string $nama,
        string $otp,
        string $purpose,
        string $durationLabel
    ): array {
        $isReset       = ($purpose === 'reset');
        $subject       = $isReset
            ? '[BPJS Kesehatan] Kode Verifikasi (OTP) Pengaturan Ulang Kata Sandi'
            : '[BPJS Kesehatan] Kode Verifikasi (OTP) Pendaftaran Akun Portal JKN-KIS';
        $categoryLabel = $isReset ? 'Keamanan Akun' : 'Registrasi Kepesertaan';
        $headline      = $isReset ? 'Kode Verifikasi Pengaturan Ulang Kata Sandi' : 'Kode Verifikasi Pendaftaran Akun';
        $introText     = $isReset
            ? 'Kami menerima permintaan pengaturan ulang kata sandi untuk akun Portal Layanan JKN-KIS BPJS Kesehatan yang terdaftar dengan alamat email ini.'
            : 'Terima kasih telah melakukan pendaftaran akun pada Portal Layanan JKN-KIS BPJS Kesehatan. Untuk menyelesaikan proses verifikasi alamat email Anda, masukkan kode verifikasi di bawah ini.';
        $jenisLayanan  = $isReset ? 'Pengaturan Ulang Kata Sandi' : 'Verifikasi Pendaftaran Akun';

        $bodyHtml = '
            <p style="margin:0 0 14px 0;">Yth. Bapak/Ibu <strong style="color:#0f172a;">' . esc($nama) . '</strong>,</p>
            <p style="margin:0 0 18px 0;">' . esc($introText) . '</p>

            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin:18px 0; background-color:#f8fafc; border:1px solid #cbd5e1; border-radius:6px;">
                <tr>
                    <td align="center" style="padding:18px 16px;">
                        <div style="font-size:11px; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:1px; margin-bottom:8px;">
                            Kode Verifikasi Sekali Pakai (OTP)
                        </div>
                        <div style="font-family:\'Courier New\',Courier,monospace; font-size:30px; font-weight:700; color:#0f172a; letter-spacing:8px; padding:4px 0;">
                            ' . esc($otp) . '
                        </div>
                    </td>
                </tr>
            </table>

            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin:16px 0 18px 0; font-size:12.5px; color:#475569; border-collapse:collapse;">
                <tr>
                    <td width="38%" style="padding:6px 0; border-bottom:1px solid #eef2f6;">Jenis Layanan</td>
                    <td style="padding:6px 0; border-bottom:1px solid #eef2f6; color:#0f172a; font-weight:600;">' . esc($jenisLayanan) . '</td>
                </tr>
                <tr>
                    <td style="padding:6px 0; border-bottom:1px solid #eef2f6;">Masa Berlaku Kode</td>
                    <td style="padding:6px 0; border-bottom:1px solid #eef2f6; color:#0f172a; font-weight:600;">' . esc($durationLabel) . ' sejak email dikirim</td>
                </tr>
                <tr>
                    <td style="padding:6px 0;">Sifat Kode</td>
                    <td style="padding:6px 0; color:#b91c1c; font-weight:600;">Rahasia &mdash; Jangan dibagikan kepada siapa pun</td>
                </tr>
            </table>

            <p style="margin:0; font-size:13px; color:#475569;">
                Petugas BPJS Kesehatan tidak pernah meminta kode OTP, kata sandi, atau PIN Anda melalui telepon, WhatsApp, maupun email.
            </p>';

        return $this->sendInstitutionalEmail($toEmail, $subject, $categoryLabel, $headline, $bodyHtml);
    }

    /**
     * Konfirmasi akun baru selesai verifikasi OTP & aktif.
     */
    public function notifyAccountCreated(int $userId, string $nik, string $nama, string $email): bool
    {
        $this->push([
            'target_role' => 'user',
            'target_user' => $userId > 0 ? $userId : null,
            'target_nik'  => $nik,
            'kategori'    => 'sistem',
            'judul'       => 'Akun Portal JKN-KIS Aktif',
            'pesan'       => 'Selamat datang, ' . $nama . '. Akun Anda berhasil diverifikasi. Lanjutkan pendaftaran kepesertaan JKN-KIS di menu Pendaftaran.',
            'tautan'      => 'dashboard/pendaftaran-jkn',
        ]);

        if (!$this->isSendableEmail($email)) {
            return false;
        }

        $tableHtml = $this->buildKeyValueTable([
            'Nama Lengkap'   => $nama,
            'NIK Terdaftar'  => $nik,
            'Alamat Email'   => strtolower(trim($email)),
            'Waktu Aktivasi' => date('d/m/Y H:i') . ' WIT',
            'Status Akun'    => 'Aktif & Terverifikasi',
        ]);

        $bodyHtml = '
            <p style="margin:0 0 14px 0;">Yth. Bapak/Ibu <strong style="color:#0f172a;">' . esc($nama) . '</strong>,</p>
            <p style="margin:0 0 16px 0;">
                Alamat email Anda telah berhasil diverifikasi dan akun Portal Layanan JKN-KIS BPJS Kesehatan Anda kini berstatus <strong style="color:#15803d;">AKTIF</strong>.
            </p>
            ' . $tableHtml . '
            <p style="margin:0; font-size:13px; color:#475569;">
                Silakan masuk menggunakan NIK atau email terdaftar Anda untuk melengkapi formulir pendaftaran kepesertaan JKN-KIS dan memantau layanan secara daring.
            </p>';

        return $this->sendEmailNotice(
            $email,
            '[BPJS Kesehatan] Akun Portal Layanan JKN-KIS Berhasil Dibuat',
            'Pendaftaran Akun Berhasil & Aktif',
            $bodyHtml,
            base_url('login'),
            'Masuk ke Portal JKN-KIS',
            'Registrasi Kepesertaan'
        );
    }

    /**
     * [1 & 2] Konfirmasi keamanan setelah kata sandi berhasil diatur ulang (OTP) atau diganti dari Profil.
     */
    public function notifyPasswordChanged(
        int $userId,
        string $nik,
        string $nama,
        string $email,
        string $role = 'user',
        string $source = 'profil'
    ): bool {
        $role       = strtolower(trim($role)) ?: 'user';
        $isReset    = ($source === 'reset');
        $metodeText = $isReset ? 'Pengaturan Ulang via OTP Email' : 'Perubahan Sandi di Menu Profil';
        $tautan     = match ($role) {
            'admin'   => 'admin/dashboard',
            'petugas' => 'petugas/profil',
            default   => 'dashboard/profil',
        };

        $this->push([
            'target_role' => $role,
            'target_user' => $userId > 0 ? $userId : null,
            'target_nik'  => $nik,
            'kategori'    => 'sistem',
            'judul'       => $isReset ? 'Kata Sandi Berhasil Diatur Ulang' : 'Kata Sandi Akun Diperbarui',
            'pesan'       => 'Kata sandi akun Anda diperbarui melalui ' . $metodeText . ' pada ' . date('d M Y H:i') . '.',
            'tautan'      => $tautan,
        ]);

        if (!$this->isSendableEmail($email)) {
            return false;
        }

        $tableHtml = $this->buildKeyValueTable([
            'Nama Akun'       => $nama,
            'NIK'             => $nik !== '' ? $nik : '-',
            'Metode Perubahan'=> $metodeText,
            'Waktu Perubahan' => date('d/m/Y H:i') . ' WIT',
        ]);

        $loginUrl = ($role === 'admin') ? base_url('portal-admin/login') : base_url('login');
        $bodyHtml = '
            <p style="margin:0 0 14px 0;">Yth. Bapak/Ibu <strong style="color:#0f172a;">' . esc($nama) . '</strong>,</p>
            <p style="margin:0 0 16px 0;">
                Kami memberitahukan bahwa kata sandi untuk akun Portal Layanan JKN-KIS BPJS Kesehatan Anda telah berhasil diperbarui.
            </p>
            ' . $tableHtml . '
            <p style="margin:0; font-size:13px; color:#b91c1c;">
                <strong>Peringatan Keamanan:</strong> Apabila Anda tidak merasa melakukan perubahan kata sandi ini, segera lakukan pengaturan ulang kata sandi dan hubungi BPJS Kesehatan Care Center 165.
            </p>';

        return $this->sendEmailNotice(
            $email,
            '[BPJS Kesehatan] Pemberitahuan Perubahan Kata Sandi Akun',
            $isReset ? 'Kata Sandi Berhasil Diatur Ulang' : 'Kata Sandi Akun Telah Diperbarui',
            $bodyHtml,
            $loginUrl,
            'Masuk ke Portal JKN-KIS',
            'Keamanan Akun'
        );
    }

    /**
     * [3] Pemberitahuan saat akun dinonaktifkan atau diaktifkan kembali oleh Administrator.
     */
    public function notifyAccountStatusChanged(
        int $userId,
        string $nik,
        string $nama,
        string $email,
        bool $isActive
    ): bool {
        $this->push([
            'target_role' => 'user',
            'target_user' => $userId > 0 ? $userId : null,
            'target_nik'  => $nik,
            'kategori'    => 'sistem',
            'judul'       => $isActive ? 'Akses Akun Diaktifkan Kembali' : 'Akses Akun Dinonaktifkan',
            'pesan'       => $isActive
                ? 'Administrator telah mengaktifkan kembali akses akun Portal JKN-KIS Anda.'
                : 'Akses akun Portal JKN-KIS Anda dinonaktifkan sementara oleh Administrator.',
            'tautan'      => 'dashboard/profil',
        ]);

        if (!$this->isSendableEmail($email)) {
            return false;
        }

        $tableHtml = $this->buildKeyValueTable([
            'Nama Lengkap'   => $nama,
            'NIK'            => $nik,
            'Status Akses'   => $isActive ? 'AKTIF (Dapat Masuk Portal)' : 'NONAKTIF SEMENTARA',
            'Waktu Pembaruan'=> date('d/m/Y H:i') . ' WIT',
        ]);

        $intro = $isActive
            ? 'Akses akun Portal Layanan JKN-KIS BPJS Kesehatan Anda telah <strong>diaktifkan kembali</strong> oleh Administrator. Anda dapat kembali masuk dan mengakses seluruh layanan kepesertaan.'
            : 'Akses akun Portal Layanan JKN-KIS BPJS Kesehatan Anda saat ini <strong>dinonaktifkan sementara</strong> oleh Administrator. Untuk informasi lebih lanjut atau pengaktifan kembali, silakan hubungi Care Center 165 atau Kantor Cabang terdekat.';

        $bodyHtml = '
            <p style="margin:0 0 14px 0;">Yth. Bapak/Ibu <strong style="color:#0f172a;">' . esc($nama) . '</strong>,</p>
            <p style="margin:0 0 16px 0;">' . $intro . '</p>
            ' . $tableHtml;

        return $this->sendEmailNotice(
            $email,
            $isActive
                ? '[BPJS Kesehatan] Pemberitahuan Pengaktifan Kembali Akun Portal'
                : '[BPJS Kesehatan] Pemberitahuan Penonaktifan Akses Akun Portal',
            $isActive ? 'Akses Akun Portal Diaktifkan Kembali' : 'Akses Akun Portal Dinonaktifkan Sementara',
            $bodyHtml,
            $isActive ? base_url('login') : null,
            $isActive ? 'Masuk ke Portal JKN-KIS' : null,
            'Status Akun'
        );
    }

    // ==================== B. SIKLUS KEPESERTAAN & LAYANAN JKN-KIS ====================

    /**
     * [4] Tanda terima saat formulir pendaftaran kepesertaan JKN / pengajuan ulang dikirim peserta.
     */
    public function notifyRegistrationSubmitted(
        string $nik,
        string $noKartu,
        string $kelasRawat,
        string $faskesNama,
        string $kodeCabang = '',
        bool $isResubmission = false
    ): bool {
        $contact = $this->resolveParticipantContact($nik);

        $this->push([
            'target_role' => 'user',
            'target_user' => $contact['user_id'],
            'target_nik'  => $nik,
            'kategori'    => 'kyc',
            'judul'       => $isResubmission ? 'Pengajuan Ulang KYC Terkirim' : 'Pendaftaran JKN-KIS Diterima Sistem',
            'pesan'       => 'Berkas kepesertaan Anda (Kelas ' . strtoupper($kelasRawat) . ') sedang menunggu verifikasi petugas kantor cabang.',
            'tautan'      => 'dashboard/pendaftaran-jkn',
        ]);

        // Beri tahu petugas cabang di widget melayang
        $this->push([
            'target_role' => 'petugas',
            'kode_cabang' => $kodeCabang !== '' ? $kodeCabang : $contact['kode_cabang'],
            'target_nik'  => $nik,
            'kategori'    => 'kyc',
            'judul'       => $isResubmission ? 'Berkas Pengajuan Ulang Masuk' : 'Pendaftar JKN Baru Masuk',
            'pesan'       => ucwords($contact['nama']) . ' (' . $nik . ') menunggu verifikasi berkas KYC.',
            'tautan'      => 'petugas/verifikasi?q=' . urlencode($nik),
        ]);

        if (!$contact['valid_email']) {
            return false;
        }

        $tableHtml = $this->buildKeyValueTable([
            'Nama Peserta'        => ucwords($contact['nama']),
            'NIK'                 => $nik,
            'No. Kartu Sementara' => $noKartu !== '' ? $noKartu : $contact['no_kartu_bpjs'],
            'Kelas Perawatan'     => 'Kelas ' . strtoupper($kelasRawat) . ' (PBPU / Mandiri)',
            'FKTP Pilihan'        => $faskesNama !== '' ? $faskesNama : '-',
            'Status Berkas'       => 'Menunggu Verifikasi Petugas Cabang',
        ]);

        $intro = $isResubmission
            ? 'Perbaikan data dan pengajuan ulang berkas pendaftaran kepesertaan JKN-KIS Anda telah kami terima dan masuk kembali ke antrean pemeriksaan petugas.'
            : 'Formulir pendaftaran kepesertaan Program Jaminan Kesehatan Nasional (JKN-KIS) Anda telah kami terima dan saat ini sedang dalam tahap pemeriksaan berkas (KYC) oleh petugas kantor cabang.';

        $bodyHtml = '
            <p style="margin:0 0 14px 0;">Yth. Bapak/Ibu <strong style="color:#0f172a;">' . esc(ucwords($contact['nama'])) . '</strong>,</p>
            <p style="margin:0 0 16px 0;">' . $intro . '</p>
            ' . $tableHtml . '
            <p style="margin:0; font-size:13px; color:#475569;">
                Kami akan mengirimkan pemberitahuan email otomatis begitu proses verifikasi selesai beserta informasi penerbitan tagihan iuran pertama (masa tunggu H+14).
            </p>';

        return $this->sendEmailNotice(
            $contact['email'],
            $isResubmission
                ? '[BPJS Kesehatan] Tanda Terima Pengajuan Ulang Berkas JKN-KIS'
                : '[BPJS Kesehatan] Tanda Terima Pendaftaran Kepesertaan JKN-KIS',
            $isResubmission ? 'Pengajuan Ulang Berkas Berhasil Diterima' : 'Tanda Terima Pendaftaran Kepesertaan JKN-KIS',
            $bodyHtml,
            base_url('dashboard/pendaftaran-jkn'),
            'Pantau Status Verifikasi',
            'Pendaftaran Kepesertaan'
        );
    }

    /**
     * Hasil verifikasi berkas KYC (diterima / ditolak).
     */
    public function notifyKycResult(string $nik, string $status, string $catatan = '', ?array $bill = null): bool
    {
        $contact    = $this->resolveParticipantContact($nik);
        $isApproved = strtolower(trim($status)) === 'diterima';

        $this->push([
            'target_role' => 'user',
            'target_user' => $contact['user_id'],
            'target_nik'  => $nik,
            'kategori'    => 'kyc',
            'judul'       => $isApproved ? 'Verifikasi Berkas KYC Disetujui' : 'Berkas KYC Perlu Perbaikan',
            'pesan'       => $isApproved
                ? 'Pendaftaran JKN-KIS Anda disetujui. Tagihan iuran pertama telah diterbitkan sesuai ketentuan masa tunggu H+14.'
                : 'Berkas pendaftaran ditolak: ' . ($catatan !== '' ? $catatan : 'Silakan periksa kembali data Anda dan ajukan ulang.'),
            'tautan'      => $isApproved ? 'dashboard/iuran' : 'dashboard/pendaftaran-jkn',
        ]);

        if (!$contact['valid_email']) {
            return false;
        }

        if ($isApproved) {
            $kodeVa       = (string) ($bill['kode_iuran'] ?? '-');
            $nominal      = (int) ($bill['nominal_iuran'] ?? 35000);
            $tglBisaBayar = !empty($bill['tgl_bisa_bayar'])
                ? date('d/m/Y', strtotime((string) $bill['tgl_bisa_bayar']))
                : date('d/m/Y', strtotime('+14 days'));
            $jatuhTempo   = !empty($bill['jatuh_tempo'])
                ? date('d/m/Y', strtotime((string) $bill['jatuh_tempo']))
                : date('d/m/Y', strtotime('+30 days'));

            $tableHtml = $this->buildKeyValueTable([
                'NIK Peserta'               => $nik,
                'Kelas Perawatan'           => 'Kelas ' . $contact['kelas_rawat'] . ' (PBPU / Mandiri)',
                'Kode Iuran / VA'           => $kodeVa,
                'Nominal Iuran Pertama'     => 'Rp ' . number_format($nominal, 0, ',', '.'),
                'Jadwal Mulai Bayar (H+14)' => $tglBisaBayar,
                'Batas Akhir Pembayaran'    => $jatuhTempo,
            ]);

            $bodyHtml = '
                <p style="margin:0 0 14px 0;">Yth. Bapak/Ibu <strong style="color:#0f172a;">' . esc(ucwords($contact['nama'])) . '</strong>,</p>
                <p style="margin:0 0 16px 0;">
                    Berkas pendaftaran kepesertaan Program Jaminan Kesehatan Nasional (JKN-KIS) Anda telah selesai diperiksa dan dinyatakan <strong style="color:#15803d;">DISETUJUI</strong> oleh petugas kantor cabang.
                </p>
                ' . $tableHtml . '
                <p style="margin:0; font-size:13px; color:#475569;">
                    Sesuai ketentuan resmi BPJS Kesehatan, pembayaran iuran pertama dapat dilakukan mulai 14 hari kalender sejak tanggal verifikasi. Kartu KIS akan aktif otomatis segera setelah pembayaran terverifikasi.
                </p>';

            return $this->sendEmailNotice(
                $contact['email'],
                '[BPJS Kesehatan] Verifikasi Pendaftaran JKN-KIS Disetujui',
                'Verifikasi Berkas Kepesertaan Disetujui',
                $bodyHtml,
                base_url('dashboard/iuran'),
                'Lihat Rincian Iuran Saya',
                'Verifikasi Kepesertaan'
            );
        }

        $alasan   = $catatan !== '' ? $catatan : 'Data atau kelengkapan pendaftaran belum sesuai dengan ketentuan yang berlaku.';
        $bodyHtml = '
            <p style="margin:0 0 14px 0;">Yth. Bapak/Ibu <strong style="color:#0f172a;">' . esc(ucwords($contact['nama'])) . '</strong>,</p>
            <p style="margin:0 0 16px 0;">
                Hasil pemeriksaan berkas pendaftaran kepesertaan JKN-KIS atas NIK <strong>' . esc($nik) . '</strong> saat ini belum dapat disetujui dan memerlukan perbaikan data.
            </p>
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin:16px 0; background:#fef2f2; border:1px solid #fecaca; border-radius:6px;">
                <tr>
                    <td style="padding:12px 16px; font-size:13px; color:#991b1b;">
                        <strong>Catatan Petugas Verifikator:</strong><br>
                        ' . nl2br(esc($alasan)) . '
                    </td>
                </tr>
            </table>
            <p style="margin:0; font-size:13px; color:#475569;">
                Silakan masuk ke Portal Layanan JKN-KIS untuk memperbaiki data pendaftaran Anda dan mengajukannya kembali tanpa perlu membuat akun baru.
            </p>';

        return $this->sendEmailNotice(
            $contact['email'],
            '[BPJS Kesehatan] Pemberitahuan Perbaikan Berkas Pendaftaran JKN-KIS',
            'Berkas Pendaftaran Memerlukan Perbaikan',
            $bodyHtml,
            base_url('dashboard/pendaftaran-jkn'),
            'Perbaiki & Ajukan Ulang',
            'Verifikasi Kepesertaan'
        );
    }

    /**
     * Konfirmasi pelunasan iuran Midtrans (settlement).
     */
    public function notifyPaymentSuccess(
        string $nik,
        string $orderId,
        int $grossAmount,
        array $periodes,
        string $channel,
        string $paidAt
    ): bool {
        $contact    = $this->resolveParticipantContact($nik);
        $periodeStr = !empty($periodes) ? implode(', ', $periodes) : date('Y-m');

        $this->push([
            'target_role' => 'user',
            'target_user' => $contact['user_id'],
            'target_nik'  => $nik,
            'kategori'    => 'iuran',
            'judul'       => 'Pembayaran Iuran Lunas (Rp ' . number_format($grossAmount, 0, ',', '.') . ')',
            'pesan'       => 'Order ' . $orderId . ' (' . $periodeStr . ') telah lunas via ' . ($channel ?: 'Payment Gateway') . '. Kartu KIS aktif.',
            'tautan'      => 'dashboard/iuran',
        ]);

        if (!$contact['valid_email']) {
            return false;
        }

        $paidFmt   = strtotime($paidAt) ? date('d/m/Y H:i', strtotime($paidAt)) . ' WIT' : $paidAt;
        $tableHtml = $this->buildKeyValueTable([
            'No. Referensi / Order' => $orderId,
            'No. Kartu KIS'         => $contact['no_kartu_bpjs'],
            'Periode Terbayar'      => $periodeStr,
            'Kanal Pembayaran'      => $channel !== '' ? $channel : 'Payment Gateway',
            'Waktu Pelunasan'       => $paidFmt,
            'Total Dibayarkan'      => 'Rp ' . number_format($grossAmount, 0, ',', '.') . ' (LUNAS)',
        ]);

        $bodyHtml = '
            <p style="margin:0 0 14px 0;">Yth. Bapak/Ibu <strong style="color:#0f172a;">' . esc(ucwords($contact['nama'])) . '</strong>,</p>
            <p style="margin:0 0 16px 0;">
                Terima kasih telah menunaikan kewajiban iuran Program JKN-KIS. Pembayaran Anda telah diterima dan diverifikasi secara otomatis oleh sistem.
            </p>
            ' . $tableHtml . '
            <p style="margin:0; font-size:13px; color:#475569;">
                Status kepesertaan JKN-KIS Anda kini tercatat aktif. Anda dapat mengakses layanan fasilitas kesehatan dan melihat riwayat iuran melalui portal peserta.
            </p>';

        return $this->sendEmailNotice(
            $contact['email'],
            '[BPJS Kesehatan] Konfirmasi Pembayaran Iuran JKN-KIS Lunas (' . $orderId . ')',
            'Pembayaran Iuran JKN-KIS Berhasil Diterima',
            $bodyHtml,
            base_url('dashboard/iuran'),
            'Buka Riwayat Iuran',
            'Konfirmasi Pembayaran'
        );
    }

    /**
     * [5] Peringatan otomatis saat Kartu KIS berubah menjadi NONAKTIF (Menunggak).
     * Dilengkapi anti-spam: maksimal 1 email per peserta per bulan.
     */
    public function notifyMembershipSuspended(string $nik, int $jumlahTunggakan, int $totalTunggakan): bool
    {
        $nik = trim($nik);
        if ($nik === '' || $jumlahTunggakan <= 0) {
            return false;
        }

        $db          = $this->db();
        $suspendTag  = 'Kartu KIS Nonaktif ' . date('Y-m');
        $hasNotifTbl = $db->tableExists('notifikasi');

        if ($hasNotifTbl) {
            $alreadySent = $db->table('notifikasi')
                ->where('target_nik', $nik)
                ->where('kategori', 'suspended_iuran')
                ->where('judul', $suspendTag)
                ->countAllResults() > 0;
            if ($alreadySent) {
                return false;
            }
        }

        $contact = $this->resolveParticipantContact($nik);

        $this->push([
            'target_role' => 'user',
            'target_user' => $contact['user_id'],
            'target_nik'  => $nik,
            'kategori'    => 'suspended_iuran',
            'judul'       => $suspendTag,
            'pesan'       => 'Status Kartu KIS nonaktif sementara akibat tunggakan ' . $jumlahTunggakan . ' bulan (Rp ' . number_format($totalTunggakan, 0, ',', '.') . '). Lunasi untuk reaktivasi.',
            'tautan'      => 'dashboard/iuran',
        ]);

        if (!$contact['valid_email']) {
            return false;
        }

        $tableHtml = $this->buildKeyValueTable([
            'Nama Peserta'        => ucwords($contact['nama']),
            'No. Kartu KIS'       => $contact['no_kartu_bpjs'],
            'Status Kepesertaan'  => 'NONAKTIF SEMENTARA (MENUNGGAK)',
            'Jumlah Bulan Tunggak'=> $jumlahTunggakan . ' Bulan',
            'Total Tunggakan'     => 'Rp ' . number_format($totalTunggakan, 0, ',', '.'),
        ]);

        $bodyHtml = '
            <p style="margin:0 0 14px 0;">Yth. Bapak/Ibu <strong style="color:#0f172a;">' . esc(ucwords($contact['nama'])) . '</strong>,</p>
            <p style="margin:0 0 16px 0;">
                Status kepesertaan JKN-KIS Anda saat ini berubah menjadi <strong style="color:#b91c1c;">NONAKTIF SEMENTARA</strong> karena terdapat tunggakan iuran bulanan yang melewati batas jatuh tempo. Selama status nonaktif, layanan pendaftaran antrean FKTP terkunci sementara.
            </p>
            ' . $tableHtml . '
            <p style="margin:0; font-size:13px; color:#475569;">
                Anda tidak perlu mendaftar ulang. Begitu seluruh tunggakan dilunasi melalui kanal pembayaran di Portal JKN-KIS, Kartu KIS Anda akan aktif kembali secara otomatis.
            </p>';

        return $this->sendEmailNotice(
            $contact['email'],
            '[BPJS Kesehatan] Pemberitahuan Penonaktifan Sementara Kartu KIS (Tunggakan Iuran)',
            'Status Kartu KIS Nonaktif Sementara',
            $bodyHtml,
            base_url('dashboard/iuran'),
            'Lunasi Tunggakan Sekarang',
            'Status Kepesertaan'
        );
    }

    /**
     * [6] Konfirmasi arsip perubahan data peserta (Kelas Rawat, FKTP, Dokter Gigi, Domisili, No. HP).
     */
    public function notifyParticipantDataUpdated(string $nik, array $changes): bool
    {
        if (empty($changes)) {
            return false;
        }

        $contact = $this->resolveParticipantContact($nik);

        $this->push([
            'target_role' => 'user',
            'target_user' => $contact['user_id'],
            'target_nik'  => $nik,
            'kategori'    => 'sistem',
            'judul'       => 'Perubahan Data Kepesertaan Disimpan',
            'pesan'       => 'Data kepesertaan Anda (' . implode(', ', array_keys($changes)) . ') telah berhasil diperbarui.',
            'tautan'      => 'dashboard/ubah-data',
        ]);

        if (!$contact['valid_email']) {
            return false;
        }

        $rows = array_merge([
            'NIK Peserta'     => $nik,
            'No. Kartu KIS'   => $contact['no_kartu_bpjs'],
            'Waktu Pembaruan' => date('d/m/Y H:i') . ' WIT',
        ], $changes);

        $bodyHtml = '
            <p style="margin:0 0 14px 0;">Yth. Bapak/Ibu <strong style="color:#0f172a;">' . esc(ucwords($contact['nama'])) . '</strong>,</p>
            <p style="margin:0 0 16px 0;">
                Permintaan pembaruan data kepesertaan JKN-KIS Anda telah berhasil disimpan ke dalam sistem dengan rincian sebagai berikut:
            </p>
            ' . $this->buildKeyValueTable($rows) . '
            <p style="margin:0; font-size:13px; color:#475569;">
                Apabila Anda tidak merasa mengajukan perubahan data tersebut, segera hubungi BPJS Kesehatan Care Center 165.
            </p>';

        return $this->sendEmailNotice(
            $contact['email'],
            '[BPJS Kesehatan] Konfirmasi Perubahan Data Kepesertaan JKN-KIS',
            'Perubahan Data Kepesertaan Berhasil Disimpan',
            $bodyHtml,
            base_url('dashboard/ubah-data'),
            'Lihat Data Kepesertaan',
            'Perubahan Data Peserta'
        );
    }

    /**
     * Update status Kartu KIS fisik (Dicetak / Dikirim via Kurir / Diterima Peserta).
     */
    public function notifyCardStatus(string $nik, string $statusCetak): bool
    {
        $contact = $this->resolveParticipantContact($nik);
        $stLower = strtolower(trim($statusCetak));

        $statusLabel = match ($stLower) {
            'dikirim via kurir' => 'Dikirim via Kurir',
            'diterima peserta'  => 'Diterima Peserta',
            default             => 'Sedang Dicetak',
        };

        $descText = match ($stLower) {
            'dikirim via kurir' => 'Kartu Indonesia Sehat (KIS) fisik Anda telah selesai dicetak dan saat ini sedang dalam proses pengiriman melalui kurir menuju alamat domisili terdaftar.',
            'diterima peserta'  => 'Pengiriman Kartu Indonesia Sehat (KIS) fisik Anda telah tercatat selesai dan diterima oleh peserta/keluarga.',
            default             => 'Kartu Indonesia Sehat (KIS) fisik Anda telah masuk antrean dan sedang diproses pencetakannya oleh Kantor Cabang BPJS Kesehatan.',
        };

        $this->push([
            'target_role' => 'user',
            'target_user' => $contact['user_id'],
            'target_nik'  => $nik,
            'kategori'    => 'kartu',
            'judul'       => 'Status Kartu KIS Fisik: ' . $statusLabel,
            'pesan'       => $descText,
            'tautan'      => 'dashboard/lacak-kartu',
        ]);

        if (!$contact['valid_email']) {
            return false;
        }

        $tableHtml = $this->buildKeyValueTable([
            'NIK Peserta'   => $nik,
            'No. Kartu KIS' => $contact['no_kartu_bpjs'],
            'Status Terkini'=> $statusLabel,
            'Tanggal Update'=> date('d/m/Y H:i') . ' WIT',
        ]);

        $bodyHtml = '
            <p style="margin:0 0 14px 0;">Yth. Bapak/Ibu <strong style="color:#0f172a;">' . esc(ucwords($contact['nama'])) . '</strong>,</p>
            <p style="margin:0 0 16px 0;">' . esc($descText) . '</p>
            ' . $tableHtml . '
            <p style="margin:0; font-size:13px; color:#475569;">
                Selama menunggu kartu fisik tiba, Anda tetap dapat menggunakan <strong>Kartu KIS Digital</strong> pada dashboard peserta maupun menunjukkan NIK KTP saat berobat di Fasilitas Kesehatan.
            </p>';

        return $this->sendEmailNotice(
            $contact['email'],
            '[BPJS Kesehatan] Pembaruan Status Kartu KIS Fisik (' . $statusLabel . ')',
            'Pembaruan Pengiriman Kartu KIS Fisik',
            $bodyHtml,
            base_url('dashboard/lacak-kartu'),
            'Lacak Status Kartu Fisik',
            'Layanan Kartu KIS'
        );
    }

    /**
     * [7] Bukti tiket pendaftaran Antrean Online FKTP.
     */
    public function notifyAntreanTicket(
        string $nik,
        string $nomorAntrean,
        string $namaFktp,
        string $poli,
        string $tglKunjungan,
        string $keluhan = ''
    ): bool {
        $contact = $this->resolveParticipantContact($nik);
        $tglFmt  = strtotime($tglKunjungan) ? date('d/m/Y', strtotime($tglKunjungan)) : $tglKunjungan;

        $this->push([
            'target_role' => 'user',
            'target_user' => $contact['user_id'],
            'target_nik'  => $nik,
            'kategori'    => 'sistem',
            'judul'       => 'Tiket Antrean FKTP: ' . $nomorAntrean,
            'pesan'       => $namaFktp . ' (' . $poli . ') pada tanggal ' . $tglFmt . '.',
            'tautan'      => 'dashboard/antrean',
        ]);

        if (!$contact['valid_email']) {
            return false;
        }

        $rows = [
            'Nama Peserta'      => ucwords($contact['nama']),
            'No. Kartu KIS'     => $contact['no_kartu_bpjs'],
            'Fasilitas (FKTP)'  => $namaFktp,
            'Poliklinik Tujuan' => $poli,
            'Tanggal Kunjungan' => $tglFmt,
        ];
        if ($keluhan !== '') {
            $rows['Keluhan Singkat'] = $keluhan;
        }

        $bodyHtml = '
            <p style="margin:0 0 14px 0;">Yth. Bapak/Ibu <strong style="color:#0f172a;">' . esc(ucwords($contact['nama'])) . '</strong>,</p>
            <p style="margin:0 0 16px 0;">
                Pendaftaran pelayanan Antrean Online FKTP Anda telah berhasil dicatat. Tunjukkan nomor antrean berikut beserta KTP/Kartu KIS Digital kepada petugas loket saat tiba di fasilitas kesehatan.
            </p>
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin:16px 0; background-color:#f8fafc; border:1px solid #cbd5e1; border-radius:6px;">
                <tr>
                    <td align="center" style="padding:16px;">
                        <div style="font-size:11px; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:1px; margin-bottom:6px;">
                            Nomor Antrean Digital FKTP
                        </div>
                        <div style="font-family:\'Courier New\',Courier,monospace; font-size:28px; font-weight:700; color:#0252ad; letter-spacing:4px;">
                            ' . esc($nomorAntrean) . '
                        </div>
                    </td>
                </tr>
            </table>
            ' . $this->buildKeyValueTable($rows) . '
            <p style="margin:0; font-size:13px; color:#475569;">
                Harap hadir minimal 15 menit sebelum jadwal pelayanan poliklinik dimulai.
            </p>';

        return $this->sendEmailNotice(
            $contact['email'],
            '[BPJS Kesehatan] Bukti Tiket Antrean Online FKTP (' . $nomorAntrean . ')',
            'Tiket Antrean Online FKTP Terbit',
            $bodyHtml,
            base_url('dashboard/antrean'),
            'Lihat Tiket Antrean',
            'Antrean Online FKTP'
        );
    }

    /**
     * [8] Tanda terima pengaduan masuk ke Care Center 165.
     */
    public function notifyComplaintReceived(
        int $ticketId,
        string $nik,
        string $namaPelapor,
        string $kategori,
        string $isiPengaduan,
        ?string $fallbackEmail = null
    ): bool {
        $noTiket = 'ADU-' . str_pad((string) max(1, $ticketId), 5, '0', STR_PAD_LEFT);
        $contact = $nik !== '' ? $this->resolveParticipantContact($nik) : [
            'user_id'     => null,
            'nama'        => $namaPelapor,
            'email'       => '',
            'valid_email' => false,
            'kode_cabang' => '',
        ];

        // Push ke widget melayang petugas & admin agar tiket baru langsung terlihat
        $this->push([
            'target_role' => 'petugas',
            'kode_cabang' => $contact['kode_cabang'] ?: null,
            'target_nik'  => $nik !== '' ? $nik : null,
            'kategori'    => 'aduan',
            'judul'       => 'Pengaduan Baru #' . $noTiket,
            'pesan'       => $namaPelapor . ' (' . ($kategori ?: 'Umum') . '): ' . mb_strimwidth($isiPengaduan, 0, 120, '...'),
            'tautan'      => 'petugas/pengaduan',
        ]);
        $this->push([
            'target_role' => 'admin',
            'target_nik'  => $nik !== '' ? $nik : null,
            'kategori'    => 'aduan',
            'judul'       => 'Pengaduan Baru #' . $noTiket,
            'pesan'       => $namaPelapor . ' (' . ($kategori ?: 'Umum') . ') menunggu tanggapan.',
            'tautan'      => 'admin/pengaduan',
        ]);

        if ($nik !== '' || !empty($contact['user_id'])) {
            $this->push([
                'target_role' => 'user',
                'target_user' => $contact['user_id'],
                'target_nik'  => $nik !== '' ? $nik : null,
                'kategori'    => 'aduan',
                'judul'       => 'Pengaduan #' . $noTiket . ' Diterima',
                'pesan'       => 'Laporan Anda kategori ' . ($kategori ?: 'Umum') . ' telah masuk antrean Care Center 165.',
                'tautan'      => 'pengaduan',
            ]);
        }

        $targetEmail = $contact['valid_email']
            ? $contact['email']
            : (($fallbackEmail !== null && $this->isSendableEmail($fallbackEmail)) ? strtolower(trim($fallbackEmail)) : '');

        if ($targetEmail === '') {
            return false;
        }

        $tableHtml = $this->buildKeyValueTable([
            'Nomor Tiket'    => '#' . $noTiket,
            'Nama Pelapor'   => $namaPelapor,
            'Kategori'       => $kategori !== '' ? $kategori : 'Umum',
            'Waktu Laporan'  => date('d/m/Y H:i') . ' WIT',
            'Status Tiket'   => 'Menunggu Penanganan',
        ]);

        $bodyHtml = '
            <p style="margin:0 0 14px 0;">Yth. Bapak/Ibu <strong style="color:#0f172a;">' . esc($namaPelapor) . '</strong>,</p>
            <p style="margin:0 0 16px 0;">
                Pengaduan Anda telah kami terima dan tercatat pada layanan Care Center 165 BPJS Kesehatan. Tim kami akan segera menindaklanjuti laporan Anda.
            </p>
            ' . $tableHtml . '
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin:14px 0 16px 0; background:#f8fafc; border:1px solid #cbd5e1; border-radius:6px;">
                <tr>
                    <td style="padding:12px 16px; font-size:13px; color:#334155; line-height:1.55;">
                        <div style="font-size:11px; font-weight:700; color:#64748b; text-transform:uppercase; margin-bottom:4px;">Ringkasan Laporan</div>
                        ' . nl2br(esc($isiPengaduan)) . '
                    </td>
                </tr>
            </table>
            <p style="margin:0; font-size:13px; color:#475569;">
                Anda akan kembali menerima email pemberitahuan segera setelah petugas memberikan tanggapan resmi atas tiket ini.
            </p>';

        return $this->sendEmailNotice(
            $targetEmail,
            '[BPJS Kesehatan] Tanda Terima Pengaduan Peserta (#' . $noTiket . ')',
            'Laporan Pengaduan Anda Telah Diterima',
            $bodyHtml,
            base_url('pengaduan'),
            'Pantau Status Pengaduan',
            'Layanan Pengaduan 165'
        );
    }

    /**
     * Balasan resmi atas pengaduan peserta dari Petugas / Admin.
     */
    public function notifyComplaintReply(string $nik, string $kategori, string $status, string $tanggapan): bool
    {
        $nik = trim($nik);
        if ($nik === '') {
            return false;
        }

        $contact = $this->resolveParticipantContact($nik);

        $this->push([
            'target_role' => 'user',
            'target_user' => $contact['user_id'],
            'target_nik'  => $nik,
            'kategori'    => 'aduan',
            'judul'       => 'Pengaduan Ditanggapi (' . ($status ?: 'Diproses') . ')',
            'pesan'       => mb_strimwidth($tanggapan, 0, 180, '...'),
            'tautan'      => 'pengaduan',
        ]);

        if (!$contact['valid_email']) {
            return false;
        }

        $bodyHtml = '
            <p style="margin:0 0 14px 0;">Yth. Bapak/Ibu <strong style="color:#0f172a;">' . esc(ucwords($contact['nama'])) . '</strong>,</p>
            <p style="margin:0 0 16px 0;">
                Pengaduan Anda pada kategori <strong>' . esc($kategori ?: 'Umum') . '</strong> telah ditindaklanjuti oleh tim layanan BPJS Kesehatan dengan status terkini: <strong style="color:#0252ad;">' . esc($status ?: 'Diproses') . '</strong>.
            </p>
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin:16px 0; background:#f8fafc; border:1px solid #cbd5e1; border-radius:6px;">
                <tr>
                    <td style="padding:14px 16px; font-size:13.5px; color:#1e293b; line-height:1.6;">
                        <div style="font-size:11px; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.5px; margin-bottom:6px;">Tanggapan Petugas</div>
                        ' . nl2br(esc($tanggapan)) . '
                    </td>
                </tr>
            </table>
            <p style="margin:0; font-size:13px; color:#475569;">
                Apabila masih memerlukan penjelasan lanjutan, Anda dapat menghubungi BPJS Kesehatan Care Center 165 atau membuka riwayat pengaduan di portal.
            </p>';

        return $this->sendEmailNotice(
            $contact['email'],
            '[BPJS Kesehatan] Tanggapan Resmi Pengaduan Peserta (' . ($kategori ?: 'Umum') . ')',
            'Tanggapan Resmi atas Pengaduan Anda',
            $bodyHtml,
            base_url('pengaduan'),
            'Lihat Riwayat Pengaduan',
            'Layanan Pengaduan 165'
        );
    }

    // ==================== C. PERSIAPAN MODUL RUJUKAN & ANGGOTA KELUARGA ====================

    /**
     * [9] Pemberitahuan penerbitan Surat Rujukan Berjenjang (FKTP -> FKRTL).
     */
    public function notifySuratRujukan(
        string $nik,
        string $noRujukan,
        string $fktpAsal,
        string $fkrtlTujuan,
        string $poliTujuan,
        string $diagnosa,
        string $berlakuSampai
    ): bool {
        $contact    = $this->resolveParticipantContact($nik);
        $berlakuFmt = strtotime($berlakuSampai) ? date('d/m/Y', strtotime($berlakuSampai)) : $berlakuSampai;

        $this->push([
            'target_role' => 'user',
            'target_user' => $contact['user_id'],
            'target_nik'  => $nik,
            'kategori'    => 'rujukan',
            'judul'       => 'Surat Rujukan Terbit (' . $noRujukan . ')',
            'pesan'       => 'Rujukan ke ' . $fkrtlTujuan . ' (Poli ' . $poliTujuan . '), berlaku s.d. ' . $berlakuFmt . '.',
            'tautan'      => 'dashboard/rujukan',
        ]);

        if (!$contact['valid_email']) {
            return false;
        }

        $tableHtml = $this->buildKeyValueTable([
            'Nomor Rujukan'     => $noRujukan,
            'Nama Peserta'      => ucwords($contact['nama']),
            'No. Kartu KIS'     => $contact['no_kartu_bpjs'],
            'FKTP Perujuk'      => $fktpAsal,
            'FKRTL / RS Tujuan' => $fkrtlTujuan,
            'Poli Spesialis'    => $poliTujuan,
            'Diagnosa Awal'     => $diagnosa,
            'Berlaku Sampai'    => $berlakuFmt,
        ]);

        $bodyHtml = '
            <p style="margin:0 0 14px 0;">Yth. Bapak/Ibu <strong style="color:#0f172a;">' . esc(ucwords($contact['nama'])) . '</strong>,</p>
            <p style="margin:0 0 16px 0;">
                Surat Rujukan Berjenjang dari Fasilitas Kesehatan Tingkat Pertama (FKTP) menuju Rumah Sakit rujukan (FKRTL) telah diterbitkan dan dapat Anda cetak langsung melalui portal peserta.
            </p>
            ' . $tableHtml . '
            <p style="margin:0; font-size:13px; color:#475569;">
                Bawa hasil cetak Surat Rujukan ini bersama KTP/Kartu KIS saat mendaftar di poliklinik Rumah Sakit rujukan sebelum masa berlaku berakhir.
            </p>';

        return $this->sendEmailNotice(
            $contact['email'],
            '[BPJS Kesehatan] Penerbitan Surat Rujukan Berjenjang (' . $noRujukan . ')',
            'Surat Rujukan FKRTL Telah Terbit',
            $bodyHtml,
            base_url('dashboard/rujukan'),
            'Lihat & Cetak Surat Rujukan',
            'Rujukan Berjenjang'
        );
    }

    /**
     * [10] Konfirmasi penambahan anggota keluarga (1 KK) & penyesuaian estimasi iuran bulanan.
     */
    public function notifyFamilyMemberAdded(
        string $nikKepala,
        string $namaAnggota,
        string $nikAnggota,
        string $hubungan,
        int $totalJiwa,
        int $estimasiIuranBulanan
    ): bool {
        $contact = $this->resolveParticipantContact($nikKepala);

        $this->push([
            'target_role' => 'user',
            'target_user' => $contact['user_id'],
            'target_nik'  => $nikKepala,
            'kategori'    => 'keluarga',
            'judul'       => 'Anggota Keluarga Ditambahkan (' . ucwords($namaAnggota) . ')',
            'pesan'       => 'Total kepesertaan 1 KK kini ' . $totalJiwa . ' jiwa (estimasi iuran Rp ' . number_format($estimasiIuranBulanan, 0, ',', '.') . '/bln).',
            'tautan'      => 'dashboard/keluarga',
        ]);

        if (!$contact['valid_email']) {
            return false;
        }

        $tableHtml = $this->buildKeyValueTable([
            'Kepala Keluarga'       => ucwords($contact['nama']),
            'Anggota Ditambahkan'   => ucwords($namaAnggota) . ' (' . ucwords($hubungan) . ')',
            'NIK Anggota'           => $nikAnggota,
            'Total Jiwa dalam 1 KK' => $totalJiwa . ' Jiwa',
            'Kelas Perawatan'       => 'Kelas ' . $contact['kelas_rawat'],
            'Estimasi Iuran / Bulan'=> 'Rp ' . number_format($estimasiIuranBulanan, 0, ',', '.'),
        ]);

        $bodyHtml = '
            <p style="margin:0 0 14px 0;">Yth. Bapak/Ibu <strong style="color:#0f172a;">' . esc(ucwords($contact['nama'])) . '</strong>,</p>
            <p style="margin:0 0 16px 0;">
                Penambahan data anggota keluarga dalam satu Kartu Keluarga (1 KK) telah berhasil dicatat pada kepesertaan JKN-KIS Anda.
            </p>
            ' . $tableHtml . '
            <p style="margin:0; font-size:13px; color:#475569;">
                Tagihan iuran bulanan berikutnya akan menyesuaikan secara otomatis berdasarkan total jiwa aktif yang terdaftar pada Kartu Keluarga Anda.
            </p>';

        return $this->sendEmailNotice(
            $contact['email'],
            '[BPJS Kesehatan] Konfirmasi Penambahan Anggota Keluarga (1 KK)',
            'Anggota Keluarga Berhasil Didaftarkan',
            $bodyHtml,
            base_url('dashboard/keluarga'),
            'Lihat Data Keluarga 1 KK',
            'Kepesertaan Keluarga'
        );
    }

    /**
     * Pengingat otomatis tagihan iuran belum lunas (dipanggil dari `php spark billing:sync`).
     */
    public function sendDueReminders(bool $force = false): array
    {
        $dayOfMonth = (int) date('j');
        if (!$force && $dayOfMonth > 10) {
            return ['sent' => 0, 'skipped' => 0, 'reason' => 'Di luar periode pengingat tanggal 1-10'];
        }

        $db = $this->db();
        if (!$db->tableExists('pembayaran_iuran')) {
            return ['sent' => 0, 'skipped' => 0, 'reason' => 'Tabel pembayaran_iuran belum tersedia'];
        }

        $today   = date('Y-m-d');
        $builder = $db->table('pembayaran_iuran')
            ->where('status_pembayaran !=', 'lunas');

        if ($db->fieldExists('tgl_bisa_bayar', 'pembayaran_iuran')) {
            $builder->groupStart()
                ->where('tgl_bisa_bayar IS NULL', null, false)
                ->orWhere('tgl_bisa_bayar <=', $today)
                ->groupEnd();
        }

        $unpaidRows = $builder->orderBy('periode_bulan', 'ASC')->get()->getResultArray();
        if (empty($unpaidRows)) {
            return ['sent' => 0, 'skipped' => 0, 'reason' => 'Tidak ada tagihan jatuh tempo'];
        }

        $byNik = [];
        foreach ($unpaidRows as $row) {
            $nik = trim((string) ($row['nik_pendaftar'] ?? ''));
            if ($nik !== '') {
                $byNik[$nik][] = $row;
            }
        }

        $sent         = 0;
        $skipped      = 0;
        $currentMonth = date('Y-m');
        $hasNotifTbl  = $db->tableExists('notifikasi');

        foreach ($byNik as $nik => $bills) {
            $reminderTag = 'Pengingat Iuran ' . $currentMonth;

            if (!$force && $hasNotifTbl) {
                $alreadySent = $db->table('notifikasi')
                    ->where('target_nik', $nik)
                    ->where('kategori', 'reminder_iuran')
                    ->where('judul', $reminderTag)
                    ->countAllResults() > 0;
                if ($alreadySent) {
                    $skipped++;
                    continue;
                }
            }

            $contact = $this->resolveParticipantContact($nik);
            if (!$contact['valid_email']) {
                $skipped++;
                continue;
            }

            $totalTagihan = 0;
            $rowsHtml     = '';
            foreach ($bills as $b) {
                $nom           = (int) ($b['nominal_iuran'] ?? 0);
                $totalTagihan += $nom;
                $per           = (string) ($b['periode_bulan'] ?? '-');
                $jt            = !empty($b['jatuh_tempo']) ? date('d/m/Y', strtotime((string) $b['jatuh_tempo'])) : 'Tgl 10';
                $rowsHtml     .= '
                    <tr>
                        <td style="padding:7px 10px; border-bottom:1px solid #e2e8f0; color:#0f172a; font-weight:600;">' . esc($per) . '</td>
                        <td style="padding:7px 10px; border-bottom:1px solid #e2e8f0; font-family:\'Courier New\',monospace; font-size:12px;">' . esc((string) ($b['kode_iuran'] ?? '-')) . '</td>
                        <td style="padding:7px 10px; border-bottom:1px solid #e2e8f0;">' . esc($jt) . '</td>
                        <td align="right" style="padding:7px 10px; border-bottom:1px solid #e2e8f0; font-weight:600; color:#0f172a;">Rp ' . number_format($nom, 0, ',', '.') . '</td>
                    </tr>';
            }

            $bodyHtml = '
                <p style="margin:0 0 14px 0;">Yth. Bapak/Ibu <strong style="color:#0f172a;">' . esc(ucwords($contact['nama'])) . '</strong>,</p>
                <p style="margin:0 0 16px 0;">
                    Kami mengingatkan bahwa terdapat <strong>' . count($bills) . ' tagihan iuran JKN-KIS</strong> yang belum dilunasi. Mohon lakukan pembayaran paling lambat <strong>tanggal 10</strong> setiap bulan agar status kepesertaan Kartu KIS Anda tetap aktif.
                </p>
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin:16px 0; font-size:12.5px; color:#475569; border-collapse:collapse; border:1px solid #e2e8f0;">
                    <tr style="background:#f1f5f9;">
                        <th align="left" style="padding:8px 10px; border-bottom:1px solid #cbd5e1; color:#334155;">Periode</th>
                        <th align="left" style="padding:8px 10px; border-bottom:1px solid #cbd5e1; color:#334155;">Kode VA</th>
                        <th align="left" style="padding:8px 10px; border-bottom:1px solid #cbd5e1; color:#334155;">Jatuh Tempo</th>
                        <th align="right" style="padding:8px 10px; border-bottom:1px solid #cbd5e1; color:#334155;">Nominal</th>
                    </tr>
                    ' . $rowsHtml . '
                    <tr style="background:#f8fafc;">
                        <td colspan="3" style="padding:9px 10px; font-weight:700; color:#0f172a;">Total Tagihan</td>
                        <td align="right" style="padding:9px 10px; font-weight:700; color:#b91c1c; font-size:14px;">Rp ' . number_format($totalTagihan, 0, ',', '.') . '</td>
                    </tr>
                </table>
                <p style="margin:0; font-size:13px; color:#475569;">
                    Pembayaran dapat dilakukan secara daring melalui Virtual Account Bank atau QRIS pada halaman Iuran Saya di Portal Layanan JKN-KIS.
                </p>';

            $ok = $this->sendEmailNotice(
                $contact['email'],
                '[BPJS Kesehatan] Pengingat Pembayaran Iuran JKN-KIS Sebelum Tanggal 10',
                'Pengingat Pembayaran Iuran Bulanan JKN-KIS',
                $bodyHtml,
                base_url('dashboard/iuran'),
                'Bayar Iuran Sekarang',
                'Pengingat Iuran Bulanan'
            );

            if ($ok) {
                $sent++;
                $this->push([
                    'target_role' => 'user',
                    'target_user' => $contact['user_id'],
                    'target_nik'  => $nik,
                    'kategori'    => 'reminder_iuran',
                    'judul'       => $reminderTag,
                    'pesan'       => 'Pengingat pembayaran ' . count($bills) . ' tagihan (Total Rp ' . number_format($totalTagihan, 0, ',', '.') . ') telah dikirim ke email Anda.',
                    'tautan'      => 'dashboard/iuran',
                ]);
            } else {
                $skipped++;
            }
        }

        return ['sent' => $sent, 'skipped' => $skipped, 'reason' => 'Selesai'];
    }

    // ==================== FEED WIDGET NOTIFIKASI MELAYANG ====================

    public function markAllAsRead(int $userId, string $role, string $nik = ''): void
    {
        if ($userId <= 0) {
            return;
        }

        $db  = $this->db();
        $now = date('Y-m-d H:i:s');

        try {
            if ($db->tableExists('notifikasi_read_state')) {
                $exists = $db->table('notifikasi_read_state')->where('user_id', $userId)->countAllResults() > 0;
                if ($exists) {
                    $db->table('notifikasi_read_state')->where('user_id', $userId)->update([
                        'last_read_at' => $now,
                        'updated_at'   => $now,
                    ]);
                } else {
                    $db->table('notifikasi_read_state')->insert([
                        'user_id'      => $userId,
                        'last_read_at' => $now,
                        'updated_at'   => $now,
                    ]);
                }
            }

            if ($db->tableExists('notifikasi') && $role === 'user' && $nik !== '') {
                $db->table('notifikasi')
                    ->where('target_role', 'user')
                    ->where('target_nik', $nik)
                    ->where('is_read', 0)
                    ->update(['is_read' => 1]);
            }
        } catch (\Throwable $e) {
            log_message('error', 'NotificationService::markAllAsRead error: ' . $e->getMessage());
        }
    }

    public function getFeedForUser(int $userId, string $role, string $nik = '', int $limit = 15): array
    {
        $role       = strtolower(trim($role));
        $lastReadAt = $this->getLastReadAt($userId);
        $kodeCabang = $this->getUserCabang($userId);
        $items      = [];

        $items = array_merge($items, $this->fetchExplicitNotifications($userId, $role, $nik, $kodeCabang));

        if ($role === 'admin') {
            $items = array_merge($items, $this->fetchAdminLiveActivities());
        } elseif ($role === 'petugas') {
            $items = array_merge($items, $this->fetchPetugasLiveActivities($kodeCabang));
        } else {
            $items = array_merge($items, $this->fetchUserLiveActivities($nik));
        }

        $unique = [];
        foreach ($items as $it) {
            $uid = (string) ($it['uid'] ?? md5((string) json_encode($it)));
            if (!isset($unique[$uid])) {
                $unique[$uid] = $it;
            }
        }
        $items = array_values($unique);

        usort($items, static fn (array $a, array $b): int => strcmp((string) ($b['time'] ?? ''), (string) ($a['time'] ?? '')));
        $items = array_slice($items, 0, $limit);

        $unreadCount = 0;
        foreach ($items as &$it) {
            $itemTime = (string) ($it['time'] ?? '');
            $isRead   = !empty($it['is_read']);

            if (!$isRead && $lastReadAt !== '' && $itemTime !== '' && $itemTime <= $lastReadAt) {
                $isRead = true;
            }

            $it['is_read']    = $isRead;
            $it['time_human'] = $this->humanizeTime($itemTime);
            if (!$isRead) {
                $unreadCount++;
            }
        }
        unset($it);

        return [
            'role'         => $role,
            'unread_count' => $unreadCount,
            'last_read_at' => $lastReadAt,
            'items'        => $items,
        ];
    }

    protected function getLastReadAt(int $userId): string
    {
        if ($userId <= 0) {
            return '';
        }
        try {
            $db = $this->db();
            if (!$db->tableExists('notifikasi_read_state')) {
                return '';
            }
            $row = $db->table('notifikasi_read_state')->where('user_id', $userId)->get()->getRowArray();
            return trim((string) ($row['last_read_at'] ?? ''));
        } catch (\Throwable $e) {
            return '';
        }
    }

    protected function getUserCabang(int $userId): string
    {
        if ($userId <= 0) {
            return '';
        }
        try {
            $db = $this->db();
            if (!$db->tableExists('users') || !$db->fieldExists('kode_cabang', 'users')) {
                return '';
            }
            $row = $db->table('users')->select('kode_cabang')->where('id', $userId)->get()->getRowArray();
            return strtoupper(trim((string) ($row['kode_cabang'] ?? '')));
        } catch (\Throwable $e) {
            return '';
        }
    }

    protected function fetchExplicitNotifications(int $userId, string $role, string $nik, string $kodeCabang): array
    {
        $out = [];
        try {
            $db = $this->db();
            if (!$db->tableExists('notifikasi')) {
                return [];
            }

            $b = $db->table('notifikasi')->where('target_role', $role);
            if ($role === 'user') {
                $b->groupStart()
                  ->where('target_user', $userId);
                if ($nik !== '') {
                    $b->orWhere('target_nik', $nik);
                }
                $b->groupEnd();
            } elseif ($role === 'petugas' && $kodeCabang !== '') {
                $b->groupStart()
                  ->where('kode_cabang', $kodeCabang)
                  ->orWhere('kode_cabang IS NULL', null, false)
                  ->orWhere('kode_cabang', '')
                  ->groupEnd();
            }

            $rows = $b->orderBy('id', 'DESC')->limit(12)->get()->getResultArray();
            foreach ($rows as $r) {
                $cat = (string) ($r['kategori'] ?? 'sistem');
                if (in_array($cat, ['reminder_iuran', 'suspended_iuran'], true)) {
                    $cat = 'iuran';
                } elseif ($cat === 'keluarga') {
                    $cat = 'kyc';
                }
                $out[] = [
                    'uid'      => 'notif-' . $r['id'],
                    'kategori' => $cat,
                    'judul'    => (string) ($r['judul'] ?? 'Notifikasi'),
                    'pesan'    => (string) ($r['pesan'] ?? ''),
                    'url'      => !empty($r['tautan']) ? base_url((string) $r['tautan']) : null,
                    'time'     => (string) ($r['created_at'] ?? date('Y-m-d H:i:s')),
                    'is_read'  => (int) ($r['is_read'] ?? 0) === 1,
                ];
            }
        } catch (\Throwable $e) {
            log_message('warning', 'fetchExplicitNotifications: ' . $e->getMessage());
        }
        return $out;
    }

    protected function fetchAdminLiveActivities(): array
    {
        $db  = $this->db();
        $out = [];

        try {
            if ($db->tableExists('audit_logs')) {
                $rows = $db->table('audit_logs')->orderBy('id', 'DESC')->limit(5)->get()->getResultArray();
                foreach ($rows as $r) {
                    $out[] = [
                        'uid'      => 'audit-' . $r['id'],
                        'kategori' => 'sistem',
                        'judul'    => 'Audit: ' . ucfirst((string) ($r['action'] ?? 'Aksi')) . ' ' . (string) ($r['entity'] ?? ''),
                        'pesan'    => (string) ($r['actor_name'] ?? 'Admin') . ' — ' . (string) ($r['detail'] ?? ''),
                        'url'      => base_url('admin/audit-log'),
                        'time'     => (string) ($r['created_at'] ?? ''),
                        'is_read'  => false,
                    ];
                }
            }

            if ($db->tableExists('log_aktivitas_petugas')) {
                $rows = $db->table('log_aktivitas_petugas')->orderBy('id', 'DESC')->limit(5)->get()->getResultArray();
                foreach ($rows as $r) {
                    $out[] = [
                        'uid'      => 'logptg-' . $r['id'],
                        'kategori' => 'kyc',
                        'judul'    => (string) ($r['aktivitas'] ?? 'Aktivitas Petugas'),
                        'pesan'    => (string) ($r['nama_petugas'] ?? 'Petugas') . ' (' . (string) ($r['kode_cabang'] ?? 'NASIONAL') . '): ' . (string) ($r['detail'] ?? ''),
                        'url'      => base_url('admin/aktivitas'),
                        'time'     => (string) ($r['created_at'] ?? ''),
                        'is_read'  => false,
                    ];
                }
            }

            if ($db->tableExists('pembayaran_iuran')) {
                $rows = $db->table('pembayaran_iuran')
                    ->where('status_pembayaran', 'lunas')
                    ->orderBy('tgl_konfirmasi', 'DESC')
                    ->limit(4)
                    ->get()
                    ->getResultArray();
                foreach ($rows as $r) {
                    $out[] = [
                        'uid'      => 'pay-adm-' . $r['id_pembayaran'],
                        'kategori' => 'iuran',
                        'judul'    => 'Iuran Lunas Otomatis',
                        'pesan'    => 'NIK ' . (string) ($r['nik_pendaftar'] ?? '-') . ' melunasi Rp ' . number_format((int) ($r['nominal_iuran'] ?? 0), 0, ',', '.') . ' (' . (string) ($r['periode_bulan'] ?? '-') . ').',
                        'url'      => base_url('admin/verifikasi'),
                        'time'     => (string) ($r['tgl_konfirmasi'] ?? $r['tgl_bayar'] ?? $r['tgl_terbit'] ?? ''),
                        'is_read'  => false,
                    ];
                }
            }

            if ($db->tableExists('pengaduan')) {
                $rows = $db->table('pengaduan')->orderBy('id', 'DESC')->limit(4)->get()->getResultArray();
                foreach ($rows as $r) {
                    $out[] = [
                        'uid'      => 'aduan-adm-' . $r['id'],
                        'kategori' => 'aduan',
                        'judul'    => 'Pengaduan Peserta (' . (string) ($r['status'] ?? 'Menunggu') . ')',
                        'pesan'    => (string) ($r['nama_pelapor'] ?? 'Peserta') . ' — ' . (string) ($r['kategori'] ?? 'Umum'),
                        'url'      => base_url('admin/pengaduan'),
                        'time'     => (string) ($r['created_at'] ?? ''),
                        'is_read'  => false,
                    ];
                }
            }
        } catch (\Throwable $e) {
            log_message('warning', 'fetchAdminLiveActivities: ' . $e->getMessage());
        }

        return $out;
    }

    protected function fetchPetugasLiveActivities(string $kodeCabang): array
    {
        $db  = $this->db();
        $out = [];

        try {
            if ($db->tableExists('pendaftar')) {
                $b = $db->table('pendaftar p')
                    ->select('p.nik_pendaftar, p.nama_pendaftar, p.kode_cabang, p.tgl_daftar, v.status_verifikasi')
                    ->join('verifikasi_pendaftaran v', 'v.nik_pendaftar = p.nik_pendaftar', 'left');
                if ($kodeCabang !== '') {
                    $b->where('p.kode_cabang', $kodeCabang);
                }
                $rows = $b->orderBy('p.tgl_daftar', 'DESC')->limit(5)->get()->getResultArray();
                foreach ($rows as $r) {
                    $st = (string) ($r['status_verifikasi'] ?? '');
                    if ($st === '') {
                        $out[] = [
                            'uid'      => 'kyc-ptg-' . $r['nik_pendaftar'],
                            'kategori' => 'kyc',
                            'judul'    => 'Antrean Verifikasi KYC Baru',
                            'pesan'    => ucwords((string) ($r['nama_pendaftar'] ?? 'Peserta')) . ' (' . (string) ($r['nik_pendaftar'] ?? '-') . ') menunggu verifikasi berkas.',
                            'url'      => base_url('petugas/verifikasi?q=' . urlencode((string) $r['nik_pendaftar'])),
                            'time'     => (string) ($r['tgl_daftar'] ?? date('Y-m-d')) . ' 08:00:00',
                            'is_read'  => false,
                        ];
                    }
                }
            }

            if ($db->tableExists('pembayaran_iuran')) {
                $b = $db->table('pembayaran_iuran b')
                    ->select('b.id_pembayaran, b.nik_pendaftar, b.nominal_iuran, b.periode_bulan, b.tgl_konfirmasi, b.tgl_bayar, p.nama_pendaftar')
                    ->join('pendaftar p', 'p.nik_pendaftar = b.nik_pendaftar', 'left')
                    ->where('b.status_pembayaran', 'lunas');
                if ($kodeCabang !== '') {
                    $b->where('p.kode_cabang', $kodeCabang);
                }
                $rows = $b->orderBy('b.tgl_konfirmasi', 'DESC')->limit(5)->get()->getResultArray();
                foreach ($rows as $r) {
                    $out[] = [
                        'uid'      => 'pay-ptg-' . $r['id_pembayaran'],
                        'kategori' => 'iuran',
                        'judul'    => 'Pembayaran Iuran Lunas',
                        'pesan'    => ucwords((string) ($r['nama_pendaftar'] ?? $r['nik_pendaftar'])) . ' melunasi periode ' . (string) ($r['periode_bulan'] ?? '-') . ' (Rp ' . number_format((int) ($r['nominal_iuran'] ?? 0), 0, ',', '.') . ').',
                        'url'      => base_url('petugas/iuran?q=' . urlencode((string) ($r['nik_pendaftar'] ?? ''))),
                        'time'     => (string) ($r['tgl_konfirmasi'] ?? $r['tgl_bayar'] ?? ''),
                        'is_read'  => false,
                    ];
                }
            }

            if ($db->tableExists('pengaduan')) {
                $rows = $db->table('pengaduan')
                    ->where('status !=', 'Selesai')
                    ->orderBy('id', 'DESC')
                    ->limit(4)
                    ->get()
                    ->getResultArray();
                foreach ($rows as $r) {
                    $out[] = [
                        'uid'      => 'aduan-ptg-' . $r['id'],
                        'kategori' => 'aduan',
                        'judul'    => 'Pengaduan Belum Ditanggapi',
                        'pesan'    => (string) ($r['nama_pelapor'] ?? 'Peserta') . ' — ' . (string) ($r['kategori'] ?? 'Umum'),
                        'url'      => base_url('petugas/pengaduan'),
                        'time'     => (string) ($r['created_at'] ?? ''),
                        'is_read'  => false,
                    ];
                }
            }
        } catch (\Throwable $e) {
            log_message('warning', 'fetchPetugasLiveActivities: ' . $e->getMessage());
        }

        return $out;
    }

    protected function fetchUserLiveActivities(string $nik): array
    {
        if ($nik === '') {
            return [];
        }

        $db  = $this->db();
        $out = [];

        try {
            if ($db->tableExists('verifikasi_pendaftaran')) {
                $rows = $db->table('verifikasi_pendaftaran')
                    ->where('nik_pendaftar', $nik)
                    ->orderBy('tgl_verifikasi', 'DESC')
                    ->limit(3)
                    ->get()
                    ->getResultArray();
                foreach ($rows as $r) {
                    $st = strtolower((string) ($r['status_verifikasi'] ?? ''));
                    $out[] = [
                        'uid'      => 'verif-usr-' . $r['id_verifikasi'],
                        'kategori' => 'kyc',
                        'judul'    => $st === 'diterima' ? 'Berkas KYC Disetujui' : 'Berkas KYC Perlu Perbaikan',
                        'pesan'    => $st === 'diterima'
                            ? 'Verifikasi kepesertaan JKN Anda telah disetujui petugas cabang.'
                            : 'Berkas ditolak: ' . (string) ($r['keterangan_verifikasi'] ?? 'Silakan perbaiki dan ajukan ulang.'),
                        'url'      => base_url('dashboard/pendaftaran-jkn'),
                        'time'     => (string) ($r['tgl_verifikasi'] ?? date('Y-m-d')) . ' 09:00:00',
                        'is_read'  => false,
                    ];
                }
            }

            if ($db->tableExists('pembayaran_iuran')) {
                $rows = $db->table('pembayaran_iuran')
                    ->where('nik_pendaftar', $nik)
                    ->orderBy('tgl_terbit', 'DESC')
                    ->limit(5)
                    ->get()
                    ->getResultArray();
                foreach ($rows as $r) {
                    $st      = strtolower((string) ($r['status_pembayaran'] ?? 'belum bayar'));
                    $periode = (string) ($r['periode_bulan'] ?? '-');
                    $nom     = number_format((int) ($r['nominal_iuran'] ?? 0), 0, ',', '.');
                    $out[] = [
                        'uid'      => 'bill-usr-' . $r['id_pembayaran'] . '-' . $st,
                        'kategori' => 'iuran',
                        'judul'    => $st === 'lunas' ? 'Iuran Periode ' . $periode . ' Lunas' : 'Tagihan Iuran Periode ' . $periode,
                        'pesan'    => $st === 'lunas'
                            ? 'Pembayaran Rp ' . $nom . ' telah lunas dan Kartu KIS aktif.'
                            : 'Tagihan sebesar Rp ' . $nom . ' jatuh tempo ' . (!empty($r['jatuh_tempo']) ? date('d M Y', strtotime((string) $r['jatuh_tempo'])) : 'tgl 10') . '.',
                        'url'      => base_url('dashboard/iuran'),
                        'time'     => (string) ($r['tgl_konfirmasi'] ?? $r['tgl_bayar'] ?? $r['tgl_terbit'] ?? ''),
                        'is_read'  => false,
                    ];
                }
            }

            if ($db->tableExists('pencetakan_kartu')) {
                $rows = $db->table('pencetakan_kartu')
                    ->where('nik_pendaftar', $nik)
                    ->orderBy('tgl_cetak', 'DESC')
                    ->limit(3)
                    ->get()
                    ->getResultArray();
                foreach ($rows as $r) {
                    $out[] = [
                        'uid'      => 'kartu-usr-' . $r['id_cetak'] . '-' . (string) ($r['status_cetak'] ?? ''),
                        'kategori' => 'kartu',
                        'judul'    => 'Update Kartu KIS Fisik',
                        'pesan'    => 'Status kartu fisik Anda saat ini: ' . ucwords((string) ($r['status_cetak'] ?? 'dicetak')) . '.',
                        'url'      => base_url('dashboard/lacak-kartu'),
                        'time'     => (string) ($r['tgl_cetak'] ?? date('Y-m-d')) . ' 10:00:00',
                        'is_read'  => false,
                    ];
                }
            }

            if ($db->tableExists('pengaduan')) {
                $rows = $db->table('pengaduan')
                    ->where('nik', $nik)
                    ->where('tanggapan_admin IS NOT NULL', null, false)
                    ->where('tanggapan_admin !=', '')
                    ->orderBy('updated_at', 'DESC')
                    ->limit(3)
                    ->get()
                    ->getResultArray();
                foreach ($rows as $r) {
                    $out[] = [
                        'uid'      => 'aduan-usr-' . $r['id'],
                        'kategori' => 'aduan',
                        'judul'    => 'Pengaduan Anda Ditanggapi',
                        'pesan'    => mb_strimwidth((string) ($r['tanggapan_admin'] ?? ''), 0, 120, '...'),
                        'url'      => base_url('pengaduan'),
                        'time'     => (string) ($r['updated_at'] ?? $r['created_at'] ?? ''),
                        'is_read'  => false,
                    ];
                }
            }

            if ($db->tableExists('surat_rujukan')) {
                $rows = $db->table('surat_rujukan')
                    ->where('nik_peserta', $nik)
                    ->orderBy('id', 'DESC')
                    ->limit(3)
                    ->get()
                    ->getResultArray();
                foreach ($rows as $r) {
                    $out[] = [
                        'uid'      => 'rujuk-usr-' . $r['id'],
                        'kategori' => 'rujukan',
                        'judul'    => 'Surat Rujukan Terbit (' . (string) ($r['no_rujukan'] ?? '') . ')',
                        'pesan'    => 'Rujukan ke ' . (string) ($r['fkrtl_tujuan'] ?? 'FKRTL') . ' — Poli ' . (string) ($r['poli_tujuan'] ?? '-') . '.',
                        'url'      => base_url('dashboard/rujukan'),
                        'time'     => (string) ($r['created_at'] ?? $r['tgl_rujukan'] . ' 09:00:00'),
                        'is_read'  => false,
                    ];
                }
            }
        } catch (\Throwable $e) {
            log_message('warning', 'fetchUserLiveActivities: ' . $e->getMessage());
        }

        return $out;
    }

    protected function humanizeTime(string $datetime): string
    {
        if ($datetime === '') {
            return 'Baru saja';
        }
        $ts = strtotime($datetime);
        if (!$ts) {
            return $datetime;
        }
        $diff = time() - $ts;
        if ($diff < 60) {
            return 'Baru saja';
        }
        if ($diff < 3600) {
            return floor($diff / 60) . ' menit lalu';
        }
        if ($diff < 86400) {
            return floor($diff / 3600) . ' jam lalu';
        }
        if ($diff < 604800) {
            return floor($diff / 86400) . ' hari lalu';
        }
        return date('d M Y H:i', $ts);
    }
}