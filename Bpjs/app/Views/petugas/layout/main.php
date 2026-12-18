<?php
$active_menu        = (string) ($active_menu ?? 'ringkasan');
$page_title         = (string) ($page_title ?? 'Workspace Petugas');
$page_subtitle      = (string) ($page_subtitle ?? 'Operasional layanan kepesertaan BPJS Kesehatan.');
$nama_petugas       = (string) ($nama_petugas ?? (session()->get('nama_lengkap') ?? 'Petugas Administrasi'));
$officer            = isset($officer) && is_array($officer) ? $officer : [];
$officer_email      = (string) ($officer['email'] ?? (session()->get('email') ?? 'petugas@bpjs.local'));
$foto_file          = basename((string) ($officer['foto_profil'] ?? (session()->get('foto_profil') ?? '')));
$has_foto           = $foto_file !== '' && is_file(FCPATH . 'uploads/profil/' . $foto_file);
$foto_url           = $has_foto ? base_url('uploads/profil/' . $foto_file) : '';
$has_cabang_table   = !empty($has_cabang_table);
$has_iuran_table    = !empty($has_iuran_table);
$cabang_list        = isset($cabang_list) && is_array($cabang_list) ? $cabang_list : [];
$branch_locked      = !empty($branch_locked);
$selected_cabang    = (string) ($selected_cabang ?? 'SEMUA');
$active_cabang_info = isset($active_cabang_info) && is_array($active_cabang_info) ? $active_cabang_info : null;
$branch_query       = (string) ($branch_query ?? '');
$stats              = isset($stats) && is_array($stats) ? $stats : [];
$keyword            = (string) ($keyword ?? '');
$search_by          = (string) ($search_by ?? 'all');
$status_filter      = (string) ($status_filter ?? 'Semua');

$searchAction = match ($active_menu) {
    'iuran'     => base_url('petugas/iuran'),
    'kartu'     => base_url('petugas/kartu'),
    'pengaduan' => base_url('petugas/pengaduan'),
    default     => base_url('petugas/verifikasi'),
};
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Workspace Petugas - BPJS Kesehatan') ?></title>
    <link rel="icon" href="<?= base_url('assets/images/BPJSL.png') ?>" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <style>
        :root {
            --bg-canvas: #f7f8fa;
            --bg-sidebar: #f3f4f6;
            --surface: #ffffff;
            --border: #e5e7eb;
            --border-strong: #d1d5db;
            --text-main: #111827;
            --text-sub: #4b5563;
            --text-muted: #6b7280;
            --accent-blue: #16467e;
            --btn-dark: #18181b;
            --btn-dark-hover: #27272a;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: var(--bg-canvas);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            color: var(--text-main);
            -webkit-font-smoothing: antialiased;
        }

        .glide-shell {
            display: grid;
            grid-template-columns: 248px minmax(0, 1fr);
            min-height: 100vh;
            transition: grid-template-columns 0.2s ease;
        }
        .glide-shell.collapsed {
            grid-template-columns: 74px minmax(0, 1fr);
        }

        /* SIDEBAR */
        .glide-sidebar {
            background: var(--bg-sidebar);
            border-right: 1px solid var(--border);
            padding: 18px 14px;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }
        .sidebar-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 2px 6px 16px;
            margin-bottom: 4px;
            min-height: 46px;
        }
        .brand-wrap {
            display: flex;
            align-items: center;
            text-decoration: none;
            min-width: 0;
        }
        .brand-logo-img {
            height: 36px;
            width: auto;
            max-width: 155px;
            object-fit: contain;
            display: block;
        }
        .collapse-btn {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: 1px solid transparent;
            background: transparent;
            color: var(--text-sub);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            flex-shrink: 0;
            transition: background-color 0.15s ease, transform 0.2s ease;
        }
        .collapse-btn:hover { background: #e9ecf0; color: var(--text-main); }

        .glide-shell.collapsed .glide-sidebar {
            padding: 18px 10px;
            align-items: center;
        }
        .glide-shell.collapsed .sidebar-top {
            justify-content: center;
            padding: 2px 0 16px;
            width: 100%;
        }
        .glide-shell.collapsed .brand-wrap {
            display: none;
        }
        .glide-shell.collapsed .collapse-btn i {
            transform: rotate(180deg);
        }
        .glide-shell.collapsed .glide-nav-link {
            justify-content: center;
            padding: 9px 0;
        }
        .glide-shell.collapsed .sidebar-bottom {
            width: 100%;
        }
        .glide-shell.collapsed .petugas-mini {
            justify-content: center;
            padding: 6px;
        }

        .branch-pill-side {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 10px;
            border-radius: 10px;
            background: #ffffff;
            border: 1px solid var(--border);
            margin-bottom: 10px;
            font-size: 11.5px;
        }
        .glide-shell.collapsed .branch-pill-side,
        .glide-shell.collapsed .nav-group-label,
        .glide-shell.collapsed .nav-text,
        .glide-shell.collapsed .nav-count,
        .glide-shell.collapsed .user-meta { display: none; }

        .nav-group-label {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--text-muted);
            padding: 0 10px;
            margin: 12px 0 6px;
        }
        .glide-nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 11px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 500;
            color: #4b5563;
            text-decoration: none;
            margin-bottom: 2px;
            border: 1px solid transparent;
            transition: all 0.15s ease;
            background: transparent;
            width: 100%;
            text-align: left;
            cursor: pointer;
        }
        .glide-nav-link i { font-size: 17px; color: #6b7280; width: 18px; text-align: center; flex-shrink: 0; }
        .glide-nav-link:hover { background: #eceff3; color: var(--text-main); }
        .glide-nav-link.active {
            background: var(--surface);
            color: var(--text-main);
            font-weight: 600;
            border-color: var(--border);
            box-shadow: 0 1px 2px rgba(16, 24, 40, 0.05);
        }
        .glide-nav-link.active i { color: var(--text-main); }

        .nav-count {
            margin-left: auto;
            font-size: 11px;
            font-weight: 600;
            padding: 1px 7px;
            border-radius: 99px;
            background: #fee2e2;
            color: #be123c;
        }
        .nav-count.neutral { background: #e5e7eb; color: #374151; }
        .nav-count.blue { background: #e0e7ff; color: #3730a3; }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 14px;
            border-top: 1px solid var(--border);
        }
        .petugas-mini {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px;
            border-radius: 10px;
            background: var(--surface);
            border: 1px solid var(--border);
            margin-bottom: 8px;
            text-decoration: none;
            color: inherit;
            transition: border-color 0.15s ease, background-color 0.15s ease;
        }
        .petugas-mini:hover {
            border-color: var(--border-strong);
            background: #fcfcfd;
        }
        .petugas-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #18181b;
            color: #ffffff;
            font-weight: 700;
            font-size: 12px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            overflow: hidden;
        }
        .petugas-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* MAIN & TOPBAR */
        .glide-main { min-width: 0; display: flex; flex-direction: column; background: var(--bg-canvas); }
        .glide-topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding: 14px 28px;
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 20;
            flex-wrap: wrap;
        }
        .search-box { position: relative; width: 100%; max-width: 380px; }
        .search-box input {
            width: 100%;
            height: 36px;
            border-radius: 10px;
            border: 1px solid var(--border);
            background: #f5f6f8;
            padding: 0 54px 0 34px;
            font-size: 12.5px;
            color: var(--text-main);
            outline: none;
        }
        .search-box input:focus { background: #ffffff; border-color: #cbd5e1; box-shadow: 0 0 0 3px rgba(22, 70, 126, 0.08); }
        .search-box .search-ico { position: absolute; left: 11px; top: 50%; transform: translateY(-50%); color: var(--text-muted); font-size: 15px; }
        .search-box .kbd-hint {
            position: absolute; right: 8px; top: 50%; transform: translateY(-50%);
            font-size: 10px; font-weight: 600; color: var(--text-muted);
            background: #ffffff; border: 1px solid var(--border); border-radius: 6px; padding: 1px 6px;
        }

        .topbar-actions { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
        .branch-select {
            height: 34px;
            border-radius: 9px;
            border: 1px solid var(--border);
            background: #f8f9fb;
            font-size: 12px;
            font-weight: 600;
            color: var(--text-main);
            padding: 0 28px 0 10px;
            cursor: pointer;
        }

        .btn-glide-outline {
            display: inline-flex; align-items: center; gap: 6px; height: 34px; padding: 0 13px;
            border-radius: 9px; border: 1px solid var(--border); background: var(--surface);
            color: var(--text-main); font-size: 12px; font-weight: 600; text-decoration: none; cursor: pointer;
        }
        .btn-glide-outline:hover { background: #f3f4f6; color: var(--text-main); border-color: var(--border-strong); }
        .btn-glide-dark {
            display: inline-flex; align-items: center; gap: 6px; height: 33px; padding: 0 14px;
            border-radius: 99px; border: 1px solid var(--btn-dark); background: var(--btn-dark);
            color: #ffffff; font-size: 12px; font-weight: 600; text-decoration: none; cursor: pointer;
        }
        .btn-glide-dark:hover { background: var(--btn-dark-hover); color: #ffffff; }
        .btn-glide-pill {
            display: inline-flex; align-items: center; gap: 6px; height: 32px; padding: 0 13px;
            border-radius: 99px; border: 1px solid var(--border-strong); background: var(--surface);
            color: var(--text-main); font-size: 12px; font-weight: 600; text-decoration: none; cursor: pointer;
        }
        .btn-glide-pill:hover { background: #f3f4f6; color: var(--text-main); }

        .glide-content { padding: 24px 28px 36px; max-width: 1320px; width: 100%; margin: 0 auto; }
        .greeting-title { font-size: 22px; font-weight: 700; letter-spacing: -0.025em; margin: 0 0 4px; }
        .greeting-sub { font-size: 13px; color: var(--text-sub); margin: 0 0 20px; }

        /* SHARED CARDS, KPI, TAGS & TABLES */
        .kpi-strip {
            display: grid; grid-template-columns: repeat(4, minmax(0, 1fr));
            background: var(--surface); border: 1px solid var(--border); border-radius: 14px;
            margin-bottom: 18px; overflow: hidden;
        }
        .kpi-cell { padding: 16px 20px; border-right: 1px solid var(--border); min-width: 0; }
        .kpi-cell:last-child { border-right: 0; }
        .kpi-label { font-size: 10.5px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.06em; color: var(--text-muted); margin-bottom: 8px; }
        .kpi-value { font-size: 25px; font-weight: 700; letter-spacing: -0.03em; line-height: 1.15; margin-bottom: 8px; }
        .kpi-delta { font-size: 11.5px; font-weight: 500; color: var(--text-sub); display: flex; align-items: center; gap: 4px; }
        .kpi-delta.up { color: #059669; }
        .kpi-delta.warn { color: #d97706; }
        .kpi-delta.danger { color: #e11d48; }

        .overview-grid { display: grid; grid-template-columns: minmax(0, 1.85fr) minmax(290px, 1fr); gap: 18px; align-items: start; }
        .glide-card { background: var(--surface); border: 1px solid var(--border); border-radius: 14px; padding: 18px 20px; }
        .card-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 14px; flex-wrap: wrap; }
        .card-head h2 { font-size: 14px; font-weight: 600; margin: 0; }
        .card-meta { font-size: 11.5px; color: var(--text-muted); font-weight: 500; }

        .attn-list { display: flex; flex-direction: column; gap: 10px; }
        .attn-row { display: flex; align-items: center; gap: 12px; padding: 12px 14px; border: 1px solid var(--border); border-radius: 12px; background: #ffffff; }
        .attn-row:hover { border-color: var(--border-strong); background: #fcfcfd; }
        .attn-num { font-size: 11px; font-weight: 600; color: var(--text-muted); width: 14px; text-align: center; flex-shrink: 0; }
        .attn-ico { width: 34px; height: 34px; border-radius: 9px; display: grid; place-items: center; font-size: 16px; flex-shrink: 0; }
        .attn-ico.yellow { background: #fef9c3; color: #ca8a04; }
        .attn-ico.blue { background: #eff6ff; color: #2563eb; }
        .attn-ico.purple { background: #f3e8ff; color: #7c3aed; }
        .attn-ico.green { background: #dcfce7; color: #15803d; }
        .attn-body { min-width: 0; flex: 1; }
        .attn-title { font-size: 13px; font-weight: 600; display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
        .attn-sub { font-size: 11.5px; color: var(--text-sub); margin-top: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

        .tag-pill { font-size: 10.5px; font-weight: 600; padding: 3px 9px; border-radius: 6px; line-height: 1.4; display: inline-block; }
        .tag-urgent { background: #ffe4e6; color: #be123c; }
        .tag-warn { background: #fef3c7; color: #b45309; }
        .tag-indigo { background: #e0e7ff; color: #4338ca; }
        .tag-blue { background: #dbeafe; color: #1d4ed8; }
        .tag-green { background: #dcfce7; color: #15803d; }
        .tag-gray { background: #f3f4f6; color: #374151; }

        .seg-toggle { display: inline-flex; background: #f3f4f6; padding: 3px; border-radius: 9px; gap: 2px; }
        .seg-btn { border: 0; background: transparent; font-size: 11.5px; font-weight: 600; color: var(--text-sub); padding: 4px 10px; border-radius: 7px; cursor: pointer; }
        .seg-btn.active { background: #ffffff; color: var(--text-main); box-shadow: 0 1px 2px rgba(0, 0, 0, 0.06); }

        .hatched-chart { display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); gap: 10px; padding-top: 8px; }
        .bar-col { display: flex; flex-direction: column; align-items: center; gap: 8px; }
        .bar-track {
            width: 100%; height: 150px; border-radius: 10px; border: 1px solid #eceef2;
            background: repeating-linear-gradient(-45deg, #f8f9fb, #f8f9fb 5px, #eef0f4 5px, #eef0f4 10px);
            overflow: hidden; display: flex; align-items: flex-end; cursor: pointer;
        }
        .bar-track:hover { border-color: var(--accent-blue); }
        .bar-fill {
            width: 100%;
            background: repeating-linear-gradient(-45deg, #e0e7ff, #e0e7ff 5px, #eef2ff 5px, #eef2ff 10px);
            border-top: 2px solid #c7d2fe; transition: height 0.35s ease;
        }
        .bar-col.highlight .bar-fill, .bar-track:hover .bar-fill { background: linear-gradient(180deg, #4f6ef7 0%, #3b5bdb 100%); border-top-color: #3b5bdb; }
        .bar-badge { font-size: 10.5px; font-weight: 600; color: var(--text-sub); background: #f3f4f6; padding: 2px 7px; border-radius: 6px; white-space: nowrap; }
        .bar-col.highlight .bar-badge { background: #e0e7ff; color: #3730a3; }
        .bar-day { font-size: 10.5px; color: var(--text-muted); font-weight: 500; }

        .pipe-group-title { font-size: 10px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: var(--text-muted); margin: 14px 0 8px; }
        .pipe-group-title:first-of-type { margin-top: 4px; }
        .pipe-item { display: flex; align-items: center; gap: 11px; padding: 9px 10px; border-radius: 10px; border: 1px solid var(--border); margin-bottom: 7px; text-decoration: none; color: inherit; background: #ffffff; }
        .pipe-item:hover { border-color: var(--border-strong); background: #f9fafb; }
        .pipe-count { min-width: 28px; height: 28px; border-radius: 7px; background: #f3f4f6; font-size: 12.5px; font-weight: 700; display: grid; place-items: center; padding: 0 6px; flex-shrink: 0; }
        .pipe-info { flex: 1; min-width: 0; }
        .pipe-name { font-size: 12.5px; font-weight: 600; line-height: 1.25; }
        .pipe-sub { font-size: 11px; color: var(--text-muted); margin-top: 2px; }
        .status-dot { width: 7px; height: 7px; border-radius: 50%; flex-shrink: 0; display: inline-block; }
        .dot-red { background: #e11d48; }
        .dot-amber { background: #f59e0b; }
        .dot-green { background: #16a34a; }
        .dot-muted { background: #d1d5db; }
        .pipe-legend { display: flex; align-items: center; gap: 14px; padding-top: 10px; margin-top: 8px; border-top: 1px solid var(--border); font-size: 11px; color: var(--text-muted); }
        .pipe-legend span { display: inline-flex; align-items: center; gap: 5px; }

        .dossier-box { background: #f8f9fb; border: 1px solid var(--border); border-radius: 10px; padding: 12px 14px; }
        .dossier-label { font-size: 10px; font-weight: 700; text-transform: uppercase; color: var(--text-muted); letter-spacing: 0.06em; }
        .filter-pills { display: flex; gap: 6px; flex-wrap: wrap; margin-bottom: 14px; }
        .filter-pill { font-size: 11.5px; font-weight: 600; padding: 5px 12px; border-radius: 99px; border: 1px solid var(--border); background: #ffffff; color: var(--text-sub); text-decoration: none; }
        .filter-pill:hover { background: #f3f4f6; color: var(--text-main); }
        .filter-pill.active { background: var(--btn-dark); border-color: var(--btn-dark); color: #ffffff; }

        .table.glide-table th { font-size: 10.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; color: var(--text-muted); background: #f9fafb; border-bottom: 1px solid var(--border); padding: 10px 12px; }
        .table.glide-table td { font-size: 12.5px; vertical-align: middle; padding: 12px; border-bottom: 1px solid var(--border); }

        @media (max-width: 1120px) {
            .kpi-strip { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .kpi-cell:nth-child(2) { border-right: 0; }
            .kpi-cell:nth-child(1), .kpi-cell:nth-child(2) { border-bottom: 1px solid var(--border); }
            .overview-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 768px) {
            .glide-shell, .glide-shell.collapsed { grid-template-columns: 1fr; }
            .glide-sidebar { border-right: 0; border-bottom: 1px solid var(--border); }
            .glide-topbar { padding: 12px 16px; }
            .glide-content { padding: 18px 16px 28px; }
            .kpi-strip { grid-template-columns: 1fr; }
            .kpi-cell { border-right: 0 !important; border-bottom: 1px solid var(--border); }
            .kpi-cell:last-child { border-bottom: 0; }
            .attn-row { flex-wrap: wrap; }
        }
    </style>
    <?= $this->include('components/session_guard') ?>
</head>
<body>
<div class="glide-shell" id="glideShell">
    <!-- SIDEBAR -->
    <aside class="glide-sidebar">
        <div class="sidebar-top">
            <a href="<?= base_url('petugas/dashboard' . $branch_query) ?>" class="brand-wrap" title="Portal Petugas BPJS Kesehatan">
                <img src="<?= base_url('assets/images/BPJSL.png') ?>" alt="Logo BPJS Kesehatan" class="brand-logo-img">
            </a>
            <button type="button" class="collapse-btn" id="btnToggleSidebar" title="Lipat / Buka Sidebar" aria-label="Lipat atau buka sidebar">
                <i class="ti ti-layout-sidebar-left-collapse fs-5"></i>
            </button>
        </div>

        <div class="branch-pill-side">
            <i class="ti ti-building-community text-primary fs-5"></i>
            <div class="overflow-hidden">
                <div class="fw-semibold text-truncate"><?= esc((string) ($active_cabang_info['nama_cabang'] ?? 'Nasional (Semua Cabang)')) ?></div>
                <div class="text-muted text-truncate" style="font-size: 10px;">
                    <?= esc((string) ($active_cabang_info['kanwil'] ?? 'Kantor Pusat / Lintas Wilayah')) ?>
                    <?= $branch_locked ? ' &middot; Terkunci' : '' ?>
                </div>
            </div>
        </div>

        <div class="nav-group-label">Menu Utama</div>
        <a class="glide-nav-link <?= $active_menu === 'ringkasan' ? 'active' : '' ?>" href="<?= base_url('petugas/dashboard' . $branch_query) ?>" title="Ringkasan">
            <i class="ti ti-layout-grid"></i>
            <span class="nav-text">Ringkasan</span>
        </a>
        <a class="glide-nav-link <?= $active_menu === 'verifikasi' ? 'active' : '' ?>" href="<?= base_url('petugas/verifikasi' . $branch_query) ?>" title="Verifikasi Berkas">
            <i class="ti ti-checkbox"></i>
            <span class="nav-text">Verifikasi Berkas</span>
            <?php if (($stats['belum_verif'] ?? 0) > 0): ?>
                <span class="nav-count"><?= (int) $stats['belum_verif'] ?></span>
            <?php endif; ?>
        </a>
        <a class="glide-nav-link <?= $active_menu === 'iuran' ? 'active' : '' ?>" href="<?= base_url('petugas/iuran' . $branch_query) ?>" title="Monitoring Iuran & Aktivasi">
            <i class="ti ti-receipt-2"></i>
            <span class="nav-text">Iuran &amp; Aktivasi</span>
            <?php if (($stats['menunggak_total'] ?? 0) > 0): ?>
                <span class="nav-count" title="Peserta Nonaktif Menunggak"><?= (int) $stats['menunggak_total'] ?></span>
            <?php endif; ?>
        </a>
        <a class="glide-nav-link <?= $active_menu === 'kartu' ? 'active' : '' ?>" href="<?= base_url('petugas/kartu' . $branch_query) ?>" title="Cetak & Kirim Kartu">
            <i class="ti ti-id-badge-2"></i>
            <span class="nav-text">Cetak &amp; Kirim Kartu</span>
            <?php if (($stats['siap_cetak'] ?? 0) > 0): ?>
                <span class="nav-count neutral"><?= (int) $stats['siap_cetak'] ?></span>
            <?php endif; ?>
        </a>
        <a class="glide-nav-link <?= $active_menu === 'pengaduan' ? 'active' : '' ?>" href="<?= base_url('petugas/pengaduan' . $branch_query) ?>" title="Pengaduan">
            <i class="ti ti-message-circle"></i>
            <span class="nav-text">Pengaduan</span>
            <?php if (($stats['pengaduan_aktif'] ?? 0) > 0): ?>
                <span class="nav-count"><?= (int) $stats['pengaduan_aktif'] ?></span>
            <?php endif; ?>
        </a>

        <div class="nav-group-label">Operasional</div>
        <a class="glide-nav-link" href="<?= base_url('petugas/iuran?' . http_build_query(array_filter(['cabang' => $selected_cabang !== 'SEMUA' ? $selected_cabang : null, 'status' => 'lunas']))) ?>" title="Peserta Aktif (KIS)">
            <i class="ti ti-users-group"></i>
            <span class="nav-text">Peserta Aktif (KIS)</span>
            <span class="nav-count neutral"><?= (int) ($stats['aktif'] ?? 0) ?></span>
        </a>
        <a class="glide-nav-link" href="<?= base_url('petugas/kartu?' . http_build_query(array_filter(['cabang' => $selected_cabang !== 'SEMUA' ? $selected_cabang : null, 'status' => 'dikirim via kurir']))) ?>" title="Pengiriman Kurir">
            <i class="ti ti-truck-delivery"></i>
            <span class="nav-text">Pengiriman Kurir</span>
        </a>
        <button type="button" class="glide-nav-link" data-bs-toggle="modal" data-bs-target="#petugasReportModal" title="Pusat Laporan & Cetak">
            <i class="ti ti-file-analytics"></i>
            <span class="nav-text">Pusat Laporan &amp; Cetak</span>
        </button>

        <div class="sidebar-bottom">
            <a href="<?= base_url('petugas/profil' . $branch_query) ?>" class="petugas-mini" title="Buka Profil & Aktivitas Saya">
                <div class="petugas-avatar">
                    <?php if ($has_foto): ?>
                        <img src="<?= esc($foto_url) ?>" alt="Foto Petugas">
                    <?php else: ?>
                        <?= esc(strtoupper(mb_substr($nama_petugas, 0, 1))) ?>
                    <?php endif; ?>
                </div>
                <div class="user-meta overflow-hidden flex-grow-1">
                    <div class="fw-semibold text-truncate" style="font-size: 12px;"><?= esc($nama_petugas) ?></div>
                    <div class="text-muted text-truncate" style="font-size: 10.5px;"><?= esc($officer_email) ?></div>
                </div>
                <i class="ti ti-chevron-right text-muted user-meta" style="font-size: 13px;"></i>
            </a>

            <?php if (strtolower((string) session()->get('role')) === 'admin'): ?>
                <a class="glide-nav-link" href="<?= base_url('admin/dashboard') ?>" title="Panel Admin">
                    <i class="ti ti-shield-lock"></i>
                    <span class="nav-text">Panel Admin</span>
                </a>
            <?php endif; ?>

            <a class="glide-nav-link text-danger" href="<?= base_url('logout') ?>" title="Keluar">
                <i class="ti ti-logout text-danger"></i>
                <span class="nav-text">Keluar</span>
            </a>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="glide-main">
        <header class="glide-topbar">
            <form method="GET" action="<?= esc($searchAction) ?>" class="search-box">
                <?php if (!$branch_locked && $selected_cabang !== 'SEMUA'): ?>
                    <input type="hidden" name="cabang" value="<?= esc($selected_cabang) ?>">
                <?php endif; ?>
                <?php if ($status_filter !== '' && $status_filter !== 'Semua'): ?>
                    <input type="hidden" name="status" value="<?= esc($status_filter) ?>">
                <?php endif; ?>
                <?php if ($search_by !== '' && $search_by !== 'all'): ?>
                    <input type="hidden" name="by" value="<?= esc($search_by) ?>">
                <?php endif; ?>
                <i class="ti ti-search search-ico"></i>
                <input type="search" id="globalSearchInput" name="q" value="<?= esc($keyword) ?>" placeholder="Cari NIK, nama peserta, No. KIS, atau kode iuran...">
                <span class="kbd-hint">Ctrl K</span>
            </form>

            <div class="topbar-actions">
                <?php if ($has_cabang_table && !$branch_locked): ?>
                    <form method="GET" action="<?= esc(current_url()) ?>" class="m-0">
                        <?php if ($keyword !== ''): ?>
                            <input type="hidden" name="q" value="<?= esc($keyword) ?>">
                        <?php endif; ?>
                        <?php if ($search_by !== '' && $search_by !== 'all'): ?>
                            <input type="hidden" name="by" value="<?= esc($search_by) ?>">
                        <?php endif; ?>
                        <select name="cabang" class="branch-select" onchange="this.form.submit()" title="Filter Kantor Cabang">
                            <option value="SEMUA" <?= $selected_cabang === 'SEMUA' ? 'selected' : '' ?>>Nasional (Semua Cabang)</option>
                            <?php foreach ($cabang_list as $cb): ?>
                                <option value="<?= esc((string) $cb['kode_cabang']) ?>" <?= $selected_cabang === (string) $cb['kode_cabang'] ? 'selected' : '' ?>>
                                    <?= esc((string) $cb['nama_cabang']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </form>
                <?php elseif ($active_cabang_info): ?>
                    <span class="btn-glide-outline" style="pointer-events: none;">
                        <i class="ti ti-map-pin text-primary"></i> <?= esc((string) $active_cabang_info['nama_cabang']) ?>
                    </span>
                <?php endif; ?>

                <button type="button" class="btn-glide-outline" data-bs-toggle="modal" data-bs-target="#petugasReportModal">
                    <span>Export Report</span>
                    <i class="ti ti-file-export"></i>
                </button>
                <a href="<?= esc(current_url() . (($_SERVER['QUERY_STRING'] ?? '') !== '' ? '?' . $_SERVER['QUERY_STRING'] : '')) ?>" class="btn-glide-outline px-2" title="Muat Ulang Data">
                    <i class="ti ti-refresh"></i>
                </a>
            </div>
        </header>

        <div class="glide-content">
            <h1 class="greeting-title"><?= esc($page_title) ?></h1>
            <p class="greeting-sub"><?= esc($page_subtitle) ?></p>

            <?php if (!$has_cabang_table): ?>
                <div class="alert alert-warning rounded-3 border-0 shadow-sm mb-3" style="font-size: 12.5px;">
                    <strong>Info Multi-Cabang:</strong> Tabel <code>kantor_cabang</code> belum tersedia di database. Jalankan <code>php spark migrate</code>.
                </div>
            <?php endif; ?>

            <?php if (!$has_iuran_table): ?>
                <div class="alert alert-warning rounded-3 border-0 shadow-sm mb-3" style="font-size: 12.5px;">
                    <strong>Info Iuran:</strong> Tabel <code>pembayaran_iuran</code> belum tersedia di database. Jalankan <code>php spark migrate</code>.
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm mb-3" role="alert" style="font-size: 12.5px;">
                    <i class="ti ti-circle-check me-1"></i> <?= esc((string) session()->getFlashdata('success')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show rounded-3 border-0 shadow-sm mb-3" role="alert" style="font-size: 12.5px;">
                    <i class="ti ti-alert-circle me-1"></i> <?= esc((string) session()->getFlashdata('error')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            <?php endif; ?>

            <?= $this->renderSection('content') ?>

            <?php if (!empty($pagination) && is_array($pagination)): ?>
                <?= $this->include('components/pagination_bar') ?>
            <?php endif; ?>
        </div>
    </main>
</div>

<!-- Modal Pusat Laporan 3-Format -->
<?= $this->include('petugas/components/report_modal') ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const shell = document.getElementById('glideShell');
    const toggleBtn = document.getElementById('btnToggleSidebar');
    if (shell && toggleBtn) {
        if (localStorage.getItem('petugas_sidebar_collapsed') === '1') {
            shell.classList.add('collapsed');
        }
        toggleBtn.addEventListener('click', function () {
            shell.classList.toggle('collapsed');
            localStorage.setItem('petugas_sidebar_collapsed', shell.classList.contains('collapsed') ? '1' : '0');
        });
    }

    const searchInput = document.getElementById('globalSearchInput');
    document.addEventListener('keydown', function (e) {
        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
            e.preventDefault();
            if (searchInput) {
                searchInput.focus();
                searchInput.select();
            }
        }
    });
});
</script>
<?= $this->renderSection('extra-js') ?>
<?= view('components/floating_notifications') ?>
<?= $this->include('components/ui_ux_enhancer') ?>
</body>
</html>