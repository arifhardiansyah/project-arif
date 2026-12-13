<?php

namespace App\Controllers;

use App\Models\UserModel;
use Config\Services;

class ForgotPasswordController extends BaseController
{
    protected const SESSION_KEY     = 'pending_password_reset';
    protected const OTP_TTL_SECONDS = 120; // Masa berlaku OTP: 120 detik (2 menit)

    protected function isRateLimited(string $scope, int $maxAttempts = 5, int $seconds = 60): bool
    {
        $throttler = Services::throttler();
        $key       = 'fp_' . $scope . '_' . md5((string) $this->request->getIPAddress());

        return $throttler->check($key, $maxAttempts, $seconds) === false;
    }

    protected function maskEmail(string $email): string
    {
        $parts = explode('@', $email);
        if (count($parts) !== 2) {
            return $email;
        }
        $local  = $parts[0];
        $domain = $parts[1];
        $len    = strlen($local);

        if ($len <= 2) {
            return substr($local, 0, 1) . '***@' . $domain;
        }

        return substr($local, 0, 2) . str_repeat('*', max(3, $len - 3)) . substr($local, -1) . '@' . $domain;
    }

    protected function formatDurationLabel(): string
    {
        $mins = (int) floor(self::OTP_TTL_SECONDS / 60);
        $secs = self::OTP_TTL_SECONDS % 60;

        if ($mins > 0 && $secs === 0) {
            return $mins . ' menit';
        }
        if ($mins > 0) {
            return $mins . ' menit ' . $secs . ' detik';
        }
        return $secs . ' detik';
    }

    protected function getProfilePathByRole(string $role): string
    {
        return match (strtolower(trim($role))) {
            'admin'   => '/admin/profil',
            'petugas' => '/petugas/profil',
            default   => '/dashboard/profil?tab=password',
        };
    }

    protected function sendResetOtpEmail(string $toEmail, string $nama, string $otp): array
    {
        return Services::notification()->sendOtpCode(
            $toEmail,
            $nama,
            $otp,
            'reset',
            $this->formatDurationLabel()
        );
    }

    public function index()
    {
        helper(['form']);

        return view('auth/forgot_password', [
            'title' => 'Lupa Kata Sandi - BPJS Kesehatan',
        ]);
    }

    /**
     * Memicu kirim OTP reset sandi langsung 1-klik dari halaman Profil (User / Petugas / Admin).
     */
    public function sendOtpFromProfile()
    {
        $session = session();
        if ($session->get('isLoggedIn') !== true || (int) $session->get('id') <= 0) {
            return redirect()->to('/lupa-password')->with('error', 'Silakan masukkan Email atau NIK Anda.');
        }

        $role       = strtolower(trim((string) ($session->get('role') ?? 'user')));
        $returnPath = $this->getProfilePathByRole($role);

        if ($this->isRateLimited('send_profile', 5, 60)) {
            return redirect()->to($returnPath)->with('error', 'Terlalu banyak permintaan reset kata sandi. Silakan tunggu 1 menit.');
        }

        $userModel = new UserModel();
        $user      = $userModel->find((int) $session->get('id'));
        if (!$user) {
            return redirect()->to('/logout');
        }

        $targetEmail = strtolower(trim((string) ($user['email'] ?? '')));
        if ($targetEmail === '' || !filter_var($targetEmail, FILTER_VALIDATE_EMAIL) || str_ends_with($targetEmail, '.local')) {
            return redirect()->to($returnPath)->with(
                'error',
                'Email akun Anda (' . ($targetEmail ?: '-') . ') belum memakai alamat email aktif. Ubah dulu email ke alamat Gmail aktif di profil ini agar dapat menerima kode OTP.'
            );
        }

        $otp        = (string) random_int(100000, 999999);
        $nama       = (string) ($user['nama_lengkap'] ?? 'Pengguna');
        $mailResult = $this->sendResetOtpEmail($targetEmail, $nama, $otp);

        if (!$mailResult['ok']) {
            log_message('error', 'Gagal kirim OTP reset sandi dari profil ke ' . $targetEmail . ': ' . $mailResult['error']);

            return redirect()->to($returnPath)->with(
                'error',
                'Gagal mengirim kode OTP ke ' . $targetEmail . '. Pastikan koneksi internet dan SMTP aktif.'
            );
        }

        $session->set(self::SESSION_KEY, [
            'user_id'      => (int) $user['id'],
            'nik'          => (string) ($user['nik'] ?? ''),
            'role'         => strtolower((string) ($user['role'] ?? $role)),
            'nama_lengkap' => $nama,
            'email'        => $targetEmail,
            'masked_email' => $this->maskEmail($targetEmail),
            'otp_hash'     => password_hash($otp, PASSWORD_DEFAULT),
            'expires_at'   => time() + self::OTP_TTL_SECONDS,
            'attempts'     => 0,
            'from_profile' => true,
        ]);

        return redirect()->to('/reset-password')->with(
            'success',
            'Kode OTP 6 digit telah dikirim ke ' . $this->maskEmail($targetEmail) . '. Masukkan sebelum hitungan mundur berakhir.'
        );
    }

    public function sendOtp()
    {
        helper(['form']);

        if ($this->isRateLimited('send', 5, 60)) {
            return redirect()->to('/lupa-password')
                ->withInput()
                ->with('error', 'Terlalu banyak permintaan reset kata sandi. Silakan tunggu 1 menit.');
        }

        $identitas = trim((string) $this->request->getPost('identitas'));
        if ($identitas === '') {
            return redirect()->to('/lupa-password')
                ->withInput()
                ->with('error', 'Masukkan Email atau NIK 16 digit yang terdaftar.');
        }

        $userModel = new UserModel();
        $user      = $userModel->groupStart()
            ->where('email', strtolower($identitas))
            ->orWhere('nik', $identitas)
            ->groupEnd()
            ->first();

        if (!$user) {
            return redirect()->to('/lupa-password')
                ->withInput()
                ->with('error', 'Akun dengan Email atau NIK tersebut tidak ditemukan.');
        }

        if (isset($user['is_active']) && (int) $user['is_active'] === 0) {
            return redirect()->to('/lupa-password')
                ->withInput()
                ->with('error', 'Akun Anda sedang nonaktif. Silakan hubungi Administrator.');
        }

        $targetEmail = strtolower(trim((string) ($user['email'] ?? '')));
        if ($targetEmail === '' || !filter_var($targetEmail, FILTER_VALIDATE_EMAIL) || str_ends_with($targetEmail, '.local')) {
            return redirect()->to('/lupa-password')
                ->withInput()
                ->with('error', 'Akun ini menggunakan alamat email lokal/tidak valid sehingga tidak dapat menerima OTP. Hubungi Administrator.');
        }

        $otp        = (string) random_int(100000, 999999);
        $nama       = (string) ($user['nama_lengkap'] ?? 'Peserta');
        $mailResult = $this->sendResetOtpEmail($targetEmail, $nama, $otp);

        if (!$mailResult['ok']) {
            log_message('error', 'Gagal kirim OTP reset sandi ke ' . $targetEmail . ': ' . $mailResult['error']);

            return redirect()->to('/lupa-password')
                ->withInput()
                ->with('error', 'Gagal mengirim kode OTP ke email terdaftar. Pastikan konfigurasi SMTP di .env aktif dan koneksi internet tersedia.');
        }

        session()->set(self::SESSION_KEY, [
            'user_id'      => (int) $user['id'],
            'nik'          => (string) ($user['nik'] ?? ''),
            'role'         => strtolower((string) ($user['role'] ?? 'user')),
            'nama_lengkap' => $nama,
            'email'        => $targetEmail,
            'masked_email' => $this->maskEmail($targetEmail),
            'otp_hash'     => password_hash($otp, PASSWORD_DEFAULT),
            'expires_at'   => time() + self::OTP_TTL_SECONDS,
            'attempts'     => 0,
            'from_profile' => session()->get('isLoggedIn') === true,
        ]);

        return redirect()->to('/reset-password')->with(
            'success',
            'Kode OTP 6 digit telah dikirim ke ' . $this->maskEmail($targetEmail) . '. Masukkan sebelum hitungan mundur berakhir.'
        );
    }

    public function resetForm()
    {
        helper(['form']);

        $pending = session()->get(self::SESSION_KEY);
        if (empty($pending)) {
            return redirect()->to('/lupa-password')->with('error', 'Sesi reset kata sandi tidak ditemukan atau sudah berakhir. Silakan ulangi permintaan.');
        }

        $expiresAt        = (int) ($pending['expires_at'] ?? 0);
        $remainingSeconds = max(0, $expiresAt - time());

        return view('auth/reset_password', [
            'title'             => 'Atur Ulang Kata Sandi - BPJS Kesehatan',
            'masked_email'      => (string) ($pending['masked_email'] ?? ''),
            'remaining_seconds' => $remainingSeconds,
            'otp_ttl'           => self::OTP_TTL_SECONDS,
        ]);
    }

    public function processReset()
    {
        helper(['form']);

        if ($this->isRateLimited('verify', 8, 60)) {
            return redirect()->to('/reset-password')->with('error', 'Terlalu banyak percobaan. Silakan tunggu 1 menit.');
        }

        $pending = session()->get(self::SESSION_KEY);
        if (empty($pending)) {
            return redirect()->to('/lupa-password')->with('error', 'Sesi reset kata sandi telah berakhir. Silakan minta kode OTP baru.');
        }

        if (time() > (int) ($pending['expires_at'] ?? 0)) {
            return redirect()->to('/reset-password')->with(
                'error',
                'Kode OTP sudah hangus dan tidak berlaku lagi. Silakan klik tombol Kirim Ulang OTP untuk mendapatkan kode baru.'
            );
        }

        $rules = [
            'otp'          => [
                'rules'  => 'required|numeric|exact_length[6]',
                'errors' => [
                    'required'     => 'Kode OTP wajib diisi.',
                    'numeric'      => 'Kode OTP harus berupa angka.',
                    'exact_length' => 'Kode OTP harus tepat 6 digit.',
                ],
            ],
            'password'     => [
                'rules'  => 'required|min_length[6]',
                'errors' => [
                    'required'   => 'Kata sandi baru wajib diisi.',
                    'min_length' => 'Kata sandi baru minimal 6 karakter.',
                ],
            ],
            'confpassword' => [
                'rules'  => 'required|matches[password]',
                'errors' => [
                    'required' => 'Konfirmasi kata sandi wajib diisi.',
                    'matches'  => 'Konfirmasi kata sandi tidak cocok.',
                ],
            ],
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('/reset-password')->with('errors', $this->validator->getErrors());
        }

        $inputOtp = trim((string) $this->request->getPost('otp'));
        if (!password_verify($inputOtp, (string) ($pending['otp_hash'] ?? ''))) {
            $pending['attempts'] = ((int) ($pending['attempts'] ?? 0)) + 1;

            if ($pending['attempts'] >= 5) {
                session()->remove(self::SESSION_KEY);

                return redirect()->to('/lupa-password')->with('error', 'Kode OTP salah sebanyak 5 kali. Silakan ulangi permintaan reset kata sandi.');
            }

            session()->set(self::SESSION_KEY, $pending);
            $sisa = 5 - $pending['attempts'];

            return redirect()->to('/reset-password')->with('error', 'Kode OTP tidak sesuai. Sisa percobaan: ' . $sisa . '.');
        }

        $userModel = new UserModel();
        $userId    = (int) ($pending['user_id'] ?? 0);
        $user      = $userModel->find($userId);

        if (!$user) {
            session()->remove(self::SESSION_KEY);
            return redirect()->to('/lupa-password')->with('error', 'Data akun tidak ditemukan.');
        }

        $rawNewPass = (string) $this->request->getPost('password');
        if (!empty($user['password']) && password_verify($rawNewPass, (string) $user['password'])) {
            return redirect()->to('/reset-password')->with('error', 'Kata sandi baru tidak boleh sama dengan kata sandi lama.');
        }

        $userModel->update($userId, [
            'password' => password_hash($rawNewPass, PASSWORD_DEFAULT),
        ]);

        try {
            Services::notification()->notifyPasswordChanged(
                $userId,
                (string) ($pending['nik'] ?? ''),
                (string) ($pending['nama_lengkap'] ?? 'Peserta'),
                (string) ($pending['email'] ?? ''),
                (string) ($pending['role'] ?? 'user'),
                'reset'
            );
        } catch (\Throwable $e) {
            log_message('warning', 'Gagal kirim email konfirmasi reset sandi: ' . $e->getMessage());
        }

        $role        = strtolower((string) ($pending['role'] ?? 'user'));
        $fromProfile = !empty($pending['from_profile']) && session()->get('isLoggedIn') === true;
        session()->remove(self::SESSION_KEY);

        if ($fromProfile) {
            return redirect()->to($this->getProfilePathByRole($role))->with('success', 'Kata sandi baru berhasil dibuat.');
        }

        $redirectTo = ($role === 'admin') ? '/portal-admin/login' : '/login';

        return redirect()->to($redirectTo)->with('success', 'Kata sandi baru berhasil dibuat.');
    }

    public function resendOtp()
    {
        if ($this->isRateLimited('resend', 5, 120)) {
            return redirect()->to('/reset-password')->with('error', 'Terlalu banyak permintaan kirim ulang OTP. Silakan tunggu sebentar.');
        }

        $pending = session()->get(self::SESSION_KEY);
        if (empty($pending)) {
            return redirect()->to('/lupa-password')->with('error', 'Sesi reset kata sandi telah berakhir. Silakan ulangi permintaan.');
        }

        $sisaDetik = (int) ($pending['expires_at'] ?? 0) - time();
        if ($sisaDetik > 0) {
            return redirect()->to('/reset-password')->with(
                'error',
                'Kode OTP sebelumnya masih aktif (' . $sisaDetik . ' detik tersisa). Tunggu hingga waktu habis untuk meminta OTP baru.'
            );
        }

        $otp        = (string) random_int(100000, 999999);
        $mailResult = $this->sendResetOtpEmail(
            (string) $pending['email'],
            (string) ($pending['nama_lengkap'] ?? 'Peserta'),
            $otp
        );

        if (!$mailResult['ok']) {
            log_message('error', 'Gagal kirim ulang OTP reset sandi: ' . $mailResult['error']);
            return redirect()->to('/reset-password')->with('error', 'Gagal mengirim ulang kode OTP. Periksa koneksi dan SMTP.');
        }

        $pending['otp_hash']   = password_hash($otp, PASSWORD_DEFAULT);
        $pending['expires_at'] = time() + self::OTP_TTL_SECONDS;
        $pending['attempts']   = 0;
        session()->set(self::SESSION_KEY, $pending);

        return redirect()->to('/reset-password')->with(
            'success',
            'Kode OTP baru telah dikirim ke ' . (string) ($pending['masked_email'] ?? '') . '. Kode lama sudah tidak berlaku.'
        );
    }
}