<?php
$anggota         = $anggota ?? [];
$anggota         = is_array($anggota) ? $anggota : [];
$pendaftarUtama  = $pendaftar_utama ?? [];
$pendaftarUtama  = is_array($pendaftarUtama) ? $pendaftarUtama : [];
$kartuPayload    = $kartu_payload ?? [];
$kartuPayload    = is_array($kartuPayload) ? $kartuPayload : [];
$alamatAktif     = $alamat_aktif ?? null;
$faskesAktif     = $faskes_aktif ?? [];
$isAktif         = !empty($is_aktif);
$isMenunggak     = !empty($is_menunggak);
$jumlahTunggakan = (int) ($jumlah_tunggakan ?? 0);
$totalTunggakan  = (int) ($total_tunggakan ?? 0);
?>
<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<section class="text-white" style="background: linear-gradient(135deg, #0252ad, #1a4f85); padding-top: 115px; padding-bottom: 45px;">
    <div class="container">
        <span class="badge bg-white text-primary rounded-pill px-3 py-2 mb-2 fw-semibold">KARTU KIS DIGITAL ANGGOTA KELUARGA</span>
        <h2 class="fw-bold mb-1"><?= esc(ucwords((string) ($anggota['nama_anggota'] ?? 'Anggota Keluarga'))) ?></h2>
        <p class="mb-0 small opacity-75">
            Hubungan: <?= esc(ucwords((string) ($anggota['hubungan_keluarga'] ?? '-'))) ?> &bull;
            No. KK: <?= esc((string) ($pendaftarUtama['no_kk'] ?? '-')) ?> &bull;
            Kelas <?= esc(strtoupper((string) ($pendaftarUtama['kelas_rawat'] ?? '-'))) ?>
        </p>
    </div>
</section>

<section class="py-5 bg-light" style="min-height: 70vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
                    <div class="text-center mb-4">
                        <?php if ($isMenunggak): ?>
                            <span class="badge bg-danger rounded-pill px-3 py-2 mb-2">NONAKTIF SEMENTARA (KK MENUNGGAK)</span>
                        <?php elseif ($isAktif): ?>
                            <span class="badge bg-success rounded-pill px-3 py-2 mb-2">KEPESERTAAN JKN-KIS AKTIF</span>
                        <?php else: ?>
                            <span class="badge bg-warning text-dark rounded-pill px-3 py-2 mb-2">MENUNGGU AKTIVASI KK UTAMA</span>
                        <?php endif; ?>
                        <h4 class="fw-bold text-dark mb-1">Kartu Indonesia Sehat (KIS) Digital 3D</h4>
                        <p class="text-muted small mb-0">
                            NIK: <code><?= esc((string) ($anggota['nik_anggota'] ?? '-')) ?></code> &bull;
                            No. Kartu: <strong><?= esc((string) ($kartuPayload['no_kartu_bpjs'] ?? '-')) ?></strong>
                        </p>
                    </div>

                    <?= view('components/kartu_bpjs', [
                        'pendaftar'        => $kartuPayload,
                        'alamat_aktif'     => $alamatAktif,
                        'faskes_aktif'     => $faskesAktif,
                        'is_menunggak'     => $isMenunggak,
                        'jumlah_tunggakan' => $jumlahTunggakan,
                        'total_tunggakan'  => $totalTunggakan,
                    ]) ?>

                    <div class="text-center mt-4 pt-3 border-top">
                        <a href="<?= base_url('dashboard/keluarga') ?>" class="btn btn-outline-primary rounded-pill px-4 btn-sm fw-semibold">
                            &larr; Kembali ke Daftar Anggota Keluarga (1 KK)
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>