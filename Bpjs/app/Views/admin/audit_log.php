<?php
/** @var bool $has_table */
/** @var array<string, array<int, array<string, mixed>>> $grouped_logs */
/** @var array<int, string> $actions */
/** @var array<string, int> $pagination */
/** @var string $keyword */
/** @var string $action_filter */
/** @var string $tanggal */
/** @var string $periode */
$has_table     = !empty($has_table);
$grouped_logs  = isset($grouped_logs) && is_array($grouped_logs) ? $grouped_logs : [];
$actions       = isset($actions) && is_array($actions) ? $actions : [];
$keyword       = (string) ($keyword ?? '');
$action_filter = (string) ($action_filter ?? 'SEMUA');
$tanggal       = (string) ($tanggal ?? '');
$periode       = (string) ($periode ?? 'SEMUA');

$badgeClass = static function (string $action): string {
    $act = strtoupper($action);
    if (str_contains($act, 'DELETE') || str_contains($act, 'MAINTENANCE')) {
        return 'bg-danger-subtle text-danger';
    }
    if (str_contains($act, 'CRUD') || str_contains($act, 'ROLE') || str_contains($act, 'CABANG')) {
        return 'bg-warning-subtle text-warning-emphasis';
    }
    if (str_contains($act, 'CREATE') || str_contains($act, 'STORE')) {
        return 'bg-success-subtle text-success';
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

$quickPeriodUrl = static function (string $p) use ($keyword, $action_filter): string {
    $params = array_filter([
        'q'       => $keyword !== '' ? $keyword : null,
        'action'  => $action_filter !== 'SEMUA' ? $action_filter : null,
        'periode' => $p !== 'SEMUA' ? $p : null,
    ]);
    return base_url('admin/audit-log' . (!empty($params) ? ('?' . http_build_query($params)) : ''));
};
?>
<?= $this->extend('admin/layout/main') ?>

<?= $this->section('content') ?>
<div class="content-wrap">
    <!-- Panel Filter & Pencarian -->
    <div class="panel-card mb-3">
        <div class="panel-heading">
            <div>
                <h2>Rekam Jejak Aksi Sensitif Administrator</h2>
                <div class="panel-subtitle">Dikelompokkan otomatis per hari. Mencatat perubahan CRUD, penugasan cabang, banner, pengaturan sistem, dan penghapusan data.</div>
            </div>
            <span class="status-pill"><i class="ti ti-shield-check" aria-hidden="true"></i> Audit Aktif</span>
        </div>

        <form method="GET" action="<?= base_url('admin/audit-log') ?>" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label for="auditSearch" class="form-label fw-semibold mb-1" style="font-size: 12px;">Cari Aktor, Entitas, Detail, atau IP</label>
                <input id="auditSearch" type="text" name="q" value="<?= esc($keyword) ?>" class="form-control form-control-sm" placeholder="Contoh: banner, toggle, Arif, atau ID...">
            </div>
            <div class="col-md-3">
                <label for="auditActionFilter" class="form-label fw-semibold mb-1" style="font-size: 12px;">Filter Jenis Aksi</label>
                <select id="auditActionFilter" name="action" class="form-select form-select-sm">
                    <option value="SEMUA" <?= $action_filter === 'SEMUA' ? 'selected' : '' ?>>Semua Aksi</option>
                    <?php foreach ($actions as $act): ?>
                        <option value="<?= esc($act) ?>" <?= $action_filter === strtoupper($act) ? 'selected' : '' ?>>
                            <?= esc($act) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label for="auditDateFilter" class="form-label fw-semibold mb-1" style="font-size: 12px;">Filter Tanggal Spesifik</label>
                <input id="auditDateFilter" type="date" name="tanggal" value="<?= esc($tanggal) ?>" class="form-control form-control-sm">
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1" style="border-radius: 9px; font-weight: 600;">
                    <i class="ti ti-search me-1" aria-hidden="true"></i> Cari
                </button>
                <a href="<?= base_url('admin/audit-log') ?>" class="btn btn-light border btn-sm" style="border-radius: 9px;">Reset</a>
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

    <!-- Daftar Log Dikelompokkan per Hari -->
    <?php if (!$has_table): ?>
        <div class="panel-card">
            <div class="alert alert-warning mb-0" role="alert" style="font-size: 13px;">
                Tabel <code>audit_logs</code> belum tersedia. Jalankan perintah <code>php spark migrate</code> di terminal.
            </div>
        </div>
    <?php elseif (empty($grouped_logs)): ?>
        <div class="panel-card text-center text-muted py-5" style="font-size: 13px;">
            <i class="ti ti-calendar-off d-block mb-2" style="font-size: 28px; opacity: 0.5;"></i>
            Belum ada catatan audit log yang sesuai filter tanggal atau kata kunci.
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
                                <th style="width: 90px;">Jam</th>
                                <th style="width: 150px;">Aktor</th>
                                <th style="width: 155px;">Aksi</th>
                                <th style="width: 145px;">Target Entitas</th>
                                <th>Keterangan Perubahan</th>
                                <th style="width: 115px;">IP / Akses</th>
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
                                        <div class="fw-bold"><?= esc((string) ($row['actor_name'] ?? 'Admin')) ?></div>
                                        <div class="text-muted" style="font-size: 11px;">
                                            <?= esc(strtoupper((string) ($row['actor_role'] ?? 'admin'))) ?> #<?= (int) ($row['user_id'] ?? 0) ?>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge <?= $badgeClass((string) ($row['action'] ?? '')) ?>">
                                            <?= esc((string) ($row['action'] ?? '-')) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <code><?= esc((string) ($row['entity'] ?? '-')) ?><?= !empty($row['entity_id']) ? ('#' . esc((string) $row['entity_id'])) : '' ?></code>
                                    </td>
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