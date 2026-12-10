<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<section class="text-white" style="background: linear-gradient(135deg, #0252ad, #1a4f85); padding-top: 120px; padding-bottom: 60px;">
    <div class="container">
        <span class="badge bg-white text-primary rounded-pill px-3 py-2 mb-3 fw-semibold">INFORMASI PUBLIK</span>
        <h1 class="fw-bold mb-2">Regulasi Jaminan Kesehatan Nasional</h1>
        <p class="mb-0 opacity-75" style="max-width: 640px;">Kumpulan dasar hukum, Peraturan Presiden, Undang-Undang, dan Peraturan BPJS Kesehatan yang berlaku.</p>
    </div>
</section>

<section class="py-5 bg-light" style="min-height: 60vh;">
    <div class="container">
        <?php if (empty($regulasi)): ?>
            <div class="card border-0 shadow-sm rounded-4 p-5 text-center">
                <i class="bi bi-journal-text text-muted mb-3" style="font-size: 3rem;"></i>
                <h5 class="fw-bold text-dark">Belum Ada Dokumen Regulasi</h5>
                <p class="text-muted small mb-0">Data regulasi dapat ditambahkan oleh Administrator melalui menu Regulasi & FAQ.</p>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($regulasi as $r): ?>
                    <div class="col-md-6">
                        <div class="card h-100 border-0 shadow-sm rounded-4 p-4 bg-white">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2">
                                    <?= esc($r['kategori'] ?? 'Regulasi') ?>
                                </span>
                                <small class="text-muted fw-semibold"><?= esc($r['nomor_regulasi']) ?></small>
                            </div>
                            <h5 class="fw-bold text-dark mt-2 mb-2"><?= esc($r['judul']) ?></h5>
                            <p class="text-secondary small mb-0" style="line-height: 1.7;">
                                <?= nl2br(esc($r['ringkasan'])) ?>
                            </p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?= $this->endSection() ?>