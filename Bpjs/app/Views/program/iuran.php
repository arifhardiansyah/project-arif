<?php
$activeTab = (string) ($active_tab ?? 'pbpu-bp');
$bannerUrl = (string) ($banner_url ?? base_url('assets/images/banner-peserta.png'));
$kelasList = isset($kelas) && is_array($kelas) ? $kelas : [];

if (empty($kelasList)) {
    $kelasList = [
        ['kelas_rawat' => '1', 'iuran_perbulan' => 150000],
        ['kelas_rawat' => '2', 'iuran_perbulan' => 100000],
        ['kelas_rawat' => '3', 'iuran_perbulan' => 35000],
    ];
}
?>
<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<style>
    /* Navbar transparan di atas banner terang, font hitam/gelap, putih blur saat di-scroll */
    .navbar-transparent {
        position: fixed !important;
        top: 0;
        left: 0;
        right: 0;
        width: 100%;
        z-index: 1030;
        background: transparent !important;
        box-shadow: none !important;
        transition: background-color 0.25s ease, box-shadow 0.25s ease, backdrop-filter 0.25s ease;
    }
    .navbar-transparent.scrolled {
        background: rgba(255, 255, 255, 0.95) !important;
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        box-shadow: 0 4px 18px rgba(15, 23, 42, 0.08) !important;
    }
    .navbar-transparent .nav-link,
    .navbar-transparent .nav-lang-link,
    .navbar-transparent .navbar-toggler {
        color: #1e293b !important;
        text-shadow: 0 1px 6px rgba(255, 255, 255, 0.85);
    }
    .navbar-transparent.scrolled .nav-link,
    .navbar-transparent.scrolled .nav-lang-link {
        text-shadow: none;
    }

    /* Cegah tombol navbar menyala biru terus sebelum diarahkan kursor */
    .navbar-transparent .nav-link:not(:hover):not(:focus-visible),
    .navbar-transparent .nav-link.show:not(:hover):not(:focus-visible),
    .navbar-transparent .nav-link.active:not(:hover):not(:focus-visible) {
        color: #1e293b !important;
        background: transparent !important;
    }
    .navbar-transparent .nav-link:hover,
    .navbar-transparent .nav-link:focus-visible {
        color: #16467e !important;
        background: transparent !important;
    }

    .navbar-transparent .search-input-custom {
        color: #1e293b !important;
        border-color: rgba(30, 41, 59, 0.35) !important;
        background: rgba(255, 255, 255, 0.45) !important;
    }
    .navbar-transparent .search-input-custom::placeholder {
        color: #475569 !important;
    }
    .navbar-transparent ul.bpjs-dropdown-menu {
        background: rgba(255, 255, 255, 0.96) !important;
        backdrop-filter: blur(10px);
        border: 1px solid #e2e8f0 !important;
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.1) !important;
        padding: 0.45rem 0 !important;
    }
    .navbar-transparent ul.bpjs-dropdown-menu .dropdown-item {
        color: #1e293b !important;
        background: transparent !important;
        text-shadow: none !important;
    }
    .navbar-transparent ul.bpjs-dropdown-menu .dropdown-item:hover,
    .navbar-transparent ul.bpjs-dropdown-menu .dropdown-item:focus-visible {
        background: #f1f5f9 !important;
        color: #16467e !important;
    }
    .navbar-transparent .dropdown-menu a.text-danger,
    .navbar-transparent .dropdown-menu a[href$="/logout"] {
        color: #dc2626 !important;
    }

    /* Hero Banner Iuran dengan Gradasi Putih ke Kanan */
    .jk-hero {
        position: relative;
        min-height: 410px;
        padding-top: 84px;
        background-color: #ffffff;
        overflow: hidden;
        border-bottom: 1px solid #eef2f7;
        display: flex;
        align-items: center;
    }
    .jk-hero-bg {
        position: absolute;
        inset: 0;
        background-position: right center;
        background-size: cover;
        background-repeat: no-repeat;
        z-index: 1;
    }
    .jk-hero-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(90deg,
            #ffffff 0%,
            #ffffff 24%,
            rgba(255, 255, 255, 0.86) 38%,
            rgba(255, 255, 255, 0.18) 56%,
            rgba(255, 255, 255, 0) 74%
        );
        z-index: 2;
    }
    .jk-hero-content {
        position: relative;
        z-index: 3;
        padding: 56px 0;
    }
    .jk-hero-title {
        color: #16467e;
        font-size: 2.35rem;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin-bottom: 8px;
    }
    .jk-breadcrumb {
        font-size: 0.88rem;
        color: #475569;
        margin-bottom: 0;
    }
    .jk-breadcrumb a {
        color: #16467e;
        text-decoration: none;
        font-weight: 600;
    }
    .jk-breadcrumb a:hover {
        text-decoration: underline;
    }

    /* Segmented Pill Tabs */
    .jk-section {
        background-color: #f8fafd;
        padding: 46px 0 76px;
        min-height: 58vh;
    }
    .jk-tabs-shell {
        display: inline-flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 8px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 999px;
        padding: 6px;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
    }
    .jk-tab-btn {
        border: none;
        border-radius: 999px;
        padding: 10px 22px;
        font-size: 0.9rem;
        font-weight: 500;
        color: #475569;
        background: #e9edf5;
        transition: all 0.2s ease;
        cursor: pointer;
    }
    .jk-tab-btn:hover {
        background: #dde4f0;
        color: #16467e;
    }
    .jk-tab-btn.active {
        background: #16467e;
        color: #ffffff;
        font-weight: 700;
        box-shadow: 0 4px 12px rgba(22, 70, 126, 0.22);
    }

    /* Kartu Accordion Bersih */
    .jk-accordion .accordion-item {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px !important;
        margin-bottom: 12px;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.02);
    }
    .jk-accordion .accordion-button {
        background: #ffffff;
        color: #1e293b;
        font-weight: 700;
        font-size: 1.05rem;
        padding: 18px 24px;
        box-shadow: none !important;
    }
    .jk-accordion .accordion-button:not(.collapsed) {
        color: #0f172a;
        background: #ffffff;
        border-bottom: 1px solid #eef2f7;
    }
    .jk-accordion .accordion-button::after {
        background-size: 0.9rem;
        width: 0.9rem;
        height: 0.9rem;
    }
    .jk-accordion .accordion-body {
        padding: 20px 24px 24px;
        color: #334155;
        font-size: 0.94rem;
        line-height: 1.75;
    }
    .jk-sub-title {
        font-size: 0.95rem;
        font-weight: 700;
        color: #1e293b;
        margin-top: 18px;
        margin-bottom: 8px;
    }
    .jk-callout {
        background: #f1f6fc;
        border-left: 4px solid #16467e;
        border-radius: 8px;
        padding: 14px 18px;
        font-size: 0.9rem;
        color: #1e293b;
    }
    .jk-tariff-table th {
        background-color: #f8fafc;
        color: #16467e;
        font-size: 0.85rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        padding: 12px 16px;
        border-bottom: 1px solid #e2e8f0;
    }
    .jk-tariff-table td {
        padding: 14px 16px;
        vertical-align: middle;
        border-color: #eef2f7;
    }
    .jk-price-tag {
        color: #16467e;
        font-weight: 800;
        font-size: 1.02rem;
    }

    @media (max-width: 767.98px) {
        .jk-hero {
            min-height: 300px;
            padding-top: 76px;
        }
        .jk-hero-overlay {
            background: rgba(255, 255, 255, 0.88);
        }
        .jk-tabs-shell {
            border-radius: 18px;
            width: 100%;
        }
        .jk-tab-btn {
            flex: 1 1 auto;
            text-align: center;
            padding: 9px 14px;
            font-size: 0.84rem;
        }
    }
</style>

<!-- 1. Hero Banner Iuran -->
<section class="jk-hero" aria-label="Header Halaman Iuran Jaminan Kesehatan">
    <div class="jk-hero-bg" style="background-image: url('<?= esc($bannerUrl) ?>');"></div>
    <div class="jk-hero-overlay"></div>
    <div class="container jk-hero-content">
        <h1 class="jk-hero-title">Iuran</h1>
        <nav aria-label="Breadcrumb">
            <p class="jk-breadcrumb">
                <a href="<?= base_url('/') ?>">Beranda</a>
                <span class="mx-1" aria-hidden="true">/</span>
                <span>Jaminan Kesehatan</span>
                <span class="mx-1" aria-hidden="true">/</span>
                <span class="fw-semibold text-dark">Iuran</span>
            </p>
        </nav>
    </div>
</section>

<!-- 2. Tab Kategori Iuran & Accordion Detail -->
<section class="jk-section">
    <div class="container">
        <!-- Segmented Pill Tabs -->
        <div class="text-center mb-4 pb-2">
            <div class="jk-tabs-shell" role="tablist" aria-label="Kategori Iuran Jaminan Kesehatan">
                <button type="button"
                        class="jk-tab-btn <?= $activeTab === 'pbpu-bp' ? 'active' : '' ?>"
                        id="tab-pbpu-bp"
                        data-bs-toggle="tab"
                        data-bs-target="#pane-pbpu-bp"
                        data-tab-slug="pbpu-bp"
                        role="tab"
                        aria-controls="pane-pbpu-bp"
                        aria-selected="<?= $activeTab === 'pbpu-bp' ? 'true' : 'false' ?>">
                    PBPU &amp; Bukan Pekerja (Mandiri)
                </button>

                <button type="button"
                        class="jk-tab-btn <?= $activeTab === 'ppu' ? 'active' : '' ?>"
                        id="tab-ppu"
                        data-bs-toggle="tab"
                        data-bs-target="#pane-ppu"
                        data-tab-slug="ppu"
                        role="tab"
                        aria-controls="pane-ppu"
                        aria-selected="<?= $activeTab === 'ppu' ? 'true' : 'false' ?>">
                    Pekerja Penerima Upah (PPU)
                </button>

                <button type="button"
                        class="jk-tab-btn <?= $activeTab === 'pbi' ? 'active' : '' ?>"
                        id="tab-pbi"
                        data-bs-toggle="tab"
                        data-bs-target="#pane-pbi"
                        data-tab-slug="pbi"
                        role="tab"
                        aria-controls="pane-pbi"
                        aria-selected="<?= $activeTab === 'pbi' ? 'true' : 'false' ?>">
                    Penerima Bantuan Iuran (PBI)
                </button>

                <button type="button"
                        class="jk-tab-btn <?= $activeTab === 'pembayaran-denda' ? 'active' : '' ?>"
                        id="tab-pembayaran-denda"
                        data-bs-toggle="tab"
                        data-bs-target="#pane-pembayaran-denda"
                        data-tab-slug="pembayaran-denda"
                        role="tab"
                        aria-controls="pane-pembayaran-denda"
                        aria-selected="<?= $activeTab === 'pembayaran-denda' ? 'true' : 'false' ?>">
                    Pembayaran &amp; Denda Layanan
                </button>
            </div>
        </div>

        <!-- Isi Masing-Masing Tab -->
        <div class="tab-content" id="iuranTabContent">

            <!-- TAB 1: PBPU & BUKAN PEKERJA (MANDIRI) -->
            <div class="tab-pane fade <?= $activeTab === 'pbpu-bp' ? 'show active' : '' ?>" id="pane-pbpu-bp" role="tabpanel" aria-labelledby="tab-pbpu-bp">
                <div class="accordion jk-accordion" id="accPbpuIuran">
                    <!-- Item 1: Besaran Iuran PBPU & BP -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headTarifMandiri">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#colTarifMandiri" aria-expanded="true" aria-controls="colTarifMandiri">
                                Besaran Iuran Peserta PBPU &amp; Bukan Pekerja
                            </button>
                        </h2>
                        <div id="colTarifMandiri" class="accordion-collapse collapse show" aria-labelledby="headTarifMandiri" data-bs-parent="#accPbpuIuran">
                            <div class="accordion-body">
                                <p class="mb-3">
                                    Peserta Pekerja Bukan Penerima Upah (PBPU) dan Bukan Pekerja (BP) membayar iuran setiap bulan sesuai kelas manfaat ruang perawatan yang dipilih untuk seluruh anggota keluarga dalam satu Kartu Keluarga:
                                </p>

                                <div class="table-responsive rounded-3 border mb-3">
                                    <table class="table jk-tariff-table mb-0">
                                        <thead>
                                            <tr>
                                                <th>Kelas Perawatan</th>
                                                <th>Iuran per Orang / Bulan</th>
                                                <th>Keterangan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($kelasList as $item): ?>
                                                <?php
                                                $kelasNama = strtoupper(trim((string) ($item['kelas_rawat'] ?? '')));
                                                $nominal   = (int) ($item['iuran_perbulan'] ?? 0);
                                                $ket       = 'Hak manfaat ruang perawatan Kelas ' . $kelasNama . ' di fasilitas kesehatan mitra.';
                                                if ($kelasNama === '3' || $kelasNama === 'III') {
                                                    $ket = 'Besaran iuran Rp 42.000 dengan bantuan iuran pemerintah Rp 7.000, sehingga peserta membayar Rp 35.000 per orang/bulan.';
                                                }
                                                ?>
                                                <tr>
                                                    <td class="fw-bold text-dark">Kelas <?= esc($kelasNama) ?></td>
                                                    <td><span class="jk-price-tag">Rp <?= number_format($nominal, 0, ',', '.') ?></span></td>
                                                    <td class="text-secondary small"><?= esc($ket) ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>

                                <div class="jk-callout d-flex flex-wrap align-items-center justify-content-between gap-2">
                                    <span>Ingin mendaftar kepesertaan atau melihat tagihan Virtual Account Anda?</span>
                                    <div class="d-flex gap-2 flex-wrap">
                                        <a href="<?= base_url('dashboard/pendaftaran-jkn') ?>" class="btn btn-sm rounded-pill px-3 fw-semibold text-white" style="background-color: #16467e;">
                                            Daftar JKN-KIS
                                        </a>
                                        <a href="<?= base_url('dashboard/iuran') ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold">
                                            Cek &amp; Bayar Iuran
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Item 2: Veteran & Perintis Kemerdekaan -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headVeteran">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#colVeteran" aria-expanded="false" aria-controls="colVeteran">
                                Iuran Veteran, Perintis Kemerdekaan &amp; Keluarga
                            </button>
                        </h2>
                        <div id="colVeteran" class="accordion-collapse collapse" aria-labelledby="headVeteran" data-bs-parent="#accPbpuIuran">
                            <div class="accordion-body">
                                <p class="mb-0">
                                    Iuran Jaminan Kesehatan bagi Veteran, Perintis Kemerdekaan, serta janda, duda, atau anak yatim piatu dari Veteran atau Perintis Kemerdekaan ditetapkan sebesar <strong>5% dari 45% gaji pokok Pegawai Negeri Sipil golongan ruang III/a dengan masa kerja 14 tahun</strong> per bulan, dan dibayar seluruhnya oleh Pemerintah.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 2: PEKERJA PENERIMA UPAH (PPU) -->
            <div class="tab-pane fade <?= $activeTab === 'ppu' ? 'show active' : '' ?>" id="pane-ppu" role="tabpanel" aria-labelledby="tab-ppu">
                <div class="accordion jk-accordion" id="accPpuIuran">
                    <!-- Item 1: PPU PN & PPU Badan Usaha -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headPpuTarif">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#colPpuTarif" aria-expanded="true" aria-controls="colPpuTarif">
                                Besaran Iuran Pekerja Penerima Upah (PPU)
                            </button>
                        </h2>
                        <div id="colPpuTarif" class="accordion-collapse collapse show" aria-labelledby="headPpuTarif" data-bs-parent="#accPpuIuran">
                            <div class="accordion-body">
                                <p class="mb-3">
                                    Iuran bagi peserta Pekerja Penerima Upah yang bekerja pada Lembaga Pemerintahan (PNS, anggota TNI, anggota Polri, pejabat negara, dan pegawai pemerintah non pegawai negeri) maupun pada Badan Usaha (BUMN, BUMD, dan Swasta) ditetapkan sebesar <strong>5% (lima persen) dari Gaji atau Upah per bulan</strong>, dengan rincian:
                                </p>
                                <ul class="mb-3">
                                    <li><strong>4% (empat persen)</strong> dibayar oleh Pemberi Kerja.</li>
                                    <li><strong>1% (satu persen)</strong> dibayar oleh Peserta (pekerja).</li>
                                </ul>

                                <h3 class="jk-sub-title">Batas Upah Perhitungan Iuran</h3>
                                <ul class="mb-0">
                                    <li><strong>Batas paling tinggi</strong> gaji atau upah per bulan yang digunakan sebagai dasar perhitungan iuran adalah sebesar <strong>Rp 12.000.000</strong>.</li>
                                    <li><strong>Batas paling rendah</strong> gaji atau upah per bulan yang digunakan adalah sebesar Upah Minimum Kabupaten/Kota (UMK) atau Upah Minimum Provinsi (UMP) setempat.</li>
                                    <li>Iuran tersebut mencakup peserta serta anggota keluarga inti (suami/istri sah dan maksimal 3 orang anak).</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Item 2: Anggota Keluarga Tambahan PPU -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headPpuTambahan">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#colPpuTambahan" aria-expanded="false" aria-controls="colPpuTambahan">
                                Iuran Keluarga Tambahan Peserta PPU
                            </button>
                        </h2>
                        <div id="colPpuTambahan" class="accordion-collapse collapse" aria-labelledby="headPpuTambahan" data-bs-parent="#accPpuIuran">
                            <div class="accordion-body">
                                <p class="mb-0">
                                    Untuk anggota keluarga tambahan peserta PPU yang terdiri atas <strong>anak ke-4 dan seterusnya, ayah, ibu, dan mertua</strong>, besaran iuran ditetapkan sebesar <strong>1% (satu persen) dari gaji atau upah per orang per bulan</strong> dan dibayar oleh pekerja penerima upah yang bersangkutan.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 3: PENERIMA BANTUAN IURAN (PBI) -->
            <div class="tab-pane fade <?= $activeTab === 'pbi' ? 'show active' : '' ?>" id="pane-pbi" role="tabpanel" aria-labelledby="tab-pbi">
                <div class="accordion jk-accordion" id="accPbiIuran">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headPbiTarif">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#colPbiTarif" aria-expanded="true" aria-controls="colPbiTarif">
                                Iuran Peserta PBI Jaminan Kesehatan &amp; PBPU Pemda
                            </button>
                        </h2>
                        <div id="colPbiTarif" class="accordion-collapse collapse show" aria-labelledby="headPbiTarif" data-bs-parent="#accPbiIuran">
                            <div class="accordion-body">
                                <ul class="mb-0">
                                    <li class="mb-2"><strong>Peserta PBI Jaminan Kesehatan:</strong> Besaran iuran sebesar <strong>Rp 42.000 per orang per bulan</strong> yang dibayar sepenuhnya oleh Pemerintah Pusat melalui APBN (peserta tidak dipungut iuran bulanan).</li>
                                    <li><strong>Penduduk yang Didaftarkan Pemerintah Daerah (PBPU Pemda):</strong> Iuran dibayarkan oleh Pemerintah Daerah provinsi dan/atau kabupaten/kota melalui APBD sesuai Perjanjian Kerja Sama (PKS) dengan BPJS Kesehatan untuk manfaat ruang perawatan Kelas III.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 4: PEMBAYARAN & DENDA LAYANAN -->
            <div class="tab-pane fade <?= $activeTab === 'pembayaran-denda' ? 'show active' : '' ?>" id="pane-pembayaran-denda" role="tabpanel" aria-labelledby="tab-pembayaran-denda">
                <div class="accordion jk-accordion" id="accBayarDenda">
                    <!-- Item 1: Ketentuan Pembayaran & Autodebit -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headBatasBayar">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#colBatasBayar" aria-expanded="true" aria-controls="colBatasBayar">
                                Batas Waktu Pembayaran &amp; Kanal Pembayaran
                            </button>
                        </h2>
                        <div id="colBatasBayar" class="accordion-collapse collapse show" aria-labelledby="headBatasBayar" data-bs-parent="#accBayarDenda">
                            <div class="accordion-body">
                                <ul class="mb-3">
                                    <li class="mb-2">Pembayaran iuran dilakukan <strong>paling lambat tanggal 10 (sepuluh) setiap bulan</strong>.</li>
                                    <li class="mb-2">Peserta PBPU dan BP diwajibkan mendaftarkan mekanisme <strong>Autodebit</strong> melalui bank mitra atau kanal pembayaran non-bank agar kepesertaan selalu aktif tanpa keterlambatan.</li>
                                    <li class="mb-0">Pembayaran dapat dilakukan melalui Virtual Account bank (BRI, BNI, Mandiri, BTN, BCA, BSI), ATM, Mobile/Internet Banking, gerai ritel modern, maupun loket PPOB resmi.</li>
                                </ul>
                                <div class="jk-callout d-flex flex-wrap align-items-center justify-content-between gap-2">
                                    <span>Memiliki tunggakan iuran? Gunakan fasilitas cicilan bertahap lewat <strong>Program REHAB</strong>.</span>
                                    <a href="<?= base_url('dashboard/rehab') ?>" class="btn btn-sm rounded-pill px-3 fw-semibold text-white" style="background-color: #16467e;">
                                        Simulasi Program REHAB
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Item 2: Ketentuan Denda Layanan -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headDenda">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#colDenda" aria-expanded="false" aria-controls="colDenda">
                                Ketentuan Denda Pelayanan Rawat Inap
                            </button>
                        </h2>
                        <div id="colDenda" class="accordion-collapse collapse" aria-labelledby="headDenda" data-bs-parent="#accBayarDenda">
                            <div class="accordion-body">
                                <p class="mb-2">
                                    Tidak ada denda keterlambatan pembayaran iuran bulanan secara langsung. Namun, status kepesertaan akan dinonaktifkan sementara apabila menunggak melewati batas waktu, dan peserta dikenakan <strong>Denda Pelayanan</strong> apabila dalam waktu <strong>45 (empat puluh lima) hari</strong> sejak status kepesertaan aktif kembali, peserta memperoleh pelayanan kesehatan rawat inap tingkat lanjutan:
                                </p>
                                <ul class="mb-0">
                                    <li>Besaran denda pelayanan adalah <strong>5% (lima persen) dari perkiraan biaya paket INA-CBG's berdasarkan diagnosa dan prosedur awal</strong> dikalikan jumlah bulan tertunggak.</li>
                                    <li>Jumlah bulan tertunggak yang diperhitungkan <strong>paling banyak 12 (dua belas) bulan</strong>.</li>
                                    <li>Besaran denda pelayanan <strong>paling tinggi sebesar Rp 30.000.000</strong>.</li>
                                    <li>Untuk peserta PPU, pembayaran denda pelayanan ditanggung oleh Pemberi Kerja.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('extra-js') ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const tabButtons = document.querySelectorAll('.jk-tab-btn[data-tab-slug]');
    tabButtons.forEach(function (btn) {
        btn.addEventListener('shown.bs.tab', function () {
            const slug = btn.getAttribute('data-tab-slug');
            if (!slug || !window.history || !window.history.replaceState) return;
            const url = new URL(window.location.href);
            url.searchParams.set('tab', slug);
            window.history.replaceState({}, '', url.toString());
        });
    });
});
</script>
<?= $this->endSection() ?>