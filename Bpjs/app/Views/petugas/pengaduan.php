<?php
/** @var array<int, array<string, mixed>> $pengaduan */
/** @var string $status_filter */
/** @var string $keyword */
/** @var string $selected_cabang */
$pengaduan       = $pengaduan ?? [];
$status_filter   = $status_filter ?? 'Semua';
$keyword         = $keyword ?? '';
$selected_cabang = $selected_cabang ?? 'SEMUA';

$filterUrl = static function (string $status) use ($keyword, $selected_cabang): string {
    $params = array_filter([
        'cabang' => $selected_cabang !== 'SEMUA' ? $selected_cabang : null,
        'status' => $status,
        'q'      => $keyword !== '' ? $keyword : null,
    ]);
    return base_url('petugas/pengaduan?' . http_build_query($params));
};
?>
<?= $this->extend('petugas/layout/main') ?>
<?= $this->section('content') ?>

<div class="glide-card">
    <div class="card-head">
        <div>
            <h2>Tiket Pengaduan & Care Center</h2>
            <div class="card-meta">Total <?= count($pengaduan) ?> tiket ditampilkan</div>
        </div>
    </div>

    <div class="filter-pills">
        <?php foreach (['Semua', 'Menunggu', 'Diproses', 'Selesai'] as $st): ?>
            <a href="<?= $filterUrl($st) ?>" class="filter-pill <?= $status_filter === $st ? 'active' : '' ?>"><?= $st ?></a>
        <?php endforeach; ?>
    </div>

    <div class="table-responsive">
        <table class="table glide-table mb-0">
            <thead>
                <tr>
                    <th>Pelapor</th>
                    <th>Kategori & Laporan</th>
                    <th>Status</th>
                    <th>Tanggapan Petugas</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($pengaduan)): ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada tiket pengaduan pada status ini.</td></tr>
                <?php else: ?>
                    <?php foreach ($pengaduan as $pg): ?>
                        <?php
                        $pillCls = 'tag-warn';
                        if (($pg['status'] ?? '') === 'Diproses') {
                            $pillCls = 'tag-indigo';
                        } elseif (($pg['status'] ?? '') === 'Selesai') {
                            $pillCls = 'tag-green';
                        }
                        ?>
                        <tr>
                            <td>
                                <div class="fw-semibold"><?= esc($pg['nama_pelapor']) ?></div>
                                <div class="text-muted" style="font-size: 10.5px;">NIK: <?= esc($pg['nik'] ?: '-') ?></div>
                            </td>
                            <td>
                                <span class="tag-pill tag-blue mb-1"><?= esc($pg['kategori']) ?></span>
                                <div><?= esc($pg['isi_pengaduan']) ?></div>
                            </td>
                            <td><span class="tag-pill <?= $pillCls ?>"><?= esc($pg['status']) ?></span></td>
                            <td class="text-muted"><?= esc($pg['tanggapan_admin'] ?: 'Belum ditanggapi') ?></td>
                            <td class="text-end">
                                <button type="button" class="btn-glide-pill" data-bs-toggle="modal" data-bs-target="#balasPtg<?= (int) $pg['id'] ?>">
                                    Tanggapi <i class="ti ti-chevron-right"></i>
                                </button>
                            </td>
                        </tr>

                        <div class="modal fade" id="balasPtg<?= (int) $pg['id'] ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content" style="border-radius: 16px;">
                                    <form action="<?= base_url('petugas/pengaduan/balas/' . (int) $pg['id']) ?>" method="POST">
                                        <?= csrf_field() ?>
                                        <div class="modal-header">
                                            <h5 class="modal-title fw-bold">Tanggapi Pengaduan</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body" style="font-size: 12.5px;">
                                            <div class="dossier-box mb-3">
                                                <strong><?= esc($pg['nama_pelapor']) ?>:</strong><br>
                                                <?= esc($pg['isi_pengaduan']) ?>
                                            </div>
                                            <div class="mb-2">
                                                <label class="form-label fw-semibold">Status Tiket</label>
                                                <select name="status" class="form-select form-select-sm">
                                                    <?php foreach (['Menunggu', 'Diproses', 'Selesai'] as $opt): ?>
                                                        <option value="<?= $opt ?>" <?= ($pg['status'] === $opt) ? 'selected' : '' ?>><?= $opt ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            <div class="mb-2">
                                                <label class="form-label fw-semibold">Jawaban Resmi</label>
                                                <textarea name="tanggapan_admin" rows="4" class="form-control form-control-sm" required><?= esc($pg['tanggapan_admin'] ?? '') ?></textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn-glide-pill" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn-glide-dark">Simpan Tanggapan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>