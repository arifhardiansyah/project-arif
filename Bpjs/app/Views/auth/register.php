<?= $this->extend('layout/auth_main') ?>

<?= $this->section('content') ?>
<div class="container" style="padding-top: 80px; padding-bottom: 80px;">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="bento-card p-0 overflow-hidden shadow-lg border-0" style="border-radius: 24px;">
                <div class="row g-0">

                    <!-- SISI KIRI: Form Pendaftaran -->
                    <div class="col-lg-7 p-4 p-md-5 bg-white">
                        <div class="mb-4">
                            <h1 class="h3 fw-bold text-dark mb-1">Daftar Akun Baru</h1>
                            <p class="text-muted small mb-0">Lengkapi data diri Anda untuk mengakses layanan BPJS Kesehatan &amp; Mobile JKN.</p>
                        </div>

                        <?php if (session()->getFlashdata('error')) : ?>
                            <div class="alert alert-danger py-2 small rounded-3" role="alert">
                                <?= esc((string) session()->getFlashdata('error')) ?>
                            </div>
                        <?php endif; ?>

                        <?php if (session()->getFlashdata('errors')) : ?>
                            <div class="alert alert-danger py-2 small rounded-3" role="alert">
                                <ul class="mb-0 ps-3">
                                    <?php foreach ((array) session()->getFlashdata('errors') as $error) : ?>
                                        <li><?= esc((string) $error) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <form action="<?= base_url('register') ?>" method="post">
                            <?= csrf_field() ?>

                            <div class="mb-3">
                                <label for="regNik" class="form-label fw-medium small text-secondary">NIK (Nomor Induk Kependudukan)</label>
                                <input id="regNik" type="text" name="nik" maxlength="16" minlength="16" inputmode="numeric" class="form-control rounded-3" value="<?= esc((string) (old('nik') ?? '')) ?>" placeholder="Masukkan 16 digit NIK KTP" required>
                            </div>

                            <div class="mb-3">
                                <label for="regNama" class="form-label fw-medium small text-secondary">Nama Lengkap (Sesuai KTP)</label>
                                <input id="regNama" type="text" name="nama_lengkap" autocomplete="name" class="form-control rounded-3" value="<?= esc((string) (old('nama_lengkap') ?? '')) ?>" placeholder="Nama lengkap Anda" required>
                            </div>

                            <div class="mb-3">
                                <label for="regEmail" class="form-label fw-medium small text-secondary">Email Aktif</label>
                                <input id="regEmail" type="email" name="email" autocomplete="email" aria-describedby="regEmailHelp" class="form-control rounded-3" value="<?= esc((string) (old('email') ?? '')) ?>" placeholder="contoh@gmail.com" required>
                                <div id="regEmailHelp" class="form-text" style="font-size: 0.78rem;">Kode OTP 6 digit verifikasi akan dikirim ke email ini.</div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="regPassword" class="form-label fw-medium small text-secondary">Kata Sandi</label>
                                    <input id="regPassword" type="password" name="password" minlength="6" autocomplete="new-password" class="form-control rounded-3" placeholder="Minimal 6 karakter" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="regConfPassword" class="form-label fw-medium small text-secondary">Ulangi Kata Sandi</label>
                                    <input id="regConfPassword" type="password" name="confpassword" minlength="6" autocomplete="new-password" class="form-control rounded-3" placeholder="Ulangi sandi" required>
                                </div>
                            </div>

                            <!-- Blok CAPTCHA Huruf Acak -->
                            <div class="mb-3">
                                <label for="regCaptcha" class="form-label fw-medium small text-secondary">Kode Keamanan (CAPTCHA)</label>
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <img id="captchaImage" src="<?= base_url('captcha') ?>" alt="Gambar kode keamanan CAPTCHA" class="border rounded-3" style="height: 54px; width: 200px; object-fit: contain; background: #eef4fb;">
                                    <button type="button" id="refreshCaptcha" class="btn btn-outline-secondary rounded-3 d-flex align-items-center justify-content-center" style="height: 54px; width: 48px;" aria-label="Muat ulang kode CAPTCHA" title="Ganti kode acak">
                                        <i class="bi bi-arrow-clockwise fs-5" aria-hidden="true"></i>
                                    </button>
                                </div>
                                <input id="regCaptcha" type="text" name="captcha" maxlength="6" autocomplete="off" class="form-control rounded-3 text-uppercase" placeholder="Ketik 6 karakter acak pada gambar di atas" required>
                            </div>

                            <!-- Persetujuan Kebijakan Privasi & UU PDP -->
                            <div class="form-check mb-4">
                                <input class="form-check-input"
                                       type="checkbox"
                                       name="agree_privacy"
                                       id="agreePrivacy"
                                       value="1"
                                       <?= old('agree_privacy') ? 'checked' : '' ?>
                                       required>
                                <label class="form-check-label small text-secondary" for="agreePrivacy">
                                    Saya telah membaca dan menyetujui
                                    <a href="<?= base_url('kebijakan-privasi') ?>" target="_blank" rel="noopener noreferrer" class="fw-semibold text-primary">
                                        Kebijakan Privasi
                                    </a>
                                    serta pemrosesan data pribadi saya untuk keperluan layanan kepesertaan JKN-KIS.
                                </label>
                            </div>

                            <button type="submit" class="btn btn-primary-custom w-100 py-3 shadow-sm">Selesaikan Registrasi</button>
                        </form>

                        <div class="text-center mt-4">
                            <span class="text-muted small">Sudah punya akun?</span>
                            <a href="<?= base_url('login') ?>" class="text-decoration-none fw-semibold text-primary">Login di sini</a>
                        </div>
                    </div>

                    <!-- SISI KANAN: Panel Bento Visual Biru BPJS -->
                    <div class="col-lg-5 p-4 p-md-5 d-flex flex-column justify-content-between text-white" style="background-color: var(--primary);">
                        <div>
                            <span class="badge bg-white text-primary px-3 py-2 rounded-pill fw-semibold mb-3" style="font-size: 0.75rem;">Portal Registrasi Akun</span>
                            <h2 class="h4 fw-bold mb-3">Transformasi Layanan Kesehatan Digital</h2>
                            <p class="small opacity-90" style="line-height: 1.6;">
                                Nikmati kemudahan pendaftaran kepesertaan, pengubahan data faskes, hingga akses kartu digital dalam satu genggaman.
                            </p>
                        </div>

                        <div class="bg-white text-dark p-3 rounded-4 shadow-sm mt-4">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center" aria-hidden="true" style="width: 28px; height: 28px; font-size: 0.8rem;">&#10003;</div>
                                <span class="fw-semibold small">Keamanan Data Terjamin</span>
                            </div>
                            <p class="text-muted mb-0" style="font-size: 0.8rem;">Setiap pendaftaran dilindungi CAPTCHA, kode OTP email, serta perlindungan data sesuai Kebijakan Privasi.</p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('extra-js') ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const refreshBtn = document.getElementById('refreshCaptcha');
    const captchaImg = document.getElementById('captchaImage');

    if (refreshBtn && captchaImg) {
        refreshBtn.addEventListener('click', function () {
            captchaImg.src = '<?= base_url('captcha') ?>?t=' + Date.now();
        });
    }
});
</script>
<?= $this->endSection() ?>