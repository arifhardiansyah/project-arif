<?= $this->extend('layout/auth_main') ?>

<?= $this->section('content') ?>
<div class="container" style="padding-top: 80px; padding-bottom: 80px;">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="bento-card p-0 overflow-hidden shadow-lg border-0" style="border-radius: 24px;">
                <div class="row g-0">

                    <!-- SISI KIRI: Form Login -->
                    <div class="col-lg-6 p-4 p-md-5 bg-white">
                        <div class="mb-4">
                            <h3 class="fw-bold text-dark mb-1">Masuk Akun</h3>
                            <p class="text-muted small">Silakan masukkan NIK, Email, atau Nama Akun terdaftar Anda.</p>
                        </div>

                        <?php if (session()->getFlashdata('error')): ?>
                            <div class="alert alert-danger py-2 small"><?= esc((string) session()->getFlashdata('error')) ?></div>
                        <?php endif; ?>
                        <?php if (session()->getFlashdata('success')): ?>
                            <div class="alert alert-success py-2 small"><?= esc((string) session()->getFlashdata('success')) ?></div>
                        <?php elseif (service('request')->getGet('logout') === '1'): ?>
                            <div class="alert alert-success py-2 small">Anda telah keluar dari sistem.</div>
                        <?php endif; ?>

                        <form action="<?= base_url('login') ?>" method="post">
                            <?= csrf_field() ?>

                            <div class="mb-3">
                                <label for="loginIdentitas" class="form-label fw-medium small text-secondary">NIK / Email</label>
                                <input id="loginIdentitas" type="text" name="identitas" class="form-control rounded-3" placeholder="Masukkan NIK atau Email terdaftar" value="<?= esc(old('identitas') ?: set_value('identitas')) ?>" required>
                            </div>

                            <div class="mb-4">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label for="loginPassword" class="form-label fw-medium small text-secondary mb-0">Kata Sandi</label>
                                    <a href="<?= base_url('lupa-password') ?>" class="text-decoration-none small fw-semibold text-primary">Lupa kata sandi?</a>
                                </div>
                                <input id="loginPassword" type="password" name="password" class="form-control rounded-3" placeholder="Kata sandi akun" required>
                            </div>

                            <button type="submit" class="btn btn-primary-custom w-100 py-3 shadow-sm">Masuk</button>
                        </form>

                        <div class="text-center mt-4">
                            <span class="text-muted small">Belum punya akun?</span>
                            <a href="<?= base_url('register') ?>" class="text-decoration-none fw-semibold text-primary">Daftar Akun</a>
                        </div>
                    </div>

                    <!-- SISI KANAN: Panel Visual Biru -->
                    <div class="col-lg-6 p-4 p-md-5 d-flex flex-column justify-content-between text-white" style="background-color: var(--primary);">
                        <div>
                            <span class="badge bg-white text-primary px-3 py-2 rounded-pill fw-semibold mb-3" style="font-size: 0.75rem;">LAYANAN BPJS</span>
                            <h4 class="fw-bold mb-3">Selamat Datang Kembali</h4>
                            <p class="small opacity-90" style="line-height: 1.6;">
                                Akses layanan kepesertaan jadi lebih mudah, cepat, dan tanpa antre melalui portal terintegrasi BPJS.
                            </p>
                        </div>

                        <div class="bg-white text-dark p-3 rounded-4 shadow-sm mt-4">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="fw-semibold small">Butuh Bantuan Cepat?</span>
                            </div>
                            <p class="text-muted mb-0" style="font-size: 0.8rem;">Hubungi Care Center resmi kami di nomor <strong>165</strong> yang aktif 24 jam.</p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>