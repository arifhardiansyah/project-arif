<?php
$keyword                 = (string) ($keyword ?? '');
$cabang_list             = isset($cabang_list) && is_array($cabang_list) ? $cabang_list : [];
$selected_cabang         = (string) ($selected_cabang ?? 'SEMUA');
$selected_status         = (string) ($selected_status ?? 'SEMUA');
$counts                  = isset($counts) && is_array($counts) ? $counts : ['semua' => 0, 'aktif' => 0, 'proses' => 0, 'belum_daftar' => 0];
$filtered_total          = (int) ($filtered_total ?? 0);
$peserta_aktif_by_cabang = isset($peserta_aktif_by_cabang) && is_array($peserta_aktif_by_cabang) ? $peserta_aktif_by_cabang : [];
$peserta_proses          = isset($peserta_proses) && is_array($peserta_proses) ? $peserta_proses : [];
$peserta_belum_daftar    = isset($peserta_belum_daftar) && is_array($peserta_belum_daftar) ? $peserta_belum_daftar : [];

$statusUrl = static function (string $st) use ($keyword, $selected_cabang): string {
    $params = array_filter([
        'q'      => $keyword !== '' ? $keyword : null,
        'cabang' => $selected_cabang !== 'SEMUA' ? $selected_cabang : null,
        'status' => $st !== 'SEMUA' ? $st : null,
    ]);
    return base_url('admin/peserta' . (!empty($params) ? ('?' . http_build_query($params)) : ''));
};
?>
<?= $this->extend('admin/layout/main') ?>

<?= $this->section('content') ?>
<div class="content-wrap">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show mb-3" role="alert" style="font-size: 12.5px; border-radius: 12px;">
            <?= esc((string) session()->getFlashdata('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert" style="font-size: 12.5px; border-radius: 12px;">
            <?= esc((string) session()->getFlashdata('error')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    <?php endif; ?>

    <!-- 4 Kartu Ringkasan (Khusus Peserta role = user) -->
    <div class="row g-3 mb-3">
        <div class="col-sm-6 col-xl-3">
            <a href="<?= esc($statusUrl('SEMUA')) ?>" class="text-decoration-none">
                <div class="panel-card d-flex align-items-center gap-3 h-100 <?= $selected_status === 'SEMUA' ? 'border border-primary' : '' ?>">
                    <div class="stat-icon"><i class="ti ti-users"></i></div>
                    <div>
                        <div class="stat-label">Total Akun Peserta</div>
                        <div class="stat-number"><?= number_format((int) $counts['semua']) ?></div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-sm-6 col-xl-3">
            <a href="<?= esc($statusUrl('AKTIF')) ?>" class="text-decoration-none">
                <div class="panel-card d-flex align-items-center gap-3 h-100 <?= $selected_status === 'AKTIF' ? 'border border-success' : '' ?>">
                    <div class="stat-icon green"><i class="ti ti-id-badge-2"></i></div>
                    <div>
                        <div class="stat-label">Peserta Aktif JKN</div>
                        <div class="stat-number"><?= number_format((int) $counts['aktif']) ?></div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-sm-6 col-xl-3">
            <a href="<?= esc($statusUrl('PROSES')) ?>" class="text-decoration-none">
                <div class="panel-card d-flex align-items-center gap-3 h-100 <?= $selected_status === 'PROSES' ? 'border border-warning' : '' ?>">
                    <div class="stat-icon" style="background:#fef3c7; color:#d97706;"><i class="ti ti-clock-hour-4"></i></div>
                    <div>
                        <div class="stat-label">Proses Verifikasi / Iuran</div>
                        <div class="stat-number"><?= number_format((int) $counts['proses']) ?></div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-sm-6 col-xl-3">
            <a href="<?= esc($statusUrl('BELUM_DAFTAR')) ?>" class="text-decoration-none">
                <div class="panel-card d-flex align-items-center gap-3 h-100 <?= $selected_status === 'BELUM_DAFTAR' ? 'border border-secondary' : '' ?>">
                    <div class="stat-icon teal"><i class="ti ti-user-check"></i></div>
                    <div>
                        <div class="stat-label">Login Akun (Belum Daftar)</div>
                        <div class="stat-number"><?= number_format((int) $counts['belum_daftar']) ?></div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- Baris Filter & Pencarian -->
    <div class="panel-card mb-3">
        <div class="panel-heading mb-2">
            <div>
                <h2>Kelola Data Peserta JKN</h2>
                <div class="panel-subtitle">Menampilkan khusus akun peserta (tanpa Admin &amp; Petugas). Status keaktifan JKN disinkronkan otomatis dari verifikasi KYC &amp; Payment Gateway.</div>
            </div>
            <span class="status-pill"><i class="ti ti-users" aria-hidden="true"></i> <?= number_format($filtered_total) ?> peserta tampil</span>
        </div>

        <form method="GET" action="<?= base_url('admin/peserta') ?>" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label for="pesertaSearch" class="form-label fw-semibold mb-1" style="font-size: 12px;">Cari NIK, Nama, atau Email</label>
                <input id="pesertaSearch" type="text" name="q" value="<?= esc($keyword) ?>" class="form-control form-control-sm" placeholder="Ketik NIK, nama lengkap, atau email...">
            </div>
            <div class="col-md-3">
                <label for="pesertaStatusFilter" class="form-label fw-semibold mb-1" style="font-size: 12px;">Kategori Peserta</label>
                <select id="pesertaStatusFilter" name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="SEMUA" <?= $selected_status === 'SEMUA' ? 'selected' : '' ?>>Semua Kategori</option>
                    <option value="AKTIF" <?= $selected_status === 'AKTIF' ? 'selected' : '' ?>>Peserta Aktif JKN</option>
                    <option value="PROSES" <?= $selected_status === 'PROSES' ? 'selected' : '' ?>>Proses Pendaftaran / Verifikasi</option>
                    <option value="BELUM_DAFTAR" <?= $selected_status === 'BELUM_DAFTAR' ? 'selected' : '' ?>>Login Akun Saja (Belum Daftar JKN)</option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="pesertaCabangFilter" class="form-label fw-semibold mb-1" style="font-size: 12px;">Filter Kantor Cabang</label>
                <select id="pesertaCabangFilter" name="cabang" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="SEMUA" <?= $selected_cabang === 'SEMUA' ? 'selected' : '' ?>>Semua Kantor Cabang</option>
                    <option value="TANPA_CABANG" <?= $selected_cabang === 'TANPA_CABANG' ? 'selected' : '' ?>>Belum Pilih Cabang</option>
                    <?php foreach ($cabang_list as $cb): ?>
                        <?php $kodeCb = strtoupper(trim((string) ($cb['kode_cabang'] ?? ''))); ?>
                        <option value="<?= esc($kodeCb) ?>" <?= $selected_cabang === $kodeCb ? 'selected' : '' ?>>
                            <?= esc((string) ($cb['nama_cabang'] ?? $kodeCb)) ?> (<?= esc($kodeCb) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1" style="border-radius: 9px; font-weight: 600;">
                    <i class="ti ti-search me-1" aria-hidden="true"></i> Filter
                </button>
                <a href="<?= base_url('admin/peserta') ?>" class="btn btn-light border btn-sm" style="border-radius: 9px;">Reset</a>
            </div>
        </form>
    </div>

    <?php if ($filtered_total === 0): ?>
        <div class="panel-card text-center text-muted py-5" style="font-size: 13px;">
            <i class="ti ti-users-minus d-block mb-2" style="font-size: 28px; opacity: 0.5;"></i>
            Tidak ada data peserta yang cocok dengan filter saat ini.
        </div>
    <?php else: ?>

        <!-- BAGIAN 1: PESERTA AKTIF JKN (TERPISAH PER KANTOR CABANG) -->
        <?php if (!empty($peserta_aktif_by_cabang)): ?>
            <div class="mb-4">
                <div class="d-flex align-items-center justify-content-between mb-2 px-1">
                    <h3 class="h6 fw-bold mb-0 text-dark">
                        <i class="ti ti-id-badge-2 text-success me-1" aria-hidden="true"></i>
                        Peserta Aktif JKN — Dikelompokkan per Kantor Cabang
                    </h3>
                    <span class="badge bg-success-subtle text-success rounded-pill"><?= count($peserta_aktif_by_cabang) ?> kelompok cabang</span>
                </div>

                <?php foreach ($peserta_aktif_by_cabang as $cabangLabel => $rows): ?>
                    <div class="panel-card mb-3">
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 pb-2 mb-2 border-bottom">
                            <div class="fw-bold text-primary" style="font-size: 13.5px;">
                                <i class="ti ti-building-community me-1" aria-hidden="true"></i><?= esc($cabangLabel) ?>
                            </div>
                            <span class="badge bg-success-subtle text-success rounded-pill" style="font-size: 11px;">
                                <?= count($rows) ?> Peserta Aktif
                            </span>
                        </div>

                        <div class="table-responsive">
                            <table class="table card-table table-vcenter mb-0" style="font-size: 12.5px;">
                                <thead>
                                    <tr>
                                        <th>NIK &amp; Nama Peserta</th>
                                        <th>Cabang &amp; Kelas</th>
                                        <th>Status JKN</th>
                                        <th>Akun</th>
                                        <th class="text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($rows as $u): ?>
                                        <tr>
                                            <td>
                                                <div class="fw-bold text-dark"><?= esc((string) $u['nama_lengkap']) ?></div>
                                                <div class="text-muted" style="font-size: 11.5px;"><?= esc((string) $u['nik']) ?> &bull; <?= esc((string) $u['email']) ?></div>
                                            </td>
                                            <td>
                                                <span class="badge bg-primary-subtle text-primary"><?= esc((string) ($u['effective_cabang'] ?: 'Belum Ada')) ?></span>
                                                <?php if (!empty($u['kelas_rawat'])): ?>
                                                    <span class="badge bg-light text-dark border ms-1">Kelas <?= esc((string) $u['kelas_rawat']) ?></span>
                                                <?php endif; ?>
                                            </td>
                                            <td><span class="badge bg-success-subtle text-success">Aktif JKN</span></td>
                                            <td>
                                                <?php if ((int) ($u['is_active'] ?? 1) === 1): ?>
                                                    <span class="badge bg-primary-subtle text-primary">Aktif</span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger-subtle text-danger">Nonaktif</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-end" style="white-space: nowrap;">
                                                <button type="button" class="btn btn-sm btn-outline-secondary px-2 py-1 btn-edit-peserta"
                                                        style="font-size: 11.5px; border-radius: 7px;"
                                                        data-id="<?= (int) $u['id'] ?>"
                                                        data-nik="<?= esc((string) $u['nik']) ?>"
                                                        data-nama="<?= esc((string) $u['nama_lengkap']) ?>"
                                                        data-email="<?= esc((string) $u['email']) ?>"
                                                        data-jkn-label="Aktif JKN (Otomatis dari Verifikasi &amp; Midtrans)"
                                                        data-nik-locked="1"
                                                        data-active="<?= (int) ($u['is_active'] ?? 1) ?>">
                                                    Edit
                                                </button>
                                                <form action="<?= base_url('admin/peserta/delete/' . (int) $u['id']) ?>" method="POST" class="d-inline" onsubmit="return confirm('Hapus akun peserta <?= esc((string) $u['nama_lengkap'], 'js') ?> beserta seluruh berkas JKN, tagihan, dan riwayat terkait?');">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="btn btn-sm btn-outline-danger px-2 py-1" style="font-size: 11.5px; border-radius: 7px;">Hapus</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- BAGIAN 2: PESERTA DALAM PROSES VERIFIKASI / PEMBAYARAN -->
        <?php if (!empty($peserta_proses)): ?>
            <div class="panel-card mb-4">
                <div class="panel-heading mb-2">
                    <div>
                        <h3 class="h6 fw-bold mb-0 text-dark">
                            <i class="ti ti-clock-hour-4 text-warning me-1" aria-hidden="true"></i>
                            Proses Pendaftaran JKN (Menunggu Verifikasi / Pelunasan Iuran)
                        </h3>
                        <div class="panel-subtitle">Peserta sudah mengirim formulir pendaftaran JKN dan menunggu verifikasi petugas cabang atau pelunasan otomatis via Payment Gateway.</div>
                    </div>
                    <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill"><?= count($peserta_proses) ?> Peserta</span>
                </div>

                <div class="table-responsive">
                    <table class="table card-table table-vcenter mb-0" style="font-size: 12.5px;">
                        <thead>
                            <tr>
                                <th>NIK &amp; Nama Peserta</th>
                                <th>Cabang Pilihan</th>
                                <th>Status</th>
                                <th>Akun</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($peserta_proses as $u): ?>
                                <tr>
                                    <td>
                                        <div class="fw-bold text-dark"><?= esc((string) $u['nama_lengkap']) ?></div>
                                        <div class="text-muted" style="font-size: 11.5px;"><?= esc((string) $u['nik']) ?> &bull; <?= esc((string) $u['email']) ?></div>
                                    </td>
                                    <td><span class="badge bg-info-subtle text-info"><?= esc((string) $u['nama_cabang']) ?></span></td>
                                    <td><span class="badge bg-warning-subtle text-warning-emphasis">Menunggu Verifikasi / Bayar</span></td>
                                    <td>
                                        <?php if ((int) ($u['is_active'] ?? 1) === 1): ?>
                                            <span class="badge bg-primary-subtle text-primary">Aktif</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger-subtle text-danger">Nonaktif</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end" style="white-space: nowrap;">
                                        <button type="button" class="btn btn-sm btn-outline-secondary px-2 py-1 btn-edit-peserta"
                                                style="font-size: 11.5px; border-radius: 7px;"
                                                data-id="<?= (int) $u['id'] ?>"
                                                data-nik="<?= esc((string) $u['nik']) ?>"
                                                data-nama="<?= esc((string) $u['nama_lengkap']) ?>"
                                                data-email="<?= esc((string) $u['email']) ?>"
                                                data-jkn-label="Dalam Proses Verifikasi / Iuran"
                                                data-nik-locked="1"
                                                data-active="<?= (int) ($u['is_active'] ?? 1) ?>">
                                            Edit
                                        </button>
                                        <form action="<?= base_url('admin/peserta/delete/' . (int) $u['id']) ?>" method="POST" class="d-inline" onsubmit="return confirm('Hapus akun peserta <?= esc((string) $u['nama_lengkap'], 'js') ?> beserta berkas pendaftaran JKN terkait?');">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-outline-danger px-2 py-1" style="font-size: 11.5px; border-radius: 7px;">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

        <!-- BAGIAN 3: PESERTA LOGIN AKUN (BELUM DAFTAR JKN) -->
        <?php if (!empty($peserta_belum_daftar)): ?>
            <div class="panel-card">
                <div class="panel-heading mb-2">
                    <div>
                        <h3 class="h6 fw-bold mb-0 text-dark">
                            <i class="ti ti-user-check text-secondary me-1" aria-hidden="true"></i>
                            Peserta Login Akun (Belum Mendaftar Kepesertaan JKN)
                        </h3>
                        <div class="panel-subtitle">Pengguna yang baru membuat akun/login ke portal namun belum mengajukan formulir pendaftaran JKN-KIS.</div>
                    </div>
                    <span class="badge bg-secondary-subtle text-secondary rounded-pill"><?= count($peserta_belum_daftar) ?> Akun</span>
                </div>

                <div class="table-responsive">
                    <table class="table card-table table-vcenter mb-0" style="font-size: 12.5px;">
                        <thead>
                            <tr>
                                <th>NIK &amp; Nama Pengguna</th>
                                <th>Tanggal Buat Akun</th>
                                <th>Status JKN</th>
                                <th>Akun</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($peserta_belum_daftar as $u): ?>
                                <tr>
                                    <td>
                                        <div class="fw-bold text-dark"><?= esc((string) $u['nama_lengkap']) ?></div>
                                        <div class="text-muted" style="font-size: 11.5px;"><?= esc((string) $u['nik']) ?> &bull; <?= esc((string) $u['email']) ?></div>
                                    </td>
                                    <td class="text-muted" style="font-size: 12px;">
                                        <?= !empty($u['created_at']) ? date('d M Y H:i', strtotime((string) $u['created_at'])) : '-' ?>
                                    </td>
                                    <td><span class="badge bg-secondary-subtle text-secondary">Belum Daftar JKN</span></td>
                                    <td>
                                        <?php if ((int) ($u['is_active'] ?? 1) === 1): ?>
                                            <span class="badge bg-primary-subtle text-primary">Aktif</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger-subtle text-danger">Nonaktif</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end" style="white-space: nowrap;">
                                        <button type="button" class="btn btn-sm btn-outline-secondary px-2 py-1 btn-edit-peserta"
                                                style="font-size: 11.5px; border-radius: 7px;"
                                                data-id="<?= (int) $u['id'] ?>"
                                                data-nik="<?= esc((string) $u['nik']) ?>"
                                                data-nama="<?= esc((string) $u['nama_lengkap']) ?>"
                                                data-email="<?= esc((string) $u['email']) ?>"
                                                data-jkn-label="Belum Mengajukan Pendaftaran JKN"
                                                data-nik-locked="0"
                                                data-active="<?= (int) ($u['is_active'] ?? 1) ?>">
                                            Edit
                                        </button>
                                        <form action="<?= base_url('admin/peserta/delete/' . (int) $u['id']) ?>" method="POST" class="d-inline" onsubmit="return confirm('Hapus akun peserta <?= esc((string) $u['nama_lengkap'], 'js') ?>?');">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-outline-danger px-2 py-1" style="font-size: 11.5px; border-radius: 7px;">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

    <?php endif; ?>
</div>

<!-- Modal Edit Peserta -->
<div class="modal fade" id="editPesertaModal" tabindex="-1" aria-labelledby="editPesertaLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold" id="editPesertaLabel" style="font-size: 15px;">Kelola / Edit Data Akun Peserta</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form id="editPesertaForm" method="POST" action="">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="mb-2">
                        <label for="editNik" class="form-label fw-semibold small mb-1">NIK (16 Digit)</label>
                        <input id="editNik" type="text" name="nik" class="form-control form-control-sm" maxlength="16" required>
                        <div id="editNikHint" class="form-text d-none" style="font-size: 11px;">NIK terkunci karena sudah terhubung dengan data kepesertaan JKN-KIS.</div>
                    </div>
                    <div class="mb-2">
                        <label for="editNama" class="form-label fw-semibold small mb-1">Nama Lengkap</label>
                        <input id="editNama" type="text" name="nama_lengkap" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-2">
                        <label for="editEmail" class="form-label fw-semibold small mb-1">Email</label>
                        <input id="editEmail" type="email" name="email" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-3">
                        <label for="editPass" class="form-label fw-semibold small mb-1">Reset Kata Sandi (Opsional)</label>
                        <input id="editPass" type="password" name="password" class="form-control form-control-sm" minlength="6" placeholder="Minimal 6 karakter (kosongkan jika tidak mengubah)">
                    </div>
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" id="editActive" name="is_active" value="1">
                        <label class="form-check-label small fw-semibold" for="editActive">Akun Aktif (Diizinkan Login)</label>
                    </div>
                    <div class="p-2 px-3 rounded-3 bg-light border small text-muted">
                        <strong>Status Kepesertaan JKN:</strong> <span id="editJknInfo" class="text-dark fw-semibold">-</span><br>
                        <span style="font-size: 11px;">Keaktifan JKN bersifat otomatis (tidak dapat diubah manual) mengikuti verifikasi berkas &amp; pelunasan Payment Gateway.</span>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-light border btn-sm rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm rounded-3 fw-semibold px-3">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modalEl = document.getElementById('editPesertaModal');
    if (!modalEl) return;
    const modal   = new bootstrap.Modal(modalEl);
    const form    = document.getElementById('editPesertaForm');
    const nikInp  = document.getElementById('editNik');
    const nikHint = document.getElementById('editNikHint');
    const jknInfo = document.getElementById('editJknInfo');

    document.querySelectorAll('.btn-edit-peserta').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const id     = btn.getAttribute('data-id');
            const locked = btn.getAttribute('data-nik-locked') === '1';

            form.action = '<?= base_url('admin/peserta/update') ?>/' + id;
            nikInp.value = btn.getAttribute('data-nik') || '';
            nikInp.readOnly = locked;
            nikInp.classList.toggle('bg-light', locked);
            if (nikHint) nikHint.classList.toggle('d-none', !locked);

            document.getElementById('editNama').value     = btn.getAttribute('data-nama') || '';
            document.getElementById('editEmail').value    = btn.getAttribute('data-email') || '';
            document.getElementById('editPass').value     = '';
            document.getElementById('editActive').checked = btn.getAttribute('data-active') === '1';
            if (jknInfo) jknInfo.textContent = btn.getAttribute('data-jkn-label') || '-';

            modal.show();
        });
    });
});
</script>
<?= $this->endSection() ?>