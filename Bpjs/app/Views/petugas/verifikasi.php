<?php
$daftar          = isset($daftar) && is_array($daftar) ? $daftar : [];
$verifikators    = isset($verifikators) && is_array($verifikators) ? $verifikators : [];
$keyword         = (string) ($keyword ?? '');
$search_by       = (string) ($search_by ?? 'all');
$status_filter   = (string) ($status_filter ?? 'Semua');
$selected_cabang = (string) ($selected_cabang ?? 'SEMUA');

$filterUrl = static function (string $status) use ($keyword, $search_by, $selected_cabang): string {
    $params = array_filter([
        'cabang' => $selected_cabang !== 'SEMUA' ? $selected_cabang : null,
        'status' => $status,
        'q'      => $keyword !== '' ? $keyword : null,
        'by'     => $search_by !== 'all' ? $search_by : null,
    ]);
    return base_url('petugas/verifikasi?' . http_build_query($params));
};

$formatSegmen = static function (?string $raw): string {
    return match (strtolower(trim((string) $raw))) {
        'pemberi kerja'   => 'PPU (Pekerja Penerima Upah)',
        'investor'        => 'BP (Bukan Pekerja / Pensiunan)',
        'pekerja mandiri' => 'PBPU (Pekerja Mandiri)',
        default           => 'PBPU (Pekerja Mandiri)',
    };
};

$belumDiproses = [];
$sudahDiproses = [];
foreach ($daftar as $item) {
    if (empty($item['verifikasi'])) {
        $belumDiproses[] = $item;
    } else {
        $sudahDiproses[] = $item;
    }
}

$showBelum = ($status_filter === 'Semua' || $status_filter === 'belum');
$showSudah = ($status_filter === 'Semua' || $status_filter === 'diterima' || $status_filter === 'ditolak');
?>
<?= $this->extend('petugas/layout/main') ?>

<?= $this->section('content') ?>
<!-- Panel Filter & Pencarian -->
<div class="glide-card mb-3">
    <div class="card-head">
        <div>
            <h2>Antrean Verifikasi Berkas Pendaftar</h2>
            <div class="card-meta">
                Total <?= count($daftar) ?> berkas ditampilkan &middot;
                <strong class="text-warning-emphasis"><?= count($belumDiproses) ?> belum diproses</strong> &middot;
                <strong class="text-success"><?= count($sudahDiproses) ?> sudah diproses</strong>
            </div>
        </div>
        <button type="button" class="btn-glide-outline" data-bs-toggle="modal" data-bs-target="#petugasReportModal">
            <i class="ti ti-file-analytics text-primary"></i>
            <span>Laporan KYC</span>
        </button>
    </div>

    <!-- Filter Status -->
    <div class="filter-pills">
        <a href="<?= esc($filterUrl('Semua')) ?>" class="filter-pill <?= $status_filter === 'Semua' ? 'active' : '' ?>">Semua</a>
        <a href="<?= esc($filterUrl('belum')) ?>" class="filter-pill <?= $status_filter === 'belum' ? 'active' : '' ?>">
            Belum Diproses (<?= count($belumDiproses) ?>)
        </a>
        <a href="<?= esc($filterUrl('diterima')) ?>" class="filter-pill <?= $status_filter === 'diterima' ? 'active' : '' ?>">Diterima</a>
        <a href="<?= esc($filterUrl('ditolak')) ?>" class="filter-pill <?= $status_filter === 'ditolak' ? 'active' : '' ?>">Ditolak</a>
    </div>

    <!-- Pencarian Khusus NIK / Nama -->
    <form method="GET" action="<?= base_url('petugas/verifikasi') ?>" class="row g-2 align-items-center p-2 rounded-3" style="background: #f8f9fb; border: 1px solid #e5e7eb;">
        <?php if ($selected_cabang !== 'SEMUA'): ?>
            <input type="hidden" name="cabang" value="<?= esc($selected_cabang) ?>">
        <?php endif; ?>
        <input type="hidden" name="status" value="<?= esc($status_filter) ?>">

        <div class="col-md-3">
            <select name="by" id="verifSearchBy" class="form-select form-select-sm" aria-label="Cari berdasarkan">
                <option value="all" <?= $search_by === 'all' ? 'selected' : '' ?>>Semua (NIK, Nama, KK)</option>
                <option value="nik" <?= $search_by === 'nik' ? 'selected' : '' ?>>Berdasarkan NIK</option>
                <option value="nama" <?= $search_by === 'nama' ? 'selected' : '' ?>>Berdasarkan Nama</option>
            </select>
        </div>

        <div class="col-md-6">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-white text-muted"><i class="ti ti-search"></i></span>
                <input type="search"
                       id="verifInlineSearch"
                       name="q"
                       value="<?= esc($keyword) ?>"
                       class="form-control"
                       placeholder="Ketik NIK 16 digit atau Nama Pendaftar...">
            </div>
        </div>

        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn-glide-dark flex-grow-1 justify-content-center" style="height: 31px;">
                <i class="ti ti-search"></i> Cari
            </button>
            <?php if ($keyword !== '' || $search_by !== 'all'): ?>
                <a href="<?= base_url('petugas/verifikasi?' . http_build_query(array_filter([
                    'cabang' => $selected_cabang !== 'SEMUA' ? $selected_cabang : null,
                    'status' => $status_filter,
                ]))) ?>" class="btn-glide-pill" style="height: 31px;">
                    Reset
                </a>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- BAGIAN 1: BELUM DIPROSES (MENUNGGU VERIFIKASI KYC) -->
<?php if ($showBelum): ?>
    <div class="glide-card mb-3" style="border-left: 4px solid #f59e0b;">
        <div class="card-head">
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <h2 class="mb-0">1. Belum Diproses (Menunggu Verifikasi KYC)</h2>
                <span class="tag-pill <?= count($belumDiproses) > 0 ? 'tag-urgent' : 'tag-green' ?>">
                    <?= count($belumDiproses) ?> Antrean
                </span>
            </div>
            <div class="card-meta">Prioritas utama — periksa NIK, KK, alamat, dan FKTP sebelum menerbitkan tagihan H+14</div>
        </div>

        <?php if (empty($belumDiproses)): ?>
            <div class="text-center text-muted py-4" style="font-size: 13px;">
                <i class="ti ti-circle-check text-success d-block mb-1" style="font-size: 24px;"></i>
                Tidak ada berkas baru yang menunggu verifikasi saat ini.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table glide-table mb-0 verif-table">
                    <thead>
                        <tr>
                            <th>Identitas Pendaftar</th>
                            <th>Kantor Cabang</th>
                            <th>Segmen &amp; Paket Iuran</th>
                            <th>Status KYC</th>
                            <th class="text-end">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($belumDiproses as $item): ?>
                            <?php
                            $nik     = (string) ($item['nik_pendaftar'] ?? '-');
                            $nama    = ucwords((string) ($item['nama_pendaftar'] ?? '-'));
                            $noKk    = (string) ($item['no_kk'] ?? '-');
                            $modalId = 'verifModal_' . preg_replace('/[^a-zA-Z0-9]/', '', $nik);
                            ?>
                            <tr class="verif-row"
                                data-nik="<?= esc(strtolower($nik)) ?>"
                                data-nama="<?= esc(strtolower($nama)) ?>"
                                data-kk="<?= esc(strtolower($noKk)) ?>">
                                <td>
                                    <div class="fw-bold text-dark"><?= esc($nama) ?></div>
                                    <div class="text-muted" style="font-size: 11.5px;">NIK: <?= esc($nik) ?> &middot; KK: <?= esc($noKk) ?></div>
                                </td>
                                <td>
                                    <span class="tag-pill tag-gray"><?= esc((string) ($item['nama_cabang'] ?? '-')) ?></span>
                                    <div class="text-muted mt-1" style="font-size: 11px;">
                                        Daftar: <?= !empty($item['tgl_daftar']) ? date('d M Y', strtotime((string) $item['tgl_daftar'])) : '-' ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark"><?= esc($formatSegmen($item['jenis_pekerja'] ?? null)) ?></div>
                                    <span class="tag-pill tag-blue mt-1">
                                        Kelas <?= esc(strtoupper((string) ($item['kelas_rawat'] ?? '-'))) ?> &middot; Rp <?= number_format((int) ($item['iuran_perbulan'] ?? 0), 0, ',', '.') ?>/bln
                                    </span>
                                </td>
                                <td>
                                    <span class="tag-pill tag-warn">Menunggu Verifikasi</span>
                                    <div class="text-muted mt-1" style="font-size: 11px;">Belum diperiksa petugas</div>
                                </td>
                                <td class="text-end" style="white-space: nowrap;">
                                    <button type="button" class="btn-glide-dark" data-bs-toggle="modal" data-bs-target="#<?= esc($modalId) ?>">
                                        Periksa &amp; Verifikasi <i class="ti ti-chevron-right"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>

<!-- BAGIAN 2: SUDAH DIPROSES (DITERIMA / DITOLAK) -->
<?php if ($showSudah): ?>
    <div class="glide-card" style="border-left: 4px solid #16a34a;">
        <div class="card-head">
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <h2 class="mb-0">2. Sudah Diproses (Riwayat Diterima &amp; Ditolak)</h2>
                <span class="tag-pill tag-green"><?= count($sudahDiproses) ?> Berkas</span>
            </div>
            <div class="card-meta">Berkas yang telah mendapat keputusan verifikator</div>
        </div>

        <?php if (empty($sudahDiproses)): ?>
            <div class="text-center text-muted py-4" style="font-size: 13px;">
                Belum ada riwayat berkas yang sudah diproses pada filter ini.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table glide-table mb-0 verif-table">
                    <thead>
                        <tr>
                            <th>Identitas Pendaftar</th>
                            <th>Kantor Cabang</th>
                            <th>Segmen &amp; Paket Iuran</th>
                            <th>Status KYC</th>
                            <th class="text-end">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($sudahDiproses as $item): ?>
                            <?php
                            $nik     = (string) ($item['nik_pendaftar'] ?? '-');
                            $nama    = ucwords((string) ($item['nama_pendaftar'] ?? '-'));
                            $noKk    = (string) ($item['no_kk'] ?? '-');
                            $verif   = $item['verifikasi'] ?? [];
                            $stVerif = strtolower((string) ($verif['status_verifikasi'] ?? ''));
                            $modalId = 'verifModal_' . preg_replace('/[^a-zA-Z0-9]/', '', $nik);
                            ?>
                            <tr class="verif-row"
                                data-nik="<?= esc(strtolower($nik)) ?>"
                                data-nama="<?= esc(strtolower($nama)) ?>"
                                data-kk="<?= esc(strtolower($noKk)) ?>">
                                <td>
                                    <div class="fw-bold text-dark"><?= esc($nama) ?></div>
                                    <div class="text-muted" style="font-size: 11.5px;">NIK: <?= esc($nik) ?> &middot; KK: <?= esc($noKk) ?></div>
                                </td>
                                <td>
                                    <span class="tag-pill tag-gray"><?= esc((string) ($item['nama_cabang'] ?? '-')) ?></span>
                                    <div class="text-muted mt-1" style="font-size: 11px;">
                                        Daftar: <?= !empty($item['tgl_daftar']) ? date('d M Y', strtotime((string) $item['tgl_daftar'])) : '-' ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark"><?= esc($formatSegmen($item['jenis_pekerja'] ?? null)) ?></div>
                                    <span class="tag-pill tag-blue mt-1">
                                        Kelas <?= esc(strtoupper((string) ($item['kelas_rawat'] ?? '-'))) ?> &middot; Rp <?= number_format((int) ($item['iuran_perbulan'] ?? 0), 0, ',', '.') ?>/bln
                                    </span>
                                </td>
                                <td>
                                    <?php if ($stVerif === 'diterima'): ?>
                                        <span class="tag-pill tag-green">Diterima</span>
                                    <?php else: ?>
                                        <span class="tag-pill tag-urgent">Ditolak</span>
                                    <?php endif; ?>
                                    <div class="text-muted mt-1" style="font-size: 11px;">
                                        Oleh: <?= esc(ucwords((string) ($verif['nama_petugas'] ?? '-'))) ?>
                                        <?php if (!empty($verif['tgl_verifikasi'])): ?>
                                            &middot; <?= date('d M Y', strtotime((string) $verif['tgl_verifikasi'])) ?>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="text-end" style="white-space: nowrap;">
                                    <button type="button" class="btn-glide-pill" data-bs-toggle="modal" data-bs-target="#<?= esc($modalId) ?>">
                                        Lihat Berkas <i class="ti ti-chevron-right"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>

<!-- MODAL DETAIL BERKAS & FORM VERIFIKASI UNTUK SELURUH ITEM -->
<?php foreach ($daftar as $item): ?>
    <?php
    $nik      = (string) ($item['nik_pendaftar'] ?? '-');
    $nama     = ucwords((string) ($item['nama_pendaftar'] ?? '-'));
    $noKk     = (string) ($item['no_kk'] ?? '-');
    $noKis    = (string) ($item['no_kartu_bpjs'] ?? '-');
    $verif    = $item['verifikasi'] ?? null;
    $stVerif  = strtolower((string) ($verif['status_verifikasi'] ?? ''));
    $faskes   = isset($item['faskes']) && is_array($item['faskes']) ? $item['faskes'] : [];
    $modalId  = 'verifModal_' . preg_replace('/[^a-zA-Z0-9]/', '', $nik);
    $catatanV = (string) ($verif['keterangan_verifikasi'] ?? $verif['catatan_verifikasi'] ?? '-');
    ?>
    <div class="modal fade" id="<?= esc($modalId) ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
                <div class="modal-header border-bottom bg-light px-4 py-3">
                    <div>
                        <h5 class="modal-title fw-bold mb-0" style="font-size: 15px;">Dossier Berkas Pendaftaran (KYC)</h5>
                        <div class="text-muted" style="font-size: 12px;"><?= esc($nama) ?> &middot; NIK <?= esc($nik) ?></div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body p-4" style="font-size: 12.5px;">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <div class="dossier-box h-100">
                                <div class="dossier-label mb-2">Identitas Kependudukan</div>
                                <div class="mb-1"><strong>Nama Lengkap:</strong> <?= esc($nama) ?></div>
                                <div class="mb-1"><strong>NIK:</strong> <code><?= esc($nik) ?></code></div>
                                <div class="mb-1"><strong>No. KK:</strong> <code><?= esc($noKk) ?></code></div>
                                <div class="mb-1"><strong>No. Kartu KIS:</strong> <code><?= esc($noKis) ?></code></div>
                                <div><strong>Tanggal Daftar:</strong> <?= !empty($item['tgl_daftar']) ? date('d M Y', strtotime((string) $item['tgl_daftar'])) : '-' ?></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="dossier-box h-100">
                                <div class="dossier-label mb-2">Kepesertaan &amp; Domisili</div>
                                <div class="mb-1"><strong>Kantor Cabang:</strong> <?= esc((string) ($item['nama_cabang'] ?? '-')) ?></div>
                                <div class="mb-1"><strong>Segmen:</strong> <?= esc($formatSegmen($item['jenis_pekerja'] ?? null)) ?></div>
                                <div class="mb-1"><strong>Kelas Rawat:</strong> Kelas <?= esc(strtoupper((string) ($item['kelas_rawat'] ?? '-'))) ?> (Rp <?= number_format((int) ($item['iuran_perbulan'] ?? 0), 0, ',', '.') ?>/bln)</div>
                                <div><strong>Alamat:</strong> <?= esc((string) ($item['alamat_lengkap'] ?? 'Alamat belum tercatat')) ?></div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="dossier-box">
                                <div class="dossier-label mb-1">Fasilitas Kesehatan Tingkat Pertama (FKTP) Pilihan</div>
                                <?php if (empty($faskes)): ?>
                                    <div class="text-muted">Belum ada catatan FKTP aktif.</div>
                                <?php else: ?>
                                    <?php foreach ($faskes as $fk): ?>
                                        <div>
                                            <strong><?= esc((string) ($fk['nama_faskes'] ?? '-')) ?></strong>
                                            (<?= esc(ucwords((string) ($fk['jenis_faskes'] ?? 'FKTP'))) ?>)
                                            &mdash; <span class="text-muted"><?= esc((string) ($fk['alamat'] ?? '-')) ?></span>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <?php if ($stVerif === 'diterima'): ?>
                        <div class="alert alert-success border-0 rounded-3 mb-0">
                            <div class="fw-bold mb-1"><i class="ti ti-circle-check me-1"></i> Berkas Sudah Diverifikasi (DITERIMA)</div>
                            <div>Verifikator: <strong><?= esc(ucwords((string) ($verif['nama_petugas'] ?? '-'))) ?></strong> pada <?= !empty($verif['tgl_verifikasi']) ? date('d M Y', strtotime((string) $verif['tgl_verifikasi'])) : '-' ?></div>
                            <div>Catatan: <?= esc($catatanV) ?></div>
                        </div>
                    <?php else: ?>
                        <?php if ($stVerif === 'ditolak'): ?>
                            <div class="alert alert-danger border-0 rounded-3 mb-3">
                                <div class="fw-bold mb-1">Riwayat Penolakan Sebelumnya</div>
                                <div>Oleh <?= esc(ucwords((string) ($verif['nama_petugas'] ?? '-'))) ?>: <?= esc($catatanV) ?></div>
                            </div>
                        <?php endif; ?>

                        <form action="<?= base_url('petugas/verifikasi') ?>" method="POST" class="p-3 rounded-3 border bg-white">
                            <?= csrf_field() ?>
                            <input type="hidden" name="nik_pendaftar" value="<?= esc($nik) ?>">
                            <div class="fw-bold text-dark mb-2">Keputusan Verifikasi KYC</div>
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold mb-1">Petugas Verifikator</label>
                                    <select name="id_petugas_verifikator" class="form-select form-select-sm" required>
                                        <?php foreach ($verifikators as $vp): ?>
                                            <option value="<?= esc((string) $vp['id_petugas']) ?>">
                                                <?= esc(ucwords((string) $vp['nama_petugas'])) ?> (<?= esc((string) $vp['id_petugas']) ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold mb-1">Hasil Pemeriksaan</label>
                                    <select name="status_verifikasi" class="form-select form-select-sm" required>
                                        <option value="diterima">Terima Berkas &amp; Terbitkan Tagihan H+14</option>
                                        <option value="ditolak">Tolak Berkas (Minta Perbaikan)</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-semibold mb-1">Catatan Verifikasi (Wajib diisi jika ditolak)</label>
                                    <textarea name="keterangan_verifikasi" rows="2" class="form-control form-control-sm" placeholder="Contoh: Data NIK, KK, dan pilihan FKTP sesuai..."></textarea>
                                </div>
                                <div class="col-12 text-end mt-2">
                                    <button type="button" class="btn-glide-pill me-1" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn-glide-dark">
                                        <i class="ti ti-check"></i> Simpan Keputusan KYC
                                    </button>
                                </div>
                            </div>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<?php endforeach; ?>
<?= $this->endSection() ?>

<?= $this->section('extra-js') ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const input    = document.getElementById('verifInlineSearch');
    const bySelect = document.getElementById('verifSearchBy');
    const rows     = Array.from(document.querySelectorAll('table.verif-table tbody tr.verif-row'));
    if (!input || rows.length === 0) return;

    function filterRows() {
        const q  = input.value.trim().toLowerCase();
        const by = bySelect ? bySelect.value : 'all';
        rows.forEach(function (tr) {
            const nik  = tr.getAttribute('data-nik') || '';
            const nama = tr.getAttribute('data-nama') || '';
            const kk   = tr.getAttribute('data-kk') || '';
            let ok = true;
            if (q !== '') {
                if (by === 'nik') {
                    ok = nik.includes(q.replace(/[^0-9]/g, '') || q);
                } else if (by === 'nama') {
                    ok = nama.includes(q);
                } else {
                    ok = nik.includes(q) || nama.includes(q) || kk.includes(q);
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