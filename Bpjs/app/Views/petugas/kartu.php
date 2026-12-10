<?php
$daftar          = isset($daftar) && is_array($daftar) ? $daftar : [];
$pencetaks       = isset($pencetaks) && is_array($pencetaks) ? $pencetaks : [];
$status_filter   = (string) ($status_filter ?? 'Semua');
$keyword         = (string) ($keyword ?? '');
$search_by       = (string) ($search_by ?? 'all');
$selected_cabang = (string) ($selected_cabang ?? 'SEMUA');

$filterUrl = static function (string $status) use ($keyword, $search_by, $selected_cabang): string {
    $params = array_filter([
        'cabang' => $selected_cabang !== 'SEMUA' ? $selected_cabang : null,
        'status' => $status,
        'q'      => $keyword !== '' ? $keyword : null,
        'by'     => $search_by !== 'all' ? $search_by : null,
    ]);
    return base_url('petugas/kartu?' . http_build_query($params));
};
?>
<?= $this->extend('petugas/layout/main') ?>
<?= $this->section('content') ?>

<div class="glide-card">
    <div class="card-head">
        <div>
            <h2>Pencetakan &amp; Pengiriman Kartu Fisik (KIS)</h2>
            <div class="card-meta">Khusus peserta JKN-KIS yang berstatus aktif tanpa tunggakan iuran</div>
        </div>
        <button type="button" class="btn-glide-outline" data-bs-toggle="modal" data-bs-target="#petugasReportModal">
            <i class="ti ti-file-analytics text-primary"></i>
            <span>Laporan Kartu</span>
        </button>
    </div>

    <div class="filter-pills">
        <?php
        $kartuFilters = [
            'Semua'             => 'Semua Peserta Aktif',
            'siap cetak'        => 'Siap Cetak',
            'dicetak'           => 'Dicetak',
            'dikirim via kurir' => 'Dikirim Kurir',
            'diterima peserta'  => 'Diterima Peserta',
        ];
        foreach ($kartuFilters as $val => $lbl):
        ?>
            <a href="<?= esc($filterUrl($val)) ?>" class="filter-pill <?= $status_filter === $val ? 'active' : '' ?>"><?= esc($lbl) ?></a>
        <?php endforeach; ?>
    </div>

    <!-- Pencarian Khusus NIK / Nama / No. KIS -->
    <form method="GET" action="<?= base_url('petugas/kartu') ?>" class="row g-2 align-items-center mb-3 p-2 rounded-3" style="background: #f8f9fb; border: 1px solid #e5e7eb;">
        <?php if ($selected_cabang !== 'SEMUA'): ?>
            <input type="hidden" name="cabang" value="<?= esc($selected_cabang) ?>">
        <?php endif; ?>
        <input type="hidden" name="status" value="<?= esc($status_filter) ?>">

        <div class="col-md-3">
            <select name="by" id="kartuSearchBy" class="form-select form-select-sm" aria-label="Cari berdasarkan">
                <option value="all" <?= $search_by === 'all' ? 'selected' : '' ?>>Semua (NIK, Nama, No. KIS)</option>
                <option value="nik" <?= $search_by === 'nik' ? 'selected' : '' ?>>Berdasarkan NIK</option>
                <option value="nama" <?= $search_by === 'nama' ? 'selected' : '' ?>>Berdasarkan Nama</option>
                <option value="kode" <?= $search_by === 'kode' ? 'selected' : '' ?>>Berdasarkan No. KIS</option>
            </select>
        </div>

        <div class="col-md-6">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-white text-muted"><i class="ti ti-search"></i></span>
                <input type="search"
                       id="kartuInlineSearch"
                       name="q"
                       value="<?= esc($keyword) ?>"
                       class="form-control"
                       placeholder="Ketik NIK 16 digit, Nama Peserta, atau No. KIS...">
            </div>
        </div>

        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn-glide-dark flex-grow-1 justify-content-center" style="height: 31px;">
                <i class="ti ti-search"></i> Cari
            </button>
            <?php if ($keyword !== '' || $search_by !== 'all'): ?>
                <a href="<?= base_url('petugas/kartu?' . http_build_query(array_filter([
                    'cabang' => $selected_cabang !== 'SEMUA' ? $selected_cabang : null,
                    'status' => $status_filter,
                ]))) ?>" class="btn-glide-pill" style="height: 31px;">
                    Reset
                </a>
            <?php endif; ?>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table glide-table mb-0" id="kartuTable">
            <thead>
                <tr>
                    <th>Peserta &amp; No. KIS</th>
                    <th>Cabang &amp; Alamat Pengiriman</th>
                    <th>Status Logistik</th>
                    <th class="text-end">Tindakan</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($daftar)): ?>
                    <tr><td colspan="4" class="text-center text-muted py-4">Belum ada peserta aktif pada filter kartu ini.</td></tr>
                <?php else: ?>
                    <?php foreach ($daftar as $row): ?>
                        <?php
                        $nik   = (string) ($row['nik_pendaftar'] ?? '-');
                        $nama  = ucwords((string) ($row['nama_pendaftar'] ?? '-'));
                        $noKis = (string) ($row['no_kartu_bpjs'] ?? '-');
                        $mid   = 'krt_' . preg_replace('/[^a-zA-Z0-9]/', '', $nik);
                        $cetak = $row['cetak'] ?? null;
                        $sc    = (string) ($cetak['status_cetak'] ?? '');
                        ?>
                        <tr class="kartu-row"
                            data-nik="<?= esc(strtolower($nik)) ?>"
                            data-nama="<?= esc(strtolower($nama)) ?>"
                            data-kode="<?= esc(strtolower($noKis)) ?>">
                            <td>
                                <div class="fw-semibold"><?= esc($nama) ?></div>
                                <div class="text-primary fw-semibold" style="font-size: 11px;">No. KIS: <?= esc($noKis) ?></div>
                                <div class="text-muted" style="font-size: 10.5px;">NIK: <?= esc($nik) ?> &middot; HP: <?= esc((string) ($row['no_hp'] ?? '-')) ?></div>
                            </td>
                            <td style="max-width: 300px;">
                                <span class="tag-pill tag-gray mb-1"><?= esc((string) ($row['nama_cabang'] ?? '-')) ?></span>
                                <div><?= esc((string) ($row['alamat_lengkap'] ?? '-')) ?></div>
                            </td>
                            <td>
                                <?php if (!$cetak): ?>
                                    <span class="tag-pill tag-warn">Siap Cetak</span>
                                <?php elseif ($sc === 'diterima peserta'): ?>
                                    <span class="tag-pill tag-green">Diterima Peserta</span>
                                <?php elseif ($sc === 'dikirim via kurir'): ?>
                                    <span class="tag-pill tag-indigo">Dikirim via Kurir</span>
                                <?php else: ?>
                                    <span class="tag-pill tag-blue">Dicetak</span>
                                <?php endif; ?>
                                <?php if ($cetak): ?>
                                    <div class="text-muted" style="font-size: 10.5px;">
                                        <?= !empty($cetak['tgl_cetak']) ? date('d M Y', strtotime((string) $cetak['tgl_cetak'])) : '-' ?> &middot; <?= esc(ucwords((string) ($cetak['nama_petugas'] ?? '-'))) ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td class="text-end" style="white-space: nowrap;">
                                <?php if (!$cetak): ?>
                                    <button type="button" class="btn-glide-dark" data-bs-toggle="modal" data-bs-target="#cetakModal<?= esc($mid) ?>">
                                        <i class="ti ti-printer"></i> Proses Cetak
                                    </button>
                                <?php else: ?>
                                    <button type="button" class="btn-glide-pill" data-bs-toggle="modal" data-bs-target="#updCetakModal<?= esc($mid) ?>">
                                        <i class="ti ti-truck-delivery"></i> Update Logistik
                                    </button>
                                <?php endif; ?>
                            </td>
                        </tr>

                        <?php if (!$cetak): ?>
                            <div class="modal fade" id="cetakModal<?= esc($mid) ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content" style="border-radius: 16px;">
                                        <form action="<?= base_url('petugas/cetak-kartu') ?>" method="POST">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="nik_pendaftar" value="<?= esc($nik) ?>">
                                            <div class="modal-header">
                                                <h5 class="modal-title fw-bold">Proses Cetak Kartu KIS Fisik</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body" style="font-size: 12.5px;">
                                                <div class="dossier-box mb-3">
                                                    <strong><?= esc($nama) ?></strong> (<?= esc((string) ($row['nama_cabang'] ?? '-')) ?>)<br>
                                                    No. KIS: <span class="text-primary fw-bold"><?= esc($noKis) ?></span><br>
                                                    Kirim ke: <?= esc((string) ($row['alamat_lengkap'] ?? '-')) ?>
                                                </div>
                                                <div class="mb-2">
                                                    <label class="form-label fw-semibold">Petugas Pencetak</label>
                                                    <select name="id_petugas_pencetak" class="form-select form-select-sm" required>
                                                        <?php if (empty($pencetaks)): ?>
                                                            <option value="" disabled selected>Data petugas cetak kosong di tabel petugas</option>
                                                        <?php else: ?>
                                                            <?php foreach ($pencetaks as $pc): ?>
                                                                <option value="<?= esc((string) $pc['id_petugas']) ?>"><?= esc(ucwords((string) $pc['nama_petugas'])) ?> (<?= esc((string) $pc['id_petugas']) ?>)</option>
                                                            <?php endforeach; ?>
                                                        <?php endif; ?>
                                                    </select>
                                                </div>
                                                <div class="mb-2">
                                                    <label class="form-label fw-semibold">Status Awal Logistik</label>
                                                    <select name="status_cetak" class="form-select form-select-sm" required>
                                                        <option value="dicetak">Dicetak</option>
                                                        <option value="dikirim via kurir">Dikirim via Kurir</option>
                                                        <option value="diterima peserta">Diterima Peserta</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn-glide-pill" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn-glide-dark">Catat Cetak</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="modal fade" id="updCetakModal<?= esc($mid) ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content" style="border-radius: 16px;">
                                        <form action="<?= base_url('petugas/update-cetak/' . urlencode((string) $cetak['id_cetak'])) ?>" method="POST">
                                            <?= csrf_field() ?>
                                            <div class="modal-header">
                                                <h5 class="modal-title fw-bold">Perbarui Status Pengiriman KIS</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body" style="font-size: 12.5px;">
                                                <label class="form-label fw-semibold">Tahapan Logistik Kartu</label>
                                                <select name="status_cetak" class="form-select form-select-sm" required>
                                                    <?php foreach (['dicetak', 'dikirim via kurir', 'diterima peserta'] as $st): ?>
                                                        <option value="<?= esc($st) ?>" <?= $sc === $st ? 'selected' : '' ?>><?= esc(ucwords($st)) ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn-glide-pill" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn-glide-dark">Simpan Status</button>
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
<?= $this->endSection() ?>

<?= $this->section('extra-js') ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const input    = document.getElementById('kartuInlineSearch');
    const bySelect = document.getElementById('kartuSearchBy');
    const rows     = Array.from(document.querySelectorAll('#kartuTable tbody tr.kartu-row'));
    if (!input || rows.length === 0) return;

    function filterRows() {
        const q  = input.value.trim().toLowerCase();
        const by = bySelect ? bySelect.value : 'all';
        rows.forEach(function (tr) {
            const nik  = tr.getAttribute('data-nik') || '';
            const nama = tr.getAttribute('data-nama') || '';
            const kode = tr.getAttribute('data-kode') || '';
            let ok = true;
            if (q !== '') {
                if (by === 'nik') {
                    ok = nik.includes(q.replace(/[^0-9]/g, '') || q);
                } else if (by === 'nama') {
                    ok = nama.includes(q);
                } else if (by === 'kode') {
                    ok = kode.includes(q);
                } else {
                    ok = nik.includes(q) || nama.includes(q) || kode.includes(q);
                }
            }
            tr.style.display = ok ? '' : 'none';
        });
    }

    input.addEventListener('input', filterRows);
    if (bySelect) bySelect.addEventListener('change', filterRows);
});
</script>
<?= $this->endSection() ?>