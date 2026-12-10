<?php
$selectedKategori = old('kategori') ?: (string) (service('request')->getGet('kategori') ?? '');
$kategoriList     = [
    'Kepesertaan & Pendaftaran',
    'Pelayanan Faskes',
    'Iuran & Pembayaran',
    'Aplikasi & Mobile JKN',
    'Whistleblowing System',
    'Lainnya',
];
?>
<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<section class="text-white" style="background: linear-gradient(135deg, #0252ad, #1a4f85); padding-top: 120px; padding-bottom: 60px;">
    <div class="container">
        <span class="badge bg-white text-primary rounded-pill px-3 py-2 mb-3 fw-semibold">
            <?= $selectedKategori === 'Whistleblowing System' ? 'WHISTLEBLOWING SYSTEM' : 'CARE CENTER 165' ?>
        </span>
        <h1 class="fw-bold mb-2">
            <?= $selectedKategori === 'Whistleblowing System' ? 'Whistleblowing System (Pelaporan Pelanggaran)' : 'Pengaduan & Aspirasi Peserta' ?>
        </h1>
        <p class="mb-0 opacity-75" style="max-width: 640px;">
            <?= $selectedKategori === 'Whistleblowing System'
                ? 'Saluran pelaporan rahasia untuk menyampaikan dugaan pelanggaran, kecurangan (fraud), atau penyalahgunaan wewenang di lingkungan BPJS Kesehatan.'
                : 'Sampaikan kendala kepesertaan, pelayanan fasilitas kesehatan, atau pertanyaan iuran JKN Anda secara langsung.' ?>
        </p>
    </div>
</section>

<section class="py-5 bg-light" style="min-height: 60vh;">
    <div class="container">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
                <?= esc(session()->getFlashdata('success')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
                <?= esc(session()->getFlashdata('error')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <!-- Form Kirim Pengaduan -->
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                    <h5 class="fw-bold text-dark mb-1">Formulir Tiket Pengaduan</h5>
                    <p class="text-muted small mb-4">Laporan Anda akan langsung masuk ke panel Petugas & Administrator BPJS Kesehatan.</p>

                    <form action="<?= base_url('pengaduan/store') ?>" method="POST">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">Nama Pelapor</label>
                            <input type="text" name="nama_pelapor" class="form-control rounded-3" required
                                   value="<?= esc(old('nama_pelapor') ?: (session()->get('nama_lengkap') ?? '')) ?>"
                                   placeholder="Nama lengkap Anda">
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">NIK (16 Digit, Opsional)</label>
                            <input type="text" name="nik" maxlength="16" class="form-control rounded-3"
                                   value="<?= esc(old('nik') ?: (session()->get('nik') ?? '')) ?>"
                                   placeholder="Masukkan 16 digit NIK">
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">Kategori Pengaduan</label>
                            <select name="kategori" class="form-select rounded-3" required>
                                <?php foreach ($kategoriList as $kat): ?>
                                    <option value="<?= esc($kat) ?>" <?= $selectedKategori === $kat ? 'selected' : '' ?>><?= esc($kat) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold text-secondary">Isi Laporan / Keluhan</label>
                            <textarea name="isi_pengaduan" rows="5" class="form-control rounded-3" required placeholder="Jelaskan kendala atau laporan Anda secara jelas..."><?= esc(old('isi_pengaduan') ?? '') ?></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary-custom w-100 py-3">
                            <i class="bi bi-send-fill me-2"></i> Kirim Pengaduan
                        </button>
                    </form>
                </div>
            </div>

            <!-- Riwayat & Tanggapan Admin -->
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100">
                    <h5 class="fw-bold text-dark mb-1">Status & Tanggapan Pengaduan Anda</h5>
                    <p class="text-muted small mb-4">Riwayat tiket dan balasan resmi dari Petugas/Admin muncul di sini saat Anda login.</p>

                    <?php if (!session()->get('isLoggedIn')): ?>
                        <div class="alert alert-light border rounded-4 small text-secondary">
                            Silakan <a href="<?= base_url('login') ?>" class="fw-bold text-primary text-decoration-none">masuk ke akun Anda</a> untuk memantau status tiket dan melihat tanggapan resmi.
                        </div>
                    <?php elseif (empty($riwayat)): ?>
                        <div class="text-center py-4 text-muted small">
                            Anda belum pernah mengirimkan tiket pengaduan.
                        </div>
                    <?php else: ?>
                        <div class="d-flex flex-column gap-3">
                            <?php foreach ($riwayat as $r): ?>
                                <?php
                                $badge = 'bg-warning bg-opacity-10 text-warning';
                                if (($r['status'] ?? '') === 'Diproses') {
                                    $badge = 'bg-info bg-opacity-10 text-info';
                                } elseif (($r['status'] ?? '') === 'Selesai') {
                                    $badge = 'bg-success bg-opacity-10 text-success';
                                }
                                ?>
                                <div class="p-3 border rounded-4 bg-light">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary"><?= esc($r['kategori']) ?></span>
                                        <span class="badge <?= $badge ?>"><?= esc($r['status']) ?></span>
                                    </div>
                                    <p class="small text-dark mb-2"><?= esc($r['isi_pengaduan']) ?></p>
                                    <small class="text-muted d-block mb-2"><?= date('d M Y H:i', strtotime($r['created_at'])) ?></small>
                                    <?php if (!empty($r['tanggapan_admin'])): ?>
                                        <div class="p-2 bg-white border-start border-3 border-primary rounded-2 small">
                                            <strong class="text-primary d-block">Tanggapan Resmi:</strong>
                                            <?= esc($r['tanggapan_admin']) ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>