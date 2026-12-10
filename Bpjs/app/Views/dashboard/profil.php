<?php
/** @var array<string, mixed> $user */
/** @var array<string, mixed>|null $pendaftar */
$user      = isset($user) && is_array($user) ? $user : [];
$pendaftar = isset($pendaftar) && is_array($pendaftar) ? $pendaftar : null;

$namaLengkap = (string) ($user['nama_lengkap'] ?? 'Peserta');
$initial     = strtoupper(substr($namaLengkap, 0, 1));
$fotoFile    = basename((string) ($user['foto_profil'] ?? ''));
$hasFoto     = $fotoFile !== '' && is_file(FCPATH . 'uploads/profil/' . $fotoFile);
$fotoUrl     = $hasFoto ? base_url('uploads/profil/' . $fotoFile) : '';
?>
<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<style>
    .avatar-upload-wrap {
        position: relative;
        width: 112px;
        height: 112px;
        margin: 0 auto 14px;
    }
    .avatar-preview-img {
        width: 112px;
        height: 112px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #e2e8f0;
        box-shadow: 0 6px 18px rgba(2, 82, 173, 0.14);
        display: block;
    }
    .avatar-preview-initial {
        width: 112px;
        height: 112px;
        border-radius: 50%;
        background: rgba(2, 82, 173, 0.1);
        color: #0252ad;
        font-size: 2.5rem;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 3px solid #dbeafe;
    }
    .avatar-cam-btn {
        position: absolute;
        right: 2px;
        bottom: 2px;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        border: 2px solid #ffffff;
        background: #0252ad;
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        transition: transform 0.15s ease, background 0.15s ease;
    }
    .avatar-cam-btn:hover {
        background: #059669;
        transform: scale(1.06);
    }
</style>

<section class="text-white" style="background: linear-gradient(135deg, #0252ad, #1a4f85); padding-top: 115px; padding-bottom: 45px;">
    <div class="container">
        <span class="badge bg-white text-primary rounded-pill px-3 py-2 mb-2 fw-semibold">AKUN PESERTA</span>
        <h2 class="fw-bold mb-1">Profil Saya</h2>
        <p class="mb-0 small opacity-75">Kelola foto profil, nama akun, serta keamanan kata sandi Anda.</p>
    </div>
</section>

<section class="py-5 bg-light" style="min-height: 70vh;">
    <div class="container">

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i><?= esc(session()->getFlashdata('success')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i><?= esc(session()->getFlashdata('error')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <!-- KIRI: Kartu Identitas & Foto Profil -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white text-center h-100">
                    <div class="avatar-upload-wrap">
                        <img id="previewFotoImg"
                             src="<?= esc($fotoUrl) ?>"
                             alt="Foto Profil"
                             class="avatar-preview-img <?= $hasFoto ? '' : 'd-none' ?>">
                        <div id="previewFotoInitial" class="avatar-preview-initial <?= $hasFoto ? 'd-none' : '' ?>">
                            <?= esc($initial) ?>
                        </div>
                        <button type="button" class="avatar-cam-btn" id="btnTriggerUpload" title="Ganti Foto Profil">
                            <i class="bi bi-camera-fill" style="font-size: 0.9rem;"></i>
                        </button>
                    </div>

                    <h5 class="fw-bold text-dark mb-0"><?= esc($namaLengkap) ?></h5>
                    <small class="text-muted"><?= esc($user['email'] ?? '-') ?></small>

                    <div class="mt-2 mb-3">
                        <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-1 text-uppercase">
                            <?= esc($user['role'] ?? 'user') ?>
                        </span>
                        <?php if (!empty($user['is_jkn_registered'])): ?>
                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-1">Kepesertaan Aktif</span>
                        <?php endif; ?>
                    </div>

                    <div id="selectedFileInfo" class="small text-success fw-semibold mb-2 d-none"></div>

                    <?php if ($hasFoto): ?>
                        <form action="<?= base_url('dashboard/profil/update') ?>" method="POST" class="mb-3"
                              onsubmit="return confirm('Hapus foto profil saat ini dan kembali ke avatar inisial?')">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action_hapus_foto" value="1">
                            <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                                <i class="bi bi-trash me-1"></i> Hapus Foto
                            </button>
                        </form>
                    <?php endif; ?>

                    <hr class="opacity-25 my-3">

                    <div class="text-start small d-flex flex-column gap-2">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">NIK</span>
                            <strong class="text-dark"><?= esc($user['nik'] ?? '-') ?></strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Status Email</span>
                            <strong class="text-success"><?= !empty($user['is_verified']) ? 'Terverifikasi' : 'Belum' ?></strong>
                        </div>
                        <?php if ($pendaftar): ?>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">No. Kartu BPJS</span>
                                <strong class="text-primary"><?= esc($pendaftar['no_kartu_bpjs'] ?? '-') ?></strong>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="mt-auto pt-4 d-grid gap-2">
                        <a href="<?= base_url('dashboard/pendaftaran-jkn') ?>" class="btn btn-outline-primary btn-sm rounded-pill fw-semibold">
                            <i class="bi bi-credit-card-2-front me-1"></i> Kartu Peserta
                        </a>
                        <a href="<?= base_url('dashboard') ?>" class="btn btn-light border btn-sm rounded-pill fw-semibold text-secondary">
                            &larr; Kembali ke Dashboard
                        </a>
                    </div>
                </div>
            </div>

            <!-- KANAN: Form Edit Foto, Nama & Kata Sandi -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
                    <h5 class="fw-bold text-dark mb-1">Pengaturan Akun & Foto Profil</h5>
                    <p class="text-muted small mb-4">Unggah foto formal atau santai (JPG, PNG, WEBP, maksimal 2 MB).</p>

                    <form action="<?= base_url('dashboard/profil/update') ?>" method="POST" enctype="multipart/form-data">
                        <?= csrf_field() ?>

                        <div class="mb-4">
                            <label class="form-label fw-semibold small">Foto Profil</label>
                            <input type="file"
                                   name="foto_profil"
                                   id="inputFotoProfil"
                                   class="form-control"
                                   accept="image/jpeg,image/png,image/webp">
                            <div class="form-text">Format: JPG, JPEG, PNG, atau WEBP (maks. 2 MB). Foto otomatis tampil di pojok kanan atas navbar.</div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Nama Lengkap</label>
                                <input type="text" name="nama_lengkap" class="form-control" value="<?= esc($namaLengkap) ?>" minlength="3" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Email Akun</label>
                                <input type="email" class="form-control bg-light" value="<?= esc($user['email'] ?? '-') ?>" readonly>
                            </div>
                        </div>

                        <hr class="opacity-25 my-4">

                        <h6 class="fw-bold text-dark mb-1">Ganti Kata Sandi <span class="text-muted fw-normal small">(Opsional)</span></h6>
                        <p class="text-muted small mb-3">Kosongkan kolom di bawah ini jika hanya ingin mengganti foto atau nama.</p>

                        <div class="row g-3 mb-4">
                            <div class="col-12">
                                <label class="form-label fw-semibold small">Kata Sandi Lama</label>
                                <input type="password" name="password_lama" class="form-control" placeholder="Masukkan kata sandi saat ini">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Kata Sandi Baru</label>
                                <input type="password" name="password_baru" class="form-control" minlength="6" placeholder="Minimal 6 karakter">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Konfirmasi Kata Sandi Baru</label>
                                <input type="password" name="konfirmasi_password" class="form-control" minlength="6" placeholder="Ulangi kata sandi baru">
                            </div>
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold">
                                <i class="bi bi-check-lg me-1"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const fileInput   = document.getElementById('inputFotoProfil');
    const triggerBtn  = document.getElementById('btnTriggerUpload');
    const previewImg  = document.getElementById('previewFotoImg');
    const previewInit = document.getElementById('previewFotoInitial');
    const fileInfo    = document.getElementById('selectedFileInfo');

    if (triggerBtn && fileInput) {
        triggerBtn.addEventListener('click', function () {
            fileInput.click();
        });
    }

    if (fileInput) {
        fileInput.addEventListener('change', function () {
            const file = this.files && this.files[0];
            if (!file) return;

            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran file melebihi 2 MB. Silakan pilih foto yang lebih kecil.');
                this.value = '';
                return;
            }

            const reader = new FileReader();
            reader.onload = function (e) {
                if (previewImg) {
                    previewImg.src = e.target.result;
                    previewImg.classList.remove('d-none');
                }
                if (previewInit) {
                    previewInit.classList.add('d-none');
                }
                if (fileInfo) {
                    fileInfo.textContent = 'Foto dipilih: ' + file.name + ' (klik Simpan Perubahan)';
                    fileInfo.classList.remove('d-none');
                }
            };
            reader.readAsDataURL(file);
        });
    }
});
</script>

<?= $this->endSection() ?>