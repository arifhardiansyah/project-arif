<?php
$session       = session();
$isLoggedIn    = $session->get('isLoggedIn') === true && (int) $session->get('id') > 0;
$navRole       = strtolower(trim((string) ($session->get('role') ?? 'user')));
$navNamaRaw    = trim((string) ($session->get('nama_lengkap') ?? 'Pengguna'));
$navNamaTampil = $navNamaRaw !== '' ? $navNamaRaw : 'Pengguna';
$navFotoFile   = basename((string) ($session->get('foto_profil') ?? ''));
$navHasFoto    = $navFotoFile !== '' && is_file(FCPATH . 'uploads/profil/' . $navFotoFile);
$navFotoUrl    = $navHasFoto ? base_url('uploads/profil/' . $navFotoFile) : '';
$navUserInit   = strtoupper(mb_substr($navNamaTampil, 0, 1));
$currentPath   = trim((string) uri_string(), '/');
$curTab        = strtolower(trim((string) (service('request')->getGet('tab') ?? '')));

$dashUrl   = base_url('dashboard');
$profilUrl = base_url('dashboard/profil');
if ($navRole === 'admin') {
    $dashUrl   = base_url('admin/dashboard');
    $profilUrl = base_url('admin/profil');
} elseif ($navRole === 'petugas') {
    $dashUrl   = base_url('petugas/dashboard');
    $profilUrl = base_url('petugas/profil');
}

$isJaminanActive = str_starts_with($currentPath, 'jaminan-kesehatan') || str_starts_with($currentPath, 'program');
$isLayananActive = str_starts_with($currentPath, 'faskes') || str_starts_with($currentPath, 'pengaduan') || str_starts_with($currentPath, 'layanan');
$isInfoActive    = str_starts_with($currentPath, 'informasi') || $currentPath === 'kebijakan-privasi';
$isBeritaActive  = str_starts_with($currentPath, 'berita') || str_starts_with($currentPath, 'news-detail');
$isSolidHeader   = ($currentPath === 'dashboard/profil');
$isLightHero     = $isJaminanActive || $isSolidHeader;

$isPesertaPage  = ($currentPath === 'jaminan-kesehatan/peserta' || $currentPath === 'program/jkn-kis');
$isManfaatPage  = ($currentPath === 'jaminan-kesehatan/manfaat' || $currentPath === 'program/manfaat');
$isIuranPage    = ($currentPath === 'jaminan-kesehatan/iuran' || $currentPath === 'program/iuran');
$isProsedurPage = ($currentPath === 'jaminan-kesehatan/prosedur-pendaftaran');

$isProfilMenuActive = ($currentPath === 'dashboard/profil' && $curTab !== 'inbox')
    || $currentPath === 'admin/profil'
    || $currentPath === 'petugas/profil';
$isInboxMenuActive  = ($currentPath === 'dashboard/profil' && $curTab === 'inbox');
$isDashMenuActive   = in_array($currentPath, ['dashboard', 'admin/dashboard', 'petugas/dashboard'], true);
?>
<nav class="navbar navbar-expand-lg navbar-transparent sticky-top pt-3 pb-2 <?= $isLightHero ? 'light-hero-nav' : '' ?> <?= $isSolidHeader ? 'solid-top-nav' : '' ?>" aria-label="Navigasi Utama Portal BPJS Kesehatan">
    <div class="container-fluid px-4 pe-lg-5">

        <!-- Logo BPJS Kesehatan -->
        <a class="navbar-brand me-3 d-flex align-items-center text-decoration-none flex-shrink-0" href="<?= base_url('/') ?>">
            <div style="height: 45px; display: flex; align-items: center;">
                <img src="<?= base_url('assets/images/BPJSL.png') ?>" alt="Logo BPJS Kesehatan" style="height: 54px; width: auto; object-fit: contain;">
            </div>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Buka atau tutup menu navigasi">
            <span class="navbar-toggler-icon" aria-hidden="true"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <!-- Menu Navigasi Sejajar -->
            <ul class="navbar-nav align-items-lg-center mx-auto mb-2 mb-lg-0 fw-medium nav-aligned-list" style="font-size: 0.85rem;">
                <li class="nav-item">
                    <a class="nav-link <?= $currentPath === 'tentang-kami' ? 'active' : '' ?>" href="<?= base_url('tentang-kami') ?>" data-lang-id="Tentang Kami" data-lang-en="About Us">Tentang Kami</a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?= $isJaminanActive ? 'active' : '' ?>" href="#" role="button" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false" data-lang-id="Jaminan Kesehatan" data-lang-en="Health Security">Jaminan Kesehatan</a>
                    <ul class="dropdown-menu bpjs-dropdown-menu border-0 py-2 rounded-3">
                        <li><a class="dropdown-item py-2 <?= $isPesertaPage ? 'active' : '' ?>" href="<?= base_url('jaminan-kesehatan/peserta') ?>" data-lang-id="Peserta" data-lang-en="Participants">Peserta</a></li>
                        <li><a class="dropdown-item py-2 <?= $isManfaatPage ? 'active' : '' ?>" href="<?= base_url('jaminan-kesehatan/manfaat') ?>" data-lang-id="Manfaat" data-lang-en="Benefits">Manfaat</a></li>
                        <li><a class="dropdown-item py-2 <?= $isIuranPage ? 'active' : '' ?>" href="<?= base_url('jaminan-kesehatan/iuran') ?>" data-lang-id="Iuran" data-lang-en="Contributions">Iuran</a></li>
                        <li><a class="dropdown-item py-2 <?= $isProsedurPage ? 'active' : '' ?>" href="<?= base_url('jaminan-kesehatan/prosedur-pendaftaran') ?>" data-lang-id="Prosedur Pendaftaran" data-lang-en="Registration Procedure">Prosedur Pendaftaran</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?= $isLayananActive ? 'active' : '' ?>" href="#" role="button" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false" data-lang-id="Layanan" data-lang-en="Services">Layanan</a>
                    <ul class="dropdown-menu bpjs-dropdown-menu border-0 py-2 rounded-3">
                        <li><a class="dropdown-item py-2" href="<?= base_url('dashboard/pendaftaran-jkn') ?>" data-lang-id="Pendaftaran Peserta JKN" data-lang-en="JKN Participant Registration">Pendaftaran Peserta JKN</a></li>
                        <li><a class="dropdown-item py-2 <?= $currentPath === 'faskes' ? 'active' : '' ?>" href="<?= base_url('faskes') ?>" data-lang-id="Pencarian Faskes" data-lang-en="Facility Search">Pencarian Faskes</a></li>
                        <li><a class="dropdown-item py-2 <?= $currentPath === 'pengaduan' ? 'active' : '' ?>" href="<?= base_url('pengaduan') ?>" data-lang-id="Pengaduan Peserta" data-lang-en="Participant Complaints">Pengaduan Peserta</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?= $isInfoActive ? 'active' : '' ?>" href="#" role="button" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false" data-lang-id="Informasi Publik" data-lang-en="Public Information">Informasi Publik</a>
                    <ul class="dropdown-menu bpjs-dropdown-menu border-0 py-2 rounded-3">
                        <li><a class="dropdown-item py-2 <?= $currentPath === 'informasi/regulasi' ? 'active' : '' ?>" href="<?= base_url('informasi/regulasi') ?>" data-lang-id="Regulasi" data-lang-en="Regulations">Regulasi</a></li>
                        <li><a class="dropdown-item py-2 <?= $currentPath === 'informasi/faq' ? 'active' : '' ?>" href="<?= base_url('informasi/faq') ?>" data-lang-id="FAQ (Tanya Jawab)" data-lang-en="FAQ">FAQ (Tanya Jawab)</a></li>
                        <li><a class="dropdown-item py-2 <?= $currentPath === 'kebijakan-privasi' ? 'active' : '' ?>" href="<?= base_url('kebijakan-privasi') ?>" data-lang-id="Kebijakan Privasi" data-lang-en="Privacy Policy">Kebijakan Privasi</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?= $isBeritaActive ? 'active' : '' ?>" href="#" role="button" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false" data-lang-id="Berita" data-lang-en="News">Berita</a>
                    <ul class="dropdown-menu bpjs-dropdown-menu border-0 py-2 rounded-3">
                        <li><a class="dropdown-item py-2 <?= $currentPath === 'berita' ? 'active' : '' ?>" href="<?= base_url('berita') ?>" data-lang-id="Berita Terkini" data-lang-en="Latest News">Berita Terkini</a></li>
                        <li><a class="dropdown-item py-2 <?= $currentPath === 'berita/pengumuman' ? 'active' : '' ?>" href="<?= base_url('berita/pengumuman') ?>" data-lang-id="Pengumuman Resmi" data-lang-en="Official Announcements">Pengumuman Resmi</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false" data-lang-id="Tautan" data-lang-en="Links">Tautan</a>
                    <ul class="dropdown-menu bpjs-dropdown-menu border-0 py-2 rounded-3">
                        <li><a class="dropdown-item py-2" href="https://www.kemkes.go.id" target="_blank" rel="noopener noreferrer">Kemenkes RI</a></li>
                        <li><a class="dropdown-item py-2" href="https://www.bpjs-kesehatan.go.id" target="_blank" rel="noopener noreferrer">BPJS Kesehatan RI</a></li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= $currentPath === 'pengaduan' ? 'active' : '' ?>" href="<?= base_url('pengaduan') ?>" data-lang-id="Kontak" data-lang-en="Contact">Kontak</a>
                </li>
            </ul>

            <!-- Area Pencarian, Tombol Bahasa & Profil User -->
            <div class="d-flex align-items-center gap-2 ms-lg-2 flex-shrink-0">
                <form class="d-flex" role="search" action="<?= base_url('faskes') ?>" method="GET">
                    <input class="form-control rounded-pill bg-transparent px-3 search-input-custom" type="search" name="keyword" value="<?= esc((string) (service('request')->getGet('keyword') ?? '')) ?>" placeholder="Cari..." aria-label="Cari fasilitas kesehatan" style="width: 92px; font-size: 0.82rem; height: 32px;" data-lang-id-placeholder="Cari..." data-lang-en-placeholder="Search...">
                </form>

                <!-- Tombol Ganti Bahasa -->
                <div class="dropdown position-relative flex-shrink-0">
                    <a href="#" class="text-decoration-none d-flex align-items-center gap-1 nav-lang-link dropdown-toggle" id="langDropdown" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false" style="font-size: 0.85rem;">
                        <i class="bi bi-globe" style="font-size: 0.95rem;" aria-hidden="true"></i>
                        <span id="currentLang">ID</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end bpjs-dropdown-menu border-0 py-1" style="font-size: 0.85rem; min-width: 78px;">
                        <li><a class="dropdown-item py-1 fw-bold" href="#" onclick="switchLanguage('ID'); return false;">ID</a></li>
                        <li><a class="dropdown-item py-1" href="#" onclick="switchLanguage('EN'); return false;">EN</a></li>
                    </ul>
                </div>

                <!-- Ikon Profil (Minimalis seperti menu dashboard/profil) -->
                <?php if ($isLoggedIn): ?>
                <div class="dropdown position-relative flex-shrink-0">
                    <a href="#" class="d-flex align-items-center text-decoration-none" id="profileDropdown" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false">
                        <?php if ($navHasFoto): ?>
                            <img src="<?= esc($navFotoUrl) ?>" alt="Foto Profil" class="rounded-circle shadow-sm border border-2 border-white" style="width: 34px; height: 34px; object-fit: cover;">
                        <?php else: ?>
                            <div class="bg-white text-primary rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 34px; height: 34px; font-weight: 700; font-size: 0.95rem;">
                                <?= esc($navUserInit) ?>
                            </div>
                        <?php endif; ?>
                    </a>

                    <div class="dropdown-menu dropdown-menu-end bpjs-profile-dropdown mt-2">
                        <!-- Header Ringkas Pengguna -->
                        <div class="bpjs-pm-head">
                            <div class="bpjs-pm-avatar">
                                <?php if ($navHasFoto): ?>
                                    <img src="<?= esc($navFotoUrl) ?>" alt="Foto Profil">
                                <?php else: ?>
                                    <?= esc($navUserInit) ?>
                                <?php endif; ?>
                            </div>
                            <div class="overflow-hidden">
                                <h6 class="bpjs-pm-name text-truncate mb-0"><?= esc($navNamaTampil) ?></h6>
                                <div class="bpjs-pm-email text-truncate notranslate"><?= esc((string) ($session->get('email') ?? '-')) ?></div>
                            </div>
                        </div>

                        <hr class="bpjs-pm-divider">

                        <!-- Daftar Menu Minimalis -->
                        <div class="bpjs-pm-list">
                            <a class="bpjs-pm-item <?= $isProfilMenuActive ? 'active' : '' ?>" href="<?= $profilUrl ?>">
                                <span class="bpjs-pm-left">
                                    <i class="bi bi-person" aria-hidden="true"></i>
                                    <span data-lang-id="Profil Saya" data-lang-en="My Profile">Profil Saya</span>
                                </span>
                                <i class="bi bi-chevron-right bpjs-pm-chev" aria-hidden="true"></i>
                            </a>

                            <?php if ($navRole === 'user'): ?>
                                <a class="bpjs-pm-item <?= $isInboxMenuActive ? 'active' : '' ?>" href="<?= base_url('dashboard/profil?tab=inbox') ?>">
                                    <span class="bpjs-pm-left">
                                        <i class="bi bi-inbox" aria-hidden="true"></i>
                                        <span data-lang-id="Kotak Masuk" data-lang-en="Inbox">Kotak Masuk</span>
                                    </span>
                                    <i class="bi bi-chevron-right bpjs-pm-chev" aria-hidden="true"></i>
                                </a>
                            <?php endif; ?>

                            <a class="bpjs-pm-item <?= $isDashMenuActive ? 'active' : '' ?>" href="<?= $dashUrl ?>">
                                <span class="bpjs-pm-left">
                                    <i class="bi bi-speedometer2" aria-hidden="true"></i>
                                    <span data-lang-id="Buka Dashboard" data-lang-en="Open Dashboard">Buka Dashboard</span>
                                </span>
                                <i class="bi bi-chevron-right bpjs-pm-chev" aria-hidden="true"></i>
                            </a>

                            <hr class="bpjs-pm-divider my-1">

                            <a class="bpjs-pm-item bpjs-pm-logout" href="<?= base_url('logout') ?>">
                                <span class="bpjs-pm-left">
                                    <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                                    <span data-lang-id="Keluar" data-lang-en="Log Out">Keluar</span>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<style>
/* 1. Sejajarkan seluruh item navbar */
.nav-aligned-list .nav-item {
    position: relative;
    margin: 0;
}
.nav-aligned-list .nav-link {
    display: inline-flex;
    align-items: center;
    line-height: 1.35;
    padding: 0.45rem 0.65rem !important;
    background: transparent !important;
    border: none !important;
    box-shadow: none !important;
    white-space: nowrap;
    transition: color 0.18s ease, background-color 0.18s ease;
}
.nav-aligned-list .dropdown-toggle::after {
    margin-left: 0.4em;
    vertical-align: middle;
}

/* 2. Mode default (Hero Gelap, belum di-scroll) */
.navbar-transparent:not(.scrolled):not(.light-hero-nav) .nav-link,
.navbar-transparent:not(.scrolled):not(.light-hero-nav) .nav-lang-link,
.navbar-transparent:not(.scrolled):not(.light-hero-nav) .navbar-toggler {
    color: #ffffff;
    text-shadow: 0 1px 4px rgba(0, 0, 0, 0.35);
}
.navbar-transparent:not(.scrolled):not(.light-hero-nav) .search-input-custom {
    color: #ffffff;
    border-color: rgba(255, 255, 255, 0.65);
}
.navbar-transparent:not(.scrolled):not(.light-hero-nav) .search-input-custom::placeholder {
    color: rgba(255, 255, 255, 0.8);
}
.navbar-transparent:not(.scrolled):not(.light-hero-nav) .nav-aligned-list .nav-link:hover,
.navbar-transparent:not(.scrolled):not(.light-hero-nav) .nav-aligned-list .nav-link:focus-visible {
    color: #bae6fd !important;
    background: transparent !important;
    box-shadow: none !important;
}

/* 3. Mode Hero Terang & Halaman Profil (belum di-scroll) */
.navbar-transparent.solid-top-nav:not(.scrolled) {
    background: #ffffff !important;
    border-bottom: 1px solid #e2e8f0;
    box-shadow: 0 2px 12px rgba(15, 23, 42, 0.05);
}
.navbar-transparent.light-hero-nav:not(.scrolled) .nav-link,
.navbar-transparent.light-hero-nav:not(.scrolled) .nav-lang-link,
.navbar-transparent.light-hero-nav:not(.scrolled) .navbar-toggler {
    color: #1e293b !important;
    text-shadow: 0 1px 6px rgba(255, 255, 255, 0.85);
}
.navbar-transparent.light-hero-nav:not(.scrolled) .search-input-custom {
    color: #1e293b !important;
    border-color: rgba(30, 41, 59, 0.35) !important;
    background: rgba(255, 255, 255, 0.45) !important;
}
.navbar-transparent.light-hero-nav:not(.scrolled) .search-input-custom::placeholder {
    color: #475569 !important;
}
.navbar-transparent.light-hero-nav:not(.scrolled) .nav-aligned-list .nav-link:hover,
.navbar-transparent.light-hero-nav:not(.scrolled) .nav-aligned-list .nav-link:focus-visible {
    color: #16467e !important;
    text-shadow: none;
}

/* 4. Mode Scrolled (Putih Blur) */
.navbar-transparent.scrolled {
    background: rgba(255, 255, 255, 0.96) !important;
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    box-shadow: 0 4px 18px rgba(15, 23, 42, 0.08) !important;
}
.navbar-transparent.scrolled .nav-link,
.navbar-transparent.scrolled .nav-lang-link,
.navbar-transparent.scrolled .navbar-toggler {
    color: #1e293b !important;
    text-shadow: none !important;
}
.navbar-transparent.scrolled .search-input-custom {
    color: #1e293b !important;
    border-color: #cbd5e1 !important;
    background: #f8fafc !important;
}
.navbar-transparent.scrolled .search-input-custom::placeholder {
    color: #64748b !important;
}
.navbar-transparent.scrolled .nav-aligned-list .nav-link:hover,
.navbar-transparent.scrolled .nav-aligned-list .nav-link:focus-visible {
    color: #16467e !important;
    background: transparent !important;
    box-shadow: none !important;
}

/* 5. Dropdown menu bersih dengan sorotan biru tua halus */
ul.bpjs-dropdown-menu {
    background: #ffffff !important;
    border: 1px solid #e2e8f0 !important;
    border-radius: 12px !important;
    box-shadow: 0 12px 28px rgba(15, 23, 42, 0.12) !important;
    padding: 0.45rem 0 !important;
}

ul.bpjs-dropdown-menu .dropdown-item {
    color: #1e293b !important;
    background: transparent !important;
    font-size: 0.88rem;
    font-weight: 500;
    padding: 0.5rem 1rem !important;
    text-shadow: none !important;
    transition: background-color 0.16s ease, color 0.16s ease;
}

ul.bpjs-dropdown-menu .dropdown-item:hover,
ul.bpjs-dropdown-menu .dropdown-item:focus,
ul.bpjs-dropdown-menu .dropdown-item.active {
    background: #f1f5f9 !important;
    color: #16467e !important;
    font-weight: 600;
    box-shadow: none !important;
}

/* 6. Dropdown Profil Minimalis (Selaras dengan Kartu Menu dashboard/profil) */
.bpjs-profile-dropdown {
    min-width: 268px !important;
    padding: 14px !important;
    background: #ffffff !important;
    border: 1px solid #e5edf5 !important;
    border-radius: 16px !important;
    box-shadow: 0 12px 32px rgba(15, 23, 42, 0.12) !important;
}
.bpjs-pm-head {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 2px 4px 4px;
}
.bpjs-pm-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #e0ecff;
    color: #0252ad;
    font-weight: 700;
    font-size: 0.95rem;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    flex-shrink: 0;
}
.bpjs-pm-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.bpjs-pm-name {
    font-size: 0.9rem;
    font-weight: 700;
    color: #0f172a;
    line-height: 1.3;
}
.bpjs-pm-email {
    font-size: 0.76rem;
    color: #64748b;
    line-height: 1.3;
}
.bpjs-pm-divider {
    border: 0;
    border-top: 1px solid #eef2f6;
    margin: 10px 0;
    opacity: 1;
}
.bpjs-pm-list {
    display: flex;
    flex-direction: column;
    gap: 4px;
}
.bpjs-pm-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    width: 100%;
    padding: 10px 12px;
    border-radius: 10px;
    color: #334155 !important;
    font-size: 0.88rem;
    font-weight: 500;
    text-decoration: none;
    transition: background-color 0.15s ease, color 0.15s ease;
}
.bpjs-pm-item:hover {
    background: #f4f7fb;
    color: #0f172a !important;
}
.bpjs-pm-item.active {
    background: #f1f5f9;
    color: #0f172a !important;
    font-weight: 600;
}
.bpjs-pm-left {
    display: inline-flex;
    align-items: center;
    gap: 11px;
}
.bpjs-pm-left i {
    font-size: 1.02rem;
    color: #64748b;
    width: 18px;
    text-align: center;
}
.bpjs-pm-item.active .bpjs-pm-left i,
.bpjs-pm-item:hover .bpjs-pm-left i {
    color: #0252ad;
}
.bpjs-pm-chev {
    font-size: 0.76rem;
    color: #94a3b8;
}
.bpjs-pm-logout:hover {
    background: #fef2f2;
    color: #dc2626 !important;
}
.bpjs-pm-logout:hover .bpjs-pm-left i {
    color: #dc2626;
}

@media (min-width: 992px) {
    .navbar .dropdown > .bpjs-dropdown-menu,
    .navbar .dropdown > .bpjs-profile-dropdown {
        position: absolute !important;
        top: 100% !important;
        bottom: auto !important;
        margin-top: 4px !important;
        transform: none !important;
    }
    .navbar .dropdown > .bpjs-dropdown-menu::before,
    .navbar .dropdown > .bpjs-profile-dropdown::before {
        content: "";
        position: absolute;
        top: -8px;
        left: 0;
        right: 0;
        height: 8px;
    }
    .navbar .nav-aligned-list .dropdown:hover > .bpjs-dropdown-menu {
        display: block;
    }
}
</style>

<script>
function switchLanguage(lang) {
    const langEl = document.getElementById('currentLang');
    if (langEl) {
        langEl.innerText = lang;
    }

    const elements = document.querySelectorAll('[data-lang-id]');
    elements.forEach(el => {
        if (lang === 'EN') {
            el.innerHTML = el.getAttribute('data-lang-en');
        } else {
            el.innerHTML = el.getAttribute('data-lang-id');
        }
    });

    const searchInputs = document.querySelectorAll('[data-lang-id-placeholder]');
    searchInputs.forEach(input => {
        if (lang === 'EN') {
            input.setAttribute('placeholder', input.getAttribute('data-lang-en-placeholder'));
        } else {
            input.setAttribute('placeholder', input.getAttribute('data-lang-id-placeholder'));
        }
    });
}
</script>