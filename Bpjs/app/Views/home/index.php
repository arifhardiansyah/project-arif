<?php
/** @var array<string, string> $settings */
/** @var array<int, array<string, mixed>> $berita_terbaru */
$settings       = isset($settings) && is_array($settings) ? $settings : [];
$berita_terbaru = isset($berita_terbaru) && is_array($berita_terbaru) ? $berita_terbaru : [];
$fallbackImg    = ['assets/images/berita1.jpeg', 'assets/images/berita2.png', 'assets/images/berita3.jpg'];
?>
<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<style>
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
</style>

<!-- 1. Hero Section (Slider/Carousel) -->
<section id="hero-slider" class="carousel slide position-relative" data-bs-ride="carousel" aria-label="Banner Utama BPJS Kesehatan">
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#hero-slider" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
        <button type="button" data-bs-target="#hero-slider" data-bs-slide-to="1" aria-label="Slide 2"></button>
    </div>

    <div class="carousel-inner">
        <!-- Banner 1 -->
        <div class="carousel-item active" style="background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('<?= base_url('assets/images/benner1.png') ?>') center/cover no-repeat; height: 500px;">
            <div class="container h-100 d-flex flex-column justify-content-center">
                <h1 class="display-4 fw-bold mb-3">
                    <span style="color: #1a4f85;" data-lang-id="Kesehatan Anda" data-lang-en="Your Health">Kesehatan Anda</span><br>
                    <span style="color: #ffffff;" data-lang-id="Prioritas Kami" data-lang-en="Our Priority">Prioritas Kami</span>
                </h1>
                <p class="lead mb-4 text-white" style="max-width: 600px;" data-lang-id="Layanan administrasi dan informasi Jaminan Kesehatan Nasional yang mudah diakses kapan saja." data-lang-en="National Health Insurance administration and information services accessible anytime.">
                    Layanan administrasi dan informasi Jaminan Kesehatan Nasional yang mudah diakses kapan saja.
                </p>
                <div>
                    <a href="<?= base_url('login') ?>" class="btn-specular-glass" data-lang-id="Login" data-lang-en="Login">Login</a>
                </div>
            </div>
        </div>

        <!-- Banner 2 -->
        <div class="carousel-item" style="background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('<?= base_url('assets/images/BPJS.png') ?>') center/cover no-repeat; height: 500px;">
            <div class="container h-100 d-flex flex-column justify-content-center">
                <p class="display-4 fw-bold mb-3">
                    <span style="color: #1a4f85;">BPJS</span><br>
                    <span style="color: #ffffff;" data-lang-id="Kesehatan" data-lang-en="Health">Kesehatan</span>
                </p>
                <p class="lead mb-4 text-white" style="max-width: 600px;" data-lang-id="Daftar faskes, cek iuran, hingga antrean online lebih mudah dalam satu layanan." data-lang-en="Register facilities, check contributions, and book online queues in one service.">
                    Daftar faskes, cek iuran, hingga antrean online lebih mudah dalam satu layanan.
                </p>
                <div>
                    <a href="#layanan" class="btn-specular-glass" data-lang-id="Jelajahi Fitur" data-lang-en="Explore Features">Jelajahi Fitur</a>
                </div>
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

<!-- 2. Pintasan Layanan Cepat Home -->
<section id="layanan" class="overlap-service-section pb-5" aria-labelledby="heading-layanan-cepat">
    <div class="container">
        <h2 id="heading-layanan-cepat" class="visually-hidden">Pintasan Layanan Cepat BPJS Kesehatan</h2>
        <div class="row justify-content-center mx-2 g-3">

            <!-- Menu 1: Informasi & Pengaduan (PUBLIK) -->
            <div class="col-md-4 col-sm-6">
                <a href="<?= base_url('pengaduan') ?>" class="text-decoration-none text-dark d-block bento-service-card p-3 h-100">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 50px; height: 50px; background-color: #eef4ff;">
                            <i class="bi bi-headset fs-4 text-primary" aria-hidden="true"></i>
                        </div>
                        <h3 class="h6 fw-bold mb-0" style="font-size: 0.95rem;" data-lang-id="Informasi & Pengaduan" data-lang-en="Information & Complaints">Informasi &amp; Pengaduan</h3>
                    </div>
                </a>
            </div>

            <!-- Menu 2: Cek Keaktifan Peserta (WAJIB LOGIN) -->
            <div class="col-md-4 col-sm-6">
                <a href="<?= base_url('dashboard/pendaftaran-jkn') ?>" class="text-decoration-none text-dark d-block bento-service-card p-3 h-100" title="Perlu login akun peserta">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 50px; height: 50px; background-color: #eef4ff;">
                            <i class="bi bi-shield-check fs-4 text-primary" aria-hidden="true"></i>
                        </div>
                        <h3 class="h6 fw-bold mb-0" style="font-size: 0.95rem;" data-lang-id="Cek Keaktifan Peserta" data-lang-en="Check Participant Status">Cek Keaktifan Peserta</h3>
                        <i class="bi bi-lock-fill text-muted ms-auto" style="font-size: 0.85rem;" aria-hidden="true"></i>
                        <span class="visually-hidden">(Perlu login)</span>
                    </div>
                </a>
            </div>

            <!-- Menu 3: e-Dabu Badan Usaha (PUBLIK) -->
            <div class="col-md-4 col-sm-6">
                <a href="<?= base_url('layanan/edabu') ?>" class="text-decoration-none text-dark d-block bento-service-card p-3 h-100">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 50px; height: 50px; background-color: #eef4ff;">
                            <i class="bi bi-building fs-4 text-primary" aria-hidden="true"></i>
                        </div>
                        <h3 class="h6 fw-bold mb-0" style="font-size: 0.95rem;" data-lang-id="e-Dabu Badan Usaha" data-lang-en="e-Dabu Business Entity">e-Dabu Badan Usaha</h3>
                    </div>
                </a>
            </div>

            <!-- Menu 4: Autodebit (WAJIB LOGIN) -->
            <div class="col-md-4 col-sm-6">
                <a href="<?= base_url('dashboard/iuran') ?>" class="text-decoration-none text-dark d-block bento-service-card p-3 h-100" title="Perlu login akun peserta">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 50px; height: 50px; background-color: #eef4ff;">
                            <i class="bi bi-credit-card-2-front fs-4 text-primary" aria-hidden="true"></i>
                        </div>
                        <h3 class="h6 fw-bold mb-0" style="font-size: 0.95rem;" data-lang-id="Autodebit" data-lang-en="Autodebit">Autodebit</h3>
                        <i class="bi bi-lock-fill text-muted ms-auto" style="font-size: 0.85rem;" aria-hidden="true"></i>
                        <span class="visually-hidden">(Perlu login)</span>
                    </div>
                </a>
            </div>

            <!-- Menu 5: Fasilitas Kesehatan (PUBLIK) -->
            <div class="col-md-4 col-sm-6">
                <a href="<?= base_url('faskes') ?>" class="text-decoration-none text-dark d-block bento-service-card p-3 h-100">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 50px; height: 50px; background-color: #eef4ff;">
                            <i class="bi bi-hospital fs-4 text-primary" aria-hidden="true"></i>
                        </div>
                        <h3 class="h6 fw-bold mb-0" style="font-size: 0.95rem;" data-lang-id="Fasilitas Kesehatan" data-lang-en="Health Facilities">Fasilitas Kesehatan</h3>
                    </div>
                </a>
            </div>

            <!-- Menu 6: Skrining Kesehatan (WAJIB LOGIN) -->
            <div class="col-md-4 col-sm-6">
                <a href="<?= base_url('dashboard/skrining') ?>" class="text-decoration-none text-dark d-block bento-service-card p-3 h-100" title="Perlu login akun peserta">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 50px; height: 50px; background-color: #eef4ff;">
                            <i class="bi bi-heart-pulse fs-4 text-primary" aria-hidden="true"></i>
                        </div>
                        <h3 class="h6 fw-bold mb-0" style="font-size: 0.95rem;" data-lang-id="Skrining Kesehatan" data-lang-en="Health Screening">Skrining Kesehatan</h3>
                        <i class="bi bi-lock-fill text-muted ms-auto" style="font-size: 0.85rem;" aria-hidden="true"></i>
                        <span class="visually-hidden">(Perlu login)</span>
                    </div>
                </a>
            </div>

            <!-- Menu 7: Jurnal JKN (PUBLIK) -->
            <div class="col-md-4 col-sm-6">
                <a href="<?= base_url('berita') ?>" class="text-decoration-none text-dark d-block bento-service-card p-3 h-100">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 50px; height: 50px; background-color: #eef4ff;">
                            <i class="bi bi-journal-richtext fs-4 text-primary" aria-hidden="true"></i>
                        </div>
                        <h3 class="h6 fw-bold mb-0" style="font-size: 0.95rem;" data-lang-id="Jurnal JKN" data-lang-en="JKN Journal">Jurnal JKN</h3>
                    </div>
                </a>
            </div>

            <!-- Menu 8: Whistleblowing System (PUBLIK) -->
            <div class="col-md-4 col-sm-6">
                <a href="<?= base_url('pengaduan?kategori=' . urlencode('Whistleblowing System')) ?>" class="text-decoration-none text-dark d-block bento-service-card p-3 h-100">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 50px; height: 50px; background-color: #eef4ff;">
                            <i class="bi bi-megaphone fs-4 text-primary" aria-hidden="true"></i>
                        </div>
                        <h3 class="h6 fw-bold mb-0" style="font-size: 0.95rem;" data-lang-id="Whistleblowing System" data-lang-en="Whistleblowing System">Whistleblowing System</h3>
                    </div>
                </a>
            </div>

            <!-- Menu 9: Karir (PUBLIK) -->
            <div class="col-md-4 col-sm-6">
                <a href="<?= base_url('layanan/karir') ?>" class="text-decoration-none text-dark d-block bento-service-card p-3 h-100">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 50px; height: 50px; background-color: #eef4ff;">
                            <i class="bi bi-people fs-4 text-primary" aria-hidden="true"></i>
                        </div>
                        <h3 class="h6 fw-bold mb-0" style="font-size: 0.95rem;" data-lang-id="Karir" data-lang-en="Career">Karir</h3>
                    </div>
                </a>
            </div>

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
                        Belum ada berita yang diterbitkan.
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