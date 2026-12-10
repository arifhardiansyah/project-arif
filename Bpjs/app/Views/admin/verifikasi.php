<?php
$daftar       = isset($daftar) && is_array($daftar) ? $daftar : [];
$verifikators = isset($verifikators) && is_array($verifikators) ? $verifikators : [];
$pencetaks    = isset($pencetaks) && is_array($pencetaks) ? $pencetaks : [];
?>
<?= $this->extend('admin/layout/main') ?>
<?= $this->section('content') ?>

<div class="content-wrap">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show mb-3" role="alert" style="font-size: 12px; border-radius: 12px;">
            <?= esc((string) session()->getFlashdata('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert" style="font-size: 12px; border-radius: 12px;">
            <?= esc((string) session()->getFlashdata('error')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="panel-card">
        <div class="panel-heading mb-3 flex-wrap">
            <div>
                <h2>Verifikasi Pendaftaran, Status Iuran &amp; Pencetakan Kartu KIS</h2>
                <div class="panel-subtitle">Total <?= count($daftar) ?> pendaftar JKN. Pelunasan iuran &amp; aktivasi KIS berjalan otomatis via Payment Gateway.</div>
            </div>
            <span class="status-pill"><i class="ti ti-shield-check"></i> Pelunasan Otomatis Gateway</span>
        </div>

        <div class="table-responsive">
            <table class="table table-vcenter card-table mb-0" style="font-size: 12px;">
                <thead>
                    <tr>
                        <th>Pendaftar &amp; No. Kartu KIS</th>
                        <th>Kelas &amp; Tgl Daftar</th>
                        <th>1. Verifikasi</th>
                        <th>2. Status Iuran (Otomatis)</th>
                        <th>3. Kartu Fisik</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($daftar)): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada data pendaftar JKN.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($daftar as $row): ?>
                            <?php
                            $nik          = (string) $row['nik_pendaftar'];
                            $modalId      = 'm_' . preg_replace('/[^a-zA-Z0-9]/', '', $nik);
                            $verif        = $row['verifikasi'] ?? null;
                            $bayar        = $row['pembayaran'] ?? null;
                            $cetak        = $row['cetak'] ?? null;
                            $isAcc        = $verif && ($verif['status_verifikasi'] ?? '') === 'diterima';
                            $isAktif      = !empty($row['is_aktif']);
                            $isMenunggak  = !empty($row['is_menunggak']);
                            $isMasaTunggu = !empty($row['is_masa_tunggu']);
                            $tglBisa      = (string) ($row['tgl_bisa_bayar'] ?? '');
                            $lunasSampai  = (string) ($row['lunas_sampai_label'] ?? '');
                            $periodeBln   = (string) ($bayar['periode_bulan'] ?? '');
                            ?>
                            <tr>
                                <td>
                                    <div class="fw-bold"><?= esc(ucwords((string) $row['nama_pendaftar'])) ?></div>
                                    <div class="text-muted" style="font-size: 11px;">NIK: <?= esc($nik) ?></div>
                                    <div class="text-primary fw-semibold" style="font-size: 11px;">No. KIS: <?= esc((string) $row['no_kartu_bpjs']) ?></div>
                                </td>
                                <td>
                                    <span class="badge bg-info-subtle text-info">Kelas <?= esc(strtoupper((string) $row['kelas_rawat'])) ?></span>
                                    <div class="text-muted mt-1" style="font-size: 11px;"><?= !empty($row['tgl_daftar']) ? date('d M Y', strtotime((string) $row['tgl_daftar'])) : '-' ?></div>
                                </td>
                                <td>
                                    <?php if (!$verif): ?>
                                        <span class="badge bg-warning-subtle text-warning">Belum Diverifikasi</span>
                                    <?php elseif ($isAcc): ?>
                                        <span class="badge bg-success-subtle text-success">Diterima</span>
                                        <div class="text-muted" style="font-size: 10px;">Oleh: <?= esc(ucwords((string) ($verif['nama_petugas'] ?? '-'))) ?></div>
                                    <?php else: ?>
                                        <span class="badge bg-danger-subtle text-danger">Ditolak</span>
                                        <div class="text-muted" style="font-size: 10px;"><?= esc((string) ($verif['keterangan_verifikasi'] ?? '-')) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!$isAcc || !$bayar): ?>
                                        <span class="badge bg-secondary-subtle text-secondary">Belum Terbit</span>
                                    <?php elseif ($isMenunggak): ?>
                                        <span class="badge bg-danger-subtle text-danger">Nonaktif (Menunggak)</span>
                                        <div class="text-muted" style="font-size: 10px;">
                                            <?= esc((string) $bayar['kode_iuran']) ?><?= $periodeBln !== '' ? (' &bull; ' . esc($periodeBln)) : '' ?>
                                        </div>
                                    <?php elseif ($isMasaTunggu): ?>
                                        <span class="badge bg-info-subtle text-info">Masa Tunggu H+14</span>
                                        <div class="text-muted" style="font-size: 10px;">
                                            Bayar mulai: <?= $tglBisa !== '' ? date('d M Y', strtotime($tglBisa)) : '-' ?>
                                        </div>
                                    <?php elseif ($isAktif): ?>
                                        <span class="badge bg-success-subtle text-success">Lunas (KIS Aktif)</span>
                                        <div class="text-muted" style="font-size: 10px;">
                                            <?= $lunasSampai !== '' ? ('Lunas s.d. ' . esc($lunasSampai)) : esc((string) $bayar['kode_iuran']) ?>
                                        </div>
                                    <?php else: ?>
                                        <span class="badge bg-warning-subtle text-warning">Menunggu Bayar Gateway</span>
                                        <div class="text-muted" style="font-size: 10px;">
                                            <?= esc((string) $bayar['kode_iuran']) ?><?= $periodeBln !== '' ? (' &bull; ' . esc($periodeBln)) : '' ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!$cetak): ?>
                                        <span class="badge bg-secondary-subtle text-secondary"><?= $isAktif ? 'Siap Cetak' : 'Belum Dicetak' ?></span>
                                    <?php else: ?>
                                        <span class="badge bg-primary-subtle text-primary"><?= esc(ucwords((string) $cetak['status_cetak'])) ?></span>
                                        <div class="text-muted" style="font-size: 10px;">
                                            <?= !empty($cetak['tgl_cetak']) ? date('d M Y', strtotime((string) $cetak['tgl_cetak'])) : '-' ?> &bull; <?= esc(ucwords((string) ($cetak['nama_petugas'] ?? '-'))) ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end" style="white-space: nowrap;">
                                    <?php if (!$isAcc): ?>
                                        <button type="button" class="btn btn-sm btn-outline-primary px-2 py-1"
                                                data-bs-toggle="modal" data-bs-target="#verifModal<?= esc($modalId) ?>"
                                                style="font-size: 11px; border-radius: 6px;">
                                            Verifikasi
                                        </button>
                                    <?php endif; ?>

                                    <?php if ($isAktif && !$cetak): ?>
                                        <button type="button" class="btn btn-sm btn-primary px-2 py-1"
                                                data-bs-toggle="modal" data-bs-target="#cetakModal<?= esc($modalId) ?>"
                                                style="font-size: 11px; border-radius: 6px;">
                                            Cetak Kartu
                                        </button>
                                    <?php elseif ($cetak): ?>
                                        <button type="button" class="btn btn-sm btn-outline-success px-2 py-1"
                                                data-bs-toggle="modal" data-bs-target="#updateCetakModal<?= esc($modalId) ?>"
                                                style="font-size: 11px; border-radius: 6px;">
                                            Update Kartu
                                        </button>
                                    <?php elseif ($isAcc && !$isAktif): ?>
                                        <span class="badge bg-light text-muted border">Menunggu Bayar Peserta</span>
                                    <?php endif; ?>
                                </td>
                            </tr>

                            <!-- Modal Verifikasi Pendaftaran -->
                            <?php if (!$isAcc): ?>
                                <div class="modal fade" id="verifModal<?= esc($modalId) ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content" style="border-radius: 16px;">
                                            <form action="<?= base_url('admin/verifikasi/proses') ?>" method="POST">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="nik_pendaftar" value="<?= esc($nik) ?>">
                                                <div class="modal-header">
                                                    <h5 class="modal-title fw-bold" style="font-size: 15px;">Verifikasi Pendaftaran JKN</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body" style="font-size: 12px;">
                                                    <div class="p-2 bg-light rounded mb-3">
                                                        <strong><?= esc(ucwords((string) $row['nama_pendaftar'])) ?></strong><br>
                                                        NIK: <?= esc($nik) ?> &bull; No. KIS: <?= esc((string) $row['no_kartu_bpjs']) ?>
                                                    </div>
                                                    <div class="mb-2">
                                                        <label class="form-label fw-bold">Petugas Verifikator</label>
                                                        <select name="id_petugas_verifikator" class="form-select form-select-sm" required>
                                                            <?php foreach ($verifikators as $vp): ?>
                                                                <option value="<?= esc((string) $vp['id_petugas']) ?>"><?= esc(ucwords((string) $vp['nama_petugas'])) ?> (<?= esc((string) $vp['id_petugas']) ?>)</option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                    <div class="mb-2">
                                                        <label class="form-label fw-bold">Status Verifikasi</label>
                                                        <select name="status_verifikasi" class="form-select form-select-sm" required>
                                                            <option value="diterima">Diterima (Terbitkan Tagihan Resmi H+14)</option>
                                                            <option value="ditolak">Ditolak</option>
                                                        </select>
                                                    </div>
                                                    <div class="mb-2">
                                                        <label class="form-label fw-bold">Keterangan / Catatan (Opsional)</label>
                                                        <textarea name="keterangan_verifikasi" rows="3" class="form-control form-control-sm" placeholder="Contoh: Dokumen KK dan NIK valid..."></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-primary btn-sm">Simpan Verifikasi</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <!-- Modal Cetak Kartu Baru -->
                            <?php if ($isAktif && !$cetak): ?>
                                <div class="modal fade" id="cetakModal<?= esc($modalId) ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content" style="border-radius: 16px;">
                                            <form action="<?= base_url('admin/verifikasi/cetak') ?>" method="POST">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="nik_pendaftar" value="<?= esc($nik) ?>">
                                                <div class="modal-header">
                                                    <h5 class="modal-title fw-bold" style="font-size: 15px;">Proses Pencetakan Kartu KIS</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body" style="font-size: 12px;">
                                                    <div class="mb-2">
                                                        <label class="form-label fw-bold">Petugas Pencetak</label>
                                                        <select name="id_petugas_pencetak" class="form-select form-select-sm" required>
                                                            <?php foreach ($pencetaks as $pc): ?>
                                                                <option value="<?= esc((string) $pc['id_petugas']) ?>"><?= esc(ucwords((string) $pc['nama_petugas'])) ?> (<?= esc((string) $pc['id_petugas']) ?>)</option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                    <div class="mb-2">
                                                        <label class="form-label fw-bold">Status Awal Kartu</label>
                                                        <select name="status_cetak" class="form-select form-select-sm" required>
                                                            <option value="dicetak">Dicetak</option>
                                                            <option value="dikirim via kurir">Dikirim via Kurir</option>
                                                            <option value="diterima peserta">Diterima Peserta</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-primary btn-sm">Simpan Pencetakan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <!-- Modal Update Status Pengiriman Kartu -->
                            <?php if ($cetak): ?>
                                <div class="modal fade" id="updateCetakModal<?= esc($modalId) ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content" style="border-radius: 16px;">
                                            <form action="<?= base_url('admin/verifikasi/update-cetak/' . urlencode((string) $cetak['id_cetak'])) ?>" method="POST">
                                                <?= csrf_field() ?>
                                                <div class="modal-header">
                                                    <h5 class="modal-title fw-bold" style="font-size: 15px;">Update Status Kartu KIS Fisik</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body" style="font-size: 12px;">
                                                    <div class="mb-2">
                                                        <label class="form-label fw-bold">Status Terbaru</label>
                                                        <select name="status_cetak" class="form-select form-select-sm" required>
                                                            <?php foreach (['dicetak', 'dikirim via kurir', 'diterima peserta'] as $st): ?>
                                                                <option value="<?= esc($st) ?>" <?= ($cetak['status_cetak'] === $st) ? 'selected' : '' ?>>
                                                                    <?= esc(ucwords($st)) ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-success btn-sm">Perbarui Status</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>