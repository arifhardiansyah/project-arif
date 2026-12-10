<?php
$report      = isset($report) && is_array($report) ? $report : [];
$columns     = $report['columns'] ?? [];
$rows        = $report['rows'] ?? [];
$cards       = $report['summary_cards'] ?? [];
$totalsRow   = $report['totals_row'] ?? null;
$cabangLabel = (string) ($cabang_label ?? 'Nasional (Semua Cabang)');
$kanwilLabel = (string) ($kanwil_label ?? 'Kantor Pusat BPJS Kesehatan');
$periodeText = (string) ($periode_text ?? 'Seluruh Periode');
$officerName = (string) ($officer_name ?? 'Petugas Administrasi');
$printedAt   = (string) ($printed_at ?? date('d/m/Y H:i'));
$excelUrl    = (string) ($excel_url ?? '#');
$csvUrl      = (string) ($csv_url ?? '#');
$backUrl     = (string) ($back_url ?? base_url('petugas/dashboard'));

$bulanIndo = [
    1  => 'Januari',
    2  => 'Februari',
    3  => 'Maret',
    4  => 'April',
    5  => 'Mei',
    6  => 'Juni',
    7  => 'Juli',
    8  => 'Agustus',
    9  => 'September',
    10 => 'Oktober',
    11 => 'November',
    12 => 'Desember',
];
$tanggalSurat = date('d') . ' ' . $bulanIndo[(int) date('n')] . ' ' . date('Y');

$isNasional = stripos($cabangLabel, 'nasional') !== false;
$kotaTtd    = $isNasional
    ? 'Jakarta'
    : trim((string) preg_replace('/^KC\s+/i', '', $cabangLabel));
$jabatanPimpinan = $isNasional
    ? 'Kepala Bidang Kepesertaan dan Pelayanan Peserta'
    : 'Kepala ' . $cabangLabel;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc((string) ($report['title'] ?? 'Laporan Operasional BPJS Kesehatan')) ?></title>
    <style>
        @page {
            size: A4 landscape;
            margin: 14mm 14mm 14mm 14mm;
        }
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            background: #525659;
            color: #000000;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10pt;
            line-height: 1.4;
        }

        /* Bar Alat Pratinjau Layar (tidak ikut tercetak) */
        .screen-bar {
            position: sticky;
            top: 0;
            z-index: 50;
            background: #2f3337;
            color: #f1f1f1;
            border-bottom: 1px solid #1e2022;
            padding: 9px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            font-size: 12px;
        }
        .screen-bar-info {
            font-weight: 600;
        }
        .screen-bar-actions {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
        }
        .act-btn {
            appearance: none;
            border: 1px solid #5a6066;
            background: #3d4247;
            color: #ffffff;
            padding: 6px 12px;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }
        .act-btn:hover {
            background: #4e545b;
        }
        .act-btn-print {
            background: #16467e;
            border-color: #16467e;
        }
        .act-btn-print:hover {
            background: #113866;
        }

        /* Lembar Kertas A4 Landscape */
        .sheet {
            width: 297mm;
            min-height: 210mm;
            margin: 18px auto 32px;
            background: #ffffff;
            padding: 15mm 16mm 14mm;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.35);
        }

        /* Kop Surat Resmi Bergaris Ganda */
        .kop {
            display: table;
            width: 100%;
            padding-bottom: 8px;
        }
        .kop-logo-cell {
            display: table-cell;
            width: 175px;
            vertical-align: middle;
        }
        .kop-logo {
            height: 44px;
            width: auto;
            object-fit: contain;
            display: block;
        }
        .kop-text-cell {
            display: table-cell;
            vertical-align: middle;
            text-align: center;
            padding: 0 12px;
        }
        .kop-spacer-cell {
            display: table-cell;
            width: 175px;
        }
        .kop-org {
            font-size: 13pt;
            font-weight: 700;
            letter-spacing: 0.4px;
            text-transform: uppercase;
            margin: 0;
        }
        .kop-unit {
            font-size: 11pt;
            font-weight: 700;
            text-transform: uppercase;
            margin: 2px 0 0;
        }
        .kop-meta {
            font-size: 8.5pt;
            color: #222222;
            margin: 3px 0 0;
        }
        .kop-rule {
            border-top: 2.5px solid #000000;
            border-bottom: 1px solid #000000;
            height: 4px;
            margin-bottom: 14px;
        }

        /* Judul Laporan */
        .doc-title-block {
            text-align: center;
            margin-bottom: 14px;
        }
        .doc-title {
            margin: 0;
            font-size: 12pt;
            font-weight: 700;
            text-transform: uppercase;
            text-decoration: underline;
            letter-spacing: 0.3px;
        }
        .doc-number {
            margin: 4px 0 0;
            font-size: 9.5pt;
        }

        /* Tabel Identitas Laporan (2 Kolom Rapi Tanpa Bingkai) */
        table.meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
            font-size: 9pt;
        }
        table.meta-table td {
            padding: 2px 4px;
            vertical-align: top;
        }
        .meta-lbl {
            width: 125px;
            font-weight: 700;
            white-space: nowrap;
        }
        .meta-sep {
            width: 10px;
            text-align: center;
        }
        .meta-gap {
            width: 30px;
        }

        /* Tabel Data Resmi */
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8.8pt;
            margin-bottom: 14px;
        }
        table.data-table thead {
            display: table-header-group;
        }
        table.data-table tr {
            page-break-inside: avoid;
        }
        table.data-table th {
            border: 1px solid #000000;
            background: #e9ecef;
            color: #000000;
            font-weight: 700;
            padding: 6px 6px;
            text-align: center;
            vertical-align: middle;
        }
        table.data-table td {
            border: 1px solid #000000;
            padding: 5px 6px;
            vertical-align: top;
            color: #000000;
        }
        table.data-table tfoot td {
            border: 1px solid #000000;
            border-top: 2px solid #000000;
            background: #f2f2f2;
            font-weight: 700;
            padding: 6px 6px;
        }
        .t-center {
            text-align: center !important;
        }
        .t-right {
            text-align: right !important;
            white-space: nowrap;
        }
        .t-mono {
            font-family: 'Courier New', Courier, monospace;
            font-size: 8.5pt;
            white-space: nowrap;
        }
        .t-status {
            font-weight: 700;
            white-space: nowrap;
        }

        /* Tabel Ikhtisar / Rekapitulasi Formal */
        .summary-wrap {
            margin-bottom: 18px;
            page-break-inside: avoid;
        }
        .summary-title {
            font-size: 9pt;
            font-weight: 700;
            text-transform: uppercase;
            margin: 0 0 5px;
        }
        table.summary-table {
            width: 55%;
            min-width: 360px;
            border-collapse: collapse;
            font-size: 8.8pt;
        }
        table.summary-table th,
        table.summary-table td {
            border: 1px solid #000000;
            padding: 4px 8px;
        }
        table.summary-table th {
            background: #f2f2f2;
            text-align: left;
            font-weight: 700;
            width: 55%;
        }
        table.summary-table td {
            text-align: right;
            font-weight: 700;
        }

        /* Blok Tanda Tangan / Pengesahan */
        table.sign-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 9.5pt;
            page-break-inside: avoid;
        }
        table.sign-table td {
            width: 50%;
            text-align: center;
            vertical-align: top;
            padding: 0 24px;
        }
        .sign-role {
            font-weight: 700;
            margin-top: 2px;
        }
        .sign-gap {
            height: 62px;
        }
        .sign-person {
            font-weight: 700;
            text-decoration: underline;
        }
        .sign-npp {
            font-size: 8.5pt;
            margin-top: 2px;
        }

        /* Catatan Kaki Resmi */
        .doc-footer {
            margin-top: 22px;
            padding-top: 6px;
            border-top: 1px solid #000000;
            font-size: 8pt;
            color: #222222;
            display: flex;
            justify-content: space-between;
            gap: 12px;
        }

        @media screen and (max-width: 1180px) {
            .sheet {
                width: auto;
                margin: 12px;
                padding: 20px;
            }
            .kop-spacer-cell {
                display: none;
            }
            .kop-text-cell {
                text-align: left;
            }
        }

        @media print {
            body {
                background: #ffffff;
            }
            .screen-bar {
                display: none !important;
            }
            .sheet {
                width: auto;
                min-height: auto;
                margin: 0;
                padding: 0;
                box-shadow: none;
            }
            table.data-table th,
            table.data-table tfoot td,
            table.summary-table th {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>
    <div class="screen-bar">
        <div class="screen-bar-info">
            Dokumen Laporan: <?= esc((string) ($report['doc_code'] ?? '-')) ?> &mdash; <?= esc($cabangLabel) ?> (<?= (int) ($report['total_count'] ?? 0) ?> baris)
        </div>
        <div class="screen-bar-actions">
            <button type="button" class="act-btn act-btn-print" onclick="window.print()">Cetak / Simpan PDF</button>
            <a href="<?= esc($excelUrl) ?>" class="act-btn">Ekspor Excel (.xls)</a>
            <a href="<?= esc($csvUrl) ?>" class="act-btn">Ekspor CSV</a>
            <a href="<?= esc($backUrl) ?>" class="act-btn">Kembali</a>
        </div>
    </div>

    <div class="sheet">
        <!-- Kop Surat Resmi -->
        <div class="kop">
            <div class="kop-logo-cell">
                <img src="<?= base_url('assets/images/BPJSL.png') ?>" alt="Logo BPJS Kesehatan" class="kop-logo">
            </div>
            <div class="kop-text-cell">
                <p class="kop-org">Badan Penyelenggara Jaminan Sosial Kesehatan</p>
                <p class="kop-unit"><?= esc($cabangLabel) ?></p>
                <p class="kop-meta"><?= esc($kanwilLabel) ?> &bull; Care Center 165 &bull; www.bpjs-kesehatan.go.id</p>
            </div>
            <div class="kop-spacer-cell"></div>
        </div>
        <div class="kop-rule"></div>

        <!-- Judul & Nomor Dokumen -->
        <div class="doc-title-block">
            <h1 class="doc-title"><?= esc((string) ($report['title'] ?? 'LAPORAN OPERASIONAL KEPESERTAAN JKN-KIS')) ?></h1>
            <p class="doc-number">Nomor: <?= esc((string) ($report['doc_code'] ?? '-')) ?></p>
        </div>

        <!-- Identitas & Parameter Laporan -->
        <table class="meta-table">
            <tr>
                <td class="meta-lbl">Unit Kerja / Cabang</td>
                <td class="meta-sep">:</td>
                <td><?= esc($cabangLabel) ?></td>
                <td class="meta-gap"></td>
                <td class="meta-lbl">Periode Data</td>
                <td class="meta-sep">:</td>
                <td><?= esc($periodeText) ?></td>
            </tr>
            <tr>
                <td class="meta-lbl">Kedeputian Wilayah</td>
                <td class="meta-sep">:</td>
                <td><?= esc($kanwilLabel) ?></td>
                <td class="meta-gap"></td>
                <td class="meta-lbl">Filter Status</td>
                <td class="meta-sep">:</td>
                <td><?= esc((string) ($status_filter ?? 'Semua')) ?></td>
            </tr>
            <tr>
                <td class="meta-lbl">Petugas Pencetak</td>
                <td class="meta-sep">:</td>
                <td><?= esc($officerName) ?></td>
                <td class="meta-gap"></td>
                <td class="meta-lbl">Tanggal Cetak</td>
                <td class="meta-sep">:</td>
                <td><?= esc($printedAt) ?></td>
            </tr>
            <?php if (!empty($keyword)): ?>
                <tr>
                    <td class="meta-lbl">Kata Kunci Pencarian</td>
                    <td class="meta-sep">:</td>
                    <td colspan="5"><?= esc((string) $keyword) ?></td>
                </tr>
            <?php endif; ?>
        </table>

        <!-- Tabel Data Utama -->
        <table class="data-table">
            <thead>
                <tr>
                    <?php foreach ($columns as $col): ?>
                        <th><?= esc((string) $col['label']) ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($rows)): ?>
                    <tr>
                        <td colspan="<?= max(1, count($columns)) ?>" class="t-center" style="padding: 18px;">
                            Nihil &mdash; Tidak terdapat data pada periode dan kriteria yang dipilih.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <?php foreach ($row as $cIdx => $val): ?>
                                <?php
                                $colMeta  = $columns[$cIdx] ?? ['type' => 'text'];
                                $type     = (string) ($colMeta['type'] ?? 'text');
                                $alignCls = ($colMeta['align'] ?? '') === 'center'
                                    ? 't-center'
                                    : (($colMeta['align'] ?? '') === 'right' ? 't-right' : '');
                                ?>
                                <?php if ($type === 'currency'): ?>
                                    <td class="t-right">Rp <?= number_format((int) $val, 0, ',', '.') ?></td>
                                <?php elseif ($type === 'id'): ?>
                                    <td class="t-mono"><?= esc((string) $val) ?></td>
                                <?php elseif ($type === 'badge'): ?>
                                    <td class="t-center t-status"><?= esc((string) $val) ?></td>
                                <?php else: ?>
                                    <td class="<?= $alignCls ?>"><?= esc((string) $val) ?></td>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
            <?php if (!empty($totalsRow) && !empty($rows)): ?>
                <tfoot>
                    <tr>
                        <?php foreach ($totalsRow as $cIdx => $tVal): ?>
                            <?php
                            $colMeta  = $columns[$cIdx] ?? ['align' => 'left'];
                            $alignCls = ($colMeta['align'] ?? '') === 'center'
                                ? 't-center'
                                : (($colMeta['align'] ?? '') === 'right' ? 't-right' : '');
                            ?>
                            <td class="<?= $alignCls ?>"><?= esc((string) $tVal) ?></td>
                        <?php endforeach; ?>
                    </tr>
                </tfoot>
            <?php endif; ?>
        </table>

        <!-- Ikhtisar / Rekapitulasi Laporan -->
        <?php if (!empty($cards)): ?>
            <div class="summary-wrap">
                <p class="summary-title">Ikhtisar Laporan</p>
                <table class="summary-table">
                    <?php foreach ($cards as $c): ?>
                        <tr>
                            <th><?= esc((string) $c['label']) ?></th>
                            <td><?= esc((string) $c['value']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        <?php endif; ?>

        <!-- Blok Pengesahan -->
        <table class="sign-table">
            <tr>
                <td>
                    <div>Mengetahui,</div>
                    <div class="sign-role"><?= esc($jabatanPimpinan) ?></div>
                    <div class="sign-gap"></div>
                    <div class="sign-person">( .................................................. )</div>
                    <div class="sign-npp">NPP. ........................................</div>
                </td>
                <td>
                    <div><?= esc($kotaTtd) ?>, <?= esc($tanggalSurat) ?></div>
                    <div class="sign-role">Petugas Administrasi</div>
                    <div class="sign-gap"></div>
                    <div class="sign-person"><?= esc($officerName) ?></div>
                    <div class="sign-npp">NPP. ........................................</div>
                </td>
            </tr>
        </table>

        <!-- Catatan Kaki -->
        <div class="doc-footer">
            <span>BPJS Kesehatan &mdash; Dokumen Internal Kepesertaan JKN-KIS</span>
            <span>Nomor Dokumen: <?= esc((string) ($report['doc_code'] ?? '-')) ?> &bull; Dicetak: <?= esc($printedAt) ?></span>
        </div>
    </div>
</body>
</html>