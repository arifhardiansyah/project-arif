<?php
/** @var string $section */
/** @var string $badge */
/** @var string $heading */
/** @var string $subtitle */
$section  = $section ?? 'edabu';
$badge    = $badge ?? 'LAYANAN PUBLIK';
$heading  = $heading ?? 'Informasi Layanan';
$subtitle = $subtitle ?? '';
?>
<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<section class="text-white" style="background: linear-gradient(135deg, #0252ad, #1a4f85); padding-top: 120px; padding-bottom: 60px;">
    <div class="container">
        <span class="badge bg-white text-primary rounded-pill px-3 py-2 mb-3 fw-semibold"><?= esc($badge) ?></span>
        <h1 class="fw-bold mb-2"><?= esc($heading) ?></h1>
        <p class="mb-0 opacity-75" style="max-width: 680px;"><?= esc($subtitle) ?></p>
    </div>
</section>

<section class="py-5 bg-light" style="min-height: 60vh;">
    <div class="container">
        <?php if ($section === 'edabu'): ?>
            <div class="row g-4 mb-4">
                <div class="col-md-4">
                    <div class="bento-card h-100 p-4 bg-white">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 48px; height: 48px; background: #eef4ff;">
                            <i class="bi bi-people-fill fs-4 text-primary"></i>
                        </div>
                        <h6 class="fw-bold text-dark">Pendaftaran & Mutasi Karyawan</h6>
                        <p class="text-secondary small mb-0">Badan usaha dapat mendaftarkan pekerja baru (PPU), menambahkan anggota keluarga, serta menonaktifkan pekerja yang berhenti secara massal.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="bento-card h-100 p-4 bg-white">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 48px; height: 48px; background: #eef4ff;">
                            <i class="bi bi-receipt fs-4 text-primary"></i>
                        </div>
                        <h6 class="fw-bold text-dark">Cek Tagihan & Pembayaran Iuran</h6>
                        <p class="text-secondary small mb-0">Akses rincian tagihan iuran bulanan badan usaha (4% pemberi kerja + 1% pekerja) beserta riwayat pembayaran secara transparan.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="bento-card h-100 p-4 bg-white">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 48px; height: 48px; background: #eef4ff;">
                            <i class="bi bi-shield-check fs-4 text-primary"></i>
                        </div>
                        <h6 class="fw-bold text-dark">Cek Status Keaktifan Pegawai</h6>
                        <p class="text-secondary small mb-0">Pastikan seluruh karyawan dan keluarganya berstatus aktif JKN-KIS serta terdaftar di FKTP pilihan masing-masing.</p>
                    </div>
                </div>
            </div>

            <div class="bento-card p-4 p-md-5 bg-white">
                <h5 class="fw-bold text-dark mb-2">Akses Portal Resmi e-Dabu Badan Usaha</h5>
                <p class="text-secondary small mb-4">Layanan e-Dabu ditujukan khusus bagi PIC / HRD Badan Usaha yang telah terdaftar di Kantor Cabang BPJS Kesehatan. Untuk pendaftaran peserta perorangan (PBPU/Mandiri), silakan masuk melalui akun peserta portal ini.</p>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="https://edabu.bpjs-kesehatan.go.id" target="_blank" rel="noopener noreferrer" class="btn btn-primary rounded-pill px-4 fw-semibold">
                        <i class="bi bi-box-arrow-up-right me-1"></i> Buka Portal e-Dabu Resmi
                    </a>
                    <a href="<?= base_url('/') ?>" class="btn btn-outline-secondary rounded-pill px-4 fw-semibold">&larr; Kembali ke Beranda</a>
                </div>
            </div>

        <?php else: ?>
            <div class="row g-4 mb-4">
                <div class="col-lg-7">
                    <div class="bento-card h-100 p-4 p-md-5 bg-white">
                        <h5 class="fw-bold text-dark mb-3">Rekrutmen Pegawai BPJS Kesehatan</h5>
                        <p class="text-secondary small mb-3" style="line-height: 1.75;">
                            BPJS Kesehatan membuka kesempatan bagi putra-putri terbaik bangsa yang berintegritas, profesional, dan memiliki semangat melayani untuk bergabung sebagai Duta BPJS Kesehatan di Kantor Pusat, Kedeputian Wilayah, maupun Kantor Cabang seluruh Indonesia.
                        </p>
                        <ul class="text-secondary small lh-lg mb-4">
                            <li><strong>Pegawai Administrasi Tidak Tetap (PATT):</strong> Layanan kepesertaan, verifikasi klaim, dan administrasi cabang.</li>
                            <li><strong>Calon Pegawai Tetap (Management Trainee):</strong> Lulusan S1/D4 berbagai jurusan strategis.</li>
                            <li><strong>Teknologi Informasi & Data:</strong> Pengembangan layanan digital Mobile JKN dan keamanan sistem.</li>
                        </ul>
                        <div class="alert alert-warning border-0 rounded-3 small mb-0">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i>
                            <strong>Waspada Penipuan:</strong> Seluruh proses rekrutmen BPJS Kesehatan <strong>tidak dipungut biaya apa pun</strong> dan hanya diumumkan melalui kanal resmi <code>bpjs-kesehatan.go.id</code>.
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="bento-card h-100 p-4 bg-white d-flex flex-column justify-content-between">
                        <div>
                            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2 mb-3 fw-semibold">KANAL RESMI</span>
                            <h6 class="fw-bold text-dark mb-2">Pantau Pengumuman Lowongan Resmi</h6>
                            <p class="text-secondary small mb-3">Cek pembaruan jadwal pembukaan lowongan dan pengumuman kelulusan melalui portal rekrutmen resmi atau halaman pengumuman kami.</p>
                        </div>
                        <div class="d-grid gap-2">
                            <a href="https://rekrutmen.bpjs-kesehatan.go.id" target="_blank" rel="noopener noreferrer" class="btn btn-primary rounded-pill fw-semibold">
                                <i class="bi bi-box-arrow-up-right me-1"></i> Portal Rekrutmen Resmi
                            </a>
                            <a href="<?= base_url('berita/pengumuman') ?>" class="btn btn-outline-primary rounded-pill fw-semibold">
                                Lihat Pengumuman Resmi
                            </a>
                            <a href="<?= base_url('/') ?>" class="btn btn-light border rounded-pill fw-semibold text-secondary">
                                &larr; Kembali ke Beranda
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?= $this->endSection() ?>