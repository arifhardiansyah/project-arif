<?php
$cabangList  = $cabang_list ?? [];
$cabangList  = is_array($cabangList) ? $cabangList : [];
$totalFaskes = (int) ($total_faskes ?? 0);
$totalCabang = count($cabangList);

$timeline = [
    ['1968', 'Badan Penyelenggara Dana Pemeliharaan Kesehatan (BPDPK)', 'Pemerintah membentuk skema jaminan pemeliharaan kesehatan pertama bagi pegawai negeri, penerima pensiun, dan anggota keluarga berdasarkan Keputusan Presiden No. 230 Tahun 1968.'],
    ['1984', 'Perusahaan Umum (Perum) Husada Bhakti', 'Pengelolaan jaminan kesehatan diubah menjadi badan usaha milik negara berbentuk Perum Husada Bhakti melalui PP No. 22 dan 23 Tahun 1984 agar layanan lebih profesional dan mandiri.'],
    ['1992', 'PT Askes (Persero)', 'Melalui PP No. 6 Tahun 1992, status kelembagaan berubah menjadi PT Askes (Persero) dengan perluasan cakupan ke badan usaha swasta serta awal penerapan sistem rujukan berjenjang.'],
    ['2004', 'Undang-Undang Sistem Jaminan Sosial Nasional (SJSN)', 'Disahkannya UU No. 40 Tahun 2004 menjadi tonggak perubahan dari jaminan berbasis golongan menjadi perlindungan kesehatan semesta bagi seluruh penduduk Indonesia.'],
    ['2011', 'Undang-Undang Badan Penyelenggara Jaminan Sosial', 'UU No. 24 Tahun 2011 menetapkan transformasi PT Askes (Persero) menjadi BPJS Kesehatan, badan hukum publik nirlaba yang bertanggung jawab langsung kepada Presiden RI.'],
    ['1 Jan 2014', 'Operasional Resmi Program JKN-KIS', 'BPJS Kesehatan resmi beroperasi menyelenggarakan Program Jaminan Kesehatan Nasional dengan integrasi peserta Askes, Jamkesmas, Jamsostek (JPK), serta TNI/Polri.'],
    ['2018 – 2023', 'Perpres No. 82 Tahun 2018 & Digitalisasi Layanan', 'Penguatan regulasi kepesertaan, penerapan antrean online terintegrasi fasilitas kesehatan, layanan administrasi tanpa tatap muka (PANDAWA), dan pemanfaatan NIK sebagai identitas tunggal berobat.'],
    ['2024 – Kini', 'Perpres No. 59 Tahun 2024 & Transformasi Mutu Layanan', 'Penguatan standar kelas rawat inap, peningkatan mutu klinis di FKTP dan FKRTL, serta perluasan ekosistem layanan daring yang mudah, cepat, dan setara di seluruh Indonesia.'],
];

$tugasBpjs = [
    'Melakukan dan/atau menerima pendaftaran peserta Jaminan Kesehatan Nasional.',
    'Memungut dan mengumpulkan iuran dari peserta, pemberi kerja, serta bantuan iuran pemerintah.',
    'Menerima bantuan iuran dari Pemerintah Pusat maupun Pemerintah Daerah.',
    'Mengelola Dana Jaminan Sosial (DJS) Kesehatan untuk kepentingan peserta sesuai prinsip kehati-hatian.',
    'Mengumpulkan dan mengelola data peserta program jaminan kesehatan secara terpadu.',
    'Membayarkan manfaat dan/atau membiayai pelayanan kesehatan sesuai ketentuan kepada fasilitas kesehatan mitra.',
    'Memberikan informasi mengenai penyelenggaraan program jaminan kesehatan kepada peserta dan masyarakat.',
];

$wewenangBpjs = [
    'Menagih pembayaran iuran peserta maupun pemberi kerja sesuai ketentuan perundang-undangan.',
    'Menempatkan Dana Jaminan Sosial untuk investasi jangka pendek dan jangka panjang yang aman dan likuid.',
    'Melakukan pengawasan dan pemeriksaan atas kepatuhan peserta dan pemberi kerja dalam memenuhi kewajiban.',
    'Membuat kesepakatan dengan fasilitas kesehatan mengenai besar pembayaran layanan berdasarkan standar tarif pemerintah.',
    'Membuat atau menghentikan kontrak kerja sama dengan fasilitas kesehatan berdasarkan hasil kredensialing mutu.',
    'Mengenakan sanksi administratif kepada peserta atau pemberi kerja yang tidak memenuhi kewajiban.',
    'Bekerja sama dengan kementerian, lembaga negara, dan pemerintah daerah dalam pertukaran data kependudukan.',
];

$tataNilai = [
    ['01', 'Integritas', 'Menjalankan amanah publik secara jujur, konsisten, patuh regulasi, dan tegas menolak segala bentuk suap maupun gratifikasi.'],
    ['02', 'Kolaborasi', 'Membangun kemitraan setara bersama Pemerintah Daerah, asosiasi profesi medis, fasilitas kesehatan, dan badan usaha.'],
    ['03', 'Pelayanan Prima', 'Menghadirkan akses administrasi dan pelayanan medis yang mudah, cepat, ramah, serta tidak diskriminatif bagi setiap peserta.'],
    ['04', 'Inovatif', 'Mengembangkan solusi digital yang menyederhanakan prosedur kepesertaan, antrean faskes, dan pemantauan iuran secara transparan.'],
];

$prinsipSjsn = [
    ['Kegotongroyongan', 'Peserta yang sehat dan mampu membantu pembiayaan layanan medis peserta lain yang sedang sakit atau kurang mampu.'],
    ['Nirlaba', 'Pengelolaan Dana Jaminan Sosial tidak berorientasi mencari keuntungan; seluruh hasil dikembalikan untuk manfaat peserta.'],
    ['Keterbukaan', 'Informasi kepesertaan, hak manfaat, besaran iuran, dan laporan keuangan dibuka secara transparan kepada masyarakat.'],
    ['Kehati-hatian', 'Dana amanat dikelola dengan tata kelola risiko yang cermat, tertib, dan sesuai ketentuan perundang-undangan.'],
    ['Akuntabilitas', 'Penyelenggaraan program dan pengelolaan keuangan diaudit secara independen dan dapat dipertanggungjawabkan.'],
    ['Portabilitas', 'Jaminan berlaku di seluruh wilayah Republik Indonesia sekalipun peserta berpindah domisili atau tempat kerja.'],
    ['Kepesertaan Bersifat Wajib', 'Seluruh penduduk Indonesia, termasuk warga negara asing yang bekerja minimal enam bulan, wajib menjadi peserta.'],
    ['Dana Amanat', 'Iuran dan hasil pengembangannya adalah dana titipan peserta untuk sebesar-besarnya pembiayaan pelayanan kesehatan.'],
    ['Hasil Pengelolaan untuk Peserta', 'Seluruh pengembangan DJS digunakan kembali untuk memperluas dan meningkatkan kualitas manfaat jaminan kesehatan.'],
];

$segmenPeserta = [
    ['PBI (Penerima Bantuan Iuran)', 'Fakir miskin dan orang tidak mampu yang ditetapkan pemerintah pusat.', 'Iuran dibayarkan penuh oleh Pemerintah melalui APBN.'],
    ['PBPU / BP Pemda', 'Penduduk yang didaftarkan dan dibiayai oleh Pemerintah Daerah.', 'Iuran ditanggung APBD Pemerintah Provinsi/Kabupaten/Kota.'],
    ['PPU (Pekerja Penerima Upah)', 'ASN, TNI/Polri, pejabat negara, serta karyawan BUMN, BUMD, dan swasta.', '5% dari upah bulanan (4% pemberi kerja, 1% pekerja).'],
    ['PBPU & Bukan Pekerja (Mandiri)', 'Pekerja sektor informal, wiraswasta, investor, serta penerima pensiun mandiri.', 'Iuran tetap bulanan sesuai pilihan kelas rawat (Kelas I, II, atau III).'],
];

$isoList = [
    ['ISO 9001:2015', 'Sistem Manajemen Mutu', 'Menjaga konsistensi standar layanan peserta di seluruh kantor cabang dan kanal digital.'],
    ['ISO/IEC 27001', 'Sistem Manajemen Keamanan Informasi', 'Melindungi integritas, ketersediaan, dan keamanan infrastruktur data kepesertaan JKN.'],
    ['ISO/IEC 27701', 'Manajemen Privasi Informasi', 'Memastikan pemrosesan data pribadi dan rekam layanan selaras dengan UU Perlindungan Data Pribadi.'],
    ['ISO 37001', 'Sistem Manajemen Anti Penyuapan', 'Kerangka pencegahan kecurangan, benturan kepentingan, dan gratifikasi di seluruh lini kerja.'],
];
?>
<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<style>
/* ==================== HERO SHOWCASE (ODIE STYLE + 3D IPHONE 17) ==================== */
.tk-hero-wrap {
    background: linear-gradient(180deg, #0c1d2e 0%, #17344d 34%, #e9f0f5 100%);
    padding: 108px 0 68px;
}
.tk-hero-panel {
    background: linear-gradient(160deg, #132c42 0%, #375c76 22%, #9eb9cb 48%, #d8e5ee 76%, #edf3f8 100%);
    border-radius: 26px;
    padding: 46px 48px 42px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 28px 64px rgba(10, 25, 47, 0.22);
    border: 1px solid rgba(255, 255, 255, 0.32);
}
.tk-brand-label {
    display: inline-block;
    color: #ffffff;
    font-weight: 700;
    font-size: 1.05rem;
    letter-spacing: -0.01em;
    margin-bottom: 24px;
}
.tk-hero-title {
    font-size: clamp(2.15rem, 4.1vw, 3.35rem);
    font-weight: 800;
    line-height: 1.12;
    letter-spacing: -0.03em;
    color: #0b1623;
    margin-bottom: 24px;
}
.tk-select-frame {
    display: inline-block;
    position: relative;
    padding: 2px 16px 4px;
    margin-left: 6px;
    border: 2px solid #0f172a;
    background: rgba(255, 255, 255, 0.28);
    vertical-align: baseline;
}
.tk-handle {
    position: absolute;
    width: 9px;
    height: 9px;
    background: #0f172a;
    border: 1.5px solid #ffffff;
}
.tk-handle.tl { top: -5px; left: -5px; }
.tk-handle.tr { top: -5px; right: -5px; }
.tk-handle.bl { bottom: -5px; left: -5px; }
.tk-handle.br { bottom: -5px; right: -5px; }
.tk-cursor {
    position: absolute;
    bottom: -18px;
    left: 44%;
    filter: drop-shadow(0 3px 4px rgba(0, 0, 0, 0.22));
    pointer-events: none;
}
.tk-hero-sub {
    font-size: 0.96rem;
    font-weight: 600;
    color: #1e293b;
    margin-bottom: 14px;
}

/* Pill putih polos tanpa centang hitam */
.tk-pills {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 28px;
}
.tk-pill {
    display: inline-flex;
    align-items: center;
    background: #ffffff;
    color: #111827;
    padding: 9px 18px;
    border-radius: 999px;
    font-size: 0.86rem;
    font-weight: 600;
    box-shadow: 0 6px 18px rgba(15, 23, 42, 0.08);
    border: 1px solid rgba(15, 23, 42, 0.06);
}
.tk-dark-cta {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: #111827;
    color: #ffffff;
    padding: 11px 24px;
    border-radius: 999px;
    font-size: 0.9rem;
    font-weight: 600;
    text-decoration: none;
    box-shadow: 0 12px 26px rgba(15, 23, 42, 0.22);
    transition: transform 0.2s ease, background-color 0.2s ease;
}
.tk-dark-cta:hover {
    background: #1a4f85;
    color: #ffffff;
    transform: translateY(-2px);
}

/* ==================== DUAL 3D IPHONE 17 (RASIO ASLI 19.5 : 9) ==================== */
.ip17-scene {
    position: relative;
    min-height: 500px;
    display: flex;
    align-items: center;
    justify-content: center;
    perspective: 1400px;
}
.ip17-device {
    width: 218px;
    height: 462px; /* proporsi iPhone 17 ~ 19.5:9 */
    border-radius: 40px;
    padding: 7px;
    background: linear-gradient(145deg, #4b5563 0%, #18181b 38%, #09090b 70%, #3f3f46 100%);
    position: relative;
    transform-style: preserve-3d;
    transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1);
}
/* Tombol samping fisik iPhone 17 */
.ip17-device::before {
    content: "";
    position: absolute;
    left: -3px;
    top: 96px;
    width: 3px;
    height: 22px;
    border-radius: 2px 0 0 2px;
    background: #52525b;
    box-shadow: 0 34px 0 #52525b, 0 66px 0 #52525b;
}
.ip17-device::after {
    content: "";
    position: absolute;
    right: -3px;
    top: 126px;
    width: 3px;
    height: 54px;
    border-radius: 0 2px 2px 0;
    background: #52525b;
}

/* Ponsel Belakang 3D */
.ip17-back {
    position: absolute;
    right: 6px;
    top: 4px;
    z-index: 1;
    transform: rotateY(-18deg) rotateX(9deg) rotateZ(5deg) translateZ(-36px);
    box-shadow:
        6px 4px 0 #27272a,
        10px 7px 0 #18181b,
        24px 36px 55px rgba(10, 25, 47, 0.38);
}

/* Ponsel Depan 3D */
.ip17-front {
    position: relative;
    z-index: 2;
    margin-right: 126px;
    margin-top: 48px;
    transform: rotateY(-20deg) rotateX(6deg) rotateZ(-3deg) translateZ(24px);
    box-shadow:
        6px 4px 0 #3f3f46,
        11px 7px 0 #18181b,
        28px 42px 62px rgba(10, 25, 47, 0.42);
}
.ip17-scene:hover .ip17-front {
    transform: rotateY(-12deg) rotateX(4deg) rotateZ(-1.5deg) translateZ(34px);
}
.ip17-scene:hover .ip17-back {
    transform: rotateY(-12deg) rotateX(6deg) rotateZ(3deg) translateZ(-26px);
}

.ip17-screen {
    width: 100%;
    height: 100%;
    border-radius: 33px;
    background: #ffffff;
    overflow: hidden;
    position: relative;
    display: flex;
    flex-direction: column;
}
/* Kilau kaca layar 3D halus */
.ip17-screen::after {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(125deg, rgba(255, 255, 255, 0.24) 0%, rgba(255, 255, 255, 0.04) 36%, transparent 52%);
    pointer-events: none;
}
.ip17-status-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 9px 16px 4px;
    font-size: 0.62rem;
    font-weight: 700;
}
.ip17-island {
    width: 58px;
    height: 15px;
    border-radius: 999px;
    background: #09090b;
}
.ip17-home-bar {
    width: 72px;
    height: 4px;
    border-radius: 999px;
    background: #cbd5e1;
    margin: auto auto 7px;
}

/* ==================== GAYA EDITORIAL MODERN (NON-AI) ==================== */
.ed-section {
    padding: 76px 0;
}
.ed-container {
    max-width: 1060px;
    margin: 0 auto;
    padding: 0 16px;
}
.ed-kicker {
    font-size: 0.74rem;
    font-weight: 700;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: #1a4f85;
    margin-bottom: 10px;
}
.ed-h2 {
    font-size: clamp(1.55rem, 2.6vw, 2.1rem);
    font-weight: 800;
    letter-spacing: -0.025em;
    color: #0f172a;
    line-height: 1.25;
    margin-bottom: 16px;
}
.ed-lead {
    font-size: 1.04rem;
    line-height: 1.85;
    color: #334155;
}
.ed-body {
    font-size: 0.94rem;
    line-height: 1.8;
    color: #475569;
}
.ed-stat-strip {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    border-top: 1px solid #cbd5e1;
    border-bottom: 1px solid #cbd5e1;
    margin-top: 40px;
}
.ed-stat-cell {
    padding: 24px 18px;
    border-right: 1px solid #e2e8f0;
}
.ed-stat-cell:last-child {
    border-right: 0;
}
.ed-stat-num {
    font-size: 1.9rem;
    font-weight: 800;
    letter-spacing: -0.03em;
    color: #0f172a;
    line-height: 1.1;
}
.ed-stat-lbl {
    font-size: 0.82rem;
    color: #64748b;
    margin-top: 6px;
}

/* Grid tipis editorial */
.ed-hairline-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    border-top: 1px solid #cbd5e1;
    border-left: 1px solid #cbd5e1;
}
.ed-hairline-cell {
    padding: 24px 22px;
    border-right: 1px solid #cbd5e1;
    border-bottom: 1px solid #cbd5e1;
    background: #ffffff;
}
.ed-num-tag {
    font-size: 0.72rem;
    font-weight: 700;
    color: #1a4f85;
    letter-spacing: 0.08em;
    margin-bottom: 8px;
}

/* Linimasa Sejarah */
.ed-tl-row {
    display: grid;
    grid-template-columns: 128px minmax(0, 1fr);
    gap: 20px;
    padding: 22px 0;
    border-top: 1px solid #e2e8f0;
}
.ed-tl-row:last-child {
    border-bottom: 1px solid #e2e8f0;
}
.ed-tl-year {
    font-size: 0.86rem;
    font-weight: 800;
    color: #1a4f85;
    letter-spacing: 0.02em;
    padding-top: 2px;
}

/* Daftar tugas / wewenang */
.ed-list {
    list-style: none;
    padding: 0;
    margin: 0;
}
.ed-list li {
    padding: 12px 0;
    border-top: 1px solid #e2e8f0;
    font-size: 0.91rem;
    line-height: 1.65;
    color: #334155;
    display: flex;
    gap: 12px;
}
.ed-list li:last-child {
    border-bottom: 1px solid #e2e8f0;
}
.ed-list-idx {
    font-size: 0.78rem;
    font-weight: 700;
    color: #94a3b8;
    min-width: 22px;
    padding-top: 2px;
}

/* Tabel editorial */
.ed-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.9rem;
}
.ed-table th {
    text-align: left;
    font-size: 0.76rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: #475569;
    padding: 12px 14px;
    border-top: 1.5px solid #0f172a;
    border-bottom: 1px solid #cbd5e1;
    background: #f8fafc;
}
.ed-table td {
    padding: 14px;
    border-bottom: 1px solid #e2e8f0;
    color: #334155;
    vertical-align: top;
}

@media (max-width: 991px) {
    .tk-hero-panel { padding: 32px 24px; }
    .ip17-scene { min-height: 460px; margin-top: 20px; }
    .ip17-device { width: 196px; height: 416px; border-radius: 36px; }
    .ip17-front { margin-right: 92px; margin-top: 38px; }
    .ed-stat-strip { grid-template-columns: repeat(2, 1fr); }
    .ed-stat-cell:nth-child(2) { border-right: 0; }
    .ed-stat-cell:nth-child(1),
    .ed-stat-cell:nth-child(2) { border-bottom: 1px solid #e2e8f0; }
    .ed-hairline-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 640px) {
    .ip17-back { display: none; }
    .ip17-front { margin: 16px auto 0; transform: rotateY(-12deg) rotateX(4deg); }
    .ed-hairline-grid { grid-template-columns: 1fr; }
    .ed-tl-row { grid-template-columns: 1fr; gap: 6px; }
}
</style>

<!-- 1. HERO SHOWCASE CARD + DUAL 3D IPHONE 17 -->
<section class="tk-hero-wrap">
    <div class="container">
        <div class="tk-hero-panel">
            <div class="row align-items-center g-4">
                <!-- Kiri: Identitas, Judul Selection Box, 5 Pill Tanpa Centang & CTA -->
                <div class="col-lg-7">
                    <div class="tk-brand-label">BPJS Kesehatan</div>

                    <h1 class="tk-hero-title">
                        Jaminan Kesehatan<br>
                        Nasional
                        <span class="tk-select-frame">
                            JKN-KIS
                            <span class="tk-handle tl"></span>
                            <span class="tk-handle tr"></span>
                            <span class="tk-handle bl"></span>
                            <span class="tk-handle br"></span>
                            <svg class="tk-cursor" width="22" height="24" viewBox="0 0 24 26" fill="none" aria-hidden="true">
                                <path d="M3 2L20 13.5L12.5 15.2L9.2 22.8L3 2Z" fill="#0f172a" stroke="#ffffff" stroke-width="2" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </h1>

                    <div class="tk-hero-sub">Apa yang dihadirkan untuk seluruh penduduk Indonesia?</div>

                    <div class="tk-pills">
                        <span class="tk-pill">Gotong Royong Nasional</span>
                        <span class="tk-pill">Akses Layanan Setara</span>
                        <span class="tk-pill">Digital Mobile JKN</span>
                        <span class="tk-pill">Berjenjang FKTP &amp; FKRTL</span>
                        <span class="tk-pill">Perlindungan Kesehatan Seumur Hidup</span>
                    </div>

                    <div>
                        <a href="<?= base_url('dashboard/pendaftaran-jkn') ?>" class="tk-dark-cta">
                            <span>284+ Juta Peserta Terlindungi</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </div>

                <!-- Kanan: 2 Unit Mockup 3D Proporsi iPhone 17 -->
                <div class="col-lg-5">
                    <div class="ip17-scene">
                        <!-- iPhone 17 Belakang -->
                        <div class="ip17-device ip17-back" aria-hidden="true">
                            <div class="ip17-screen">
                                <div style="background: linear-gradient(155deg, #0d2a47 0%, #1a4f85 60%, #93c5fd 100%); color: #ffffff; padding-bottom: 18px;">
                                    <div class="ip17-status-bar">
                                        <span>9:41</span>
                                        <span class="ip17-island"></span>
                                        <span>5G</span>
                                    </div>
                                    <div class="px-3 pt-2">
                                        <div style="font-size: 0.58rem; opacity: 0.85; letter-spacing: 0.08em;">STATUS KEPESERTAAN</div>
                                        <div class="fw-bold mt-1" style="font-size: 1.15rem; letter-spacing: -0.02em;">AKTIF &bull; KIS</div>
                                        <div style="font-size: 0.62rem; color: #bbf7d0;">Terlindungi Nasional</div>
                                    </div>
                                </div>
                                <div class="p-3 d-flex flex-column gap-2 flex-grow-1 bg-white">
                                    <div class="d-flex gap-2">
                                        <span class="flex-fill text-center py-1 rounded-pill fw-semibold" style="background: #e8f5e9; color: #166534; font-size: 0.64rem;">Kartu Digital</span>
                                        <span class="flex-fill text-center py-1 rounded-pill fw-semibold border text-dark" style="font-size: 0.64rem;">Antrean</span>
                                    </div>
                                    <div class="p-2 rounded-3 border bg-light mt-1">
                                        <div class="text-muted" style="font-size: 0.58rem;">Kantor Cabang Aktif</div>
                                        <div class="fw-bold text-dark" style="font-size: 0.88rem;"><?= $totalCabang > 0 ? $totalCabang . ' Wilayah' : '12 Kedeputian' ?></div>
                                    </div>
                                    <div class="p-2 rounded-3 border bg-light">
                                        <div class="text-muted" style="font-size: 0.58rem;">Layanan Tanpa Tatap Muka</div>
                                        <div class="fw-bold text-primary" style="font-size: 0.78rem;">PANDAWA &bull; Care Center 165</div>
                                    </div>
                                    <div class="p-2 rounded-3 text-white mt-1" style="background: #0f172a; font-size: 0.62rem; line-height: 1.45;">
                                        <div class="fw-bold mb-1">Berobat Cukup dengan NIK</div>
                                        <div style="opacity: 0.78;">Tunjukkan KTP atau Kartu KIS Digital di seluruh Faskes mitra.</div>
                                    </div>
                                    <div class="ip17-home-bar"></div>
                                </div>
                            </div>
                        </div>

                        <!-- iPhone 17 Depan -->
                        <div class="ip17-device ip17-front" aria-hidden="true">
                            <div class="ip17-screen">
                                <div class="ip17-status-bar text-dark">
                                    <span>9:41</span>
                                    <span class="ip17-island"></span>
                                    <span>100%</span>
                                </div>
                                <div class="px-3 pt-2 pb-2 d-flex flex-column gap-2 flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="fw-bold text-dark" style="font-size: 0.78rem;">Portal JKN-KIS</span>
                                        <span class="badge bg-success-subtle text-success rounded-pill" style="font-size: 0.58rem;">Aktif 24 Jam</span>
                                    </div>

                                    <div class="p-2 px-3 rounded-3 text-white" style="background: linear-gradient(135deg, #1a4f85, #0f766e);">
                                        <div style="font-size: 0.56rem; opacity: 0.85; letter-spacing: 0.06em;">CAKUPAN UHC NASIONAL</div>
                                        <div class="fw-bold" style="font-size: 1.18rem;">98,4%</div>
                                        <div style="font-size: 0.58rem; opacity: 0.9;">Penduduk Indonesia terlindungi</div>
                                    </div>

                                    <!-- Grafik pertumbuhan ringkas -->
                                    <div class="p-2 rounded-3 border bg-light">
                                        <div class="d-flex justify-content-between align-items-center mb-2" style="font-size: 0.6rem;">
                                            <span class="fw-semibold text-dark">Tren Layanan Digital</span>
                                            <span class="text-success fw-bold">+14,8%</span>
                                        </div>
                                        <div class="d-flex align-items-end justify-content-between gap-1 px-1" style="height: 84px;">
                                            <span style="width: 11%; height: 32%; background: #cbd5e1; border-radius: 3px;"></span>
                                            <span style="width: 11%; height: 45%; background: #93c5fd; border-radius: 3px;"></span>
                                            <span style="width: 11%; height: 40%; background: #93c5fd; border-radius: 3px;"></span>
                                            <span style="width: 11%; height: 62%; background: #3b82f6; border-radius: 3px;"></span>
                                            <span style="width: 11%; height: 55%; background: #34d399; border-radius: 3px;"></span>
                                            <span style="width: 11%; height: 78%; background: #0f766e; border-radius: 3px;"></span>
                                            <span style="width: 11%; height: 95%; background: #1a4f85; border-radius: 3px;"></span>
                                        </div>
                                    </div>

                                    <!-- 3 Baris Menu Ringkas -->
                                    <div class="border-top pt-2 d-flex flex-column gap-2" style="font-size: 0.64rem;">
                                        <div class="d-flex justify-content-between">
                                            <span class="text-muted">Mitra Faskes</span>
                                            <strong class="text-dark"><?= $totalFaskes > 0 ? number_format($totalFaskes) . '+ Terdaftar' : '27.000+ Nasional' ?></strong>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <span class="text-muted">Care Center</span>
                                            <strong class="text-primary">165 (24 Jam)</strong>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <span class="text-muted">PANDAWA WA</span>
                                            <strong class="text-dark">0811-8165-165</strong>
                                        </div>
                                    </div>

                                    <div class="ip17-home-bar"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2. PROFIL KELEMBAGAAN & MANDAT KONSTITUSIONAL -->
<section class="ed-section bg-white">
    <div class="ed-container">
        <div class="row g-5">
            <div class="col-lg-4">
                <div class="ed-kicker">Profil Kelembagaan</div>
                <h2 class="ed-h2">Mandat Negara untuk Perlindungan Kesehatan Semesta</h2>
            </div>
            <div class="col-lg-8">
                <p class="ed-lead mb-3">
                    <strong>BPJS Kesehatan (Badan Penyelenggara Jaminan Sosial Kesehatan)</strong> adalah badan hukum publik nirlaba yang dibentuk berdasarkan Undang-Undang Nomor 24 Tahun 2011 dan bertanggung jawab langsung kepada Presiden Republik Indonesia. Mulai beroperasi penuh pada 1 Januari 2014, BPJS Kesehatan menyelenggarakan Program <strong>Jaminan Kesehatan Nasional – Kartu Indonesia Sehat (JKN-KIS)</strong> sebagai wujud amanah Pasal 28H ayat (3) dan Pasal 34 ayat (2) UUD 1945.
                </p>
                <p class="ed-body mb-3">
                    Sistem JKN-KIS dijalankan dengan prinsip gotong royong: iuran peserta yang berada dalam kondisi sehat dan mampu menopang pembiayaan layanan medis peserta lain yang sedang membutuhkan perawatan. Dengan mekanisme ini, risiko biaya kesehatan katastropik tidak lagi menjadi beban finansial mendadak bagi keluarga Indonesia.
                </p>
                <p class="ed-body mb-0">
                    Dalam satu dekade terakhir, cakupan perlindungan terus meluas melampaui sembilan puluh delapan persen penduduk. Fokus penyelenggaraan kini bertumpu pada <strong>Transformasi Mutu Layanan</strong>—memastikan pelayanan di Puskesmas, klinik, maupun rumah sakit berlangsung mudah, cepat, dan setara tanpa pembedaan perlakuan antar-segmen kepesertaan.
                </p>
            </div>
        </div>

        <div class="ed-stat-strip">
            <div class="ed-stat-cell">
                <div class="ed-stat-num">284+ Juta</div>
                <div class="ed-stat-lbl">Peserta terlindungi di seluruh Indonesia</div>
            </div>
            <div class="ed-stat-cell">
                <div class="ed-stat-num"><?= $totalFaskes > 0 ? number_format($totalFaskes) : '27.000+' ?></div>
                <div class="ed-stat-lbl">Fasilitas kesehatan mitra terdata di portal</div>
            </div>
            <div class="ed-stat-cell">
                <div class="ed-stat-num"><?= $totalCabang > 0 ? number_format($totalCabang) : '126' ?></div>
                <div class="ed-stat-lbl">Kantor cabang pengelola wilayah</div>
            </div>
            <div class="ed-stat-cell">
                <div class="ed-stat-num">165</div>
                <div class="ed-stat-lbl">Care Center resmi beroperasi 24 jam</div>
            </div>
        </div>
    </div>
</section>

<!-- 3. TUGAS & WEWENANG (UU NO. 24 TAHUN 2011) -->
<section class="ed-section bg-light border-top border-bottom">
    <div class="ed-container">
        <div class="mb-4" style="max-width: 680px;">
            <div class="ed-kicker">Dasar Kewenangan</div>
            <h2 class="ed-h2">Tugas dan Wewenang Berdasarkan UU No. 24 Tahun 2011</h2>
            <p class="ed-body mb-0">Pasal 10 dan Pasal 11 Undang-Undang BPJS menetapkan batas tugas serta kewenangan hukum BPJS Kesehatan sebagai penyelenggara jaminan sosial nasional.</p>
        </div>

        <div class="row g-5 mt-1">
            <div class="col-lg-6">
                <h3 class="h6 fw-bold text-uppercase mb-3" style="letter-spacing: 0.06em; color: #1a4f85;">Tugas Utama</h3>
                <ul class="ed-list">
                    <?php foreach ($tugasBpjs as $i => $t): ?>
                        <li>
                            <span class="ed-list-idx"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
                            <span><?= esc($t) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="col-lg-6">
                <h3 class="h6 fw-bold text-uppercase mb-3" style="letter-spacing: 0.06em; color: #1a4f85;">Wewenang Hukum</h3>
                <ul class="ed-list">
                    <?php foreach ($wewenangBpjs as $i => $w): ?>
                        <li>
                            <span class="ed-list-idx"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
                            <span><?= esc($w) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- 4. VISI, MISI & BUDAYA KERJA -->
<section class="ed-section bg-white">
    <div class="ed-container">
        <div class="row g-5 pb-5 border-bottom">
            <div class="col-lg-5">
                <div class="ed-kicker">Visi Organisasi</div>
                <blockquote class="mb-3 fw-bold text-dark" style="font-size: 1.32rem; line-height: 1.5; letter-spacing: -0.015em;">
                    &ldquo;Menjadi badan penyelenggara yang dinamis, akuntabel, dan tepercaya untuk mewujudkan jaminan kesehatan yang berkualitas, berkelanjutan, berkeadilan, dan inklusif.&rdquo;
                </blockquote>
                <p class="ed-body mb-0">
                    Visi ini menjadi acuan arah kebijakan jangka panjang agar Dana Jaminan Sosial tetap sehat sekaligus memperluas kenyamanan akses peserta.
                </p>
            </div>
            <div class="col-lg-7">
                <div class="ed-kicker">Misi Penyelenggaraan</div>
                <ul class="ed-list">
                    <li><span class="ed-list-idx">01</span><span>Meningkatkan kualitas layanan yang berkeadilan kepada peserta melalui proses kerja yang ringkas, terukur, dan terintegrasi secara digital.</span></li>
                    <li><span class="ed-list-idx">02</span><span>Memperluas cakupan kepesertaan Program JKN secara menyeluruh bersama Pemerintah Pusat, Pemerintah Daerah, dan badan usaha.</span></li>
                    <li><span class="ed-list-idx">03</span><span>Menjaga kesinambungan finansial Dana Jaminan Sosial Kesehatan melalui pengelolaan dana amanat yang transparan dan hati-hati.</span></li>
                    <li><span class="ed-list-idx">04</span><span>Memperkuat kemitraan strategis dengan fasilitas kesehatan tingkat pertama dan rujukan demi mutu klinis yang konsisten.</span></li>
                    <li><span class="ed-list-idx">05</span><span>Membangun sumber daya manusia yang berintegritas, adaptif, dan berkomitmen penuh pada layanan tanpa gratifikasi.</span></li>
                </ul>
            </div>
        </div>

        <div class="pt-5">
            <div class="ed-kicker">Tata Nilai</div>
            <h2 class="ed-h2 mb-4">Empat Nilai Budaya Kerja</h2>
            <div class="row g-4">
                <?php foreach ($tataNilai as $tn): ?>
                    <div class="col-md-6 col-lg-3">
                        <div class="pt-3 border-top border-2 border-dark h-100">
                            <div class="ed-num-tag"><?= esc($tn[0]) ?></div>
                            <h3 class="h6 fw-bold text-dark mb-2"><?= esc($tn[1]) ?></h3>
                            <p class="ed-body mb-0" style="font-size: 0.87rem;"><?= esc($tn[2]) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- 5. SEJARAH TRANSFORMASI (1968 - KINI) -->
<section class="ed-section bg-light border-top border-bottom">
    <div class="ed-container">
        <div class="row g-5">
            <div class="col-lg-4">
                <div class="ed-kicker">Linimasa Sejarah</div>
                <h2 class="ed-h2">Lebih dari Lima Dekade Transformasi</h2>
                <p class="ed-body mb-4">
                    Jaminan kesehatan nasional tidak lahir dalam semalam. Ia tumbuh bertahap sejak 1968 dari skema pemeliharaan kesehatan aparatur negara hingga menjadi sistem jaminan semesta bagi seluruh warga.
                </p>
                <div class="p-3 bg-white border rounded-3 small">
                    <div class="fw-bold text-dark mb-2">Landasan Peraturan Pokok</div>
                    <div class="text-muted lh-lg">
                        &bull; UUD 1945 Pasal 28H &amp; Pasal 34<br>
                        &bull; UU No. 40 Tahun 2004 (SJSN)<br>
                        &bull; UU No. 24 Tahun 2011 (BPJS)<br>
                        &bull; Perpres No. 82 Tahun 2018<br>
                        &bull; Perpres No. 59 Tahun 2024
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <?php foreach ($timeline as $tl): ?>
                    <div class="ed-tl-row">
                        <div class="ed-tl-year"><?= esc($tl[0]) ?></div>
                        <div>
                            <h3 class="h6 fw-bold text-dark mb-1"><?= esc($tl[1]) ?></h3>
                            <p class="ed-body mb-0" style="font-size: 0.89rem;"><?= esc($tl[2]) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- 6. STRUKTUR ORGANISASI & MEKANISME PENGAWASAN -->
<section class="ed-section bg-white">
    <div class="ed-container">
        <div class="row g-5">
            <div class="col-lg-6">
                <div class="ed-kicker">Kelembagaan</div>
                <h2 class="ed-h2">Struktur Organisasi &amp; Cakupan Wilayah</h2>
                <p class="ed-body mb-3">
                    Sesuai amanah UU No. 24 Tahun 2011, organ BPJS Kesehatan terdiri atas <strong>Dewan Pengawas</strong> dan <strong>Direksi</strong> yang diangkat oleh Presiden RI untuk masa jabatan lima tahun. Dewan Pengawas menjalankan fungsi pengawasan kebijakan serta kinerja pengelolaan dana, sementara Direksi bertanggung jawab atas operasional penyelenggaraan program sehari-hari.
                </p>
                <p class="ed-body mb-0">
                    Untuk menjangkau seluruh kepulauan Indonesia, struktur operasional terbagi berjenjang mulai dari <strong>Kantor Pusat</strong> di Jakarta, <strong>12 Kedeputian Wilayah</strong>, lebih dari seratus <strong>Kantor Cabang</strong>, hingga ratusan <strong>Kantor Kabupaten/Kota</strong> yang bersinergi langsung dengan dinas kesehatan serta fasilitas medis setempat.
                </p>
            </div>
            <div class="col-lg-6">
                <div class="ed-kicker">Akuntabilitas Publik</div>
                <h2 class="ed-h2">Pengawasan Berlapis Dana Amanat</h2>
                <p class="ed-body mb-3">
                    Dana Jaminan Sosial (DJS) Kesehatan dipisahkan secara tegas dari aset badan penyelenggara. Pengelolaan dana tersebut diawasi secara internal oleh Satuan Pengawas Internal dan Komite Audit, serta diawasi secara eksternal oleh beberapa lembaga independen negara:
                </p>
                <ul class="ed-list">
                    <li><span class="ed-list-idx">01</span><span><strong>DJSN (Dewan Jaminan Sosial Nasional):</strong> Memantau dan mengevaluasi penyelenggaraan program jaminan sosial nasional.</span></li>
                    <li><span class="ed-list-idx">02</span><span><strong>OJK (Otoritas Jasa Keuangan):</strong> Mengawasi aspek kesehatan keuangan, aktuaria, dan tata kelola investasi DJS.</span></li>
                    <li><span class="ed-list-idx">03</span><span><strong>BPK RI &amp; KAP Independen:</strong> Melaksanakan audit laporan keuangan tahunan secara berkala dengan publikasi opini audit terbuka.</span></li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- 7. SEMBILAN PRINSIP PENYELENGGARAAN SJSN -->
<section class="ed-section bg-light border-top border-bottom">
    <div class="ed-container">
        <div class="mb-4" style="max-width: 660px;">
            <div class="ed-kicker">Prinsip Operasional</div>
            <h2 class="ed-h2">Sembilan Prinsip Jaminan Sosial Nasional</h2>
            <p class="ed-body mb-0">Seluruh keputusan operasional, penetapan manfaat, dan pengelolaan iuran berpijak pada sembilan prinsip dasar berikut.</p>
        </div>

        <div class="ed-hairline-grid">
            <?php foreach ($prinsipSjsn as $idx => $pr): ?>
                <div class="ed-hairline-cell">
                    <div class="ed-num-tag"><?= str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) ?></div>
                    <h3 class="h6 fw-bold text-dark mb-2"><?= esc($pr[0]) ?></h3>
                    <p class="ed-body mb-0" style="font-size: 0.87rem;"><?= esc($pr[1]) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 8. SEGMEN KEPESERTAAN & ALUR PELAYANAN BERJENJANG -->
<section class="ed-section bg-white">
    <div class="ed-container">
        <div class="mb-4" style="max-width: 720px;">
            <div class="ed-kicker">Kepesertaan &amp; Manfaat</div>
            <h2 class="ed-h2">Segmen Peserta dan Sistem Rujukan Berjenjang</h2>
            <p class="ed-body mb-0">Setiap penduduk terdaftar dalam salah satu segmen kepesertaan berikut dan berhak memperoleh pelayanan kesehatan promotif, preventif, kuratif, hingga rehabilitatif sesuai indikasi medis.</p>
        </div>

        <div class="table-responsive mb-5">
            <table class="ed-table">
                <thead>
                    <tr>
                        <th style="width: 28%;">Segmen Kepesertaan</th>
                        <th style="width: 38%;">Cakupan Peserta</th>
                        <th>Skema Pembiayaan Iuran</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($segmenPeserta as $sg): ?>
                        <tr>
                            <td class="fw-bold text-dark"><?= esc($sg[0]) ?></td>
                            <td><?= esc($sg[1]) ?></td>
                            <td><?= esc($sg[2]) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="row g-4 pt-2">
            <div class="col-md-4">
                <div class="p-4 border rounded-3 h-100 bg-light">
                    <div class="ed-num-tag">TAHAP 01 &bull; FKTP</div>
                    <h3 class="h6 fw-bold text-dark mb-2">Fasilitas Kesehatan Tingkat Pertama</h3>
                    <p class="ed-body mb-0" style="font-size: 0.87rem;">Peserta memulai pemeriksaan medis di Puskesmas, Klinik Pratama, atau Dokter Praktik Perorangan terdaftar sebagai kontak layanan pertama.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 border rounded-3 h-100 bg-light">
                    <div class="ed-num-tag">TAHAP 02 &bull; FKRTL</div>
                    <h3 class="h6 fw-bold text-dark mb-2">Rujukan Berjenjang ke Rumah Sakit</h3>
                    <p class="ed-body mb-0" style="font-size: 0.87rem;">Apabila diperlukan penanganan dokter spesialis atau pemeriksaan penunjang lanjutan, dokter FKTP menerbitkan surat rujukan berjenjang ke Rumah Sakit mitra.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 border rounded-3 h-100 bg-light">
                    <div class="ed-num-tag">KONDISI KHUSUS &bull; IGD</div>
                    <h3 class="h6 fw-bold text-dark mb-2">Penanganan Gawat Darurat</h3>
                    <p class="ed-body mb-0" style="font-size: 0.87rem;">Dalam keadaan gawat darurat medis, peserta dapat langsung memperoleh penanganan di Instalasi Gawat Darurat (IGD) rumah sakit terdekat tanpa surat rujukan.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 9. TATA KELOLA, SERTIFIKASI ISO & ANTI-GRATIFIKASI -->
<section class="ed-section bg-light border-top border-bottom">
    <div class="ed-container">
        <div class="row g-4 align-items-end mb-4">
            <div class="col-lg-7">
                <div class="ed-kicker">Tata Kelola &amp; Kepatuhan</div>
                <h2 class="ed-h2 mb-2">Sertifikasi Internasional &amp; Komitmen Tanpa Gratifikasi</h2>
                <p class="ed-body mb-0">Standar operasional BPJS Kesehatan diaudit secara berkala untuk menjaga mutu pelayanan, keamanan data pribadi, serta integritas antikorupsi.</p>
            </div>
            <div class="col-lg-5 text-lg-end">
                <a href="<?= base_url('informasi-publik/good-governance') ?>" class="btn btn-outline-dark btn-sm rounded-pill px-4 fw-semibold me-2 mb-2">Good Governance</a>
                <a href="<?= base_url('pengaduan?kategori=' . urlencode('Whistleblowing System')) ?>" class="btn btn-outline-danger btn-sm rounded-pill px-4 fw-semibold mb-2">Whistleblowing System</a>
            </div>
        </div>

        <div class="row g-3">
            <?php foreach ($isoList as $iso): ?>
                <div class="col-md-6 col-lg-3">
                    <div class="p-4 bg-white border rounded-3 h-100">
                        <div class="fw-bold text-primary mb-1" style="font-size: 0.84rem;"><?= esc($iso[0]) ?></div>
                        <h3 class="h6 fw-bold text-dark mb-2"><?= esc($iso[1]) ?></h3>
                        <p class="ed-body mb-0" style="font-size: 0.85rem;"><?= esc($iso[2]) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 10. JARINGAN KANTOR CABANG & KONTAK RESMI -->
<section class="ed-section bg-white">
    <div class="ed-container">
        <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">
            <div>
                <div class="ed-kicker">Jaringan Wilayah</div>
                <h2 class="ed-h2 mb-1">Kantor Cabang Terhubung di Portal</h2>
                <p class="ed-body mb-0">Daftar kantor cabang pengelola kepesertaan yang aktif melayani verifikasi dan administrasi peserta.</p>
            </div>
            <a href="<?= base_url('layanan/alamat-bpjs') ?>" class="btn btn-dark btn-sm rounded-pill px-4 fw-semibold">
                Direktori Kedeputian Wilayah I–XII &rarr;
            </a>
        </div>

        <?php if (!empty($cabangList)): ?>
            <div class="row g-3 mb-5">
                <?php foreach (array_slice($cabangList, 0, 9) as $cb): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="p-3 bg-light border rounded-3 h-100">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                <h3 class="h6 fw-bold text-dark mb-0" style="font-size: 0.92rem;"><?= esc((string) ($cb['nama_cabang'] ?? 'Kantor Cabang')) ?></h3>
                                <span class="badge bg-white text-dark border"><?= esc((string) ($cb['kode_cabang'] ?? 'KC')) ?></span>
                            </div>
                            <div class="small text-muted mb-1"><?= esc((string) ($cb['kanwil'] ?? 'Kantor Cabang BPJS Kesehatan')) ?></div>
                            <?php if (!empty($cb['alamat_cabang'])): ?>
                                <div class="text-muted" style="font-size: 0.78rem;"><?= esc((string) $cb['alamat_cabang']) ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Ringkasan Alamat Pusat & Kanal Bantuan -->
        <div class="p-4 p-md-5 rounded-4 border" style="background: #0f172a; color: #ffffff;">
            <div class="row g-4 align-items-center">
                <div class="col-lg-7">
                    <div class="text-uppercase fw-bold mb-2" style="font-size: 0.72rem; letter-spacing: 0.1em; color: #93c5fd;">Kantor Pusat &amp; Kanal Layanan</div>
                    <h3 class="h4 fw-bold mb-2">BPJS Kesehatan Republik Indonesia</h3>
                    <p class="small mb-2" style="color: #cbd5e1; line-height: 1.7;">
                        Jl. Letjen Suprapto Kav. 20 No. 14, Cempaka Putih, Jakarta Pusat 10510.<br>
                        Care Center 24 Jam: <strong class="text-white">165</strong> &nbsp;&bull;&nbsp; PANDAWA WhatsApp: <strong class="text-white">0811-8165-165</strong>
                    </p>
                </div>
                <div class="col-lg-5 text-lg-end">
                    <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                        <a href="<?= base_url('pengaduan') ?>" class="btn btn-light text-dark rounded-pill px-4 fw-semibold btn-sm py-2">Layanan Pengaduan</a>
                        <a href="<?= base_url('faskes') ?>" class="btn btn-outline-light rounded-pill px-4 fw-semibold btn-sm py-2">Cari Faskes Mitra</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>