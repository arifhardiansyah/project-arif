<?php
/** @var array<string, mixed> $berita */
/** @var array<int, array<string, mixed>> $terkait */
$berita  = isset($berita) && is_array($berita) ? $berita : [];
$terkait = isset($terkait) && is_array($terkait) ? $terkait : [];

$judulBerita = (string) ($berita['judul'] ?? 'Detail Berita BPJS Kesehatan');
$gbrFile     = basename((string) ($berita['gambar'] ?? ''));
$hasGbr      = $gbrFile !== '' && is_file(FCPATH . 'uploads/berita/' . $gbrFile);
$gbrUrl      = $hasGbr ? base_url('uploads/berita/' . $gbrFile) : base_url('assets/images/berita1.jpeg');
?>
<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<section class="text-white" style="background: linear-gradient(135deg, #0252ad, #1a4f85); padding-top: 120px; padding-bottom: 50px;">
    <div class="container">
        <nav aria-label="Navigasi kembali">
            <a href="<?= base_url('berita') ?>" class="text-white text-decoration-none small d-inline-block mb-3">
                &larr; Kembali ke Daftar Berita
            </a>
        </nav>
        <div class="mb-2">
            <span class="badge bg-white text-primary rounded-pill px-3 py-2 fw-semibold">
                <?= esc((string) ($berita['kategori'] ?? 'Pengumuman')) ?>
            </span>
        </div>
        <h1 class="fw-bold mb-2"><?= esc($judulBerita) ?></h1>
        <p class="small mb-0 text-white" style="opacity: 0.92;">
            <i class="bi bi-calendar3 me-1" aria-hidden="true"></i>
            Diterbitkan pada <?= !empty($berita['created_at']) ? date('d M Y H:i', strtotime((string) $berita['created_at'])) : '-' ?>
        </p>
    </div>
</section>

<section class="py-5 bg-light" style="min-height: 60vh;">
    <div class="container">
        <div class="row g-4">
            <article class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
                    <img src="<?= esc($gbrUrl) ?>" alt="Foto sampul berita: <?= esc($judulBerita) ?>" class="w-100" style="max-height: 400px; object-fit: cover;">
                    <div class="p-4 p-md-5">
                        <div class="text-dark" style="line-height: 1.85; font-size: 1rem;">
                            <?= nl2br(esc((string) ($berita['konten'] ?? ''))) ?>
                        </div>
                    </div>
                </div>
            </article>

            <aside class="col-lg-4" aria-labelledby="heading-publikasi-lainnya">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                    <h2 id="heading-publikasi-lainnya" class="h6 fw-bold text-dark mb-3 pb-2 border-bottom">Publikasi Lainnya</h2>
                    <?php if (empty($terkait)): ?>
                        <p class="text-muted small mb-0">Belum ada berita lainnya.</p>
                    <?php else: ?>
                        <div class="d-flex flex-column gap-3">
                            <?php foreach ($terkait as $item): ?>
                                <?php
                                $itemJudul = (string) ($item['judul'] ?? 'Berita BPJS Kesehatan');
                                $tFile     = basename((string) ($item['gambar'] ?? ''));
                                $tHas      = $tFile !== '' && is_file(FCPATH . 'uploads/berita/' . $tFile);
                                $tUrl      = $tHas ? base_url('uploads/berita/' . $tFile) : base_url('assets/images/berita2.png');
                                ?>
                                <div class="d-flex align-items-start gap-3 pb-3 border-bottom">
                                    <img src="<?= esc($tUrl) ?>" alt="Ilustrasi berita: <?= esc($itemJudul) ?>" loading="lazy" style="width: 64px; height: 48px; object-fit: cover; border-radius: 8px; flex-shrink: 0;">
                                    <div>
                                        <small class="text-muted d-block mb-1" style="font-size: 0.78rem;"><?= date('d M Y', strtotime((string) $item['created_at'])) ?></small>
                                        <a href="<?= base_url('news-detail/' . (int) $item['id']) ?>" class="text-decoration-none text-dark fw-semibold small">
                                            <?= esc($itemJudul) ?>
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </aside>
        </div>
    </div>
</section>

<?= $this->endSection() ?>