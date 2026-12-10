<?php
$modalCabang  = (string) ($selected_cabang ?? 'SEMUA');
$modalStatus  = (string) ($status_filter ?? 'Semua');
$modalKeyword = (string) ($keyword ?? '');
$modalBy      = (string) ($search_by ?? 'all');

$seg2 = trim((string) service('uri')->getSegment(2));
$defaultJenis = match ($seg2) {
    'iuran'      => 'iuran',
    'verifikasi' => 'verifikasi',
    'kartu'      => 'kartu',
    'pengaduan'  => 'pengaduan',
    default      => 'rekap',
};
?>
<div class="modal fade" id="petugasReportModal" tabindex="-1" aria-labelledby="petugasReportModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
            <div class="modal-header text-white border-0" style="background: linear-gradient(135deg, #16467e, #1d5ca3); padding: 18px 24px;">
                <div>
                    <h5 class="modal-title fw-bold mb-0" id="petugasReportModalLabel" style="font-size: 16px;">
                        Pusat Ekspor &amp; Cetak Laporan Operasional
                    </h5>
                    <div style="font-size: 12px; opacity: 0.88;">Pilih jenis laporan, rentang tanggal, dan format dokumen resmi</div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <form action="<?= base_url('petugas/export') ?>" method="GET" target="_blank" id="petugasReportForm">
                <div class="modal-body p-4">
                    <input type="hidden" name="cabang" value="<?= esc($modalCabang) ?>">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="repJenis" class="form-label fw-semibold small mb-1">Jenis Laporan</label>
                            <select id="repJenis" name="jenis" class="form-select form-select-sm">
                                <option value="rekap" <?= $defaultJenis === 'rekap' ? 'selected' : '' ?>>Rekap Lengkap Operasional JKN-KIS</option>
                                <option value="iuran" <?= $defaultJenis === 'iuran' ? 'selected' : '' ?>>Laporan Iuran VA &amp; Aktivasi KIS</option>
                                <option value="verifikasi" <?= $defaultJenis === 'verifikasi' ? 'selected' : '' ?>>Laporan Verifikasi Berkas (KYC)</option>
                                <option value="kartu" <?= $defaultJenis === 'kartu' ? 'selected' : '' ?>>Laporan Cetak &amp; Distribusi Kartu KIS</option>
                                <option value="pengaduan" <?= $defaultJenis === 'pengaduan' ? 'selected' : '' ?>>Laporan Pengaduan Peserta (165)</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="repFormat" class="form-label fw-semibold small mb-1">Format Output Laporan</label>
                            <select id="repFormat" name="format" class="form-select form-select-sm">
                                <option value="print" selected>Cetak / Simpan PDF Resmi (Kop Surat &amp; TTD)</option>
                                <option value="excel">Microsoft Excel (.xls — Rapi, Warna &amp; NIK Aman)</option>
                                <option value="csv">CSV UTF-8 (Pemisah Titik Koma untuk Excel ID)</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label for="repDari" class="form-label fw-semibold small mb-1">Dari Tanggal (Opsional)</label>
                            <input id="repDari" type="date" name="dari" class="form-control form-control-sm">
                        </div>

                        <div class="col-md-4">
                            <label for="repSampai" class="form-label fw-semibold small mb-1">Sampai Tanggal (Opsional)</label>
                            <input id="repSampai" type="date" name="sampai" class="form-control form-control-sm">
                        </div>

                        <div class="col-md-4">
                            <label for="repKeyword" class="form-label fw-semibold small mb-1">Filter NIK / Nama (Opsional)</label>
                            <input id="repKeyword" type="text" name="q" value="<?= esc($modalKeyword) ?>" class="form-control form-control-sm" placeholder="Kosongkan untuk semua...">
                            <input type="hidden" name="by" value="<?= esc($modalBy) ?>">
                            <input type="hidden" name="status" value="<?= esc($modalStatus) ?>">
                        </div>

                        <div class="col-12">
                            <div class="d-flex flex-wrap align-items-center gap-2 pt-1">
                                <span class="text-muted small fw-semibold">Periode Cepat:</span>
                                <button type="button" class="btn btn-light border btn-sm rounded-pill px-3 rep-preset-btn" data-preset="all" style="font-size: 11.5px;">Semua Waktu</button>
                                <button type="button" class="btn btn-light border btn-sm rounded-pill px-3 rep-preset-btn" data-preset="today" style="font-size: 11.5px;">Hari Ini</button>
                                <button type="button" class="btn btn-light border btn-sm rounded-pill px-3 rep-preset-btn" data-preset="7d" style="font-size: 11.5px;">7 Hari Terakhir</button>
                                <button type="button" class="btn btn-light border btn-sm rounded-pill px-3 rep-preset-btn" data-preset="month" style="font-size: 11.5px;">Bulan Ini</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer bg-light border-top px-4 py-3 d-flex justify-content-between">
                    <small class="text-muted">Cakupan aktif: <strong><?= esc($modalCabang === 'SEMUA' ? 'Nasional (Semua Cabang)' : $modalCabang) ?></strong></small>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary btn-sm rounded-pill px-4 fw-semibold" style="background: #16467e; border-color: #16467e;">
                            Buat &amp; Buka Laporan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const formEl = document.getElementById('petugasReportForm');
    const fmtEl  = document.getElementById('repFormat');
    const dariEl = document.getElementById('repDari');
    const smpEl  = document.getElementById('repSampai');

    if (formEl && fmtEl) {
        const syncTarget = function () {
            formEl.target = fmtEl.value === 'print' ? '_blank' : '_self';
        };
        fmtEl.addEventListener('change', syncTarget);
        syncTarget();
    }

    function fmtYmd(d) {
        const y = d.getFullYear();
        const m = String(d.getMonth() + 1).padStart(2, '0');
        const day = String(d.getDate()).padStart(2, '0');
        return y + '-' + m + '-' + day;
    }

    document.querySelectorAll('.rep-preset-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const p   = btn.getAttribute('data-preset');
            const now = new Date();
            if (p === 'all') {
                dariEl.value = '';
                smpEl.value  = '';
            } else if (p === 'today') {
                const s = fmtYmd(now);
                dariEl.value = s;
                smpEl.value  = s;
            } else if (p === '7d') {
                const start = new Date(now);
                start.setDate(now.getDate() - 6);
                dariEl.value = fmtYmd(start);
                smpEl.value  = fmtYmd(now);
            } else if (p === 'month') {
                const start = new Date(now.getFullYear(), now.getMonth(), 1);
                dariEl.value = fmtYmd(start);
                smpEl.value  = fmtYmd(now);
            }
        });
    });
});
</script>