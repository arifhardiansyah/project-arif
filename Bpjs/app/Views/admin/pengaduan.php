<?php
/** @var array<int, array<string, mixed>> $pengaduan */
$pengaduan = isset($pengaduan) && is_array($pengaduan) ? $pengaduan : [];
?>
<?= $this->extend('admin/layout/main') ?>
<?= $this->section('content') ?>

<div class="content-wrap">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show mb-3" role="alert" style="font-size: 12px; border-radius: 12px;">
            <?= esc((string) session()->getFlashdata('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert" style="font-size: 12px; border-radius: 12px;">
            <?= esc((string) session()->getFlashdata('error')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    <?php endif; ?>

    <div class="panel-card">
        <div class="panel-heading mb-3 flex-wrap">
            <div>
                <h2>Daftar Tiket Pengaduan &amp; Whistleblowing</h2>
                <div class="panel-subtitle">Total <?= count($pengaduan) ?> laporan masuk dari peserta &amp; masyarakat</div>
            </div>
            <span class="status-pill"><i class="ti ti-headset" aria-hidden="true"></i> Care Center 165</span>
        </div>

        <div class="table-responsive">
            <table class="table table-vcenter card-table mb-0" style="font-size: 12px;">
                <thead>
                    <tr>
                        <th>Pelapor &amp; Tanggal</th>
                        <th>Kategori</th>
                        <th>Isi Laporan &amp; Tanggapan</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($pengaduan)): ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada tiket pengaduan yang masuk.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($pengaduan as $pg): ?>
                            <?php
                            $pgId   = (int) ($pg['id'] ?? 0);
                            $status = (string) ($pg['status'] ?? 'Menunggu');
                            $cls    = 'bg-warning-subtle';
                            if ($status === 'Diproses') {
                                $cls = 'bg-info-subtle';
                            } elseif ($status === 'Selesai') {
                                $cls = 'bg-success-subtle';
                            }
                            ?>
                            <tr>
                                <td style="min-width: 170px;">
                                    <div class="fw-bold"><?= esc((string) ($pg['nama_pelapor'] ?? '-')) ?></div>
                                    <div class="text-muted" style="font-size: 11px;">NIK: <?= esc((string) ($pg['nik'] ?: '-')) ?></div>
                                    <div class="text-muted" style="font-size: 10.5px;">
                                        <?= !empty($pg['created_at']) ? date('d M Y H:i', strtotime((string) $pg['created_at'])) : '-' ?>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-secondary-subtle"><?= esc((string) ($pg['kategori'] ?? 'Umum')) ?></span>
                                </td>
                                <td style="max-width: 360px;">
                                    <div class="text-dark mb-1"><?= esc((string) ($pg['isi_pengaduan'] ?? '')) ?></div>
                                    <?php if (!empty($pg['tanggapan_admin'])): ?>
                                        <div class="p-2 bg-light border-start border-3 border-primary rounded-2" style="font-size: 11px;">
                                            <strong class="text-primary d-block">Tanggapan:</strong>
                                            <?= esc((string) $pg['tanggapan_admin']) ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge <?= $cls ?>"><?= esc($status) ?></span>
                                </td>
                                <td class="text-end" style="white-space: nowrap;">
                                    <button type="button"
                                            class="btn btn-sm btn-outline-primary px-2 py-1"
                                            data-bs-toggle="modal"
                                            data-bs-target="#balasPengaduanModal<?= $pgId ?>"
                                            style="font-size: 11px; border-radius: 6px;">
                                        Tanggapi
                                    </button>
                                    <form action="<?= base_url('admin/pengaduan/delete/' . $pgId) ?>"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus tiket pengaduan dari <?= esc((string) ($pg['nama_pelapor'] ?? 'pelapor'), 'js') ?>?')">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger px-2 py-1" style="font-size: 11px; border-radius: 6px;">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>

                            <!-- Modal Balas Pengaduan -->
                            <div class="modal fade" id="balasPengaduanModal<?= $pgId ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content" style="border-radius: 16px;">
                                        <form action="<?= base_url('admin/pengaduan/balas/' . $pgId) ?>" method="POST">
                                            <?= csrf_field() ?>
                                            <div class="modal-header">
                                                <h5 class="modal-title fw-bold" style="font-size: 15px;">Tanggapi Tiket Pengaduan #<?= $pgId ?></h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                            </div>
                                            <div class="modal-body" style="font-size: 12px;">
                                                <div class="p-2 bg-light rounded mb-3">
                                                    <strong><?= esc((string) ($pg['nama_pelapor'] ?? '-')) ?></strong>
                                                    (<?= esc((string) ($pg['kategori'] ?? 'Umum')) ?>)<br>
                                                    <span class="text-secondary"><?= esc((string) ($pg['isi_pengaduan'] ?? '')) ?></span>
                                                </div>
                                                <div class="mb-2">
                                                    <label for="statusPg<?= $pgId ?>" class="form-label fw-bold">Status Tiket</label>
                                                    <select id="statusPg<?= $pgId ?>" name="status" class="form-select form-select-sm" required>
                                                        <?php foreach (['Menunggu', 'Diproses', 'Selesai'] as $st): ?>
                                                            <option value="<?= esc($st) ?>" <?= $status === $st ? 'selected' : '' ?>><?= esc($st) ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                                <div class="mb-2">
                                                    <label for="balasPg<?= $pgId ?>" class="form-label fw-bold">Tanggapan Resmi</label>
                                                    <textarea id="balasPg<?= $pgId ?>" name="tanggapan_admin" rows="4" class="form-control form-control-sm" required placeholder="Tulis tanggapan atau tindak lanjut untuk peserta..."><?= esc((string) ($pg['tanggapan_admin'] ?? '')) ?></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-primary btn-sm">Simpan Tanggapan</button>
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
</div>

<?= $this->endSection() ?>