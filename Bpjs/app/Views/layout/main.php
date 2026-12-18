<?php
$pageTitle    = (string) ($title ?? 'BPJS Kesehatan - Portal JKN-KIS');
$metaDesc     = (string) ($meta_description ?? 'Portal layanan informasi, kepesertaan JKN-KIS, pencarian fasilitas kesehatan, iuran, dan pengaduan resmi BPJS Kesehatan.');
$uriPath      = trim((string) uri_string(), '/');
$canonicalUrl = (string) ($canonical_url ?? base_url($uriPath));
$isPrivate    = str_starts_with($uriPath, 'dashboard')
    || str_starts_with($uriPath, 'admin')
    || str_starts_with($uriPath, 'petugas');
$metaRobots   = (string) ($meta_robots ?? ($isPrivate ? 'noindex, nofollow' : 'index, follow'));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($pageTitle) ?></title>
    <meta name="description" content="<?= esc($metaDesc) ?>">
    <meta name="robots" content="<?= esc($metaRobots) ?>">
    <link rel="canonical" href="<?= esc($canonicalUrl) ?>">

    <!-- Open Graph Dasar untuk Pratinjau Tautan -->
    <meta property="og:locale" content="id_ID">
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= esc($pageTitle) ?>">
    <meta property="og:description" content="<?= esc($metaDesc) ?>">
    <meta property="og:url" content="<?= esc($canonicalUrl) ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/css/custom.css') ?>">
    <style>
        /* 1. Nonaktifkan preloader pemblokir agar halaman langsung tampil cepat */
        #preloader,
        .preloader,
        #page-loader,
        .page-loader,
        .loading-overlay,
        #loading-screen {
            display: none !important;
            opacity: 0 !important;
            visibility: hidden !important;
            pointer-events: none !important;
        }

        /* 2. Aksesibilitas: Skip to Main Content untuk navigasi keyboard */
        .skip-to-content {
            position: fixed;
            top: -120px;
            left: 16px;
            z-index: 9999;
            background: #0252ad;
            color: #ffffff !important;
            padding: 10px 18px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 0.9rem;
            text-decoration: none;
            box-shadow: 0 8px 24px rgba(2, 82, 173, 0.35);
            transition: top 0.15s ease;
        }
        .skip-to-content:focus,
        .skip-to-content:focus-visible {
            top: 14px;
            outline: 3px solid #facc15;
            outline-offset: 2px;
        }

        /* 3. Aksesibilitas: Indikator fokus keyboard jelas di seluruh kontrol interaktif */
        a:focus-visible,
        button:focus-visible,
        input:focus-visible,
        select:focus-visible,
        textarea:focus-visible,
        [tabindex]:focus-visible {
            outline: 3px solid #0252ad !important;
            outline-offset: 2px;
        }

        /* 4. Kontras teks sekunder memenuhi standar WCAG AA (>= 4.5:1 di latar terang) */
        .text-muted {
            color: #475569 !important;
        }
    </style>
    <?= $this->include('components/session_guard') ?>
</head>
<body>
    <a href="#main-content" class="skip-to-content">Langsung ke konten utama</a>

    <?= $this->include('layout/header') ?>

    <main id="main-content" tabindex="-1">
        <?= $this->renderSection('content') ?>
    </main>

    <?= $this->include('layout/footer') ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2" defer></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const navbar = document.querySelector('.navbar-transparent');
            if (!navbar) return;

            function handleNavbarScroll() {
                if (window.scrollY > 40) {
                    navbar.classList.add('scrolled');
                } else {
                    navbar.classList.remove('scrolled');
                }
            }

            handleNavbarScroll();
            window.addEventListener('scroll', handleNavbarScroll, { passive: true });
        });
    </script>
    <?= $this->renderSection('extra-js') ?>
    <?= view('components/floating_notifications') ?>
    <?= view('components/lang_engine') ?>
    <?= $this->include('components/ui_ux_enhancer') ?>
</body>
</html>