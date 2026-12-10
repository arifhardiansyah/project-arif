<?php
/** @var array<string, int> $stats */
/** @var array<string, array<int, array<string, mixed>>> $weekly_chart */
/** @var array<int, array<string, mixed>> $urgent_verif */
/** @var array<int, array<string, mixed>> $urgent_bayar */
/** @var array<int, array<string, mixed>> $cabang_summary */
/** @var string $selected_cabang */
$stats           = $stats ?? [];
$weekly_chart    = $weekly_chart ?? ['pendaftaran' => [], 'iuran' => []];
$urgent_verif    = $urgent_verif ?? [];
$urgent_bayar    = $urgent_bayar ?? [];
$cabang_summary  = $cabang_summary ?? [];
$selected_cabang = $selected_cabang ?? 'SEMUA';

$cabParam = $selected_cabang !== 'SEMUA' ? ['cabang' => $selected_cabang] : [];
$buildUrl = static function (string $path, array $extra = []) use ($cabParam): string {
    $q = http_build_query(array_merge($cabParam, $extra));
    return base_url($path) . ($q !== '' ? '?' . $q : '');
};

$menunggakTotal = (int) ($stats['menunggak_total'] ?? 0);

$openTasks = (int) ($stats['belum_verif'] ?? 0)
           + $menunggakTotal
           + (int) ($stats['siap_cetak'] ?? 0)
           + (int) ($stats['pengaduan_aktif'] ?? 0);

$firstVerifSample = !empty($urgent_verif)
    ? implode(', ', array_map(static fn (array $x): string => ucwords((string) $x['nama_pendaftar']) . ' (' . ($x['kode_cabang'] ?? '-') . ')', array_slice($urgent_verif, 0, 2)))
    : 'Semua berkas sudah diperiksa';

$firstTunggakSample = !empty($urgent_bayar)
    ? implode(', ', array_map(static fn (array $x): string => ucwords((string) $x['nama_pendaftar']) . ' (' . max(1, (int) ($x['tunggakan_count'] ?? 1)) . ' bln — Rp ' . number_format((int) ($x['tunggakan_nominal'] ?? ($x['pembayaran']['nominal_iuran'] ?? 0)), 0, ',', '.') . ')', array_slice($urgent_bayar, 0, 2)))
    : 'Tidak ada peserta nonaktif menunggak pada cakupan ini';
?>
<?= $this->extend('petugas/layout/main') ?>
<?= $this->section('content') ?>

<!-- 4-COLUMN UNIFIED KPI STRIP -->
<div class="kpi-strip">
    <div class="kpi-cell">
        <div class="kpi-label">Tingkat Aktivasi KIS</div>
        <div class="kpi-value"><?= (int) ($stats['rasio_aktivasi'] ?? 0) ?>%</div>
        <div class="kpi-delta up">
            <i class="ti ti-arrow-up-right"></i>
            <span><?= (int) ($stats['aktif'] ?? 0) ?> dari <?= (int) ($stats['total_pendaftar'] ?? 0) ?> pendaftar aktif</span>
        </div>
    </div>
    <div class="kpi-cell">
        <div class="kpi-label">Rasio Verifikasi KYC</div>
        <div class="kpi-value"><?= (int) ($stats['rasio_verif'] ?? 0) ?>%</div>
        <div class="kpi-delta <?= ($stats['belum_verif'] ?? 0) > 0 ? 'warn' : 'up' ?>">
            <i class="ti <?= ($stats['belum_verif'] ?? 0) > 0 ? 'ti-clock' : 'ti-check' ?>"></i>
            <span><?= (int) ($stats['belum_verif'] ?? 0) ?> berkas menunggu cek</span>
        </div>
    </div>
    <div class="kpi-cell">
        <div class="kpi-label">Nonaktif Menunggak</div>
        <div class="kpi-value"><?= $menunggakTotal ?> <span style="font-size: 14px; font-weight: 500; color: var(--text-sub);">peserta</span></div>
        <div class="kpi-delta <?= $menunggakTotal > 0 ? 'danger' : 'up' ?>">
            <i class="ti ti-wallet"></i>
            <span>Rp <?= number_format((int) ($stats['total_iuran_tertunda'] ?? 0), 0, ',', '.') ?> belum lunas</span>
        </div>
    </div>
    <div class="kpi-cell">
        <div class="kpi-label">Total Iuran Lunas</div>
        <div class="kpi-value" style="font-size: 21px;">Rp <?= number_format((int) ($stats['total_iuran_masuk'] ?? 0), 0, ',', '.') ?></div>
        <div class="kpi-delta up">
            <i class="ti ti-arrow-up-right"></i>
            <span><?= (int) ($stats['siap_cetak'] ?? 0) ?> kartu siap cetak</span>
        </div>
    </div>
</div>

<!-- 2-COLUMN OVERVIEW BODY -->
<div class="overview-grid">
    <!-- KOLOM KIRI -->
    <div class="d-flex flex-column gap-3">
        <!-- Perlu perhatian Anda -->
        <div class="glide-card">
            <div class="card-head">
                <h2>Perlu perhatian Anda</h2>
                <span class="card-meta"><?= $openTasks ?> item terbuka &middot; diurutkan berdasarkan prioritas</span>
            </div>

            <div class="attn-list">
                <div class="attn-row">
                    <span class="attn-num">1</span>
                    <div class="attn-ico yellow"><i class="ti ti-alert-triangle"></i></div>
                    <div class="attn-body">
                        <div class="attn-title">
                            <span><strong><?= (int) ($stats['belum_verif'] ?? 0) ?> berkas pendaftaran</strong> menunggu verifikasi KYC</span>
                            <span class="tag-pill <?= ($stats['belum_verif'] ?? 0) > 0 ? 'tag-urgent' : 'tag-green' ?>">
                                <?= ($stats['belum_verif'] ?? 0) > 0 ? 'Urgent' : 'Terkendali' ?>
                            </span>
                        </div>
                        <div class="attn-sub"><?= esc($firstVerifSample) ?></div>
                    </div>
                    <a href="<?= esc($buildUrl('petugas/verifikasi', ['status' => 'belum'])) ?>" class="btn-glide-dark">
                        Periksa Berkas <i class="ti ti-chevron-right"></i>
                    </a>
                </div>

                <div class="attn-row">
                    <span class="attn-num">2</span>
                    <div class="attn-ico blue"><i class="ti ti-receipt-2"></i></div>
                    <div class="attn-body">
                        <div class="attn-title">
                            <span><strong><?= $menunggakTotal ?> peserta</strong> berstatus nonaktif sementara (menunggak iuran)</span>
                            <span class="tag-pill <?= $menunggakTotal > 0 ? 'tag-urgent' : 'tag-green' ?>">
                                <?= $menunggakTotal > 0 ? 'Pantau Tunggakan' : 'Lancar' ?>
                            </span>
                        </div>
                        <div class="attn-sub"><?= esc($firstTunggakSample) ?></div>
                    </div>
                    <a href="<?= esc($buildUrl('petugas/iuran', ['status' => 'menunggak'])) ?>" class="btn-glide-pill">
                        Pantau Iuran <i class="ti ti-chevron-right"></i>
                    </a>
                </div>

                <div class="attn-row">
                    <span class="attn-num">3</span>
                    <div class="attn-ico purple"><i class="ti ti-id-badge-2"></i></div>
                    <div class="attn-body">
                        <div class="attn-title">
                            <span><strong><?= (int) ($stats['siap_cetak'] ?? 0) ?> peserta aktif</strong> siap proses cetak kartu fisik KIS</span>
                            <span class="tag-pill tag-indigo">Cetak Kartu</span>
                        </div>
                        <div class="attn-sub">Iuran lunas otomatis via Gateway &middot; <?= (int) ($stats['kartu_proses'] ?? 0) ?> kartu sedang diproses / dikirim kurir</div>
                    </div>
                    <a href="<?= esc($buildUrl('petugas/kartu', ['status' => 'siap cetak'])) ?>" class="btn-glide-pill">
                        Proses Kartu <i class="ti ti-chevron-right"></i>
                    </a>
                </div>

                <div class="attn-row">
                    <span class="attn-num">4</span>
                    <div class="attn-ico green"><i class="ti ti-headset"></i></div>
                    <div class="attn-body">
                        <div class="attn-title">
                            <span><strong><?= (int) ($stats['pengaduan_aktif'] ?? 0) ?> tiket pengaduan</strong> belum selesai ditindaklanjuti</span>
                            <span class="tag-pill tag-blue">Follow up</span>
                        </div>
                        <div class="attn-sub">Layanan bantuan kendala pendaftaran, pembayaran iuran, dan penerbitan Kartu KIS</div>
                    </div>
                    <a href="<?= esc($buildUrl('petugas/pengaduan', ['status' => 'Menunggu'])) ?>" class="btn-glide-pill">
                        Balas Aduan <i class="ti ti-chevron-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Activity Overview Chart -->
        <div class="glide-card">
            <div class="card-head">
                <div>
                    <h2>Ikhtisar Aktivitas 7 Hari Terakhir</h2>
                    <div class="card-meta">Volume pengajuan &amp; pelunasan iuran otomatis pada cakupan wilayah aktif</div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <div class="seg-toggle" id="chartModeToggle">
                        <button type="button" class="seg-btn active" data-mode="pendaftaran">Pendaftaran</button>
                        <button type="button" class="seg-btn" data-mode="iuran">Iuran Lunas</button>
                    </div>
                    <span class="btn-glide-outline" style="height: 29px; font-size: 11px; pointer-events: none;">7 Hari</span>
                </div>
            </div>
            <div class="hatched-chart" id="hatchedChart"></div>
        </div>

        <?php if ($selected_cabang === 'SEMUA' && !empty($cabang_summary)): ?>
            <!-- Sebaran Per Kantor Cabang (Tampil pada Mode Nasional) -->
            <div class="glide-card">
                <div class="card-head">
                    <div>
                        <h2>Sebaran Kepesertaan per Kantor Cabang</h2>
                        <div class="card-meta">Klik nama cabang untuk masuk ke filter operasional cabang tersebut</div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table glide-table mb-0">
                        <thead>
                            <tr>
                                <th>Kantor Cabang &amp; Kanwil</th>
                                <th>Total Pendaftar</th>
                                <th>Peserta Aktif</th>
                                <th>Antrean Aktif</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cabang_summary as $cs): ?>
                                <tr>
                                    <td>
                                        <div class="fw-semibold"><?= esc((string) $cs['nama_cabang']) ?></div>
                                        <div class="text-muted" style="font-size: 11px;"><?= esc((string) $cs['kode_cabang']) ?> &middot; <?= esc((string) $cs['kanwil']) ?></div>
                                    </td>
                                    <td class="fw-semibold"><?= (int) $cs['total'] ?></td>
                                    <td><span class="tag-pill tag-green"><?= (int) $cs['aktif'] ?> aktif</span></td>
                                    <td>
                                        <span class="tag-pill <?= (int) $cs['antrean'] > 0 ? 'tag-warn' : 'tag-gray' ?>">
                                            <?= (int) $cs['antrean'] ?> antre
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <?php if ($cs['kode_cabang'] !== 'NASIONAL'): ?>
                                            <a href="<?= base_url('petugas/dashboard?cabang=' . urlencode((string) $cs['kode_cabang'])) ?>" class="btn-glide-pill">
                                                Fokus Cabang <i class="ti ti-chevron-right"></i>
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted" style="font-size: 11px;">Belum dipetakan</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- KOLOM KANAN: PIPELINE -->
    <div class="glide-card">
        <div class="card-head mb-2">
            <h2>Pipeline Kepesertaan</h2>
            <span class="card-meta">Alur Resmi JKN-KIS</span>
        </div>

        <div class="pipe-group-title">1. Pendaftaran &amp; KYC</div>
        <a href="<?= esc($buildUrl('petugas/verifikasi', ['status' => 'belum'])) ?>" class="pipe-item">
            <span class="pipe-count"><?= (int) ($stats['belum_verif'] ?? 0) ?></span>
            <div class="pipe-info">
                <div class="pipe-name">Pengajuan Baru</div>
                <div class="pipe-sub">Menunggu verifikasi berkas</div>
            </div>
            <span class="status-dot <?= ($stats['belum_verif'] ?? 0) > 0 ? 'dot-red' : 'dot-green' ?>"></span>
        </a>
        <a href="<?= esc($buildUrl('petugas/verifikasi', ['status' => 'diterima'])) ?>" class="pipe-item">
            <span class="pipe-count"><?= (int) ($stats['diterima_verif'] ?? 0) ?></span>
            <div class="pipe-info">
                <div class="pipe-name">Berkas Disetujui</div>
                <div class="pipe-sub">Tagihan resmi H+14 diterbitkan</div>
            </div>
            <span class="status-dot dot-green"></span>
        </a>
        <a href="<?= esc($buildUrl('petugas/verifikasi', ['status' => 'ditolak'])) ?>" class="pipe-item">
            <span class="pipe-count"><?= (int) ($stats['ditolak'] ?? 0) ?></span>
            <div class="pipe-info">
                <div class="pipe-name">Perlu Perbaikan</div>
                <div class="pipe-sub">Berkas ditolak verifikator</div>
            </div>
            <span class="status-dot <?= ($stats['ditolak'] ?? 0) > 0 ? 'dot-amber' : 'dot-muted' ?>"></span>
        </a>

        <div class="pipe-group-title">2. Iuran Otomatis (Midtrans)</div>
        <a href="<?= esc($buildUrl('petugas/iuran', ['status' => 'belum bayar'])) ?>" class="pipe-item">
            <span class="pipe-count"><?= (int) ($stats['belum_bayar'] ?? 0) ?></span>
            <div class="pipe-info">
                <div class="pipe-name">Belum Bayar / H+14</div>
                <div class="pipe-sub">Menunggu pembayaran peserta</div>
            </div>
            <span class="status-dot <?= ($stats['belum_bayar'] ?? 0) > 0 ? 'dot-amber' : 'dot-muted' ?>"></span>
        </a>
        <a href="<?= esc($buildUrl('petugas/iuran', ['status' => 'menunggak'])) ?>" class="pipe-item">
            <span class="pipe-count"><?= $menunggakTotal ?></span>
            <div class="pipe-info">
                <div class="pipe-name">Nonaktif (Menunggak)</div>
                <div class="pipe-sub">Otomatis nonaktif per tgl 1</div>
            </div>
            <span class="status-dot <?= $menunggakTotal > 0 ? 'dot-red' : 'dot-green' ?>"></span>
        </a>
        <a href="<?= esc($buildUrl('petugas/iuran', ['status' => 'lunas'])) ?>" class="pipe-item">
            <span class="pipe-count"><?= (int) ($stats['aktif'] ?? 0) ?></span>
            <div class="pipe-info">
                <div class="pipe-name">Lunas &amp; KIS Aktif</div>
                <div class="pipe-sub">Rp <?= number_format((int) ($stats['total_iuran_masuk'] ?? 0), 0, ',', '.') ?> terkumpul</div>
            </div>
            <span class="status-dot dot-green"></span>
        </a>

        <div class="pipe-group-title">3. Logistik Kartu Fisik</div>
        <a href="<?= esc($buildUrl('petugas/kartu', ['status' => 'siap cetak'])) ?>" class="pipe-item">
            <span class="pipe-count"><?= (int) ($stats['siap_cetak'] ?? 0) ?></span>
            <div class="pipe-info">
                <div class="pipe-name">Siap Cetak</div>
                <div class="pipe-sub">Menunggu cetak cabang</div>
            </div>
            <span class="status-dot <?= ($stats['siap_cetak'] ?? 0) > 0 ? 'dot-amber' : 'dot-muted' ?>"></span>
        </a>
        <a href="<?= esc($buildUrl('petugas/kartu', ['status' => 'diterima peserta'])) ?>" class="pipe-item">
            <span class="pipe-count"><?= (int) ($stats['kartu_diterima'] ?? 0) ?></span>
            <div class="pipe-info">
                <div class="pipe-name">Diterima Peserta</div>
                <div class="pipe-sub"><?= (int) ($stats['kartu_proses'] ?? 0) ?> sedang proses/kurir</div>
            </div>
            <span class="status-dot dot-green"></span>
        </a>

        <div class="pipe-legend">
            <span><i class="status-dot dot-red"></i> Tindak segera</span>
            <span><i class="status-dot dot-amber"></i> Pantau</span>
            <span><i class="status-dot dot-green"></i> Lancar</span>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('extra-js') ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const chartBox  = document.getElementById('hatchedChart');
    const chartData = <?= json_encode($weekly_chart) ?>;

    function renderBars(mode) {
        if (!chartBox || !chartData || !Array.isArray(chartData[mode])) return;
        const rows = chartData[mode];
        let maxIdx = 0;
        let maxVal = -1;
        rows.forEach((r, idx) => {
            if (r.count > maxVal) {
                maxVal = r.count;
                maxIdx = idx;
            }
        });

        chartBox.innerHTML = rows.map((r, idx) => {
            const isHi = (r.count > 0 && idx === maxIdx) || (maxVal === 0 && idx === rows.length - 1);
            const heightPct = r.count > 0 ? Math.max(18, r.pct) : 8;
            const unit = mode === 'pendaftaran' ? 'Daftar' : 'Lunas';
            return `
                <div class="bar-col ${isHi ? 'highlight' : ''}" title="${r.date}: ${r.count} ${unit}">
                    <div class="bar-track">
                        <div class="bar-fill" style="height: ${heightPct}%;"></div>
                    </div>
                    <span class="bar-badge">${r.count} ${unit}</span>
                    <span class="bar-day">${r.label}</span>
                </div>
            `;
        }).join('');
    }

    if (chartBox) {
        renderBars('pendaftaran');
        const toggleWrap = document.getElementById('chartModeToggle');
        if (toggleWrap) {
            toggleWrap.querySelectorAll('.seg-btn').forEach(btn => {
                btn.addEventListener('click', function () {
                    toggleWrap.querySelectorAll('.seg-btn').forEach(b => b.classList.remove('active'));
                    this.classList.add('active');
                    renderBars(this.dataset.mode);
                });
            });
        }
    }
});
</script>
<?= $this->endSection() ?>