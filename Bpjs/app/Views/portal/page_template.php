<?php
$heroTitle  = (string) ($hero_title ?? 'Informasi Portal');
$groupLabel = (string) ($group_label ?? 'Portal');
$bannerUrl  = (string) ($banner_url ?? base_url('assets/images/banner-peserta.png'));
$activeTab  = (string) ($active_tab ?? '');
$tabs       = isset($tabs) && is_array($tabs) ? $tabs : [];
$extraType  = $extra_type ?? null;
$extraData  = isset($extra_data) && is_array($extra_data) ? $extra_data : [];
?>
<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<style>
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
        background: rgba(255, 255, 255, 0.95) !important;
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

    .jk-hero {
        position: relative;
        min-height: 410px;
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
        padding: 56px 0;
    }
    .jk-hero-title {
        color: #16467e;
        font-size: 2.3rem;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin-bottom: 8px;
    }
    .jk-breadcrumb {
        font-size: 0.88rem;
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

    .jk-section {
        background-color: #f8fafd;
        padding: 46px 0 76px;
        min-height: 58vh;
    }
    .jk-tabs-shell {
        display: inline-flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 8px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 999px;
        padding: 6px;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
    }
    .jk-tab-btn {
        border: none;
        border-radius: 999px;
        padding: 10px 22px;
        font-size: 0.9rem;
        font-weight: 500;
        color: #475569;
        background: #e9edf5;
        transition: all 0.2s ease;
        cursor: pointer;
    }
    .jk-tab-btn:hover {
        background: #dde4f0;
        color: #16467e;
    }
    .jk-tab-btn.active {
        background: #16467e;
        color: #ffffff;
        font-weight: 700;
        box-shadow: 0 4px 12px rgba(22, 70, 126, 0.22);
    }

    .jk-accordion .accordion-item {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px !important;
        margin-bottom: 12px;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.02);
    }
    .jk-accordion .accordion-button {
        background: #ffffff;
        color: #1e293b;
        font-weight: 700;
        font-size: 1.05rem;
        padding: 18px 24px;
        box-shadow: none !important;
    }
    .jk-accordion .accordion-button:not(.collapsed) {
        color: #0f172a;
        background: #ffffff;
        border-bottom: 1px solid #eef2f7;
    }
    .jk-accordion .accordion-body {
        padding: 20px 24px 24px;
        color: #334155;
        font-size: 0.94rem;
        line-height: 1.75;
    }
    .jk-card-clean {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .jk-card-clean:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px rgba(15, 23, 42, 0.08);
    }

    @media (max-width: 767.98px) {
        .jk-hero {
            min-height: 300px;
            padding-top: 76px;
        }
        .jk-hero-overlay {
            background: rgba(255, 255, 255, 0.88);
        }
        .jk-tabs-shell {
            border-radius: 18px;
            width: 100%;
        }
        .jk-tab-btn {
            flex: 1 1 auto;
            text-align: center;
            padding: 9px 14px;
            font-size: 0.84rem;
        }
    }
</style>

<!-- 1. Hero Banner -->
<section class="jk-hero" aria-label="Header <?= esc($heroTitle) ?>">
    <div class="jk-hero-bg" style="background-image: url('<?= esc($bannerUrl) ?>');"></div>
    <div class="jk-hero-overlay"></div>
    <div class="container jk-hero-content">
        <h1 class="jk-hero-title"><?= esc($heroTitle) ?></h1>
        <nav aria-label="Breadcrumb">
            <p class="jk-breadcrumb">
                <a href="<?= base_url('/') ?>">Beranda</a>
                <span class="mx-1" aria-hidden="true">/</span>
                <span><?= esc($groupLabel) ?></span>
                <span class="mx-1" aria-hidden="true">/</span>
                <span class="fw-semibold text-dark"><?= esc($heroTitle) ?></span>
            </p>
        </nav>
    </div>
</section>

<!-- 2. Konten Tab, Accordion & Modul Dinamis -->
<section class="jk-section">
    <div class="container">
        <?php if (count($tabs) > 1): ?>
            <div class="text-center mb-4 pb-2">
                <div class="jk-tabs-shell" role="tablist" aria-label="Kategori <?= esc($heroTitle) ?>">
                    <?php foreach ($tabs as $t): ?>
                        <?php $slug = (string) $t['slug']; ?>
                        <button type="button"
                                class="jk-tab-btn <?= $activeTab === $slug ? 'active' : '' ?>"
                                id="tab-<?= esc($slug) ?>"
                                data-bs-toggle="tab"
                                data-bs-target="#pane-<?= esc($slug) ?>"
                                data-tab-slug="<?= esc($slug) ?>"
                                role="tab"
                                aria-controls="pane-<?= esc($slug) ?>"
                                aria-selected="<?= $activeTab === $slug ? 'true' : 'false' ?>">
                            <?= esc((string) $t['label']) ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <div class="tab-content" id="portalPageTabContent">
            <?php foreach ($tabs as $tIdx => $t): ?>
                <?php
                $slug  = (string) $t['slug'];
                $items = isset($t['items']) && is_array($t['items']) ? $t['items'] : [];
                $accId = 'acc_' . preg_replace('/[^a-zA-Z0-9_]/', '_', $slug);
                ?>
                <div class="tab-pane fade <?= $activeTab === $slug ? 'show active' : '' ?>" id="pane-<?= esc($slug) ?>" role="tabpanel">
                    <div class="accordion jk-accordion" id="<?= esc($accId) ?>">
                        <?php foreach ($items as $iIdx => $item): ?>
                            <?php $colId = $accId . '_' . $iIdx; ?>
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="head_<?= esc($colId) ?>">
                                    <button class="accordion-button <?= $iIdx > 0 ? 'collapsed' : '' ?>" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#<?= esc($colId) ?>"
                                            aria-expanded="<?= $iIdx === 0 ? 'true' : 'false' ?>" aria-controls="<?= esc($colId) ?>">
                                        <?= esc((string) $item['title']) ?>
                                    </button>
                                </h2>
                                <div id="<?= esc($colId) ?>" class="accordion-collapse collapse <?= $iIdx === 0 ? 'show' : '' ?>"
                                     aria-labelledby="head_<?= esc($colId) ?>" data-bs-parent="#<?= esc($accId) ?>">
                                    <div class="accordion-body">
                                        <?= $item['body'] ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- MODUL DINAMIS 1: DIREKTORI KANTOR CABANG (Alamat BPJS Kesehatan) -->
        <?php if ($extraType === 'cabang_directory'): ?>
            <?php $cabangList = $extraData['cabang'] ?? []; ?>
            <div class="mt-4 bg-white border rounded-4 p-4">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                    <div>
                        <h2 class="h5 fw-bold mb-0" style="color:#16467e;">Direktori Kantor Cabang BPJS Kesehatan</h2>
                        <small class="text-muted">Menampilkan <?= count($cabangList) ?> kantor cabang aktif dari database sistem.</small>
                    </div>
                    <input type="search" id="cabangFilterInput" class="form-control form-control-sm rounded-pill px-3" style="max-width: 280px;" placeholder="Cari kota, cabang, atau provinsi...">
                </div>
                <div class="row g-3" id="cabangCardsWrap">
                    <?php foreach ($cabangList as $cb): ?>
                        <div class="col-md-6 col-lg-4 cabang-item" data-search="<?= esc(strtolower(($cb['nama_cabang'] ?? '') . ' ' . ($cb['kanwil'] ?? '') . ' ' . ($cb['provinsi_cakupan'] ?? '') . ' ' . ($cb['alamat'] ?? ''))) ?>">
                            <div class="jk-card-clean p-3 h-100">
                                <span class="badge bg-primary bg-opacity-10 text-primary mb-2"><?= esc((string) ($cb['kode_cabang'] ?? '-')) ?></span>
                                <h3 class="h6 fw-bold text-dark mb-1"><?= esc((string) ($cb['nama_cabang'] ?? '-')) ?></h3>
                                <div class="small text-muted mb-2"><?= esc((string) ($cb['kanwil'] ?? '-')) ?></div>
                                <div class="small text-secondary"><i class="bi bi-geo-alt me-1 text-primary"></i><?= esc((string) ($cb['alamat'] ?? $cb['provinsi_cakupan'] ?? '-')) ?></div>
                                <?php if (!empty($cb['telepon'])): ?>
                                    <div class="small text-secondary mt-1"><i class="bi bi-telephone me-1 text-primary"></i><?= esc((string) $cb['telepon']) ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- MODUL DINAMIS 2: GRID BERITA JAMKESNEWS -->
        <?php if ($extraType === 'jamkesnews_grid'): ?>
            <?php
            $beritaList  = $extraData['berita'] ?? [];
            $fallbackImg = ['assets/images/berita1.jpeg', 'assets/images/berita2.png', 'assets/images/berita3.jpg'];
            ?>
            <div class="row g-4 mt-2">
                <?php if (empty($beritaList)): ?>
                    <div class="col-12">
                        <div class="bg-white border rounded-4 p-5 text-center text-muted">Belum ada artikel berita yang diterbitkan.</div>
                    </div>
                <?php else: ?>
                    <?php foreach ($beritaList as $idx => $b): ?>
                        <?php
                        $gbrFile = basename((string) ($b['gambar'] ?? ''));
                        $hasGbr  = $gbrFile !== '' && is_file(FCPATH . 'uploads/berita/' . $gbrFile);
                        $gbrUrl  = $hasGbr ? base_url('uploads/berita/' . $gbrFile) : base_url($fallbackImg[$idx % 3]);
                        ?>
                        <div class="col-md-4">
                            <div class="jk-card-clean overflow-hidden h-100 d-flex flex-column position-relative">
                                <img src="<?= esc($gbrUrl) ?>" alt="<?= esc((string) $b['judul']) ?>" style="height: 195px; width: 100%; object-fit: cover;">
                                <div class="p-4 d-flex flex-column flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill"><?= esc((string) ($b['kategori'] ?? 'Jamkesnews')) ?></span>
                                        <small class="text-muted"><?= !empty($b['created_at']) ? date('d M Y', strtotime((string) $b['created_at'])) : '' ?></small>
                                    </div>
                                    <h3 class="h6 fw-bold text-dark mb-2">
                                        <a href="<?= base_url('news-detail/' . (int) $b['id']) ?>" class="text-decoration-none text-dark stretched-link">
                                            <?= esc((string) $b['judul']) ?>
                                        </a>
                                    </h3>
                                    <p class="small text-secondary mb-0 mt-auto"><?= esc(mb_strimwidth(strip_tags((string) ($b['konten'] ?? '')), 0, 115, '...')) ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <!-- MODUL DINAMIS 3: GALERI FOTO & VIDEO -->
        <?php if ($extraType === 'media_gallery'): ?>
            <?php
            $mediaList   = $extraData['berita'] ?? [];
            $fallbackImg = ['assets/images/berita1.jpeg', 'assets/images/berita2.png', 'assets/images/berita3.jpg'];
            ?>
            <div class="row g-4 mt-2">
                <?php if (!empty($mediaList)): ?>
                    <?php foreach ($mediaList as $idx => $m): ?>
                        <?php
                        $gbrFile = basename((string) ($m['gambar'] ?? ''));
                        $hasGbr  = $gbrFile !== '' && is_file(FCPATH . 'uploads/berita/' . $gbrFile);
                        $gbrUrl  = $hasGbr ? base_url('uploads/berita/' . $gbrFile) : base_url($fallbackImg[$idx % 3]);
                        ?>
                        <div class="col-md-4">
                            <div class="jk-card-clean overflow-hidden h-100 position-relative">
                                <img src="<?= esc($gbrUrl) ?>" alt="<?= esc((string) $m['judul']) ?>" style="height: 210px; width: 100%; object-fit: cover;">
                                <div class="p-3">
                                    <small class="text-primary fw-semibold d-block mb-1"><i class="bi bi-camera me-1"></i>Dokumentasi Foto</small>
                                    <a href="<?= base_url('news-detail/' . (int) $m['id']) ?>" class="fw-bold text-dark text-decoration-none small stretched-link">
                                        <?= esc((string) $m['judul']) ?>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <?php foreach ($fallbackImg as $idx => $img): ?>
                        <div class="col-md-4">
                            <div class="jk-card-clean overflow-hidden h-100">
                                <img src="<?= base_url($img) ?>" alt="Dokumentasi BPJS Kesehatan <?= $idx + 1 ?>" style="height: 210px; width: 100%; object-fit: cover;">
                                <div class="p-3">
                                    <small class="text-primary fw-semibold d-block mb-1"><i class="bi bi-camera me-1"></i>Dokumentasi Layanan JKN</small>
                                    <div class="fw-bold text-dark small">Transformasi Mutu Layanan BPJS Kesehatan #<?= $idx + 1 ?></div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <!-- MODUL DINAMIS 4: DAFTAR REGULASI -->
        <?php if ($extraType === 'regulasi_list' && !empty($extraData['regulasi'])): ?>
            <div class="row g-3 mt-3">
                <?php foreach ($extraData['regulasi'] as $r): ?>
                    <div class="col-md-6">
                        <div class="jk-card-clean p-4 h-100">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill"><?= esc((string) ($r['kategori'] ?? 'Regulasi')) ?></span>
                                <small class="text-muted fw-semibold"><?= esc((string) ($r['nomor_regulasi'] ?? '-')) ?></small>
                            </div>
                            <h3 class="h6 fw-bold text-dark mb-2"><?= esc((string) ($r['judul'] ?? '-')) ?></h3>
                            <p class="small text-secondary mb-0"><?= esc((string) ($r['ringkasan'] ?? '')) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- MODUL DINAMIS 5: DAFTAR FAQ -->
        <?php if ($extraType === 'faq_list' && !empty($extraData['faq'])): ?>
            <div class="mt-4">
                <h2 class="h5 fw-bold mb-3" style="color:#16467e;">Pertanyaan yang Sering Diajukan (FAQ)</h2>
                <div class="accordion jk-accordion" id="extraFaqAcc">
                    <?php foreach ($extraData['faq'] as $fIdx => $f): ?>
                        <div class="accordion-item">
                            <h3 class="accordion-header" id="efHead<?= $fIdx ?>">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#efCol<?= $fIdx ?>">
                                    <?= esc((string) ($f['pertanyaan'] ?? '-')) ?>
                                </button>
                            </h3>
                            <div id="efCol<?= $fIdx ?>" class="accordion-collapse collapse" data-bs-parent="#extraFaqAcc">
                                <div class="accordion-body"><?= nl2br(esc((string) ($f['jawaban'] ?? ''))) ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('extra-js') ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.jk-tab-btn[data-tab-slug]').forEach(function (btn) {
        btn.addEventListener('shown.bs.tab', function () {
            const slug = btn.getAttribute('data-tab-slug');
            if (!slug || !window.history || !window.history.replaceState) return;
            const url = new URL(window.location.href);
            url.searchParams.set('tab', slug);
            window.history.replaceState({}, '', url.toString());
        });
    });

    const filterInput = document.getElementById('cabangFilterInput');
    if (filterInput) {
        filterInput.addEventListener('input', function () {
            const q = this.value.trim().toLowerCase();
            document.querySelectorAll('.cabang-item').forEach(function (el) {
                const hay = el.getAttribute('data-search') || '';
                el.style.display = (q === '' || hay.includes(q)) ? '' : 'none';
            });
        });
    }
});
</script>
<?= $this->endSection() ?>