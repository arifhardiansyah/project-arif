<?php
$seg2       = strtolower((string) current_url(true)->getSegment(2));
$adminNama  = (string) (session()->get('nama_lengkap') ?? 'Administrator');
$adminFoto  = basename((string) (session()->get('foto_profil') ?? ''));
$hasAdmFoto = $adminFoto !== '' && is_file(FCPATH . 'uploads/profil/' . $adminFoto);
$admFotoUrl = $hasAdmFoto ? base_url('uploads/profil/' . $adminFoto) : '';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc((string) ($title ?? 'Dashboard Admin')) ?> - BPJS Kesehatan</title>
    <link href="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta20/dist/css/tabler.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #0f172a;
            --muted: #475569;
            --line: #e2e8f0;
            --canvas: #f8fafc;
            --primary-blue: #0d6efd;
            --primary-soft: #eff6ff;
            --teal: #0dcaf0;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #e0f2fe;
            font-family: 'Inter', system-ui, sans-serif;
            font-size: 13.5px;
            color: var(--ink);
        }

        /* Aksesibilitas: Skip Link & Indikator Fokus Keyboard */
        .skip-to-content {
            position: fixed;
            top: -120px;
            left: 16px;
            z-index: 9999;
            background: #0d6efd;
            color: #ffffff !important;
            padding: 10px 16px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 13px;
            text-decoration: none;
            box-shadow: 0 8px 20px rgba(13, 110, 253, 0.3);
            transition: top 0.15s ease;
        }
        .skip-to-content:focus,
        .skip-to-content:focus-visible {
            top: 14px;
            outline: 3px solid #facc15;
            outline-offset: 2px;
        }

        a:focus-visible,
        button:focus-visible,
        input:focus-visible,
        select:focus-visible,
        textarea:focus-visible,
        [tabindex]:focus-visible {
            outline: 3px solid #0d6efd !important;
            outline-offset: 2px;
        }

        .text-muted {
            color: var(--muted) !important;
        }

        .app-shell {
            min-height: 100vh;
            margin: 0 auto;
            max-width: 1600px;
            display: grid;
            grid-template-columns: 264px minmax(0, 1fr);
            background: var(--canvas);
            overflow: hidden;
        }

        .side-panel {
            background: #ffffff;
            border-right: 1px solid var(--line);
            padding: 20px 16px;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        .brand-logo {
            display: flex;
            align-items: center;
            height: 48px;
            padding: 0 4px;
            margin-bottom: 22px;
            text-decoration: none;
        }

        .brand-logo-img {
            height: 54px;
            width: auto;
            max-width: 215px;
            object-fit: contain;
            display: block;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px;
            border: 1px solid var(--line);
            border-radius: 14px;
            margin-bottom: 18px;
            background: #f8fafc;
            text-decoration: none;
            color: inherit;
            transition: border-color 0.15s ease, background-color 0.15s ease;
        }
        .profile:hover,
        .profile.active {
            border-color: #93c5fd;
            background: var(--primary-soft);
            color: inherit;
        }

        .avatar-initial {
            width: 36px;
            height: 36px;
            flex: 0 0 36px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: #dbeafe;
            color: #1d4ed8;
            font-weight: 800;
            overflow: hidden;
        }
        .avatar-initial img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .profile-name { font-size: 13px; font-weight: 700; line-height: 1.35; }
        .online { color: #15803d; font-size: 12px; font-weight: 600; margin-top: 2px; }

        .side-label {
            color: #475569;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            padding: 0 10px;
            margin: 14px 0 6px;
        }

        .side-link {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 9px 10px;
            border-radius: 11px;
            text-decoration: none;
            color: #334155;
            font-size: 13px;
            font-weight: 600;
            margin: 2px 0;
            transition: 0.2s;
        }

        .side-link i { font-size: 17px; width: 18px; text-align: center; }
        .side-link:hover, .side-link.active { background: var(--primary-soft); color: #0b5ed7; }

        .side-footer {
            margin-top: auto;
            border-top: 1px solid var(--line);
            padding-top: 12px;
        }

        .main-panel {
            min-width: 0;
            padding: 0 30px 36px;
            background-color: #f1f5f9;
            background-image: linear-gradient(#e2e8f0 1px, transparent 1px), linear-gradient(90deg, #e2e8f0 1px, transparent 1px);
            background-size: 42px 42px;
            overflow-y: auto;
            max-height: 100vh;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 20px 0 18px;
            border-bottom: 1px solid var(--line);
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .crumb { color: var(--muted); font-size: 12px; font-weight: 500; }
        .topbar-title { font-size: 18px; font-weight: 800; margin: 2px 0 0; line-height: 1.3; color: var(--ink); }
        .content-wrap { max-width: 1160px; margin: 0 auto; }

        .panel-card {
            background: rgba(255, 255, 255, 0.96);
            border: 1px solid var(--line);
            border-radius: 17px;
            box-shadow: 0 4px 12px rgba(13, 110, 253, 0.06);
            padding: 20px;
            min-width: 0;
        }

        .stat-icon { width: 43px; height: 43px; border-radius: 13px; display: grid; place-items: center; font-size: 21px; background: #eff6ff; color: #0d6efd; flex: 0 0 auto; }
        .stat-icon.teal { background: #e0f2fe; color: #0284c7; }
        .stat-icon.blue { background: #eef2ff; color: #3b82f6; }
        .stat-icon.green { background: #dcfce7; color: #15803d; }

        .stat-label { font-size: 12px; color: var(--muted); font-weight: 600; margin-bottom: 4px; }
        .stat-number { font-size: 24px; font-weight: 800; letter-spacing: -0.04em; line-height: 1.1; }

        .dashboard-grid { display: grid; grid-template-columns: minmax(0, 1.45fr) minmax(280px, 1fr); gap: 16px; align-items: stretch; }
        .panel-heading { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 16px; }
        .panel-heading h2 { font-size: 15.5px; font-weight: 800; margin: 0; letter-spacing: -0.02em; }
        .panel-subtitle { font-size: 12px; color: var(--muted); margin-top: 3px; }

        .status-pill { display: inline-flex; align-items: center; gap: 6px; border-radius: 7px; padding: 5px 9px; background: #dcfce7; color: #15803d; font-size: 11.5px; font-weight: 700; white-space: nowrap; }

        .data-row { display: grid; grid-template-columns: minmax(0, 1fr) auto; gap: 12px; align-items: center; padding: 12px 0; border-bottom: 1px solid var(--line); }
        .data-row:last-child { border-bottom: 0; padding-bottom: 0; }
        .row-title { font-size: 13px; font-weight: 700; }
        .row-desc { font-size: 12px; color: var(--muted); margin-top: 3px; }
        .row-tag { font-size: 12px; font-weight: 700; padding: 6px 10px; border-radius: 8px; background: #f1f5f9; color: #334155; text-decoration: none; white-space: nowrap; }
        .row-tag.purple { background: #eff6ff; color: #1d4ed8; }

        .table.card-table th { font-size: 11.5px; color: #475569; }
        .table.card-table td { font-size: 12.5px; }

        /* Kontras warna teks badge Tabler */
        .badge {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.02em;
        }
        .badge.bg-primary,
        .badge.bg-secondary,
        .badge.bg-info,
        .badge.bg-danger,
        .badge.bg-success,
        .badge.bg-dark {
            color: #ffffff !important;
        }
        .badge.bg-warning {
            color: #1e293b !important;
        }
        .badge.bg-primary-subtle {
            background-color: #dbeafe !important;
            color: #1d4ed8 !important;
        }
        .badge.bg-info-subtle {
            background-color: #e0f2fe !important;
            color: #0369a1 !important;
        }
        .badge.bg-success-subtle {
            background-color: #dcfce7 !important;
            color: #15803d !important;
        }
        .badge.bg-warning-subtle {
            background-color: #fef3c7 !important;
            color: #92400e !important;
        }
        .badge.bg-danger-subtle {
            background-color: #fee2e2 !important;
            color: #b91c1c !important;
        }
        .badge.bg-secondary-subtle {
            background-color: #e2e8f0 !important;
            color: #334155 !important;
        }

        @media(max-width: 1000px) {
            .app-shell { grid-template-columns: 230px minmax(0, 1fr); }
            .main-panel { padding: 0 20px 28px; }
            .dashboard-grid { grid-template-columns: 1fr; }
        }

        @media(max-width: 720px) {
            .app-shell { grid-template-columns: 1fr; }
            .side-panel { display: none; }
            .main-panel { padding: 0 15px 25px; }
        }
    </style>
    <?= $this->include('components/session_guard') ?>
</head>
<body>
<a href="#main-content" class="skip-to-content">Langsung ke konten utama</a>

<div class="app-shell">

    <!-- Sidebar Panel Utama -->
    <aside class="side-panel" aria-label="Panel Navigasi Administrator">
        <a href="<?= base_url('admin/dashboard') ?>" class="brand-logo" title="Panel Administrator BPJS Kesehatan">
            <img src="<?= base_url('assets/images/BPJSL.png') ?>" alt="Logo BPJS Kesehatan" class="brand-logo-img">
        </a>

        <a href="<?= base_url('admin/profil') ?>" class="profile <?= $seg2 === 'profil' ? 'active' : '' ?>" title="Buka Profil & Keamanan Akun Administrator">
            <div class="avatar-initial" aria-hidden="true">
                <?php if ($hasAdmFoto): ?>
                    <img src="<?= esc($admFotoUrl) ?>" alt="Foto Administrator">
                <?php else: ?>
                    <?= esc(strtoupper(substr($adminNama, 0, 1))) ?>
                <?php endif; ?>
            </div>
            <div class="overflow-hidden flex-grow-1">
                <div class="profile-name text-truncate"><?= esc($adminNama) ?></div>
                <div class="online"><i class="ti ti-circle-filled" aria-hidden="true"></i> Online</div>
            </div>
            <i class="ti ti-chevron-right text-muted" style="font-size: 14px;" aria-hidden="true"></i>
        </a>

        <nav aria-label="Menu Utama Administrator">
            <div class="side-label">Monitoring &amp; Operasional</div>
            <a class="side-link <?= $seg2 === 'dashboard' ? 'active' : '' ?>" <?= $seg2 === 'dashboard' ? 'aria-current="page"' : '' ?> href="<?= base_url('admin/dashboard') ?>"><i class="ti ti-layout-dashboard" aria-hidden="true"></i> Dashboard Cabang</a>
            <a class="side-link <?= $seg2 === 'aktivitas' ? 'active' : '' ?>" <?= $seg2 === 'aktivitas' ? 'aria-current="page"' : '' ?> href="<?= base_url('admin/aktivitas') ?>"><i class="ti ti-activity" aria-hidden="true"></i> Log Aktivitas Petugas</a>
            <a class="side-link <?= $seg2 === 'audit-log' ? 'active' : '' ?>" <?= $seg2 === 'audit-log' ? 'aria-current="page"' : '' ?> href="<?= base_url('admin/audit-log') ?>"><i class="ti ti-shield-check" aria-hidden="true"></i> Audit Log Admin</a>
            <a class="side-link <?= $seg2 === 'peserta' ? 'active' : '' ?>" <?= $seg2 === 'peserta' ? 'aria-current="page"' : '' ?> href="<?= base_url('admin/peserta') ?>"><i class="ti ti-users" aria-hidden="true"></i> Data Peserta JKN</a>
            <a class="side-link <?= $seg2 === 'verifikasi' ? 'active' : '' ?>" <?= $seg2 === 'verifikasi' ? 'aria-current="page"' : '' ?> href="<?= base_url('admin/verifikasi') ?>"><i class="ti ti-id-badge-2" aria-hidden="true"></i> Verifikasi &amp; Cetak Kartu</a>
            <a class="side-link <?= $seg2 === 'faskes' ? 'active' : '' ?>" <?= $seg2 === 'faskes' ? 'aria-current="page"' : '' ?> href="<?= base_url('admin/faskes') ?>"><i class="ti ti-building-hospital" aria-hidden="true"></i> Fasilitas Kesehatan</a>
            <a class="side-link <?= $seg2 === 'pengaduan' ? 'active' : '' ?>" <?= $seg2 === 'pengaduan' ? 'aria-current="page"' : '' ?> href="<?= base_url('admin/pengaduan') ?>"><i class="ti ti-message-report" aria-hidden="true"></i> Pengaduan Peserta</a>
            <a class="side-link <?= $seg2 === 'banners' ? 'active' : '' ?>" <?= $seg2 === 'banners' ? 'aria-current="page"' : '' ?> href="<?= base_url('admin/banners') ?>"><i class="ti ti-photo" aria-hidden="true"></i> Kelola Banner</a>
            <div class="side-label">Konten &amp; Data Publik</div>
            <a class="side-link <?= $seg2 === 'statistik' ? 'active' : '' ?>" <?= $seg2 === 'statistik' ? 'aria-current="page"' : '' ?> href="<?= base_url('admin/statistik') ?>"><i class="ti ti-chart-pie" aria-hidden="true"></i> Statistik Data JKN</a>
            <a class="side-link <?= $seg2 === 'berita' ? 'active' : '' ?>" <?= $seg2 === 'berita' ? 'aria-current="page"' : '' ?> href="<?= base_url('admin/berita') ?>"><i class="ti ti-news" aria-hidden="true"></i> Berita &amp; Pengumuman</a>
            <a class="side-link <?= $seg2 === 'informasi' ? 'active' : '' ?>" <?= $seg2 === 'informasi' ? 'aria-current="page"' : '' ?> href="<?= base_url('admin/informasi') ?>"><i class="ti ti-book" aria-hidden="true"></i> Regulasi &amp; FAQ</a>
        </nav>

        <div class="side-footer">
            <a class="side-link <?= $seg2 === 'profil' ? 'active' : '' ?>" <?= $seg2 === 'profil' ? 'aria-current="page"' : '' ?> href="<?= base_url('admin/profil') ?>"><i class="ti ti-user-cog" aria-hidden="true"></i> Profil Administrator</a>
            <a class="side-link <?= $seg2 === 'roles' ? 'active' : '' ?>" <?= $seg2 === 'roles' ? 'aria-current="page"' : '' ?> href="<?= base_url('admin/roles') ?>"><i class="ti ti-shield-lock" aria-hidden="true"></i> Petugas, Cabang &amp; CRUD</a>
            <a class="side-link" href="<?= base_url('petugas/dashboard') ?>"><i class="ti ti-briefcase" aria-hidden="true"></i> Workspace Petugas</a>
            <a class="side-link" href="<?= base_url('/') ?>" target="_blank" rel="noopener noreferrer"><i class="ti ti-world" aria-hidden="true"></i> Lihat Halaman Home</a>
            <a class="side-link text-danger" href="<?= base_url('logout') ?>"><i class="ti ti-logout" aria-hidden="true"></i> Keluar</a>
        </div>
    </aside>

    <!-- Konten Utama -->
    <main id="main-content" class="main-panel" tabindex="-1">
        <header class="topbar">
            <div>
                <div class="crumb">BPJS Kesehatan / Panel Administrator</div>
                <h1 class="topbar-title"><?= esc((string) ($title ?? 'Dashboard Admin')) ?></h1>
            </div>
            <?= $this->renderSection('topbar-actions') ?>
        </header>

        <?= $this->renderSection('content') ?>
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta20/dist/js/tabler.min.js"></script>
<?= $this->renderSection('extra-js') ?>
<?= view('components/floating_notifications') ?>
<?= $this->include('components/ui_ux_enhancer') ?>
</body>
</html>