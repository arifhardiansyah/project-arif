<?php
/** @var string $nama_lengkap */
/** @var string $nik */
/** @var bool $has_table */
/** @var array<string, mixed>|null $hasil_terakhir */
/** @var array<int, array<string, mixed>> $riwayat */
$nama_lengkap   = $nama_lengkap ?? 'Peserta';
$nik            = $nik ?? '-';
$has_table      = !empty($has_table);
$hasil_terakhir = $hasil_terakhir ?? null;
$riwayat        = $riwayat ?? [];
?>
<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<section class="text-white" style="background: linear-gradient(135deg, #0252ad, #1a4f85); padding-top: 115px; padding-bottom: 45px;">
    <div class="container">
        <span class="badge bg-white text-primary rounded-pill px-3 py-2 mb-2 fw-semibold">FITUR MOBILE JKN</span>
        <h2 class="fw-bold mb-1">Skrining Riwayat Kesehatan</h2>
        <p class="mb-0 small opacity-75">Deteksi dini potensi risiko Diabetes Mellitus, Hipertensi, Ginjal Kronis, dan Penyakit Jantung Koroner.</p>
    </div>
</section>

<section class="py-5 bg-light" style="min-height: 75vh;">
    <div class="container">

        <?php if (!$has_table): ?>
            <div class="alert alert-warning rounded-4 border-0 shadow-sm mb-4 small">
                <strong>Info Database:</strong> Tabel <code>skrining_kesehatan</code> belum dibuat. Jalankan perintah <code>php spark migrate</code> di terminal terlebih dahulu.
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4">
                <i class="bi bi-check-circle-fill me-2"></i><?= esc((string) session()->getFlashdata('success')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4">
                <i class="bi bi-exclamation-triangle-fill me-2"></i><?= esc((string) session()->getFlashdata('error')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <!-- KIRI: Form Kuesioner Skrining -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
                    <h5 class="fw-bold text-dark mb-1">Formulir Skrining Mandiri</h5>
                    <p class="text-muted small mb-4">Peserta: <strong><?= esc($nama_lengkap) ?></strong> (NIK: <?= esc($nik) ?>)</p>

                    <form action="<?= base_url('dashboard/skrining') ?>" method="POST">
                        <?= csrf_field() ?>

                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small">Berat Badan (kg)</label>
                                <input type="number" step="0.1" name="berat_badan" id="inBerat" class="form-control" value="<?= esc(old('berat_badan') ?? '65') ?>" min="20" max="250" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small">Tinggi Badan (cm)</label>
                                <input type="number" step="0.1" name="tinggi_badan" id="inTinggi" class="form-control" value="<?= esc(old('tinggi_badan') ?? '168') ?>" min="100" max="240" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small">Estimasi IMT</label>
                                <input type="text" id="outImtPreview" class="form-control bg-light fw-bold text-primary" readonly value="-">
                            </div>
                        </div>

                        <h6 class="fw-bold text-dark mb-2 small text-uppercase">Kuesioner Faktor Risiko Penyakit Kronis</h6>
                        <p class="text-muted small mb-3">Centang pernyataan yang sesuai dengan kondisi Anda atau riwayat keluarga inti:</p>

                        <div class="d-flex flex-column gap-2 mb-4 small">
                            <label class="p-3 rounded-3 border bg-light d-flex align-items-start gap-2" style="cursor: pointer;">
                                <input type="checkbox" class="form-check-input mt-1" name="riwayat_diabetes" value="1">
                                <span>Memiliki riwayat <strong>Diabetes Mellitus</strong> (kencing manis) atau sering merasa sangat haus &amp; sering buang air kecil.</span>
                            </label>
                            <label class="p-3 rounded-3 border bg-light d-flex align-items-start gap-2" style="cursor: pointer;">
                                <input type="checkbox" class="form-check-input mt-1" name="riwayat_hipertensi" value="1">
                                <span>Memiliki riwayat <strong>Hipertensi</strong> (tekanan darah tinggi &ge; 140/90 mmHg) pada diri sendiri atau orang tua.</span>
                            </label>
                            <label class="p-3 rounded-3 border bg-light d-flex align-items-start gap-2" style="cursor: pointer;">
                                <input type="checkbox" class="form-check-input mt-1" name="riwayat_jantung" value="1">
                                <span>Memiliki riwayat <strong>Penyakit Jantung Koroner</strong> / sering mengalami nyeri dada atau sesak saat beraktivitas.</span>
                            </label>
                            <label class="p-3 rounded-3 border bg-light d-flex align-items-start gap-2" style="cursor: pointer;">
                                <input type="checkbox" class="form-check-input mt-1" name="riwayat_ginjal" value="1">
                                <span>Memiliki riwayat gangguan <strong>Ginjal Kronis</strong> atau bengkak pada kaki/wajah tanpa sebab jelas.</span>
                            </label>
                            <label class="p-3 rounded-3 border bg-light d-flex align-items-start gap-2" style="cursor: pointer;">
                                <input type="checkbox" class="form-check-input mt-1" name="kebiasaan_merokok" value="1">
                                <span>Memiliki kebiasaan <strong>merokok aktif</strong> atau sering terpapar asap rokok setiap hari.</span>
                            </label>
                            <label class="p-3 rounded-3 border bg-light d-flex align-items-start gap-2" style="cursor: pointer;">
                                <input type="checkbox" class="form-check-input mt-1" name="kurang_aktivitas" value="1">
                                <span>Aktivitas fisik / olahraga rutin <strong>kurang dari 150 menit per minggu</strong>.</span>
                            </label>
                        </div>

                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <a href="<?= base_url('dashboard') ?>" class="btn btn-outline-secondary rounded-pill px-4 btn-sm fw-semibold">&larr; Kembali</a>
                            <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold">
                                <i class="bi bi-heart-pulse me-1"></i> Hitung &amp; Simpan Hasil Skrining
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- KANAN: Hasil Skrining Terakhir & Riwayat -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
                    <h6 class="fw-bold text-dark mb-3">Hasil Skrining Terakhir</h6>
                    <?php if (!$hasil_terakhir): ?>
                        <div class="text-center py-4 text-muted small">
                            <i class="bi bi-clipboard2-pulse fs-1 d-block mb-2 opacity-50"></i>
                            Anda belum pernah mengisi Skrining Riwayat Kesehatan. Silakan lengkapi formulir di samping.
                        </div>
                    <?php else: ?>
                        <?php
                        $tk       = (string) ($hasil_terakhir['tingkat_risiko'] ?? 'Risiko Rendah');
                        $badgeCls = $tk === 'Risiko Tinggi' ? 'bg-danger' : ($tk === 'Risiko Sedang' ? 'bg-warning text-dark' : 'bg-success');
                        ?>
                        <div class="p-3 rounded-4 border bg-light mb-3 text-center">
                            <span class="badge <?= $badgeCls ?> rounded-pill px-3 py-2 mb-2"><?= esc($tk) ?></span>
                            <div class="fs-4 fw-bold text-dark">Skor Risiko: <?= (int) $hasil_terakhir['skor_risiko'] ?></div>
                            <div class="small text-muted">
                                IMT: <strong><?= esc((string) $hasil_terakhir['imt']) ?></strong>
                                (<?= esc((string) $hasil_terakhir['berat_badan']) ?> kg / <?= esc((string) $hasil_terakhir['tinggi_badan']) ?> cm)
                            </div>
                        </div>
                        <p class="small text-secondary mb-3" style="line-height: 1.65;">
                            <strong>Rekomendasi:</strong> <?= esc((string) $hasil_terakhir['rekomendasi']) ?>
                        </p>
                        <div class="d-grid">
                            <a href="<?= base_url('dashboard/antrean') ?>" class="btn btn-outline-primary btn-sm rounded-pill fw-semibold">
                                <i class="bi bi-calendar2-plus me-1"></i> Daftar Konsultasi di Antrean Online FKTP
                            </a>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if (!empty($riwayat)): ?>
                    <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                        <h6 class="fw-bold text-dark mb-3">Riwayat Skrining (<?= count($riwayat) ?>)</h6>
                        <div class="d-flex flex-column gap-2 small">
                            <?php foreach (array_slice($riwayat, 0, 5) as $rw): ?>
                                <div class="p-2 px-3 rounded-3 border bg-light d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="fw-bold text-dark"><?= esc((string) $rw['tingkat_risiko']) ?> (Skor <?= (int) $rw['skor_risiko'] ?>)</div>
                                        <div class="text-muted" style="font-size: 0.75rem;">IMT <?= esc((string) $rw['imt']) ?> &bull; <?= date('d M Y H:i', strtotime((string) $rw['tgl_skrining'])) ?></div>
                                    </div>
                                    <i class="bi bi-check-circle-fill text-success"></i>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const bb  = document.getElementById('inBerat');
    const tb  = document.getElementById('inTinggi');
    const out = document.getElementById('outImtPreview');

    function calcImt() {
        const w = parseFloat(bb.value) || 0;
        const h = (parseFloat(tb.value) || 0) / 100;
        if (w > 0 && h > 0) {
            const val = (w / (h * h)).toFixed(1);
            out.value = val + (val < 18.5 ? ' (Kurus)' : (val < 25 ? ' (Normal)' : (val < 27 ? ' (Gemuk)' : ' (Obesitas)')));
        } else {
            out.value = '-';
        }
    }
    bb.addEventListener('input', calcImt);
    tb.addEventListener('input', calcImt);
    calcImt();
});
</script>
<?= $this->endSection() ?>