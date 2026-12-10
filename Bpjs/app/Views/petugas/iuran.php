<?php
$daftar          = isset($daftar) && is_array($daftar) ? $daftar : [];
$keyword         = (string) ($keyword ?? '');
$search_by       = (string) ($search_by ?? 'all');
$status_filter   = (string) ($status_filter ?? 'Semua');
$selected_cabang = (string) ($selected_cabang ?? 'SEMUA');

$filterUrl = static function (string $status) use ($keyword, $search_by, $selected_cabang): string {
    $params = array_filter([
        'cabang' => $selected_cabang !== 'SEMUA' ? $selected_cabang : null,
        'status' => $status,
        'q'      => $keyword !== '' ? $keyword : null,
        'by'     => $search_by !== 'all' ? $search_by : null,
    ]);
    return base_url('petugas/iuran?' . http_build_query($params));
};
?>
<?= $this->extend('petugas/layout/main') ?>

<?= $this->section('content') ?>
<div class="glide-card">
    <div class="card-head">
        <div>
            <h2>Rekonsiliasi &amp; Monitoring Iuran Bulanan (Otomatis)</h2>
            <div class="card-meta">
                Batas bayar resmi tanggal 10 setiap bulan; nonaktif otomatis per tanggal 1 bulan berikutnya bila belum lunas.
                Pelunasan hanya diproses otomatis oleh Payment Gateway (tanpa persetujuan manual petugas).
            </div>
        </div>
        <button type="button" class="btn-glide-outline" data-bs-toggle="modal" data-bs-target="#petugasReportModal">
            <i class="ti ti-file-analytics text-primary"></i>
            <span>Laporan Iuran</span>
        </button>
    </div>

    <!-- Filter Status Pembayaran -->
    <div class="filter-pills">
        <a href="<?= esc($filterUrl('Semua')) ?>" class="filter-pill <?= $status_filter === 'Semua' ? 'active' : '' ?>">Semua Tagihan</a>
        <a href="<?= esc($filterUrl('lunas')) ?>" class="filter-pill <?= $status_filter === 'lunas' ? 'active' : '' ?>">Lunas &amp; KIS Aktif</a>
        <a href="<?= esc($filterUrl('belum bayar')) ?>" class="filter-pill <?= $status_filter === 'belum bayar' ? 'active' : '' ?>">Belum Dibayar</a>
        <a href="<?= esc($filterUrl('masa_tunggu')) ?>" class="filter-pill <?= $status_filter === 'masa_tunggu' ? 'active' : '' ?>">Masa Tunggu (H+14)</a>
        <a href="<?= esc($filterUrl('menunggak')) ?>" class="filter-pill <?= $status_filter === 'menunggak' ? 'active' : '' ?>">Nonaktif (Menunggak)</a>
    </div>

    <!-- Bar Pencarian Khusus NIK, Nama, atau Kode VA / Order ID -->
    <form method="GET" action="<?= base_url('petugas/iuran') ?>" class="row g-2 align-items-center mb-3 p-2 rounded-3" style="background: #f8f9fb; border: 1px solid #e5e7eb;">
        <?php if ($selected_cabang !== 'SEMUA'): ?>
            <input type="hidden" name="cabang" value="<?= esc($selected_cabang) ?>">
        <?php endif; ?>
        <input type="hidden" name="status" value="<?= esc($status_filter) ?>">

        <div class="col-md-3">
            <select name="by" id="iuranSearchBy" class="form-select form-select-sm" aria-label="Cari berdasarkan">
                <option value="all" <?= $search_by === 'all' ? 'selected' : '' ?>>Semua (NIK, Nama, VA/Order)</option>
                <option value="nik" <?= $search_by === 'nik' ? 'selected' : '' ?>>Berdasarkan NIK</option>
                <option value="nama" <?= $search_by === 'nama' ? 'selected' : '' ?>>Berdasarkan Nama</option>
                <option value="kode" <?= $search_by === 'kode' ? 'selected' : '' ?>>Kode VA / Order ID / No. KIS</option>
            </select>
        </div>

        <div class="col-md-6">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-white text-muted"><i class="ti ti-search"></i></span>
                <input type="search"
                       id="iuranInlineSearch"
                       name="q"
                       value="<?= esc($keyword) ?>"
                       class="form-control"
                       placeholder="Ketik NIK 16 digit atau Nama Peserta...">
            </div>
        </div>

        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn-glide-dark flex-grow-1 justify-content-center" style="height: 31px;">
                <i class="ti ti-search"></i> Cari
            </button>
            <?php if ($keyword !== '' || $search_by !== 'all'): ?>
                <a href="<?= base_url('petugas/iuran?' . http_build_query(array_filter([
                    'cabang' => $selected_cabang !== 'SEMUA' ? $selected_cabang : null,
                    'status' => $status_filter,
                ]))) ?>" class="btn-glide-pill" style="height: 31px;">
                    Reset
                </a>
            <?php endif; ?>
        </div>
    </form>

    <?php if (empty($daftar)): ?>
        <div class="text-center text-muted py-5" style="font-size: 13px;">
            <i class="ti ti-receipt-off d-block mb-2" style="font-size: 28px; opacity: 0.45;"></i>
            Tidak ada data tagihan iuran yang sesuai dengan pencarian atau filter status ini.
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table glide-table mb-0" id="iuranLedgerTable">
                <thead>
                    <tr>
                        <th>Referensi VA / Periode</th>
                        <th>Peserta &amp; Cabang</th>
                        <th>Nominal &amp; Kanal Bank</th>
                        <th>Status Keaktifan KIS</th>
                        <th class="text-end">Tindak Lanjut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($daftar as $item): ?>
                        <?php
                        $bayar        = $item['pembayaran'] ?? null;
                        $kodeVa       = (string) ($bayar['kode_iuran'] ?? 'Belum terbit');
                        $orderId      = (string) ($bayar['gateway_order_id'] ?? '');
                        $statusBayar  = (string) ($bayar['status_pembayaran'] ?? 'belum bayar');
                        $periodeBulan = (string) ($bayar['periode_bulan'] ?? '');
                        $jatuhTempo   = (string) ($bayar['jatuh_tempo'] ?? '');
                        $tglBisa      = (string) ($item['tgl_bisa_bayar'] ?? '');
                        $nominal      = (int) ($bayar['nominal_iuran'] ?? ($item['iuran_perbulan'] ?? 0));
                        $metode       = (string) ($bayar['metode_bayar'] ?? '');
                        $kelasRawat   = strtoupper((string) ($item['kelas_rawat'] ?? '-'));
                        $nik          = (string) ($item['nik_pendaftar'] ?? '-');
                        $nama         = ucwords((string) ($item['nama_pendaftar'] ?? '-'));
                        $cabang       = (string) ($item['nama_cabang'] ?? '-');
                        $noKis        = (string) ($item['no_kartu_bpjs'] ?? '');
                        $isMenunggak  = !empty($item['is_menunggak']);
                        $isMasaTunggu = !empty($item['is_masa_tunggu']);
                        $isAktif      = !empty($item['is_aktif']);
                        $isLewat10    = !empty($item['is_lewat_tgl10']);
                        $tunggakanCnt = (int) ($item['tunggakan_count'] ?? 0);
                        $advCount     = (int) ($item['bulan_terbayar_muka'] ?? 0);
                        $lunasSampai  = (string) ($item['lunas_sampai'] ?? '');

                        $kartuUrl = base_url('petugas/kartu?' . http_build_query(array_filter([
                            'cabang' => $selected_cabang !== 'SEMUA' ? $selected_cabang : null,
                            'q'      => $nik,
                        ])));
                        ?>
                        <tr class="iuran-row"
                            data-nik="<?= esc(strtolower($nik)) ?>"
                            data-nama="<?= esc(strtolower($nama)) ?>"
                            data-kode="<?= esc(strtolower($kodeVa . ' ' . $orderId . ' ' . $noKis)) ?>">
                            <td>
                                <div class="fw-bold text-primary" style="font-size: 12.5px;"><?= esc($kodeVa) ?></div>
                                <div class="text-muted" style="font-size: 11px;">
                                    JKN-KIS Kelas <?= esc($kelasRawat) ?>
                                    <?php if ($periodeBulan !== ''): ?>
                                        &middot; Periode <strong><?= esc($periodeBulan) ?></strong>
                                    <?php endif; ?>
                                </div>
                                <?php if ($orderId !== ''): ?>
                                    <div class="text-muted" style="font-size: 10.5px;">Ref Gateway: <code><?= esc($orderId) ?></code></div>
                                <?php endif; ?>
                                <?php if ($isMasaTunggu && $tglBisa !== ''): ?>
                                    <div class="text-primary fw-semibold" style="font-size: 10.5px;">
                                        Bisa bayar mulai: <?= date('d M Y', strtotime($tglBisa)) ?> (H+14)
                                    </div>
                                <?php elseif ($jatuhTempo !== '' && $statusBayar !== 'lunas'): ?>
                                    <div style="font-size: 10.5px;" class="<?= $isMenunggak ? 'text-danger fw-semibold' : ($isLewat10 ? 'text-warning-emphasis fw-semibold' : 'text-muted') ?>">
                                        Batas tgl 10: <?= date('d M Y', strtotime($jatuhTempo)) ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="fw-bold text-dark"><?= esc($nama) ?></div>
                                <div class="text-muted" style="font-size: 11.5px;">
                                    NIK: <?= esc($nik) ?> &bull; <?= esc($cabang) ?>
                                </div>
                            </td>
                            <td>
                                <div class="fw-bold text-dark">Rp <?= number_format($nominal, 0, ',', '.') ?></div>
                                <div class="text-muted" style="font-size: 11px;">
                                    <?= $metode !== '' ? esc($metode) : 'Menunggu pembayaran peserta via Gateway' ?>
                                </div>
                            </td>
                            <td>
                                <?php if ($isMenunggak): ?>
                                    <span class="tag-pill tag-urgent">Nonaktif &bull; Menunggak (<?= max(1, $tunggakanCnt) ?> bln)</span>
                                <?php elseif ($isMasaTunggu): ?>
                                    <span class="tag-pill tag-indigo">Masa Tunggu H+14</span>
                                <?php elseif ($isAktif && $isLewat10): ?>
                                    <span class="tag-pill tag-warn">Aktif (Tenggang s.d. Akhir Bulan)</span>
                                <?php elseif ($isAktif): ?>
                                    <span class="tag-pill tag-green">Lunas &bull; KIS Aktif</span>
                                    <?php if ($advCount > 0 && $lunasSampai !== ''): ?>
                                        <div class="text-success fw-semibold mt-1" style="font-size: 10.5px;">
                                            Terbayar di muka s.d. <?= esc($lunasSampai) ?>
                                        </div>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="tag-pill tag-warn">Menunggu Pembayaran</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end" style="white-space: nowrap;">
                                <?php if ($isAktif): ?>
                                    <a href="<?= esc($kartuUrl) ?>" class="btn-glide-pill">
                                        Proses Kartu <i class="ti ti-chevron-right"></i>
                                    </a>
                                <?php else: ?>
                                    <span class="tag-pill tag-gray" title="Pelunasan hanya diproses otomatis oleh Payment Gateway">
                                        <i class="ti ti-lock" aria-hidden="true"></i> Otomatis Gateway
                                    </span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div id="iuranLiveEmpty" class="text-center text-muted py-4 d-none" style="font-size: 12.5px;">
            Tidak ada peserta yang cocok dengan NIK / Nama yang diketik pada halaman ini. Tekan <strong>Enter / Cari</strong> untuk mencari di seluruh halaman.
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>

<?= $this->section('extra-js') ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const input    = document.getElementById('iuranInlineSearch');
    const bySelect = document.getElementById('iuranSearchBy');
    const emptyBox = document.getElementById('iuranLiveEmpty');
    const rows     = Array.from(document.querySelectorAll('#iuranLedgerTable tbody tr.iuran-row'));

    if (!input || rows.length === 0) return;

    function filterRows() {
        const q  = input.value.trim().toLowerCase();
        const by = bySelect ? bySelect.value : 'all';
        let visible = 0;

        rows.forEach(function (tr) {
            const nik  = tr.getAttribute('data-nik') || '';
            const nama = tr.getAttribute('data-nama') || '';
            const kode = tr.getAttribute('data-kode') || '';

            let match = true;
            if (q !== '') {
                if (by === 'nik') {
                    match = nik.includes(q.replace(/[^0-9]/g, '') || q);
                } else if (by === 'nama') {
                    match = nama.includes(q);
                } else if (by === 'kode') {
                    match = kode.includes(q);
                } else {
                    match = nik.includes(q) || nama.includes(q) || kode.includes(q);
                }
            }

            tr.style.display = match ? '' : 'none';
            if (match) visible++;
        });

        if (emptyBox) {
            emptyBox.classList.toggle('d-none', visible > 0);
        }
    }

    input.addEventListener('input', filterRows);
    if (bySelect) {
        bySelect.addEventListener('change', filterRows);
    }
});
</script>
<?= $this->endSection() ?>