<?php
/** @var bool $has_log_table */
/** @var array<string, array<int, array<string, mixed>>> $grouped_logs */
/** @var array<int, array<string, mixed>> $petugas_list */
/** @var array<int, array<string, mixed>> $cabang_list */
/** @var array<string, int> $pagination */
/** @var string $keyword */
/** @var string $selected_petugas */
/** @var string $selected_cabang */
/** @var string $tanggal */
/** @var string $periode */
$has_log_table    = !empty($has_log_table);
$grouped_logs     = isset($grouped_logs) && is_array($grouped_logs) ? $grouped_logs : [];
$petugas_list     = isset($petugas_list) && is_array($petugas_list) ? $petugas_list : [];
$cabang_list      = isset($cabang_list) && is_array($cabang_list) ? $cabang_list : [];
$keyword          = (string) ($keyword ?? '');
$selected_petugas = (string) ($selected_petugas ?? '');
$selected_cabang  = (string) ($selected_cabang ?? 'SEMUA');
$tanggal          = (string) ($tanggal ?? '');
$periode          = (string) ($periode ?? 'SEMUA');

$badgeClass = static function (string $aktivitas): string {
    $act = strtolower($aktivitas);
    if (str_contains($act, 'tolak')) {
        return 'bg-danger-subtle text-danger';
    }
    if (str_contains($act, 'lunas') || str_contains($act, 'cetak')) {
        return 'bg-success-subtle text-success';
    }
    if (str_contains($act, 'verifikasi') || str_contains($act, 'pengaduan')) {
        return 'bg-warning-subtle text-warning-emphasis';
    }
    if (str_contains($act, 'ekspor') || str_contains($act, 'profil')) {
        return 'bg-info-subtle text-info';
    }
    return 'bg-primary-subtle text-primary';
};

$formatTanggalIndo = static function (string $ymd): array {
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $ymd)) {
        return ['label' => $ymd, 'tag' => ''];
    }
    $hariMap  = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    $bulanMap = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $ts       = strtotime($ymd);
    $label    = $hariMap[(int) date('w', $ts)] . ', ' . date('d', $ts) . ' ' . $bulanMap[(int) date('n', $ts)] . ' ' . date('Y', $ts);
    $tag      = '';
    if ($ymd === date('Y-m-d')) {
        $tag = 'Hari Ini';
    } elseif ($ymd === date('Y-m-d', strtotime('-1 day'))) {
        $tag = 'Kemarin';
    }
    return ['label' => $label, 'tag' => $tag];
};

$quickPeriodUrl = static function (string $p) use ($keyword, $selected_petugas, $selected_cabang): string {
    $params = array_filter([
        'q'       => $keyword !== '' ? $keyword : null,
        'petugas' => $selected_petugas !== '' ? $selected_petugas : null,
        'cabang'  => $selected_cabang !== 'SEMUA' ? $selected_cabang : null,
        'periode' => $p !== 'SEMUA' ? $p : null,
    ]);
    return base_url('admin/aktivitas' . (!empty($params) ? ('?' . http_build_query($params)) : ''));
};
?>
<?= $this->extend('admin/layout/main') ?>

<?= $this->section('topbar-actions') ?>
<a href="<?= base_url('admin/audit-log') ?>" class="btn btn-sm btn-outline-primary" style="border-radius: 10px; font-size: 12px; font-weight: 600;">
    <i class="ti ti-shield-check me-1" aria-hidden="true"></i> Lihat Audit Log Admin
</a>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="content-wrap">
    <!-- Panel Filter & Pencarian -->
    <div class="panel-card mb-3">
        <div class="panel-heading">
            <div>
                <h2>Log Aktivitas Petugas Operasional</h2>
                <div class="panel-subtitle">Dikelompokkan otomatis per hari. Pantau jejak akses, verifikasi KYC, konfirmasi iuran, cetak kartu, dan tanggapan pengaduan.</div>
            </div>
            <span class="status-pill"><i class="ti ti-activity" aria-hidden="true"></i> Monitoring Aktif</span>
        </div>

        <form method="GET" action="<?= base_url('admin/aktivitas') ?>" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label for="aktivitasSearch" class="form-label fw-semibold mb-1" style="font-size: 12px;">Cari Nama, NIK, atau Detail</label>
                <input id="aktivitasSearch" type="text" name="q" value="<?= esc($keyword) ?>" class="form-control form-control-sm" placeholder="Ketik kata kunci...">
            </div>
            <div class="col-md-3">
                <label for="aktivitasPetugas" class="form-label fw-semibold mb-1" style="font-size: 12px;">Filter Petugas</label>
                <select id="aktivitasPetugas" name="petugas" class="form-select form-select-sm">
                    <option value="">Semua Petugas</option>
                    <?php foreach ($petugas_list as $ptg): ?>
                        <?php $pid = (string) ($ptg['id'] ?? ''); ?>
                        <option value="<?= esc($pid) ?>" <?= $selected_petugas === $pid ? 'selected' : '' ?>>
                            <?= esc((string) ($ptg['nama_lengkap'] ?? '-')) ?> (<?= esc(strtoupper((string) ($ptg['role'] ?? ''))) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label for="aktivitasCabang" class="form-label fw-semibold mb-1" style="font-size: 12px;">Filter Cabang</label>
                <select id="aktivitasCabang" name="cabang" class="form-select form-select-sm">
                    <option value="SEMUA" <?= $selected_cabang === 'SEMUA' ? 'selected' : '' ?>>Semua Cabang</option>
                    <option value="NASIONAL" <?= $selected_cabang === 'NASIONAL' ? 'selected' : '' ?>>NASIONAL</option>
                    <?php foreach ($cabang_list as $cb): ?>
                        <?php $kode = strtoupper((string) ($cb['kode_cabang'] ?? '')); ?>
                        <option value="<?= esc($kode) ?>" <?= $selected_cabang === $kode ? 'selected' : '' ?>>
                            <?= esc((string) ($cb['nama_cabang'] ?? $kode)) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label for="aktivitasTanggal" class="form-label fw-semibold mb-1" style="font-size: 12px;">Filter Tanggal</label>
                <input id="aktivitasTanggal" type="date" name="tanggal" value="<?= esc($tanggal) ?>" class="form-control form-control-sm">
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1" style="border-radius: 9px; font-weight: 600;">Cari</button>
                <a href="<?= base_url('admin/aktivitas') ?>" class="btn btn-light border btn-sm" style="border-radius: 9px;">Reset</a>
            </div>
        </form>

        <!-- Tombol Cepat Periode -->
        <div class="d-flex flex-wrap align-items-center gap-2 mt-3 pt-2 border-top">
            <span class="text-muted fw-semibold" style="font-size: 11.5px;">Periode Cepat:</span>
            <?php
            $periodes = [
                'SEMUA'    => 'Semua Hari',
                'HARI_INI' => 'Hari Ini',
                'KEMARIN'  => 'Kemarin',
                '7_HARI'   => '7 Hari Terakhir',
                '30_HARI'  => '30 Hari Terakhir',
            ];
            foreach ($periodes as $pKey => $pLabel):
                $isActiveP = ($tanggal === '' && $periode === $pKey);
            ?>
                <a href="<?= esc($quickPeriodUrl($pKey)) ?>"
                   class="btn btn-sm <?= $isActiveP ? 'btn-primary' : 'btn-light border text-dark' ?>"
                   style="border-radius: 999px; font-size: 11.5px; padding: 3px 12px; font-weight: 600;">
                    <?= esc($pLabel) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Daftar Log Petugas Dikelompokkan per Hari -->
    <?php if (!$has_log_table): ?>
        <div class="panel-card">
            <div class="alert alert-warning mb-0" role="alert" style="font-size: 13px;">
                Tabel <code>log_aktivitas_petugas</code> belum tersedia. Jalankan perintah <code>php spark migrate</code> di terminal.
            </div>
        </div>
    <?php elseif (empty($grouped_logs)): ?>
        <div class="panel-card text-center text-muted py-5" style="font-size: 13px;">
            <i class="ti ti-calendar-off d-block mb-2" style="font-size: 28px; opacity: 0.5;"></i>
            Belum ada catatan aktivitas petugas yang sesuai filter tanggal, cabang, atau kata kunci.
        </div>
    <?php else: ?>
        <?php foreach ($grouped_logs as $dayKey => $dayRows): ?>
            <?php $dayInfo = $formatTanggalIndo((string) $dayKey); ?>
            <div class="panel-card mb-3">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 pb-2 mb-2 border-bottom">
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-primary bg-opacity-10 text-primary px-2 py-1" style="border-radius: 8px; font-size: 12px;">
                            <i class="ti ti-calendar-event me-1" aria-hidden="true"></i><?= esc($dayInfo['label']) ?>
                        </span>
                        <?php if ($dayInfo['tag'] !== ''): ?>
                            <span class="badge bg-success-subtle text-success rounded-pill" style="font-size: 11px;">
                                <?= esc($dayInfo['tag']) ?>
                            </span>
                        <?php endif; ?>
                    </div>
                    <span class="text-muted fw-semibold" style="font-size: 12px;">
                        <?= count($dayRows) ?> aktivitas tercatat
                    </span>
                </div>

                <div class="table-responsive">
                    <table class="table card-table table-vcenter mb-0" style="font-size: 12.5px;">
                        <thead>
                            <tr>
                                <th style="width: 85px;">Jam</th>
                                <th style="width: 170px;">Petugas</th>
                                <th style="width: 105px;">Cabang</th>
                                <th style="width: 140px;">Aktivitas</th>
                                <th style="width: 140px;">Target NIK</th>
                                <th>Keterangan</th>
                                <th style="width: 105px;">IP / Akses</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($dayRows as $row): ?>
                                <?php
                                $ipRaw   = trim((string) ($row['ip_address'] ?? ''));
                                $isLocal = ($ipRaw === '::1' || $ipRaw === '127.0.0.1');
                                ?>
                                <tr>
                                    <td class="fw-semibold text-dark" style="white-space: nowrap;">
                                        <?= !empty($row['created_at']) ? date('H:i:s', strtotime((string) $row['created_at'])) : '-' ?>
                                    </td>
                                    <td>
                                        <div class="fw-bold"><?= esc((string) ($row['nama_petugas'] ?? 'Petugas')) ?></div>
                                        <div class="text-muted" style="font-size: 11px;"><?= esc((string) ($row['email_petugas'] ?? '-')) ?></div>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary-subtle text-secondary"><?= esc((string) ($row['kode_cabang'] ?: 'NASIONAL')) ?></span>
                                    </td>
                                    <td>
                                        <span class="badge <?= $badgeClass((string) ($row['aktivitas'] ?? '')) ?>">
                                            <?= esc((string) ($row['aktivitas'] ?? '-')) ?>
                                        </span>
                                    </td>
                                    <td><code><?= esc((string) ($row['target_nik'] ?: '-')) ?></code></td>
                                    <td><?= esc((string) ($row['detail'] ?? '-')) ?></td>
                                    <td style="white-space: nowrap;">
                                        <div class="text-muted" style="font-size: 12px;"><?= esc($ipRaw !== '' ? $ipRaw : '-') ?></div>
                                        <?php if ($isLocal): ?>
                                            <span class="text-muted" style="font-size: 10px;">Localhost</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endforeach; ?>

        <div class="panel-card py-2">
            <?= $this->include('components/pagination_bar') ?>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>