<?php
$activeTab = (string) ($active_tab ?? 'fktp');
$bannerUrl = (string) ($banner_url ?? base_url('assets/images/banner-peserta.png'));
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

    /* Hero Banner Manfaat dengan Gradasi Putih ke Kanan */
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

<!-- 1. Hero Banner Manfaat -->
<section class="jk-hero" aria-label="Header Halaman Manfaat Jaminan Kesehatan">
    <div class="jk-hero-bg" style="background-image: url('<?= esc($bannerUrl) ?>');"></div>
    <div class="jk-hero-overlay"></div>
    <div class="container jk-hero-content">
        <h1 class="jk-hero-title">Manfaat</h1>
        <nav aria-label="Breadcrumb">
            <p class="jk-breadcrumb">
                <a href="<?= base_url('/') ?>">Beranda</a>
                <span class="mx-1" aria-hidden="true">/</span>
                <span>Jaminan Kesehatan</span>
                <span class="mx-1" aria-hidden="true">/</span>
                <span class="fw-semibold text-dark">Manfaat</span>
            </p>
        </nav>
    </div>
</section>

<!-- 2. Tab Kategori Manfaat & Accordion Detail -->
<section class="jk-section">
    <div class="container">
        <!-- Segmented Pill Tabs -->
        <div class="text-center mb-4 pb-2">
            <div class="jk-tabs-shell" role="tablist" aria-label="Kategori Manfaat Jaminan Kesehatan">
                <button type="button"
                        class="jk-tab-btn <?= $activeTab === 'fktp' ? 'active' : '' ?>"
                        id="tab-fktp"
                        data-bs-toggle="tab"
                        data-bs-target="#pane-fktp"
                        data-tab-slug="fktp"
                        role="tab"
                        aria-controls="pane-fktp"
                        aria-selected="<?= $activeTab === 'fktp' ? 'true' : 'false' ?>">
                    Pelayanan Tingkat Pertama (FKTP)
                </button>

                <button type="button"
                        class="jk-tab-btn <?= $activeTab === 'fkrtl' ? 'active' : '' ?>"
                        id="tab-fkrtl"
                        data-bs-toggle="tab"
                        data-bs-target="#pane-fkrtl"
                        data-tab-slug="fkrtl"
                        role="tab"
                        aria-controls="pane-fkrtl"
                        aria-selected="<?= $activeTab === 'fkrtl' ? 'true' : 'false' ?>">
                    Pelayanan Rujukan Lanjutan (FKRTL)
                </button>

                <button type="button"
                        class="jk-tab-btn <?= $activeTab === 'non-medis' ? 'active' : '' ?>"
                        id="tab-non-medis"
                        data-bs-toggle="tab"
                        data-bs-target="#pane-non-medis"
                        data-tab-slug="non-medis"
                        role="tab"
                        aria-controls="pane-non-medis"
                        aria-selected="<?= $activeTab === 'non-medis' ? 'true' : 'false' ?>">
                    Manfaat Non Medis
                </button>

                <button type="button"
                        class="jk-tab-btn <?= $activeTab === 'tidak-dijamin' ? 'active' : '' ?>"
                        id="tab-tidak-dijamin"
                        data-bs-toggle="tab"
                        data-bs-target="#pane-tidak-dijamin"
                        data-tab-slug="tidak-dijamin"
                        role="tab"
                        aria-controls="pane-tidak-dijamin"
                        aria-selected="<?= $activeTab === 'tidak-dijamin' ? 'true' : 'false' ?>">
                    Pelayanan Tidak Dijamin
                </button>
            </div>
        </div>

        <!-- Isi Masing-Masing Tab -->
        <div class="tab-content" id="manfaatTabContent">

            <!-- TAB 1: PELAYANAN TINGKAT PERTAMA (FKTP) -->
            <div class="tab-pane fade <?= $activeTab === 'fktp' ? 'show active' : '' ?>" id="pane-fktp" role="tabpanel" aria-labelledby="tab-fktp">
                <div class="accordion jk-accordion" id="accFktp">
                    <!-- Item 1: Pelayanan Kesehatan Non Spesialistik -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headFktpUmum">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#colFktpUmum" aria-expanded="true" aria-controls="colFktpUmum">
                                Pelayanan Kesehatan Tingkat Pertama (Rawat Jalan)
                            </button>
                        </h2>
                        <div id="colFktpUmum" class="accordion-collapse collapse show" aria-labelledby="headFktpUmum" data-bs-parent="#accFktp">
                            <div class="accordion-body">
                                <p class="mb-3">
                                    Pelayanan kesehatan tingkat pertama merupakan pelayanan kesehatan perorangan yang bersifat non spesialistik (primer), meliputi pelayanan rawat jalan dan rawat inap yang diberikan di Puskesmas, Klinik Pratama, Dokter Praktik Perorangan, Praktik Dokter Gigi, maupun RS Kelas D Pratama.
                                </p>

                                <h3 class="jk-sub-title">Cakupan Layanan Rawat Jalan Tingkat Pertama (RJTP)</h3>
                                <ul class="mb-3">
                                    <li>Administrasi pelayanan, termasuk biaya administrasi pendaftaran peserta untuk berobat serta penerbitan surat rujukan apabila diperlukan secara medis.</li>
                                    <li>Pelayanan promotif dan preventif perorangan (penyuluhan kesehatan, imunisasi rutin, keluarga berencana, serta skrining riwayat kesehatan).</li>
                                    <li>Pemeriksaan, pengobatan, dan konsultasi medis oleh dokter umum dan dokter gigi.</li>
                                    <li>Tindakan medis non spesialistik, baik operatif maupun non operatif.</li>
                                    <li>Pelayanan obat dan bahan medis habis pakai (BMHP) sesuai formularium yang berlaku.</li>
                                    <li>Pemeriksaan penunjang diagnostik laboratorium tingkat pratama sesuai indikasi medis.</li>
                                </ul>

                                <div class="jk-callout">
                                    Peserta dapat mengambil nomor antrean FKTP secara daring melalui menu <a href="<?= base_url('dashboard/antrean') ?>" class="fw-bold text-decoration-none" style="color: #16467e;">Antrean Online FKTP</a> atau melihat daftar faskes mitra di <a href="<?= base_url('faskes') ?>" class="fw-bold text-decoration-none" style="color: #16467e;">Pencarian Faskes</a>.
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Item 2: Rawat Inap Tingkat Pertama -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headRitp">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#colRitp" aria-expanded="false" aria-controls="colRitp">
                                Rawat Inap Tingkat Pertama (RITP)
                            </button>
                        </h2>
                        <div id="colRitp" class="accordion-collapse collapse" aria-labelledby="headRitp" data-bs-parent="#accFktp">
                            <div class="accordion-body">
                                <p class="mb-2">Pelayanan rawat inap tingkat pertama diberikan di FKTP yang memiliki fasilitas rawat inap sesuai indikasi medis, mencakup:</p>
                                <ul class="mb-0">
                                    <li>Pendaftaran dan administrasi perawatan inap tingkat pertama.</li>
                                    <li>Akomodasi rawat inap beserta pemeriksaan, pengobatan, dan konsultasi medis.</li>
                                    <li>Tindakan medis non spesialistik serta pelayanan kebidanan dan neonatal (persalinan normal dan perawatan pasca persalinan).</li>
                                    <li>Pelayanan obat, bahan medis habis pakai, dan pemeriksaan penunjang laboratorium tingkat pertama selama masa perawatan.</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Item 3: Skrining Riwayat Kesehatan & PROLANIS -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headSkrining">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#colSkrining" aria-expanded="false" aria-controls="colSkrining">
                                Pelayanan Promotif, Preventif &amp; Skrining Kesehatan
                            </button>
                        </h2>
                        <div id="colSkrining" class="accordion-collapse collapse" aria-labelledby="headSkrining" data-bs-parent="#accFktp">
                            <div class="accordion-body">
                                <p class="mb-2">BPJS Kesehatan menjamin upaya pencegahan dini penyakit kronis bagi peserta JKN-KIS, meliputi:</p>
                                <ul class="mb-3">
                                    <li>Skrining riwayat kesehatan dilakukan minimal 1 (satu) kali setiap tahun untuk deteksi risiko Diabetes Melitus, Hipertensi, Ginjal Kronis, dan Jantung Koroner.</li>
                                    <li>Pemeriksaan penunjang lanjutan bagi peserta berisiko tinggi (gula darah puasa, HbA1c, IVA/Pap Smear sesuai ketentuan program).</li>
                                    <li>Program Pengelolaan Penyakit Kronis (PROLANIS) dan Program Rujuk Balik (PRB) di FKTP.</li>
                                </ul>
                                <a href="<?= base_url('dashboard/skrining') ?>" class="btn btn-sm rounded-pill px-3 fw-semibold text-white" style="background-color: #16467e;">
                                    Isi Skrining Riwayat Kesehatan
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 2: PELAYANAN RUJUKAN LANJUTAN (FKRTL) -->
            <div class="tab-pane fade <?= $activeTab === 'fkrtl' ? 'show active' : '' ?>" id="pane-fkrtl" role="tabpanel" aria-labelledby="tab-fkrtl">
                <div class="accordion jk-accordion" id="accFkrtl">
                    <!-- Item 1: Rawat Jalan Tingkat Lanjutan -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headRjtl">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#colRjtl" aria-expanded="true" aria-controls="colRjtl">
                                Rawat Jalan Tingkat Lanjutan (RJTL)
                            </button>
                        </h2>
                        <div id="colRjtl" class="accordion-collapse collapse show" aria-labelledby="headRjtl" data-bs-parent="#accFkrtl">
                            <div class="accordion-body">
                                <p class="mb-2">Pelayanan kesehatan spesialistik dan subspesialistik di Rumah Sakit atau Klinik Utama yang bekerja sama dengan BPJS Kesehatan berdasarkan surat rujukan berjenjang dari FKTP:</p>
                                <ul class="mb-0">
                                    <li>Administrasi pelayanan serta pemeriksaan, pengobatan, dan konsultasi medis dasar maupun spesialistik/subspesialistik.</li>
                                    <li>Tindakan medis spesialistik, baik bedah maupun non bedah sesuai indikasi medis.</li>
                                    <li>Pelayanan obat, alat kesehatan, dan bahan medis habis pakai (BMHP).</li>
                                    <li>Pelayanan penunjang diagnostik lanjutan (laboratorium patologi, radiologi, CT-Scan, MRI, USG, dll.) sesuai indikasi medis.</li>
                                    <li>Rehabilitasi medis (fisioterapi, terapi wicara, terapi okupasi) dan pelayanan darah.</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Item 2: Rawat Inap Tingkat Lanjutan -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headRitl">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#colRitl" aria-expanded="false" aria-controls="colRitl">
                                Rawat Inap Tingkat Lanjutan (RITL)
                            </button>
                        </h2>
                        <div id="colRitl" class="accordion-collapse collapse" aria-labelledby="headRitl" data-bs-parent="#accFkrtl">
                            <div class="accordion-body">
                                <ul class="mb-0">
                                    <li>Perawatan inap non intensif di ruang perawatan sesuai hak kelas rawat peserta.</li>
                                    <li>Perawatan inap di ruang intensif (ICU, ICCU, NICU, PICU, HCU) sesuai indikasi medis tanpa batasan hari rawat selama masih diperlukan secara klinis.</li>
                                    <li>Tindakan operasi, pelayanan dokter spesialis/subspesialis, obat, dan penunjang medis selama perawatan.</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Item 3: Pelayanan Gawat Darurat -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headIgd">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#colIgd" aria-expanded="false" aria-controls="colIgd">
                                Pelayanan Gawat Darurat (IGD)
                            </button>
                        </h2>
                        <div id="colIgd" class="accordion-collapse collapse" aria-labelledby="headIgd" data-bs-parent="#accFkrtl">
                            <div class="accordion-body">
                                <p class="mb-0">
                                    Dalam kondisi gawat darurat medis yang mengancam nyawa, membahayakan diri dan orang lain/lingkungan, adanya gangguan jalan napas/pernapasan/sirkulasi, penurunan kesadaran, atau gangguan hemodinamik, peserta dapat langsung memperoleh pelayanan di Instalasi Gawat Darurat (IGD) rumah sakit terdekat <strong>tanpa perlu surat rujukan dari FKTP</strong>, baik pada rumah sakit yang telah bekerja sama maupun yang belum bekerja sama dengan BPJS Kesehatan (hingga kondisi stabil untuk dirujuk).
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Item 4: Pelayanan Alat Bantu Kesehatan -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headAlkes">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#colAlkes" aria-expanded="false" aria-controls="colAlkes">
                                Pelayanan Alat Bantu Kesehatan
                            </button>
                        </h2>
                        <div id="colAlkes" class="accordion-collapse collapse" aria-labelledby="headAlkes" data-bs-parent="#accFkrtl">
                            <div class="accordion-body">
                                <p class="mb-2">BPJS Kesehatan menanggung sebagian/seluruh biaya alat bantu kesehatan berdasarkan resep dokter spesialis dan indikasi medis sesuai ketentuan plafon yang berlaku, antara lain:</p>
                                <ul class="mb-0">
                                    <li><strong>Kacamata</strong> (diberikan paling cepat 2 tahun sekali sesuai indikasi medis ukuran lensa minimal).</li>
                                    <li><strong>Alat Bantu Dengar</strong> (paling cepat 5 tahun sekali sesuai resep dokter spesialis THT).</li>
                                    <li><strong>Protesa Alat Gerak</strong> (tangan/kaki palsu) dan <strong>Protesa Gigi</strong>.</li>
                                    <li><strong>Korset Tulang Belakang, Collar Neck, dan Kruk</strong> sesuai indikasi dokter spesialis.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 3: MANFAAT NON MEDIS -->
            <div class="tab-pane fade <?= $activeTab === 'non-medis' ? 'show active' : '' ?>" id="pane-non-medis" role="tabpanel" aria-labelledby="tab-non-medis">
                <div class="accordion jk-accordion" id="accNonMedis">
                    <!-- Item 1: Manfaat Akomodasi -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headAkomodasi">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#colAkomodasi" aria-expanded="true" aria-controls="colAkomodasi">
                                Manfaat Akomodasi Ruang Perawatan
                            </button>
                        </h2>
                        <div id="colAkomodasi" class="accordion-collapse collapse show" aria-labelledby="headAkomodasi" data-bs-parent="#accNonMedis">
                            <div class="accordion-body">
                                <p class="mb-2">Layanan akomodasi ruang rawat inap diberikan berdasarkan hak kelas perawatan sesuai skala besaran iuran yang dibayarkan peserta:</p>
                                <ul class="mb-3">
                                    <li><strong>Ruang Perawatan Kelas III:</strong> Peserta PBI Jaminan Kesehatan, PBPU Pemda, serta peserta PBPU/BP yang memilih manfaat ruang perawatan Kelas III.</li>
                                    <li><strong>Ruang Perawatan Kelas II:</strong> Peserta PPU golongan/kriteria sesuai ketentuan upah, serta peserta PBPU/BP yang memilih ruang perawatan Kelas II.</li>
                                    <li><strong>Ruang Perawatan Kelas I:</strong> Pejabat Negara, PPU sesuai ketentuan golongan/batas upah, serta peserta PBPU/BP yang memilih ruang perawatan Kelas I.</li>
                                </ul>
                                <p class="mb-0">
                                    Peserta non-PBI dapat meningkatkan hak kelas perawatan lebih tinggi (termasuk ke VIP sesuai ketentuan rumah sakit) dengan membayar selisih biaya yang diatur dalam peraturan menteri kesehatan.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Item 2: Manfaat Ambulans -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headAmbulans">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#colAmbulans" aria-expanded="false" aria-controls="colAmbulans">
                                Pelayanan Ambulans
                            </button>
                        </h2>
                        <div id="colAmbulans" class="accordion-collapse collapse" aria-labelledby="headAmbulans" data-bs-parent="#accNonMedis">
                            <div class="accordion-body">
                                <p class="mb-0">
                                    Pelayanan ambulans darat maupun air dijamin hanya untuk <strong>rujukan pasien antar fasilitas kesehatan</strong> (dari FKTP ke FKRTL atau antar FKRTL) bagi pasien dengan kondisi tertentu yang ditetapkan oleh dokter penanggung jawab guna menyelamatkan jiwa pasien. Pelayanan ambulans tidak mencakup penjemputan dari rumah ke rumah sakit, pengantaran pulang pasien, maupun mobil jenazah.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 4: PELAYANAN TIDAK DIJAMIN -->
            <div class="tab-pane fade <?= $activeTab === 'tidak-dijamin' ? 'show active' : '' ?>" id="pane-tidak-dijamin" role="tabpanel" aria-labelledby="tab-tidak-dijamin">
                <div class="accordion jk-accordion" id="accTidakDijamin">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headTidakDijamin">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#colTidakDijamin" aria-expanded="true" aria-controls="colTidakDijamin">
                                Pelayanan Kesehatan yang Tidak Dijamin JKN-KIS
                            </button>
                        </h2>
                        <div id="colTidakDijamin" class="accordion-collapse collapse show" aria-labelledby="headTidakDijamin" data-bs-parent="#accTidakDijamin">
                            <div class="accordion-body">
                                <p class="mb-2">Sesuai ketentuan Peraturan Presiden tentang Jaminan Kesehatan, pelayanan kesehatan yang tidak dijamin antara lain:</p>
                                <ol class="mb-0">
                                    <li class="mb-1">Pelayanan kesehatan yang tidak sesuai dengan ketentuan peraturan perundang-undangan (termasuk rujukan atas permintaan sendiri tanpa indikasi medis).</li>
                                    <li class="mb-1">Pelayanan kesehatan yang dilakukan di fasilitas kesehatan yang tidak bekerja sama dengan BPJS Kesehatan, kecuali dalam keadaan gawat darurat.</li>
                                    <li class="mb-1">Pelayanan kesehatan terhadap penyakit atau cedera akibat kecelakaan kerja atau hubungan kerja yang telah dijamin oleh program jaminan kecelakaan kerja (JKK) atau menjadi tanggungan pemberi kerja.</li>
                                    <li class="mb-1">Pelayanan kesehatan yang telah dijamin oleh program jaminan kecelakaan lalu lintas wajib sampai batas nilai yang ditanggung penyelenggara jaminan tersebut.</li>
                                    <li class="mb-1">Pelayanan kesehatan yang dilakukan di luar negeri.</li>
                                    <li class="mb-1">Pelayanan kesehatan untuk tujuan estetik/kosmetik serta pelayanan untuk mengatasi infertilitas.</li>
                                    <li class="mb-1">Pelayanan meratakan gigi atau ortodonsi (behel).</li>
                                    <li class="mb-1">Gangguan kesehatan/penyakit akibat ketergantungan obat dan/atau alkohol, serta gangguan akibat sengaja menyakiti diri sendiri atau melakukan hobi yang membahayakan diri sendiri.</li>
                                    <li class="mb-1">Pengobatan komplementer, alternatif, dan tradisional yang belum dinyatakan efektif berdasarkan penilaian teknologi kesehatan.</li>
                                    <li class="mb-1">Pengobatan dan tindakan medis yang dikategorikan sebagai percobaan atau eksperimen.</li>
                                    <li class="mb-1">Alat dan obat kontrasepsi, kosmetik, serta perbekalan kesehatan rumah tangga.</li>
                                    <li class="mb-0">Pelayanan kesehatan akibat bencana pada masa tanggap darurat, kejadian luar biasa/wabah, serta pelayanan kesehatan pada kejadian tak diharapkan yang dapat dicegah.</li>
                                </ol>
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