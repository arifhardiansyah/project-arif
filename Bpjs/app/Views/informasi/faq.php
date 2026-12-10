<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<section class="text-white" style="background: linear-gradient(135deg, #0252ad, #1a4f85); padding-top: 120px; padding-bottom: 60px;">
    <div class="container">
        <span class="badge bg-white text-primary rounded-pill px-3 py-2 mb-3 fw-semibold">INFORMASI PUBLIK</span>
        <h1 class="fw-bold mb-2">FAQ (Tanya Jawab)</h1>
        <p class="mb-0 opacity-75" style="max-width: 640px;">Jawaban resmi atas pertanyaan yang paling sering diajukan terkait pendaftaran, iuran, dan layanan faskes JKN-KIS.</p>
    </div>
</section>

<section class="py-5 bg-light" style="min-height: 60vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <?php if (empty($faq)): ?>
                    <div class="card border-0 shadow-sm rounded-4 p-5 text-center">
                        <h5 class="fw-bold text-dark">Belum Ada Data FAQ</h5>
                        <p class="text-muted small mb-0">Pertanyaan dan jawaban resmi belum tersedia.</p>
                    </div>
                <?php else: ?>
                    <div class="accordion" id="faqAccordion">
                        <?php foreach ($faq as $i => $item): ?>
                            <div class="accordion-item border-0 shadow-sm rounded-4 mb-3 overflow-hidden">
                                <h2 class="accordion-header" id="faqHeading<?= $item['id'] ?>">
                                    <button class="accordion-button fw-bold <?= $i > 0 ? 'collapsed' : '' ?>" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#faqCollapse<?= $item['id'] ?>"
                                            aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>">
                                        <span class="badge bg-success bg-opacity-10 text-success me-3"><?= esc($item['kategori'] ?? 'Umum') ?></span>
                                        <?= esc($item['pertanyaan']) ?>
                                    </button>
                                </h2>
                                <div id="faqCollapse<?= $item['id'] ?>" class="accordion-collapse collapse <?= $i === 0 ? 'show' : '' ?>"
                                     data-bs-parent="#faqAccordion">
                                    <div class="accordion-body text-secondary small" style="line-height: 1.8;">
                                        <?= nl2br(esc($item['jawaban'])) ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <div class="text-center mt-4">
                    <p class="text-muted small mb-2">Masih punya pertanyaan lain atau mengalami kendala?</p>
                    <a href="<?= base_url('pengaduan') ?>" class="btn btn-primary-custom rounded-pill px-4 py-2">
                        Kirim Pengaduan / Pertanyaan
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>