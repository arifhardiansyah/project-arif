<?php
$activeTab = (string) ($active_tab ?? 'pekerja-penerima-upah');
$bannerUrl = (string) ($banner_url ?? base_url('assets/images/benner1.png'));
?>
<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<style>
    /* Navbar transparan di atas banner, font tetap hitam/gelap, baru putih saat di-scroll */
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

    /* Cegah tombol navbar menyala biru terus; hanya berubah halus saat di-hover/fokus */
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

    /* Hero Banner Peserta Lega & Menyatu Hingga Atas Layar */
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

    /* Segmented Pill Tabs ala Portal Resmi BPJS Kesehatan */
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

    /* Kartu Accordion Bersih ala Portal Resmi */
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

<!-- 1. Hero Banner Peserta -->
<section class="jk-hero" aria-label="Header Halaman Peserta Jaminan Kesehatan">
    <div class="jk-hero-bg" style="background-image: url('<?= esc($bannerUrl) ?>');"></div>
    <div class="jk-hero-overlay"></div>
    <div class="container jk-hero-content">
        <h1 class="jk-hero-title">Peserta</h1>
        <nav aria-label="Breadcrumb">
            <p class="jk-breadcrumb">
                <a href="<?= base_url('/') ?>">Beranda</a>
                <span class="mx-1" aria-hidden="true">/</span>
                <span>Jaminan Kesehatan</span>
                <span class="mx-1" aria-hidden="true">/</span>
                <span class="fw-semibold text-dark">Peserta</span>
            </p>
        </nav>
    </div>
</section>

<!-- 2. Tab Segmen Peserta & Accordion Detail -->
<section class="jk-section">
    <div class="container">
        <!-- Segmented Pill Tabs -->
        <div class="text-center mb-4 pb-2">
            <div class="jk-tabs-shell" role="tablist" aria-label="Kategori Peserta Jaminan Kesehatan">
                <button type="button"
                        class="jk-tab-btn <?= $activeTab === 'pekerja-penerima-upah' ? 'active' : '' ?>"
                        id="tab-ppu"
                        data-bs-toggle="tab"
                        data-bs-target="#pane-ppu"
                        data-tab-slug="pekerja-penerima-upah"
                        role="tab"
                        aria-controls="pane-ppu"
                        aria-selected="<?= $activeTab === 'pekerja-penerima-upah' ? 'true' : 'false' ?>">
                    Pekerja Penerima Upah
                </button>

                <button type="button"
                        class="jk-tab-btn <?= $activeTab === 'pbpu-pemda' ? 'active' : '' ?>"
                        id="tab-pbpu-pemda"
                        data-bs-toggle="tab"
                        data-bs-target="#pane-pbpu-pemda"
                        data-tab-slug="pbpu-pemda"
                        role="tab"
                        aria-controls="pane-pbpu-pemda"
                        aria-selected="<?= $activeTab === 'pbpu-pemda' ? 'true' : 'false' ?>">
                    PBPU Pemda
                </button>

                <button type="button"
                        class="jk-tab-btn <?= $activeTab === 'pbpu-bp' ? 'active' : '' ?>"
                        id="tab-pbpu-bp"
                        data-bs-toggle="tab"
                        data-bs-target="#pane-pbpu-bp"
                        data-tab-slug="pbpu-bp"
                        role="tab"
                        aria-controls="pane-pbpu-bp"
                        aria-selected="<?= $activeTab === 'pbpu-bp' ? 'true' : 'false' ?>">
                    Pekerja Bukan Penerima Upah &amp; Bukan Pekerja
                </button>

                <button type="button"
                        class="jk-tab-btn <?= $activeTab === 'penerima-bantuan-iuran' ? 'active' : '' ?>"
                        id="tab-pbi"
                        data-bs-toggle="tab"
                        data-bs-target="#pane-pbi"
                        data-tab-slug="penerima-bantuan-iuran"
                        role="tab"
                        aria-controls="pane-pbi"
                        aria-selected="<?= $activeTab === 'penerima-bantuan-iuran' ? 'true' : 'false' ?>">
                    Penerima Bantuan Iuran
                </button>
            </div>
        </div>

        <!-- Isi Masing-Masing Tab -->
        <div class="tab-content" id="pesertaTabContent">

            <!-- TAB 1: PEKERJA PENERIMA UPAH -->
            <div class="tab-pane fade <?= $activeTab === 'pekerja-penerima-upah' ? 'show active' : '' ?>" id="pane-ppu" role="tabpanel" aria-labelledby="tab-ppu">
                <div class="accordion jk-accordion" id="accPpu">
                    <!-- Item 1: PPU Penyelenggara Negara -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headPpuPn">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#colPpuPn" aria-expanded="true" aria-controls="colPpuPn">
                                PPU Penyelenggara Negara
                            </button>
                        </h2>
                        <div id="colPpuPn" class="accordion-collapse collapse show" aria-labelledby="headPpuPn" data-bs-parent="#accPpu">
                            <div class="accordion-body">
                                <p class="mb-3">
                                    Pekerja Penerima Upah Penyelenggara Negara (PPU PN) adalah setiap warga negara Republik Indonesia yang telah memenuhi syarat yang ditentukan, diangkat oleh pejabat yang berwenang dan diserahi tugas dalam suatu jabatan negara, atau diserahi tugas negara lainnya, dan digaji berdasarkan peraturan perundang-undangan yang berlaku.
                                </p>

                                <h3 class="jk-sub-title">Anggota Keluarga yang Ditanggung</h3>
                                <p class="mb-2">Peserta PPU PN meliputi istri/suami yang sah dan maksimal 3 (tiga) orang anak, dengan kriteria:</p>
                                <ul class="mb-3">
                                    <li>Tidak atau belum pernah menikah atau tidak mempunyai penghasilan sendiri.</li>
                                    <li>Belum berusia 21 (dua puluh satu) tahun atau belum berusia 25 (dua puluh lima) tahun yang masih melanjutkan pendidikan formal.</li>
                                </ul>
                                <p class="mb-3">
                                    Apabila anak ke-1 (kesatu) sampai dengan anak ke-3 (ketiga) sudah tidak ditanggung, maka status anak tersebut dapat digantikan oleh anak berikutnya sesuai dengan urutan kelahiran dengan jumlah maksimal yang ditanggung adalah 3 (tiga) orang anak yang sah.
                                </p>

                                <h3 class="jk-sub-title">Jika Suami Istri Sama-Sama Pekerja</h3>
                                <p class="mb-0">
                                    Suami istri yang merupakan pekerja, maka keduanya wajib didaftarkan sebagai peserta PPU oleh pemberi kerjanya dan membayar iuran. Suami, istri dan anak dari peserta PPU berhak memilih kelas perawatan tertinggi.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Item 2: Pegawai Negeri Sipil -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headPns">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#colPns" aria-expanded="false" aria-controls="colPns">
                                Pegawai Negeri Sipil
                            </button>
                        </h2>
                        <div id="colPns" class="accordion-collapse collapse" aria-labelledby="headPns" data-bs-parent="#accPpu">
                            <div class="accordion-body">
                                Warga Negara Indonesia yang memenuhi syarat tertentu, diangkat sebagai Pegawai Aparatur Sipil Negara (ASN) secara tetap oleh pejabat pembina kepegawaian untuk menduduki jabatan pemerintahan, baik PNS Pusat maupun PNS Daerah, beserta calon PNS dan anggota keluarga yang sah sesuai ketentuan perundang-undangan.
                            </div>
                        </div>
                    </div>

                    <!-- Item 3: Prajurit -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headPrajurit">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#colPrajurit" aria-expanded="false" aria-controls="colPrajurit">
                                Prajurit
                            </button>
                        </h2>
                        <div id="colPrajurit" class="accordion-collapse collapse" aria-labelledby="headPrajurit" data-bs-parent="#accPpu">
                            <div class="accordion-body">
                                Prajurit Tentara Nasional Indonesia (TNI AD, TNI AL, dan TNI AU) yang aktif bertugas berdasarkan peraturan perundang-undangan, termasuk anggota keluarga inti (suami/istri yang sah serta maksimal 3 orang anak yang memenuhi kriteria tanggungan).
                            </div>
                        </div>
                    </div>

                    <!-- Item 4: Anggota Polri -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headPolri">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#colPolri" aria-expanded="false" aria-controls="colPolri">
                                Anggota Polri
                            </button>
                        </h2>
                        <div id="colPolri" class="accordion-collapse collapse" aria-labelledby="headPolri" data-bs-parent="#accPpu">
                            <div class="accordion-body">
                                Pegawai negeri pada Kepolisian Negara Republik Indonesia (Polri) yang aktif menjalankan tugas negara beserta istri/suami yang sah dan anak yang ditanggung sesuai ketentuan Program Jaminan Kesehatan Nasional.
                            </div>
                        </div>
                    </div>

                    <!-- Item 5: Pejabat Negara -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headPejabat">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#colPejabat" aria-expanded="false" aria-controls="colPejabat">
                                Pejabat Negara
                            </button>
                        </h2>
                        <div id="colPejabat" class="accordion-collapse collapse" aria-labelledby="headPejabat" data-bs-parent="#accPpu">
                            <div class="accordion-body">
                                Pimpinan dan anggota lembaga tinggi negara, Menteri, Gubernur, Wakil Gubernur, Bupati/Wali Kota, Wakil Bupati/Wakil Wali Kota, serta pejabat negara lainnya sebagaimana ditetapkan dalam peraturan perundang-undangan beserta keluarga inti yang sah.
                            </div>
                        </div>
                    </div>

                    <!-- Item 6: PPU Non Penyelenggara Negara -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headPpuBu">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#colPpuBu" aria-expanded="false" aria-controls="colPpuBu">
                                PPU Non Penyelenggara Negara (BUMN, BUMD &amp; Swasta)
                            </button>
                        </h2>
                        <div id="colPpuBu" class="accordion-collapse collapse" aria-labelledby="headPpuBu" data-bs-parent="#accPpu">
                            <div class="accordion-body">
                                Setiap pekerja yang bekerja pada pemberi kerja di sektor BUMN, BUMD, maupun badan usaha swasta dengan menerima gaji atau upah. Pendaftaran peserta dan anggota keluarga inti dilakukan secara kolektif oleh pemberi kerja melalui aplikasi e-DABU.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 2: PBPU PEMDA -->
            <div class="tab-pane fade <?= $activeTab === 'pbpu-pemda' ? 'show active' : '' ?>" id="pane-pbpu-pemda" role="tabpanel" aria-labelledby="tab-pbpu-pemda">
                <div class="accordion jk-accordion" id="accPbpuPemda">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headPbpuPemda">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#colPbpuPemda" aria-expanded="true" aria-controls="colPbpuPemda">
                                PBPU Pemda
                            </button>
                        </h2>
                        <div id="colPbpuPemda" class="accordion-collapse collapse show" aria-labelledby="headPbpuPemda" data-bs-parent="#accPbpuPemda">
                            <div class="accordion-body">
                                <p class="mb-0">
                                    Penduduk yang didaftarkan oleh Pemerintah Daerah (PBPU Pemda) adalah penduduk yang belum diikutsertakan sebagai peserta Program Jaminan Kesehatan, yang didaftarkan dan ditetapkan oleh pemerintah daerah provinsi atau pemerintah daerah kabupaten/kota ke dalam Program Jaminan Kesehatan yang dikelola BPJS Kesehatan. Pendaftaran penduduk tersebut dilakukan berdasarkan Perjanjian Kerja Sama (PKS) antara BPJS Kesehatan dengan pemerintah daerah provinsi dan/atau pemerintah daerah kabupaten/kota.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 3: PEKERJA BUKAN PENERIMA UPAH & BUKAN PEKERJA -->
            <div class="tab-pane fade <?= $activeTab === 'pbpu-bp' ? 'show active' : '' ?>" id="pane-pbpu-bp" role="tabpanel" aria-labelledby="tab-pbpu-bp">
                <div class="accordion jk-accordion" id="accPbpuBp">
                    <!-- Item 1: Pekerja Bukan Penerima Upah -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headPbpu">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#colPbpu" aria-expanded="true" aria-controls="colPbpu">
                                Pekerja Bukan Penerima Upah
                            </button>
                        </h2>
                        <div id="colPbpu" class="accordion-collapse collapse show" aria-labelledby="headPbpu" data-bs-parent="#accPbpuBp">
                            <div class="accordion-body">
                                <p class="mb-3">
                                    Pekerja Bukan Penerima Upah (PBPU) adalah setiap orang yang bekerja atau berusaha atas risiko sendiri. Peserta PBPU wajib mendaftarkan dirinya dan anggota keluarga sebagaimana terdaftar dalam Kartu Keluarga (suami/istri/anak/anggota keluarga lain). Pendaftaran dilakukan di kelas rawat yang sama untuk seluruh anggota keluarga yang terdaftar dalam Kartu Keluarga.
                                </p>
                                <p class="mb-0">
                                    Bagi pendaftaran peserta PBPU atau peserta Bukan Pekerja yang dilakukan secara sendiri-sendiri, maka pembayaran iuran pertamanya dapat dilakukan paling cepat 14 (empat belas) hari kalender sejak pendaftaran dan dinyatakan layak berdasarkan verifikasi pendaftaran, dan selambat-lambatnya 30 (tiga puluh) hari sejak pendaftaran melalui mekanisme autodebit.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Item 2: Bukan Pekerja -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headBp">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#colBp" aria-expanded="false" aria-controls="colBp">
                                Bukan Pekerja
                            </button>
                        </h2>
                        <div id="colBp" class="accordion-collapse collapse" aria-labelledby="headBp" data-bs-parent="#accPbpuBp">
                            <div class="accordion-body">
                                <p class="mb-2">
                                    Peserta Bukan Pekerja (BP) adalah setiap orang yang bukan termasuk kelompok PPU, PBPU, maupun PBI Jaminan Kesehatan, yang terdiri atas:
                                </p>
                                <ul class="mb-0">
                                    <li>Investor dan pemberi kerja.</li>
                                    <li>Penerima pensiun (PNS, Prajurit TNI, Anggota Polri, Pejabat Negara, dan penerima pensiun lainnya).</li>
                                    <li>Veteran dan Perintis Kemerdekaan.</li>
                                    <li>Janda, duda, atau anak yatim piatu dari Veteran atau Perintis Kemerdekaan.</li>
                                    <li>Bukan pekerja lainnya yang mampu membayar iuran secara mandiri.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 4: PENERIMA BANTUAN IURAN -->
            <div class="tab-pane fade <?= $activeTab === 'penerima-bantuan-iuran' ? 'show active' : '' ?>" id="pane-pbi" role="tabpanel" aria-labelledby="tab-pbi">
                <div class="accordion jk-accordion" id="accPbi">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headPbi">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#colPbi" aria-expanded="true" aria-controls="colPbi">
                                Penerima Bantuan Iuran
                            </button>
                        </h2>
                        <div id="colPbi" class="accordion-collapse collapse show" aria-labelledby="headPbi" data-bs-parent="#accPbi">
                            <div class="accordion-body">
                                <p class="mb-0">
                                    Penerima Bantuan Iuran-Jaminan Kesehatan (PBI-JK), merupakan program Jaminan Kesehatan bagi fakir miskin dan orang tidak mampu yang iurannya dibayar oleh Pemerintah Pusat melalui APBN dan Pemerintah Daerah melalui APBD.
                                </p>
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