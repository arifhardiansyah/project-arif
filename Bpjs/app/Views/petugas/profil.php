<?php
$petugas_user       = (isset($petugas_user) && is_array($petugas_user))
    ? $petugas_user
    : ((isset($officer) && is_array($officer)) ? $officer : []);
$active_cabang_info = isset($active_cabang_info) && is_array($active_cabang_info) ? $active_cabang_info : null;
$has_log_table      = !empty($has_log_table);
$my_logs            = (isset($my_logs) && is_array($my_logs))
    ? $my_logs
    : ((isset($logs) && is_array($logs)) ? $logs : []);

$namaLengkap = (string) ($petugas_user['nama_lengkap'] ?? 'Petugas');
$emailLogin  = (string) ($petugas_user['email'] ?? (session()->get('email') ?? 'petugas@bpjs.local'));
$initial     = strtoupper(mb_substr($namaLengkap, 0, 1));
$fotoFile    = basename((string) ($petugas_user['foto_profil'] ?? ''));
$hasFoto     = $fotoFile !== '' && is_file(FCPATH . 'uploads/profil/' . $fotoFile);
$fotoUrl     = $hasFoto ? base_url('uploads/profil/' . $fotoFile) : '';
$roleLabel   = strtoupper((string) ($petugas_user['role'] ?? 'petugas'));
$cabangLabel = $active_cabang_info
    ? (string) $active_cabang_info['nama_cabang'] . ' (' . ($active_cabang_info['kode_cabang'] ?? '-') . ')'
    : (!empty($petugas_user['kode_cabang']) ? (string) $petugas_user['kode_cabang'] : 'Nasional (Semua Cabang)');
?>
<?= $this->extend('petugas/layout/main') ?>
<?= $this->section('content') ?>

<style>
    .ptg-avatar-stage {
        position: relative;
        width: 104px;
        height: 104px;
        margin: 0 auto 14px;
    }
    .ptg-avatar-img {
        width: 104px;
        height: 104px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #e2e8f0;
        display: block;
    }
    .ptg-avatar-init {
        width: 104px;
        height: 104px;
        border-radius: 50%;
        background: #18181b;
        color: #ffffff;
        font-size: 2.2rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .ptg-cam-btn {
        position: absolute;
        right: 0;
        bottom: 0;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        border: 2px solid #ffffff;
        background: #18181b;
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }
    .ptg-cam-btn:hover { background: #16467e; }
</style>

<div class="row g-3 mb-4">
    <!-- KIRI: Kartu Identitas Petugas -->
    <div class="col-lg-4">
        <div class="glide-card text-center h-100 d-flex flex-column">
            <div class="ptg-avatar-stage">
                <img id="ptgPreviewImg" src="<?= esc($fotoUrl) ?>" alt="Foto profil <?= esc($namaLengkap) ?>" class="ptg-avatar-img <?= $hasFoto ? '' : 'd-none' ?>">
                <div id="ptgPreviewInit" class="ptg-avatar-init <?= $hasFoto ? 'd-none' : '' ?>" aria-hidden="true"><?= esc($initial) ?></div>
                <button type="button" class="ptg-cam-btn" id="btnPtgUpload" aria-label="Pilih foto profil baru" title="Ganti Foto Profil">
                    <i class="ti ti-camera" aria-hidden="true"></i>
                </button>
            </div>

            <div class="fw-bold" style="font-size: 16px;"><?= esc($namaLengkap) ?></div>
            <div class="text-muted mb-2" style="font-size: 12.5px;"><?= esc($emailLogin) ?></div>

            <div class="d-flex justify-content-center gap-1 flex-wrap mb-3">
                <span class="tag-pill tag-indigo"><?= esc($roleLabel) ?></span>
                <span class="tag-pill tag-green"><i class="ti ti-circle-filled" style="font-size: 7px;" aria-hidden="true"></i> Sedang Bertugas</span>
            </div>

            <div id="ptgSelectedFile" class="text-success fw-semibold mb-2 d-none" style="font-size: 12px;" role="status"></div>

            <div class="dossier-box text-start mt-auto" style="font-size: 12.5px;">
                <div class="dossier-label mb-2">Informasi Penugasan</div>
                <div class="d-flex justify-content-between py-1 border-bottom">
                    <span class="text-muted">ID Akun</span>
                    <strong>#<?= (int) ($petugas_user['id'] ?? 0) ?></strong>
                </div>
                <div class="d-flex justify-content-between py-1 border-bottom">
                    <span class="text-muted">NIK / NIP</span>
                    <strong><?= esc((string) ($petugas_user['nik'] ?? '-')) ?></strong>
                </div>
                <div class="d-flex justify-content-between py-1 border-bottom gap-2">
                    <span class="text-muted">Cabang Tugas</span>
                    <strong class="text-end"><?= esc($cabangLabel) ?></strong>
                </div>
                <div class="pt-2">
                    <div class="text-muted mb-1" style="font-size: 12px;">Hak Akses Operasional (CRUD):</div>
                    <div class="d-flex gap-1 flex-wrap">
                        <span class="tag-pill <?= !empty($petugas_user['can_create']) ? 'tag-green' : 'tag-urgent' ?>">Create: <?= !empty($petugas_user['can_create']) ? 'ON' : 'OFF' ?></span>
                        <span class="tag-pill <?= !empty($petugas_user['can_read']) ? 'tag-green' : 'tag-urgent' ?>">Read: <?= !empty($petugas_user['can_read']) ? 'ON' : 'OFF' ?></span>
                        <span class="tag-pill <?= !empty($petugas_user['can_update']) ? 'tag-green' : 'tag-urgent' ?>">Update: <?= !empty($petugas_user['can_update']) ? 'ON' : 'OFF' ?></span>
                        <span class="tag-pill <?= !empty($petugas_user['can_delete']) ? 'tag-green' : 'tag-urgent' ?>">Delete: <?= !empty($petugas_user['can_delete']) ? 'ON' : 'OFF' ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- KANAN: Form Edit Identitas, Foto & Kata Sandi -->
    <div class="col-lg-8">
        <div class="glide-card h-100">
            <div class="card-head">
                <div>
                    <h2>Pengaturan Akun Petugas</h2>
                    <div class="card-meta">Perbarui nama petugas, foto profil, atau kata sandi akun</div>
                </div>
            </div>

            <form action="<?= base_url('petugas/profil/update') ?>" method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label for="inputPtgFoto" class="form-label fw-semibold" style="font-size: 12.5px;">Foto Profil Petugas</label>
                    <input type="file" name="foto_profil" id="inputPtgFoto" class="form-control form-control-sm" accept="image/jpeg,image/png,image/webp" aria-describedby="ptgFotoHelp">
                    <div id="ptgFotoHelp" class="text-muted mt-1" style="font-size: 12px;">Format JPG, JPEG, PNG, atau WEBP (maksimal 2 MB).</div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="ptgNamaLengkap" class="form-label fw-semibold" style="font-size: 12.5px;">Nama Lengkap Petugas</label>
                        <input id="ptgNamaLengkap" type="text" name="nama_lengkap" class="form-control form-control-sm" value="<?= esc($namaLengkap) ?>" minlength="3" required placeholder="Masukkan nama asli petugas">
                    </div>
                    <div class="col-md-6">
                        <label for="ptgEmail" class="form-label fw-semibold" style="font-size: 12.5px;">Email Login Petugas</label>
                        <input id="ptgEmail" type="email" name="email" class="form-control form-control-sm bg-light" value="<?= esc($emailLogin) ?>" readonly required>
                    </div>
                </div>

                <hr class="my-3" style="border-color: var(--border);">

                <h3 class="fw-semibold mb-1" style="font-size: 14px;">Ganti Kata Sandi <span class="text-muted fw-normal" style="font-size: 12px;">(Opsional)</span></h3>
                <p class="text-muted mb-3" style="font-size: 12px;">Kosongkan ketiga kolom kata sandi jika hanya mengubah nama atau foto profil.</p>

                <div class="row g-3 mb-4">
                    <div class="col-12">
                        <label for="ptgPassLama" class="form-label fw-semibold" style="font-size: 12.5px;">Kata Sandi Lama</label>
                        <input id="ptgPassLama" type="password" name="password_lama" class="form-control form-control-sm" autocomplete="current-password" placeholder="Masukkan kata sandi saat ini">
                    </div>
                    <div class="col-md-6">
                        <label for="ptgPassBaru" class="form-label fw-semibold" style="font-size: 12.5px;">Kata Sandi Baru</label>
                        <input id="ptgPassBaru" type="password" name="password" class="form-control form-control-sm" minlength="6" autocomplete="new-password" placeholder="Minimal 6 karakter">
                    </div>
                    <div class="col-md-6">
                        <label for="ptgPassKonf" class="form-label fw-semibold" style="font-size: 12.5px;">Konfirmasi Kata Sandi Baru</label>
                        <input id="ptgPassKonf" type="password" name="konfirmasi_password" class="form-control form-control-sm" minlength="6" autocomplete="new-password" placeholder="Ulangi kata sandi baru">
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="<?= base_url('petugas/dashboard' . ($branch_query ?? '')) ?>" class="btn-glide-pill">Kembali</a>
                    <button type="submit" class="btn-glide-dark">
                        <i class="ti ti-device-floppy" aria-hidden="true"></i> Simpan Perubahan Profil
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- BAWAH: Log Akses & Jejak Aktivitas Akun Petugas -->
<div class="glide-card">
    <div class="card-head">
        <div>
            <h2>Jejak Akses &amp; Aktivitas Petugas (<?= esc($namaLengkap) ?>)</h2>
            <div class="card-meta">Catatan akses dan tindakan operasional akun ini</div>
        </div>
        <span class="tag-pill tag-blue"><?= count($my_logs) ?> catatan terbaru</span>
    </div>

    <?php if (!$has_log_table): ?>
        <div class="alert alert-warning rounded-3 border-0 mb-0" role="alert" style="font-size: 13px;">
            Tabel <code>log_aktivitas_petugas</code> belum tersedia di database.
        </div>
    <?php elseif (empty($my_logs)): ?>
        <div class="text-center text-muted py-4" style="font-size: 13px;">
            Belum ada catatan aktivitas.
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table glide-table mb-0">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Jenis Aktivitas</th>
                        <th>Target NIK</th>
                        <th>Keterangan</th>
                        <th>IP Akses</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($my_logs as $lg): ?>
                        <tr>
                            <td style="white-space: nowrap;"><?= !empty($lg['created_at']) ? date('d M Y H:i:s', strtotime((string) $lg['created_at'])) : '-' ?></td>
                            <td><span class="tag-pill tag-indigo"><?= esc((string) ($lg['aktivitas'] ?? '')) ?></span></td>
                            <td><code><?= esc((string) ($lg['target_nik'] ?: '-')) ?></code></td>
                            <td><?= esc((string) ($lg['detail'] ?? '')) ?></td>
                            <td class="text-muted" style="font-size: 12px;"><?= esc((string) ($lg['ip_address'] ?: '-')) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>

<?= $this->section('extra-js') ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const fileInput   = document.getElementById('inputPtgFoto');
    const triggerBtn  = document.getElementById('btnPtgUpload');
    const previewImg  = document.getElementById('ptgPreviewImg');
    const previewInit = document.getElementById('ptgPreviewInit');
    const fileInfo    = document.getElementById('ptgSelectedFile');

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
                alert('Ukuran file melebihi 2 MB. Pilih foto yang lebih kecil.');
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
                    fileInfo.textContent = 'Foto dipilih: ' + file.name + ' (klik Simpan Perubahan Profil)';
                    fileInfo.classList.remove('d-none');
                }
            };
            reader.readAsDataURL(file);
        });
    }
});
</script>
<?= $this->endSection() ?>