<?php
$users           = $users ?? [];
$users           = is_array($users) ? $users : [];
$cabang_list     = $cabang_list ?? [];
$cabang_list     = is_array($cabang_list) ? $cabang_list : [];
$selected_cabang = strtoupper(trim((string) ($selected_cabang ?? 'SEMUA')));
$selected_role   = strtolower(trim((string) ($selected_role ?? 'semua')));
$keyword         = (string) ($keyword ?? '');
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

    <div id="rolesLiveAlert" class="d-none mb-3"></div>

    <div class="row g-3 align-items-start">
        <!-- Kolom Kiri: Tambah Petugas / Akun Cabang -->
        <div class="col-lg-4">
            <div class="panel-card">
                <div class="panel-heading mb-3">
                    <div>
                        <h2>Tambah Petugas / Akun Cabang</h2>
                        <div class="panel-subtitle">Buat akun Petugas sesuai wilayah cabang, atau Admin.</div>
                    </div>
                </div>

                <form action="<?= base_url('admin/user/store') ?>" method="POST">
                    <?= csrf_field() ?>
                    <div class="mb-2">
                        <label for="roleNik" class="form-label fw-semibold mb-1" style="font-size: 12px;">NIK / NIP (16 Digit)</label>
                        <input id="roleNik" type="text" name="nik" class="form-control form-control-sm" placeholder="Contoh: 9271011203900099" maxlength="16" required>
                    </div>
                    <div class="mb-2">
                        <label for="roleNama" class="form-label fw-semibold mb-1" style="font-size: 12px;">Nama Lengkap Asli</label>
                        <input id="roleNama" type="text" name="nama_lengkap" class="form-control form-control-sm" placeholder="Nama asli petugas / akun" required>
                    </div>
                    <div class="mb-2">
                        <label for="roleEmail" class="form-label fw-semibold mb-1" style="font-size: 12px;">Email Login</label>
                        <input id="roleEmail" type="email" name="email" class="form-control form-control-sm" placeholder="nama.petugas@bpjs.local" required>
                    </div>
                    <div class="mb-2">
                        <label for="roleSelect" class="form-label fw-semibold mb-1" style="font-size: 12px;">Role Akses</label>
                        <select id="roleSelect" name="role" class="form-select form-select-sm">
                            <option value="petugas">Petugas Administrasi</option>
                            <option value="admin">Administrator</option>
                            <option value="user">Peserta (User)</option>
                        </select>
                    </div>
                    <div class="mb-2" id="cabangSelectWrap">
                        <label for="cabangSelect" class="form-label fw-semibold mb-1" style="font-size: 12px;">Penugasan Kantor Cabang</label>
                        <select id="cabangSelect" name="kode_cabang" class="form-select form-select-sm">
                            <option value="">Nasional (Kantor Pusat / Semua Cabang)</option>
                            <?php foreach ($cabang_list as $cb): ?>
                                <option value="<?= esc((string) $cb['kode_cabang']) ?>">
                                    <?= esc((string) $cb['nama_cabang']) ?> (<?= esc((string) $cb['kode_cabang']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="form-text" style="font-size: 11px;">Petugas akan terkunci pada cabang yang dipilih dan aktivitasnya tercatat pada cabang tersebut.</div>
                    </div>
                    <div class="mb-3">
                        <label for="rolePass" class="form-label fw-semibold mb-1" style="font-size: 12px;">Kata Sandi</label>
                        <input id="rolePass" type="password" name="password" class="form-control form-control-sm" placeholder="Minimal 5 karakter" minlength="5" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm w-100" style="border-radius: 9px; font-weight: 600;">
                        <i class="ti ti-user-plus me-1" aria-hidden="true"></i> Simpan Akun &amp; Tugaskan
                    </button>
                </form>
            </div>
        </div>

        <!-- Kolom Kanan: Kontrol CRUD, Penugasan Cabang & Filter -->
        <div class="col-lg-8">
            <div class="panel-card">
                <div class="panel-heading mb-3 flex-wrap gap-2">
                    <div>
                        <h2>Kontrol CRUD &amp; Penugasan Cabang</h2>
                        <div class="panel-subtitle">Menampilkan <strong><?= count($users) ?></strong> akun sesuai filter cabang &amp; role (perubahan tersimpan instan tanpa refresh)</div>
                    </div>
                </div>

                <!-- Form Filter Cabang, Role & Pencarian -->
                <form method="GET" action="<?= base_url('admin/roles') ?>" class="row g-2 mb-3 align-items-end">
                    <div class="col-md-4">
                        <label for="filterCabangRole" class="form-label fw-semibold mb-1" style="font-size: 11.5px;">Filter Cabang</label>
                        <select id="filterCabangRole" name="cabang" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="SEMUA" <?= $selected_cabang === 'SEMUA' ? 'selected' : '' ?>>Semua Cabang</option>
                            <option value="NASIONAL" <?= $selected_cabang === 'NASIONAL' ? 'selected' : '' ?>>Kantor Pusat / Belum Pilih Cabang</option>
                            <?php foreach ($cabang_list as $cb): ?>
                                <?php $kodeCb = strtoupper(trim((string) ($cb['kode_cabang'] ?? ''))); ?>
                                <option value="<?= esc($kodeCb) ?>" <?= $selected_cabang === $kodeCb ? 'selected' : '' ?>>
                                    <?= esc((string) ($cb['nama_cabang'] ?? $kodeCb)) ?> (<?= esc($kodeCb) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="filterRoleType" class="form-label fw-semibold mb-1" style="font-size: 11.5px;">Filter Role</label>
                        <select id="filterRoleType" name="role" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="semua" <?= $selected_role === 'semua' ? 'selected' : '' ?>>Semua Role</option>
                            <option value="petugas" <?= $selected_role === 'petugas' ? 'selected' : '' ?>>Petugas</option>
                            <option value="admin" <?= $selected_role === 'admin' ? 'selected' : '' ?>>Admin</option>
                            <option value="user" <?= $selected_role === 'user' ? 'selected' : '' ?>>User / Peserta</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="filterRoleQ" class="form-label fw-semibold mb-1" style="font-size: 11.5px;">Cari Nama / Email</label>
                        <input id="filterRoleQ" type="text" name="q" value="<?= esc($keyword) ?>" class="form-control form-control-sm" placeholder="Ketik nama/email...">
                    </div>
                    <div class="col-md-2 d-flex gap-1">
                        <button type="submit" class="btn btn-primary btn-sm flex-grow-1" style="border-radius: 8px;">Cari</button>
                        <a href="<?= base_url('admin/roles') ?>" class="btn btn-light border btn-sm" style="border-radius: 8px;">Reset</a>
                    </div>
                </form>

                <?php if (empty($users)): ?>
                    <div class="text-center text-muted py-5" style="font-size: 13px;">
                        Tidak ada akun yang terdaftar pada cabang atau role yang dipilih.
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table card-table table-vcenter mb-0" style="font-size: 12px;">
                            <thead>
                                <tr>
                                    <th>Pengguna &amp; Role</th>
                                    <th style="min-width: 190px;">Kantor Cabang</th>
                                    <th class="text-center">C</th>
                                    <th class="text-center">R</th>
                                    <th class="text-center">U</th>
                                    <th class="text-center">D</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($users as $u): ?>
                                    <?php
                                    $uId      = (int) $u['id'];
                                    $uRole    = strtolower(trim((string) ($u['role'] ?? 'user')));
                                    $uCabCode = strtoupper(trim((string) ($u['kode_cabang'] ?? '')));
                                    $roleCls  = $uRole === 'admin'
                                        ? 'bg-danger text-white'
                                        : ($uRole === 'petugas' ? 'bg-info text-white' : 'bg-secondary text-white');
                                    ?>
                                    <tr>
                                        <td>
                                            <div class="fw-bold text-dark"><?= esc((string) $u['nama_lengkap']) ?></div>
                                            <div class="text-muted mb-1" style="font-size: 11px;"><?= esc((string) $u['email']) ?></div>
                                            <span class="badge <?= $roleCls ?>" style="font-size: 10px;"><?= esc(strtoupper($uRole)) ?></span>
                                        </td>
                                        <td>
                                            <?php if ($uRole === 'petugas'): ?>
                                                <form action="<?= base_url('admin/user/update-cabang/' . $uId) ?>" method="POST" class="m-0 form-ajax-cabang">
                                                    <?= csrf_field() ?>
                                                    <select name="kode_cabang"
                                                            class="form-select form-select-sm select-ajax-cabang"
                                                            data-prev="<?= esc($uCabCode) ?>"
                                                            style="font-size: 11.5px;">
                                                        <option value="" <?= $uCabCode === '' ? 'selected' : '' ?>>Nasional (Semua Cabang)</option>
                                                        <?php foreach ($cabang_list as $cb): ?>
                                                            <?php $kodeCb = strtoupper(trim((string) ($cb['kode_cabang'] ?? ''))); ?>
                                                            <option value="<?= esc($kodeCb) ?>" <?= $uCabCode === $kodeCb ? 'selected' : '' ?>>
                                                                <?= esc((string) $cb['nama_cabang']) ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </form>
                                            <?php elseif ($uRole === 'admin'): ?>
                                                <span class="badge bg-primary-subtle text-primary">Kantor Pusat</span>
                                            <?php else: ?>
                                                <span class="badge bg-light text-secondary border"><?= esc((string) ($u['nama_cabang'] ?? 'Belum pilih cabang')) ?></span>
                                            <?php endif; ?>
                                        </td>

                                        <?php
                                        $perms = [
                                            'create' => (int) ($u['can_create'] ?? 1),
                                            'read'   => (int) ($u['can_read'] ?? 1),
                                            'update' => (int) ($u['can_update'] ?? 1),
                                            'delete' => (int) ($u['can_delete'] ?? 1),
                                        ];
                                        foreach ($perms as $pKey => $pVal):
                                        ?>
                                            <td class="text-center">
                                                <form action="<?= base_url('admin/user/toggle-crud/' . $uId . '/' . $pKey) ?>" method="POST" class="d-inline form-ajax-crud">
                                                    <?= csrf_field() ?>
                                                    <button type="submit"
                                                            class="btn btn-sm px-2 py-0 fw-bold btn-ajax-crud <?= $pVal === 1 ? 'btn-success' : 'btn-outline-secondary' ?>"
                                                            style="border-radius: 999px; font-size: 10.5px; min-width: 38px;">
                                                        <?= $pVal === 1 ? 'ON' : 'OFF' ?>
                                                    </button>
                                                </form>
                                            </td>
                                        <?php endforeach; ?>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const roleSelect = document.getElementById('roleSelect');
    const cabangWrap = document.getElementById('cabangSelectWrap');
    const alertBox   = document.getElementById('rolesLiveAlert');
    let alertTimer   = null;

    if (roleSelect && cabangWrap) {
        const syncVisibility = function () {
            cabangWrap.style.display = roleSelect.value === 'petugas' ? '' : 'none';
        };
        roleSelect.addEventListener('change', syncVisibility);
        syncVisibility();
    }

    function syncCsrf(data) {
        if (data && data.csrf_token && data.csrf_hash) {
            document.querySelectorAll('input[name="' + data.csrf_token + '"]').forEach(function (el) {
                el.value = data.csrf_hash;
            });
        }
    }

    function showLiveAlert(type, msg) {
        if (!alertBox) return;
        if (alertTimer) clearTimeout(alertTimer);

        alertBox.className = 'alert alert-' + type + ' alert-dismissible fade show mb-3';
        alertBox.style.fontSize = '12.5px';
        alertBox.style.borderRadius = '12px';
        alertBox.innerHTML = '<span></span><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>';
        alertBox.querySelector('span').textContent = msg;

        if (type === 'success') {
            alertTimer = setTimeout(function () {
                alertBox.className = 'd-none mb-3';
            }, 3500);
        }
    }

    // 1. Toggle Izin C / R / U / D via AJAX tanpa refresh
    document.querySelectorAll('.form-ajax-crud').forEach(function (form) {
        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            const btn = form.querySelector('.btn-ajax-crud');
            if (!btn || btn.disabled) return;

            const origText = btn.textContent.trim();
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm" style="width:10px;height:10px;" role="status" aria-hidden="true"></span>';

            try {
                const resp = await fetch(form.action, {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    body: new FormData(form),
                });
                const data = await resp.json();
                syncCsrf(data);

                if (!resp.ok || !data || !data.ok) {
                    btn.textContent = origText;
                    showLiveAlert('danger', (data && data.message) ? data.message : 'Gagal memperbarui izin CRUD.');
                    return;
                }

                const isOn = Number(data.value) === 1;
                btn.classList.toggle('btn-success', isOn);
                btn.classList.toggle('btn-outline-secondary', !isOn);
                btn.textContent = isOn ? 'ON' : 'OFF';
                showLiveAlert('success', data.message || 'Hak akses CRUD berhasil diperbarui.');
            } catch (err) {
                btn.textContent = origText;
                form.submit();
            } finally {
                btn.disabled = false;
            }
        });
    });

    // 2. Ubah Penugasan Kantor Cabang Petugas via AJAX tanpa refresh
    document.querySelectorAll('.select-ajax-cabang').forEach(function (sel) {
        sel.addEventListener('change', async function () {
            const form = sel.closest('.form-ajax-cabang');
            if (!form) return;

            const prevVal = sel.getAttribute('data-prev') || '';
            sel.disabled  = true;

            try {
                const resp = await fetch(form.action, {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    body: new FormData(form),
                });
                const data = await resp.json();
                syncCsrf(data);

                if (!resp.ok || !data || !data.ok) {
                    sel.value = prevVal;
                    showLiveAlert('danger', (data && data.message) ? data.message : 'Gagal memperbarui penugasan cabang.');
                    return;
                }

                sel.setAttribute('data-prev', sel.value);
                showLiveAlert('success', data.message || 'Penugasan cabang berhasil diperbarui.');
            } catch (err) {
                sel.value = prevVal;
                form.submit();
            } finally {
                sel.disabled = false;
            }
        });
    });
});
</script>
<?= $this->endSection() ?>