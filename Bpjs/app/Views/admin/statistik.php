<?php
/** @var string $sumber_tanggal */
/** @var string $peserta_total */
/** @var array<int, float|int|string> $peserta_vals */
/** @var string $fktp_total */
/** @var array<int, float|int|string> $fktp_vals */
/** @var string $rujukan_rs_total */
/** @var string $rujukan_apotek_total */
/** @var array<int, float|int|string> $rujukan_vals */

$pesertaLabels = [
    'Penerima Bantuan Iuran (PBI)',
    'PPU Penyelenggara Negara',
    'PPU Non Penyelenggara Negara - BUMN',
    'PPU Non Penyelenggara Negara - Swasta',
    'Pekerja Bukan Penerima Upah (PBPU)',
    'Bukan Pekerja (BP) Penyelenggara Negara',
    'Bukan Pekerja (BP) Non Penyelenggara Negara',
    'Penduduk didaftarkan Pemerintah Daerah',
];

$fktpLabels = [
    'Dokter Praktik Perorangan',
    'Klinik POLRI',
    'Klinik Pratama',
    'Klinik TNI',
    'Praktik Dokter Gigi',
    'Puskesmas',
    'RS D Pratama',
];

$rujukanLabels = [
    'RS Pemerintah Pusat - Kementerian',
    'RS Pemerintah Pusat - TNI',
    'RS Pemerintah Pusat - Polri',
    'RS Pemerintah Daerah',
    'Rumah Sakit Swasta',
    'Apotek',
    'Optik',
];

$sumber_tanggal       = (string) ($sumber_tanggal ?? '31 Agustus 2026');
$peserta_total        = (string) ($peserta_total ?? '284.514.113');
$fktp_total           = (string) ($fktp_total ?? '23.812');
$rujukan_rs_total     = (string) ($rujukan_rs_total ?? '3.222');
$rujukan_apotek_total = (string) ($rujukan_apotek_total ?? '6.631');

$peserta_vals = isset($peserta_vals) && is_array($peserta_vals) ? $peserta_vals : [40.9, 7.5, 11.6, 16.0, 21.6, 1.2, 0.5, 0.7];
$fktp_vals    = isset($fktp_vals) && is_array($fktp_vals) ? $fktp_vals : [18.2, 2.5, 29.0, 3.1, 5.0, 42.1, 0.1];
$rujukan_vals = isset($rujukan_vals) && is_array($rujukan_vals) ? $rujukan_vals : [1.2, 0.8, 0.5, 21.4, 8.9, 54.2, 13.0];
?>
<?= $this->extend('admin/layout/main') ?>

<?= $this->section('topbar-actions') ?>
<a href="<?= base_url('/') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary" style="border-radius: 10px; font-size: 12px; font-weight: 600;">
    <i class="ti ti-external-link me-1" aria-hidden="true"></i> Pratinjau di Home
</a>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="content-wrap">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show mb-3" role="alert" style="font-size: 13px; border-radius: 12px;">
            <i class="ti ti-circle-check me-1" aria-hidden="true"></i> <?= esc((string) session()->getFlashdata('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert" style="font-size: 13px; border-radius: 12px;">
            <?= esc((string) session()->getFlashdata('error')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    <?php endif; ?>

    <form action="<?= base_url('admin/statistik/update') ?>" method="POST">
        <?= csrf_field() ?>

        <!-- Header Sumber Laporan -->
        <div class="panel-card mb-3">
            <div class="panel-heading mb-2">
                <div>
                    <h2>Informasi Umum Laporan Data JKN</h2>
                    <div class="panel-subtitle">Perubahan otomatis diterapkan ke diagram Home &amp; Dashboard Peserta</div>
                </div>
                <span class="status-pill"><i class="ti ti-refresh" aria-hidden="true"></i> Sinkron Home &amp; Dashboard</span>
            </div>
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="statSumberTanggal" class="form-label fw-bold" style="font-size: 12px;">Tanggal Sumber Laporan (s.d.)</label>
                    <input id="statSumberTanggal" type="text" name="stat_sumber_tanggal" class="form-control form-control-sm" value="<?= esc($sumber_tanggal) ?>" required placeholder="Contoh: 31 Desember 2026">
                </div>
                <div class="col-md-4">
                    <label for="statPesertaTotal" class="form-label fw-bold" style="font-size: 12px;">Total Peserta JKN</label>
                    <input id="statPesertaTotal" type="text" name="stat_peserta_total" class="form-control form-control-sm" value="<?= esc($peserta_total) ?>" required placeholder="284.514.113">
                </div>
                <div class="col-md-4">
                    <label for="statFktpTotal" class="form-label fw-bold" style="font-size: 12px;">Total FKTP</label>
                    <input id="statFktpTotal" type="text" name="stat_fktp_total" class="form-control form-control-sm" value="<?= esc($fktp_total) ?>" required placeholder="23.812">
                </div>
                <div class="col-md-6">
                    <label for="statRsTotal" class="form-label fw-bold" style="font-size: 12px;">Total RS / Klinik Utama (FKRTL)</label>
                    <input id="statRsTotal" type="text" name="stat_rujukan_rs_total" class="form-control form-control-sm" value="<?= esc($rujukan_rs_total) ?>" required placeholder="3.222">
                </div>
                <div class="col-md-6">
                    <label for="statApotekTotal" class="form-label fw-bold" style="font-size: 12px;">Total Apotek / Optik</label>
                    <input id="statApotekTotal" type="text" name="stat_rujukan_apotek_total" class="form-control form-control-sm" value="<?= esc($rujukan_apotek_total) ?>" required placeholder="6.631">
                </div>
            </div>
        </div>

        <!-- 3 Kartu Diagram Persentase -->
        <div class="row g-3 mb-4">
            <!-- Diagram 1: Peserta JKN -->
            <div class="col-lg-4">
                <div class="panel-card h-100">
                    <div class="panel-heading mb-3">
                        <div>
                            <h2>1. Diagram Peserta JKN (%)</h2>
                            <div class="panel-subtitle">Total saat ini: <strong id="sumPeserta" class="text-primary">100%</strong></div>
                        </div>
                    </div>
                    <div class="d-flex flex-column gap-2">
                        <?php foreach ($pesertaLabels as $idx => $lbl): ?>
                            <div class="d-flex align-items-center justify-content-between gap-2">
                                <label for="pesertaPct_<?= $idx ?>" class="mb-0 text-dark" style="font-size: 12px;"><?= esc($lbl) ?></label>
                                <div class="input-group input-group-sm" style="width: 98px; flex-shrink: 0;">
                                    <input id="pesertaPct_<?= $idx ?>" type="number" step="0.1" min="0" max="100" name="peserta_pct[]" class="form-control pct-group-peserta text-end" value="<?= esc((string) ($peserta_vals[$idx] ?? 0)) ?>" required>
                                    <span class="input-group-text" aria-hidden="true">%</span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Diagram 2: FKTP -->
            <div class="col-lg-4">
                <div class="panel-card h-100">
                    <div class="panel-heading mb-3">
                        <div>
                            <h2>2. Diagram FKTP (%)</h2>
                            <div class="panel-subtitle">Total saat ini: <strong id="sumFktp" class="text-primary">100%</strong></div>
                        </div>
                    </div>
                    <div class="d-flex flex-column gap-2">
                        <?php foreach ($fktpLabels as $idx => $lbl): ?>
                            <div class="d-flex align-items-center justify-content-between gap-2">
                                <label for="fktpPct_<?= $idx ?>" class="mb-0 text-dark" style="font-size: 12px;"><?= esc($lbl) ?></label>
                                <div class="input-group input-group-sm" style="width: 98px; flex-shrink: 0;">
                                    <input id="fktpPct_<?= $idx ?>" type="number" step="0.1" min="0" max="100" name="fktp_pct[]" class="form-control pct-group-fktp text-end" value="<?= esc((string) ($fktp_vals[$idx] ?? 0)) ?>" required>
                                    <span class="input-group-text" aria-hidden="true">%</span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Diagram 3: Faskes Rujukan -->
            <div class="col-lg-4">
                <div class="panel-card h-100">
                    <div class="panel-heading mb-3">
                        <div>
                            <h2>3. Diagram FKRTL &amp; Apotek (%)</h2>
                            <div class="panel-subtitle">Total saat ini: <strong id="sumRujukan" class="text-primary">100%</strong></div>
                        </div>
                    </div>
                    <div class="d-flex flex-column gap-2">
                        <?php foreach ($rujukanLabels as $idx => $lbl): ?>
                            <div class="d-flex align-items-center justify-content-between gap-2">
                                <label for="rujukanPct_<?= $idx ?>" class="mb-0 text-dark" style="font-size: 12px;"><?= esc($lbl) ?></label>
                                <div class="input-group input-group-sm" style="width: 98px; flex-shrink: 0;">
                                    <input id="rujukanPct_<?= $idx ?>" type="number" step="0.1" min="0" max="100" name="rujukan_pct[]" class="form-control pct-group-rujukan text-end" value="<?= esc((string) ($rujukan_vals[$idx] ?? 0)) ?>" required>
                                    <span class="input-group-text" aria-hidden="true">%</span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <a href="<?= base_url('admin/dashboard') ?>" class="btn btn-light border btn-sm px-3" style="border-radius: 10px;">Batal</a>
            <button type="submit" class="btn btn-primary btn-sm px-4" style="border-radius: 10px; font-weight: 600;">
                <i class="ti ti-device-floppy me-1" aria-hidden="true"></i> Simpan &amp; Terbitkan
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    function bindSum(selector, outId) {
        const inputs = document.querySelectorAll(selector);
        const outEl  = document.getElementById(outId);
        function recalc() {
            let total = 0;
            inputs.forEach(inp => { total += parseFloat(inp.value) || 0; });
            if (outEl) {
                outEl.textContent = total.toFixed(1) + '%';
                outEl.className = Math.abs(total - 100) < 0.2 ? 'text-success' : 'text-danger';
            }
        }
        inputs.forEach(inp => inp.addEventListener('input', recalc));
        recalc();
    }

    bindSum('.pct-group-peserta', 'sumPeserta');
    bindSum('.pct-group-fktp', 'sumFktp');
    bindSum('.pct-group-rujukan', 'sumRujukan');
});
</script>

<?= $this->endSection() ?>