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

$dashUrl = base_url('dashboard');
if ($navRole === 'admin') {
    $dashUrl = base_url('admin/dashboard');
} elseif ($navRole === 'petugas') {
    $dashUrl = base_url('petugas/dashboard');
}

$lightHeroPrefixes = [
    'jaminan-kesehatan',
    'program',
    'layanan/alamat-bpjs',
    'layanan/autodebit',
    'layanan/program-rehab',
    'layanan/program-pesiar',
    'informasi-publik',
    'tautan',
    'berita/jamkesnews',
    'berita/video-foto',
];
$isLightHero = false;
foreach ($lightHeroPrefixes as $prefix) {
    if ($currentPath === $prefix || str_starts_with($currentPath, $prefix . '/')) {
        $isLightHero = true;
        break;
    }
}
?>
<nav class="navbar navbar-expand-lg navbar-transparent sticky-top pt-3 pb-2 <?= $isLightHero ? 'light-hero-nav' : '' ?>" aria-label="Navigasi Utama Portal BPJS Kesehatan">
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
            <!-- Menu Navigasi Sejajar (100% Sesuai Portal Resmi bpjs-kesehatan.go.id) -->
            <ul class="navbar-nav align-items-lg-center mx-auto mb-2 mb-lg-0 fw-medium nav-aligned-list" style="font-size: 0.85rem;">
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('tentang-kami') ?>" data-lang-id="Tentang Kami" data-lang-en="About Us">Tentang Kami</a>
                </li>

                <!-- 1. Jaminan Kesehatan -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false" data-lang-id="Jaminan Kesehatan" data-lang-en="Health Security">Jaminan Kesehatan</a>
                    <ul class="dropdown-menu bpjs-dropdown-menu border-0 py-2 rounded-3">
                        <li><a class="dropdown-item py-2 <?= ($currentPath === 'jaminan-kesehatan/peserta' || $currentPath === 'program/jkn-kis') ? 'active' : '' ?>" href="<?= base_url('jaminan-kesehatan/peserta') ?>" data-lang-id="Peserta" data-lang-en="Participants">Peserta</a></li>
                        <li><a class="dropdown-item py-2 <?= ($currentPath === 'jaminan-kesehatan/manfaat' || $currentPath === 'program/manfaat') ? 'active' : '' ?>" href="<?= base_url('jaminan-kesehatan/manfaat') ?>" data-lang-id="Manfaat" data-lang-en="Benefits">Manfaat</a></li>
                        <li><a class="dropdown-item py-2 <?= ($currentPath === 'jaminan-kesehatan/iuran' || $currentPath === 'program/iuran') ? 'active' : '' ?>" href="<?= base_url('jaminan-kesehatan/iuran') ?>" data-lang-id="Iuran" data-lang-en="Contributions">Iuran</a></li>
                        <li><a class="dropdown-item py-2 <?= $currentPath === 'jaminan-kesehatan/prosedur-pendaftaran' ? 'active' : '' ?>" href="<?= base_url('jaminan-kesehatan/prosedur-pendaftaran') ?>" data-lang-id="Prosedur Pendaftaran" data-lang-en="Registration Procedure">Prosedur Pendaftaran</a></li>
                    </ul>
                </li>

                <!-- 2. Layanan -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false" data-lang-id="Layanan" data-lang-en="Services">Layanan</a>
                    <ul class="dropdown-menu bpjs-dropdown-menu border-0 py-2 rounded-3">
                        <li><a class="dropdown-item py-2 <?= $currentPath === 'layanan/alamat-bpjs' ? 'active' : '' ?>" href="<?= base_url('layanan/alamat-bpjs') ?>">Alamat BPJS Kesehatan</a></li>
                        <li><a class="dropdown-item py-2 <?= $currentPath === 'layanan/autodebit' ? 'active' : '' ?>" href="<?= base_url('layanan/autodebit') ?>">Layanan Autodebit</a></li>
                        <li><a class="dropdown-item py-2 <?= $currentPath === 'layanan/program-rehab' ? 'active' : '' ?>" href="<?= base_url('layanan/program-rehab') ?>">Program Rehab</a></li>
                        <li><a class="dropdown-item py-2 <?= $currentPath === 'layanan/program-pesiar' ? 'active' : '' ?>" href="<?= base_url('layanan/program-pesiar') ?>">Program Pesiar</a></li>
                    </ul>
                </li>

                <!-- 3. Informasi Publik -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false" data-lang-id="Informasi Publik" data-lang-en="Public Information">Informasi Publik</a>
                    <ul class="dropdown-menu bpjs-dropdown-menu border-0 py-2 rounded-3">
                        <li><a class="dropdown-item py-2 <?= $currentPath === 'informasi-publik/berkala' ? 'active' : '' ?>" href="<?= base_url('informasi-publik/berkala') ?>">Diumumkan Secara Berkala</a></li>
                        <li><a class="dropdown-item py-2 <?= $currentPath === 'informasi-publik/setiap-saat' ? 'active' : '' ?>" href="<?= base_url('informasi-publik/setiap-saat') ?>">Tersedia Setiap Saat</a></li>
                        <li><a class="dropdown-item py-2 <?= $currentPath === 'informasi-publik/serta-merta' ? 'active' : '' ?>" href="<?= base_url('informasi-publik/serta-merta') ?>">Diumumkan Serta Merta</a></li>
                        <li><a class="dropdown-item py-2 <?= $currentPath === 'informasi-publik/dikecualikan' ? 'active' : '' ?>" href="<?= base_url('informasi-publik/dikecualikan') ?>">Yang Dikecualikan</a></li>
                        <li><a class="dropdown-item py-2 <?= $currentPath === 'informasi-publik/good-governance' ? 'active' : '' ?>" href="<?= base_url('informasi-publik/good-governance') ?>">Good Governance</a></li>
                    </ul>
                </li>

                <!-- 4. Berita -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false" data-lang-id="Berita" data-lang-en="News">Berita</a>
                    <ul class="dropdown-menu bpjs-dropdown-menu border-0 py-2 rounded-3">
                        <li><a class="dropdown-item py-2 <?= ($currentPath === 'berita/jamkesnews' || $currentPath === 'berita') ? 'active' : '' ?>" href="<?= base_url('berita/jamkesnews') ?>">Jamkesnews</a></li>
                        <li><a class="dropdown-item py-2 <?= $currentPath === 'berita/video-foto' ? 'active' : '' ?>" href="<?= base_url('berita/video-foto') ?>">Video dan Foto</a></li>
                    </ul>
                </li>

                <!-- 5. Tautan -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false" data-lang-id="Tautan" data-lang-en="Links">Tautan</a>
                    <ul class="dropdown-menu bpjs-dropdown-menu border-0 py-2 rounded-3" style="min-width: 245px;">
                        <li><a class="dropdown-item py-2 <?= $currentPath === 'tautan/e-ppid' ? 'active' : '' ?>" href="<?= base_url('tautan/e-ppid') ?>">e-PPID</a></li>
                        <li><a class="dropdown-item py-2 <?= $currentPath === 'tautan/e-lhkpn' ? 'active' : '' ?>" href="<?= base_url('tautan/e-lhkpn') ?>">e-LHKPN</a></li>
                        <li><a class="dropdown-item py-2 <?= $currentPath === 'tautan/e-dabu' ? 'active' : '' ?>" href="<?= base_url('tautan/e-dabu') ?>">e-DABU</a></li>
                        <li><a class="dropdown-item py-2 <?= $currentPath === 'faskes' ? 'active' : '' ?>" href="<?= base_url('faskes') ?>">Layanan Fasilitas Kesehatan</a></li>
                        <li><a class="dropdown-item py-2 <?= $currentPath === 'tautan/pendaftaran-faskes' ? 'active' : '' ?>" href="<?= base_url('tautan/pendaftaran-faskes') ?>">Layanan Pendaftaran Faskes</a></li>
                        <li><a class="dropdown-item py-2 <?= $currentPath === 'tautan/monitor-faskes' ? 'active' : '' ?>" href="<?= base_url('tautan/monitor-faskes') ?>">Layanan Monitor Pendaftaran Faskes</a></li>
                        <li><a class="dropdown-item py-2 <?= $currentPath === 'tautan/manual-mobile-jkn' ? 'active' : '' ?>" href="<?= base_url('tautan/manual-mobile-jkn') ?>">User Manual Mobile JKN</a></li>
                        <li><a class="dropdown-item py-2 <?= $currentPath === 'tautan/skrining-kesehatan-mental' ? 'active' : '' ?>" href="<?= base_url('tautan/skrining-kesehatan-mental') ?>">Skrining Kesehatan Mental</a></li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('pengaduan') ?>" data-lang-id="Kontak" data-lang-en="Contact">Kontak</a>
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

                <!-- Ikon Profil -->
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

                    <div class="dropdown-menu dropdown-menu-end bpjs-profile-dropdown border-0 rounded-4 p-4 mt-2 bg-white" style="min-width: 280px;">
                        <div class="text-center mb-3">
                            <?php if ($navHasFoto): ?>
                                <img src="<?= esc($navFotoUrl) ?>" alt="Foto Profil" class="rounded-circle shadow-sm border border-2 border-primary border-opacity-25 mb-2" style="width: 68px; height: 68px; object-fit: cover;">
                            <?php else: ?>
                                <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center fw-bold mb-2" style="width: 68px; height: 68px; font-size: 1.75rem;">
                                    <?= esc($navUserInit) ?>
                                </div>
                            <?php endif; ?>
                            <h6 class="fw-bold text-dark mb-0"><?= esc($navNamaTampil) ?></h6>
                            <small class="text-muted"><?= esc((string) ($session->get('email') ?? '-')) ?></small>
                            <div class="mt-1">
                                <span class="badge bg-primary bg-opacity-10 text-primary text-uppercase"><?= esc($navRole ?: 'user') ?></span>
                            </div>
                        </div>
                        <hr class="dropdown-divider opacity-25 my-3">
                        <div class="d-grid gap-2">
                            <?php if ($navRole === 'user'): ?>
                                <a class="btn btn-primary btn-sm rounded-pill fw-semibold" href="<?= base_url('dashboard/profil') ?>">
                                    <i class="bi bi-person-circle me-1"></i> Profil Saya
                                </a>
                            <?php endif; ?>
                            <a class="btn btn-outline-primary btn-sm rounded-pill fw-semibold" href="<?= $dashUrl ?>">
                                <i class="bi bi-speedometer2 me-1"></i> Buka Dashboard
                            </a>
                            <a class="btn btn-outline-danger btn-sm rounded-pill fw-semibold" href="<?= base_url('logout') ?>">
                                <i class="bi bi-box-arrow-right me-1"></i> Keluar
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

/* Mode default (Hero Gelap) */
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

/* Mode Hero Terang */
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

/* Mode Scrolled */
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

/* Dropdown menu putih bersih */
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

.bpjs-profile-dropdown {
    box-shadow: 0 14px 32px rgba(15, 23, 42, 0.16) !important;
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