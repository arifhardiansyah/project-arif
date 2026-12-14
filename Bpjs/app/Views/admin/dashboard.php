<?php
$cabang_list      = $cabang_list ?? [];
$cabang_list      = is_array($cabang_list) ? $cabang_list : [];
$selected_cabang  = strtoupper(trim((string) ($selected_cabang ?? 'SEMUA')));
$active_cabang    = $active_cabang ?? null;
$active_cabang    = is_array($active_cabang) ? $active_cabang : null;
$cabang_rekap     = $cabang_rekap ?? [];
$cabang_rekap     = is_array($cabang_rekap) ? $cabang_rekap : [];
$recent_logs      = $recent_logs ?? [];
$recent_logs      = is_array($recent_logs) ? $recent_logs : [];
$recent_users     = $recent_users ?? [];
$recent_users     = is_array($recent_users) ? $recent_users : [];
$settings         = $settings ?? [];
$settings         = is_array($settings) ? $settings : [];
$has_log_table    = !empty($has_log_table);
$total_users      = (int) ($total_users ?? 0);
$total_peserta    = (int) ($total_peserta ?? 0);
$total_petugas    = (int) ($total_petugas ?? 0);
$log_hari_ini     = (int) ($log_hari_ini ?? 0);
$chart_data       = (string) ($chart_data ?? '[0,0,0,0,0,0,0]');
$chart_categories = (string) ($chart_categories ?? '[]');

$isNasional = ($selected_cabang === 'SEMUA');
$cabQuery   = !$isNasional ? ('?cabang=' . urlencode($selected_cabang)) : '';
?>
<?= $this->extend('admin/layout/main') ?>

<?= $this->section('topbar-actions') ?>
<div class="d-flex align-items-center gap-2 flex-wrap">
    <?php if (!empty($cabang_list)): ?>
        <form method="GET" action="<?= base_url('admin/dashboard') ?>" class="m-0 d-flex align-items-center gap-2">
            <label for="pantauCabangSel" class="small fw-bold text-muted mb-0" style="font-size: 11px;">Pantau Cabang:</label>
            <select id="pantauCabangSel" name="cabang" class="form-select form-select-sm fw-semibold" style="min-width: 220px; border-radius: 10px;" onchange="this.form.submit()">
                <option value="SEMUA" <?= $isNasional ? 'selected' : '' ?>>Nasional (Semua Cabang)</option>
                <?php foreach ($cabang_list as $cb): ?>
                    <option value="<?= esc((string) $cb['kode_cabang']) ?>" <?= $selected_cabang === strtoupper((string) $cb['kode_cabang']) ? 'selected' : '' ?>>
                        <?= esc((string) $cb['nama_cabang']) ?> (<?= esc((string) $cb['kode_cabang']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </form>
    <?php endif; ?>
    <a href="<?= base_url('admin/statistik') ?>" class="btn btn-sm btn-outline-primary" style="border-radius: 10px; font-size: 11.5px; font-weight: 600;">
        <i class="ti ti-chart-pie me-1"></i> Edit Statistik JKN
    </a>
</div>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="content-wrap">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show mb-3" role="alert" style="font-size: 12px; border-radius: 12px;">
            <?= esc((string) session()->getFlashdata('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    <?php endif; ?>

    <div id="dashboardLiveAlert" class="d-none mb-3"></div>

    <?php if ($active_cabang): ?>
        <div class="alert alert-primary border-0 shadow-sm mb-3 d-flex align-items-center justify-content-between flex-wrap gap-2" style="font-size: 12px; border-radius: 14px;">
            <div>
                <i class="ti ti-building-community me-1"></i>
                <strong>Fokus Pemantauan Cabang:</strong> <?= esc((string) ($active_cabang['nama_cabang'] ?? '-')) ?>
                (<?= esc((string) ($active_cabang['kode_cabang'] ?? '-')) ?> &bull; <?= esc((string) ($active_cabang['kanwil'] ?? '-')) ?>)
            </div>
            <div class="d-flex gap-2">
                <a href="<?= base_url('admin/peserta' . $cabQuery) ?>" class="btn btn-sm btn-light fw-semibold" style="font-size: 11px; border-radius: 8px;">User Cabang</a>
                <a href="<?= base_url('admin/roles' . $cabQuery . '&role=petugas') ?>" class="btn btn-sm btn-light fw-semibold" style="font-size: 11px; border-radius: 8px;">Petugas Cabang</a>
                <a href="<?= base_url('admin/aktivitas' . $cabQuery) ?>" class="btn btn-sm btn-light fw-semibold" style="font-size: 11px; border-radius: 8px;">Log Cabang</a>
                <a href="<?= base_url('admin/dashboard') ?>" class="btn btn-sm btn-primary fw-semibold" style="font-size: 11px; border-radius: 8px;">Reset ke Nasional</a>
            </div>
        </div>
    <?php endif; ?>

    <!-- 4 Kartu Statistik Dinamis per Cabang / Nasional -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="panel-card d-flex align-items-center gap-3 h-100">
                <div class="stat-icon"><i class="ti ti-users"></i></div>
                <div>
                    <div class="stat-label"><?= $isNasional ? 'Total Akun Terdaftar' : 'Pendaftar di Cabang' ?></div>
                    <div class="stat-number"><?= number_format($total_users) ?></div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="panel-card d-flex align-items-center gap-3 h-100">
                <div class="stat-icon green"><i class="ti ti-id-badge-2"></i></div>
                <div>
                    <div class="stat-label"><?= $isNasional ? 'Peserta JKN Aktif' : 'Peserta Aktif Cabang' ?></div>
                    <div class="stat-number"><?= number_format($total_peserta) ?></div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="panel-card d-flex align-items-center gap-3 h-100">
                <div class="stat-icon teal"><i class="ti ti-user-shield"></i></div>
                <div>
                    <div class="stat-label"><?= $isNasional ? 'Total Petugas Cabang' : 'Petugas di Cabang Ini' ?></div>
                    <div class="stat-number"><?= number_format($total_petugas) ?></div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="panel-card d-flex align-items-center gap-3 h-100">
                <div class="stat-icon" style="background:#fef3c7; color:#d97706;"><i class="ti ti-activity"></i></div>
                <div>
                    <div class="stat-label">Log Petugas Hari Ini</div>
                    <div class="stat-number"><?= number_format($log_hari_ini) ?></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Grafik Pendaftaran & Sakelar Kontrol Home -->
    <div class="dashboard-grid mb-4">
        <div class="panel-card">
            <div class="panel-heading">
                <div>
                    <h2><?= $isNasional ? 'Tren Pendaftaran Akun (7 Hari Terakhir)' : 'Tren Pendaftaran JKN Cabang (7 Hari Terakhir)' ?></h2>
                    <div class="panel-subtitle">Cakupan: <?= esc((string) ($active_cabang['nama_cabang'] ?? 'Seluruh Kantor Cabang Nasional')) ?></div>
                </div>
                <span class="status-pill"><i class="ti ti-database"></i> Real-time DB</span>
            </div>
            <div id="chart-pendaftaran" style="min-height: 245px;"></div>
        </div>

        <div class="panel-card">
            <div class="panel-heading">
                <div>
                    <h2>Kontrol Halaman Home &amp; Dashboard</h2>
                    <div class="panel-subtitle">Atur tampilan publik &amp; data statistik (simpan tanpa refresh)</div>
                </div>
                <span id="settingsSaveState" class="badge bg-success-subtle d-none">Tersimpan</span>
            </div>

            <form id="formHomeSettings" action="<?= base_url('admin/settings/update') ?>" method="POST">
                <?= csrf_field() ?>

                <div class="data-row">
                    <div>
                        <label for="swShowChart" class="row-title mb-0" style="cursor: pointer;">Tampilkan Diagram Data JKN</label>
                        <div class="row-desc">Menampilkan 3 diagram statistik di Home &amp; Dashboard</div>
                    </div>
                    <div class="form-check form-switch m-0">
                        <input id="swShowChart" class="form-check-input home-setting-input" type="checkbox" name="show_home_chart" value="1"
                            <?= ($settings['show_home_chart'] ?? '1') === '1' ? 'checked' : '' ?>>
                    </div>
                </div>

                <div class="data-row">
                    <div>
                        <label for="swShowAnn" class="row-title mb-0" style="cursor: pointer;">Banner Pengumuman Home</label>
                        <div class="row-desc">Tampilkan info penting di beranda &amp; dashboard</div>
                    </div>
                    <div class="form-check form-switch m-0">
                        <input id="swShowAnn" class="form-check-input home-setting-input" type="checkbox" name="show_home_announcement" value="1"
                            <?= ($settings['show_home_announcement'] ?? '1') === '1' ? 'checked' : '' ?>>
                    </div>
                </div>

                <div class="pt-2 pb-3 border-bottom">
                    <label for="inAnnText" class="form-label mb-1" style="font-size: 11px; font-weight: 700;">Teks Banner Pengumuman</label>
                    <input id="inAnnText" type="text" name="announcement_text" class="form-control form-control-sm home-setting-input"
                           value="<?= esc((string) ($settings['announcement_text'] ?? '')) ?>"
                           placeholder="Masukkan teks pengumuman singkat...">
                </div>

                <div class="data-row">
                    <div>
                        <label for="swMaint" class="row-title text-danger mb-0" style="cursor: pointer;">Mode Maintenance</label>
                        <div class="row-desc">Tutup sementara akses publik (Admin tetap via /portal-admin/login)</div>
                    </div>
                    <div class="form-check form-switch m-0">
                        <input id="swMaint" class="form-check-input home-setting-input" type="checkbox" name="maintenance_mode" value="1"
                            <?= ($settings['maintenance_mode'] ?? '0') === '1' ? 'checked' : '' ?>>
                    </div>
                </div>

                <div class="d-grid gap-2 mt-3">
                    <button type="submit" id="btnSaveHomeSettings" class="btn btn-primary btn-sm" style="border-radius: 10px; font-weight: 600;">
                        <i class="ti ti-device-floppy me-1"></i> Simpan Pengaturan Home
                    </button>
                    <a href="<?= base_url('admin/statistik') ?>" class="btn btn-outline-primary btn-sm" style="border-radius: 10px; font-weight: 600;">
                        <i class="ti ti-chart-pie me-1"></i> Ubah Angka &amp; Persentase Statistik Data JKN
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Pemantauan Sebaran Kantor Cabang -->
    <?php if (!empty($cabang_rekap)): ?>
        <div class="panel-card mb-4">
            <div class="panel-heading">
                <div>
                    <h2>Monitoring Kantor Cabang</h2>
                    <div class="panel-subtitle">Pantau jumlah petugas, pendaftar, peserta aktif, serta aktivitas tiap cabang</div>
                </div>
                <a href="<?= base_url('admin/roles' . $cabQuery) ?>" class="row-tag purple">+ Tambah Petugas Cabang</a>
            </div>

            <div class="table-responsive">
                <table class="table table-vcenter card-table mb-0" style="font-size: 12px;">
                    <thead>
                        <tr>
                            <th>Kantor Cabang</th>
                            <th>Kanwil</th>
                            <th class="text-center">Petugas</th>
                            <th class="text-center">Pendaftar</th>
                            <th class="text-center">JKN Aktif</th>
                            <th class="text-center">Total Log</th>
                            <th class="text-end">Pantau</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cabang_rekap as $cr): ?>
                            <tr>
                                <td>
                                    <div class="fw-bold"><?= esc((string) $cr['nama_cabang']) ?></div>
                                    <div class="text-muted" style="font-size: 10.5px;">Kode: <?= esc((string) $cr['kode_cabang']) ?></div>
                                </td>
                                <td class="text-muted"><?= esc((string) $cr['kanwil']) ?></td>
                                <td class="text-center"><span class="badge bg-info-subtle text-info"><?= (int) $cr['jml_petugas'] ?></span></td>
                                <td class="text-center fw-semibold"><?= (int) $cr['jml_pendaftar'] ?></td>
                                <td class="text-center"><span class="badge bg-success-subtle text-success"><?= (int) $cr['jml_aktif'] ?></span></td>
                                <td class="text-center"><span class="badge bg-secondary-subtle"><?= (int) $cr['jml_log'] ?></span></td>
                                <td class="text-end" style="white-space: nowrap;">
                                    <a href="<?= base_url('admin/dashboard?cabang=' . urlencode((string) $cr['kode_cabang'])) ?>" class="btn btn-sm btn-outline-primary px-2 py-1" style="font-size: 10.5px; border-radius: 6px;">Fokus</a>
                                    <a href="<?= base_url('admin/peserta?cabang=' . urlencode((string) $cr['kode_cabang'])) ?>" class="btn btn-sm btn-outline-secondary px-2 py-1" style="font-size: 10.5px; border-radius: 6px;">User</a>
                                    <a href="<?= base_url('admin/roles?cabang=' . urlencode((string) $cr['kode_cabang']) . '&role=petugas') ?>" class="btn btn-sm btn-outline-info px-2 py-1" style="font-size: 10.5px; border-radius: 6px;">Petugas</a>
                                    <a href="<?= base_url('admin/aktivitas?cabang=' . urlencode((string) $cr['kode_cabang'])) ?>" class="btn btn-sm btn-outline-dark px-2 py-1" style="font-size: 10.5px; border-radius: 6px;">Log</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

    <!-- Baris Bawah: Log Aktivitas Petugas Terbaru + Pengguna Terbaru -->
    <div class="row g-3">
        <div class="col-lg-6">
            <div class="panel-card h-100">
                <div class="panel-heading">
                    <div>
                        <h2>Log Aktivitas Petugas Terbaru</h2>
                        <div class="panel-subtitle">Jejak akses &amp; tindakan petugas<?= $active_cabang ? ' cabang ' . esc((string) ($active_cabang['nama_cabang'] ?? '')) : '' ?></div>
                    </div>
                    <a href="<?= base_url('admin/aktivitas' . $cabQuery) ?>" class="row-tag purple">Lihat Semua Log &rarr;</a>
                </div>

                <?php if (!$has_log_table): ?>
                    <div class="alert alert-warning small mb-0">Tabel <code>log_aktivitas_petugas</code> belum dibuat.</div>
                <?php elseif (empty($recent_logs)): ?>
                    <div class="text-center text-muted py-4 small">Belum ada aktivitas petugas pada cakupan cabang ini.</div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table mb-0" style="font-size: 11.5px;">
                            <thead>
                                <tr>
                                    <th>Petugas &amp; Cabang</th>
                                    <th>Aktivitas</th>
                                    <th>Waktu</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_logs as $lg): ?>
                                    <tr>
                                        <td>
                                            <div class="fw-bold"><?= esc((string) ($lg['nama_petugas'] ?? 'Petugas')) ?></div>
                                            <div class="text-muted" style="font-size: 10px;"><?= esc((string) ($lg['kode_cabang'] ?: 'NASIONAL')) ?></div>
                                        </td>
                                        <td>
                                            <span class="badge bg-primary-subtle mb-1"><?= esc((string) ($lg['aktivitas'] ?? '-')) ?></span>
                                            <div class="text-muted" style="font-size: 10.5px;"><?= esc(mb_strimwidth((string) ($lg['detail'] ?? ''), 0, 58, '...')) ?></div>
                                        </td>
                                        <td class="text-muted" style="white-space: nowrap; font-size: 10.5px;">
                                            <?= !empty($lg['created_at']) ? date('d M H:i', strtotime((string) $lg['created_at'])) : '-' ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="panel-card h-100">
                <div class="panel-heading">
                    <div>
                        <h2>Pengguna Terbaru<?= $active_cabang ? ' (' . esc((string) ($active_cabang['kode_cabang'] ?? '')) . ')' : '' ?></h2>
                        <div class="panel-subtitle">Akun terakhir pada cakupan terpilih</div>
                    </div>
                    <a href="<?= base_url('admin/peserta' . $cabQuery) ?>" class="row-tag purple">Kelola Peserta &rarr;</a>
                </div>

                <div class="table-responsive">
                    <table class="table table-vcenter card-table mb-0" style="font-size: 11.5px;">
                        <thead>
                            <tr>
                                <th>Nama &amp; NIK</th>
                                <th>Role</th>
                                <th>Status JKN</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($recent_users)): ?>
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-4">Belum ada data pengguna pada cabang ini.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($recent_users as $u): ?>
                                    <?php
                                    $uRole        = strtolower(trim((string) ($u['role'] ?? 'user')));
                                    $roleBadgeCls = $uRole === 'admin'
                                        ? 'bg-primary-subtle'
                                        : ($uRole === 'petugas' ? 'bg-info-subtle' : 'bg-secondary-subtle');
                                    ?>
                                    <tr>
                                        <td>
                                            <div class="fw-bold"><?= esc((string) ($u['nama_lengkap'] ?? '-')) ?></div>
                                            <div class="text-muted" style="font-size: 10px;"><?= esc((string) ($u['nik'] ?? '-')) ?></div>
                                        </td>
                                        <td>
                                            <span class="badge <?= $roleBadgeCls ?>">
                                                <?= esc(strtoupper($uRole)) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if (!empty($u['is_jkn_registered']) && (int) $u['is_jkn_registered'] === 1): ?>
                                                <span class="badge bg-success-subtle">Aktif JKN</span>
                                            <?php else: ?>
                                                <span class="badge bg-warning-subtle">Belum Aktif</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    // 1. Grafik Pendaftaran 7 Hari
    const options = {
        chart: {
            type: 'area',
            height: 245,
            toolbar: { show: false },
            fontFamily: 'Inter, sans-serif'
        },
        series: [{
            name: 'Pendaftar Baru',
            data: <?= $chart_data ?>
        }],
        xaxis: {
            categories: <?= $chart_categories ?>
        },
        colors: ['#0d6efd'],
        fill: {
            type: 'gradient',
            gradient: { shadeIntensity: 1, opacityFrom: 0.35, opacityTo: 0.05 }
        },
        dataLabels: { enabled: false },
        stroke: { curve: 'smooth', width: 2.5 },
        yaxis: { min: 0, forceNiceScale: true }
    };

    const chartEl = document.querySelector("#chart-pendaftaran");
    if (chartEl) {
        new ApexCharts(chartEl, options).render();
    }

    // 2. Simpan Pengaturan Home & Mode Maintenance via AJAX tanpa refresh
    const formSettings = document.getElementById('formHomeSettings');
    const btnSave      = document.getElementById('btnSaveHomeSettings');
    const stateBadge   = document.getElementById('settingsSaveState');
    const liveAlert    = document.getElementById('dashboardLiveAlert');
    let alertTimer     = null;

    function showLiveAlert(type, msg) {
        if (!liveAlert) return;
        if (alertTimer) clearTimeout(alertTimer);

        liveAlert.className = 'alert alert-' + type + ' alert-dismissible fade show mb-3';
        liveAlert.style.fontSize = '12px';
        liveAlert.style.borderRadius = '12px';
        liveAlert.innerHTML = '<span></span><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>';
        liveAlert.querySelector('span').textContent = msg;

        if (type === 'success') {
            alertTimer = setTimeout(function () {
                liveAlert.className = 'd-none mb-3';
            }, 3500);
        }
    }

    if (formSettings && stateBadge) {
        formSettings.querySelectorAll('.home-setting-input').forEach(function (inp) {
            inp.addEventListener('change', function () {
                stateBadge.className = 'badge bg-warning-subtle';
                stateBadge.textContent = 'Belum disimpan';
            });
            inp.addEventListener('input', function () {
                stateBadge.className = 'badge bg-warning-subtle';
                stateBadge.textContent = 'Belum disimpan';
            });
        });
    }

    if (formSettings && btnSave) {
        formSettings.addEventListener('submit', async function (e) {
            e.preventDefault();
            const origHtml = btnSave.innerHTML;
            btnSave.disabled = true;
            btnSave.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>Menyimpan...';

            try {
                const resp = await fetch(formSettings.action, {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    body: new FormData(formSettings),
                });
                const data = await resp.json();

                if (data && data.csrf_token && data.csrf_hash) {
                    document.querySelectorAll('input[name="' + data.csrf_token + '"]').forEach(function (el) {
                        el.value = data.csrf_hash;
                    });
                }

                if (!resp.ok || !data || !data.ok) {
                    showLiveAlert('danger', (data && data.message) ? data.message : 'Gagal menyimpan pengaturan Home.');
                    return;
                }

                if (stateBadge) {
                    stateBadge.className = 'badge bg-success-subtle';
                    stateBadge.textContent = 'Tersimpan';
                }
                showLiveAlert('success', data.message || 'Pengaturan halaman Home berhasil disimpan.');
            } catch (err) {
                formSettings.submit();
            } finally {
                btnSave.disabled = false;
                btnSave.innerHTML = origHtml;
            }
        });
    }
});
</script>

<?= $this->endSection() ?>