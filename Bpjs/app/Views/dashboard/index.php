<?php
/** @var array<string, mixed>|null $pendaftar */
/** @var array<string, mixed>|null $verifikasi */
/** @var array<string, mixed>|null $pembayaran */
/** @var array<string, mixed>|null $alamat_aktif */
/** @var array<int, array<string, mixed>> $faskes_aktif */
/** @var array<string, string> $settings */
/** @var array<int, array<string, mixed>> $berita_terbaru */
/** @var bool $is_aktif */
/** @var bool $is_menunggak */
/** @var int $jumlah_tunggakan */
/** @var int $total_tunggakan */
$pendaftar        = isset($pendaftar) && is_array($pendaftar) ? $pendaftar : null;
$verifikasi       = isset($verifikasi) && is_array($verifikasi) ? $verifikasi : null;
$pembayaran       = isset($pembayaran) && is_array($pembayaran) ? $pembayaran : null;
$alamat_aktif     = isset($alamat_aktif) && is_array($alamat_aktif) ? $alamat_aktif : null;
$faskes_aktif     = isset($faskes_aktif) && is_array($faskes_aktif) ? $faskes_aktif : [];
$settings         = isset($settings) && is_array($settings) ? $settings : [];
$berita_terbaru   = isset($berita_terbaru) && is_array($berita_terbaru) ? $berita_terbaru : [];
$is_aktif         = !empty($is_aktif);
$is_menunggak     = !empty($is_menunggak);
$jumlah_tunggakan = (int) ($jumlah_tunggakan ?? 0);
$total_tunggakan  = (int) ($total_tunggakan ?? 0);
$fallbackImg      = ['assets/images/berita1.jpeg', 'assets/images/berita2.png', 'assets/images/berita3.jpg'];

$hasUpcomingBill = $is_aktif
    && $pembayaran
    && (($pembayaran['status_pembayaran'] ?? '') === 'belum bayar');

$layananList = [
    ['label' => 'Pendaftaran & Aktivasi JKN', 'icon' => 'bi-calendar-check',    'url' => base_url('dashboard/pendaftaran-jkn')],
    ['label' => 'Ubah Data Peserta',          'icon' => 'bi-pencil-square',     'url' => base_url('dashboard/ubah-data')],
    ['label' => 'Antrean Online FKTP',        'icon' => 'bi-ticket-perforated', 'url' => base_url('dashboard/antrean')],
    ['label' => 'Skrining Kesehatan',         'icon' => 'bi-heart-pulse',       'url' => base_url('dashboard/skrining')],
    ['label' => 'Cek & Bayar Iuran',          'icon' => 'bi-wallet2',           'url' => base_url('dashboard/iuran')],
    ['label' => 'Program REHAB & Iuran',      'icon' => 'bi-calculator',        'url' => base_url('dashboard/rehab')],
    ['label' => 'Lacak Kartu KIS Fisik',      'icon' => 'bi-truck',             'url' => base_url('dashboard/lacak-kartu')],
    ['label' => 'Riwayat Kepesertaan',        'icon' => 'bi-clipboard-pulse',   'url' => base_url('dashboard/riwayat')],
    ['label' => 'Fasilitas Kesehatan',        'icon' => 'bi-hospital',          'url' => base_url('faskes')],
];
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

<!-- 1. Hero Section -->
<section id="hero-slider" class="carousel slide position-relative" data-bs-ride="carousel" aria-label="Banner Dashboard Peserta">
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
            </div>
        </div>

        <!-- Banner 2 -->
        <div class="carousel-item" style="background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('<?= base_url('assets/images/BPJS.png') ?>') center/cover no-repeat; height: 500px;">
            <div class="container h-100 d-flex flex-column justify-content-center">
                <p class="display-4 fw-bold mb-3">
                    <span style="color: #1a4f85;">BPJS</span><br>
                    <span style="color: #ffffff;" data-lang-id="Kesehatan" data-lang-en="Health">Kesehatan</span>
                </p>
                <p class="lead mb-4 text-white" style="max-width: 600px;" data-lang-id="Daftar faskes, cek iuran, hingga lacak kartu KIS lebih mudah dalam satu portal." data-lang-en="Register facilities, check contributions, and track KIS cards in one portal.">
                    Daftar faskes, cek iuran, hingga lacak kartu KIS lebih mudah dalam satu portal.
                </p>
            </div>
        </div>
    </div>

    <button class="carousel-control-prev hero-nav-btn" type="button" data-bs-target="#hero-slider" data-bs-slide="prev" aria-label="Slide sebelumnya" style="left: 10px;">
        <span class="rounded-circle d-flex align-items-center justify-content-center hero-nav-circle">
            <i class="bi bi-chevron-left text-dark" style="font-size: 0.72rem;" aria-hidden="true"></i>
        </span>
    </button>

    <button class="carousel-control-next hero-nav-btn" type="button" data-bs-target="#hero-slider" data-bs-slide="next" aria-label="Slide berikutnya" style="right: 10px;">
        <span class="rounded-circle d-flex align-items-center justify-content-center hero-nav-circle">
            <i class="bi bi-chevron-right text-dark" style="font-size: 0.72rem;" aria-hidden="true"></i>
        </span>
    </button>
</section>

<!-- 2. Kontainer Bento Khusus Kartu KIS + 9 Pintasan Layanan Peserta -->
<section id="layanan" class="overlap-service-section pb-5" aria-labelledby="heading-layanan-peserta">
    <div class="container">
        <h2 id="heading-layanan-peserta" class="visually-hidden">Kartu KIS Digital dan Layanan Peserta</h2>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="mx-2 mb-3">
                <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-0" role="alert">
                    <?= esc((string) session()->getFlashdata('success')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="mx-2 mb-3">
                <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm mb-0" role="alert">
                    <?= esc((string) session()->getFlashdata('error')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            </div>
        <?php endif; ?>

        <!-- Kontainer Bento Khusus Kartu KIS -->
        <div class="row justify-content-center mx-2 g-3 mb-3">
            <div class="col-12">
                <div class="rounded-4 border shadow-sm p-4" style="background: #ffffff;">
                    <?php if (($is_aktif || $is_menunggak) && $pendaftar): ?>
                        <?php if ($hasUpcomingBill): ?>
                            <div class="alert alert-warning border-0 rounded-4 mb-3 d-flex align-items-center justify-content-between flex-wrap gap-2" role="status" style="font-size: 12.5px;">
                                <div>
                                    <i class="bi bi-bell-fill me-1"></i>
                                    <strong>Tagihan Iuran <?= esc((string) ($pembayaran['periode_label'] ?? 'Bulan Ini')) ?>:</strong>
                                    Rp <?= number_format((int) ($pembayaran['nominal_iuran'] ?? 0), 0, ',', '.') ?>
                                    <?php if (!empty($pembayaran['jatuh_tempo'])): ?>
                                        (jatuh tempo <?= date('d M Y', strtotime((string) $pembayaran['jatuh_tempo'])) ?>).
                                    <?php endif; ?>
                                </div>
                                <a href="<?= base_url('dashboard/iuran') ?>" class="btn btn-warning btn-sm rounded-pill px-3 fw-semibold">
                                    Bayar Sekarang
                                </a>
                            </div>
                        <?php endif; ?>

                        <div class="w-100">
                            <?= view('components/kartu_bpjs', [
                                'pendaftar'        => $pendaftar,
                                'alamat_aktif'     => $alamat_aktif,
                                'faskes_aktif'     => $faskes_aktif,
                                'is_menunggak'     => $is_menunggak,
                                'jumlah_tunggakan' => $jumlah_tunggakan,
                                'total_tunggakan'  => $total_tunggakan,
                                'card_only'        => true,
                            ]) ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4 px-3 mx-auto" style="max-width: 480px; width: 100%; border: 2px dashed #cbd5e1; border-radius: 18px; background: #f8fafc;">
                            <i class="bi bi-credit-card-2-front text-muted fs-1 d-block mb-2" aria-hidden="true"></i>
                            <a href="<?= base_url('dashboard/pendaftaran-jkn') ?>" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold btn-sm">
                                <?php if (!$pendaftar): ?>
                                    Aktifkan Kartu KIS Digital
                                <?php elseif (($verifikasi['status_verifikasi'] ?? '') === 'diterima'): ?>
                                    Selesaikan Iuran untuk Munculkan Kartu KIS
                                <?php elseif (($verifikasi['status_verifikasi'] ?? '') === 'ditolak'): ?>
                                    Perbaiki Pengajuan Pendaftaran JKN
                                <?php else: ?>
                                    Menunggu Verifikasi Petugas
                                <?php endif; ?>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- 9 Pintasan Layanan Peserta -->
        <div class="row justify-content-center mx-2 g-3">
            <?php foreach ($layananList as $item): ?>
                <div class="col-md-4 col-sm-6">
                    <a href="<?= $item['url'] ?>" class="text-decoration-none text-dark d-block bento-service-card p-3 h-100">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 50px; height: 50px; background-color: #eef4ff;">
                                <i class="bi <?= esc($item['icon']) ?> fs-4 text-primary" aria-hidden="true"></i>
                            </div>
                            <h3 class="h6 fw-bold mb-0" style="font-size: 0.95rem;"><?= esc($item['label']) ?></h3>
                        </div>
                    </a>
                </div>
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
<section class="py-5 bg-white" aria-labelledby="heading-berita-dashboard">
    <div class="container py-3">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <p class="text-success fw-bold text-uppercase small mb-1" data-lang-id="INFO BPJS" data-lang-en="BPJS INFO">INFO BPJS</p>
                <h2 id="heading-berita-dashboard" class="fw-bold mb-0" data-lang-id="Berita Terkini" data-lang-en="Latest News">Berita Terkini</h2>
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