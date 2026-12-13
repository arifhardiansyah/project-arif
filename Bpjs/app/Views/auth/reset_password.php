<?php
$maskedEmail      = (string) ($masked_email ?? '');
$remainingSeconds = max(0, (int) ($remaining_seconds ?? 0));
$otpTtl           = max(1, (int) ($otp_ttl ?? 120));
$isExpiredInit    = ($remainingSeconds <= 0);
$errors           = session()->getFlashdata('errors');

$initMins = str_pad((string) floor($remainingSeconds / 60), 2, '0', STR_PAD_LEFT);
$initSecs = str_pad((string) ($remainingSeconds % 60), 2, '0', STR_PAD_LEFT);
$initPct  = (int) round(($remainingSeconds / $otpTtl) * 100);
?>
<?= $this->extend('layout/auth_main') ?>

<?= $this->section('content') ?>
<style>
.otp-timer-box {
    border-radius: 10px;
    padding: 10px 14px;
    border: 1px solid #dbeafe;
    background: #f8fafc;
    color: #1e293b;
}
.otp-timer-box.is-warning {
    border-color: #fde68a;
    background: #fffbeb;
    color: #92400e;
}
.otp-timer-box.is-expired {
    border-color: #fecaca;
    background: #fef2f2;
    color: #991b1b;
}
.otp-timer-digits {
    font-variant-numeric: tabular-nums;
    font-size: 0.95rem;
    font-weight: 700;
}
.otp-progress-track {
    height: 4px;
    border-radius: 999px;
    background: rgba(15, 23, 42, 0.08);
    overflow: hidden;
    margin-top: 8px;
}
.otp-progress-bar {
    height: 100%;
    border-radius: 999px;
    background: #0252ad;
    transition: width 0.3s linear;
}
.otp-timer-box.is-warning .otp-progress-bar { background: #d97706; }
.otp-timer-box.is-expired .otp-progress-bar { background: #dc2626; }
</style>

<div class="container" style="padding-top: 64px; padding-bottom: 64px;">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="bento-card p-0 overflow-hidden shadow-lg border-0" style="border-radius: 24px;">
                <div class="row g-0">

                    <!-- SISI KIRI: Countdown + Input OTP + Password Baru -->
                    <div class="col-lg-6 p-4 p-md-5 bg-white">
                        <div class="mb-3">
                            <h3 class="fw-bold text-dark mb-1">Atur Ulang Kata Sandi</h3>
                            <p class="text-muted small mb-0">
                                Masukkan kode OTP 6 digit yang dikirim ke <strong class="text-dark"><?= esc($maskedEmail) ?></strong> sebelum waktu berakhir.
                            </p>
                        </div>

                        <?php if (session()->getFlashdata('error')): ?>
                            <div class="alert alert-danger py-2 small rounded-3 mb-3"><?= esc((string) session()->getFlashdata('error')) ?></div>
                        <?php endif; ?>
                        <?php if (session()->getFlashdata('success')): ?>
                            <div class="alert alert-success py-2 small rounded-3 mb-3"><?= esc((string) session()->getFlashdata('success')) ?></div>
                        <?php endif; ?>
                        <?php if (!empty($errors) && is_array($errors)): ?>
                            <div class="alert alert-danger py-2 small rounded-3 mb-3">
                                <ul class="mb-0 ps-3">
                                    <?php foreach ($errors as $err): ?>
                                        <li><?= esc((string) $err) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <!-- Hitungan Mundur OTP -->
                        <div id="otpTimerBox" class="otp-timer-box mb-3 <?= $isExpiredInit ? 'is-expired' : '' ?>">
                            <div class="d-flex align-items-center justify-content-between gap-2">
                                <span class="small fw-semibold" id="otpTimerLabel">
                                    <?= $isExpiredInit ? 'Kode OTP hangus' : 'Batas waktu kode OTP' ?>
                                </span>
                                <span id="otpCountdownText" class="otp-timer-digits"><?= esc($initMins . ':' . $initSecs) ?></span>
                            </div>
                            <div class="otp-progress-track">
                                <div id="otpProgressBar" class="otp-progress-bar" style="width: <?= $initPct ?>%;"></div>
                            </div>
                        </div>

                        <!-- Form Verifikasi OTP & Sandi Baru -->
                        <form action="<?= base_url('reset-password') ?>" method="post" id="resetPasswordForm">
                            <?= csrf_field() ?>

                            <div class="mb-3">
                                <label for="resetOtp" class="form-label fw-medium small text-secondary">Kode OTP (6 Digit)</label>
                                <input id="resetOtp"
                                       type="text"
                                       name="otp"
                                       maxlength="6"
                                       minlength="6"
                                       pattern="\d{6}"
                                       inputmode="numeric"
                                       autocomplete="one-time-code"
                                       class="form-control rounded-3 text-center fw-bold"
                                       style="letter-spacing: 0.45rem; font-size: 1.25rem;"
                                       placeholder="000000"
                                       <?= $isExpiredInit ? 'disabled' : '' ?>
                                       required
                                       autofocus>
                            </div>

                            <div class="mb-3">
                                <label for="resetPass" class="form-label fw-medium small text-secondary">Kata Sandi Baru</label>
                                <input id="resetPass" type="password" name="password" minlength="6" class="form-control rounded-3" placeholder="Minimal 6 karakter" <?= $isExpiredInit ? 'disabled' : '' ?> required>
                            </div>

                            <div class="mb-4">
                                <label for="resetConfPass" class="form-label fw-medium small text-secondary">Konfirmasi Kata Sandi Baru</label>
                                <input id="resetConfPass" type="password" name="confpassword" minlength="6" class="form-control rounded-3" placeholder="Ulangi kata sandi baru" <?= $isExpiredInit ? 'disabled' : '' ?> required>
                            </div>

                            <button type="submit" id="btnSavePassword" class="btn btn-primary-custom w-100 py-3 shadow-sm" <?= $isExpiredInit ? 'disabled' : '' ?>>
                                Simpan Kata Sandi Baru
                            </button>
                        </form>

                        <!-- Muncul otomatis setelah waktu OTP habis (00:00) -->
                        <div id="resendOtpSection" class="text-center mt-3 <?= $isExpiredInit ? '' : 'd-none' ?>">
                            <span class="small text-muted">Belum menerima OTP?</span>
                            <form action="<?= base_url('reset-password/resend') ?>" method="post" class="d-inline ms-1">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-link p-0 align-baseline text-decoration-none fw-semibold small text-primary">
                                    Kirim Ulang OTP
                                </button>
                            </form>
                        </div>

                        <div class="text-center mt-3 pt-3 border-top">
                            <a href="<?= base_url('lupa-password') ?>" class="text-decoration-none small text-secondary">
                                &larr; Ganti Email / NIK
                            </a>
                        </div>
                    </div>

                    <!-- SISI KANAN: Panel Visual Biru -->
                    <div class="col-lg-6 p-4 p-md-5 d-flex flex-column justify-content-between text-white" style="background-color: var(--primary);">
                        <div>
                            <span class="badge bg-white text-primary px-3 py-2 rounded-pill fw-semibold mb-3" style="font-size: 0.75rem;">VERIFIKASI OTP</span>
                            <h4 class="fw-bold mb-3">Buat Sandi yang Kuat</h4>
                            <p class="small opacity-90" style="line-height: 1.6;">
                                Gunakan kombinasi huruf dan angka minimal 6 karakter yang belum pernah Anda pakai sebelumnya. Segera masukkan kode OTP sebelum hitungan mundur berakhir.
                            </p>
                        </div>

                        <div class="bg-white text-dark p-3 rounded-4 shadow-sm mt-4">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="fw-semibold small">OTP Belum Masuk atau Hangus?</span>
                            </div>
                            <p class="text-muted mb-0" style="font-size: 0.8rem;">
                                Periksa folder <strong>Spam / Promosi</strong> di email Anda. Tombol <strong>Kirim Ulang OTP</strong> akan muncul otomatis setelah hitungan mundur selesai, dan kode lama otomatis tidak berlaku.
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    const initialRemaining = <?= (int) $remainingSeconds ?>;
    const totalTtl         = <?= (int) $otpTtl ?>;

    const timerBox      = document.getElementById('otpTimerBox');
    const timerLabel    = document.getElementById('otpTimerLabel');
    const timerDigits   = document.getElementById('otpCountdownText');
    const progressBar   = document.getElementById('otpProgressBar');
    const resendSection = document.getElementById('resendOtpSection');

    const formControls = [
        document.getElementById('resetOtp'),
        document.getElementById('resetPass'),
        document.getElementById('resetConfPass'),
        document.getElementById('btnSavePassword'),
    ];

    function formatMMSS(sec) {
        const s = Math.max(0, sec);
        const m = String(Math.floor(s / 60)).padStart(2, '0');
        const r = String(s % 60).padStart(2, '0');
        return m + ':' + r;
    }

    function applyExpiredState() {
        timerBox.classList.remove('is-warning');
        timerBox.classList.add('is-expired');
        timerLabel.textContent = 'Kode OTP hangus';
        timerDigits.textContent = '00:00';
        progressBar.style.width = '0%';

        formControls.forEach(function (el) {
            if (el) el.disabled = true;
        });

        resendSection.classList.remove('d-none');
    }

    if (initialRemaining <= 0) {
        applyExpiredState();
        return;
    }

    const endTimeMs = Date.now() + (initialRemaining * 1000);

    function tick() {
        const remaining = Math.max(0, Math.ceil((endTimeMs - Date.now()) / 1000));
        timerDigits.textContent = formatMMSS(remaining);

        const pct = Math.max(0, Math.min(100, (remaining / totalTtl) * 100));
        progressBar.style.width = pct.toFixed(1) + '%';

        if (remaining <= 0) {
            applyExpiredState();
            clearInterval(intervalId);
            return;
        }

        timerBox.classList.toggle('is-warning', remaining <= 20);
    }

    tick();
    const intervalId = setInterval(tick, 250);
    document.addEventListener('visibilitychange', function () {
        if (!document.hidden) tick();
    });
})();
</script>
<?= $this->endSection() ?>