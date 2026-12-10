<?php
$active_tab             = (string) ($active_tab ?? 'semua');
$pendaftar              = isset($pendaftar) && is_array($pendaftar) ? $pendaftar : null;
$verifikasi             = isset($verifikasi) && is_array($verifikasi) ? $verifikasi : null;
$pembayaran             = isset($pembayaran) && is_array($pembayaran) ? $pembayaran : null;
$tagihan_belum_lunas    = isset($tagihan_belum_lunas) && is_array($tagihan_belum_lunas) ? $tagihan_belum_lunas : [];
$pending_transactions   = isset($pending_transactions) && is_array($pending_transactions) ? $pending_transactions : [];
$riwayat_verif          = isset($riwayat_verif) && is_array($riwayat_verif) ? $riwayat_verif : [];
$riwayat_iuran          = isset($riwayat_iuran) && is_array($riwayat_iuran) ? $riwayat_iuran : [];
$riwayat_kartu          = isset($riwayat_kartu) && is_array($riwayat_kartu) ? $riwayat_kartu : [];
$riwayat_pengaduan      = isset($riwayat_pengaduan) && is_array($riwayat_pengaduan) ? $riwayat_pengaduan : [];

$is_aktif               = !empty($is_aktif);
$is_menunggak           = !empty($is_menunggak);
$is_masa_tunggu         = !empty($is_masa_tunggu);
$tgl_bisa_bayar         = (string) ($tgl_bisa_bayar ?? '');
$sisa_hari_tunggu       = (int) ($sisa_hari_tunggu ?? 0);
$is_lewat_tgl10         = !empty($is_lewat_tgl10);
$jumlah_tunggakan       = (int) ($jumlah_tunggakan ?? 0);
$total_tunggakan        = (int) ($total_tunggakan ?? 0);
$total_belum_bayar      = (int) ($total_belum_bayar ?? 0);
$bulan_terbayar_muka    = (int) ($bulan_terbayar_muka ?? 0);
$lunas_sampai_label     = (string) ($lunas_sampai_label ?? '');
$is_pengawasan_denda_45 = !empty($is_pengawasan_denda_45);
$denda_45_sampai_label  = (string) ($denda_45_sampai_label ?? '');

$midtrans_ready         = !empty($midtrans_ready);
$midtrans_client_key    = (string) ($midtrans_client_key ?? '');
$midtrans_snap_js       = (string) ($midtrans_snap_js ?? '');

$verifDiterima = $verifikasi && (($verifikasi['status_verifikasi'] ?? '') === 'diterima');
$iuranPerBulan = max(35000, (int) ($pendaftar['iuran_perbulan'] ?? 35000));
$unpaidCount   = count($tagihan_belum_lunas);
$maxExtra      = max(0, 12 - $unpaidCount);
?>
<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<section class="text-white" style="background: linear-gradient(135deg, #0252ad, #1a4f85); padding-top: 115px; padding-bottom: 45px;">
    <div class="container">
        <span class="badge bg-white text-primary rounded-pill px-3 py-2 mb-2 fw-semibold">LAYANAN PESERTA</span>
        <h2 class="fw-bold mb-1">
            <?= $active_tab === 'iuran' ? 'Cek & Bayar Iuran JKN (Real-Time)' : ($active_tab === 'kartu' ? 'Lacak Kartu KIS Fisik' : 'Riwayat Kepesertaan & Layanan') ?>
        </h2>
        <p class="mb-0 small opacity-75">Pembayaran iuran bulanan maupun bayar di muka terhubung otomatis dengan QRIS, Virtual Account Bank, dan e-Wallet via Midtrans.</p>
    </div>
</section>

<section class="py-5 bg-light" style="min-height: 70vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">

                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4">
                        <?= esc((string) session()->getFlashdata('success')) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4">
                        <?= esc((string) session()->getFlashdata('error')) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div id="paymentLiveAlert" class="d-none mb-4"></div>

                <!-- Tab Switcher -->
                <div class="d-flex gap-2 flex-wrap mb-4">
                    <a href="<?= base_url('dashboard/riwayat') ?>" class="btn btn-sm rounded-pill px-3 fw-semibold <?= $active_tab === 'semua' ? 'btn-primary' : 'btn-white bg-white border text-secondary' ?>">Semua Riwayat</a>
                    <a href="<?= base_url('dashboard/iuran') ?>" class="btn btn-sm rounded-pill px-3 fw-semibold <?= $active_tab === 'iuran' ? 'btn-primary' : 'btn-white bg-white border text-secondary' ?>">Cek &amp; Bayar Iuran</a>
                    <a href="<?= base_url('dashboard/lacak-kartu') ?>" class="btn btn-sm rounded-pill px-3 fw-semibold <?= $active_tab === 'kartu' ? 'btn-primary' : 'btn-white bg-white border text-secondary' ?>">Lacak Kartu Fisik</a>
                </div>

                <?php if ($active_tab === 'iuran' || $active_tab === 'semua'): ?>
                    <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                            <div>
                                <h5 class="fw-bold text-dark mb-1"><i class="bi bi-wallet2 text-primary me-2"></i>Tagihan &amp; Pembayaran Iuran Otomatis</h5>
                                <div class="text-muted small">Jatuh tempo resmi tanggal 10 tiap bulan; nonaktif sementara per tanggal 1 bulan berikutnya bila belum lunas.</div>
                            </div>
                            <?php if ($lunas_sampai_label !== '' && $is_aktif): ?>
                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2">
                                    <i class="bi bi-patch-check-fill me-1"></i> Lunas s.d. <?= esc($lunas_sampai_label) ?>
                                </span>
                            <?php endif; ?>
                        </div>

                        <?php if ($is_menunggak): ?>
                            <div class="alert alert-danger border-0 rounded-4 mb-3 small">
                                <div class="fw-bold mb-1">
                                    <i class="bi bi-exclamation-octagon-fill me-1"></i>
                                    Kartu KIS Nonaktif Sementara (Menunggak <?= max(1, $jumlah_tunggakan) ?> Bulan)
                                </div>
                                Total tunggakan melewati bulan berjalan: <strong>Rp <?= number_format($total_tunggakan, 0, ',', '.') ?></strong>.
                                Selesaikan pembayaran di bawah ini agar Kartu KIS dan Antrean Online FKTP aktif kembali otomatis seketika.
                            </div>
                        <?php elseif ($is_aktif && $is_lewat_tgl10): ?>
                            <div class="alert alert-warning border-0 rounded-4 mb-3 small">
                                <i class="bi bi-clock-history me-1"></i>
                                <strong>Masa Tenggang Bulan Berjalan:</strong> Tagihan bulan ini telah melewati tanggal 10. Kartu KIS masih aktif hingga akhir bulan ini—segera bayar agar tidak dinonaktifkan otomatis per tanggal 1 bulan depan.
                            </div>
                        <?php endif; ?>

                        <?php if ($is_pengawasan_denda_45): ?>
                            <div class="alert alert-info border-0 rounded-4 mb-3 small">
                                <i class="bi bi-info-circle-fill me-1"></i>
                                <strong>Info Masa Pengawasan Denda Layanan (s.d. <?= esc($denda_45_sampai_label) ?>):</strong>
                                Kartu KIS Anda aktif untuk rawat jalan di FKTP tanpa denda. Sesuai ketentuan resmi BPJS Kesehatan, denda pelayanan 5% hanya berlaku apabila menjalani rawat inap tingkat lanjutan dalam 45 hari sejak reaktivasi tunggakan.
                            </div>
                        <?php endif; ?>

                        <?php if (!$verifDiterima): ?>
                            <div class="alert alert-light border rounded-4 small text-muted mb-3">
                                Pembayaran iuran akan terbuka otomatis setelah formulir pendaftaran JKN-KIS Anda diverifikasi dan disetujui oleh petugas.
                            </div>
                        <?php elseif ($is_masa_tunggu): ?>
                            <div class="alert alert-info border-0 rounded-4 p-4 mb-3 small">
                                <div class="fw-bold mb-1">
                                    <i class="bi bi-hourglass-split me-1"></i> Masa Tunggu Resmi Peserta Baru (14 Hari)
                                </div>
                                Sesuai ketentuan resmi BPJS Kesehatan, pembayaran iuran pertama baru dapat dilakukan mulai tanggal
                                <strong><?= $tgl_bisa_bayar !== '' ? date('d M Y', strtotime($tgl_bisa_bayar)) : '-' ?></strong>
                                (tersisa <strong><?= max(1, $sisa_hari_tunggu) ?> hari</strong> lagi) dan paling lambat H+30.
                            </div>
                        <?php else: ?>
                            <!-- PANEL CHECKOUT MIDTRANS REAL-TIME + BAYAR DI MUKA -->
                            <div class="p-4 rounded-4 border mb-4 <?= $is_menunggak ? 'border-danger bg-danger bg-opacity-10' : 'bg-light' ?>">
                                <div class="row g-3 align-items-center mb-3">
                                    <div class="col-md-7">
                                        <div class="small fw-semibold text-dark mb-1">
                                            <?= $unpaidCount > 0
                                                ? ('Tagihan Wajib Saat Ini: ' . $unpaidCount . ' Bulan (Rp ' . number_format($total_belum_bayar, 0, ',', '.') . ')')
                                                : 'Tidak ada tagihan tertunggak — Anda dapat membayar lebih awal (di muka)' ?>
                                        </div>
                                        <label for="selectExtraMonths" class="form-label small text-muted mb-1">
                                            <?= $unpaidCount > 0 ? 'Tambahkan Bayar Di Muka (Opsional):' : 'Pilih Jumlah Bulan Bayar Di Muka:' ?>
                                        </label>
                                        <select id="selectExtraMonths" class="form-select form-select-sm" style="max-width: 340px;">
                                            <?php if ($unpaidCount > 0): ?>
                                                <option value="0" selected>Hanya lunasi tagihan saat ini (<?= $unpaidCount ?> bulan)</option>
                                                <?php foreach ([1, 2, 3, 6, 11] as $m): ?>
                                                    <?php if ($m <= $maxExtra): ?>
                                                        <option value="<?= $m ?>">+<?= $m ?> bulan di muka (Total <?= $unpaidCount + $m ?> bulan)</option>
                                                    <?php endif; ?>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <option value="1" selected>Bayar 1 bulan ke depan</option>
                                                <option value="2">Bayar 2 bulan ke depan</option>
                                                <option value="3">Bayar 3 bulan ke depan</option>
                                                <option value="6">Bayar 6 bulan ke depan</option>
                                                <option value="12">Bayar 12 bulan ke depan (1 Tahun)</option>
                                            <?php endif; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-5 text-md-end">
                                        <div class="small text-muted">Total Pembayaran Real-Time</div>
                                        <div class="fs-3 fw-bold text-success" id="checkoutTotalDisplay">
                                            Rp <?= number_format($unpaidCount > 0 ? $total_belum_bayar : $iuranPerBulan, 0, ',', '.') ?>
                                        </div>
                                        <div class="text-muted" style="font-size: 0.75rem;" id="checkoutMonthsDisplay">
                                            <?= $unpaidCount > 0 ? ($unpaidCount . ' bulan tagihan') : '1 bulan di muka' ?>
                                        </div>
                                    </div>
                                </div>

                                <?php if (!$midtrans_ready): ?>
                                    <div class="alert alert-warning border-0 rounded-3 small mb-0">
                                        <strong>Payment Gateway Belum Dikonfigurasi:</strong> Tambahkan <code>MIDTRANS_CLIENT_KEY</code> dan <code>MIDTRANS_SERVER_KEY</code> pada file <code>Bpjs\.env</code> untuk mengaktifkan pembayaran QRIS / Virtual Account real-time.
                                    </div>
                                <?php else: ?>
                                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                        <div class="small text-muted">
                                            <i class="bi bi-shield-lock-fill text-success me-1"></i>
                                            Mendukung QRIS, VA BCA/BRI/BNI/Mandiri/Permata, GoPay, ShopeePay &amp; Indomaret/Alfamart.
                                        </div>
                                        <button type="button" id="btnPayMidtrans" class="btn <?= $is_menunggak ? 'btn-danger' : 'btn-success' ?> rounded-pill px-4 py-2 fw-semibold shadow-sm">
                                            <i class="bi bi-credit-card-2-front me-1"></i>
                                            <?= $is_menunggak ? 'Bayar Tunggakan Sekarang' : 'Bayar via Payment Gateway' ?>
                                        </button>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- DAFTAR TRANSAKSI PENDING (LANJUTKAN BAYAR / CEK STATUS BANK) -->
                            <?php if (!empty($pending_transactions)): ?>
                                <div class="mb-4">
                                    <h6 class="fw-bold text-dark small text-uppercase mb-2">Transaksi Menunggu Pembayaran (Pending)</h6>
                                    <div class="d-flex flex-column gap-2">
                                        <?php foreach ($pending_transactions as $ptx): ?>
                                            <div class="p-3 rounded-3 border bg-white d-flex justify-content-between align-items-center flex-wrap gap-2 small">
                                                <div>
                                                    <div class="fw-bold text-dark">
                                                        Order: <code><?= esc((string) $ptx['order_id']) ?></code>
                                                        <span class="badge bg-warning text-dark ms-1">Pending</span>
                                                    </div>
                                                    <div class="text-muted">
                                                        <?= (int) ($ptx['jumlah_bulan'] ?? 1) ?> bulan &bull;
                                                        <strong>Rp <?= number_format((int) ($ptx['gross_amount'] ?? 0), 0, ',', '.') ?></strong> &bull;
                                                        Dibuat <?= !empty($ptx['created_at']) ? date('d M Y H:i', strtotime((string) $ptx['created_at'])) : '-' ?>
                                                    </div>
                                                </div>
                                                <div class="d-flex gap-2">
                                                    <?php if (!empty($ptx['snap_token']) && $midtrans_ready): ?>
                                                        <button type="button"
                                                                class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold btn-resume-snap"
                                                                data-token="<?= esc((string) $ptx['snap_token']) ?>"
                                                                data-order="<?= esc((string) $ptx['order_id']) ?>">
                                                            Lanjutkan Bayar
                                                        </button>
                                                    <?php endif; ?>
                                                    <button type="button"
                                                            class="btn btn-outline-success btn-sm rounded-pill px-3 fw-semibold btn-check-order"
                                                            data-order="<?= esc((string) $ptx['order_id']) ?>">
                                                        <i class="bi bi-arrow-clockwise me-1"></i> Cek Status Bank
                                                    </button>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>

                        <!-- TABEL RIWAYAT TAGIHAN PER BULAN -->
                        <?php if (empty($riwayat_iuran)): ?>
                            <p class="text-muted small mb-0">Belum ada tagihan iuran yang diterbitkan.</p>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle small mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Kode VA &amp; Periode</th>
                                            <th>Jatuh Tempo</th>
                                            <th>Nominal</th>
                                            <th>Kanal Bank</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($riwayat_iuran as $iu): ?>
                                            <?php
                                            $st        = (string) ($iu['status_pembayaran'] ?? 'belum bayar');
                                            $jtRaw     = (string) ($iu['jatuh_tempo'] ?? '');
                                            $isOverdue = !empty($iu['is_overdue']);
                                            $isGrace   = !empty($iu['is_past_due_grace']);
                                            $isWait14  = !empty($iu['is_waiting_14']);
                                            $perLbl    = (string) ($iu['periode_label'] ?? ($iu['periode_bulan'] ?? '-'));
                                            $orderRef  = (string) ($iu['gateway_order_id'] ?? '');
                                            ?>
                                            <tr>
                                                <td>
                                                    <div class="fw-bold text-primary"><?= esc((string) ($iu['kode_iuran'] ?? '-')) ?></div>
                                                    <div class="text-muted" style="font-size: 0.76rem;"><?= esc($perLbl) ?></div>
                                                    <?php if ($orderRef !== ''): ?>
                                                        <div class="text-muted" style="font-size: 0.72rem;">Ref: <code><?= esc($orderRef) ?></code></div>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="<?= $isOverdue ? 'text-danger fw-semibold' : ($isGrace ? 'text-warning-emphasis fw-semibold' : 'text-muted') ?>">
                                                    <?= $jtRaw !== '' ? date('d M Y', strtotime($jtRaw)) : '-' ?>
                                                </td>
                                                <td class="fw-bold">Rp <?= number_format((int) ($iu['nominal_iuran'] ?? 0), 0, ',', '.') ?></td>
                                                <td><?= esc((string) ($iu['metode_bayar'] ?: '-')) ?></td>
                                                <td>
                                                    <?php if ($st === 'lunas'): ?>
                                                        <span class="badge bg-success">Lunas</span>
                                                    <?php elseif ($isOverdue): ?>
                                                        <span class="badge bg-danger">Menunggak</span>
                                                    <?php elseif ($isWait14): ?>
                                                        <span class="badge bg-info text-dark">Masa Tunggu H+14</span>
                                                    <?php elseif ($isGrace): ?>
                                                        <span class="badge bg-warning text-dark">Lewat Tgl 10 (Tenggang)</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-warning text-dark">Belum Dibayar</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <?php if ($active_tab === 'kartu' || $active_tab === 'semua'): ?>
                    <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
                        <h5 class="fw-bold text-dark mb-3"><i class="bi bi-truck text-success me-2"></i>Pelacakan Kartu KIS Fisik</h5>
                        <?php if (empty($riwayat_kartu)): ?>
                            <p class="text-muted small mb-0">Kartu fisik belum dicetak. Pencetakan diproses oleh petugas Kantor Cabang setelah kepesertaan Anda berstatus Aktif (Lunas Iuran Pertama).</p>
                        <?php else: ?>
                            <?php $latest = $riwayat_kartu[0]; $stKartu = (string) ($latest['status_cetak'] ?? ''); ?>
                            <div class="row g-2 text-center small mb-3">
                                <?php
                                $stepsKartu = ['dicetak' => '1. Dicetak Cabang', 'dikirim via kurir' => '2. Dikirim via Kurir', 'diterima peserta' => '3. Diterima Peserta'];
                                $rankMap    = ['dicetak' => 1, 'dikirim via kurir' => 2, 'diterima peserta' => 3];
                                $curRank    = $rankMap[$stKartu] ?? 0;
                                foreach ($stepsKartu as $key => $lbl):
                                    $done = $curRank >= ($rankMap[$key] ?? 9);
                                ?>
                                    <div class="col-md-4">
                                        <div class="p-3 rounded-3 border <?= $done ? 'bg-success bg-opacity-10 border-success text-success fw-bold' : 'bg-light text-muted' ?>">
                                            <i class="bi <?= $done ? 'bi-check-circle-fill' : 'bi-circle' ?> me-1"></i> <?= $lbl ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <div class="small text-muted">
                                Tanggal proses: <strong><?= date('d M Y', strtotime((string) $latest['tgl_cetak'])) ?></strong> &bull;
                                Petugas cetak: <strong><?= esc(ucwords((string) ($latest['nama_petugas'] ?? '-'))) ?></strong>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <?php if ($active_tab === 'semua'): ?>
                    <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
                        <h5 class="fw-bold text-dark mb-3"><i class="bi bi-file-check text-primary me-2"></i>Riwayat Verifikasi Berkas</h5>
                        <?php if (empty($riwayat_verif)): ?>
                            <p class="text-muted small mb-0">Belum ada catatan verifikasi berkas.</p>
                        <?php else: ?>
                            <ul class="list-group list-group-flush small">
                                <?php foreach ($riwayat_verif as $rv): ?>
                                    <li class="list-group-item px-0 d-flex justify-content-between align-items-start gap-2">
                                        <div>
                                            <span class="badge <?= ($rv['status_verifikasi'] ?? '') === 'diterima' ? 'bg-success' : 'bg-danger' ?> me-1"><?= esc(ucwords((string) $rv['status_verifikasi'])) ?></span>
                                            <strong><?= esc(ucwords((string) ($rv['nama_petugas'] ?? 'Verifikator'))) ?></strong>
                                            <div class="text-muted mt-1"><?= esc((string) ($rv['keterangan_verifikasi'] ?: '-')) ?></div>
                                        </div>
                                        <span class="text-muted"><?= date('d M Y', strtotime((string) $rv['tgl_verifikasi'])) ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>

                    <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
                        <h5 class="fw-bold text-dark mb-3"><i class="bi bi-chat-dots text-info me-2"></i>Riwayat Pengaduan Anda</h5>
                        <?php if (empty($riwayat_pengaduan)): ?>
                            <p class="text-muted small mb-0">Belum ada laporan pengaduan yang Anda kirimkan.</p>
                        <?php else: ?>
                            <ul class="list-group list-group-flush small">
                                <?php foreach ($riwayat_pengaduan as $pg): ?>
                                    <li class="list-group-item px-0">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="fw-bold text-dark"><?= esc((string) $pg['kategori']) ?></span>
                                            <span class="badge bg-secondary"><?= esc((string) $pg['status']) ?></span>
                                        </div>
                                        <div class="text-secondary"><?= esc((string) $pg['isi_pengaduan']) ?></div>
                                        <?php if (!empty($pg['tanggapan_admin'])): ?>
                                            <div class="text-primary mt-1"><strong>Tanggapan:</strong> <?= esc((string) $pg['tanggapan_admin']) ?></div>
                                        <?php endif; ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <a href="<?= base_url('dashboard') ?>" class="btn btn-outline-primary rounded-pill px-4 btn-sm fw-semibold">&larr; Kembali ke Dashboard</a>

            </div>
        </div>
    </div>
</section>

<?php if ($midtrans_ready): ?>
<script src="<?= esc($midtrans_snap_js) ?>" data-client-key="<?= esc($midtrans_client_key) ?>"></script>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const unpaidCount   = <?= (int) $unpaidCount ?>;
    const unpaidTotal   = <?= (int) $total_belum_bayar ?>;
    const iuranPerBulan = <?= (int) $iuranPerBulan ?>;
    const checkoutUrl   = <?= json_encode(base_url('dashboard/iuran/checkout')) ?>;
    const checkUrl      = <?= json_encode(base_url('dashboard/iuran/cek-status')) ?>;
    const csrfName      = <?= json_encode(csrf_token()) ?>;
    let csrfHash        = <?= json_encode(csrf_hash()) ?>;

    const selExtra   = document.getElementById('selectExtraMonths');
    const totalEl    = document.getElementById('checkoutTotalDisplay');
    const monthsEl   = document.getElementById('checkoutMonthsDisplay');
    const payBtn     = document.getElementById('btnPayMidtrans');
    const alertBox   = document.getElementById('paymentLiveAlert');

    function showLiveAlert(type, html) {
        if (!alertBox) return;
        alertBox.className = 'alert alert-' + type + ' rounded-4 border-0 shadow-sm mb-4 small';
        alertBox.innerHTML = html;
    }

    function syncTotalPreview() {
        if (!selExtra || !totalEl || !monthsEl) return;
        const extra = parseInt(selExtra.value, 10) || 0;
        const totalBulan = unpaidCount > 0 ? (unpaidCount + extra) : extra;
        const totalRp    = unpaidCount > 0 ? (unpaidTotal + (extra * iuranPerBulan)) : (extra * iuranPerBulan);
        totalEl.textContent  = 'Rp ' + totalRp.toLocaleString('id-ID');
        monthsEl.textContent = totalBulan + ' bulan (' + (unpaidCount > 0 ? (unpaidCount + ' wajib' + (extra > 0 ? ' + ' + extra + ' di muka' : '')) : (extra + ' di muka')) + ')';
    }

    if (selExtra) {
        selExtra.addEventListener('change', syncTotalPreview);
        syncTotalPreview();
    }

    async function verifyOrderOnServer(orderId, silentPending) {
        try {
            const params = new URLSearchParams();
            params.append('order_id', orderId);
            params.append(csrfName, csrfHash);

            const resp = await fetch(checkUrl, {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                body: params
            });
            const data = await resp.json();
            if (data.csrf_hash) csrfHash = data.csrf_hash;

            if (data.is_paid) {
                showLiveAlert('success', '<strong>Pembayaran Berhasil &amp; Terverifikasi!</strong> Kartu KIS Anda telah diperbarui secara otomatis. Memuat ulang halaman...');
                setTimeout(function () { window.location.reload(); }, 1200);
                return;
            }

            if (!silentPending) {
                showLiveAlert('info', 'Status Order <code>' + orderId + '</code> saat ini: <strong>' + (data.status || 'pending').toUpperCase() + '</strong>. ' + (data.message || 'Selesaikan transfer pada kanal pembayaran lalu klik Cek Status Bank.'));
            }
        } catch (err) {
            showLiveAlert('danger', 'Gagal menghubungi server untuk verifikasi status pembayaran.');
        }
    }

    function launchSnap(snapToken, orderId) {
        if (typeof window.snap === 'undefined') {
            showLiveAlert('danger', 'Skrip Midtrans Snap gagal dimuat. Periksa koneksi internet dan MIDTRANS_CLIENT_KEY di .env.');
            return;
        }
        window.snap.pay(snapToken, {
            onSuccess: function () {
                verifyOrderOnServer(orderId, false);
            },
            onPending: function () {
                showLiveAlert('info', 'Tagihan Order <code>' + orderId + '</code> sudah diterbitkan. Selesaikan pembayaran di aplikasi bank/QRIS Anda, lalu klik <strong>Cek Status Bank</strong>.');
                setTimeout(function () { window.location.reload(); }, 1800);
            },
            onError: function () {
                showLiveAlert('danger', 'Terjadi kegagalan saat memproses pembayaran di Midtrans. Silakan coba lagi.');
            },
            onClose: function () {
                verifyOrderOnServer(orderId, true);
            }
        });
    }

    if (payBtn) {
        payBtn.addEventListener('click', async function () {
            const extra = selExtra ? (parseInt(selExtra.value, 10) || 0) : 0;
            const origHtml = payBtn.innerHTML;
            payBtn.disabled = true;
            payBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menghubungkan Midtrans...';

            try {
                const params = new URLSearchParams();
                params.append('extra_months', String(extra));
                params.append(csrfName, csrfHash);

                const resp = await fetch(checkoutUrl, {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    body: params
                });
                const data = await resp.json();
                if (data.csrf_hash) csrfHash = data.csrf_hash;

                if (!resp.ok || !data.ok || !data.snap_token) {
                    showLiveAlert('danger', data.message || 'Gagal membuat transaksi pembayaran.');
                    return;
                }

                launchSnap(data.snap_token, data.order_id);
            } catch (err) {
                showLiveAlert('danger', 'Tidak dapat terhubung ke server pembayaran. Coba beberapa saat lagi.');
            } finally {
                payBtn.disabled = false;
                payBtn.innerHTML = origHtml;
            }
        });
    }

    document.querySelectorAll('.btn-resume-snap').forEach(function (btn) {
        btn.addEventListener('click', function () {
            launchSnap(btn.getAttribute('data-token'), btn.getAttribute('data-order'));
        });
    });

    document.querySelectorAll('.btn-check-order').forEach(function (btn) {
        btn.addEventListener('click', async function () {
            const orig = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = 'Mengecek...';
            await verifyOrderOnServer(btn.getAttribute('data-order'), false);
            btn.disabled = false;
            btn.innerHTML = orig;
        });
    });
});
</script>
<?= $this->endSection() ?>