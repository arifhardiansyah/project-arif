<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<section class="text-white" style="background: linear-gradient(135deg, #0252ad, #1a4f85); padding-top: 120px; padding-bottom: 56px;">
    <div class="container">
        <span class="badge bg-white text-primary rounded-pill px-3 py-2 mb-3 fw-semibold">PRIVASI &amp; PERLINDUNGAN DATA</span>
        <h1 class="fw-bold mb-2">Kebijakan Privasi</h1>
        <p class="mb-0" style="max-width: 680px; opacity: 0.92;">
            Komitmen perlindungan data pribadi peserta dan pengunjung portal layanan Jaminan Kesehatan Nasional (JKN-KIS).
        </p>
    </div>
</section>

<section class="py-5 bg-light" style="min-height: 60vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <article class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
                    <p class="text-muted small mb-4">Terakhir diperbarui: <?= date('d F Y') ?></p>

                    <h2 class="h5 fw-bold text-dark mb-2">1. Data Pribadi yang Dikumpulkan</h2>
                    <p class="text-secondary small lh-lg mb-3">
                        Portal ini hanya mengumpulkan data yang diperlukan secara langsung untuk penyelenggaraan layanan administrasi kepesertaan JKN-KIS:
                    </p>
                    <ul class="text-secondary small lh-lg mb-4">
                        <li><strong>Data Identitas:</strong> Nomor Induk Kependudukan (NIK), Nomor Kartu Keluarga (No. KK), nama lengkap, alamat domisili, dan alamat email.</li>
                        <li><strong>Data Kepesertaan &amp; Layanan:</strong> Pilihan kelas perawatan, Fasilitas Kesehatan Tingkat Pertama (FKTP), riwayat pendaftaran, nomor Virtual Account iuran, serta nomor antrean layanan.</li>
                        <li><strong>Data Kesehatan Spesifik:</strong> Hasil pengisian Skrining Riwayat Kesehatan mandiri (berat badan, tinggi badan, dan indikator risiko).</li>
                        <li><strong>Data Teknis &amp; Keamanan:</strong> Alamat IP, catatan waktu login, dan log aktivitas petugas untuk pencegahan penyalahgunaan akses.</li>
                    </ul>

                    <h2 class="h5 fw-bold text-dark mb-2">2. Tujuan dan Dasar Pemrosesan Data</h2>
                    <p class="text-secondary small lh-lg mb-4">
                        Data pribadi Anda diproses berdasarkan persetujuan eksplisit saat pendaftaran akun serta pemenuhan kewajiban penyelenggaraan layanan jaminan kesehatan, meliputi verifikasi identitas (KYC), penerbitan Nomor Kartu KIS digital maupun fisik, pemrosesan pembayaran iuran, pelayanan antrean FKTP, dan penanganan tiket pengaduan.
                    </p>

                    <h2 class="h5 fw-bold text-dark mb-2">3. Perlindungan dan Pembatasan Akses Data</h2>
                    <ul class="text-secondary small lh-lg mb-4">
                        <li>Kata sandi dan kode OTP disimpan dalam bentuk <em>hash</em> satu arah sehingga tidak dapat dibaca secara langsung.</li>
                        <li>Akses ke data peserta dibatasi berdasarkan prinsip <em>least privilege</em> dan kontrol peran (<em>Role-Based Access Control</em>) sesuai wilayah kantor cabang petugas.</li>
                        <li>Setiap formulir transaksi dilindungi validasi server-side, token anti-CSRF, pembatasan percobaan akses (<em>rate limiting</em>), serta header keamanan HTTP.</li>
                        <li>Data pribadi tidak dibagikan kepada pihak ketiga di luar keperluan pelayanan fasilitas kesehatan mitra dan ketentuan peraturan perundang-undangan.</li>
                    </ul>

                    <h2 class="h5 fw-bold text-dark mb-2">4. Masa Retensi Data</h2>
                    <p class="text-secondary small lh-lg mb-4">
                        Data pribadi disimpan selama akun dan kepesertaan JKN Anda aktif atau selama dibutuhkan untuk pemenuhan kewajiban audit, regulasi, dan penyelesaian layanan pengaduan. Data yang tidak lagi diperlukan akan dihapus atau dianonimkan secara aman.
                    </p>

                    <h2 class="h5 fw-bold text-dark mb-2">5. Hak Pemilik Data Pribadi</h2>
                    <p class="text-secondary small lh-lg mb-3">
                        Sesuai ketentuan Undang-Undang Perlindungan Data Pribadi (UU PDP), Anda berhak untuk:
                    </p>
                    <ul class="text-secondary small lh-lg mb-4">
                        <li>Mengakses dan memeriksa kelengkapan data kepesertaan melalui menu <strong>Profil</strong> dan <strong>Riwayat Kepesertaan</strong>.</li>
                        <li>Mengajukan pembaruan atau perbaikan data melalui menu <strong>Ubah Data Peserta</strong>.</li>
                        <li>Menyampaikan pertanyaan, permintaan penonaktifan akun, atau laporan dugaan pelanggaran data melalui kanal resmi <a href="<?= base_url('pengaduan') ?>" class="fw-semibold text-primary">Pengaduan Peserta</a> atau Care Center 165.</li>
                    </ul>

                    <div class="p-3 rounded-3 bg-light border d-flex flex-wrap align-items-center justify-content-between gap-3">
                        <div class="small text-secondary">
                            Memiliki pertanyaan terkait perlindungan data pribadi Anda?
                        </div>
                        <a href="<?= base_url('pengaduan') ?>" class="btn btn-primary btn-sm rounded-pill px-4 fw-semibold">
                            Hubungi Layanan Pengaduan
                        </a>
                    </div>
                </article>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>