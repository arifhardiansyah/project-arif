<?php
$user         = $user ?? [];
$user         = is_array($user) ? $user : [];
$pendaftar    = $pendaftar ?? null;
$pendaftar    = is_array($pendaftar) ? $pendaftar : null;
$alamat       = $alamat_aktif ?? null;
$alamat       = is_array($alamat) ? $alamat : null;
$activeTab    = (string) ($active_tab ?? 'profil');
$isAktif      = !empty($is_aktif);
$inboxItems   = $inbox_items ?? [];
$inboxItems   = is_array($inboxItems) ? $inboxItems : [];
$inboxUnread  = (int) ($inbox_unread ?? 0);
$downloadDocs = $download_docs ?? [];
$downloadDocs = is_array($downloadDocs) ? $downloadDocs : [];

$namaUser  = (string) ($user['nama_lengkap'] ?? 'Peserta');
$emailUser = (string) ($user['email'] ?? '-');
$nikUser   = (string) ($user['nik'] ?? '-');
$noHpUser  = (string) ($pendaftar['no_hp'] ?? '');
$fotoFile  = basename((string) ($user['foto_profil'] ?? ''));
$hasFoto   = $fotoFile !== '' && is_file(FCPATH . 'uploads/profil/' . $fotoFile);
$fotoUrl   = $hasFoto ? base_url('uploads/profil/' . $fotoFile) : '';
$inisial   = strtoupper(mb_substr(trim($namaUser) ?: 'P', 0, 1));

$lokasiParts = [];
if ($alamat) {
    if (!empty($alamat['nama_kab_kota'])) {
        $lokasiParts[] = ucwords(strtolower((string) $alamat['nama_kab_kota']));
    }
    if (!empty($alamat['nama_provinsi'])) {
        $lokasiParts[] = ucwords(strtolower((string) $alamat['nama_provinsi']));
    }
}
$lokasiText = !empty($lokasiParts)
    ? implode(', ', $lokasiParts)
    : ($pendaftar ? (string) ($pendaftar['nama_cabang'] ?? 'Indonesia') : 'Belum terdaftar JKN');
?>
<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<style>
.up-canvas {
    min-height: 100vh;
    padding: 108px 0 64px;
    background: #eef4f9;
}
.up-shell {
    max-width: 980px;
    margin: 0 auto;
    padding: 0 16px;
}
.up-card {
    background: #ffffff;
    border-radius: 16px;
    border: 1px solid #e5edf5;
    box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
    padding: 22px 24px;
}
.up-card-lg {
    padding: 28px 32px;
}

/* Avatar & Menu Pena */
.up-avatar-sm {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background: #e0ecff;
    color: #0252ad;
    font-weight: 700;
    font-size: 1.05rem;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    flex-shrink: 0;
}
.up-avatar-sm img,
.up-avatar-lg img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.up-avatar-wrap {
    position: relative;
    width: 66px;
    height: 66px;
    flex-shrink: 0;
}
.up-avatar-lg {
    width: 66px;
    height: 66px;
    border-radius: 50%;
    background: #e0ecff;
    color: #0252ad;
    font-weight: 800;
    font-size: 1.5rem;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    border: 2px solid #f1f5f9;
}
.up-avatar-edit {
    position: absolute;
    right: -2px;
    bottom: -2px;
    width: 26px;
    height: 26px;
    border-radius: 50%;
    background: #ffffff;
    border: 1px solid #d5e0ec;
    color: #1e293b;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 0.72rem;
    cursor: pointer;
    box-shadow: 0 2px 6px rgba(15, 23, 42, 0.12);
    transition: transform 0.15s ease, background-color 0.15s ease;
    padding: 0;
}
.up-avatar-edit:hover {
    background: #eff6ff;
    color: #0252ad;
    transform: scale(1.06);
}
.up-avatar-popover {
    position: absolute;
    left: 0;
    top: calc(100% + 8px);
    min-width: 215px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    box-shadow: 0 12px 28px rgba(15, 23, 42, 0.14);
    padding: 6px;
    z-index: 40;
}
.up-avatar-opt {
    display: flex;
    align-items: center;
    gap: 9px;
    width: 100%;
    border: 0;
    background: transparent;
    padding: 8px 10px;
    border-radius: 8px;
    font-size: 0.84rem;
    font-weight: 500;
    color: #1e293b;
    text-align: left;
    cursor: pointer;
    transition: background-color 0.15s ease;
}
.up-avatar-opt:hover:not(:disabled) {
    background: #f1f5f9;
}
.up-avatar-opt.danger {
    color: #dc2626;
}
.up-avatar-opt.danger:hover:not(:disabled) {
    background: #fef2f2;
}
.up-avatar-opt:disabled {
    opacity: 0.45;
    cursor: not-allowed;
}

/* Left Menu */
.up-divider {
    border: 0;
    border-top: 1px solid #eef2f6;
    margin: 16px 0;
}
.up-menu-list {
    display: flex;
    flex-direction: column;
    gap: 4px;
}
.up-menu-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    width: 100%;
    padding: 11px 12px;
    border-radius: 10px;
    border: 0;
    background: transparent;
    color: #334155;
    font-size: 0.9rem;
    font-weight: 500;
    text-decoration: none;
    cursor: pointer;
    transition: background-color 0.15s ease, color 0.15s ease;
}
.up-menu-item:hover {
    background: #f4f7fb;
    color: #0f172a;
}
.up-menu-item.active {
    background: #f1f5f9;
    color: #0f172a;
    font-weight: 600;
}
.up-menu-left {
    display: inline-flex;
    align-items: center;
    gap: 11px;
}
.up-menu-left i {
    font-size: 1.05rem;
    color: #64748b;
    width: 20px;
    text-align: center;
}
.up-menu-item.active .up-menu-left i {
    color: #0252ad;
}
.up-menu-chevron {
    font-size: 0.78rem;
    color: #94a3b8;
}
.up-badge-pill {
    font-size: 0.7rem;
    font-weight: 700;
    padding: 2px 7px;
    border-radius: 999px;
    background: #fee2e2;
    color: #be123c;
}

/* Notifikasi Inline Dropdown */
.up-notif-row { position: relative; }
.up-notif-trigger {
    border: 0;
    background: transparent;
    color: #475569;
    font-size: 0.82rem;
    font-weight: 600;
    padding: 2px 6px;
    border-radius: 6px;
    cursor: pointer;
}
.up-notif-trigger:hover { background: #e2e8f0; color: #0f172a; }
.up-notif-popover {
    position: absolute;
    right: 8px;
    top: calc(100% + 4px);
    min-width: 118px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    box-shadow: 0 12px 28px rgba(15, 23, 42, 0.12);
    padding: 6px;
    z-index: 30;
}
.up-notif-opt {
    display: flex;
    align-items: center;
    justify-content: space-between;
    width: 100%;
    border: 0;
    background: transparent;
    padding: 7px 10px;
    border-radius: 8px;
    font-size: 0.84rem;
    color: #334155;
    text-align: left;
    cursor: pointer;
}
.up-notif-opt:hover { background: #f1f5f9; }
.up-notif-opt.selected { font-weight: 600; color: #0252ad; }

/* Settings Card */
.up-setting-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 9px 0;
    font-size: 0.88rem;
    color: #334155;
}
.up-select-clean {
    border: 1px solid #e2e8f0;
    background: #f8fafc;
    color: #0f172a;
    font-size: 0.84rem;
    font-weight: 600;
    padding: 4px 10px;
    border-radius: 8px;
    cursor: pointer;
    outline: none;
}
.up-select-clean:hover,
.up-select-clean:focus {
    background: #eff6ff;
    border-color: #93c5fd;
}

/* Right Detail Rows */
.up-close-btn {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    border: 0;
    background: transparent;
    color: #64748b;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    cursor: pointer;
}
.up-close-btn:hover { background: #f1f5f9; color: #0f172a; }
.up-field-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    padding: 15px 0;
    border-top: 1px solid #eef2f6;
}
.up-field-label {
    font-size: 0.88rem;
    font-weight: 500;
    color: #334155;
    margin: 0;
    flex-shrink: 0;
}
.up-field-input-wrap {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 6px;
    min-width: 0;
}
.up-inline-input {
    width: 100%;
    max-width: 310px;
    border: 1px solid transparent;
    background: transparent;
    text-align: right;
    font-size: 0.88rem;
    font-weight: 500;
    color: #475569;
    padding: 6px 10px;
    border-radius: 8px;
    transition: all 0.15s ease;
}
.up-inline-input:hover { background: #f8fafc; }
.up-inline-input:focus {
    outline: none;
    background: #ffffff;
    border-color: #93c5fd;
    color: #0f172a;
    text-align: left;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
}
.up-inline-static {
    font-size: 0.88rem;
    color: #64748b;
    text-align: right;
    word-break: break-word;
    padding: 6px 10px;
}
.up-eye-btn {
    border: 0;
    background: transparent;
    color: #94a3b8;
    padding: 4px 6px;
    border-radius: 6px;
    cursor: pointer;
}
.up-eye-btn:hover { color: #334155; background: #f1f5f9; }
.up-btn-save {
    background: #2563eb;
    color: #ffffff;
    border: 0;
    border-radius: 8px;
    padding: 10px 24px;
    font-size: 0.88rem;
    font-weight: 600;
    cursor: pointer;
}
.up-btn-save:hover { background: #1d4ed8; color: #ffffff; }
.up-btn-save:disabled { opacity: 0.7; cursor: wait; }
.up-status-dot {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 0.72rem;
    font-weight: 600;
    padding: 2px 9px;
    border-radius: 999px;
    background: #ecfdf5;
    color: #047857;
}
.up-status-dot.inactive { background: #f1f5f9; color: #64748b; }

/* Inbox & Downloads List */
.up-list-item {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 14px 12px;
    border-top: 1px solid #eef2f6;
    border-radius: 8px;
    transition: background-color 0.2s ease;
}
.up-list-item:hover { background: #f8fafc; }
.up-list-item.unread { background: #f0f7ff; }
.up-list-ico {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    background: #eff6ff;
    color: #0252ad;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 1rem;
}
.up-list-ico.green { background: #ecfdf5; color: #059669; }
.up-list-ico.amber { background: #fffbeb; color: #d97706; }

@media (max-width: 767px) {
    .up-canvas { padding-top: 90px; }
    .up-card-lg { padding: 22px 20px; }
    .up-field-row {
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
    }
    .up-field-input-wrap {
        width: 100%;
        justify-content: flex-start;
    }
    .up-inline-input,
    .up-inline-static {
        max-width: 100%;
        text-align: left;
        padding-left: 0;
    }
}
</style>

<div class="up-canvas">
    <div class="up-shell">

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4 py-2 px-3 small d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-check-circle-fill"></i>
                <span><?= esc((string) session()->getFlashdata('success')) ?></span>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4 py-2 px-3 small d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-exclamation-circle-fill"></i>
                <span><?= esc((string) session()->getFlashdata('error')) ?></span>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        <?php endif; ?>

        <div id="profilLiveAlert" class="d-none mb-4"></div>

        <div class="row g-4 align-items-start">

            <!-- KOLOM KIRI: Menu Akun + Pengaturan Bahasa -->
            <div class="col-lg-4 d-flex flex-column gap-4">

                <div class="up-card">
                    <!-- Ringkasan profil kiri: otomatis sembunyi saat tab Profil Saya aktif agar tidak dobel -->
                    <div id="sidebarProfileHeader" class="<?= $activeTab === 'profil' ? 'd-none' : '' ?>">
                        <div class="d-flex align-items-center gap-3">
                            <div class="up-avatar-sm" id="sidebarAvatarPreview">
                                <?php if ($hasFoto): ?>
                                    <img src="<?= esc($fotoUrl) ?>" alt="Foto Profil">
                                <?php else: ?>
                                    <?= esc($inisial) ?>
                                <?php endif; ?>
                            </div>
                            <div class="overflow-hidden">
                                <div id="sidebarDisplayName" class="fw-bold text-dark text-truncate" style="font-size: 0.95rem;"><?= esc($namaUser) ?></div>
                                <div class="text-muted text-truncate notranslate" style="font-size: 0.78rem;"><?= esc($emailUser) ?></div>
                            </div>
                        </div>
                        <hr class="up-divider">
                    </div>

                    <div class="up-menu-list">
                        <button type="button"
                                class="up-menu-item <?= $activeTab === 'profil' ? 'active' : '' ?>"
                                data-switch-tab="profil">
                            <span class="up-menu-left">
                                <i class="bi bi-person"></i>
                                <span data-up-id="Profil Saya" data-up-en="My Profile">Profil Saya</span>
                            </span>
                            <i class="bi bi-chevron-right up-menu-chevron"></i>
                        </button>

                        <button type="button"
                                class="up-menu-item <?= $activeTab === 'inbox' ? 'active' : '' ?>"
                                data-switch-tab="inbox">
                            <span class="up-menu-left">
                                <i class="bi bi-inbox"></i>
                                <span data-up-id="Kotak Masuk" data-up-en="Inbox">Kotak Masuk</span>
                            </span>
                            <span class="d-inline-flex align-items-center gap-1">
                                <?php if ($inboxUnread > 0): ?>
                                    <span id="sidebarInboxBadge" class="up-badge-pill notranslate"><?= $inboxUnread ?></span>
                                <?php endif; ?>
                                <i class="bi bi-chevron-right up-menu-chevron"></i>
                            </span>
                        </button>

                        <button type="button"
                                class="up-menu-item <?= $activeTab === 'downloads' ? 'active' : '' ?>"
                                data-switch-tab="downloads">
                            <span class="up-menu-left">
                                <i class="bi bi-download"></i>
                                <span data-up-id="Unduhan" data-up-en="Downloads">Unduhan</span>
                            </span>
                            <i class="bi bi-chevron-right up-menu-chevron"></i>
                        </button>

                        <button type="button"
                                class="up-menu-item <?= $activeTab === 'password' ? 'active' : '' ?>"
                                data-switch-tab="password">
                            <span class="up-menu-left">
                                <i class="bi bi-shield-lock"></i>
                                <span data-up-id="Kata Sandi" data-up-en="Password">Kata Sandi</span>
                            </span>
                            <i class="bi bi-chevron-right up-menu-chevron"></i>
                        </button>

                        <div class="up-menu-item up-notif-row" style="cursor: default;">
                            <span class="up-menu-left">
                                <i class="bi bi-bell"></i>
                                <span data-up-id="Notifikasi" data-up-en="Notification">Notifikasi</span>
                            </span>
                            <button type="button" id="btnNotifToggle" class="up-notif-trigger" aria-expanded="false">
                                <span id="notifStatusLabel">Aktif</span>
                            </button>

                            <div id="notifPopover" class="up-notif-popover d-none">
                                <button type="button" class="up-notif-opt" data-notif-val="allow">
                                    <span data-up-id="Aktif" data-up-en="Allow">Aktif</span>
                                    <i class="bi bi-check2 d-none"></i>
                                </button>
                                <button type="button" class="up-notif-opt" data-notif-val="mute">
                                    <span data-up-id="Senyap" data-up-en="Mute">Senyap</span>
                                    <i class="bi bi-check2 d-none"></i>
                                </button>
                            </div>
                        </div>

                        <a href="<?= base_url('logout') ?>" class="up-menu-item">
                            <span class="up-menu-left">
                                <i class="bi bi-box-arrow-right"></i>
                                <span data-up-id="Keluar" data-up-en="Log Out">Keluar</span>
                            </span>
                        </a>
                    </div>
                </div>

                <!-- Kartu Pengaturan Bahasa -->
                <div class="up-card">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <h2 class="h6 fw-bold text-dark mb-0" data-up-id="Pengaturan" data-up-en="Settings">Pengaturan</h2>
                    </div>

                    <div class="up-setting-row">
                        <label for="selectLang" class="mb-0" data-up-id="Bahasa" data-up-en="Language">Bahasa</label>
                        <select id="selectLang" class="up-select-clean notranslate">
                            <option value="id">Indonesia (ID)</option>
                            <option value="en">English (EN)</option>
                        </select>
                    </div>
                </div>

            </div>

            <!-- KOLOM KANAN: 4 Panel -->
            <div class="col-lg-8">

                <!-- PANEL 1: PROFIL SAYA -->
                <div class="up-card up-card-lg <?= $activeTab === 'profil' ? '' : 'd-none' ?>" id="panelProfil">
                    <form id="formProfileUpdate" action="<?= base_url('dashboard/profil/update') ?>" method="post" enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        <input type="hidden" name="form_section" value="profile">
                        <input type="file" id="inputFotoProfil" name="foto_profil" accept="image/jpeg,image/png,image/webp" class="d-none">

                        <div class="d-flex align-items-start justify-content-between gap-3 mb-4">
                            <div class="d-flex align-items-center gap-3">
                                <div class="up-avatar-wrap">
                                    <div class="up-avatar-lg" id="mainAvatarPreview">
                                        <?php if ($hasFoto): ?>
                                            <img src="<?= esc($fotoUrl) ?>" alt="Foto Profil">
                                        <?php else: ?>
                                            <?= esc($inisial) ?>
                                        <?php endif; ?>
                                    </div>
                                    <button type="button"
                                            id="btnAvatarMenu"
                                            class="up-avatar-edit"
                                            aria-expanded="false"
                                            title="Ubah atau hapus foto profil">
                                        <i class="bi bi-pencil-fill"></i>
                                    </button>

                                    <!-- Menu Aksi Foto di Ikon Pena -->
                                    <div id="avatarMenuPopover" class="up-avatar-popover d-none">
                                        <button type="button" id="btnOptAddFoto" class="up-avatar-opt">
                                            <i class="bi bi-camera"></i>
                                            <span data-up-id="Tambah Foto Profil Baru" data-up-en="Add New Profile Photo">Tambah Foto Profil Baru</span>
                                        </button>
                                        <?php if ($hasFoto): ?>
                                            <button type="button" id="btnOptDelFoto" class="up-avatar-opt danger">
                                                <i class="bi bi-trash3"></i>
                                                <span data-up-id="Hapus Foto Profil" data-up-en="Remove Profile Photo">Hapus Foto Profil</span>
                                            </button>
                                        <?php else: ?>
                                            <button type="button" id="btnOptDelFoto" class="up-avatar-opt danger" disabled="disabled">
                                                <i class="bi bi-trash3"></i>
                                                <span data-up-id="Hapus Foto Profil" data-up-en="Remove Profile Photo">Hapus Foto Profil</span>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div>
                                    <div class="d-flex align-items-center gap-2 flex-wrap">
                                        <h1 id="mainDisplayName" class="h5 fw-bold text-dark mb-0"><?= esc($namaUser) ?></h1>
                                        <span class="up-status-dot <?= $isAktif ? '' : 'inactive' ?>">
                                            <?= $isAktif ? 'JKN Aktif' : 'Akun Peserta' ?>
                                        </span>
                                    </div>
                                    <div class="text-muted small mt-1 notranslate"><?= esc($emailUser) ?></div>
                                    <div id="fotoSelectedHint" class="text-primary small fw-semibold mt-1 d-none"></div>
                                </div>
                            </div>

                            <a href="<?= base_url('dashboard') ?>" class="up-close-btn" title="Kembali ke Dashboard" aria-label="Kembali ke Dashboard">
                                <i class="bi bi-x-lg"></i>
                            </a>
                        </div>

                        <div class="up-field-row">
                            <label for="fieldNama" class="up-field-label" data-up-id="Nama Lengkap" data-up-en="Name">Nama Lengkap</label>
                            <div class="up-field-input-wrap">
                                <input id="fieldNama"
                                       type="text"
                                       name="nama_lengkap"
                                       class="up-inline-input"
                                       value="<?= esc($namaUser) ?>"
                                       minlength="3"
                                       required>
                            </div>
                        </div>

                        <div class="up-field-row">
                            <span class="up-field-label" data-up-id="Email Akun" data-up-en="Email account">Email Akun</span>
                            <div class="up-field-input-wrap">
                                <span class="up-inline-static notranslate"><?= esc($emailUser) ?></span>
                            </div>
                        </div>

                        <div class="up-field-row">
                            <span class="up-field-label">NIK</span>
                            <div class="up-field-input-wrap">
                                <span class="up-inline-static notranslate" style="font-family: ui-monospace, monospace;"><?= esc($nikUser) ?></span>
                            </div>
                        </div>

                        <div class="up-field-row">
                            <label for="fieldHp" class="up-field-label" data-up-id="Nomor HP" data-up-en="Mobile number">Nomor HP</label>
                            <div class="up-field-input-wrap">
                                <?php if ($pendaftar): ?>
                                    <input id="fieldHp"
                                           type="text"
                                           name="no_hp"
                                           class="up-inline-input notranslate"
                                           value="<?= esc($noHpUser) ?>"
                                           placeholder="Tambah nomor HP">
                                <?php else: ?>
                                    <span class="up-inline-static">
                                        <a href="<?= base_url('dashboard/pendaftaran-jkn') ?>" class="text-decoration-none text-primary small fw-semibold">Lengkapi saat daftar JKN</a>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="up-field-row">
                            <span class="up-field-label" data-up-id="Domisili" data-up-en="Location">Domisili</span>
                            <div class="up-field-input-wrap">
                                <span class="up-inline-static">
                                    <?= esc($lokasiText) ?>
                                    <?php if ($pendaftar): ?>
                                        <a href="<?= base_url('dashboard/ubah-data') ?>" class="ms-2 text-decoration-none text-primary small fw-semibold">Ubah</a>
                                    <?php endif; ?>
                                </span>
                            </div>
                        </div>

                        <div class="pt-4 mt-2 border-top">
                            <button type="submit" id="btnSaveProfile" class="up-btn-save" data-up-id="Simpan Perubahan" data-up-en="Save Change">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>

                    <!-- Selalu ada di DOM agar hapus foto tetap bisa dipakai setelah unggah foto via AJAX -->
                    <form id="formHapusFoto" action="<?= base_url('dashboard/profil/update') ?>" method="post" class="d-none">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action_hapus_foto" value="1">
                    </form>
                </div>

                <!-- PANEL 2: KOTAK MASUK (PESAN MASUK) -->
                <div class="up-card up-card-lg <?= $activeTab === 'inbox' ? '' : 'd-none' ?>" id="panelInbox">
                    <div class="d-flex align-items-start justify-content-between gap-3 mb-3">
                        <div>
                            <h2 class="h5 fw-bold text-dark mb-1" data-up-id="Kotak Masuk" data-up-en="Inbox">Kotak Masuk</h2>
                            <div class="text-muted small">Pemberitahuan verifikasi KYC, iuran, kartu fisik, pengaduan, dan keamanan akun Anda.</div>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <?php if ($inboxUnread > 0): ?>
                                <form id="formMarkInboxRead" action="<?= base_url('dashboard/profil/update') ?>" method="post" class="m-0">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="form_section" value="mark_inbox_read">
                                    <button type="submit" id="btnMarkInboxRead" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold">
                                        Tandai Dibaca
                                    </button>
                                </form>
                            <?php endif; ?>
                            <span id="inboxAllReadNote" class="text-success small fw-semibold <?= $inboxUnread > 0 ? 'd-none' : '' ?>">
                                <i class="bi bi-check2-all"></i> Semua dibaca
                            </span>
                            <button type="button" class="up-close-btn" data-switch-tab="profil" aria-label="Tutup">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </div>
                    </div>

                    <?php if (empty($inboxItems)): ?>
                        <div class="text-center text-muted py-5 border-top">
                            <i class="bi bi-inbox fs-2 d-block mb-2 opacity-50"></i>
                            <div class="small">Belum ada pesan masuk pada akun Anda.</div>
                        </div>
                    <?php else: ?>
                        <div id="inboxListContainer">
                            <?php foreach ($inboxItems as $msg): ?>
                                <?php
                                $cat     = strtolower((string) ($msg['kategori'] ?? 'sistem'));
                                $icoCls  = match ($cat) {
                                    'iuran'   => ['bi-wallet2', 'green'],
                                    'kyc'     => ['bi-patch-check', ''],
                                    'kartu'   => ['bi-truck', 'amber'],
                                    'aduan'   => ['bi-chat-left-text', 'amber'],
                                    'rujukan' => ['bi-file-medical', 'green'],
                                    default   => ['bi-bell', ''],
                                };
                                $isUnread = empty($msg['is_read']);
                                ?>
                                <div class="up-list-item <?= $isUnread ? 'unread' : '' ?>">
                                    <span class="up-list-ico <?= $icoCls[1] ?>">
                                        <i class="bi <?= $icoCls[0] ?>"></i>
                                    </span>
                                    <div class="flex-grow-1 min-w-0">
                                        <div class="d-flex align-items-center justify-content-between gap-2 flex-wrap">
                                            <div class="fw-semibold text-dark small"><?= esc((string) ($msg['judul'] ?? 'Pesan Sistem')) ?></div>
                                            <span class="text-muted" style="font-size: 0.74rem;"><?= esc((string) ($msg['time_human'] ?? '')) ?></span>
                                        </div>
                                        <div class="text-muted small mt-1"><?= esc((string) ($msg['pesan'] ?? '')) ?></div>
                                        <?php if (!empty($msg['url'])): ?>
                                            <a href="<?= esc((string) $msg['url']) ?>" class="d-inline-block mt-2 text-decoration-none small fw-semibold text-primary">
                                                Lihat detail &rarr;
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- PANEL 3: UNDUHAN (DOKUMEN RESMI + RIWAYAT DOWNLOAD) -->
                <div class="up-card up-card-lg <?= $activeTab === 'downloads' ? '' : 'd-none' ?>" id="panelDownloads">
                    <div class="d-flex align-items-start justify-content-between gap-3 mb-3">
                        <div>
                            <h2 class="h5 fw-bold text-dark mb-1" data-up-id="Unduhan" data-up-en="Downloads">Unduhan</h2>
                            <div class="text-muted small">Semua dokumen resmi akun Anda dan riwayat file yang telah diunduh di portal.</div>
                        </div>
                        <button type="button" class="up-close-btn" data-switch-tab="profil" aria-label="Tutup">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>

                    <div class="small fw-bold text-uppercase text-muted mb-2" style="letter-spacing: 0.05em; font-size: 0.72rem;">
                        Dokumen Kepesertaan Tersedia
                    </div>
                    <?php if (empty($downloadDocs)): ?>
                        <div class="text-muted small py-3 border-top mb-3">
                            Belum ada dokumen kepesertaan yang terbit. Lengkapi pendaftaran JKN-KIS terlebih dahulu.
                        </div>
                    <?php else: ?>
                        <div class="mb-4">
                            <?php foreach ($downloadDocs as $doc): ?>
                                <div class="up-list-item align-items-center">
                                    <span class="up-list-ico green">
                                        <i class="bi <?= esc((string) ($doc['icon'] ?? 'bi-file-earmark-arrow-down')) ?>"></i>
                                    </span>
                                    <div class="flex-grow-1 min-w-0">
                                        <div class="fw-semibold text-dark small"><?= esc((string) $doc['title']) ?></div>
                                        <div class="text-muted" style="font-size: 0.78rem;"><?= esc((string) $doc['subtitle']) ?></div>
                                    </div>
                                    <a href="<?= esc((string) $doc['url']) ?>" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold flex-shrink-0">
                                        <?= esc((string) $doc['action']) ?>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2 mt-2">
                        <div class="small fw-bold text-uppercase text-muted" style="letter-spacing: 0.05em; font-size: 0.72rem;">
                            Riwayat Hasil Unduhan
                        </div>
                        <button type="button" id="btnClearDownloads" class="btn btn-link text-danger text-decoration-none p-0 small fw-semibold d-none">
                            Bersihkan Riwayat
                        </button>
                    </div>
                    <div id="localDownloadsList">
                        <div class="text-center text-muted small py-4 border-top">
                            Belum ada riwayat file yang diunduh di perangkat ini.
                        </div>
                    </div>
                </div>

                <!-- PANEL 4: UBAH KATA SANDI + LUPA KATA SANDI -->
                <div class="up-card up-card-lg <?= $activeTab === 'password' ? '' : 'd-none' ?>" id="panelPassword">
                    <form id="formChangePassword" action="<?= base_url('dashboard/profil/update') ?>" method="post">
                        <?= csrf_field() ?>
                        <input type="hidden" name="form_section" value="password">

                        <div class="d-flex align-items-start justify-content-between gap-3 mb-4">
                            <div class="d-flex align-items-center gap-3">
                                <div class="up-avatar-lg" style="width: 56px; height: 56px; font-size: 1.35rem;">
                                    <i class="bi bi-shield-lock"></i>
                                </div>
                                <div>
                                    <h2 class="h5 fw-bold text-dark mb-1" data-up-id="Ubah Kata Sandi" data-up-en="Change Password">Ubah Kata Sandi</h2>
                                    <div class="text-muted small">Kata sandi baru minimal 6 karakter dan harus berbeda dari kata sandi lama.</div>
                                </div>
                            </div>

                            <button type="button" class="up-close-btn" data-switch-tab="profil" aria-label="Tutup">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </div>

                        <div id="passClientError" class="alert alert-danger py-2 px-3 small rounded-3 d-none"></div>

                        <div class="up-field-row">
                            <label for="passLama" class="up-field-label" data-up-id="Kata Sandi Lama" data-up-en="Current Password">Kata Sandi Lama</label>
                            <div class="up-field-input-wrap">
                                <input id="passLama" type="password" name="password_lama" class="up-inline-input" placeholder="Masukkan sandi saat ini" required>
                                <button type="button" class="up-eye-btn" data-toggle-pass="passLama" aria-label="Tampilkan sandi">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="up-field-row">
                            <label for="passBaru" class="up-field-label" data-up-id="Kata Sandi Baru" data-up-en="New Password">Kata Sandi Baru</label>
                            <div class="up-field-input-wrap">
                                <input id="passBaru" type="password" name="password_baru" minlength="6" class="up-inline-input" placeholder="Minimal 6 karakter" required>
                                <button type="button" class="up-eye-btn" data-toggle-pass="passBaru" aria-label="Tampilkan sandi">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="up-field-row">
                            <label for="passKonf" class="up-field-label" data-up-id="Konfirmasi Sandi" data-up-en="Confirm Password">Konfirmasi Sandi</label>
                            <div class="up-field-input-wrap">
                                <input id="passKonf" type="password" name="konfirmasi_password" minlength="6" class="up-inline-input" placeholder="Ulangi kata sandi baru" required>
                                <button type="button" class="up-eye-btn" data-toggle-pass="passKonf" aria-label="Tampilkan sandi">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 pt-4 mt-2 border-top">
                            <button type="submit" id="btnSavePassword" class="up-btn-save" data-up-id="Simpan Kata Sandi" data-up-en="Save Password">
                                Simpan Kata Sandi
                            </button>
                            <button type="button" id="btnForgotFromProfile" class="btn btn-link p-0 text-decoration-none small fw-semibold text-primary">
                                Lupa kata sandi? Reset via OTP Email
                            </button>
                        </div>
                    </form>

                    <form id="formForgotFromProfile" action="<?= base_url('lupa-password/dari-profil') ?>" method="post" class="d-none">
                        <?= csrf_field() ?>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const sidebarHeader = document.getElementById('sidebarProfileHeader');
    const liveAlertBox  = document.getElementById('profilLiveAlert');
    const panels = {
        profil:    document.getElementById('panelProfil'),
        inbox:     document.getElementById('panelInbox'),
        downloads: document.getElementById('panelDownloads'),
        password:  document.getElementById('panelPassword'),
    };

    function escapeHtml(str) {
        return String(str || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function syncCsrf(data) {
        if (data && data.csrf_token && data.csrf_hash) {
            document.querySelectorAll('input[name="' + data.csrf_token + '"]').forEach(function (el) {
                el.value = data.csrf_hash;
            });
        }
    }

    function showLiveAlert(type, msg) {
        if (!liveAlertBox) return;
        const icon = type === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-circle-fill';
        liveAlertBox.className = 'alert alert-' + type + ' alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4 py-2 px-3 small d-flex align-items-center gap-2';
        liveAlertBox.innerHTML = '<i class="bi ' + icon + '"></i><span></span><button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Tutup"></button>';
        liveAlertBox.querySelector('span').textContent = msg;
    }

    function syncNavbarAvatar(hasFoto, fotoUrl, inisial, namaBaru) {
        const navTrigger = document.getElementById('profileDropdown');
        if (navTrigger) {
            if (hasFoto && fotoUrl) {
                navTrigger.innerHTML = '<img src="' + escapeHtml(fotoUrl) + '?t=' + Date.now() + '" alt="Foto Profil" class="rounded-circle shadow-sm border border-2 border-white" style="width: 34px; height: 34px; object-fit: cover;">';
            } else {
                navTrigger.innerHTML = '<div class="bg-white text-primary rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 34px; height: 34px; font-weight: 700; font-size: 0.95rem;">' + escapeHtml(inisial || 'P') + '</div>';
            }
        }
        const navName = document.querySelector('.bpjs-profile-dropdown h6');
        if (navName && namaBaru) {
            navName.textContent = namaBaru;
        }
    }

    // 1. Pindah Tab & sembunyikan profil kiri saat tab Profil Saya terbuka agar tidak dobel
    function switchTab(target) {
        const key = panels[target] ? target : 'profil';
        Object.keys(panels).forEach(function (k) {
            if (panels[k]) panels[k].classList.toggle('d-none', k !== key);
        });

        if (sidebarHeader) {
            sidebarHeader.classList.toggle('d-none', key === 'profil');
        }

        document.querySelectorAll('.up-menu-item[data-switch-tab]').forEach(function (btn) {
            btn.classList.toggle('active', btn.getAttribute('data-switch-tab') === key);
        });

        const url = new URL(window.location.href);
        if (key === 'profil') {
            url.searchParams.delete('tab');
        } else {
            url.searchParams.set('tab', key);
        }
        window.history.replaceState({}, '', url.toString());

        if (key === 'downloads') {
            renderLocalDownloads();
        }
    }

    document.querySelectorAll('[data-switch-tab]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            switchTab(btn.getAttribute('data-switch-tab') || 'profil');
        });
    });

    // 2. Simpan Profil & Upload Foto via AJAX (tanpa refresh halaman)
    const formProfile  = document.getElementById('formProfileUpdate');
    const btnSaveProf  = document.getElementById('btnSaveProfile');
    const mainNameEl   = document.getElementById('mainDisplayName');
    const sideNameEl   = document.getElementById('sidebarDisplayName');
    const inputFoto    = document.getElementById('inputFotoProfil');
    const mainPreview  = document.getElementById('mainAvatarPreview');
    const sidePreview  = document.getElementById('sidebarAvatarPreview');
    const fotoHint     = document.getElementById('fotoSelectedHint');
    const btnOptDel    = document.getElementById('btnOptDelFoto');

    if (formProfile && btnSaveProf) {
        formProfile.addEventListener('submit', async function (e) {
            e.preventDefault();
            const origHtml = btnSaveProf.innerHTML;
            btnSaveProf.disabled = true;
            btnSaveProf.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Menyimpan...';

            try {
                const resp = await fetch(formProfile.action, {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    body: new FormData(formProfile),
                });
                const data = await resp.json();
                syncCsrf(data);

                if (!resp.ok || !data || !data.ok) {
                    showLiveAlert('danger', (data && data.message) ? data.message : 'Gagal memperbarui profil.');
                    return;
                }

                if (data.nama_lengkap) {
                    if (mainNameEl) mainNameEl.textContent = data.nama_lengkap;
                    if (sideNameEl) sideNameEl.textContent = data.nama_lengkap;
                }

                if (data.has_foto && data.foto_url) {
                    const freshUrl = data.foto_url + '?t=' + Date.now();
                    const imgHtml  = '<img src="' + escapeHtml(freshUrl) + '" alt="Foto Profil">';
                    if (mainPreview) mainPreview.innerHTML = imgHtml;
                    if (sidePreview) sidePreview.innerHTML = imgHtml;
                    if (btnOptDel) btnOptDel.disabled = false;
                }

                if (inputFoto) inputFoto.value = '';
                if (fotoHint) fotoHint.classList.add('d-none');

                syncNavbarAvatar(Boolean(data.has_foto), data.foto_url || '', data.inisial || 'P', data.nama_lengkap || '');
                showLiveAlert('success', data.message || 'Perubahan profil berhasil disimpan.');
            } catch (err) {
                formProfile.submit();
            } finally {
                btnSaveProf.disabled = false;
                btnSaveProf.innerHTML = origHtml;
            }
        });
    }

    // 3. Tandai Semua Kotak Masuk Dibaca secara halus via AJAX (tanpa refresh halaman)
    const formMarkRead = document.getElementById('formMarkInboxRead');
    const btnMarkRead  = document.getElementById('btnMarkInboxRead');
    const inboxBadge   = document.getElementById('sidebarInboxBadge');
    const allReadNote  = document.getElementById('inboxAllReadNote');

    if (formMarkRead && btnMarkRead) {
        formMarkRead.addEventListener('submit', async function (e) {
            e.preventDefault();
            const originalHtml = btnMarkRead.innerHTML;
            btnMarkRead.disabled = true;
            btnMarkRead.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>Menyimpan...';

            try {
                const resp = await fetch(formMarkRead.action, {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    body: new FormData(formMarkRead),
                });

                if (!resp.ok) {
                    throw new Error('HTTP ' + resp.status);
                }

                const data = await resp.json();
                syncCsrf(data);

                if (data && data.ok) {
                    document.querySelectorAll('#inboxListContainer .up-list-item.unread').forEach(function (row) {
                        row.classList.remove('unread');
                    });
                    if (inboxBadge) inboxBadge.remove();
                    formMarkRead.remove();
                    if (allReadNote) allReadNote.classList.remove('d-none');

                    document.querySelectorAll('.bpjs-notif-badge, #bpjsNotifBadge').forEach(function (b) {
                        b.textContent = '0';
                        b.style.display = 'none';
                    });
                    return;
                }
                throw new Error('Response tidak valid');
            } catch (err) {
                btnMarkRead.disabled = false;
                btnMarkRead.innerHTML = originalHtml;
                formMarkRead.submit();
            }
        });
    }

    // 4. Menu Ikon Pena Foto Profil (Tambah Foto Baru / Hapus Foto via AJAX)
    const btnAvatarMenu = document.getElementById('btnAvatarMenu');
    const avatarPop     = document.getElementById('avatarMenuPopover');
    const btnOptAddFoto = document.getElementById('btnOptAddFoto');
    const formHapusFoto = document.getElementById('formHapusFoto');

    function closeAvatarMenu() {
        if (avatarPop) avatarPop.classList.add('d-none');
        if (btnAvatarMenu) btnAvatarMenu.setAttribute('aria-expanded', 'false');
    }

    if (btnAvatarMenu && avatarPop) {
        btnAvatarMenu.addEventListener('click', function (e) {
            e.stopPropagation();
            const isHidden = avatarPop.classList.toggle('d-none');
            btnAvatarMenu.setAttribute('aria-expanded', isHidden ? 'false' : 'true');
        });

        document.addEventListener('click', function (e) {
            if (!avatarPop.contains(e.target) && e.target !== btnAvatarMenu && !btnAvatarMenu.contains(e.target)) {
                closeAvatarMenu();
            }
        });
    }

    if (btnOptAddFoto && inputFoto) {
        btnOptAddFoto.addEventListener('click', function () {
            closeAvatarMenu();
            inputFoto.click();
        });
    }

    if (btnOptDel && formHapusFoto) {
        btnOptDel.addEventListener('click', async function () {
            closeAvatarMenu();
            if (btnOptDel.disabled) return;
            if (!confirm('Hapus foto profil dan kembalikan ke avatar inisial?')) {
                return;
            }

            try {
                const resp = await fetch(formHapusFoto.action, {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    body: new FormData(formHapusFoto),
                });
                const data = await resp.json();
                syncCsrf(data);

                if (!resp.ok || !data || !data.ok) {
                    showLiveAlert('danger', (data && data.message) ? data.message : 'Gagal menghapus foto profil.');
                    return;
                }

                const initChar = escapeHtml(data.inisial || 'P');
                if (mainPreview) mainPreview.innerHTML = initChar;
                if (sidePreview) sidePreview.innerHTML = initChar;
                if (inputFoto) inputFoto.value = '';
                if (fotoHint) fotoHint.classList.add('d-none');
                btnOptDel.disabled = true;

                syncNavbarAvatar(false, '', data.inisial || 'P', '');
                showLiveAlert('success', data.message || 'Foto profil berhasil dihapus.');
            } catch (err) {
                formHapusFoto.submit();
            }
        });
    }

    if (inputFoto) {
        inputFoto.addEventListener('change', function () {
            const file = inputFoto.files && inputFoto.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function (e) {
                const imgHtml = '<img src="' + e.target.result + '" alt="Pratinjau Foto">';
                if (mainPreview) mainPreview.innerHTML = imgHtml;
                if (sidePreview) sidePreview.innerHTML = imgHtml;
                if (fotoHint) {
                    fotoHint.textContent = 'Foto dipilih: ' + file.name + ' — klik Simpan Perubahan.';
                    fotoHint.classList.remove('d-none');
                }
            };
            reader.readAsDataURL(file);
        });
    }

    // 5. Toggle Intip Kata Sandi, Validasi Sandi Sama, & Simpan Kata Sandi via AJAX
    document.querySelectorAll('[data-toggle-pass]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const targetId = btn.getAttribute('data-toggle-pass');
            const input    = document.getElementById(targetId);
            if (!input) return;
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.innerHTML = show ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
        });
    });

    const formChangePass = document.getElementById('formChangePassword');
    const btnSavePass    = document.getElementById('btnSavePassword');
    const passClientErr  = document.getElementById('passClientError');

    if (formChangePass && btnSavePass) {
        formChangePass.addEventListener('submit', async function (e) {
            e.preventDefault();
            const oldVal  = document.getElementById('passLama')?.value || '';
            const newVal  = document.getElementById('passBaru')?.value || '';
            const confVal = document.getElementById('passKonf')?.value || '';
            let err = '';

            if (newVal.length < 6) {
                err = 'Kata sandi baru minimal 6 karakter.';
            } else if (oldVal !== '' && newVal === oldVal) {
                err = 'Kata sandi baru tidak boleh sama dengan kata sandi lama.';
            } else if (newVal !== confVal) {
                err = 'Konfirmasi kata sandi baru tidak cocok.';
            }

            if (err) {
                if (passClientErr) {
                    passClientErr.textContent = err;
                    passClientErr.classList.remove('d-none');
                }
                return;
            }
            if (passClientErr) passClientErr.classList.add('d-none');

            const origHtml = btnSavePass.innerHTML;
            btnSavePass.disabled = true;
            btnSavePass.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Menyimpan...';

            try {
                const resp = await fetch(formChangePass.action, {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    body: new FormData(formChangePass),
                });
                const data = await resp.json();
                syncCsrf(data);

                if (!resp.ok || !data || !data.ok) {
                    const errMsg = (data && data.message) ? data.message : 'Gagal mengubah kata sandi.';
                    if (passClientErr) {
                        passClientErr.textContent = errMsg;
                        passClientErr.classList.remove('d-none');
                    } else {
                        showLiveAlert('danger', errMsg);
                    }
                    return;
                }

                formChangePass.reset();
                showLiveAlert('success', data.message || 'Kata sandi baru berhasil dibuat.');
            } catch (ex) {
                formChangePass.submit();
            } finally {
                btnSavePass.disabled = false;
                btnSavePass.innerHTML = origHtml;
            }
        });
    }

    const btnForgot  = document.getElementById('btnForgotFromProfile');
    const formForgot = document.getElementById('formForgotFromProfile');
    if (btnForgot && formForgot) {
        btnForgot.addEventListener('click', function () {
            if (confirm('Kirim kode OTP 6 digit ke email akun Anda untuk mengatur ulang kata sandi?')) {
                formForgot.submit();
            }
        });
    }

    // 6. Render & Bersihkan Riwayat Hasil Unduhan
    const dlListEl = document.getElementById('localDownloadsList');
    const btnClrDl = document.getElementById('btnClearDownloads');

    function renderLocalDownloads() {
        if (!dlListEl) return;
        const items = typeof window.bpjsGetDownloads === 'function' ? window.bpjsGetDownloads() : [];

        if (!items || items.length === 0) {
            dlListEl.innerHTML = '<div class="text-center text-muted small py-4 border-top">Belum ada riwayat file yang diunduh di perangkat ini.</div>';
            if (btnClrDl) btnClrDl.classList.add('d-none');
            return;
        }

        if (btnClrDl) btnClrDl.classList.remove('d-none');

        dlListEl.innerHTML = items.map(function (it) {
            const safeName = escapeHtml(it.name || 'Dokumen BPJS Kesehatan');
            const safeCat  = escapeHtml(it.category || 'Dokumen');
            const safeTime = escapeHtml(it.time || '');
            const action   = it.url
                ? '<a href="' + escapeHtml(it.url) + '" target="_blank" rel="noopener noreferrer" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold flex-shrink-0">Buka</a>'
                : '<span class="badge bg-light text-secondary border flex-shrink-0">Tersimpan</span>';

            return ''
                + '<div class="up-list-item align-items-center">'
                + '  <span class="up-list-ico"><i class="bi bi-file-earmark-check"></i></span>'
                + '  <div class="flex-grow-1 min-w-0">'
                + '    <div class="fw-semibold text-dark small text-truncate">' + safeName + '</div>'
                + '    <div class="text-muted" style="font-size: 0.78rem;">' + safeCat + (safeTime ? ' &bull; ' + safeTime : '') + '</div>'
                + '  </div>'
                + '  ' + action
                + '</div>';
        }).join('');
    }

    if (btnClrDl) {
        btnClrDl.addEventListener('click', function () {
            if (confirm('Bersihkan seluruh daftar riwayat unduhan di perangkat ini?')) {
                if (typeof window.bpjsClearDownloads === 'function') {
                    window.bpjsClearDownloads();
                }
                renderLocalDownloads();
            }
        });
    }
    document.addEventListener('bpjs:downloads-updated', renderLocalDownloads);
    renderLocalDownloads();

    // 7. Dropdown Notifikasi (Aktif / Senyap)
    const btnNotif   = document.getElementById('btnNotifToggle');
    const notifPop   = document.getElementById('notifPopover');
    const notifLabel = document.getElementById('notifStatusLabel');
    const notifOpts  = document.querySelectorAll('.up-notif-opt');

    function applyNotifState(val) {
        const isMuted = (val === 'mute');
        localStorage.setItem('bpjs_notif_muted', isMuted ? '1' : '0');

        const lang = (localStorage.getItem('bpjs_site_lang') || 'id').toLowerCase();
        if (notifLabel) {
            notifLabel.textContent = isMuted
                ? (lang === 'en' ? 'Mute' : 'Senyap')
                : (lang === 'en' ? 'Allow' : 'Aktif');
        }

        notifOpts.forEach(function (opt) {
            const isSel = opt.getAttribute('data-notif-val') === val;
            opt.classList.toggle('selected', isSel);
            const ico = opt.querySelector('i');
            if (ico) ico.classList.toggle('d-none', !isSel);
        });

        const floatWidget = document.querySelector('.bpjs-notif-wrap, #bpjsNotifWrap, #bpjsNotifLauncher');
        if (floatWidget) {
            floatWidget.style.display = isMuted ? 'none' : '';
        }
    }

    if (btnNotif && notifPop) {
        btnNotif.addEventListener('click', function (e) {
            e.stopPropagation();
            const isHidden = notifPop.classList.toggle('d-none');
            btnNotif.setAttribute('aria-expanded', isHidden ? 'false' : 'true');
        });

        notifOpts.forEach(function (opt) {
            opt.addEventListener('click', function () {
                applyNotifState(opt.getAttribute('data-notif-val') || 'allow');
                notifPop.classList.add('d-none');
                btnNotif.setAttribute('aria-expanded', 'false');
            });
        });

        document.addEventListener('click', function (e) {
            if (!notifPop.contains(e.target) && e.target !== btnNotif) {
                notifPop.classList.add('d-none');
                btnNotif.setAttribute('aria-expanded', 'false');
            }
        });
    }

    // 8. Sinkronisasi Pengaturan Bahasa dengan Header & Mesin Bahasa Global
    const selectLang = document.getElementById('selectLang');
    if (selectLang) {
        const savedLang = (localStorage.getItem('bpjs_site_lang') || 'id').toLowerCase();
        selectLang.value = savedLang === 'en' ? 'en' : 'id';

        selectLang.addEventListener('change', function () {
            if (typeof window.switchLanguage === 'function') {
                window.switchLanguage(selectLang.value);
            }
        });
    }

    document.addEventListener('bpjs:langchange', function () {
        const mutedNow = localStorage.getItem('bpjs_notif_muted') === '1' ? 'mute' : 'allow';
        applyNotifState(mutedNow);
    });

    applyNotifState(localStorage.getItem('bpjs_notif_muted') === '1' ? 'mute' : 'allow');
});
</script>
<?= $this->endSection() ?>