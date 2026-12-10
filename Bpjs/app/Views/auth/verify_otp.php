<?php
/** @var string $title */
/** @var string $email */
$title = (string) ($title ?? 'Verifikasi Kode OTP Email - BPJS Kesehatan');
$email = (string) ($email ?? '');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .otp-card {
            width: 100%;
            max-width: 440px;
            background: #ffffff;
            border-radius: 22px;
            padding: 36px 32px;
            box-shadow: 0 16px 40px rgba(2, 82, 173, 0.12);
            border: 1px solid #e2e8f0;
        }
        .otp-icon {
            width: 60px;
            height: 60px;
            border-radius: 16px;
            background: rgba(2, 82, 173, 0.1);
            color: #0252ad;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.75rem;
            margin-bottom: 14px;
        }
        .otp-input {
            letter-spacing: 0.45em;
            font-size: 1.45rem;
            font-weight: 700;
            text-align: center;
            padding: 12px 16px;
            border-radius: 12px;
        }
        .btn-otp-primary {
            background: #0252ad;
            border: 0;
            color: #ffffff;
            font-weight: 600;
            border-radius: 12px;
            padding: 12px;
        }
        .btn-otp-primary:hover {
            background: #003d82;
            color: #ffffff;
        }
    </style>
</head>
<body>
    <main class="otp-card">
        <div class="text-center mb-4">
            <div class="otp-icon" aria-hidden="true">
                <i class="bi bi-envelope-check-fill"></i>
            </div>
            <h1 class="h4 fw-bold text-dark mb-1">Verifikasi Kode OTP</h1>
            <p class="text-secondary small mb-0">
                Masukkan 6 digit kode verifikasi yang telah dikirim ke<br>
                <strong class="text-dark"><?= esc($email) ?></strong>
            </p>
        </div>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show py-2 small rounded-3" role="alert">
                <i class="bi bi-check-circle-fill me-1" aria-hidden="true"></i>
                <?= esc((string) session()->getFlashdata('success')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show py-2 small rounded-3" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-1" aria-hidden="true"></i>
                <?= esc((string) session()->getFlashdata('error')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        <?php endif; ?>

        <!-- Form Verifikasi OTP -->
        <form action="<?= base_url('verify-otp') ?>" method="POST" class="mb-3">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label for="inputOtpCode" class="form-label small fw-semibold text-secondary">Kode OTP (6 Digit Angka)</label>
                <input id="inputOtpCode"
                       type="text"
                       name="otp"
                       class="form-control otp-input"
                       maxlength="6"
                       minlength="6"
                       pattern="[0-9]{6}"
                       inputmode="numeric"
                       autocomplete="one-time-code"
                       placeholder="000000"
                       required
                       autofocus>
            </div>
            <button type="submit" class="btn btn-otp-primary w-100">
                <i class="bi bi-shield-check me-1" aria-hidden="true"></i> Verifikasi &amp; Buat Akun
            </button>
        </form>

        <!-- Form Kirim Ulang OTP (Wajib POST + CSRF) -->
        <div class="text-center border-top pt-3">
            <p class="small text-secondary mb-2">Belum menerima kode OTP atau kode kedaluwarsa?</p>
            <form action="<?= base_url('resend-otp') ?>" method="POST" class="d-inline">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-outline-primary btn-sm rounded-pill px-4 fw-semibold">
                    <i class="bi bi-arrow-clockwise me-1" aria-hidden="true"></i> Kirim Ulang OTP
                </button>
            </form>
            <div class="mt-3">
                <a href="<?= base_url('register') ?>" class="small text-secondary text-decoration-none">
                    &larr; Kembali ke Pendaftaran
                </a>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>