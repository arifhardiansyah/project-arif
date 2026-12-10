<?php
$activeTab = (string) ($active_tab ?? 'pbpu-bp');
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

    /* Hero Banner Prosedur Pendaftaran */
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
    .jk-step-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background-color: #16467e;
        color: #ffffff;
        font-size: 0.78rem;
        font-weight: 700;
        flex-shrink: 0;
        margin-top: 2px;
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

<!-- 1. Hero Banner Prosedur Pendaftaran -->
<section class="jk-hero" aria-label="Header Halaman Prosedur Pendaftaran Jaminan Kesehatan">
    <div class="jk-hero-bg" style="background-image: url('<?= esc($bannerUrl) ?>');"></div>
    <div class="jk-hero-overlay"></div>
    <div class="container jk-hero-content">
        <h1 class="jk-hero-title">Prosedur Pendaftaran</h1>
        <nav aria-label="Breadcrumb">
            <p class="jk-breadcrumb">
                <a href="<?= base_url('/') ?>">Beranda</a>
                <span class="mx-1" aria-hidden="true">/</span>
                <span>Jaminan Kesehatan</span>
                <span class="mx-1" aria-hidden="true">/</span>
                <span class="fw-semibold text-dark">Prosedur Pendaftaran</span>
            </p>
        </nav>
    </div>
</section>

<!-- 2. Tab Prosedur Pendaftaran & Accordion Detail -->
<section class="jk-section">
    <div class="container">
        <!-- Segmented Pill Tabs -->
        <div class="text-center mb-4 pb-2">
            <div class="jk-tabs-shell" role="tablist" aria-label="Kategori Prosedur Pendaftaran">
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
                        class="jk-tab-btn <?= $activeTab === 'bayi-baru-lahir' ? 'active' : '' ?>"
                        id="tab-bbl"
                        data-bs-toggle="tab"
                        data-bs-target="#pane-bbl"
                        data-tab-slug="bayi-baru-lahir"
                        role="tab"
                        aria-controls="pane-bbl"
                        aria-selected="<?= $activeTab === 'bayi-baru-lahir' ? 'true' : 'false' ?>">
                    Bayi Baru Lahir
                </button>

                <button type="button"
                        class="jk-tab-btn <?= $activeTab === 'pbi-pemda' ? 'active' : '' ?>"
                        id="tab-pbi-pemda"
                        data-bs-toggle="tab"
                        data-bs-target="#pane-pbi-pemda"
                        data-tab-slug="pbi-pemda"
                        role="tab"
                        aria-controls="pane-pbi-pemda"
                        aria-selected="<?= $activeTab === 'pbi-pemda' ? 'true' : 'false' ?>">
                    PBI JK &amp; PBPU Pemda
                </button>
            </div>
        </div>

        <!-- Isi Masing-Masing Tab -->
        <div class="tab-content" id="prosedurTabContent">

            <!-- TAB 1: PBPU & BUKAN PEKERJA (MANDIRI) -->
            <div class="tab-pane fade <?= $activeTab === 'pbpu-bp' ? 'show active' : '' ?>" id="pane-pbpu-bp" role="tabpanel" aria-labelledby="tab-pbpu-bp">
                <div class="accordion jk-accordion" id="accProsedurMandiri">
                    <!-- Item 1: Persyaratan Dokumen -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headSyaratMandiri">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#colSyaratMandiri" aria-expanded="true" aria-controls="colSyaratMandiri">
                                Persyaratan Dokumen Peserta PBPU &amp; Bukan Pekerja
                            </button>
                        </h2>
                        <div id="colSyaratMandiri" class="accordion-collapse collapse show" aria-labelledby="headSyaratMandiri" data-bs-parent="#accProsedurMandiri">
                            <div class="accordion-body">
                                <p class="mb-2">Siapkan kelengkapan dokumen berikut sebelum melakukan pendaftaran secara daring maupun di kantor cabang:</p>
                                <ul class="mb-3">
                                    <li>Kartu Tanda Penduduk Elektronik (e-KTP) yang aktif dan tercatat di Dukcapil.</li>
                                    <li>Kartu Keluarga (KK) terbaru untuk mendaftarkan seluruh anggota keluarga dalam satu KK pada kelas rawat yang sama.</li>
                                    <li>Buku rekening tabungan (BNI, BRI, BTN, Mandiri, BCA, atau bank mitra autodebit lainnya) atas nama peserta/penanggung beserta persetujuan pendaftaran autodebit.</li>
                                    <li>Alamat email aktif dan nomor telepon seluler untuk menerima kode verifikasi OTP serta nomor Virtual Account.</li>
                                    <li>Pilihan Fasilitas Kesehatan Tingkat Pertama (FKTP) dan dokter gigi terdekat sesuai domisili.</li>
                                </ul>

                                <div class="jk-callout d-flex flex-wrap align-items-center justify-content-between gap-2">
                                    <span>Sudah menyiapkan NIK, No. KK, dan pilihan FKTP Anda? Ajukan pendaftaran langsung secara daring.</span>
                                    <div class="d-flex gap-2 flex-wrap">
                                        <a href="<?= base_url('dashboard/pendaftaran-jkn') ?>" class="btn btn-sm rounded-pill px-3 fw-semibold text-white" style="background-color: #16467e;">
                                            Daftar Kepesertaan Online
                                        </a>
                                        <a href="<?= base_url('faskes') ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold">
                                            Cari FKTP Terdekat
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Item 2: Alur Pendaftaran Online di Portal / Mobile JKN -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headAlurOnline">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#colAlurOnline" aria-expanded="false" aria-controls="colAlurOnline">
                                Alur Pendaftaran Online (Portal &amp; Mobile JKN)
                            </button>
                        </h2>
                        <div id="colAlurOnline" class="accordion-collapse collapse" aria-labelledby="headAlurOnline" data-bs-parent="#accProsedurMandiri">
                            <div class="accordion-body">
                                <div class="d-flex flex-column gap-3">
                                    <div class="d-flex gap-3">
                                        <span class="jk-step-badge">1</span>
                                        <div>
                                            <strong>Registrasi Akun &amp; Verifikasi OTP:</strong> Buat akun dengan NIK 16 digit, nama lengkap, dan email aktif, lalu masukkan kode OTP 6 digit yang dikirim ke email Anda.
                                        </div>
                                    </div>
                                    <div class="d-flex gap-3">
                                        <span class="jk-step-badge">2</span>
                                        <div>
                                            <strong>Lengkapi Formulir Pendaftaran JKN-KIS:</strong> Masuk ke menu <em>Pendaftaran &amp; Aktivasi JKN</em>, isi No. KK, alamat domisili lengkap, pilih Kelas Rawat (I, II, atau III), serta pilih FKTP dan faskes dokter gigi.
                                        </div>
                                    </div>
                                    <div class="d-flex gap-3">
                                        <span class="jk-step-badge">3</span>
                                        <div>
                                            <strong>Verifikasi Administrasi (KYC) oleh Petugas:</strong> Petugas Kantor Cabang sesuai wilayah domisili akan memeriksa kelengkapan identitas dan menerbitkan Nomor Virtual Account (VA) apabila berkas dinyatakan layak.
                                        </div>
                                    </div>
                                    <div class="d-flex gap-3">
                                        <span class="jk-step-badge">4</span>
                                        <div>
                                            <strong>Pembayaran Iuran Pertama &amp; Aktivasi Kartu KIS:</strong> Lakukan pembayaran iuran bulan pertama melalui Nomor VA sesuai ketentuan (paling cepat 14 hari kalender dan paling lambat 30 hari setelah pendaftaran terverifikasi untuk peserta mandiri). Setelah pelunasan terkonfirmasi, Kartu Indonesia Sehat (KIS) Digital langsung aktif dan kartu fisik masuk antrean cetak/pengiriman.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Item 3: Kanal Pendaftaran Lainnya -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headKanalLain">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#colKanalLain" aria-expanded="false" aria-controls="colKanalLain">
                                Pendaftaran via PANDAWA, Care Center 165 &amp; Kantor Cabang
                            </button>
                        </h2>
                        <div id="colKanalLain" class="accordion-collapse collapse" aria-labelledby="headKanalLain" data-bs-parent="#accProsedurMandiri">
                            <div class="accordion-body">
                                <ul class="mb-0">
                                    <li class="mb-2"><strong>Pelayanan Administrasi Melalui WhatsApp (PANDAWA):</strong> Peserta dapat menghubungi kanal WhatsApp resmi BPJS Kesehatan pada hari kerja untuk bantuan pendaftaran baru, penambahan anggota keluarga, atau perubahan data.</li>
                                    <li class="mb-2"><strong>BPJS Kesehatan Care Center 165:</strong> Layanan informasi dan pendaftaran peserta mandiri melalui panggilan telepon 24 jam.</li>
                                    <li class="mb-0"><strong>Kantor Cabang / Mal Pelayanan Publik (MPP) / Mobile Customer Service (MCS):</strong> Datang langsung dengan membawa dokumen asli e-KTP, KK, dan buku tabungan autodebit.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 2: PEKERJA PENERIMA UPAH (PPU) -->
            <div class="tab-pane fade <?= $activeTab === 'ppu' ? 'show active' : '' ?>" id="pane-ppu" role="tabpanel" aria-labelledby="tab-ppu">
                <div class="accordion jk-accordion" id="accProsedurPpu">
                    <!-- Item 1: PPU Badan Usaha -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headPpuBuDaftar">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#colPpuBuDaftar" aria-expanded="true" aria-controls="colPpuBuDaftar">
                                Pendaftaran PPU Badan Usaha (Swasta, BUMN, BUMD)
                            </button>
                        </h2>
                        <div id="colPpuBuDaftar" class="accordion-collapse collapse show" aria-labelledby="headPpuBuDaftar" data-bs-parent="#accProsedurPpu">
                            <div class="accordion-body">
                                <p class="mb-2">Pemberi kerja wajib mendaftarkan seluruh pekerja beserta anggota keluarga intinya melalui tahapan berikut:</p>
                                <ol class="mb-3">
                                    <li class="mb-1">Badan usaha mendaftarkan entitas perusahaan melalui sistem perizinan berusaha terintegrasi (OSS) atau Kantor Cabang BPJS Kesehatan untuk memperoleh akun <strong>e-DABU</strong>.</li>
                                    <li class="mb-1">HRD / PIC badan usaha mengunggah data pekerja (NIK, No. KK, gaji pokok + tunjangan tetap, serta pilihan FKTP) ke aplikasi e-DABU.</li>
                                    <li class="mb-1">Sistem menerbitkan Nomor Virtual Account badan usaha sebagai dasar pembayaran iuran bulanan (4% pemberi kerja dan 1% pekerja).</li>
                                    <li class="mb-0">Setelah pembayaran iuran pertama lunas, kepesertaan pekerja dan keluarga inti langsung aktif dan Kartu KIS Digital dapat diakses lewat aplikasi Mobile JKN.</li>
                                </ol>
                                <a href="<?= base_url('layanan/edabu') ?>" class="btn btn-sm rounded-pill px-3 fw-semibold text-white" style="background-color: #16467e;">
                                    Lihat Informasi Layanan e-DABU
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Item 2: PPU Penyelenggara Negara -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headPpuPnDaftar">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#colPpuPnDaftar" aria-expanded="false" aria-controls="colPpuPnDaftar">
                                Pendaftaran PPU Penyelenggara Negara (ASN, TNI, Polri, Pejabat Negara)
                            </button>
                        </h2>
                        <div id="colPpuPnDaftar" class="accordion-collapse collapse" aria-labelledby="headPpuPnDaftar" data-bs-parent="#accProsedurPpu">
                            <div class="accordion-body">
                                <p class="mb-2">Pendaftaran dilakukan secara kolektif oleh satuan kerja / instansi kepegawaian atau secara mandiri melalui PANDAWA / Kantor Cabang dengan melampirkan:</p>
                                <ul class="mb-0">
                                    <li>SK Pengangkatan sebagai CPNS/PNS/PPPK, Prajurit TNI, Anggota Polri, atau Pejabat Negara.</li>
                                    <li>Daftar gaji terakhir yang menunjukkan potongan iuran Jaminan Kesehatan.</li>
                                    <li>e-KTP, Kartu Keluarga, serta surat nikah / akta kelahiran anak (untuk pendaftaran anggota keluarga inti maksimal 3 orang anak).</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 3: BAYI BARU LAHIR -->
            <div class="tab-pane fade <?= $activeTab === 'bayi-baru-lahir' ? 'show active' : '' ?>" id="pane-bbl" role="tabpanel" aria-labelledby="tab-bbl">
                <div class="accordion jk-accordion" id="accProsedurBbl">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headBblDaftar">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#colBblDaftar" aria-expanded="true" aria-controls="colBblDaftar">
                                Ketentuan &amp; Tata Cara Pendaftaran Bayi Baru Lahir
                            </button>
                        </h2>
                        <div id="colBblDaftar" class="accordion-collapse collapse show" aria-labelledby="headBblDaftar" data-bs-parent="#accProsedurBbl">
                            <div class="accordion-body">
                                <p class="mb-3">
                                    Bayi baru lahir dari peserta JKN-KIS wajib didaftarkan ke BPJS Kesehatan dan dibayarkan iurannya <strong>paling lambat 28 (dua puluh delapan) hari kalender sejak dilahirkan</strong>.
                                </p>

                                <h3 class="jk-sub-title">Dokumen yang Diperlukan</h3>
                                <ul class="mb-3">
                                    <li>Kartu JKN-KIS / NIK ibu kandung yang berstatus aktif.</li>
                                    <li>Surat Keterangan Lahir (SKL) asli dari dokter/bidan/rumah sakit atau Akta Kelahiran.</li>
                                    <li>Kartu Keluarga (KK) orang tua (jika bayi sudah masuk KK dan memiliki NIK, gunakan NIK bayi).</li>
                                </ul>

                                <h3 class="jk-sub-title">Ketentuan Khusus per Segmen</h3>
                                <ul class="mb-0">
                                    <li class="mb-1"><strong>Bayi dari Peserta PBI JK:</strong> Otomatis berhak didaftarkan sebagai peserta PBI JK dengan hak kelas perawatan yang sama dengan ibunya.</li>
                                    <li class="mb-1"><strong>Bayi dari Peserta PPU:</strong> Anak ke-1 sampai ke-3 didaftarkan oleh pemberi kerja atau melalui kanal layanan BPJS Kesehatan menggunakan SKL dan kartu JKN orang tua.</li>
                                    <li class="mb-0"><strong>Bayi dari Peserta PBPU / BP:</strong> Wajib didaftarkan paling lambat 28 hari sejak lahir dan segera melakukan pembayaran iuran pertama agar status kepesertaan langsung aktif tanpa masa tunggu 14 hari.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 4: PBI JK & PBPU PEMDA -->
            <div class="tab-pane fade <?= $activeTab === 'pbi-pemda' ? 'show active' : '' ?>" id="pane-pbi-pemda" role="tabpanel" aria-labelledby="tab-pbi-pemda">
                <div class="accordion jk-accordion" id="accProsedurPbi">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headPbiDaftar">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#colPbiDaftar" aria-expanded="true" aria-controls="colPbiDaftar">
                                Mekanisme Pendaftaran PBI Jaminan Kesehatan &amp; PBPU Pemda
                            </button>
                        </h2>
                        <div id="colPbiDaftar" class="accordion-collapse collapse show" aria-labelledby="headPbiDaftar" data-bs-parent="#accProsedurPbi">
                            <div class="accordion-body">
                                <h3 class="jk-sub-title mt-0">1. Penerima Bantuan Iuran Jaminan Kesehatan (PBI JK)</h3>
                                <p class="mb-3">
                                    Penetapan peserta PBI JK tidak dilakukan melalui pendaftaran individu langsung di kantor BPJS Kesehatan, melainkan melalui pendataan fakir miskin dan orang tidak mampu oleh <strong>Dinas Sosial kabupaten/kota</strong> yang diverifikasi dan ditetapkan oleh <strong>Kementerian Sosial RI</strong> dalam Data Terpadu Kesejahteraan Sosial (DTKS) / data tunggal sosial ekonomi nasional yang berlaku.
                                </p>

                                <h3 class="jk-sub-title">2. Penduduk yang Didaftarkan Pemda (PBPU Pemda)</h3>
                                <p class="mb-0">
                                    Warga yang belum terdaftar JKN dan memenuhi kriteria bantuan daerah dapat melapor ke kelurahan/desa atau Dinas Sosial / Dinas Kesehatan setempat dengan membawa e-KTP dan KK untuk diusulkan masuk kuota PBPU Pemda sesuai Perjanjian Kerja Sama (PKS) Pemerintah Daerah dengan BPJS Kesehatan.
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