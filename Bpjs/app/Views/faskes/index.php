<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<?php
$jenisList = [];
foreach ($faskes ?? [] as $item) {
    if (!empty($item['jenis_faskes']) && !in_array($item['jenis_faskes'], $jenisList, true)) {
        $jenisList[] = $item['jenis_faskes'];
    }
}
?>

<!-- Header Banner -->
<section class="text-white" style="background: linear-gradient(135deg, #0252ad, #1a4f85); padding-top: 120px; padding-bottom: 60px;">
    <div class="container">
        <span class="badge bg-white text-primary rounded-pill px-3 py-2 mb-3 fw-semibold">LAYANAN FASKES</span>
        <h1 class="fw-bold mb-2">Pencarian Fasilitas Kesehatan</h1>
        <p class="mb-0 opacity-75" style="max-width: 640px;">Temukan Puskesmas, Klinik Pratama, Dokter Gigi, maupun Rumah Sakit mitra BPJS Kesehatan di sekitar Anda.</p>
    </div>
</section>

<!-- Pencarian & Daftar Faskes -->
<section class="py-5 bg-light" style="min-height: 60vh;">
    <div class="container">
        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
            <div class="row g-3 align-items-end">
                <div class="col-md-6">
                    <label for="faskesKeyword" class="form-label small fw-bold text-secondary">Cari Nama / Alamat / Kode Faskes</label>
                    <input type="text" id="faskesKeyword" class="form-control rounded-3" placeholder="Ketik nama faskes atau alamat...">
                </div>
                <div class="col-md-4">
                    <label for="faskesType" class="form-label small fw-bold text-secondary">Jenis Faskes</label>
                    <select id="faskesType" class="form-select rounded-3">
                        <option value="Semua">Semua Jenis Faskes</option>
                        <?php foreach ($jenisList as $jenis): ?>
                            <option value="<?= esc($jenis) ?>"><?= esc(ucwords($jenis)) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2 d-grid">
                    <button type="button" id="btnSearchFaskes" class="btn btn-primary-custom py-2">
                        <i class="bi bi-search me-1"></i> Cari
                    </button>
                </div>
            </div>
        </div>

        <div id="faskesResult" class="row g-4">
            <?php if (empty($faskes)): ?>
                <div class="col-12">
                    <div class="alert alert-info border-0 rounded-4 shadow-sm">Belum ada data fasilitas kesehatan yang terdaftar.</div>
                </div>
            <?php else: ?>
                <?php foreach ($faskes as $f): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 border-0 shadow-sm rounded-4 p-4">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2">
                                    <?= esc(ucwords($f['jenis_faskes'] ?? '-')) ?>
                                </span>
                                <?php if (!empty($f['kode_faskes'])): ?>
                                    <small class="text-muted fw-semibold"><?= esc(strtoupper($f['kode_faskes'])) ?></small>
                                <?php endif; ?>
                            </div>
                            <h5 class="fw-bold text-dark mt-2 mb-2"><?= esc(ucwords($f['nama_faskes'] ?? '-')) ?></h5>
                            <p class="text-muted small mb-3">
                                <i class="bi bi-geo-alt-fill text-danger me-1"></i>
                                <?= esc($f['alamat'] ?? '-') ?>
                            </p>
                            <div class="mt-auto pt-3 border-top small text-secondary">
                                <i class="bi bi-telephone-fill text-success me-1"></i>
                                <?= !empty($f['telepon']) ? esc($f['telepon']) : 'Hubungi Care Center 165' ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<?= $this->endSection() ?>

<?= $this->section('extra-js') ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const keywordInput = document.getElementById('faskesKeyword');
    const typeSelect   = document.getElementById('faskesType');
    const btnSearch    = document.getElementById('btnSearchFaskes');
    const resultBox    = document.getElementById('faskesResult');

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text ?? '';
        return div.innerHTML;
    }

    async function loadFaskes() {
        const params = new URLSearchParams({
            keyword: keywordInput.value.trim(),
            type: typeSelect.value
        });

        resultBox.innerHTML = '<div class="col-12 text-center py-4 text-muted">Mencari fasilitas kesehatan...</div>';

        try {
            const res  = await fetch('<?= base_url('faskes/search') ?>?' + params.toString());
            const data = await res.json();

            if (!Array.isArray(data) || data.length === 0) {
                resultBox.innerHTML = '<div class="col-12"><div class="alert alert-warning border-0 rounded-4 shadow-sm">Fasilitas kesehatan tidak ditemukan untuk kata kunci tersebut.</div></div>';
                return;
            }

            resultBox.innerHTML = data.map(f => `
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 p-4">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2">${escapeHtml(f.jenis_faskes || '-')}</span>
                            ${f.kode_faskes ? `<small class="text-muted fw-semibold">${escapeHtml(f.kode_faskes.toUpperCase())}</small>` : ''}
                        </div>
                        <h5 class="fw-bold text-dark mt-2 mb-2">${escapeHtml(f.nama_faskes || '-')}</h5>
                        <p class="text-muted small mb-3">
                            <i class="bi bi-geo-alt-fill text-danger me-1"></i> ${escapeHtml(f.alamat || '-')}
                        </p>
                        <div class="mt-auto pt-3 border-top small text-secondary">
                            <i class="bi bi-telephone-fill text-success me-1"></i> ${escapeHtml(f.telepon || 'Hubungi Care Center 165')}
                        </div>
                    </div>
                </div>
            `).join('');
        } catch (err) {
            resultBox.innerHTML = '<div class="col-12"><div class="alert alert-danger border-0 rounded-4">Gagal memuat data faskes. Silakan coba lagi.</div></div>';
        }
    }

    btnSearch.addEventListener('click', loadFaskes);
    typeSelect.addEventListener('change', loadFaskes);
    keywordInput.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            loadFaskes();
        }
    });
});
</script>
<?= $this->endSection() ?>