<?php
/** @var string $heading */
/** @var string $active_kategori */
/** @var array<int, array<string, mixed>> $berita */
$heading         = (string) ($heading ?? 'Berita & Informasi Terkini');
$active_kategori = (string) ($active_kategori ?? 'Semua');
$berita          = isset($berita) && is_array($berita) ? $berita : [];
$fallbackImg     = ['assets/images/berita1.jpeg', 'assets/images/berita2.png', 'assets/images/berita3.jpg'];
?>
<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<!-- Header Banner -->
<section class="text-white" style="background: linear-gradient(135deg, #0252ad, #1a4f85); padding-top: 120px; padding-bottom: 60px;">
    <div class="container">
        <span class="badge bg-white text-primary rounded-pill px-3 py-2 mb-3 fw-semibold">INFO BPJS</span>
        <h1 class="fw-bold mb-2"><?= esc($heading) ?></h1>
        <p class="mb-0" style="max-width: 640px; opacity: 0.9;">Berita terbaru, pembaruan layanan JKN, dan pengumuman resmi BPJS Kesehatan.</p>
    </div>
</section>

<section class="py-5 bg-light" style="min-height: 60vh;">
    <div class="container">
        <!-- Filter Kategori -->
        <div class="d-flex flex-wrap gap-2 mb-4">
            <?php foreach (['Semua', 'Berita Terkini', 'Pengumuman Resmi', 'Layanan JKN', 'Program REHAB'] as $kat): ?>
                <a href="<?= $kat === 'Semua' ? base_url('berita') : base_url('berita?kategori=' . urlencode($kat)) ?>"
                   class="btn btn-sm rounded-pill px-3 py-2 fw-semibold <?= ($active_kategori === $kat) ? 'btn-primary' : 'btn-white bg-white border text-dark' ?>">
                    <?= esc($kat) ?>
                </a>
            <?php endforeach; ?>
        </div>

        <div class="row g-4">
            <?php if (empty($berita)): ?>
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4 p-5 text-center">
                        <i class="bi bi-newspaper text-muted mb-2" style="font-size: 2.5rem;" aria-hidden="true"></i>
                        <p class="text-muted small mb-0">Belum ada berita yang diterbitkan.</p>
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($berita as $idx => $b): ?>
                    <?php
                    $gbrFile = basename((string) ($b['gambar'] ?? ''));
                    $hasGbr  = $gbrFile !== '' && is_file(FCPATH . 'uploads/berita/' . $gbrFile);
                    $gbrUrl  = $hasGbr ? base_url('uploads/berita/' . $gbrFile) : base_url($fallbackImg[$idx % 3]);
                    ?>
                    <article class="col-md-6 col-lg-4">
                        <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden bento-card p-0">
                            <img src="<?= esc($gbrUrl) ?>" class="card-img-top" alt="<?= esc((string) ($b['judul'] ?? 'Foto berita')) ?>" loading="lazy" style="height: 200px; object-fit: cover;">
                            <div class="card-body p-4 d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-1" style="font-size: 0.78rem;">
                                        <?= esc((string) ($b['kategori'] ?? 'Pengumuman')) ?>
                                    </span>
                                    <small class="text-muted">
                                        <i class="bi bi-calendar3 me-1" aria-hidden="true"></i>
                                        <?= date('d M Y', strtotime((string) $b['created_at'])) ?>
                                    </small>
                                </div>
                                <h2 class="h5 fw-bold text-dark mt-1 mb-3">
                                    <a href="<?= base_url('news-detail/' . (int) $b['id']) ?>" class="text-decoration-none text-dark stretched-link">
                                        <?= esc((string) ($b['judul'] ?? '')) ?>
                                    </a>
                                </h2>
                                <p class="text-muted small mb-4">
                                    <?= esc(mb_strimwidth(strip_tags((string) ($b['konten'] ?? '')), 0, 120, '...')) ?>
                                </p>
                                <div class="mt-auto text-primary fw-semibold small">
                                    Baca Selengkapnya &rarr;
                                </div>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<?= $this->endSection() ?>