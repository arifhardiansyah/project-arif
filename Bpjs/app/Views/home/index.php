<?php
$settings       = $settings ?? [];
$settings       = is_array($settings) ? $settings : [];
$berita_terbaru = $berita_terbaru ?? [];
$berita_terbaru = is_array($berita_terbaru) ? $berita_terbaru : [];
$fallbackImg    = ['assets/images/berita1.jpeg', 'assets/images/berita2.png', 'assets/images/berita3.jpg'];

$resolveAsset = static function (string $baseName, string $fallback = 'assets/images/benner1.png'): string {
    foreach (['png', 'jpg', 'jpeg', 'webp'] as $ext) {
        $rel = 'assets/images/' . $baseName . '.' . $ext;
        if (is_file(FCPATH . str_replace('/', DIRECTORY_SEPARATOR, $rel))) {
            return base_url($rel);
        }
    }
    return base_url($fallback);
};

$benner3Url = $resolveAsset('benner3');
$benner4Url = $resolveAsset('benner4');

$homeServices = [
    ['key' => 'informasi-pengaduan', 'id' => 'Informasi & Pengaduan', 'en' => 'Information & Complaints', 'url' => base_url('pengaduan'), 'locked' => false],
    ['key' => 'cek-keaktifan',       'id' => 'Cek Keaktifan Peserta', 'en' => 'Check Participant Status', 'url' => base_url('dashboard/pendaftaran-jkn'), 'locked' => true],
    ['key' => 'edabu',               'id' => 'e-Dabu Badan Usaha',    'en' => 'e-Dabu Business Entity',   'url' => base_url('layanan/edabu'), 'locked' => false],
    ['key' => 'autodebit',           'id' => 'Autodebit',             'en' => 'Autodebit',                'url' => base_url('dashboard/iuran'), 'locked' => true],
    ['key' => 'fasilitas-kesehatan', 'id' => 'Fasilitas Kesehatan',   'en' => 'Health Facilities',        'url' => base_url('faskes'), 'locked' => false],
    ['key' => 'skrining-kesehatan',  'id' => 'Skrining Kesehatan',    'en' => 'Health Screening',         'url' => base_url('dashboard/skrining'), 'locked' => true],
    ['key' => 'jurnal-jkn',          'id' => 'Jurnal JKN',            'en' => 'JKN Journal',              'url' => base_url('berita'), 'locked' => false],
    ['key' => 'karir',               'id' => 'Karir',                 'en' => 'Career',                   'url' => base_url('layanan/karir'), 'locked' => false],
];
?>
<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<style>
/* Tombol Login pil putih bersih */
.btn-pixel-pill {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 10px 30px;
    border-radius: 999px;
    background: #ffffff;
    color: #111827 !important;
    font-weight: 600;
    font-size: 0.95rem;
    letter-spacing: -0.01em;
    text-decoration: none;
    border: 1px solid rgba(15, 23, 42, 0.08);
    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.16), 0 1px 2px rgba(15, 23, 42, 0.06);
    transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease, color 0.18s ease;
}
.btn-pixel-pill:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 28px rgba(15, 23, 42, 0.22);
    border-color: rgba(26, 79, 133, 0.28);
    color: #1a4f85 !important;
}
.btn-pixel-pill:active {
    transform: translateY(0);
}

/* Semua slide banner memakai ukuran & lapisan gelap seragam */
.hero-slide-uniform {
    height: 500px;
    background-position: center;
    background-size: cover;
    background-repeat: no-repeat;
}
.hero-slide-heading {
    font-size: clamp(2.1rem, 3.8vw, 3.25rem);
    font-weight: 700;
    line-height: 1.15;
}

#layanan.overlap-service-section {
    margin-top: 28px !important;
}

/* Kartu Kotak Persegi Seragam untuk Home (4 Kolom x 2 Baris di Desktop) */
.bpjs-home-square-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 168px));
    justify-content: center;
    gap: 16px;
}
.bpjs-square-tile {
    width: 100%;
    aspect-ratio: 1 / 1;
    background: #ffffff;
    border-radius: 22px;
    border: 1px solid rgba(15, 23, 42, 0.05);
    box-shadow: 0 10px 26px rgba(15, 23, 42, 0.07), 0 2px 6px rgba(15, 23, 42, 0.03);
    padding: 18px 12px 14px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 11px;
    text-align: center;
    text-decoration: none;
    color: #1e293b;
    position: relative;
    transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
}
.bpjs-square-tile:hover {
    transform: translateY(-4px);
    box-shadow: 0 16px 32px rgba(18, 71, 214, 0.12), 0 4px 10px rgba(15, 23, 42, 0.05);
    border-color: rgba(59, 130, 246, 0.22);
    color: #0f172a;
}
.bpjs-square-tile-title {
    font-size: 0.83rem;
    font-weight: 600;
    line-height: 1.32;
    color: #1e293b;
    margin: 0;
}
.bpjs-square-tile:hover .bpjs-square-tile-title {
    color: #1247d6;
}
.bpjs-tile-lock {
    position: absolute;
    top: 10px;
    right: 12px;
    font-size: 0.78rem;
    color: #94a3b8;
}

/* Tombol panah navigasi kecil & rapi */
.hero-nav-btn {
    width: 32px;
    opacity: 0.75;
    transition: opacity 0.2s ease;
}
.hero-nav-btn:hover {
    opacity: 1;
}
.hero-nav-circle {
    width: 28px;
    height: 28px;
    background: rgba(255, 255, 255, 0.45);
    backdrop-filter: blur(6px);
    border: 1px solid rgba(255, 255, 255, 0.65);
}
.hero-nav-btn:hover .hero-nav-circle {
    background: rgba(255, 255, 255, 0.85);
}

@media (max-width: 767px) {
    .hero-slide-uniform {
        height: 440px;
    }
    .bpjs-home-square-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
    }
}
@media (max-width: 575px) {
    .bpjs-home-square-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}
</style>

<!-- 1. Hero Section (Slider/Carousel 4 Banner) -->
<section id="hero-slider" class="carousel slide position-relative" data-bs-ride="carousel" data-bs-interval="5500" aria-label="Sorotan Utama Portal BPJS Kesehatan">
    <div class="carousel-indicators" style="bottom: 16px;">
        <button type="button" data-bs-target="#hero-slider" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1: Kesehatan Anda Prioritas Kami"></button>
        <button type="button" data-bs-target="#hero-slider" data-bs-slide-to="1" aria-label="Slide 2: Layanan BPJS Kesehatan"></button>
        <button type="button" data-bs-target="#hero-slider" data-bs-slide-to="2" aria-label="Slide 3: Digitalisasi Pelayanan JKN"></button>
        <button type="button" data-bs-target="#hero-slider" data-bs-slide-to="3" aria-label="Slide 4: Transformasi Mutu Layanan"></button>
    </div>

    <div class="carousel-inner">
        <!-- Banner 1 -->
        <div class="carousel-item active hero-slide-uniform" style="background-image: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('<?= base_url('assets/images/benner1.png') ?>');">
            <div class="container h-100 d-flex flex-column justify-content-center">
                <h1 class="display-4 fw-bold mb-3">
                    <span style="color: #1a4f85;" data-lang-id="Kesehatan Anda" data-lang-en="Your Health">Kesehatan Anda</span><br>
                    <span style="color: #ffffff;" data-lang-id="Prioritas Kami" data-lang-en="Our Priority">Prioritas Kami</span>
                </h1>
                <p class="lead mb-4 text-white" style="max-width: 600px;" data-lang-id="Layanan administrasi dan informasi Jaminan Kesehatan Nasional yang mudah diakses kapan saja." data-lang-en="National Health Insurance administration and information services accessible anytime.">
                    Layanan administrasi dan informasi Jaminan Kesehatan Nasional yang mudah diakses kapan saja.
                </p>
                <div>
                    <a href="<?= base_url('login') ?>" class="btn-pixel-pill" data-lang-id="Login" data-lang-en="Login">Login</a>
                </div>
            </div>
        </div>

        <!-- Banner 2 -->
        <div class="carousel-item hero-slide-uniform" style="background-image: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('<?= base_url('assets/images/BPJS.png') ?>');">
            <div class="container h-100 d-flex flex-column justify-content-center">
                <p class="display-4 fw-bold mb-3">
                    <span style="color: #1a4f85;">BPJS</span><br>
                    <span style="color: #ffffff;" data-lang-id="Kesehatan" data-lang-en="Health">Kesehatan</span>
                </p>
                <p class="lead mb-0 text-white" style="max-width: 600px;" data-lang-id="Daftar faskes, cek iuran, hingga antrean online kini lebih mudah dalam satu portal." data-lang-en="Register facilities, check contributions, and book online queues in one portal.">
                    Daftar faskes, cek iuran, hingga antrean online kini lebih mudah dalam satu portal.
                </p>
            </div>
        </div>

        <!-- Banner 3 -->
        <div class="carousel-item hero-slide-uniform" style="background-image: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('<?= esc($benner3Url) ?>');">
            <div class="container h-100 d-flex flex-column justify-content-center">
                <p class="hero-slide-heading mb-3" style="max-width: 680px;">
                    <span style="color: #1a4f85;" data-lang-id="Dengan Digitalisasi" data-lang-en="Through Digitalization">Dengan Digitalisasi</span><br>
                    <span style="color: #ffffff;" data-lang-id="Pelayanan JKN Semakin Mudah" data-lang-en="JKN Services Become Easier">Pelayanan JKN Semakin Mudah</span>
                </p>
                <p class="lead mb-0 text-white" style="max-width: 580px;" data-lang-id="Nikmati kemudahan pendaftaran, kartu KIS digital, antrean online FKTP, dan cek iuran dari mana saja." data-lang-en="Enjoy easy registration, digital KIS card, online FKTP queues, and contribution checks from anywhere.">
                    Nikmati kemudahan pendaftaran, kartu KIS digital, antrean online FKTP, dan cek iuran dari mana saja.
                </p>
            </div>
        </div>

        <!-- Banner 4 -->
        <div class="carousel-item hero-slide-uniform" style="background-image: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('<?= esc($benner4Url) ?>');">
            <div class="container h-100 d-flex flex-column justify-content-center">
                <p class="hero-slide-heading mb-3" style="max-width: 680px;">
                    <span style="color: #1a4f85;" data-lang-id="Transformasi Mutu Layanan" data-lang-en="Service Quality Transformation">Transformasi Mutu Layanan</span><br>
                    <span style="color: #ffffff;" data-lang-id="Mudah, Cepat dan Setara" data-lang-en="Easy, Fast and Equal">Mudah, Cepat dan Setara</span>
                </p>
                <p class="lead mb-0 text-white" style="max-width: 580px;" data-lang-id="Komitmen pelayanan kesehatan tanpa diskriminasi di seluruh fasilitas kesehatan mitra BPJS Kesehatan." data-lang-en="Committed to non-discriminatory healthcare services across all BPJS Kesehatan partner facilities.">
                    Komitmen pelayanan kesehatan tanpa diskriminasi di seluruh fasilitas kesehatan mitra BPJS Kesehatan.
                </p>
            </div>
        </div>
    </div>

    <!-- Tombol Navigasi Kiri -->
    <button class="carousel-control-prev hero-nav-btn" type="button" data-bs-target="#hero-slider" data-bs-slide="prev" aria-label="Slide sebelumnya" style="left: 10px;">
        <span class="rounded-circle d-flex align-items-center justify-content-center hero-nav-circle">
            <i class="bi bi-chevron-left text-dark" style="font-size: 0.72rem;" aria-hidden="true"></i>
        </span>
    </button>

    <!-- Tombol Navigasi Kanan -->
    <button class="carousel-control-next hero-nav-btn" type="button" data-bs-target="#hero-slider" data-bs-slide="next" aria-label="Slide berikutnya" style="right: 10px;">
        <span class="rounded-circle d-flex align-items-center justify-content-center hero-nav-circle">
            <i class="bi bi-chevron-right text-dark" style="font-size: 0.72rem;" aria-hidden="true"></i>
        </span>
    </button>
</section>

<!-- 2. Pintasan Layanan Cepat Home (Kotak Persegi 4 x 2) -->
<section id="layanan" class="overlap-service-section pb-5" aria-labelledby="heading-layanan-cepat">
    <div class="container">
        <h2 id="heading-layanan-cepat" class="visually-hidden">Pintasan Layanan Cepat BPJS Kesehatan</h2>
        <div class="bpjs-home-square-grid">
            <?php foreach ($homeServices as $srv): ?>
                <a href="<?= esc($srv['url']) ?>"
                   class="bpjs-square-tile"
                   <?= !empty($srv['locked']) ? 'title="Perlu login akun peserta"' : '' ?>>
                    <?php if (!empty($srv['locked'])): ?>
                        <i class="bi bi-lock-fill bpjs-tile-lock" aria-hidden="true"></i>
                        <span class="visually-hidden">(Perlu login akun peserta)</span>
                    <?php endif; ?>
                    <?= view('components/service_icon', ['key' => $srv['key']]) ?>
                    <h3 class="bpjs-square-tile-title" data-lang-id="<?= esc($srv['id']) ?>" data-lang-en="<?= esc($srv['en']) ?>"><?= esc($srv['id']) ?></h3>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Banner Pengumuman Dinamis -->
<?php if (($settings['show_home_announcement'] ?? '1') === '1' && !empty($settings['announcement_text'])): ?>
<section class="py-3 bg-white" aria-label="Pengumuman Resmi">
    <div class="container">
        <div class="alert alert-primary border-0 shadow-sm rounded-4 d-flex align-items-center gap-3 mb-0 px-4 py-3" role="status">
            <i class="bi bi-megaphone-fill fs-4 text-primary flex-shrink-0" aria-hidden="true"></i>
            <div class="small fw-medium text-dark">
                <span class="badge bg-primary me-2" data-lang-id="Pengumuman" data-lang-en="Announcement">Pengumuman</span>
                <?= esc((string) $settings['announcement_text']) ?>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- 3. Berita & Informasi Terkini -->
<section class="py-5 bg-white" aria-labelledby="heading-berita-terkini">
    <div class="container py-3">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <p class="text-success fw-bold text-uppercase small mb-1" data-lang-id="INFO BPJS" data-lang-en="BPJS INFO">INFO BPJS</p>
                <h2 id="heading-berita-terkini" class="fw-bold mb-0" data-lang-id="Berita Terkini" data-lang-en="Latest News">Berita Terkini</h2>
            </div>
            <a href="<?= base_url('berita') ?>" class="text-success text-decoration-none fw-semibold" data-lang-id="Lihat Semua &rarr;" data-lang-en="View All &rarr;">Lihat Semua &rarr;</a>
        </div>

        <div class="row g-4">
            <?php if (empty($berita_terbaru)): ?>
                <div class="col-12">
                    <div class="alert alert-light border rounded-4 text-center small text-muted py-4 mb-0">
                        Belum ada berita yang diterbitkan. Administrator dapat menerbitkan berita melalui menu <strong>Berita &amp; Pengumuman</strong>.
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($berita_terbaru as $idx => $b): ?>
                    <?php
                    $gbrFile = basename((string) ($b['gambar'] ?? ''));
                    $hasGbr  = $gbrFile !== '' && is_file(FCPATH . 'uploads/berita/' . $gbrFile);
                    $gbrUrl  = $hasGbr ? base_url('uploads/berita/' . $gbrFile) : base_url($fallbackImg[$idx % 3]);
                    ?>
                    <article class="col-md-4">
                        <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden bento-card p-0">
                            <img src="<?= esc($gbrUrl) ?>" class="card-img-top" alt="<?= esc((string) ($b['judul'] ?? 'Foto berita BPJS')) ?>" loading="lazy" style="height: 200px; object-fit: cover;">
                            <div class="card-body p-4 d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-2 py-1" style="font-size: 0.78rem;"><?= esc((string) ($b['kategori'] ?? 'Berita')) ?></span>
                                    <small class="text-muted"><i class="bi bi-calendar3 me-1" aria-hidden="true"></i> <?= date('d M Y', strtotime((string) $b['created_at'])) ?></small>
                                </div>
                                <h3 class="card-title h5 fw-bold mt-1 mb-3">
                                    <a href="<?= base_url('news-detail/' . (int) $b['id']) ?>" class="text-decoration-none text-dark stretched-link">
                                        <?= esc((string) ($b['judul'] ?? '')) ?>
                                    </a>
                                </h3>
                                <p class="card-text text-muted small mt-auto">
                                    <?= esc(mb_strimwidth(strip_tags((string) ($b['konten'] ?? '')), 0, 110, '...')) ?>
                                </p>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- 4. Komponen Bersama -->
<?= $this->include('components/bpjs_portal_sections') ?>

<?= $this->endSection() ?>