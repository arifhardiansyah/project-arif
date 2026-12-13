<?php
$adminUser   = $admin_user ?? [];
$adminUser   = is_array($adminUser) ? $adminUser : [];
$namaLengkap = (string) ($adminUser['nama_lengkap'] ?? (session()->get('nama_lengkap') ?? 'Administrator'));
$emailLogin  = (string) ($adminUser['email'] ?? (session()->get('email') ?? 'arif.admin@bpjs.local'));
$nikAdmin    = (string) ($adminUser['nik'] ?? (session()->get('nik') ?? '-'));
$initial     = strtoupper(mb_substr(trim($namaLengkap) ?: 'A', 0, 1));

$fotoFile    = basename((string) ($adminUser['foto_profil'] ?? (session()->get('foto_profil') ?? '')));
$hasFoto     = $fotoFile !== '' && is_file(FCPATH . 'uploads/profil/' . $fotoFile);
$fotoUrl     = $hasFoto ? base_url('uploads/profil/' . $fotoFile) : '';
$isLocalMail = str_ends_with(strtolower(trim($emailLogin)), '.local');

$hasAuditTable = !empty($has_audit_table);
$myAudits      = $my_audits ?? [];
$myAudits      = is_array($myAudits) ? $myAudits : [];
?>
<?= $this->extend('admin/layout/main') ?>

<?= $this->section('content') ?>
<style>
.adm-avatar-wrap {
    position: relative;
    width: 72px;
    height: 72px;
    flex-shrink: 0;
}
.adm-avatar-circle {
    width: 72px;
    height: 72px;
    border-radius: 50%;
    background: #dbeafe;
    color: #1d4ed8;
    font-weight: 800;
    font-size: 1.55rem;
    display: grid;
    place-items: center;
    overflow: hidden;
    border: 2px solid #bfdbfe;
}
.adm-avatar-circle img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.adm-avatar-edit {
    position: absolute;
    right: -2px;
    bottom: -2px;
    width: 26px;
    height: 26px;
    border-radius: 50%;
    background: #ffffff;
    border: 1px solid #cbd5e1;
    color: #0f172a;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: 0 2px 6px rgba(15, 23, 42, 0.12);
    font-size: 13px;
}
.adm-avatar-edit:hover {
    background: #eff6ff;
    color: #0d6efd;
}
.adm-pass-group {
    position: relative;
}
.adm-pass-group input {
    padding-right: 38px;
}
.adm-eye-btn {
    position: absolute;
    right: 8px;
    top: 50%;
    transform: translateY(-50%);
    border: 0;
    background: transparent;
    color: #64748b;
    padding: 4px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
}
.adm-eye-btn:hover { color: #0f172a; }
</style>

<div class="content-wrap">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm mb-3" role="alert">
            <i class="ti ti-circle-check me-1"></i> <?= esc((string) session()->getFlashdata('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show rounded-3 border-0 shadow-sm mb-3" role="alert">
            <i class="ti ti-alert-circle me-1"></i> <?= esc((string) session()->getFlashdata('error')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    <?php endif; ?>

    <div class="row g-3 mb-4">
        <!-- KIRI: Identitas & Foto Profil Admin -->
        <div class="col-lg-6">
            <div class="panel-card h-100">
                <div class="panel-heading">
                    <div>
                        <h2><i class="ti ti-user-cog me-1 text-primary"></i> Identitas &amp; Foto Profil</h2>
                        <div class="panel-subtitle">Kelola nama tampilan, email pemulihan OTP, dan foto akun Administrator.</div>
                    </div>
                    <span class="badge bg-primary-subtle">ADMINISTRATOR</span>
                </div>

                <form action="<?= base_url('admin/profil/update') ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <input type="hidden" name="form_section" value="profile">
                    <input type="file" id="admInputFoto" name="foto_profil" accept="image/jpeg,image/png,image/webp" class="d-none">

                    <div class="d-flex align-items-center gap-3 mb-3 pb-3 border-bottom">
                        <div class="adm-avatar-wrap">
                            <div class="adm-avatar-circle" id="admAvatarPreview">
                                <?php if ($hasFoto): ?>
                                    <img src="<?= esc($fotoUrl) ?>" alt="Foto Administrator">
                                <?php else: ?>
                                    <?= esc($initial) ?>
                                <?php endif; ?>
                            </div>
                            <label for="admInputFoto" class="adm-avatar-edit" title="Ubah foto profil (JPG/PNG/WEBP, maks. 2 MB)">
                                <i class="ti ti-pencil"></i>
                            </label>
                        </div>
                        <div class="overflow-hidden">
                            <div class="fw-bold text-truncate" style="font-size: 15px;"><?= esc($namaLengkap) ?></div>
                            <div class="text-muted text-truncate" style="font-size: 12.5px;"><?= esc($emailLogin) ?></div>
                            <div id="admFotoHint" class="text-primary fw-semibold mt-1 d-none" style="font-size: 11.5px;"></div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="admNik" class="form-label fw-semibold small">NIK / ID Administrator</label>
                        <input id="admNik" type="text" class="form-control bg-light" value="<?= esc($nikAdmin) ?>" readonly>
                    </div>

                    <div class="mb-3">
                        <label for="admNama" class="form-label fw-semibold small">Nama Lengkap</label>
                        <input id="admNama" type="text" name="nama_lengkap" class="form-control" value="<?= esc($namaLengkap) ?>" minlength="3" required>
                    </div>

                    <div class="mb-3">
                        <label for="admEmail" class="form-label fw-semibold small">Email Akun</label>
                        <input id="admEmail" type="email" name="email" class="form-control" value="<?= esc($emailLogin) ?>" required>
                        <?php if ($isLocalMail): ?>
                            <div class="form-text text-warning-emphasis">
                                Email masih memakai domain <code>.local</code>. Ubah ke alamat Gmail aktif agar dapat menerima kode OTP saat lupa kata sandi.
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 pt-2">
                        <button type="submit" class="btn btn-primary fw-semibold px-4">
                            <i class="ti ti-device-floppy me-1"></i> Simpan Profil
                        </button>

                        <?php if ($hasFoto): ?>
                            <button type="button" id="btnAdmHapusFoto" class="btn btn-link text-danger text-decoration-none p-0 fw-semibold small">
                                Hapus Foto Profil
                            </button>
                        <?php endif; ?>
                    </div>
                </form>

                <?php if ($hasFoto): ?>
                    <form id="formAdmHapusFoto" action="<?= base_url('admin/profil/update') ?>" method="post" class="d-none">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action_hapus_foto" value="1">
                    </form>
                <?php endif; ?>
            </div>
        </div>

        <!-- KANAN: Ubah Kata Sandi + Lupa Kata Sandi via OTP -->
        <div class="col-lg-6">
            <div class="panel-card h-100">
                <div class="panel-heading">
                    <div>
                        <h2><i class="ti ti-shield-lock me-1 text-primary"></i> Keamanan &amp; Kata Sandi</h2>
                        <div class="panel-subtitle">Kata sandi baru minimal 6 karakter dan wajib berbeda dari sandi lama.</div>
                    </div>
                </div>

                <div id="admPassClientErr" class="alert alert-danger py-2 px-3 rounded-3 d-none small"></div>

                <form id="formAdmPassword" action="<?= base_url('admin/profil/update') ?>" method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="form_section" value="password">

                    <div class="mb-3">
                        <label for="admPassLama" class="form-label fw-semibold small">Kata Sandi Lama</label>
                        <div class="adm-pass-group">
                            <input id="admPassLama" type="password" name="password_lama" class="form-control" placeholder="Masukkan kata sandi saat ini" required>
                            <button type="button" class="adm-eye-btn" data-toggle-pass="admPassLama" aria-label="Tampilkan sandi">
                                <i class="ti ti-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="admPassBaru" class="form-label fw-semibold small">Kata Sandi Baru</label>
                        <div class="adm-pass-group">
                            <input id="admPassBaru" type="password" name="password_baru" minlength="6" class="form-control" placeholder="Minimal 6 karakter" required>
                            <button type="button" class="adm-eye-btn" data-toggle-pass="admPassBaru" aria-label="Tampilkan sandi">
                                <i class="ti ti-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="admPassKonf" class="form-label fw-semibold small">Konfirmasi Kata Sandi Baru</label>
                        <div class="adm-pass-group">
                            <input id="admPassKonf" type="password" name="konfirmasi_password" minlength="6" class="form-control" placeholder="Ulangi kata sandi baru" required>
                            <button type="button" class="adm-eye-btn" data-toggle-pass="admPassKonf" aria-label="Tampilkan sandi">
                                <i class="ti ti-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 pt-3 border-top mt-3">
                        <button type="submit" class="btn btn-primary fw-semibold px-4">
                            <i class="ti ti-key me-1"></i> Simpan Kata Sandi
                        </button>

                        <button type="button" id="btnAdmForgotOtp" class="btn btn-link p-0 text-decoration-none fw-semibold text-primary small">
                            Lupa kata sandi? Reset via OTP Email
                        </button>
                    </div>
                </form>

                <!-- Form terpisah untuk Reset Password langsung via OTP Email -->
                <form id="formAdmForgotOtp" action="<?= base_url('lupa-password/dari-profil') ?>" method="post" class="d-none">
                    <?= csrf_field() ?>
                </form>
            </div>
        </div>
    </div>

    <!-- BAWAH: Audit Aktivitas Terakhir Admin -->
    <div class="panel-card">
        <div class="panel-heading">
            <div>
                <h2><i class="ti ti-history me-1 text-primary"></i> Catatan Audit Terakhir Saya</h2>
                <div class="panel-subtitle">Jejak perubahan sensitif terakhir oleh akun Administrator ini.</div>
            </div>
            <a href="<?= base_url('admin/audit-log') ?>" class="row-tag purple">Lihat Semua Audit Log</a>
        </div>

        <?php if (!$hasAuditTable): ?>
            <div class="text-muted small">Tabel <code>audit_logs</code> belum tersedia.</div>
        <?php elseif (empty($myAudits)): ?>
            <div class="text-muted small py-3 text-center">Belum ada catatan audit untuk akun ini.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table card-table table-vcenter mb-0">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Aksi</th>
                            <th>Entitas</th>
                            <th>Keterangan</th>
                            <th>IP</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($myAudits as $au): ?>
                            <tr>
                                <td style="white-space: nowrap;"><?= !empty($au['created_at']) ? date('d M Y H:i:s', strtotime((string) $au['created_at'])) : '-' ?></td>
                                <td><span class="badge bg-primary-subtle"><?= esc((string) ($au['action'] ?? '-')) ?></span></td>
                                <td><code><?= esc((string) ($au['entity'] ?? '-')) ?></code></td>
                                <td><?= esc((string) ($au['detail'] ?? '-')) ?></td>
                                <td class="text-muted"><?= esc((string) ($au['ip_address'] ?? '-')) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const inputFoto = document.getElementById('admInputFoto');
    const previewEl = document.getElementById('admAvatarPreview');
    const hintEl    = document.getElementById('admFotoHint');
    if (inputFoto) {
        inputFoto.addEventListener('change', function () {
            const file = inputFoto.files && inputFoto.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function (e) {
                if (previewEl) previewEl.innerHTML = '<img src="' + e.target.result + '" alt="Pratinjau Foto">';
                if (hintEl) {
                    hintEl.textContent = 'Foto dipilih: ' + file.name + ' — klik Simpan Profil.';
                    hintEl.classList.remove('d-none');
                }
            };
            reader.readAsDataURL(file);
        });
    }

    const btnHapus  = document.getElementById('btnAdmHapusFoto');
    const formHapus = document.getElementById('formAdmHapusFoto');
    if (btnHapus && formHapus) {
        btnHapus.addEventListener('click', function () {
            if (confirm('Hapus foto profil Administrator dan kembalikan ke inisial?')) {
                formHapus.submit();
            }
        });
    }

    document.querySelectorAll('[data-toggle-pass]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const input = document.getElementById(btn.getAttribute('data-toggle-pass'));
            if (!input) return;
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.innerHTML = show ? '<i class="ti ti-eye-off"></i>' : '<i class="ti ti-eye"></i>';
        });
    });

    const formPass = document.getElementById('formAdmPassword');
    const errBox   = document.getElementById('admPassClientErr');
    if (formPass) {
        formPass.addEventListener('submit', function (e) {
            const oldVal  = document.getElementById('admPassLama')?.value || '';
            const newVal  = document.getElementById('admPassBaru')?.value || '';
            const confVal = document.getElementById('admPassKonf')?.value || '';
            let msg = '';

            if (newVal.length < 6) {
                msg = 'Kata sandi baru minimal 6 karakter.';
            } else if (oldVal !== '' && newVal === oldVal) {
                msg = 'Kata sandi baru tidak boleh sama dengan kata sandi lama.';
            } else if (newVal !== confVal) {
                msg = 'Konfirmasi kata sandi baru tidak cocok.';
            }

            if (msg) {
                e.preventDefault();
                if (errBox) {
                    errBox.textContent = msg;
                    errBox.classList.remove('d-none');
                }
            } else if (errBox) {
                errBox.classList.add('d-none');
            }
        });
    }

    const btnForgot  = document.getElementById('btnAdmForgotOtp');
    const formForgot = document.getElementById('formAdmForgotOtp');
    if (btnForgot && formForgot) {
        btnForgot.addEventListener('click', function () {
            if (confirm('Kirim kode OTP 6 digit ke email Administrator Anda untuk mengatur ulang kata sandi?')) {
                formForgot.submit();
            }
        });
    }
});
</script>
<?= $this->endSection() ?>