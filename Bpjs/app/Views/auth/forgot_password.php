<?= $this->extend('layout/auth_main') ?>

<?= $this->section('content') ?>
<div class="container" style="padding-top: 80px; padding-bottom: 80px;">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="bento-card p-0 overflow-hidden shadow-lg border-0" style="border-radius: 24px;">
                <div class="row g-0">

                    <!-- SISI KIRI: Form Minta OTP Reset -->
                    <div class="col-lg-6 p-4 p-md-5 bg-white">
                        <div class="mb-4">
                            <h3 class="fw-bold text-dark mb-1">Lupa Kata Sandi</h3>
                            <p class="text-muted small">Masukkan Email atau NIK terdaftar untuk menerima kode OTP 6 digit pengaturan ulang kata sandi.</p>
                        </div>

                        <?php if (session()->getFlashdata('error')): ?>
                            <div class="alert alert-danger py-2 small rounded-3"><?= esc((string) session()->getFlashdata('error')) ?></div>
                        <?php endif; ?>
                        <?php if (session()->getFlashdata('success')): ?>
                            <div class="alert alert-success py-2 small rounded-3"><?= esc((string) session()->getFlashdata('success')) ?></div>
                        <?php endif; ?>

                        <form action="<?= base_url('lupa-password') ?>" method="post">
                            <?= csrf_field() ?>

                            <div class="mb-4">
                                <label for="fpIdentitas" class="form-label fw-medium small text-secondary">Email atau NIK Terdaftar</label>
                                <input id="fpIdentitas" type="text" name="identitas" class="form-control rounded-3" placeholder="contoh@gmail.com atau 16 digit NIK" value="<?= esc((string) old('identitas')) ?>" required autofocus>
                                <div class="form-text" style="font-size: 0.78rem;">
                                    Kode OTP akan dikirim langsung ke alamat email aktif yang terhubung dengan akun Anda.
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary-custom w-100 py-3 shadow-sm">
                                Kirim Kode OTP
                            </button>
                        </form>

                        <div class="text-center mt-4">
                            <a href="<?= base_url('login') ?>" class="text-decoration-none small fw-semibold text-primary">
                                &larr; Kembali ke Halaman Masuk
                            </a>
                        </div>
                    </div>

                    <!-- SISI KANAN: Panel Visual Biru -->
                    <div class="col-lg-6 p-4 p-md-5 d-flex flex-column justify-content-between text-white" style="background-color: var(--primary);">
                        <div>
                            <span class="badge bg-white text-primary px-3 py-2 rounded-pill fw-semibold mb-3" style="font-size: 0.75rem;">KEAMANAN AKUN</span>
                            <h4 class="fw-bold mb-3">Pulihkan Akses Anda</h4>
                            <p class="small opacity-90" style="line-height: 1.6;">
                                Demi menjaga keamanan data kepesertaan JKN-KIS, pengaturan ulang kata sandi wajib melalui verifikasi kode OTP 6 digit yang hanya berlaku selama 10 menit.
                            </p>
                        </div>

                        <div class="bg-white text-dark p-3 rounded-4 shadow-sm mt-4">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="fw-semibold small">Email Sudah Tidak Aktif?</span>
                            </div>
                            <p class="text-muted mb-0" style="font-size: 0.8rem;">Hubungi Care Center <strong>165</strong> atau petugas cabang untuk bantuan pemulihan akun.</p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>