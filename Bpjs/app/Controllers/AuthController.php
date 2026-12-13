<?php

namespace App\Controllers;

use App\Models\UserModel;
use Config\Services;

class AuthController extends BaseController
{
    protected const OTP_TTL_SECONDS = 120; // Masa berlaku OTP registrasi: 120 detik (2 menit)

    protected function checkRateLimit(string $scope, int $maxAttempts = 5, int $seconds = 60): bool
    {
        $throttler = Services::throttler();
        $key       = $scope . '_' . md5((string) $this->request->getIPAddress());

        return $throttler->check($key, $maxAttempts, $seconds) !== false;
    }

    protected function formatOtpDurationLabel(): string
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

    public function login()
    {
        helper(['form']);

        $session = session();
        $userId  = (int) $session->get('id');
        $role    = strtolower(trim((string) $session->get('role')));

        if ($session->get('isLoggedIn') === true && $userId > 0 && $role !== '') {
            $userModel = new UserModel();
            $dbUser    = $userModel->find($userId);
            $dbRole    = strtolower(trim((string) ($dbUser['role'] ?? '')));

            if ($dbUser && (int) ($dbUser['is_active'] ?? 1) === 1 && $dbRole === $role) {
                if ($role === 'admin') {
                    return redirect()->to('/admin/dashboard');
                }
                if ($role === 'petugas') {
                    return redirect()->to('/petugas/dashboard');
                }
                return redirect()->to('/dashboard');
            }

            $this->clearAuthSession();
        }

        return view('auth/login');
    }

    public function attemptLogin()
    {
        helper(['form']);

        if (!$this->checkRateLimit('login_public', 5, 60)) {
            return redirect()->to('/login')->withInput()->with(
                'error',
                'Terlalu banyak percobaan login. Silakan tunggu 1 menit sebelum mencoba kembali.'
            );
        }

        $session   = session();
        $userModel = new UserModel();

        $identitas = trim((string) $this->request->getPost('identitas'));
        $password  = (string) $this->request->getPost('password');

        if ($identitas === '' || $password === '') {
            return redirect()->to('/login')->withInput()->with('error', 'NIK/Email dan kata sandi wajib diisi.');
        }

        $user = $userModel->groupStart()
            ->where('email', strtolower($identitas))
            ->orWhere('nik', $identitas)
            ->orWhere('nama_lengkap', $identitas)
            ->groupEnd()
            ->first();

        if (!$user || empty($user['password']) || !password_verify($password, (string) $user['password'])) {
            return redirect()->to('/login')->withInput()->with('error', 'Identitas atau kata sandi yang Anda masukkan salah.');
        }

        if (isset($user['is_active']) && (int) $user['is_active'] === 0) {
            return redirect()->to('/login')->withInput()->with('error', 'Akun Anda sedang dinonaktifkan oleh Administrator.');
        }

        $role = strtolower(trim((string) ($user['role'] ?? 'user')));

        if ($role === 'user' && (int) ($user['is_verified'] ?? 0) !== 1) {
            return redirect()->to('/login')->withInput()->with(
                'error',
                'Email Anda belum diverifikasi. Silakan selesaikan verifikasi OTP email terlebih dahulu.'
            );
        }

        $intendedUrl = (string) ($session->get('intended_url') ?? '');
        $session->remove('intended_url');

        $session->regenerate(true);

        $session->set([
            'id'                => (int) $user['id'],
            'nik'               => (string) $user['nik'],
            'nama_lengkap'      => (string) $user['nama_lengkap'],
            'email'             => (string) $user['email'],
            'foto_profil'       => (string) ($user['foto_profil'] ?? ''),
            'role'              => $role,
            'is_jkn_registered' => (int) ($user['is_jkn_registered'] ?? 0),
            'can_create'        => (int) ($user['can_create'] ?? 1),
            'can_read'          => (int) ($user['can_read'] ?? 1),
            'can_update'        => (int) ($user['can_update'] ?? 1),
            'can_delete'        => (int) ($user['can_delete'] ?? 1),
            'isLoggedIn'        => true,
        ]);

        $session->setFlashdata('just_logged_in', true);

        if ($role === 'admin') {
            return redirect()->to('/admin/dashboard');
        }
        if ($role === 'petugas') {
            return redirect()->to('/petugas/dashboard');
        }

        if ($intendedUrl !== '' && str_starts_with($intendedUrl, '/dashboard')) {
            return redirect()->to($intendedUrl);
        }

        return redirect()->to('/dashboard');
    }

    // ==================== JALUR LOGIN KHUSUS ADMINISTRATOR ====================

    public function adminLogin()
    {
        helper(['form']);
        $session = session();

        if ($session->get('isLoggedIn') === true && strtolower(trim((string) $session->get('role'))) === 'admin') {
            return redirect()->to('/admin/dashboard');
        }

        return view('auth/admin_login', [
            'title' => 'Portal Internal Administrator - BPJS Kesehatan',
        ]);
    }

    public function attemptAdminLogin()
    {
        helper(['form']);

        if (!$this->checkRateLimit('login_admin', 5, 60)) {
            return redirect()->to('/portal-admin/login')->withInput()->with(
                'error',
                'Terlalu banyak percobaan login Administrator. Tunggu 1 menit lalu coba kembali.'
            );
        }

        $session   = session();
        $userModel = new UserModel();

        $identitas = trim((string) $this->request->getPost('identitas'));
        $password  = (string) $this->request->getPost('password');

        if ($identitas === '' || $password === '') {
            return redirect()->to('/portal-admin/login')->withInput()->with('error', 'Identitas dan kata sandi Administrator wajib diisi.');
        }

        $user = $userModel->groupStart()
            ->where('email', strtolower($identitas))
            ->orWhere('nik', $identitas)
            ->orWhere('nama_lengkap', $identitas)
            ->groupEnd()
            ->first();

        if (
            !$user
            || (isset($user['is_active']) && (int) $user['is_active'] === 0)
            || strtolower(trim((string) ($user['role'] ?? ''))) !== 'admin'
            || empty($user['password'])
            || !password_verify($password, (string) $user['password'])
        ) {
            return redirect()->to('/portal-admin/login')->withInput()->with('error', 'Akses ditolak. Kredensial bukan milik Administrator aktif.');
        }

        $session->regenerate(true);

        $session->set([
            'id'                => (int) $user['id'],
            'nik'               => (string) $user['nik'],
            'nama_lengkap'      => (string) $user['nama_lengkap'],
            'email'             => (string) $user['email'],
            'foto_profil'       => (string) ($user['foto_profil'] ?? ''),
            'role'              => 'admin',
            'is_jkn_registered' => (int) ($user['is_jkn_registered'] ?? 1),
            'can_create'        => (int) ($user['can_create'] ?? 1),
            'can_read'          => (int) ($user['can_read'] ?? 1),
            'can_update'        => (int) ($user['can_update'] ?? 1),
            'can_delete'        => (int) ($user['can_delete'] ?? 1),
            'isLoggedIn'        => true,
        ]);

        $session->setFlashdata('just_logged_in', true);

        return redirect()->to('/admin/dashboard');
    }

    public function register()
    {
        helper(['form']);
        return view('auth/register');
    }

    public function captcha()
    {
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $code  = '';
        for ($i = 0; $i < 6; $i++) {
            $code .= $chars[random_int(0, strlen($chars) - 1)];
        }

        session()->set('captcha_code', $code);

        $width  = 210;
        $height = 58;
        $svg    = '<svg xmlns="http://www.w3.org/2000/svg" width="' . $width . '" height="' . $height . '" viewBox="0 0 ' . $width . ' ' . $height . '">';
        $svg   .= '<rect width="100%" height="100%" rx="10" fill="#eef4fb"/>';

        for ($i = 0; $i < 6; $i++) {
            $x1    = random_int(0, $width);
            $y1    = random_int(0, $height);
            $cx    = random_int(20, $width - 20);
            $cy    = random_int(0, $height);
            $x2    = random_int(0, $width);
            $y2    = random_int(0, $height);
            $color = sprintf('#%02x%02x%02x', random_int(140, 200), random_int(160, 210), random_int(190, 230));
            $svg  .= '<path d="M ' . $x1 . ' ' . $y1 . ' Q ' . $cx . ' ' . $cy . ' ' . $x2 . ' ' . $y2 . '" stroke="' . $color . '" stroke-width="1.5" fill="none"/>';
        }

        for ($i = 0; $i < 35; $i++) {
            $cx   = random_int(4, $width - 4);
            $cy   = random_int(4, $height - 4);
            $r    = random_int(1, 2);
            $svg .= '<circle cx="' . $cx . '" cy="' . $cy . '" r="' . $r . '" fill="#94a3b8" opacity="0.45"/>';
        }

        $colors = ['#0252ad', '#1a4f85', '#0f766e', '#1d4ed8', '#334155', '#0369a1'];
        for ($i = 0; $i < strlen($code); $i++) {
            $x      = 22 + ($i * 30) + random_int(-3, 3);
            $y      = random_int(34, 44);
            $rotate = random_int(-28, 28);
            $size   = random_int(24, 30);
            $color  = $colors[random_int(0, count($colors) - 1)];
            $char   = $code[$i];

            $svg .= '<text x="' . $x . '" y="' . $y . '" font-family="monospace, sans-serif" font-size="' . $size . '" font-weight="800" fill="' . $color . '" transform="rotate(' . $rotate . ' ' . $x . ' ' . $y . ')">' . $char . '</text>';
        }

        $svg .= '</svg>';

        return $this->response
            ->setHeader('Content-Type', 'image/svg+xml')
            ->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->setBody($svg);
    }

    protected function isValidEmailDomain(string $email): bool
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        $parts  = explode('@', $email);
        $domain = strtolower(trim($parts[1] ?? ''));

        if ($domain === '') {
            return false;
        }

        return checkdnsrr($domain, 'MX') || checkdnsrr($domain, 'A');
    }

    protected function sendOtpEmail(string $toEmail, string $nama, string $otp): array
    {
        return Services::notification()->sendOtpCode(
            $toEmail,
            $nama,
            $otp,
            'register',
            $this->formatOtpDurationLabel()
        );
    }

    public function attemptRegister()
    {
        helper(['form']);

        if (!$this->checkRateLimit('register_public', 5, 60)) {
            return redirect()->back()->withInput()->with(
                'error',
                'Terlalu banyak percobaan pendaftaran. Silakan tunggu 1 menit.'
            );
        }

        $rules = [
            'nik'          => [
                'rules'  => 'required|numeric|is_unique[users.nik]|min_length[16]|max_length[16]',
                'errors' => [
                    'required'   => 'NIK wajib diisi.',
                    'numeric'    => 'NIK harus berupa angka.',
                    'is_unique'  => 'NIK ini sudah terdaftar.',
                    'min_length' => 'NIK harus tepat 16 digit.',
                    'max_length' => 'NIK harus tepat 16 digit.',
                ],
            ],
            'nama_lengkap' => [
                'rules'  => 'required|min_length[3]',
                'errors' => [
                    'required'   => 'Nama lengkap wajib diisi.',
                    'min_length' => 'Nama lengkap minimal 3 karakter.',
                ],
            ],
            'email'        => [
                'rules'  => 'required|valid_email|is_unique[users.email]',
                'errors' => [
                    'required'    => 'Email wajib diisi.',
                    'valid_email' => 'Format email tidak valid.',
                    'is_unique'   => 'Email ini sudah terdaftar.',
                ],
            ],
            'password'     => [
                'rules'  => 'required|min_length[6]',
                'errors' => [
                    'required'   => 'Kata sandi wajib diisi.',
                    'min_length' => 'Kata sandi minimal 6 karakter.',
                ],
            ],
            'confpassword' => [
                'rules'  => 'required|matches[password]',
                'errors' => [
                    'required' => 'Konfirmasi kata sandi wajib diisi.',
                    'matches'  => 'Konfirmasi kata sandi tidak cocok dengan kata sandi.',
                ],
            ],
            'captcha'      => [
                'rules'  => 'required',
                'errors' => [
                    'required' => 'Kode keamanan (CAPTCHA) wajib diisi.',
                ],
            ],
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $inputCaptcha   = strtoupper(trim((string) $this->request->getPost('captcha')));
        $sessionCaptcha = strtoupper((string) session()->get('captcha_code'));
        session()->remove('captcha_code');

        if ($sessionCaptcha === '' || $inputCaptcha !== $sessionCaptcha) {
            return redirect()->back()->withInput()->with('errors', [
                'captcha' => 'Kode keamanan (CAPTCHA) tidak sesuai. Silakan ketik ulang huruf acak pada gambar.',
            ]);
        }

        $email = strtolower(trim((string) $this->request->getPost('email')));
        if (!$this->isValidEmailDomain($email)) {
            return redirect()->back()->withInput()->with('errors', [
                'email' => 'Domain email tidak valid atau tidak dapat menerima email. Gunakan alamat email aktif.',
            ]);
        }

        $nama = trim((string) $this->request->getPost('nama_lengkap'));
        $otp  = (string) random_int(100000, 999999);

        $mailResult = $this->sendOtpEmail($email, $nama, $otp);
        if (!$mailResult['ok']) {
            log_message('error', 'Gagal kirim OTP pendaftaran: ' . $mailResult['error']);

            return redirect()->back()->withInput()->with(
                'error',
                'Gagal mengirim kode OTP ke email tersebut. Pastikan alamat email aktif dan konfigurasi SMTP benar.'
            );
        }

        session()->set('pending_register', [
            'nik'          => trim((string) $this->request->getPost('nik')),
            'nama_lengkap' => $nama,
            'email'        => $email,
            'password'     => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'otp_hash'     => password_hash($otp, PASSWORD_DEFAULT),
            'expires_at'   => time() + self::OTP_TTL_SECONDS,
            'attempts'     => 0,
        ]);

        return redirect()->to('/verify-otp')->with(
            'success',
            'Kode OTP 6 digit telah dikirim ke ' . $email . '. Masukkan sebelum hitungan mundur berakhir.'
        );
    }

    public function verifyOtpForm()
    {
        $pending = session()->get('pending_register');
        if (empty($pending)) {
            return redirect()->to('/register')->with('error', 'Sesi pendaftaran tidak ditemukan atau sudah berakhir. Silakan daftar ulang.');
        }

        $expiresAt        = (int) ($pending['expires_at'] ?? 0);
        $remainingSeconds = max(0, $expiresAt - time());

        return view('auth/verify_otp', [
            'title'             => 'Verifikasi Kode OTP Email - BPJS Kesehatan',
            'email'             => (string) ($pending['email'] ?? ''),
            'remaining_seconds' => $remainingSeconds,
            'otp_ttl'           => self::OTP_TTL_SECONDS,
        ]);
    }

    public function attemptVerifyOtp()
    {
        if (!$this->checkRateLimit('verify_otp', 5, 60)) {
            return redirect()->to('/verify-otp')->with('error', 'Terlalu banyak percobaan OTP. Silakan tunggu 1 menit.');
        }

        $pending = session()->get('pending_register');
        if (empty($pending)) {
            return redirect()->to('/register')->with('error', 'Sesi verifikasi sudah berakhir. Silakan daftar ulang.');
        }

        if (time() > (int) ($pending['expires_at'] ?? 0)) {
            return redirect()->to('/verify-otp')->with('error', 'Kode OTP sudah hangus dan tidak berlaku lagi. Klik Kirim Ulang OTP untuk mendapatkan kode baru.');
        }

        $inputOtp = trim((string) $this->request->getPost('otp'));
        if (!preg_match('/^\d{6}$/', $inputOtp)) {
            return redirect()->to('/verify-otp')->with('error', 'Kode OTP harus berupa 6 digit angka.');
        }

        if (!password_verify($inputOtp, (string) $pending['otp_hash'])) {
            $pending['attempts'] = ((int) ($pending['attempts'] ?? 0)) + 1;

            if ($pending['attempts'] >= 5) {
                session()->remove('pending_register');
                return redirect()->to('/register')->with('error', 'Terlalu banyak percobaan OTP salah. Silakan daftar ulang menggunakan email yang benar.');
            }

            session()->set('pending_register', $pending);
            $sisa = 5 - $pending['attempts'];

            return redirect()->to('/verify-otp')->with('error', 'Kode OTP salah. Sisa percobaan: ' . $sisa . '.');
        }

        $userModel = new UserModel();
        if ($userModel->where('nik', $pending['nik'])->orWhere('email', $pending['email'])->first()) {
            session()->remove('pending_register');
            return redirect()->to('/login')->with('error', 'NIK atau Email tersebut sudah terdaftar. Silakan langsung login.');
        }

        $newUserId = (int) $userModel->insert([
            'nik'               => $pending['nik'],
            'nama_lengkap'      => $pending['nama_lengkap'],
            'email'             => $pending['email'],
            'password'          => $pending['password'],
            'role'              => 'user',
            'is_jkn_registered' => 0,
            'is_active'         => 1,
            'is_verified'       => 1,
            'email_verified_at' => date('Y-m-d H:i:s'),
            'can_create'        => 1,
            'can_read'          => 1,
            'can_update'        => 1,
            'can_delete'        => 1,
        ], true);

        // Kirim email resmi pemberitahuan akun berhasil dibuat & aktif
        try {
            Services::notification()->notifyAccountCreated(
                $newUserId,
                (string) $pending['nik'],
                (string) $pending['nama_lengkap'],
                (string) $pending['email']
            );
        } catch (\Throwable $e) {
            log_message('warning', 'Gagal kirim email selamat datang akun baru: ' . $e->getMessage());
        }

        session()->remove('pending_register');

        return redirect()->to('/login')->with('success', 'Email berhasil diverifikasi dan akun Anda telah dibuat! Konfirmasi aktivasi telah dikirim ke email Anda.');
    }

    public function resendOtp()
    {
        if (!$this->checkRateLimit('resend_otp', 5, 120)) {
            return redirect()->to('/verify-otp')->with('error', 'Terlalu banyak permintaan kirim ulang OTP. Silakan tunggu sebentar.');
        }

        $pending = session()->get('pending_register');
        if (empty($pending)) {
            return redirect()->to('/register')->with('error', 'Sesi pendaftaran tidak ditemukan. Silakan daftar ulang.');
        }

        $sisaDetik = (int) ($pending['expires_at'] ?? 0) - time();
        if ($sisaDetik > 0) {
            return redirect()->to('/verify-otp')->with(
                'error',
                'Kode OTP sebelumnya masih aktif (' . $sisaDetik . ' detik tersisa). Tunggu hingga waktu habis untuk meminta OTP baru.'
            );
        }

        $otp        = (string) random_int(100000, 999999);
        $mailResult = $this->sendOtpEmail($pending['email'], $pending['nama_lengkap'], $otp);

        if (!$mailResult['ok']) {
            log_message('error', 'Gagal kirim ulang OTP: ' . $mailResult['error']);
            return redirect()->to('/verify-otp')->with('error', 'Gagal mengirim ulang kode OTP. Cek koneksi dan SMTP.');
        }

        // Kode lama hangus karena hash ditimpa kode baru
        $pending['otp_hash']   = password_hash($otp, PASSWORD_DEFAULT);
        $pending['expires_at'] = time() + self::OTP_TTL_SECONDS;
        $pending['attempts']   = 0;
        session()->set('pending_register', $pending);

        return redirect()->to('/verify-otp')->with('success', 'Kode OTP baru telah dikirim ke ' . $pending['email'] . '. Kode lama sudah tidak berlaku.');
    }

    protected function clearAuthSession(): void
    {
        $session = session();
        $session->remove([
            'id',
            'nik',
            'nama_lengkap',
            'email',
            'foto_profil',
            'role',
            'is_jkn_registered',
            'can_create',
            'can_read',
            'can_update',
            'can_delete',
            'intended_url',
            'petugas_access_logged',
            'isLoggedIn',
        ]);
        $session->destroy();
    }

    public function logout()
    {
        $this->clearAuthSession();
        $sessionConfig = config('Session');

        return redirect()
            ->to('/')
            ->deleteCookie($sessionConfig->cookieName);
    }

    public function autoLogout()
    {
        $this->clearAuthSession();
        $sessionConfig = config('Session');

        return redirect()
            ->to('/')
            ->deleteCookie($sessionConfig->cookieName);
    }
}