<?php
$sessionNik         = (string) ($session_nik ?? '');
$isPrimaryOwner     = !empty($is_primary_owner);
$isDependentAccount = !empty($is_dependent_account);
$currentMember      = $current_member ?? null;
$currentMember      = is_array($currentMember) ? $currentMember : null;
$pendaftar          = $pendaftar ?? null;
$pendaftar          = is_array($pendaftar) ? $pendaftar : null;
$anggotaList        = $anggota_list ?? [];
$anggotaList        = is_array($anggotaList) ? $anggotaList : [];
$anggotaMandiriList = $anggota_mandiri_list ?? [];
$anggotaMandiriList = is_array($anggotaMandiriList) ? $anggotaMandiriList : [];
$faskesAktif        = $faskes_aktif ?? [];
$faskesAktif        = is_array($faskesAktif) ? $faskesAktif : [];
$tarifPerJiwa       = (int) ($tarif_per_jiwa ?? 0);
$jumlahTanggungan   = (int) ($jumlah_tanggungan ?? count($anggotaList));
$jumlahMandiri      = (int) ($jumlah_mandiri ?? count($anggotaMandiriList));
$totalJiwa          = (int) ($total_jiwa ?? 0);
$jiwaDitanggung     = (int) ($jiwa_ditanggung ?? 0);
$estimasiIuranKk    = (int) ($estimasi_iuran_kk ?? 0);
$isAktif            = !empty($is_aktif);
$isMenunggak        = !empty($is_menunggak);

$fktpUtama = 'Belum terdaftar';
foreach ($faskesAktif as $fa) {
    if (strtolower((string) ($fa['jenis_faskes'] ?? '')) !== 'dokter gigi' && !empty($fa['nama_faskes'])) {
        $fktpUtama = ucwords((string) $fa['nama_faskes']);
        break;
    }
}
?>
<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<section class="text-white" style="background: linear-gradient(135deg, #0252ad, #1a4f85); padding-top: 115px; padding-bottom: 45px;">
    <div class="container">
        <span class="badge bg-white text-primary rounded-pill px-3 py-2 mb-2 fw-semibold">FITUR MOBILE JKN &bull; DETEKSI OTOMATIS 1 KK</span>
        <h2 class="fw-bold mb-1">Kelola Anggota Keluarga (1 KK)</h2>
        <p class="mb-0 small opacity-75">Daftarkan pasangan, anak, bayi baru lahir, serta pantau anggota 1 KK yang mendaftar mandiri secara otomatis berdasarkan Nomor KK.</p>
    </div>
</section>

<section class="py-5 bg-light" style="min-height: 75vh;">
    <div class="container">

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4">
                <i class="bi bi-check-circle-fill me-2"></i><?= esc((string) session()->getFlashdata('success')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4">
                <i class="bi bi-exclamation-triangle-fill me-2"></i><?= esc((string) session()->getFlashdata('error')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        <?php endif; ?>

        <div id="keluargaLiveAlert" class="d-none mb-4"></div>

        <?php if (!$pendaftar): ?>
            <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white mx-auto" style="max-width: 660px;">
                <i class="bi bi-people text-primary fs-1 mb-2"></i>
                <h5 class="fw-bold text-dark">Belum Terdaftar Dalam Kepesertaan JKN (1 KK)</h5>
                <p class="text-muted small mb-4">
                    NIK Anda belum terdaftar sebagai pendaftar utama maupun sebagai anggota tanggungan pada KK mana pun. Lengkapi pendaftaran JKN terlebih dahulu atau minta kepala keluarga menambahkan NIK Anda.
                </p>
                <div class="d-flex justify-content-center gap-2 flex-wrap">
                    <a href="<?= base_url('dashboard/pendaftaran-jkn') ?>" class="btn btn-primary rounded-pill px-4 fw-semibold">Daftar Kepesertaan JKN</a>
                    <a href="<?= base_url('dashboard') ?>" class="btn btn-outline-secondary rounded-pill px-4 fw-semibold">&larr; Dashboard</a>
                </div>
            </div>
        <?php else: ?>

            <!-- BANNER ARAH 2: JIKA AKUN YANG LOGIN ADALAH ANGGOTA KELUARGA TANGGUNGAN -->
            <?php if ($isDependentAccount && $currentMember): ?>
                <div class="alert alert-primary border-0 shadow-sm rounded-4 p-4 mb-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div>
                        <div class="fw-bold text-dark mb-1">
                            <i class="bi bi-patch-check-fill text-primary me-1"></i>
                            NIK Anda Terdeteksi Otomatis Dalam 1 Kartu Keluarga
                        </div>
                        <div class="small text-secondary">
                            Anda tercatat sebagai <strong><?= esc(ucwords((string) ($currentMember['hubungan_keluarga'] ?? 'Anggota Keluarga'))) ?></strong>
                            di bawah kepesertaan <strong><?= esc(ucwords((string) ($pendaftar['nama_pendaftar'] ?? '-'))) ?></strong>
                            (No. KK <code><?= esc((string) ($pendaftar['no_kk'] ?? '-')) ?></code>).
                            Anda tidak perlu mendaftar JKN ulang — Kartu KIS Digital Anda langsung siap digunakan.
                        </div>
                    </div>
                    <a href="<?= base_url('dashboard/keluarga/kartu/' . urlencode($sessionNik)) ?>" class="btn btn-primary rounded-pill px-4 fw-semibold flex-shrink-0">
                        <i class="bi bi-credit-card-2-front me-1"></i> Buka Kartu KIS Saya
                    </a>
                </div>
            <?php endif; ?>

            <!-- RINGKASAN 1 KARTU KELUARGA -->
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 p-3 px-4 bg-white h-100">
                        <div class="small text-muted fw-semibold">Nomor Kartu Keluarga (KK)</div>
                        <div class="fs-5 fw-bold text-dark mt-1" style="font-family: ui-monospace, monospace;"><?= esc((string) ($pendaftar['no_kk'] ?? '-')) ?></div>
                        <div class="text-muted" style="font-size: 0.78rem;">FKTP Induk KK: <strong class="text-primary"><?= esc($fktpUtama) ?></strong></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 p-3 px-4 bg-white h-100">
                        <div class="small text-muted fw-semibold">Total Peserta Terdeteksi (1 KK)</div>
                        <div class="fs-4 fw-bold text-primary mt-1"><span id="statTotalJiwa"><?= $totalJiwa ?></span> Jiwa</div>
                        <div class="text-muted" style="font-size: 0.78rem;">
                            1 Utama + <span id="statTotalAnggota"><?= $jumlahTanggungan ?></span> Tanggungan
                            <?php if ($jumlahMandiri > 0): ?>
                                + <span id="statTotalMandiri"><?= $jumlahMandiri ?></span> Daftar Mandiri
                            <?php else: ?>
                                <span id="statTotalMandiri" class="d-none">0</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 p-3 px-4 bg-white h-100">
                        <div class="small text-muted fw-semibold">Estimasi Iuran KK (Tanggungan Utama)</div>
                        <div class="fs-4 fw-bold text-success mt-1" id="statEstimasiKk">Rp <?= number_format($estimasiIuranKk, 0, ',', '.') ?></div>
                        <div class="text-muted" style="font-size: 0.78rem;">
                            Kelas <?= esc(strtoupper((string) ($pendaftar['kelas_rawat'] ?? '-'))) ?>
                            (Rp <?= number_format($tarifPerJiwa, 0, ',', '.') ?> &times; <span id="statJiwaDitanggung"><?= $jiwaDitanggung ?></span> jiwa)<?= $jumlahMandiri > 0 ? ' &bull; Mandiri terpisah' : '' ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4 align-items-start">
                <!-- KOLOM KIRI: FORM TAMBAH (KHUSUS PENDAFTAR UTAMA) ATAU INFO HAK AKSES -->
                <?php if ($isPrimaryOwner): ?>
                    <div class="col-lg-5">
                        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <h5 class="fw-bold text-dark mb-0">Tambah Anggota Keluarga</h5>
                                <button type="button" id="btnPresetBayi" class="btn btn-outline-primary btn-sm rounded-pill px-2 py-0" style="font-size: 0.74rem;">
                                    + Mode Bayi Baru Lahir
                                </button>
                            </div>
                            <p class="text-muted small mb-3">Anggota baru otomatis menggunakan No. KK, alamat domisili, dan FKTP terdaftar Anda. Jika anggota sudah daftar akun mandiri dengan No. KK sama, sistem langsung mendeteksinya otomatis.</p>

                            <form id="formTambahAnggota" action="<?= base_url('dashboard/keluarga/store') ?>" method="POST">
                                <?= csrf_field() ?>

                                <div class="mb-2">
                                    <label for="addNikAnggota" class="form-label fw-semibold small mb-1">NIK Anggota Keluarga (16 Digit)</label>
                                    <input id="addNikAnggota" type="text" name="nik_anggota" maxlength="16" minlength="16" pattern="\d{16}" class="form-control form-control-sm" placeholder="Masukkan 16 digit NIK sesuai KK" required>
                                </div>

                                <div class="mb-2">
                                    <label for="addNamaAnggota" class="form-label fw-semibold small mb-1">Nama Lengkap</label>
                                    <input id="addNamaAnggota" type="text" name="nama_anggota" maxlength="100" minlength="3" class="form-control form-control-sm" placeholder="Nama lengkap sesuai KTP / KK" required>
                                </div>

                                <div class="row g-2 mb-2">
                                    <div class="col-6">
                                        <label for="addHubungan" class="form-label fw-semibold small mb-1">Hubungan Keluarga</label>
                                        <select id="addHubungan" name="hubungan_keluarga" class="form-select form-select-sm" required>
                                            <option value="istri">Istri</option>
                                            <option value="suami">Suami</option>
                                            <option value="anak" selected>Anak</option>
                                            <option value="anggota keluarga lainnya">Anggota Keluarga Lainnya</option>
                                        </select>
                                    </div>
                                    <div class="col-6">
                                        <label for="addJk" class="form-label fw-semibold small mb-1">Jenis Kelamin</label>
                                        <select id="addJk" name="jenis_kelamin_anggota" class="form-select form-select-sm" required>
                                            <option value="l">Laki-laki</option>
                                            <option value="p">Perempuan</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="row g-2 mb-2">
                                    <div class="col-6">
                                        <label for="addTglLahir" class="form-label fw-semibold small mb-1">Tanggal Lahir</label>
                                        <input id="addTglLahir" type="date" name="tgl_lahir_anggota" max="<?= date('Y-m-d') ?>" class="form-control form-control-sm" required>
                                    </div>
                                    <div class="col-6">
                                        <label for="addTelp" class="form-label fw-semibold small mb-1">No. Telepon (Opsional)</label>
                                        <input id="addTelp" type="text" name="no_telepon_anggota" maxlength="20" class="form-control form-control-sm" placeholder="08xxxxxxxxxx">
                                    </div>
                                </div>

                                <div class="row g-2 mb-3">
                                    <div class="col-5">
                                        <label for="addWarga" class="form-label fw-semibold small mb-1">Kewarganegaraan</label>
                                        <select id="addWarga" name="kewarganegaraan" class="form-select form-select-sm" required>
                                            <option value="wni" selected>WNI</option>
                                            <option value="wna">WNA</option>
                                        </select>
                                    </div>
                                    <div class="col-7">
                                        <label for="addKebangsaan" class="form-label fw-semibold small mb-1">Kebangsaan</label>
                                        <input id="addKebangsaan" type="text" name="kebangsaan" maxlength="30" class="form-control form-control-sm bg-light" value="Indonesia" readonly required>
                                    </div>
                                </div>

                                <div class="d-grid">
                                    <button type="submit" id="btnSubmitAnggota" class="btn btn-primary rounded-pill py-2 fw-semibold">
                                        <i class="bi bi-person-plus-fill me-1"></i> Tambahkan ke Daftar 1 KK
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- KOLOM KANAN: DAFTAR PESERTA DALAM 1 KK -->
                <div class="<?= $isPrimaryOwner ? 'col-lg-7' : 'col-12' ?>">
                    <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                            <div>
                                <h5 class="fw-bold text-dark mb-0">Daftar Peserta dalam 1 KK</h5>
                                <div class="text-muted small">Sinkronisasi otomatis dua arah berdasarkan Nomor KK <code><?= esc((string) ($pendaftar['no_kk'] ?? '-')) ?></code>.</div>
                            </div>
                            <a href="<?= base_url('dashboard') ?>" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold">&larr; Dashboard</a>
                        </div>

                        <!-- 1. Kartu Pendaftar Utama KK -->
                        <div class="p-3 rounded-4 border bg-light mb-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div>
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <span class="fw-bold text-dark"><?= esc(ucwords((string) ($pendaftar['nama_pendaftar'] ?? '-'))) ?></span>
                                    <span class="badge bg-primary rounded-pill" style="font-size: 0.7rem;">Pendaftar Utama</span>
                                    <?php if ($isPrimaryOwner): ?>
                                        <span class="badge bg-dark-subtle text-dark rounded-pill" style="font-size: 0.68rem;">Akun Anda</span>
                                    <?php endif; ?>
                                    <?php if ($isAktif): ?>
                                        <span class="badge bg-success-subtle text-success rounded-pill" style="font-size: 0.7rem;">Aktif JKN</span>
                                    <?php elseif ($isMenunggak): ?>
                                        <span class="badge bg-danger-subtle text-danger rounded-pill" style="font-size: 0.7rem;">Nonaktif Menunggak</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill" style="font-size: 0.7rem;">Menunggu Aktivasi</span>
                                    <?php endif; ?>
                                </div>
                                <div class="text-muted small mt-1">
                                    NIK: <code><?= esc((string) ($pendaftar['nik_pendaftar'] ?? '-')) ?></code> &bull;
                                    No. KIS: <strong><?= esc((string) ($pendaftar['no_kartu_bpjs'] ?? '-')) ?></strong>
                                </div>
                            </div>
                            <?php if ($isPrimaryOwner): ?>
                                <a href="<?= base_url('dashboard/pendaftaran-jkn') ?>" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold">
                                    <i class="bi bi-credit-card-2-front me-1"></i> Kartu KIS
                                </a>
                            <?php else: ?>
                                <a href="<?= base_url('dashboard/keluarga/kartu/' . urlencode((string) ($pendaftar['nik_pendaftar'] ?? ''))) ?>" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold">
                                    <i class="bi bi-credit-card-2-front me-1"></i> Kartu KIS
                                </a>
                            <?php endif; ?>
                        </div>

                        <!-- 2. Daftar Anggota Tanggungan KK -->
                        <div class="small fw-bold text-uppercase text-muted mb-2" style="letter-spacing: 0.05em; font-size: 0.72rem;">
                            Anggota Tanggungan 1 KK
                        </div>
                        <div id="anggotaListWrap" class="d-flex flex-column gap-2 mb-4">
                            <?php if (empty($anggotaList)): ?>
                                <div id="emptyAnggotaState" class="text-center text-muted py-4 border rounded-4 small">
                                    <i class="bi bi-people fs-3 d-block mb-1 opacity-50"></i>
                                    Belum ada anggota keluarga tanggungan yang ditambahkan secara manual pada KK ini.
                                </div>
                            <?php else: ?>
                                <?php foreach ($anggotaList as $ag): ?>
                                    <?php
                                    $nikAg = (string) ($ag['nik_anggota'] ?? '');
                                    $jkLbl = strtolower((string) ($ag['jenis_kelamin_anggota'] ?? 'l')) === 'p' ? 'Perempuan' : 'Laki-laki';
                                    ?>
                                    <div class="p-3 rounded-4 border <?= !empty($ag['is_self']) ? 'border-primary bg-primary bg-opacity-10' : 'bg-white' ?> d-flex justify-content-between align-items-start flex-wrap gap-2 anggota-card-item"
                                         data-nik="<?= esc($nikAg) ?>">
                                        <div>
                                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                                <span class="fw-bold text-dark ag-nama"><?= esc(ucwords((string) ($ag['nama_anggota'] ?? '-'))) ?></span>
                                                <span class="badge bg-info-subtle text-info rounded-pill ag-hubungan" style="font-size: 0.7rem;">
                                                    <?= esc(ucwords((string) ($ag['hubungan_keluarga'] ?? '-'))) ?>
                                                </span>
                                                <?php if (!empty($ag['is_self'])): ?>
                                                    <span class="badge bg-primary text-white rounded-pill" style="font-size: 0.68rem;">Akun Anda</span>
                                                <?php elseif (!empty($ag['has_portal_user'])): ?>
                                                    <span class="badge bg-success-subtle text-success rounded-pill" style="font-size: 0.68rem;">Terhubung Akun Portal</span>
                                                <?php endif; ?>
                                                <span class="badge bg-light text-secondary border rounded-pill ag-warga" style="font-size: 0.68rem;">
                                                    <?= esc(strtoupper((string) ($ag['kewarganegaraan'] ?? 'WNI'))) ?>
                                                </span>
                                            </div>
                                            <div class="text-muted small mt-1">
                                                NIK: <code><?= esc($nikAg) ?></code> &bull;
                                                <span class="ag-meta"><?= esc($jkLbl) ?> &bull; Lahir <?= !empty($ag['tgl_lahir_anggota']) ? date('d M Y', strtotime((string) $ag['tgl_lahir_anggota'])) : '-' ?></span>
                                            </div>
                                            <div class="text-muted" style="font-size: 0.75rem;">
                                                No. KIS: <strong><?= esc((string) ($ag['no_kartu_virtual'] ?? '-')) ?></strong>
                                                <?php if (!empty($ag['no_telepon_anggota'])): ?>
                                                    &bull; HP: <span class="ag-telp"><?= esc((string) $ag['no_telepon_anggota']) ?></span>
                                                <?php else: ?>
                                                    <span class="ag-telp"></span>
                                                <?php endif; ?>
                                            </div>
                                        </div>

                                        <div class="d-flex align-items-center gap-1 flex-wrap">
                                            <a href="<?= base_url('dashboard/keluarga/kartu/' . urlencode($nikAg)) ?>"
                                               class="btn btn-outline-success btn-sm rounded-pill px-3 fw-semibold"
                                               style="font-size: 0.78rem;">
                                                <i class="bi bi-credit-card-2-front me-1"></i> Kartu KIS
                                            </a>
                                            <?php if ($isPrimaryOwner): ?>
                                                <button type="button"
                                                        class="btn btn-outline-secondary btn-sm rounded-pill px-2 btn-edit-anggota"
                                                        style="font-size: 0.78rem;"
                                                        data-nik="<?= esc($nikAg) ?>"
                                                        data-nama="<?= esc(ucwords((string) ($ag['nama_anggota'] ?? ''))) ?>"
                                                        data-hubungan="<?= esc((string) ($ag['hubungan_keluarga'] ?? 'anak')) ?>"
                                                        data-tgl="<?= esc((string) ($ag['tgl_lahir_anggota'] ?? '')) ?>"
                                                        data-jk="<?= esc((string) ($ag['jenis_kelamin_anggota'] ?? 'l')) ?>"
                                                        data-telp="<?= esc((string) ($ag['no_telepon_anggota'] ?? '')) ?>"
                                                        data-warga="<?= esc((string) ($ag['kewarganegaraan'] ?? 'wni')) ?>"
                                                        data-bangsa="<?= esc((string) ($ag['kebangsaan'] ?? 'Indonesia')) ?>"
                                                        data-url="<?= base_url('dashboard/keluarga/update/' . urlencode($nikAg)) ?>">
                                                    Edit
                                                </button>
                                                <form action="<?= base_url('dashboard/keluarga/delete/' . urlencode($nikAg)) ?>"
                                                      method="POST"
                                                      class="d-inline form-delete-anggota"
                                                      data-nama="<?= esc(ucwords((string) ($ag['nama_anggota'] ?? ''))) ?>">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-2" style="font-size: 0.78rem;">
                                                        Hapus
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>

                        <!-- 3. Arah 1: Anggota 1 KK Terdeteksi Otomatis (Mendaftar Akun Mandiri dengan No. KK Sama) -->
                        <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                            <div class="small fw-bold text-uppercase text-muted" style="letter-spacing: 0.05em; font-size: 0.72rem;">
                                Terdeteksi Otomatis 1 KK (Daftar Akun Mandiri)
                            </div>
                            <span class="badge bg-primary-subtle text-primary rounded-pill" style="font-size: 0.68rem;">
                                <?= count($anggotaMandiriList) ?> Terdeteksi
                            </span>
                        </div>

                        <?php if (empty($anggotaMandiriList)): ?>
                            <div class="p-3 rounded-4 border bg-light text-muted small">
                                <i class="bi bi-magic text-primary me-1"></i>
                                Apabila anggota keluarga lain mendaftar akun sendiri menggunakan <strong>No. KK <?= esc((string) ($pendaftar['no_kk'] ?? '-')) ?></strong>, data mereka otomatis muncul di sini tanpa perlu diinput ulang.
                            </div>
                        <?php else: ?>
                            <div class="d-flex flex-column gap-2">
                                <?php foreach ($anggotaMandiriList as $mp): ?>
                                    <?php
                                    $mNik  = (string) ($mp['nik_pendaftar'] ?? '');
                                    $mJk   = strtolower((string) ($mp['jenis_kelamin'] ?? 'l')) === 'p' ? 'Perempuan' : 'Laki-laki';
                                    ?>
                                    <div class="p-3 rounded-4 border border-primary-subtle bg-white d-flex justify-content-between align-items-start flex-wrap gap-2">
                                        <div>
                                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                                <span class="fw-bold text-dark"><?= esc(ucwords((string) ($mp['nama_pendaftar'] ?? '-'))) ?></span>
                                                <span class="badge bg-primary-subtle text-primary rounded-pill" style="font-size: 0.68rem;">
                                                    <i class="bi bi-magic me-1"></i>Otomatis 1 KK (Mandiri)
                                                </span>
                                                <span class="badge <?= esc((string) ($mp['status_class'] ?? 'bg-secondary-subtle text-secondary')) ?> rounded-pill" style="font-size: 0.68rem;">
                                                    <?= esc((string) ($mp['status_label'] ?? 'Terdaftar')) ?>
                                                </span>
                                            </div>
                                            <div class="text-muted small mt-1">
                                                NIK: <code><?= esc($mNik) ?></code> &bull;
                                                <?= esc($mJk) ?> &bull;
                                                Lahir <?= !empty($mp['tgl_lahir_pendaftar']) ? date('d M Y', strtotime((string) $mp['tgl_lahir_pendaftar'])) : '-' ?>
                                            </div>
                                            <div class="text-muted" style="font-size: 0.75rem;">
                                                No. KIS: <strong><?= esc((string) ($mp['no_kartu_bpjs'] ?? '-')) ?></strong> &bull;
                                                Kelas <?= esc(strtoupper((string) ($mp['kelas_rawat'] ?? '-'))) ?> (Tagihan mandiri terpisah) &bull;
                                                FKTP: <?= esc((string) ($mp['fktp_nama'] ?? '-')) ?>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center gap-1">
                                            <a href="<?= base_url('dashboard/keluarga/kartu/' . urlencode($mNik)) ?>"
                                               class="btn btn-outline-success btn-sm rounded-pill px-3 fw-semibold"
                                               style="font-size: 0.78rem;">
                                                <i class="bi bi-credit-card-2-front me-1"></i> Kartu KIS
                                            </a>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                    </div>
                </div>
            </div>
        <?php endif; ?>

    </div>
</section>

<?php if ($isPrimaryOwner): ?>
<!-- Modal Edit Anggota Keluarga -->
<div class="modal fade" id="editAnggotaModal" tabindex="-1" aria-labelledby="editAnggotaTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold" id="editAnggotaTitle" style="font-size: 1rem;">Ubah Data Anggota Keluarga</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form id="formEditAnggota" method="POST" action="">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="mb-2">
                        <label for="editNikAg" class="form-label fw-semibold small mb-1">NIK Anggota</label>
                        <input id="editNikAg" type="text" class="form-control form-control-sm bg-light" readonly>
                    </div>
                    <div class="mb-2">
                        <label for="editNamaAg" class="form-label fw-semibold small mb-1">Nama Lengkap</label>
                        <input id="editNamaAg" type="text" name="nama_anggota" class="form-control form-control-sm" minlength="3" maxlength="100" required>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label for="editHubAg" class="form-label fw-semibold small mb-1">Hubungan Keluarga</label>
                            <select id="editHubAg" name="hubungan_keluarga" class="form-select form-select-sm" required>
                                <option value="istri">Istri</option>
                                <option value="suami">Suami</option>
                                <option value="anak">Anak</option>
                                <option value="anggota keluarga lainnya">Anggota Keluarga Lainnya</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label for="editJkAg" class="form-label fw-semibold small mb-1">Jenis Kelamin</label>
                            <select id="editJkAg" name="jenis_kelamin_anggota" class="form-select form-select-sm" required>
                                <option value="l">Laki-laki</option>
                                <option value="p">Perempuan</option>
                            </select>
                        </div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label for="editTglAg" class="form-label fw-semibold small mb-1">Tanggal Lahir</label>
                            <input id="editTglAg" type="date" name="tgl_lahir_anggota" max="<?= date('Y-m-d') ?>" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-6">
                            <label for="editTelpAg" class="form-label fw-semibold small mb-1">No. Telepon (Opsional)</label>
                            <input id="editTelpAg" type="text" name="no_telepon_anggota" maxlength="20" class="form-control form-control-sm">
                        </div>
                    </div>
                    <div class="row g-2">
                        <div class="col-5">
                            <label for="editWargaAg" class="form-label fw-semibold small mb-1">Kewarganegaraan</label>
                            <select id="editWargaAg" name="kewarganegaraan" class="form-select form-select-sm" required>
                                <option value="wni">WNI</option>
                                <option value="wna">WNA</option>
                            </select>
                        </div>
                        <div class="col-7">
                            <label for="editBangsaAg" class="form-label fw-semibold small mb-1">Kebangsaan</label>
                            <input id="editBangsaAg" type="text" name="kebangsaan" maxlength="30" class="form-control form-control-sm" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-light border btn-sm rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" id="btnSaveEditAnggota" class="btn btn-primary btn-sm rounded-pill px-4 fw-semibold">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const alertBox     = document.getElementById('keluargaLiveAlert');
    const listWrap     = document.getElementById('anggotaListWrap');
    const statJiwa     = document.getElementById('statTotalJiwa');
    const statAnggota  = document.getElementById('statTotalAnggota');
    const statDitangg  = document.getElementById('statJiwaDitanggung');
    const statEstimasi = document.getElementById('statEstimasiKk');

    let csrfName = <?= json_encode(csrf_token()) ?>;
    let csrfHash = <?= json_encode(csrf_hash()) ?>;

    function escHtml(str) {
        return String(str || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function syncCsrf(data) {
        if (data && data.csrf_token && data.csrf_hash) {
            csrfName = data.csrf_token;
            csrfHash = data.csrf_hash;
            document.querySelectorAll('input[name="' + csrfName + '"]').forEach(function (el) {
                el.value = csrfHash;
            });
        }
    }

    function showAlert(type, msg) {
        if (!alertBox) return;
        const icon = type === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill';
        alertBox.className = 'alert alert-' + type + ' alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4';
        alertBox.innerHTML = '<i class="bi ' + icon + ' me-2"></i><span></span><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>';
        alertBox.querySelector('span').textContent = msg;
    }

    function syncStats(data) {
        if (typeof data.total_jiwa !== 'undefined' && statJiwa) {
            statJiwa.textContent = String(data.total_jiwa);
        }
        if (typeof data.total_tanggungan !== 'undefined' && statAnggota) {
            statAnggota.textContent = String(data.total_tanggungan);
        }
        if (typeof data.jiwa_ditanggung !== 'undefined' && statDitangg) {
            statDitangg.textContent = String(data.jiwa_ditanggung);
        }
        if (typeof data.estimasi_iuran_kk !== 'undefined' && statEstimasi) {
            statEstimasi.textContent = 'Rp ' + Number(data.estimasi_iuran_kk || 0).toLocaleString('id-ID');
        }
    }

    function bindWargaPair(selEl, inpEl) {
        if (!selEl || !inpEl) return;
        const sync = function () {
            if (selEl.value === 'wni') {
                inpEl.value = 'Indonesia';
                inpEl.readOnly = true;
                inpEl.classList.add('bg-light');
            } else {
                if (inpEl.value === 'Indonesia') inpEl.value = '';
                inpEl.readOnly = false;
                inpEl.classList.remove('bg-light');
                inpEl.placeholder = 'Contoh: Malaysia / Jepang';
            }
        };
        selEl.addEventListener('change', sync);
        sync();
    }

    bindWargaPair(document.getElementById('addWarga'), document.getElementById('addKebangsaan'));
    bindWargaPair(document.getElementById('editWargaAg'), document.getElementById('editBangsaAg'));

    const btnBayi = document.getElementById('btnPresetBayi');
    if (btnBayi) {
        btnBayi.addEventListener('click', function () {
            const hub = document.getElementById('addHubungan');
            const tgl = document.getElementById('addTglLahir');
            const nik = document.getElementById('addNikAnggota');
            if (hub) hub.value = 'anak';
            if (tgl) tgl.value = '<?= date('Y-m-d') ?>';
            if (nik) nik.focus();
            showAlert('info', 'Mode Bayi Baru Lahir dipilih (hubungan: Anak, tanggal lahir hari ini). Lengkapi NIK bayi dari KK/Surat Keterangan Lahir.');
        });
    }

    // 1. Tambah Anggota Keluarga via AJAX
    const formAdd = document.getElementById('formTambahAnggota');
    const btnAdd  = document.getElementById('btnSubmitAnggota');
    if (formAdd && btnAdd) {
        formAdd.addEventListener('submit', async function (e) {
            e.preventDefault();
            const origHtml = btnAdd.innerHTML;
            btnAdd.disabled = true;
            btnAdd.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Menyimpan...';

            try {
                const resp = await fetch(formAdd.action, {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    body: new FormData(formAdd),
                });
                const data = await resp.json();
                syncCsrf(data);

                if (!resp.ok || !data || !data.ok) {
                    showAlert('danger', (data && data.message) ? data.message : 'Gagal menambahkan anggota keluarga.');
                    return;
                }

                const emptyState = document.getElementById('emptyAnggotaState');
                if (emptyState) emptyState.remove();

                const it        = data.item;
                const jkLbl     = it.jenis_kelamin_anggota === 'p' ? 'Perempuan' : 'Laki-laki';
                const telpH     = it.no_telepon_anggota ? (' &bull; HP: <span class="ag-telp">' + escHtml(it.no_telepon_anggota) + '</span>') : '<span class="ag-telp"></span>';
                const portalBdg = it.has_portal_user ? '<span class="badge bg-success-subtle text-success rounded-pill" style="font-size: 0.68rem;">Terhubung Akun Portal</span>' : '';

                const card = document.createElement('div');
                card.className = 'p-3 rounded-4 border bg-white d-flex justify-content-between align-items-start flex-wrap gap-2 anggota-card-item';
                card.setAttribute('data-nik', it.nik_anggota);
                card.innerHTML =
                    '<div>' +
                        '<div class="d-flex align-items-center gap-2 flex-wrap">' +
                            '<span class="fw-bold text-dark ag-nama">' + escHtml(it.nama_display) + '</span>' +
                            '<span class="badge bg-info-subtle text-info rounded-pill ag-hubungan" style="font-size: 0.7rem;">' + escHtml(it.hubungan_display) + '</span>' +
                            portalBdg +
                            '<span class="badge bg-light text-secondary border rounded-pill ag-warga" style="font-size: 0.68rem;">' + escHtml(String(it.kewarganegaraan || 'wni').toUpperCase()) + '</span>' +
                        '</div>' +
                        '<div class="text-muted small mt-1">NIK: <code>' + escHtml(it.nik_anggota) + '</code> &bull; <span class="ag-meta">' + escHtml(jkLbl) + ' &bull; Lahir ' + escHtml(it.tgl_lahir_fmt) + '</span></div>' +
                        '<div class="text-muted" style="font-size: 0.75rem;">No. KIS: <strong>' + escHtml(it.no_kartu_virtual) + '</strong>' + telpH + '</div>' +
                    '</div>' +
                    '<div class="d-flex align-items-center gap-1 flex-wrap">' +
                        '<a href="' + escHtml(it.kartu_url) + '" class="btn btn-outline-success btn-sm rounded-pill px-3 fw-semibold" style="font-size: 0.78rem;"><i class="bi bi-credit-card-2-front me-1"></i> Kartu KIS</a>' +
                        '<button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-2 btn-edit-anggota" style="font-size: 0.78rem;"' +
                            ' data-nik="' + escHtml(it.nik_anggota) + '"' +
                            ' data-nama="' + escHtml(it.nama_display) + '"' +
                            ' data-hubungan="' + escHtml(it.hubungan_keluarga) + '"' +
                            ' data-tgl="' + escHtml(it.tgl_lahir_anggota) + '"' +
                            ' data-jk="' + escHtml(it.jenis_kelamin_anggota) + '"' +
                            ' data-telp="' + escHtml(it.no_telepon_anggota || '') + '"' +
                            ' data-warga="' + escHtml(it.kewarganegaraan) + '"' +
                            ' data-bangsa="' + escHtml(it.kebangsaan) + '"' +
                            ' data-url="' + escHtml(it.update_url) + '">Edit</button>' +
                        '<form action="' + escHtml(it.delete_url) + '" method="POST" class="d-inline form-delete-anggota" data-nama="' + escHtml(it.nama_display) + '">' +
                            '<input type="hidden" name="' + escHtml(csrfName) + '" value="' + escHtml(csrfHash) + '">' +
                            '<button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-2" style="font-size: 0.78rem;">Hapus</button>' +
                        '</form>' +
                    '</div>';

                if (listWrap) listWrap.appendChild(card);
                formAdd.reset();
                const addBangsa = document.getElementById('addKebangsaan');
                if (addBangsa) {
                    addBangsa.value = 'Indonesia';
                    addBangsa.readOnly = true;
                    addBangsa.classList.add('bg-light');
                }
                syncStats(data);
                showAlert('success', data.message || 'Anggota keluarga berhasil ditambahkan.');
            } catch (err) {
                formAdd.submit();
            } finally {
                btnAdd.disabled = false;
                btnAdd.innerHTML = origHtml;
            }
        });
    }

    // 2. Edit Anggota Keluarga via Modal AJAX
    const editModalEl = document.getElementById('editAnggotaModal');
    const editModal   = editModalEl ? new bootstrap.Modal(editModalEl) : null;
    const formEdit    = document.getElementById('formEditAnggota');
    const btnSaveEdit = document.getElementById('btnSaveEditAnggota');

    if (listWrap && editModal && formEdit) {
        listWrap.addEventListener('click', function (e) {
            const btn = e.target.closest('.btn-edit-anggota');
            if (!btn) return;

            formEdit.action = btn.getAttribute('data-url') || '';
            document.getElementById('editNikAg').value    = btn.getAttribute('data-nik') || '';
            document.getElementById('editNamaAg').value   = btn.getAttribute('data-nama') || '';
            document.getElementById('editHubAg').value    = btn.getAttribute('data-hubungan') || 'anak';
            document.getElementById('editTglAg').value    = btn.getAttribute('data-tgl') || '';
            document.getElementById('editJkAg').value     = btn.getAttribute('data-jk') || 'l';
            document.getElementById('editTelpAg').value   = btn.getAttribute('data-telp') || '';
            document.getElementById('editWargaAg').value  = btn.getAttribute('data-warga') || 'wni';
            document.getElementById('editBangsaAg').value = btn.getAttribute('data-bangsa') || 'Indonesia';
            document.getElementById('editWargaAg').dispatchEvent(new Event('change'));
            editModal.show();
        });

        formEdit.addEventListener('submit', async function (e) {
            e.preventDefault();
            const origHtml = btnSaveEdit.innerHTML;
            btnSaveEdit.disabled = true;
            btnSaveEdit.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Menyimpan...';

            try {
                const resp = await fetch(formEdit.action, {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    body: new FormData(formEdit),
                });
                const data = await resp.json();
                syncCsrf(data);

                if (!resp.ok || !data || !data.ok) {
                    showAlert('danger', (data && data.message) ? data.message : 'Gagal memperbarui anggota keluarga.');
                    return;
                }

                const it   = data.item;
                const card = listWrap.querySelector('.anggota-card-item[data-nik="' + it.nik_anggota + '"]');
                if (card) {
                    const jkLbl = it.jenis_kelamin_anggota === 'p' ? 'Perempuan' : 'Laki-laki';
                    card.querySelector('.ag-nama').textContent     = it.nama_display;
                    card.querySelector('.ag-hubungan').textContent = it.hubungan_display;
                    card.querySelector('.ag-warga').textContent    = String(it.kewarganegaraan || 'wni').toUpperCase();
                    card.querySelector('.ag-meta').textContent     = jkLbl + ' • Lahir ' + it.tgl_lahir_fmt;

                    const editBtn = card.querySelector('.btn-edit-anggota');
                    if (editBtn) {
                        editBtn.setAttribute('data-nama', it.nama_display);
                        editBtn.setAttribute('data-hubungan', it.hubungan_keluarga);
                        editBtn.setAttribute('data-tgl', it.tgl_lahir_anggota);
                        editBtn.setAttribute('data-jk', it.jenis_kelamin_anggota);
                        editBtn.setAttribute('data-telp', it.no_telepon_anggota || '');
                        editBtn.setAttribute('data-warga', it.kewarganegaraan);
                        editBtn.setAttribute('data-bangsa', it.kebangsaan);
                    }
                }

                editModal.hide();
                showAlert('success', data.message || 'Data anggota keluarga berhasil diperbarui.');
            } catch (err) {
                formEdit.submit();
            } finally {
                btnSaveEdit.disabled = false;
                btnSaveEdit.innerHTML = origHtml;
            }
        });
    }

    // 3. Hapus Anggota Keluarga via AJAX tanpa refresh
    if (listWrap) {
        listWrap.addEventListener('submit', async function (e) {
            const form = e.target.closest('.form-delete-anggota');
            if (!form) return;
            e.preventDefault();

            const nama = form.getAttribute('data-nama') || 'anggota keluarga ini';
            if (!confirm('Hapus ' + nama + ' dari daftar anggota keluarga 1 KK?')) {
                return;
            }

            const btn = form.querySelector('button[type="submit"]');
            if (btn) btn.disabled = true;

            try {
                const resp = await fetch(form.action, {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    body: new FormData(form),
                });
                const data = await resp.json();
                syncCsrf(data);

                if (!resp.ok || !data || !data.ok) {
                    if (btn) btn.disabled = false;
                    showAlert('danger', (data && data.message) ? data.message : 'Gagal menghapus anggota keluarga.');
                    return;
                }

                const card = form.closest('.anggota-card-item');
                if (card) card.remove();

                if (listWrap.querySelectorAll('.anggota-card-item').length === 0) {
                    listWrap.innerHTML = '<div id="emptyAnggotaState" class="text-center text-muted py-4 border rounded-4 small"><i class="bi bi-people fs-3 d-block mb-1 opacity-50"></i>Belum ada anggota keluarga tanggungan yang ditambahkan secara manual pada KK ini.</div>';
                }

                syncStats(data);
                showAlert('success', data.message || 'Anggota keluarga berhasil dihapus.');
            } catch (err) {
                if (btn) btn.disabled = false;
                form.submit();
            }
        });
    }
});
</script>
<?php endif; ?>
<?= $this->endSection() ?>