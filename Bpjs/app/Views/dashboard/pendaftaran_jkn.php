<?php
$nama_lengkap        = isset($nama_lengkap) ? (string) $nama_lengkap : (string) (session()->get('nama_lengkap') ?? '');
$email               = isset($email) ? (string) $email : (string) (session()->get('email') ?? '');
$nik                 = isset($nik) ? (string) $nik : (string) (session()->get('nik') ?? '');
$pendaftar           = isset($pendaftar) && is_array($pendaftar) ? $pendaftar : null;
$verifikasi          = isset($verifikasi) && is_array($verifikasi) ? $verifikasi : null;
$pembayaran          = isset($pembayaran) && is_array($pembayaran) ? $pembayaran : null;
$is_aktif            = !empty($is_aktif);
$is_menunggak        = !empty($is_menunggak);
$is_masa_tunggu      = !empty($is_masa_tunggu);
$tgl_bisa_bayar      = (string) ($tgl_bisa_bayar ?? '');
$sisa_hari_tunggu    = (int) ($sisa_hari_tunggu ?? 0);
$jumlah_tunggakan    = (int) ($jumlah_tunggakan ?? 0);
$total_tunggakan     = (int) ($total_tunggakan ?? 0);
$lunas_sampai_label  = (string) ($lunas_sampai_label ?? '');
$cetak_kartu         = isset($cetak_kartu) && is_array($cetak_kartu) ? $cetak_kartu : null;
$faskes_aktif        = isset($faskes_aktif) && is_array($faskes_aktif) ? $faskes_aktif : [];
$alamat_aktif        = isset($alamat_aktif) && is_array($alamat_aktif) ? $alamat_aktif : null;
$kelas_list          = isset($kelas_list) && is_array($kelas_list) ? $kelas_list : [];
$kelurahan_list      = isset($kelurahan_list) && is_array($kelurahan_list) ? $kelurahan_list : [];
$faskes_tk1          = isset($faskes_tk1) && is_array($faskes_tk1) ? $faskes_tk1 : [];
$faskes_gigi         = isset($faskes_gigi) && is_array($faskes_gigi) ? $faskes_gigi : [];
$cabang_list         = isset($cabang_list) && is_array($cabang_list) ? $cabang_list : [];
$midtrans_ready      = !empty($midtrans_ready);
$midtrans_client_key = (string) ($midtrans_client_key ?? '');
$midtrans_snap_js    = (string) ($midtrans_snap_js ?? '');

$statusVerif = (string) ($verifikasi['status_verifikasi'] ?? '');
$statusBayar = (string) ($pembayaran['status_pembayaran'] ?? '');
$ketVerif    = trim((string) ($verifikasi['keterangan_verifikasi'] ?? ''));
$jtBayar     = (string) ($pembayaran['jatuh_tempo'] ?? '');
$tglVerifStr = (string) ($verifikasi['tgl_verifikasi'] ?? '');

$step = 1;
if ($pendaftar) {
    $step = 2;
    if ($statusVerif === 'diterima') {
        $step = 3;
        if ($is_aktif || $is_menunggak || $statusBayar === 'lunas') {
            $step = 4;
        }
    }
}

$formatWilayahName = static function (string $raw): string {
    $formatted = ucwords(strtolower(trim($raw)));
    $formatted = preg_replace('/\bDki\b/', 'DKI', $formatted) ?? $formatted;
    $formatted = preg_replace('/\bDi\b/', 'DI', $formatted) ?? $formatted;
    return $formatted;
};

$wilayahRowsJson = array_map(static fn (array $row): array => [
    'prov_id'   => (string) ($row['kode_provinsi'] ?? ($row['nama_provinsi'] ?? '')),
    'prov_nama' => $formatWilayahName((string) ($row['nama_provinsi'] ?? '')),
    'kab_id'    => (string) ($row['kode_kab_kota'] ?? ($row['nama_kab_kota'] ?? '')),
    'kab_nama'  => $formatWilayahName((string) ($row['nama_kab_kota'] ?? '')),
    'kec_id'    => (string) ($row['kode_kecamatan'] ?? ($row['nama_kecamatan'] ?? '')),
    'kec_nama'  => $formatWilayahName((string) ($row['nama_kecamatan'] ?? '')),
    'kel_id'    => (string) ($row['kode_kelurahan'] ?? ''),
    'kel_nama'  => $formatWilayahName((string) ($row['nama_kelurahan'] ?? '')),
    'kode_pos'  => (string) ($row['kode_pos'] ?? ''),
], $kelurahan_list);

$cabangRowsJson = array_map(static fn (array $cb): array => [
    'kode'    => (string) ($cb['kode_cabang'] ?? ''),
    'nama'    => (string) ($cb['nama_cabang'] ?? ''),
    'kanwil'  => (string) ($cb['kanwil'] ?? ''),
    'cakupan' => (string) ($cb['provinsi_cakupan'] ?? ''),
], $cabang_list);

$faskesTk1Json = [];
foreach ($faskes_tk1 as $f) {
    $jLow = strtolower(trim((string) ($f['jenis_faskes'] ?? '')));
    if (str_contains($jLow, 'rumah sakit') || $jLow === 'dokter gigi') {
        continue;
    }
    $faskesTk1Json[] = [
        'kode'   => (string) ($f['kode_faskes'] ?? ''),
        'nama'   => $formatWilayahName((string) ($f['nama_faskes'] ?? '')),
        'jenis'  => $jLow,
        'alamat' => (string) ($f['alamat'] ?? ''),
    ];
}

$faskesGigiJson = array_map(static fn (array $fg): array => [
    'kode'   => (string) ($fg['kode_faskes'] ?? ''),
    'nama'   => $formatWilayahName((string) ($fg['nama_faskes'] ?? '')),
    'jenis'  => 'dokter gigi',
    'alamat' => (string) ($fg['alamat'] ?? ''),
], $faskes_gigi);
?>
<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<!-- Header Banner -->
<section class="text-white" style="background: linear-gradient(135deg, #0252ad, #1a4f85); padding-top: 110px; padding-bottom: 45px;">
    <div class="container">
        <span class="badge bg-white text-primary rounded-pill px-3 py-2 mb-2 fw-semibold">BPJS KESEHATAN &middot; JKN-KIS</span>
        <h2 class="fw-bold mb-1">Pendaftaran, Iuran &amp; Aktivasi Kepesertaan JKN</h2>
        <p class="mb-0 small opacity-75">Alur resmi: Pengajuan Berkas &rarr; Verifikasi KYC &rarr; Masa Tunggu 14 Hari &amp; Pembayaran Real-Time &rarr; Kartu KIS Aktif Otomatis.</p>
    </div>
</section>

<section class="py-5 bg-light" style="min-height: 75vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">

                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
                        <?= esc((string) session()->getFlashdata('success')) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
                        <?= esc((string) session()->getFlashdata('error')) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div id="pendaftaranPayAlert" class="d-none mb-4"></div>

                <!-- PROGRESS STEPPER 4 TAHAP -->
                <div class="card border-0 shadow-sm rounded-4 p-3 p-md-4 bg-white mb-4">
                    <div class="row text-center g-2 small">
                        <?php
                        $steps = [
                            1 => ['label' => '1. Pengajuan Data', 'icon' => 'bi-file-earmark-text'],
                            2 => ['label' => '2. Verifikasi Petugas', 'icon' => 'bi-person-check'],
                            3 => ['label' => '3. Iuran Pertama (H+14)', 'icon' => 'bi-wallet2'],
                            4 => ['label' => '4. Aktif & Kartu KIS', 'icon' => 'bi-credit-card-2-front'],
                        ];
                        foreach ($steps as $num => $st):
                            $done   = $step > $num || ($num === 4 && ($is_aktif || $is_menunggak));
                            $active = $step === $num && !$done;
                            $cls    = ($num === 4 && $is_menunggak)
                                ? 'bg-danger text-white'
                                : ($done ? 'bg-success text-white' : ($active ? 'bg-primary text-white' : 'bg-light text-muted border'));
                        ?>
                            <div class="col-6 col-md-3">
                                <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-2 <?= $cls ?>" style="width: 40px; height: 40px;">
                                    <i class="bi <?= ($num === 4 && $is_menunggak) ? 'bi-exclamation-lg' : ($done ? 'bi-check-lg' : $st['icon']) ?> fs-6"></i>
                                </div>
                                <div class="<?= ($done || $active) ? 'fw-bold text-dark' : 'text-muted' ?>" style="font-size: 0.78rem;">
                                    <?= $st['label'] ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <?php if ($pendaftar): ?>

                    <?php if ($is_aktif || $is_menunggak): ?>
                        <!-- TAHAP 4: KARTU KIS DIGITAL 3D (AKTIF / NONAKTIF MENUNGGAK) -->
                        <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white mb-4">
                            <div class="text-center mb-4">
                                <?php if ($is_menunggak): ?>
                                    <span class="badge bg-danger rounded-pill px-3 py-2 mb-2">
                                        <i class="bi bi-exclamation-octagon-fill me-1"></i> NONAKTIF SEMENTARA (MENUNGGAK <?= max(1, $jumlah_tunggakan) ?> BULAN)
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-success rounded-pill px-3 py-2 mb-2">
                                        <i class="bi bi-patch-check-fill me-1"></i> KEPESERTAAN JKN-KIS AKTIF
                                    </span>
                                <?php endif; ?>
                                <h4 class="fw-bold text-dark mb-1">Kartu Indonesia Sehat (KIS) Digital</h4>
                                <p class="text-muted small mb-0">
                                    Kelas <?= esc(strtoupper((string) ($pendaftar['kelas_rawat'] ?? '-'))) ?>
                                    &bull; Iuran: Rp <?= number_format((int) ($pendaftar['iuran_perbulan'] ?? 0), 0, ',', '.') ?>/bulan
                                    <?php if ($lunas_sampai_label !== '' && $is_aktif): ?>
                                        &bull; Lunas s.d. <strong><?= esc($lunas_sampai_label) ?></strong>
                                    <?php endif; ?>
                                </p>
                            </div>

                            <?= view('components/kartu_bpjs', [
                                'pendaftar'        => $pendaftar,
                                'alamat_aktif'     => $alamat_aktif,
                                'faskes_aktif'     => $faskes_aktif,
                                'is_menunggak'     => $is_menunggak,
                                'jumlah_tunggakan' => $jumlah_tunggakan,
                                'total_tunggakan'  => $total_tunggakan,
                            ]) ?>
                        </div>

                    <?php elseif ($statusVerif === 'ditolak'): ?>
                        <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white mb-4 text-center">
                            <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-inline-flex align-items-center justify-content-center mx-auto mb-3" style="width: 72px; height: 72px;">
                                <i class="bi bi-x-circle-fill fs-1"></i>
                            </div>
                            <h4 class="fw-bold text-dark mb-2">Pengajuan Pendaftaran Ditolak</h4>
                            <p class="text-muted small mb-3">
                                Petugas verifikator menemukan ketidaksesuaian pada berkas pengajuan Anda. Kartu KIS belum dapat diterbitkan.
                            </p>
                            <div class="alert alert-danger rounded-3 small text-start mx-auto mb-4" style="max-width: 560px;">
                                <strong>Catatan Petugas (<?= esc(ucwords((string) ($verifikasi['nama_petugas'] ?? 'Verifikator'))) ?>):</strong><br>
                                <?= esc($ketVerif !== '' ? $ketVerif : 'Silakan periksa kembali kelengkapan NIK, No. KK, dan data diri Anda.') ?>
                            </div>
                            <form action="<?= base_url('dashboard/ajukan-ulang') ?>" method="POST" onsubmit="return confirm('Reset pengajuan sebelumnya agar Anda bisa mengisi ulang data yang benar?')">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold">
                                    <i class="bi bi-arrow-repeat me-1"></i> Perbaiki &amp; Ajukan Ulang Pendaftaran
                                </button>
                            </form>
                        </div>

                    <?php elseif ($statusVerif === 'diterima'): ?>
                        <!-- TAHAP 3: VERIFIKASI DITERIMA -> MASA TUNGGU H+14 / BAYAR MIDTRANS -->
                        <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white mb-4">
                            <div class="text-center mb-4">
                                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2 mb-2 fw-semibold">
                                    <i class="bi bi-check-circle-fill me-1"></i> Berkas Diverifikasi &amp; Disetujui
                                </span>
                                <h4 class="fw-bold text-dark mb-1">Pembayaran Iuran Bulan Pertama JKN</h4>
                                <p class="text-muted small mb-0">
                                    Kepesertaan JKN-KIS Anda akan langsung <strong>AKTIF OTOMATIS</strong> detik itu juga begitu pembayaran via QRIS / Virtual Account Bank berhasil diverifikasi oleh Payment Gateway.
                                </p>
                            </div>

                            <div class="p-4 rounded-4 border bg-light mb-4">
                                <div class="row g-3 align-items-center">
                                    <div class="col-md-7">
                                        <div class="small text-muted fw-semibold">Nomor Virtual Account (VA) Iuran JKN</div>
                                        <div class="fs-4 fw-bold text-primary" style="letter-spacing: 1px;">
                                            <?= esc((string) ($pembayaran['kode_iuran'] ?? 'MENUNGGU-KODE')) ?>
                                        </div>
                                        <div class="small text-muted mt-1">
                                            Kelas Perawatan: <strong>Kelas <?= esc(strtoupper((string) ($pendaftar['kelas_rawat'] ?? '-'))) ?></strong>
                                            <?php if ($jtBayar !== ''): ?>
                                                &bull; Batas bayar: <strong><?= date('d M Y', strtotime($jtBayar)) ?></strong>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="col-md-5 text-md-end">
                                        <div class="small text-muted fw-semibold">Iuran Bulan Pertama</div>
                                        <div class="fs-3 fw-bold text-success">
                                            Rp <?= number_format((int) ($pembayaran['nominal_iuran'] ?? ($pendaftar['iuran_perbulan'] ?? 35000)), 0, ',', '.') ?>
                                        </div>
                                        <span class="badge <?= $is_masa_tunggu ? 'bg-info text-dark' : 'bg-warning text-dark' ?> rounded-pill px-3">
                                            <?= $is_masa_tunggu ? 'Masa Tunggu H+14' : 'Siap Dibayar' ?>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <?php if ($is_masa_tunggu): ?>
                                <div class="alert alert-info border-0 rounded-4 p-4 mb-0 small">
                                    <h6 class="fw-bold mb-1"><i class="bi bi-hourglass-split me-1"></i> Masa Tunggu Resmi Peserta Baru (14 Hari)</h6>
                                    <p class="mb-0">
                                        Sesuai ketentuan resmi BPJS Kesehatan, iuran pertama baru dapat dibayarkan mulai
                                        <strong><?= $tgl_bisa_bayar !== '' ? date('d M Y', strtotime($tgl_bisa_bayar)) : '-' ?></strong>
                                        (tersisa <strong><?= max(1, $sisa_hari_tunggu) ?> hari</strong> lagi) hingga paling lambat hari ke-30 setelah verifikasi.
                                    </p>
                                </div>
                            <?php elseif (!$midtrans_ready): ?>
                                <div class="alert alert-warning border-0 rounded-4 small mb-0">
                                    <strong>Payment Gateway Belum Dikonfigurasi:</strong> Tambahkan <code>MIDTRANS_CLIENT_KEY</code> dan <code>MIDTRANS_SERVER_KEY</code> pada file <code>Bpjs\.env</code> untuk mengaktifkan pembayaran otomatis.
                                </div>
                            <?php else: ?>
                                <div class="d-grid gap-2">
                                    <button type="button" id="btnPayFirstBill" class="btn btn-success py-3 fw-bold rounded-pill shadow-sm">
                                        <i class="bi bi-shield-check me-2"></i> Bayar Iuran Pertama via QRIS / VA Bank (Midtrans)
                                    </button>
                                    <a href="<?= base_url('dashboard/iuran') ?>" class="btn btn-outline-primary btn-sm rounded-pill py-2 fw-semibold">
                                        Ingin bayar beberapa bulan di muka? Buka Halaman Iuran &rarr;
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>

                    <?php else: ?>
                        <!-- TAHAP 2: MENUNGGU VERIFIKASI PETUGAS -->
                        <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white mb-4 text-center">
                            <div class="bg-warning bg-opacity-10 text-warning rounded-circle d-inline-flex align-items-center justify-content-center mx-auto mb-3" style="width: 72px; height: 72px;">
                                <i class="bi bi-clock-history fs-1"></i>
                            </div>
                            <span class="badge bg-warning text-dark rounded-pill px-3 py-2 mb-2 fw-semibold">
                                MENUNGGU VERIFIKASI PETUGAS
                            </span>
                            <h4 class="fw-bold text-dark mb-2">Pengajuan Pendaftaran JKN Sedang Diproses</h4>
                            <p class="text-muted small mx-auto mb-4" style="max-width: 560px;">
                                Terima kasih, <strong><?= esc(ucwords((string) ($pendaftar['nama_pendaftar'] ?? ''))) ?></strong>. Data kepesertaan Anda telah masuk ke antrean <strong>Petugas Administrasi</strong> untuk diperiksa. Setelah disetujui, tagihan iuran pertama (H+14) akan diterbitkan dan <strong>Kartu KIS Digital akan aktif otomatis setelah pelunasan melalui Payment Gateway</strong>.
                            </p>

                            <div class="row g-2 text-start mx-auto small" style="max-width: 600px;">
                                <div class="col-sm-6">
                                    <div class="p-3 rounded-3 bg-light border">
                                        <div class="text-muted">NIK / No. KK</div>
                                        <div class="fw-bold text-dark"><?= esc((string) ($pendaftar['nik_pendaftar'] ?? '-')) ?></div>
                                        <div class="text-muted" style="font-size: 0.78rem;">KK: <?= esc((string) ($pendaftar['no_kk'] ?? '-')) ?></div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="p-3 rounded-3 bg-light border">
                                        <div class="text-muted">Segmen &amp; Kelas Perawatan</div>
                                        <div class="fw-bold text-dark"><?= esc(match (strtolower(trim((string) ($pendaftar['jenis_pekerja'] ?? '')))) { 'pemberi kerja' => 'PPU (Pekerja Penerima Upah)', 'investor' => 'BP (Bukan Pekerja / Pensiunan)', default => 'PBPU (Pekerja Mandiri)' }) ?></div>
                                        <div class="text-primary fw-semibold" style="font-size: 0.78rem;">
                                            Kelas <?= esc(strtoupper((string) ($pendaftar['kelas_rawat'] ?? '-'))) ?> — Rp <?= number_format((int) ($pendaftar['iuran_perbulan'] ?? 0), 0, ',', '.') ?>/bln
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- RINGKASAN STATUS VERIFIKASI, IURAN, KARTU FISIK, FKTP & ALAMAT -->
                    <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                <div class="p-3 rounded-4 border bg-light h-100">
                                    <div class="small text-muted fw-semibold mb-1">1. Verifikasi Petugas</div>
                                    <?php if (!$verifikasi): ?>
                                        <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">Menunggu Verifikasi</span>
                                    <?php elseif ($statusVerif === 'diterima'): ?>
                                        <span class="badge bg-success px-3 py-2 rounded-pill">Diterima</span>
                                        <p class="small text-muted mt-2 mb-0">
                                            Oleh <?= esc(ucwords((string) ($verifikasi['nama_petugas'] ?? 'Verifikator'))) ?>
                                            <?= $tglVerifStr !== '' ? ('(' . date('d M Y', strtotime($tglVerifStr)) . ')') : '' ?>
                                        </p>
                                    <?php else: ?>
                                        <span class="badge bg-danger px-3 py-2 rounded-pill">Ditolak</span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="p-3 rounded-4 border bg-light h-100">
                                    <div class="small text-muted fw-semibold mb-1">2. Iuran &amp; Aktivasi JKN</div>
                                    <?php if (!$pembayaran): ?>
                                        <span class="badge bg-secondary px-3 py-2 rounded-pill">Menunggu Verifikasi</span>
                                    <?php elseif ($is_menunggak): ?>
                                        <span class="badge bg-danger px-3 py-2 rounded-pill">Nonaktif (Menunggak)</span>
                                        <p class="small text-danger mt-2 mb-0">
                                            Rp <?= number_format($total_tunggakan, 0, ',', '.') ?> (<?= max(1, $jumlah_tunggakan) ?> bln)
                                        </p>
                                    <?php elseif ($is_masa_tunggu): ?>
                                        <span class="badge bg-info text-dark px-3 py-2 rounded-pill">Masa Tunggu H+14</span>
                                        <p class="small text-muted mt-2 mb-0">
                                            Bayar mulai <?= $tgl_bisa_bayar !== '' ? date('d M Y', strtotime($tgl_bisa_bayar)) : '-' ?>
                                        </p>
                                    <?php elseif ($is_aktif): ?>
                                        <span class="badge bg-success px-3 py-2 rounded-pill">Lunas (Aktif)</span>
                                        <p class="small text-muted mt-2 mb-0">
                                            <?= $lunas_sampai_label !== '' ? ('Lunas s.d. ' . esc($lunas_sampai_label)) : ('VA: ' . esc((string) ($pembayaran['kode_iuran'] ?? '-'))) ?>
                                        </p>
                                    <?php else: ?>
                                        <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">Menunggu Pembayaran</span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="p-3 rounded-4 border bg-light h-100">
                                    <div class="small text-muted fw-semibold mb-1">3. Kartu KIS Fisik</div>
                                    <?php if (!$cetak_kartu): ?>
                                        <span class="badge bg-secondary px-3 py-2 rounded-pill">Belum Dicetak</span>
                                        <p class="small text-muted mt-2 mb-0">Diproses setelah kepesertaan aktif.</p>
                                    <?php else: ?>
                                        <span class="badge bg-primary px-3 py-2 rounded-pill"><?= esc(ucwords((string) ($cetak_kartu['status_cetak'] ?? '-'))) ?></span>
                                        <p class="small text-muted mt-2 mb-0">
                                            Oleh <?= esc(ucwords((string) ($cetak_kartu['nama_petugas'] ?? 'Petugas Cetak'))) ?>
                                        </p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <?php if (!empty($faskes_aktif)): ?>
                            <h6 class="fw-bold text-dark mb-2">Fasilitas Kesehatan Tingkat Pertama (FKTP) Terdaftar</h6>
                            <div class="row g-2 mb-3">
                                <?php foreach ($faskes_aktif as $fa): ?>
                                    <div class="col-md-6">
                                        <div class="p-3 border rounded-3 small">
                                            <span class="badge bg-primary bg-opacity-10 text-primary mb-1"><?= esc(ucwords((string) ($fa['jenis_faskes'] ?? '-'))) ?></span>
                                            <div class="fw-bold text-dark"><?= esc(ucwords((string) ($fa['nama_faskes'] ?? '-'))) ?></div>
                                            <div class="text-muted"><?= esc((string) ($fa['alamat'] ?? '-')) ?></div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($pendaftar['nama_cabang'])): ?>
                            <div class="small text-muted pb-2">
                                <strong>Kantor Cabang BPJS Kesehatan Pengelola:</strong>
                                <span class="text-primary fw-semibold"><?= esc((string) $pendaftar['nama_cabang']) ?></span>
                                (<?= esc((string) ($pendaftar['kanwil'] ?? 'Nasional')) ?>)
                            </div>
                        <?php endif; ?>

                        <?php if ($alamat_aktif): ?>
                            <div class="small text-muted pt-3 border-top">
                                <strong>Alamat Domisili:</strong>
                                <?= esc(ucwords((string) ($alamat_aktif['alamat_jalan'] ?? ''))) ?>, RT/RW <?= esc((string) ($alamat_aktif['rt_rw'] ?? '-')) ?>,
                                Kel. <?= esc($formatWilayahName((string) ($alamat_aktif['nama_kelurahan'] ?? ''))) ?>,
                                Kec. <?= esc($formatWilayahName((string) ($alamat_aktif['nama_kecamatan'] ?? ''))) ?>,
                                <?= esc($formatWilayahName((string) ($alamat_aktif['nama_kab_kota'] ?? ''))) ?>,
                                <?= esc($formatWilayahName((string) ($alamat_aktif['nama_provinsi'] ?? ''))) ?> (<?= esc((string) ($alamat_aktif['kode_pos'] ?? '')) ?>)
                            </div>
                        <?php endif; ?>

                        <div class="mt-4 d-flex gap-2 flex-wrap">
                            <a href="<?= base_url('dashboard') ?>" class="btn btn-outline-primary rounded-pill px-4 btn-sm fw-semibold">
                                &larr; Kembali ke Dashboard
                            </a>
                            <?php if ($is_aktif || $is_menunggak): ?>
                                <a href="<?= base_url('dashboard/iuran') ?>" class="btn <?= $is_menunggak ? 'btn-danger' : 'btn-primary' ?> rounded-pill px-4 btn-sm fw-semibold">
                                    <?= $is_menunggak ? 'Lunasi Tunggakan Iuran' : 'Bayar Iuran Di Muka / Riwayat' ?> &rarr;
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>

                <?php else: ?>
                    <!-- TAHAP 1: FORMULIR PENDAFTARAN PESERTA JKN BARU -->
                    <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
                        <div class="text-center mb-4">
                            <div class="text-primary bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="bi bi-file-earmark-medical fs-3"></i>
                            </div>
                            <h3 class="fw-bold text-dark">Formulir Pendaftaran Peserta JKN-KIS</h3>
                            <p class="text-muted small">Setelah mengirim formulir, berkas Anda akan diverifikasi petugas terlebih dahulu. Iuran pertama dapat dibayarkan pada H+14 s.d. H+30 melalui QRIS / Virtual Account.</p>
                        </div>

                        <form action="<?= base_url('dashboard/proses-pendaftaran') ?>" method="POST">
                            <?= csrf_field() ?>

                            <h6 class="fw-bold text-primary border-bottom pb-2 mb-3">1. Data Identitas Pendaftar</h6>
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold small text-dark">Nama Lengkap</label>
                                    <input type="text" class="form-control bg-light" value="<?= esc($nama_lengkap) ?>" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold small text-dark">Email Terdaftar</label>
                                    <input type="email" class="form-control bg-light" value="<?= esc($email) ?>" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold small text-dark">NIK (16 Digit)</label>
                                    <input type="text" class="form-control bg-light" value="<?= esc($nik) ?>" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold small text-dark">Nomor Kartu Keluarga (No. KK - 16 Digit)</label>
                                    <input type="text" name="no_kk" maxlength="16" minlength="16" class="form-control" value="<?= esc(old('no_kk') ?? '') ?>" placeholder="Masukkan 16 digit No. KK" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small text-dark">Jenis Kelamin</label>
                                    <select name="jenis_kelamin" class="form-select" required>
                                        <option value="" disabled <?= old('jenis_kelamin') ? '' : 'selected' ?>>-- Pilih --</option>
                                        <option value="l" <?= old('jenis_kelamin') === 'l' ? 'selected' : '' ?>>Laki-laki</option>
                                        <option value="p" <?= old('jenis_kelamin') === 'p' ? 'selected' : '' ?>>Perempuan</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small text-dark">Agama</label>
                                    <select name="agama" class="form-select" required>
                                        <option value="" disabled <?= old('agama') ? '' : 'selected' ?>>-- Pilih --</option>
                                        <?php foreach (['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] as $ag): ?>
                                            <option value="<?= $ag ?>" <?= old('agama') === $ag ? 'selected' : '' ?>><?= $ag ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small text-dark">Golongan Darah</label>
                                    <select name="golongan_darah" class="form-select" required>
                                        <option value="" disabled <?= old('golongan_darah') ? '' : 'selected' ?>>-- Pilih --</option>
                                        <option value="a" <?= old('golongan_darah') === 'a' ? 'selected' : '' ?>>A</option>
                                        <option value="b" <?= old('golongan_darah') === 'b' ? 'selected' : '' ?>>B</option>
                                        <option value="ab" <?= old('golongan_darah') === 'ab' ? 'selected' : '' ?>>AB</option>
                                        <option value="o" <?= old('golongan_darah') === 'o' ? 'selected' : '' ?>>O</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small text-dark">Tempat Lahir</label>
                                    <input type="text" name="tempat_lahir" class="form-control" value="<?= esc(old('tempat_lahir') ?? '') ?>" placeholder="Contoh: Jayapura" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small text-dark">Tanggal Lahir</label>
                                    <input type="date" name="tgl_lahir_pendaftar" class="form-control" value="<?= esc(old('tgl_lahir_pendaftar') ?? '') ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small text-dark">Status Pernikahan</label>
                                    <select name="status_pernikahan" class="form-select" required>
                                        <option value="" disabled <?= old('status_pernikahan') ? '' : 'selected' ?>>-- Pilih --</option>
                                        <option value="belum kawin" <?= old('status_pernikahan') === 'belum kawin' ? 'selected' : '' ?>>Belum Kawin</option>
                                        <option value="kawin" <?= old('status_pernikahan') === 'kawin' ? 'selected' : '' ?>>Kawin</option>
                                        <option value="janda" <?= old('status_pernikahan') === 'janda' ? 'selected' : '' ?>>Janda</option>
                                        <option value="duda" <?= old('status_pernikahan') === 'duda' ? 'selected' : '' ?>>Duda</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold small text-dark">Nomor HP Aktif</label>
                                    <input type="text" name="no_hp" class="form-control" value="<?= esc(old('no_hp') ?? '') ?>" placeholder="Contoh: 081234567890" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold small text-dark">Segmen Kepesertaan (BPJS Kesehatan)</label>
                                    <select name="jenis_pekerja" class="form-select" required>
                                        <option value="pekerja mandiri" <?= old('jenis_pekerja') === 'pekerja mandiri' ? 'selected' : '' ?>>PBPU / Pekerja Mandiri (Informal)</option>
                                        <option value="pemberi kerja" <?= old('jenis_pekerja') === 'pemberi kerja' ? 'selected' : '' ?>>PPU / Pekerja Penerima Upah &amp; Pemberi Kerja</option>
                                        <option value="investor" <?= old('jenis_pekerja') === 'investor' ? 'selected' : '' ?>>BP / Bukan Pekerja (Pensiunan / Mandiri Non-Upah)</option>
                                    </select>
                                </div>
                            </div>

                            <!-- 2. ALAMAT TEMPAT TINGGAL BERJENJANG -->
                            <h6 class="fw-bold text-primary border-bottom pb-2 mb-3">2. Alamat Tempat Tinggal (Sesuai Domisili / KTP)</h6>
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label for="selProvinsi" class="form-label fw-semibold small text-dark">Provinsi (Wajib)</label>
                                    <select id="selProvinsi" class="form-select" required>
                                        <option value="" selected disabled>-- Pilih Provinsi --</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="selKabKota" class="form-label fw-semibold small text-dark">Kabupaten / Kota (Wajib)</label>
                                    <select id="selKabKota" class="form-select" disabled required>
                                        <option value="" selected disabled>-- Pilih Provinsi Terlebih Dahulu --</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="selKecamatan" class="form-label fw-semibold small text-dark">Kecamatan / Distrik (Wajib)</label>
                                    <select id="selKecamatan" class="form-select" disabled required>
                                        <option value="" selected disabled>-- Pilih Kabupaten / Kota Terlebih Dahulu --</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="selKelurahan" class="form-label fw-semibold small text-dark">Kelurahan / Desa &amp; Kode Pos (Wajib)</label>
                                    <select id="selKelurahan" name="kode_kelurahan" class="form-select" disabled required>
                                        <option value="" selected disabled>-- Pilih Kecamatan Terlebih Dahulu --</option>
                                    </select>
                                </div>
                                <div class="col-md-8">
                                    <label for="inAlamatJalan" class="form-label fw-semibold small text-dark">Alamat Lengkap Rumah (Nama Jalan, Blok, No. Rumah)</label>
                                    <input id="inAlamatJalan" type="text" name="alamat_jalan" class="form-control" value="<?= esc(old('alamat_jalan') ?? '') ?>" placeholder="Contoh: Jl. Sam Ratulangi No. 10, Blok B" required>
                                </div>
                                <div class="col-md-4">
                                    <label for="inRtRw" class="form-label fw-semibold small text-dark">RT / RW</label>
                                    <input id="inRtRw" type="text" name="rt_rw" class="form-control" value="<?= esc(old('rt_rw') ?? '') ?>" placeholder="Contoh: 002/005" required>
                                </div>
                            </div>

                            <h6 class="fw-bold text-primary border-bottom pb-2 mb-3">3. Kantor Cabang Pengelola, Kelas Perawatan &amp; Faskes Tingkat Pertama (FKTP)</h6>
                            <div class="alert alert-light border rounded-3 small text-secondary mb-3">
                                <strong>Info Skema Iuran JKN-KIS:</strong> Setelah berkas diverifikasi, tagihan pertama terbit dengan masa tunggu resmi 14 hari (H+14 s.d. H+30). Untuk bulan-bulan berikutnya, batas pembayaran adalah tanggal 10 tiap bulan.
                            </div>
                            <div class="row g-3 align-items-end mb-4">
                                <?php if (!empty($cabang_list)): ?>
                                    <div class="col-12">
                                        <label for="selCabang" class="form-label fw-semibold small text-dark">Kantor Cabang BPJS Kesehatan Pengelola (Sesuai Wilayah Domisili)</label>
                                        <select id="selCabang" name="kode_cabang" class="form-select" disabled required>
                                            <option value="" selected disabled>-- Pilih Provinsi Terlebih Dahulu --</option>
                                        </select>
                                        <div id="cabangSyncHint" class="form-text text-primary fw-semibold" style="font-size: 0.78rem;"></div>
                                    </div>
                                <?php endif; ?>

                                <div class="col-md-4">
                                    <label for="selKelasRawat" class="form-label fw-semibold small text-dark">Kelas Perawatan (Wajib)</label>
                                    <select id="selKelasRawat" name="kelas_rawat" class="form-select" required>
                                        <option value="" selected disabled>-- Pilih Kelas Rawat --</option>
                                        <?php foreach ($kelas_list as $k): ?>
                                            <option value="<?= esc((string) $k['kelas_rawat']) ?>" <?= old('kelas_rawat') === $k['kelas_rawat'] ? 'selected' : '' ?>>
                                                Kelas <?= esc(strtoupper((string) $k['kelas_rawat'])) ?> — Rp <?= number_format((int) $k['iuran_perbulan'], 0, ',', '.') ?>/bln
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label for="selFaskesTk1" class="form-label fw-semibold small text-dark">FKTP Umum / Puskesmas (Wajib)</label>
                                    <select id="selFaskesTk1" name="kode_faskes_tk1" class="form-select" disabled required>
                                        <option value="" selected disabled>-- Pilih Provinsi Terlebih Dahulu --</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label for="selFaskesGigi" class="form-label fw-semibold small text-dark">Faskes Dokter Gigi (Opsional)</label>
                                    <select id="selFaskesGigi" name="kode_faskes_gigi" class="form-select" disabled>
                                        <option value="">-- Tidak Memilih --</option>
                                    </select>
                                </div>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="py-3 fw-bold text-white shadow-sm border-0 rounded-pill" style="background-color: #1a4f85;">
                                    Kirim Pengajuan Pendaftaran JKN (Menunggu Verifikasi Petugas)
                                </button>
                            </div>
                        </form>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</section>

<?php if (!$pendaftar): ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const wilayahData    = <?= json_encode($wilayahRowsJson) ?>;
    const cabangData     = <?= json_encode($cabangRowsJson) ?>;
    const faskesTk1Data  = <?= json_encode($faskesTk1Json) ?>;
    const faskesGigiData = <?= json_encode($faskesGigiJson) ?>;

    const oldKelId    = <?= json_encode((string) (old('kode_kelurahan') ?? '')) ?>;
    const oldCabKode  = <?= json_encode((string) (old('kode_cabang') ?? '')) ?>;
    const oldTk1Kode  = <?= json_encode((string) (old('kode_faskes_tk1') ?? '')) ?>;
    const oldGigiKode = <?= json_encode((string) (old('kode_faskes_gigi') ?? '')) ?>;

    const selProv   = document.getElementById('selProvinsi');
    const selKab    = document.getElementById('selKabKota');
    const selKec    = document.getElementById('selKecamatan');
    const selKel    = document.getElementById('selKelurahan');
    const selCabang = document.getElementById('selCabang');
    const selTk1    = document.getElementById('selFaskesTk1');
    const selGigi   = document.getElementById('selFaskesGigi');
    const hintEl    = document.getElementById('cabangSyncHint');

    if (!selProv || !selKab || !selKec || !selKel) return;

    function norm(str) {
        return String(str || '').toLowerCase().trim();
    }

    function stripCityPrefix(kabNama) {
        return norm(kabNama).replace(/^(kota|kabupaten|kab\.?)\s+/i, '').trim();
    }

    function canonicalProv(name) {
        const p = norm(name);
        if (p === 'jakarta' || p === 'dk jakarta' || p === 'daerah khusus jakarta' || p === 'dki jakarta') return 'dki jakarta';
        if (p === 'yogyakarta' || p === 'diy' || p === 'daerah istimewa yogyakarta' || p === 'di yogyakarta') return 'di yogyakarta';
        if (p === 'ntb' || p === 'nusa tenggara barat') return 'nusa tenggara barat';
        if (p === 'ntt' || p === 'nusa tenggara timur') return 'nusa tenggara timur';
        if (p === 'sumut' || p === 'sumatera utara') return 'sumatera utara';
        if (p === 'sumbar' || p === 'sumatera barat') return 'sumatera barat';
        if (p === 'sumsel' || p === 'sumatera selatan') return 'sumatera selatan';
        if (p === 'jabar' || p === 'jawa barat') return 'jawa barat';
        if (p === 'jateng' || p === 'jawa tengah') return 'jawa tengah';
        if (p === 'jatim' || p === 'jawa timur') return 'jawa timur';
        if (p === 'sulsel' || p === 'sulawesi selatan') return 'sulawesi selatan';
        if (p === 'sulut' || p === 'sulawesi utara') return 'sulawesi utara';
        if (p === 'kalbar' || p === 'kalimantan barat') return 'kalimantan barat';
        if (p === 'kalsel' || p === 'kalimantan selatan') return 'kalimantan selatan';
        if (p === 'kaltim' || p === 'kalimantan timur') return 'kalimantan timur';
        return p;
    }

    function uniqueBy(list, idKey, nameKey) {
        const seen = new Map();
        list.forEach(function (item) {
            const id = item[idKey];
            if (id && !seen.has(id)) seen.set(id, item[nameKey]);
        });
        return Array.from(seen.entries())
            .map(function (entry) { return { id: entry[0], nama: entry[1] }; })
            .sort(function (a, b) { return a.nama.localeCompare(b.nama, 'id'); });
    }

    function fillSelect(el, items, placeholder, selectedId) {
        el.innerHTML = '';
        const opt0 = document.createElement('option');
        opt0.value = '';
        opt0.textContent = placeholder;
        opt0.disabled = true;
        opt0.selected = !selectedId;
        el.appendChild(opt0);

        items.forEach(function (it) {
            const opt = document.createElement('option');
            opt.value = it.id;
            opt.textContent = it.label || it.nama;
            if (selectedId && String(it.id) === String(selectedId)) opt.selected = true;
            el.appendChild(opt);
        });
        el.disabled = items.length === 0;
    }

    function scoreCabangMatch(cb, provNama, kabNama) {
        const pCanon = canonicalProv(provNama);
        if (!pCanon) return 0;

        const kCore  = stripCityPrefix(kabNama);
        const cNama  = norm(cb.nama);
        const cParts = norm(cb.cakupan).split(/[,/&;]+/).map(function (s) { return canonicalProv(s); }).filter(Boolean);

        let matched = cParts.includes(pCanon);
        if (!matched && kCore !== '' && cNama.includes(kCore)) {
            matched = true;
        }
        if (!matched) return 0;

        let score = 100;
        if (kCore !== '' && cNama.includes(kCore)) {
            score += 50;
        }
        return score;
    }

    function scoreFaskesMatch(fk, provNama, kabNama) {
        const pCanon   = canonicalProv(provNama);
        const kCore    = stripCityPrefix(kabNama);
        const textAll  = norm(fk.nama + ' ' + fk.alamat);
        const segments = norm(fk.alamat).split(',').map(function (s) { return canonicalProv(s); }).filter(Boolean);

        let score = 0;
        if (pCanon !== '') {
            if (segments.includes(pCanon)) {
                score += 100;
            } else if (pCanon === 'papua') {
                const isOtherPapua = textAll.includes('papua barat') || textAll.includes('papua selatan') || textAll.includes('papua tengah') || textAll.includes('papua pegunungan');
                if (!isOtherPapua && (textAll.includes('jayapura') || textAll.includes('abepura') || textAll.includes('sentani') || textAll.includes('waena') || textAll.includes('hamadi') || textAll.includes('entrop'))) {
                    score += 80;
                }
            }
        }
        if (kCore !== '' && textAll.includes(kCore)) {
            score += 50;
        }
        return score;
    }

    function syncFaskesDropdown(el, list, provNama, kabNama, isOptional, preferKode) {
        if (!el) return;
        el.innerHTML = '';

        if (!provNama) {
            const opt0 = document.createElement('option');
            opt0.value = '';
            opt0.textContent = isOptional ? '-- Tidak Memilih --' : '-- Pilih Provinsi Terlebih Dahulu --';
            if (!isOptional) opt0.disabled = true;
            opt0.selected = true;
            el.appendChild(opt0);
            el.disabled = true;
            return;
        }

        const matched = list
            .map(function (fk) { return { fk: fk, score: scoreFaskesMatch(fk, provNama, kabNama) }; })
            .filter(function (x) { return x.score >= 50; })
            .sort(function (a, b) {
                if (b.score !== a.score) return b.score - a.score;
                return a.fk.nama.localeCompare(b.fk.nama, 'id');
            })
            .map(function (x) { return x.fk; });

        const opt0 = document.createElement('option');
        opt0.value = '';
        if (isOptional) {
            opt0.textContent = matched.length > 0 ? '-- Tidak Memilih --' : '-- Belum ada Dokter Gigi di ' + provNama + ' --';
        } else {
            opt0.textContent = matched.length > 0 ? '-- Pilih FKTP di ' + (kabNama || provNama) + ' --' : '-- Belum ada FKTP di ' + provNama + ' --';
            opt0.disabled = true;
        }
        el.appendChild(opt0);

        matched.forEach(function (fk) {
            const opt = document.createElement('option');
            opt.value = fk.kode;
            opt.textContent = fk.nama + ' (' + fk.kode.toUpperCase() + ')';
            el.appendChild(opt);
        });

        el.disabled = !isOptional && matched.length === 0;

        if (preferKode && matched.some(function (fk) { return String(fk.kode) === String(preferKode); })) {
            el.value = preferKode;
        } else if (!isOptional && matched.length > 0) {
            el.value = matched[0].kode;
        } else {
            el.value = '';
        }
    }

    function syncCabangAndFaskes(provNama, kabNama, preferCab, preferTk1, preferGigi) {
        if (selCabang && Array.isArray(cabangData)) {
            selCabang.innerHTML = '';

            if (!provNama) {
                const opt0 = document.createElement('option');
                opt0.value = '';
                opt0.textContent = '-- Pilih Provinsi Terlebih Dahulu --';
                opt0.disabled = true;
                opt0.selected = true;
                selCabang.appendChild(opt0);
                selCabang.disabled = true;
                if (hintEl) hintEl.textContent = '';
            } else {
                const matched = cabangData
                    .map(function (cb) { return { cb: cb, score: scoreCabangMatch(cb, provNama, kabNama) }; })
                    .filter(function (x) { return x.score >= 100; })
                    .sort(function (a, b) {
                        if (b.score !== a.score) return b.score - a.score;
                        return a.cb.nama.localeCompare(b.cb.nama, 'id');
                    })
                    .map(function (x) { return x.cb; });

                if (matched.length > 0) {
                    matched.forEach(function (cb) {
                        const opt = document.createElement('option');
                        opt.value = cb.kode;
                        opt.textContent = cb.nama + (cb.kanwil ? ' — ' + cb.kanwil : '');
                        selCabang.appendChild(opt);
                    });
                    selCabang.disabled = false;
                    selCabang.value = (preferCab && matched.some(function (c) { return c.kode === preferCab; }))
                        ? preferCab
                        : matched[0].kode;

                    if (hintEl) {
                        hintEl.textContent = 'Kantor Cabang & FKTP otomatis disesuaikan dengan wilayah ' + (kabNama ? kabNama + ', ' : '') + provNama + '.';
                    }
                } else {
                    const optEmpty = document.createElement('option');
                    optEmpty.value = '';
                    optEmpty.textContent = '-- Belum ada Kantor Cabang terdaftar untuk ' + provNama + ' --';
                    optEmpty.disabled = true;
                    optEmpty.selected = true;
                    selCabang.appendChild(optEmpty);
                    selCabang.disabled = true;
                    if (hintEl) hintEl.textContent = '';
                }
            }
        }

        syncFaskesDropdown(selTk1, faskesTk1Data, provNama, kabNama, false, preferTk1);
        syncFaskesDropdown(selGigi, faskesGigiData, provNama, kabNama, true, preferGigi);
    }

    const provList = uniqueBy(wilayahData, 'prov_id', 'prov_nama');
    fillSelect(selProv, provList, '-- Pilih Provinsi --', '');

    selProv.addEventListener('change', function () {
        const provId   = selProv.value;
        const provObj  = provList.find(function (p) { return p.id === provId; });
        const provNama = provObj ? provObj.nama : '';
        const kabList  = uniqueBy(wilayahData.filter(function (r) { return r.prov_id === provId; }), 'kab_id', 'kab_nama');

        fillSelect(selKab, kabList, '-- Pilih Kabupaten / Kota --', '');
        fillSelect(selKec, [], '-- Pilih Kabupaten / Kota Terlebih Dahulu --', '');
        fillSelect(selKel, [], '-- Pilih Kecamatan Terlebih Dahulu --', '');
        syncCabangAndFaskes(provNama, '', '', '', '');
    });

    selKab.addEventListener('change', function () {
        const provId  = selProv.value;
        const kabId   = selKab.value;
        const provObj = provList.find(function (p) { return p.id === provId; });
        const kabList = uniqueBy(wilayahData.filter(function (r) { return r.prov_id === provId; }), 'kab_id', 'kab_nama');
        const kabObj  = kabList.find(function (k) { return k.id === kabId; });

        const kecList = uniqueBy(
            wilayahData.filter(function (r) { return r.prov_id === provId && r.kab_id === kabId; }),
            'kec_id',
            'kec_nama'
        );

        fillSelect(selKec, kecList, '-- Pilih Kecamatan / Distrik --', '');
        fillSelect(selKel, [], '-- Pilih Kecamatan Terlebih Dahulu --', '');
        syncCabangAndFaskes(provObj ? provObj.nama : '', kabObj ? kabObj.nama : '', '', '', '');
    });

    selKec.addEventListener('change', function () {
        const provId  = selProv.value;
        const kabId   = selKab.value;
        const kecId   = selKec.value;
        const kelList = wilayahData
            .filter(function (r) { return r.prov_id === provId && r.kab_id === kabId && r.kec_id === kecId; })
            .map(function (r) {
                return { id: r.kel_id, nama: r.kel_nama, label: r.kel_nama + (r.kode_pos ? ' (Kode Pos ' + r.kode_pos + ')' : '') };
            })
            .sort(function (a, b) { return a.nama.localeCompare(b.nama, 'id'); });

        fillSelect(selKel, kelList, '-- Pilih Kelurahan / Desa --', '');
    });

    if (oldKelId) {
        const matchRow = wilayahData.find(function (r) { return String(r.kel_id) === String(oldKelId); });
        if (matchRow) {
            selProv.value = matchRow.prov_id;
            const kabList = uniqueBy(wilayahData.filter(function (r) { return r.prov_id === matchRow.prov_id; }), 'kab_id', 'kab_nama');
            fillSelect(selKab, kabList, '-- Pilih Kabupaten / Kota --', matchRow.kab_id);

            const kecList = uniqueBy(wilayahData.filter(function (r) { return r.prov_id === matchRow.prov_id && r.kab_id === matchRow.kab_id; }), 'kec_id', 'kec_nama');
            fillSelect(selKec, kecList, '-- Pilih Kecamatan / Distrik --', matchRow.kec_id);

            const kelList = wilayahData
                .filter(function (r) { return r.prov_id === matchRow.prov_id && r.kab_id === matchRow.kab_id && r.kec_id === matchRow.kec_id; })
                .map(function (r) { return { id: r.kel_id, nama: r.kel_nama, label: r.kel_nama + (r.kode_pos ? ' (Kode Pos ' + r.kode_pos + ')' : '') }; });
            fillSelect(selKel, kelList, '-- Pilih Kelurahan / Desa --', matchRow.kel_id);
            syncCabangAndFaskes(matchRow.prov_nama, matchRow.kab_nama, oldCabKode, oldTk1Kode, oldGigiKode);
        }
    }
});
</script>
<?php endif; ?>

<?php if ($midtrans_ready && $statusVerif === 'diterima' && !$is_aktif && !$is_menunggak && !$is_masa_tunggu): ?>
<script src="<?= esc($midtrans_snap_js) ?>" data-client-key="<?= esc($midtrans_client_key) ?>"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const payBtn   = document.getElementById('btnPayFirstBill');
    const alertBox = document.getElementById('pendaftaranPayAlert');
    const csrfName = <?= json_encode(csrf_token()) ?>;
    let csrfHash   = <?= json_encode(csrf_hash()) ?>;

    function showAlert(type, msg) {
        if (!alertBox) return;
        alertBox.className = 'alert alert-' + type + ' rounded-4 border-0 shadow-sm mb-4 small';
        alertBox.innerHTML = msg;
    }

    async function checkStatus(orderId) {
        const params = new URLSearchParams();
        params.append('order_id', orderId);
        params.append(csrfName, csrfHash);

        const resp = await fetch(<?= json_encode(base_url('dashboard/iuran/cek-status')) ?>, {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            body: params
        });
        const data = await resp.json();
        if (data.csrf_hash) csrfHash = data.csrf_hash;

        if (data.is_paid) {
            showAlert('success', '<strong>Iuran Pertama Lunas!</strong> Kartu KIS Digital Anda telah aktif otomatis. Memuat ulang halaman...');
            setTimeout(function () { window.location.reload(); }, 1200);
        }
    }

    if (payBtn) {
        payBtn.addEventListener('click', async function () {
            const orig = payBtn.innerHTML;
            payBtn.disabled = true;
            payBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menghubungkan Midtrans...';

            try {
                const params = new URLSearchParams();
                params.append('extra_months', '0');
                params.append(csrfName, csrfHash);

                const resp = await fetch(<?= json_encode(base_url('dashboard/iuran/checkout')) ?>, {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    body: params
                });
                const data = await resp.json();
                if (data.csrf_hash) csrfHash = data.csrf_hash;

                if (!resp.ok || !data.ok || !data.snap_token) {
                    showAlert('danger', data.message || 'Gagal membuka jendela pembayaran Midtrans.');
                    return;
                }

                window.snap.pay(data.snap_token, {
                    onSuccess: function () { checkStatus(data.order_id); },
                    onPending: function () {
                        showAlert('info', 'Tagihan Order <code>' + data.order_id + '</code> telah terbit. Setelah transfer, pantau &amp; cek status di halaman <a href="<?= base_url('dashboard/iuran') ?>" class="fw-bold">Cek &amp; Bayar Iuran</a>.');
                    },
                    onError: function () { showAlert('danger', 'Pembayaran gagal diproses oleh Midtrans.'); },
                    onClose: function () { checkStatus(data.order_id); }
                });
            } catch (e) {
                showAlert('danger', 'Gagal terhubung ke server pembayaran.');
            } finally {
                payBtn.disabled = false;
                payBtn.innerHTML = orig;
            }
        });
    }
});
</script>
<?php endif; ?>

<?= $this->endSection() ?>