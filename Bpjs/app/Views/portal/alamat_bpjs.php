<?php
$bannerUrl = (string) ($banner_url ?? base_url('assets/images/banner-peserta.png'));
$activeTab = (string) ($active_tab ?? 'kantor-pusat');
$regions   = isset($regions) && is_array($regions) ? $regions : [];
?>
<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<style>
    /* Navbar transparan di atas banner terang, font gelap, putih blur saat di-scroll */
    .navbar-transparent {
        position: fixed !important;
        top: 0;
        left: 0;
        right: 0;
        width: 100%;
        z-index: 1030;
        background: transparent !important;
        box-shadow: none !important;
        transition: background-color 0.25s ease, box-shadow 0.25s ease, backdrop-filter 0.25s ease;
    }
    .navbar-transparent.scrolled {
        background: rgba(255, 255, 255, 0.96) !important;
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        box-shadow: 0 4px 18px rgba(15, 23, 42, 0.08) !important;
    }
    .navbar-transparent .nav-link,
    .navbar-transparent .nav-lang-link,
    .navbar-transparent .navbar-toggler {
        color: #1e293b !important;
        text-shadow: 0 1px 6px rgba(255, 255, 255, 0.85);
    }
    .navbar-transparent.scrolled .nav-link,
    .navbar-transparent.scrolled .nav-lang-link {
        text-shadow: none;
    }
    .navbar-transparent .nav-link:not(:hover):not(:focus-visible),
    .navbar-transparent .nav-link.show:not(:hover):not(:focus-visible),
    .navbar-transparent .nav-link.active:not(:hover):not(:focus-visible) {
        color: #1e293b !important;
        background: transparent !important;
    }
    .navbar-transparent .nav-link:hover,
    .navbar-transparent .nav-link:focus-visible {
        color: #16467e !important;
        background: transparent !important;
    }
    .navbar-transparent .search-input-custom {
        color: #1e293b !important;
        border-color: rgba(30, 41, 59, 0.35) !important;
        background: rgba(255, 255, 255, 0.45) !important;
    }
    .navbar-transparent .search-input-custom::placeholder {
        color: #475569 !important;
    }
    .navbar-transparent ul.bpjs-dropdown-menu {
        background: rgba(255, 255, 255, 0.96) !important;
        backdrop-filter: blur(10px);
        border: 1px solid #e2e8f0 !important;
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.1) !important;
        padding: 0.45rem 0 !important;
    }
    .navbar-transparent ul.bpjs-dropdown-menu .dropdown-item {
        color: #1e293b !important;
        background: transparent !important;
        text-shadow: none !important;
    }
    .navbar-transparent ul.bpjs-dropdown-menu .dropdown-item:hover,
    .navbar-transparent ul.bpjs-dropdown-menu .dropdown-item:focus-visible {
        background: #f1f5f9 !important;
        color: #16467e !important;
    }
    .navbar-transparent .dropdown-menu a.text-danger,
    .navbar-transparent .dropdown-menu a[href$="/logout"] {
        color: #dc2626 !important;
    }

    /* Hero Banner Alamat BPJS Kesehatan */
    .jk-hero {
        position: relative;
        min-height: 360px;
        padding-top: 84px;
        background-color: #ffffff;
        overflow: hidden;
        border-bottom: 1px solid #eef2f7;
        display: flex;
        align-items: center;
    }
    .jk-hero-bg {
        position: absolute;
        inset: 0;
        background-position: right center;
        background-size: cover;
        background-repeat: no-repeat;
        z-index: 1;
    }
    .jk-hero-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(90deg,
            #ffffff 0%,
            #ffffff 24%,
            rgba(255, 255, 255, 0.86) 38%,
            rgba(255, 255, 255, 0.18) 56%,
            rgba(255, 255, 255, 0) 74%
        );
        z-index: 2;
    }
    .jk-hero-content {
        position: relative;
        z-index: 3;
        padding: 44px 0;
    }
    .jk-hero-title {
        color: #16467e;
        font-size: 2.25rem;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin-bottom: 8px;
    }
    .jk-breadcrumb {
        font-size: 0.86rem;
        color: #475569;
        margin-bottom: 0;
    }
    .jk-breadcrumb a {
        color: #16467e;
        text-decoration: none;
        font-weight: 600;
    }
    .jk-breadcrumb a:hover {
        text-decoration: underline;
    }

    /* Area Utama 2 Kolom ala bpjs-kesehatan.go.id */
    .bpjs-addr-section {
        background-color: #f8f9fb;
        padding: 36px 0 76px;
        min-height: 62vh;
    }
    .bpjs-addr-container {
        max-width: 1120px;
    }

    /* Sidebar Tab Vertikal Kiri */
    .bpjs-addr-sidebar {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .bpjs-addr-nav-btn {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        text-align: left;
        background: #ffffff;
        border: 1px solid #e8ecf2;
        border-radius: 6px;
        padding: 13px 16px;
        font-size: 0.78rem;
        font-weight: 600;
        letter-spacing: 0.02em;
        text-transform: uppercase;
        color: #4b5563;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.02);
        transition: background-color 0.16s ease, border-color 0.16s ease, color 0.16s ease;
        cursor: pointer;
    }
    .bpjs-addr-nav-btn i {
        font-size: 0.78rem;
        color: #6b7280;
        flex-shrink: 0;
        transition: transform 0.16s ease, color 0.16s ease;
    }
    .bpjs-addr-nav-btn:hover {
        background: #f4f7fc;
        border-color: #cbd8ec;
        color: #16467e;
    }
    .bpjs-addr-nav-btn:hover i {
        color: #16467e;
    }
    .bpjs-addr-nav-btn.active {
        background: #e9f0fa;
        border-color: #6c96c9;
        color: #16467e;
        font-weight: 700;
    }
    .bpjs-addr-nav-btn.active i {
        color: #16467e;
    }

    /* Panel Kanan Putih Bersih */
    .bpjs-addr-card {
        background: #ffffff;
        border: 1px solid #e8ecf2;
        border-radius: 8px;
        padding: 24px 28px;
        box-shadow: 0 1px 4px rgba(15, 23, 42, 0.03);
    }
    .bpjs-addr-card-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding-bottom: 16px;
        border-bottom: 1px solid #eef2f6;
        margin-bottom: 4px;
    }
    .bpjs-addr-heading {
        font-size: 1.08rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.01em;
        color: #0f172a;
        margin: 0;
    }
    .bpjs-addr-sub {
        font-size: 0.82rem;
        color: #64748b;
        margin-top: 3px;
    }
    .bpjs-addr-filter {
        width: 230px;
        max-width: 100%;
        font-size: 0.82rem;
        border-radius: 999px;
        border: 1px solid #dbe2ec;
        padding: 6px 14px;
        color: #1e293b;
        background: #f8fafc;
    }
    .bpjs-addr-filter:focus {
        outline: none;
        border-color: #16467e;
        background: #ffffff;
    }

    /* Daftar Alamat per Kantor di Dalam Kartu Kanan */
    .bpjs-addr-item {
        padding: 16px 0;
        border-bottom: 1px solid #eef2f6;
    }
    .bpjs-addr-item:last-child {
        border-bottom: none;
        padding-bottom: 4px;
    }
    .bpjs-addr-item-title {
        font-size: 0.92rem;
        font-weight: 700;
        text-transform: uppercase;
        color: #1e293b;
        margin-bottom: 6px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
    }
    .bpjs-addr-line {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        font-size: 0.86rem;
        color: #475569;
        line-height: 1.55;
        margin-bottom: 4px;
    }
    .bpjs-addr-line i {
        color: #64748b;
        font-size: 0.85rem;
        margin-top: 3px;
        flex-shrink: 0;
    }
    .bpjs-addr-meta-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 14px;
        margin-top: 8px;
        padding-left: 22px;
        font-size: 0.8rem;
    }
    .bpjs-addr-meta-link {
        color: #16467e;
        text-decoration: none;
        font-weight: 600;
        background: transparent;
        border: none;
        padding: 0;
        cursor: pointer;
    }
    .bpjs-addr-meta-link:hover {
        text-decoration: underline;
    }
    .bpjs-badge-soft {
        font-size: 0.68rem;
        font-weight: 600;
        text-transform: none;
        background: #e8f5ee;
        color: #0f7648;
        padding: 2px 8px;
        border-radius: 999px;
    }

    @media (max-width: 991.98px) {
        .bpjs-addr-sidebar {
            flex-direction: row;
            overflow-x: auto;
            padding-bottom: 6px;
            -webkit-overflow-scrolling: touch;
        }
        .bpjs-addr-nav-btn {
            width: auto;
            white-space: nowrap;
            padding: 10px 14px;
        }
        .bpjs-addr-card {
            padding: 20px;
        }
    }
    @media (max-width: 767.98px) {
        .jk-hero {
            min-height: 280px;
            padding-top: 76px;
        }
        .jk-hero-overlay {
            background: rgba(255, 255, 255, 0.88);
        }
    }
</style>

<!-- 1. Hero Banner -->
<section class="jk-hero" aria-label="Header Alamat BPJS Kesehatan">
    <div class="jk-hero-bg" style="background-image: url('<?= esc($bannerUrl) ?>');"></div>
    <div class="jk-hero-overlay"></div>
    <div class="container jk-hero-content">
        <h1 class="jk-hero-title">Alamat BPJS Kesehatan</h1>
        <nav aria-label="Breadcrumb">
            <p class="jk-breadcrumb">
                <a href="<?= base_url('/') ?>">Beranda</a>
                <span class="mx-1" aria-hidden="true">/</span>
                <span>Layanan</span>
                <span class="mx-1" aria-hidden="true">/</span>
                <span class="fw-semibold text-dark">Alamat BPJS Kesehatan</span>
            </p>
        </nav>
    </div>
</section>

<!-- 2. Layout 2 Kolom Vertikal ala Portal Resmi BPJS Kesehatan -->
<section class="bpjs-addr-section">
    <div class="container bpjs-addr-container">
        <div class="row g-4 align-items-start">

            <!-- Kolom Kiri: Daftar Vertikal Kantor Pusat & Kedeputian Wilayah I - XII -->
            <div class="col-lg-3">
                <div class="bpjs-addr-sidebar" role="tablist" aria-orientation="vertical" aria-label="Daftar Kedeputian Wilayah BPJS Kesehatan">
                    <?php foreach ($regions as $reg): ?>
                        <?php $slug = (string) $reg['slug']; ?>
                        <button type="button"
                                class="bpjs-addr-nav-btn <?= $activeTab === $slug ? 'active' : '' ?>"
                                id="tab-<?= esc($slug) ?>"
                                data-bs-toggle="tab"
                                data-bs-target="#pane-<?= esc($slug) ?>"
                                data-tab-slug="<?= esc($slug) ?>"
                                role="tab"
                                aria-controls="pane-<?= esc($slug) ?>"
                                aria-selected="<?= $activeTab === $slug ? 'true' : 'false' ?>">
                            <span><?= esc((string) $reg['tab_label']) ?></span>
                            <i class="bi bi-chevron-right" aria-hidden="true"></i>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Kolom Kanan: Kartu Putih Detail Alamat Wilayah Aktif -->
            <div class="col-lg-9">
                <div class="tab-content" id="alamatTabContent">
                    <?php foreach ($regions as $reg): ?>
                        <?php
                        $slug       = (string) $reg['slug'];
                        $offices    = isset($reg['offices']) && is_array($reg['offices']) ? $reg['offices'] : [];
                        $isPusat    = ($slug === 'kantor-pusat');
                        $headMapUrl = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode('BPJS Kesehatan ' . ($reg['title'] ?? '') . ' ' . ($reg['head_address'] ?? ''));
                        ?>
                        <div class="tab-pane fade <?= $activeTab === $slug ? 'show active' : '' ?>"
                             id="pane-<?= esc($slug) ?>"
                             role="tabpanel"
                             aria-labelledby="tab-<?= esc($slug) ?>">

                            <div class="bpjs-addr-card">
                                <!-- Header Kartu Kanan -->
                                <div class="bpjs-addr-card-head">
                                    <div>
                                        <h2 class="bpjs-addr-heading"><?= esc((string) $reg['tab_label']) ?></h2>
                                        <?php if (!$isPusat): ?>
                                            <div class="bpjs-addr-sub"><?= esc((string) $reg['coverage']) ?></div>
                                        <?php endif; ?>
                                    </div>
                                    <?php if (count($offices) > 1): ?>
                                        <input type="search"
                                               class="bpjs-addr-filter"
                                               placeholder="Cari cabang di wilayah ini..."
                                               aria-label="Cari cabang di <?= esc((string) $reg['tab_label']) ?>">
                                    <?php endif; ?>
                                </div>

                                <!-- Jika bukan Kantor Pusat, tampilkan dulu alamat Kantor Kedeputian Wilayahnya -->
                                <?php if (!$isPusat): ?>
                                    <div class="bpjs-addr-item bpjs-filter-row"
                                         data-search="<?= esc(strtolower(($reg['title'] ?? '') . ' ' . ($reg['head_address'] ?? '') . ' ' . ($reg['coverage'] ?? ''))) ?>">
                                        <div class="bpjs-addr-item-title">
                                            <span><?= esc((string) $reg['title']) ?></span>
                                        </div>
                                        <div class="bpjs-addr-line">
                                            <i class="bi bi-geo-alt-fill" aria-hidden="true"></i>
                                            <span><?= esc((string) $reg['head_address']) ?></span>
                                        </div>
                                        <div class="bpjs-addr-meta-row">
                                            <span class="text-muted"><i class="bi bi-telephone me-1" aria-hidden="true"></i><?= esc((string) $reg['head_phone']) ?></span>
                                            <a href="<?= esc($headMapUrl) ?>" target="_blank" rel="noopener noreferrer" class="bpjs-addr-meta-link">
                                                <i class="bi bi-map me-1" aria-hidden="true"></i>Lihat Peta
                                            </a>
                                            <button type="button" class="bpjs-addr-meta-link copy-addr-btn" data-copy="<?= esc((string) $reg['head_address']) ?>">
                                                <i class="bi bi-clipboard me-1" aria-hidden="true"></i>Salin Alamat
                                            </button>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <!-- Daftar Kantor Cabang di Wilayah Ini -->
                                <?php foreach ($offices as $of): ?>
                                    <?php
                                    $namaKantor = (string) ($of['nama'] ?? '-');
                                    $alamat     = (string) ($of['alamat'] ?? '-');
                                    $telepon    = (string) ($of['telepon'] ?? 'Care Center 165');
                                    $provinsi   = (string) ($of['provinsi'] ?? '');
                                    $mapUrl     = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode('BPJS Kesehatan ' . $namaKantor . ' ' . $alamat);
                                    ?>
                                    <div class="bpjs-addr-item bpjs-filter-row"
                                         data-search="<?= esc(strtolower($namaKantor . ' ' . $alamat . ' ' . $provinsi . ' ' . ($of['kode'] ?? ''))) ?>">
                                        <?php if (!$isPusat): ?>
                                            <div class="bpjs-addr-item-title">
                                                <span><?= esc($namaKantor) ?></span>
                                                <?php if (!empty($of['from_db'])): ?>
                                                    <span class="bpjs-badge-soft">Terdaftar di Sistem</span>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>

                                        <div class="bpjs-addr-line">
                                            <i class="bi bi-geo-alt-fill" aria-hidden="true"></i>
                                            <span><?= esc($alamat) ?></span>
                                        </div>

                                        <div class="bpjs-addr-meta-row">
                                            <span class="text-muted"><i class="bi bi-telephone me-1" aria-hidden="true"></i><?= esc($telepon) ?></span>
                                            <a href="<?= esc($mapUrl) ?>" target="_blank" rel="noopener noreferrer" class="bpjs-addr-meta-link">
                                                <i class="bi bi-map me-1" aria-hidden="true"></i>Lihat Peta
                                            </a>
                                            <button type="button" class="bpjs-addr-meta-link copy-addr-btn" data-copy="<?= esc($alamat) ?>">
                                                <i class="bi bi-clipboard me-1" aria-hidden="true"></i>Salin Alamat
                                            </button>
                                        </div>
                                    </div>
                                <?php endforeach; ?>

                                <div class="bpjs-addr-empty text-center text-muted small py-4 d-none">
                                    Kantor cabang yang dicari tidak ditemukan pada wilayah ini.
                                </div>
                            </div>

                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('extra-js') ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Update query ?tab=... otomatis saat memilih tab vertikal di kiri
    document.querySelectorAll('.bpjs-addr-nav-btn[data-tab-slug]').forEach(function (btn) {
        btn.addEventListener('shown.bs.tab', function () {
            const slug = btn.getAttribute('data-tab-slug');
            if (!slug || !window.history || !window.history.replaceState) return;
            const url = new URL(window.location.href);
            url.searchParams.set('tab', slug);
            window.history.replaceState({}, '', url.toString());
        });
    });

    // 2. Filter cabang per wilayah pada kolom kanan
    document.querySelectorAll('.bpjs-addr-filter').forEach(function (input) {
        input.addEventListener('input', function () {
            const card  = this.closest('.bpjs-addr-card');
            if (!card) return;
            const q     = this.value.trim().toLowerCase();
            const rows  = card.querySelectorAll('.bpjs-filter-row');
            const empty = card.querySelector('.bpjs-addr-empty');
            let visible = 0;

            rows.forEach(function (row) {
                const hay = row.getAttribute('data-search') || '';
                const ok  = (q === '' || hay.includes(q));
                row.style.display = ok ? '' : 'none';
                if (ok) visible++;
            });

            if (empty) {
                empty.classList.toggle('d-none', visible > 0);
            }
        });
    });

    // 3. Tombol salin alamat
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.copy-addr-btn');
        if (!btn) return;
        const text = btn.getAttribute('data-copy') || '';
        if (!text || !navigator.clipboard) return;
        navigator.clipboard.writeText(text).then(function () {
            const oldHtml = btn.innerHTML;
            btn.innerHTML = '<i class="bi bi-check2 me-1" aria-hidden="true"></i>Tersalin';
            setTimeout(function () {
                btn.innerHTML = oldHtml;
            }, 1500);
        });
    });
});
</script>
<?= $this->endSection() ?>