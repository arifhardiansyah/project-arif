<?php
/** @var bool $is_aktif */
/** @var bool $is_menunggak */
/** @var int $jumlah_tunggakan */
/** @var int $total_tunggakan */
/** @var bool $has_table */
/** @var array<string, mixed>|null $pendaftar */
/** @var array<int, array<string, mixed>> $faskes_aktif */
/** @var array<string, mixed>|null $antrean_aktif */
/** @var array<int, array<string, mixed>> $riwayat_antrean */
$is_aktif         = !empty($is_aktif);
$is_menunggak     = !empty($is_menunggak);
$jumlah_tunggakan = (int) ($jumlah_tunggakan ?? 0);
$total_tunggakan  = (int) ($total_tunggakan ?? 0);
$has_table        = !empty($has_table);
$pendaftar        = $pendaftar ?? null;
$faskes_aktif     = $faskes_aktif ?? [];
$antrean_aktif    = $antrean_aktif ?? null;
$riwayat_antrean  = $riwayat_antrean ?? [];

$fktpUtama = 'Belum terdaftar';
foreach ($faskes_aktif as $fa) {
    if (strtolower((string) ($fa['jenis_faskes'] ?? '')) !== 'dokter gigi') {
        $fktpUtama = ucwords((string) ($fa['nama_faskes'] ?? 'FKTP Terdaftar'));
        break;
    }
}
?>
<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<section class="text-white" style="background: linear-gradient(135deg, #0252ad, #1a4f85); padding-top: 115px; padding-bottom: 45px;">
    <div class="container">
        <span class="badge bg-white text-primary rounded-pill px-3 py-2 mb-2 fw-semibold">FITUR MOBILE JKN</span>
        <h2 class="fw-bold mb-1">Pendaftaran Pelayanan (Antrean Online FKTP)</h2>
        <p class="mb-0 small opacity-75">Ambil nomor antrean poliklinik di Faskes Tingkat Pertama (FKTP) terdaftar Anda secara online sebelum berangkat berobat.</p>
    </div>
</section>

<section class="py-5 bg-light" style="min-height: 75vh;">
    <div class="container">

        <?php if (!$has_table): ?>
            <div class="alert alert-warning rounded-4 border-0 shadow-sm mb-4 small">
                <strong>Info Database:</strong> Tabel <code>antrean_fktp</code> belum dibuat. Jalankan perintah <code>php spark migrate</code> di terminal terlebih dahulu.
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4">
                <i class="bi bi-check-circle-fill me-2"></i><?= esc((string) session()->getFlashdata('success')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4">
                <i class="bi bi-exclamation-triangle-fill me-2"></i><?= esc((string) session()->getFlashdata('error')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div id="antreanLiveAlert" class="d-none mb-4"></div>

        <?php if ($is_menunggak && $pendaftar): ?>
            <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white mx-auto" style="max-width: 680px; border-top: 4px solid #dc2626 !important;">
                <i class="bi bi-lock-fill text-danger fs-1 mb-2"></i>
                <h5 class="fw-bold text-danger">Layanan Antrean FKTP Terkunci Sementara</h5>
                <p class="text-muted small mb-4">
                    Kartu KIS Anda sedang <strong>NONAKTIF SEMENTARA</strong> karena terdapat tunggakan iuran sebanyak
                    <strong><?= max(1, $jumlah_tunggakan) ?> bulan</strong>
                    (Total: <strong>Rp <?= number_format($total_tunggakan, 0, ',', '.') ?></strong>).
                    Lunasi tunggakan agar layanan pendaftaran pelayanan FKTP aktif kembali secara otomatis.
                </p>
                <div class="d-flex justify-content-center gap-2 flex-wrap">
                    <a href="<?= base_url('dashboard/iuran') ?>" class="btn btn-danger rounded-pill px-4 fw-semibold">
                        <i class="bi bi-wallet2 me-1"></i> Lunasi Tunggakan Sekarang
                    </a>
                    <a href="<?= base_url('dashboard') ?>" class="btn btn-outline-secondary rounded-pill px-4 fw-semibold">&larr; Dashboard</a>
                </div>
            </div>
        <?php elseif (!$is_aktif || !$pendaftar): ?>
            <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white mx-auto" style="max-width: 680px;">
                <i class="bi bi-shield-exclamation text-warning fs-1 mb-2"></i>
                <h5 class="fw-bold text-dark">Kepesertaan JKN-KIS Belum Aktif</h5>
                <p class="text-muted small mb-4">
                    Pendaftaran Pelayanan / Antrean Online FKTP hanya dapat digunakan apabila berkas JKN Anda sudah diverifikasi dan iuran pertama telah lunas melalui Payment Gateway.
                </p>
                <div class="d-flex justify-content-center gap-2 flex-wrap">
                    <a href="<?= base_url('dashboard/pendaftaran-jkn') ?>" class="btn btn-primary rounded-pill px-4 fw-semibold">Cek Status Kepesertaan JKN</a>
                    <a href="<?= base_url('dashboard') ?>" class="btn btn-outline-secondary rounded-pill px-4 fw-semibold">&larr; Dashboard</a>
                </div>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <!-- KIRI: Form Ambil Antrean Baru -->
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
                        <h5 class="fw-bold text-dark mb-1">Ambil Nomor Antrean FKTP</h5>
                        <p class="text-muted small mb-4">FKTP Terdaftar: <strong class="text-primary"><?= esc($fktpUtama) ?></strong></p>

                        <form action="<?= base_url('dashboard/antrean') ?>" method="POST">
                            <?= csrf_field() ?>

                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Poliklinik Tujuan</label>
                                <select name="poli_tujuan" class="form-select" required>
                                    <option value="Poli Umum">Poli Umum</option>
                                    <option value="Poli Gigi">Poli Gigi</option>
                                    <option value="Poli KIA / KB">Poli KIA / KB</option>
                                    <option value="Laboratorium">Laboratorium</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Tanggal Kunjungan</label>
                                <input type="date" name="tgl_kunjungan" class="form-control"
                                       value="<?= date('Y-m-d') ?>"
                                       min="<?= date('Y-m-d') ?>"
                                       max="<?= date('Y-m-d', strtotime('+7 days')) ?>" required>
                                <div class="form-text">Pendaftaran online tersedia hingga H+7 kunjungan.</div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold small">Keluhan Singkat</label>
                                <textarea name="keluhan" rows="3" class="form-control" required placeholder="Contoh: Demam dan batuk sejak 2 hari lalu / kontrol tekanan darah..."><?= esc(old('keluhan') ?? '') ?></textarea>
                            </div>

                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                <a href="<?= base_url('dashboard') ?>" class="btn btn-outline-secondary rounded-pill px-4 btn-sm fw-semibold">&larr; Kembali</a>
                                <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold">
                                    <i class="bi bi-ticket-perforated me-1"></i> Ambil Nomor Antrean
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- KANAN: Tiket Antrean Aktif & Riwayat -->
                <div class="col-lg-6">
                    <?php if ($antrean_aktif): ?>
                        <div id="activeTicketCard" class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4 border-start border-4 border-primary">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-success rounded-pill px-3 py-2">TIKET ANTREAN AKTIF</span>
                                <small class="text-muted fw-semibold"><?= esc((string) $antrean_aktif['kode_booking']) ?></small>
                            </div>
                            <div class="text-center py-3 my-2 rounded-4 bg-light border">
                                <div class="small text-muted text-uppercase fw-semibold">Nomor Antrean Anda</div>
                                <div class="display-4 fw-bold text-primary my-1"><?= esc((string) $antrean_aktif['nomor_antrean']) ?></div>
                                <div class="fw-bold text-dark"><?= esc((string) $antrean_aktif['nama_faskes']) ?></div>
                                <div class="small text-secondary">
                                    <?= esc((string) $antrean_aktif['poli_tujuan']) ?> &bull; <?= date('d M Y', strtotime((string) $antrean_aktif['tgl_kunjungan'])) ?>
                                </div>
                            </div>
                            <div class="small text-muted mb-3">
                                <strong>Keluhan:</strong> <?= esc((string) $antrean_aktif['keluhan']) ?><br>
                                Tunjukkan nomor antrean ini dan <strong>Kartu KIS Digital</strong> Anda kepada petugas registrasi FKTP.
                            </div>
                            <form id="formBatalAntrean"
                                  action="<?= base_url('dashboard/antrean/batal/' . (int) $antrean_aktif['id']) ?>"
                                  method="POST"
                                  data-antrean-id="<?= (int) $antrean_aktif['id'] ?>"
                                  data-nomor="<?= esc((string) $antrean_aktif['nomor_antrean']) ?>">
                                <?= csrf_field() ?>
                                <button type="submit" id="btnBatalAntrean" class="btn btn-outline-danger btn-sm rounded-pill px-3 fw-semibold">
                                    <i class="bi bi-x-circle me-1"></i> Batalkan Antrean
                                </button>
                            </form>
                        </div>
                    <?php endif; ?>

                    <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                        <h6 class="fw-bold text-dark mb-3">Riwayat Pendaftaran Pelayanan</h6>
                        <?php if (empty($riwayat_antrean)): ?>
                            <p class="text-muted small mb-0">Belum ada riwayat pengambilan antrean online.</p>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle small mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>No. Antrean</th>
                                            <th>Poli &amp; Faskes</th>
                                            <th>Tanggal</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($riwayat_antrean as $an): ?>
                                            <?php
                                            $anId = (int) ($an['id'] ?? 0);
                                            $st   = (string) ($an['status_antrean'] ?? 'Menunggu');
                                            $cls  = $st === 'Selesai' ? 'bg-success' : ($st === 'Dibatalkan' ? 'bg-danger' : 'bg-primary');
                                            ?>
                                            <tr data-antrean-row="<?= $anId ?>">
                                                <td class="fw-bold text-primary"><?= esc((string) $an['nomor_antrean']) ?></td>
                                                <td>
                                                    <div class="fw-semibold text-dark"><?= esc((string) $an['poli_tujuan']) ?></div>
                                                    <div class="text-muted" style="font-size: 0.75rem;"><?= esc((string) $an['nama_faskes']) ?></div>
                                                </td>
                                                <td><?= date('d M Y', strtotime((string) $an['tgl_kunjungan'])) ?></td>
                                                <td><span class="badge <?= $cls ?> antrean-status-badge"><?= esc($st) ?></span></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const formBatal = document.getElementById('formBatalAntrean');
    const btnBatal  = document.getElementById('btnBatalAntrean');
    const cardAktif = document.getElementById('activeTicketCard');
    const alertBox  = document.getElementById('antreanLiveAlert');

    function showAlert(type, msg) {
        if (!alertBox) return;
        const icon = type === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill';
        alertBox.className = 'alert alert-' + type + ' alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4';
        alertBox.innerHTML = '<i class="bi ' + icon + ' me-2"></i><span></span><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>';
        alertBox.querySelector('span').textContent = msg;
    }

    if (formBatal && btnBatal) {
        formBatal.addEventListener('submit', async function (e) {
            e.preventDefault();

            const nomor = formBatal.getAttribute('data-nomor') || '';
            if (!confirm('Batalkan nomor antrean ' + nomor + '?')) {
                return;
            }

            const origHtml = btnBatal.innerHTML;
            btnBatal.disabled = true;
            btnBatal.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>Membatalkan...';

            try {
                const resp = await fetch(formBatal.action, {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    body: new FormData(formBatal),
                });
                const data = await resp.json();

                if (data && data.csrf_token && data.csrf_hash) {
                    document.querySelectorAll('input[name="' + data.csrf_token + '"]').forEach(function (el) {
                        el.value = data.csrf_hash;
                    });
                }

                if (!resp.ok || !data || !data.ok) {
                    showAlert('danger', (data && data.message) ? data.message : 'Gagal membatalkan antrean.');
                    btnBatal.disabled = false;
                    btnBatal.innerHTML = origHtml;
                    return;
                }

                const antreanId = formBatal.getAttribute('data-antrean-id');
                if (cardAktif) {
                    cardAktif.remove();
                }

                const rowBadge = document.querySelector('tr[data-antrean-row="' + antreanId + '"] .antrean-status-badge');
                if (rowBadge) {
                    rowBadge.className = 'badge bg-danger antrean-status-badge';
                    rowBadge.textContent = 'Dibatalkan';
                }

                showAlert('success', data.message || 'Antrean layanan berhasil dibatalkan.');
            } catch (err) {
                btnBatal.disabled = false;
                btnBatal.innerHTML = origHtml;
                formBatal.submit();
            }
        });
    }
});
</script>
<?= $this->endSection() ?>