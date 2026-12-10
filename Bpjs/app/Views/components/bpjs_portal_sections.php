<?php
/** @var array<string, string> $settings */
$settings = isset($settings) && is_array($settings) ? $settings : [];

// Ambil data statistik dinamis yang diatur Admin di /admin/statistik
$parseStatList = static function (string $raw, array $defaults): array {
    if (trim($raw) === '') {
        return $defaults;
    }
    $parts = array_map(static fn ($v) => (float) str_replace(',', '.', trim($v)), explode(',', $raw));
    return count($parts) === count($defaults) ? $parts : $defaults;
};

$statTanggal      = (string) ($settings['stat_sumber_tanggal'] ?? '31 Agustus 2026');
$statPesertaTotal = (string) ($settings['stat_peserta_total'] ?? '284.514.113');
$statFktpTotal    = (string) ($settings['stat_fktp_total'] ?? '23.812');
$statRsTotal      = (string) ($settings['stat_rujukan_rs_total'] ?? '3.222');
$statApotekTotal  = (string) ($settings['stat_rujukan_apotek_total'] ?? '6.631');

$statPesertaData  = $parseStatList($settings['stat_peserta_data'] ?? '', [40.9, 7.5, 11.6, 16.0, 21.6, 1.2, 0.5, 0.7]);
$statFktpData     = $parseStatList($settings['stat_fktp_data'] ?? '', [18.2, 2.5, 29.0, 3.1, 5.0, 42.1, 0.1]);
$statRujukanData  = $parseStatList($settings['stat_rujukan_data'] ?? '', [1.2, 0.8, 0.5, 21.4, 8.9, 54.2, 13.0]);

/**
 * Memindai folder gambar di dalam public/assets/images beserta subfolder
 * untuk semua ekstensi gambar umum dan menangani spasi nama file dengan aman.
 */
$indexedImages = [];
(static function () use (&$indexedImages): void {
    $allowedExts = ['png', 'jpg', 'jpeg', 'jfif', 'webp', 'avif', 'gif', 'svg', 'bmp'];
    $scanRoots   = ['assets/images', 'images'];
    $fcPathNorm  = str_replace('\\', '/', rtrim(FCPATH, '/\\')) . '/';
    $baseRootUrl = rtrim(base_url(), '/');

    foreach ($scanRoots as $relRoot) {
        $absRoot = FCPATH . str_replace('/', DIRECTORY_SEPARATOR, $relRoot);
        if (!is_dir($absRoot)) {
            continue;
        }
        try {
            $iterator = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($absRoot, \FilesystemIterator::SKIP_DOTS)
            );
            $iterator->setMaxDepth(2);

            foreach ($iterator as $fileInfo) {
                if (!$fileInfo->isFile()) {
                    continue;
                }
                $ext = strtolower($fileInfo->getExtension());
                if (!in_array($ext, $allowedExts, true)) {
                    continue;
                }
                $absPath = str_replace('\\', '/', $fileInfo->getPathname());
                if (!str_starts_with(strtolower($absPath), strtolower($fcPathNorm))) {
                    continue;
                }
                $relPath  = substr($absPath, strlen($fcPathNorm));
                $baseName = strtolower(pathinfo($fileInfo->getFilename(), PATHINFO_FILENAME));
                $normName = preg_replace('/[^a-z0-9]+/', '', $baseName) ?? $baseName;
                $segments = array_map('rawurlencode', explode('/', $relPath));

                $indexedImages[] = [
                    'base' => $baseName,
                    'norm' => $normName,
                    'url'  => $baseRootUrl . '/' . implode('/', $segments),
                ];
            }
        } catch (\Throwable $e) {
            continue;
        }
    }
})();

$resolveBpjsImage = static function (array $candidates) use ($indexedImages): string {
    $normCandidates = array_map(
        static fn (string $c): string => preg_replace('/[^a-z0-9]+/', '', strtolower($c)) ?? strtolower($c),
        $candidates
    );

    foreach ($normCandidates as $cand) {
        foreach ($indexedImages as $img) {
            if ($img['norm'] === $cand) {
                return $img['url'];
            }
        }
    }

    foreach ($normCandidates as $cand) {
        if (strlen($cand) < 4) {
            continue;
        }
        foreach ($indexedImages as $img) {
            if (str_starts_with($img['norm'], $cand)) {
                return $img['url'];
            }
        }
    }

    return '';
};

$imgMobileJkn  = $resolveBpjsImage(['app', 'mobile-jkn-mockup', 'mobile jkn', 'mobile-jkn', 'mobilejkn', '0d3da528']);
$imgCallCenter = $resolveBpjsImage(['call center', 'call-center', 'care center', 'care-center-165', '63eeab34']);
$imgPandawa    = $resolveBpjsImage(['pandawa', 'pandawa-jkn', 'c8d03429']);
$imgUmum       = $resolveBpjsImage(['umum', 'info-umum', '97f553d8']);
$imgTender     = $resolveBpjsImage(['tender', 'info-tender']);
$imgPers       = $resolveBpjsImage(['pers', 'siaran pers', 'siaran-pers']);
$imgMajalah    = $resolveBpjsImage(['majalah', 'info-majalah']);
?>

<style>
    .bpjs-pill-tabs .nav-link {
        background-color: #f8fafc;
        color: #1e293b;
        border: 1px solid #cbd5e1;
        transition: all 0.2s ease;
    }
    .bpjs-pill-tabs .nav-link.active {
        background-color: #1a4f85 !important;
        color: #ffffff !important;
        border-color: #1a4f85 !important;
        box-shadow: 0 4px 12px rgba(26, 79, 133, 0.25);
    }
    .bpjs-illus-img {
        width: 100%;
        max-width: 420px;
        height: auto;
        object-fit: contain;
    }
</style>

<!-- =================================================================== -->
<!-- 1. DATA JKN (H2 -> H3, ukuran & bentuk asli dipertahankan)          -->
<!-- =================================================================== -->
<?php if (($settings['show_home_chart'] ?? '1') === '1'): ?>
<section class="py-5" style="background-color: #f8fafc;" aria-labelledby="heading-data-jkn">
    <div class="container">
        <div class="text-center mb-5">
            <h2 id="heading-data-jkn" class="fw-bold text-dark" style="font-size: 2.2rem;" data-lang-id="Data JKN" data-lang-en="JKN Data">Data JKN</h2>
        </div>

        <!-- Kartu 1: Jumlah Peserta JKN -->
        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4" style="background: #ffffff;">
            <div class="mb-3 border-bottom pb-3">
                <h3 class="h5 fw-bold text-dark mb-1"
                    data-lang-id="Jumlah Peserta JKN: <?= esc($statPesertaTotal) ?> Peserta"
                    data-lang-en="Total JKN Participants: <?= esc($statPesertaTotal) ?> Participants">
                    Jumlah Peserta JKN: <?= esc($statPesertaTotal) ?> Peserta
                </h3>
                <small class="text-muted"
                       data-lang-id="Sumber: Laporan Pengelolaan Program Jaminan Sosial Kesehatan s.d. <?= esc($statTanggal) ?>"
                       data-lang-en="Source: Health Social Security Program Management Report as of <?= esc($statTanggal) ?>">
                    Sumber: Laporan Pengelolaan Program Jaminan Sosial Kesehatan s.d. <?= esc($statTanggal) ?>
                </small>
            </div>
            <div class="row align-items-center">
                <div class="col-lg-6 text-center py-3">
                    <div style="max-width: 380px; margin: 0 auto; height: 320px;">
                        <canvas id="chartPesertaJKN" role="img" aria-label="Diagram lingkaran komposisi <?= esc($statPesertaTotal) ?> peserta JKN"></canvas>
                    </div>
                </div>
                <div class="col-lg-6">
                    <ul class="list-unstyled small lh-lg m-0">
                        <li class="d-flex align-items-center mb-2"><span class="rounded-circle me-2" aria-hidden="true" style="width: 12px; height: 12px; background-color: #d870ad;"></span> <span data-lang-id="Penerima Bantuan Iuran" data-lang-en="Contribution Assistance Recipients">Penerima Bantuan Iuran</span></li>
                        <li class="d-flex align-items-center mb-2"><span class="rounded-circle me-2" aria-hidden="true" style="width: 12px; height: 12px; background-color: #9393d6;"></span> <span data-lang-id="Pekerja Penerima Upah (PPU) Penyelenggara Negara" data-lang-en="Salaried Workers (PPU) State Organizers">Pekerja Penerima Upah (PPU) Penyelenggara Negara</span></li>
                        <li class="d-flex align-items-center mb-2"><span class="rounded-circle me-2" aria-hidden="true" style="width: 12px; height: 12px; background-color: #5bc0de;"></span> <span data-lang-id="PPU Non Penyelenggara Negara - BUMN" data-lang-en="Non-State Salaried Workers - BUMN">PPU Non Penyelenggara Negara - BUMN</span></li>
                        <li class="d-flex align-items-center mb-2"><span class="rounded-circle me-2" aria-hidden="true" style="width: 12px; height: 12px; background-color: #33cccc;"></span> <span data-lang-id="PPU Non Penyelenggara Negara - Swasta" data-lang-en="Non-State Salaried Workers - Private">PPU Non Penyelenggara Negara - Swasta</span></li>
                        <li class="d-flex align-items-center mb-2"><span class="rounded-circle me-2" aria-hidden="true" style="width: 12px; height: 12px; background-color: #4db8ff;"></span> <span data-lang-id="Pekerja Bukan Penerima Upah (PBPU)" data-lang-en="Non-Salaried Workers (PBPU)">Pekerja Bukan Penerima Upah (PBPU)</span></li>
                        <li class="d-flex align-items-center mb-2"><span class="rounded-circle me-2" aria-hidden="true" style="width: 12px; height: 12px; background-color: #66cc99;"></span> <span data-lang-id="Bukan Pekerja (BP) Penyelenggara Negara" data-lang-en="Non-Workers (BP) State Organizers">Bukan Pekerja (BP) Penyelenggara Negara</span></li>
                        <li class="d-flex align-items-center mb-2"><span class="rounded-circle me-2" aria-hidden="true" style="width: 12px; height: 12px; background-color: #ffdb4d;"></span> <span data-lang-id="Bukan Pekerja (BP) Non Penyelenggara Negara" data-lang-en="Non-Workers (BP) Non-State">Bukan Pekerja (BP) Non Penyelenggara Negara</span></li>
                        <li class="d-flex align-items-center"><span class="rounded-circle me-2" aria-hidden="true" style="width: 12px; height: 12px; background-color: #ff99bb;"></span> <span data-lang-id="Penduduk yang didaftarkan Pemerintah Daerah" data-lang-en="Residents registered by Local Government">Penduduk yang didaftarkan Pemerintah Daerah</span></li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Baris Bawah: Dua Kartu Berdampingan (FKTP & Faskes Rujukan) -->
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-100" style="background: #ffffff;">
                    <div class="mb-3 border-bottom pb-3">
                        <h3 class="h6 fw-bold text-dark mb-1"
                            data-lang-id="Jumlah Fasilitas Kesehatan Tingkat Pertama: <?= esc($statFktpTotal) ?> FKTP."
                            data-lang-en="Total First-Level Health Facilities: <?= esc($statFktpTotal) ?> FKTP.">
                            Jumlah Fasilitas Kesehatan Tingkat Pertama: <?= esc($statFktpTotal) ?> FKTP.
                        </h3>
                        <small class="text-muted"
                               data-lang-id="Sumber: Laporan Pengelolaan Program Jaminan Sosial Kesehatan s.d. <?= esc($statTanggal) ?>"
                               data-lang-en="Source: Health Social Security Program Management Report as of <?= esc($statTanggal) ?>">
                            Sumber: Laporan Pengelolaan Program Jaminan Sosial Kesehatan s.d. <?= esc($statTanggal) ?>
                        </small>
                    </div>
                    <div class="text-center py-2">
                        <div style="max-width: 280px; margin: 0 auto; height: 260px;">
                            <canvas id="chartFKTP" role="img" aria-label="Diagram lingkaran sebaran <?= esc($statFktpTotal) ?> Fasilitas Kesehatan Tingkat Pertama"></canvas>
                        </div>
                    </div>
                    <ul class="list-unstyled small lh-lg mt-3 mb-0">
                        <li class="d-flex align-items-center mb-1"><span class="rounded-circle me-2" aria-hidden="true" style="width: 10px; height: 10px; background-color: #c770af;"></span> <span data-lang-id="Dokter Praktik Perorangan" data-lang-en="Individual Practice Doctor">Dokter Praktik Perorangan</span></li>
                        <li class="d-flex align-items-center mb-1"><span class="rounded-circle me-2" aria-hidden="true" style="width: 10px; height: 10px; background-color: #b3b3e6;"></span> <span data-lang-id="Klinik POLRI" data-lang-en="POLRI Clinic">Klinik POLRI</span></li>
                        <li class="d-flex align-items-center mb-1"><span class="rounded-circle me-2" aria-hidden="true" style="width: 10px; height: 10px; background-color: #00bcd4;"></span> <span data-lang-id="Klinik Pratama" data-lang-en="Pratama Clinic">Klinik Pratama</span></li>
                        <li class="d-flex align-items-center mb-1"><span class="rounded-circle me-2" aria-hidden="true" style="width: 10px; height: 10px; background-color: #00e6e6;"></span> <span data-lang-id="Klinik TNI" data-lang-en="TNI Clinic">Klinik TNI</span></li>
                        <li class="d-flex align-items-center mb-1"><span class="rounded-circle me-2" aria-hidden="true" style="width: 10px; height: 10px; background-color: #99ffdd;"></span> <span data-lang-id="Praktik Dokter Gigi" data-lang-en="Dentist Practice">Praktik Dokter Gigi</span></li>
                        <li class="d-flex align-items-center mb-1"><span class="rounded-circle me-2" aria-hidden="true" style="width: 10px; height: 10px; background-color: #66cc66;"></span> <span data-lang-id="Puskesmas" data-lang-en="Public Health Center (Puskesmas)">Puskesmas</span></li>
                        <li class="d-flex align-items-center"><span class="rounded-circle me-2" aria-hidden="true" style="width: 10px; height: 10px; background-color: #e6b800;"></span> <span data-lang-id="RS D Pratama" data-lang-en="RS D Pratama">RS D Pratama</span></li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-100" style="background: #ffffff;">
                    <div class="mb-3 border-bottom pb-3">
                        <h3 class="h6 fw-bold text-dark mb-1"
                            data-lang-id="Jumlah Fasilitas Kesehatan Rujukan Tingkat Lanjutan: <?= esc($statRsTotal) ?> RS/Klinik Utama dan <?= esc($statApotekTotal) ?> Apotek/Optik."
                            data-lang-en="Total Advanced Referral Health Facilities: <?= esc($statRsTotal) ?> Hospitals/Main Clinics and <?= esc($statApotekTotal) ?> Pharmacies/Optics.">
                            Jumlah Fasilitas Kesehatan Rujukan Tingkat Lanjutan: <?= esc($statRsTotal) ?> RS/Klinik Utama dan <?= esc($statApotekTotal) ?> Apotek/Optik.
                        </h3>
                        <small class="text-muted"
                               data-lang-id="Sumber: Laporan Pengelolaan Program Jaminan Sosial Kesehatan s.d. <?= esc($statTanggal) ?>"
                               data-lang-en="Source: Health Social Security Program Management Report as of <?= esc($statTanggal) ?>">
                            Sumber: Laporan Pengelolaan Program Jaminan Sosial Kesehatan s.d. <?= esc($statTanggal) ?>
                        </small>
                    </div>
                    <div class="text-center py-2">
                        <div style="max-width: 280px; margin: 0 auto; height: 260px;">
                            <canvas id="chartRujukan" role="img" aria-label="Diagram lingkaran sebaran <?= esc($statRsTotal) ?> Rumah Sakit dan <?= esc($statApotekTotal) ?> Apotek atau Optik"></canvas>
                        </div>
                    </div>
                    <ul class="list-unstyled small lh-lg mt-3 mb-0">
                        <li class="d-flex align-items-center mb-1"><span class="rounded-circle me-2" aria-hidden="true" style="width: 10px; height: 10px; background-color: #ff9999;"></span> <span data-lang-id="Rumah Sakit Pemerintah Pusat - Kementerian" data-lang-en="Central Government Hospital - Ministry">Rumah Sakit Pemerintah Pusat - Kementerian</span></li>
                        <li class="d-flex align-items-center mb-1"><span class="rounded-circle me-2" aria-hidden="true" style="width: 10px; height: 10px; background-color: #cca3ff;"></span> <span data-lang-id="Rumah Sakit Pemerintah Pusat - TNI" data-lang-en="Central Government Hospital - TNI">Rumah Sakit Pemerintah Pusat - TNI</span></li>
                        <li class="d-flex align-items-center mb-1"><span class="rounded-circle me-2" aria-hidden="true" style="width: 10px; height: 10px; background-color: #00bcd4;"></span> <span data-lang-id="Rumah Sakit Pemerintah Pusat - Polri" data-lang-en="Central Government Hospital - Polri">Rumah Sakit Pemerintah Pusat - Polri</span></li>
                        <li class="d-flex align-items-center mb-1"><span class="rounded-circle me-2" aria-hidden="true" style="width: 10px; height: 10px; background-color: #66d9ff;"></span> <span data-lang-id="Rumah Sakit Pemerintah Daerah" data-lang-en="Local Government Hospital">Rumah Sakit Pemerintah Daerah</span></li>
                        <li class="d-flex align-items-center mb-1"><span class="rounded-circle me-2" aria-hidden="true" style="width: 10px; height: 10px; background-color: #33cc99;"></span> <span data-lang-id="Rumah Sakit Swasta" data-lang-en="Private Hospital">Rumah Sakit Swasta</span></li>
                        <li class="d-flex align-items-center mb-1"><span class="rounded-circle me-2" aria-hidden="true" style="width: 10px; height: 10px; background-color: #ffdb4d;"></span> <span data-lang-id="Apotek" data-lang-en="Pharmacy">Apotek</span></li>
                        <li class="d-flex align-items-center"><span class="rounded-circle me-2" aria-hidden="true" style="width: 10px; height: 10px; background-color: #ff80df;"></span> <span data-lang-id="Optik" data-lang-en="Optics">Optik</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- =================================================================== -->
<!-- 2. AJAKAN DOWNLOAD MOBILE JKN                                       -->
<!-- =================================================================== -->
<section class="py-5 bg-white border-top" aria-labelledby="heading-download-mobile-jkn">
    <div class="container py-3">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 order-2 order-lg-1">
                <h2 id="heading-download-mobile-jkn" class="fw-bold mb-3" style="font-size: 2.2rem; color: #1a4f85;" data-lang-id="Download Mobile JKN<br>Sekarang!" data-lang-en="Download Mobile JKN<br>Now!">
                    Download Mobile JKN<br>Sekarang!
                </h2>
                <p class="text-secondary lh-base mb-4" style="max-width: 500px;" data-lang-id="Dapatkan kemudahan akses layanan BPJS Kesehatan dalam satu genggaman. Daftar antrean online FKTP, ubah data peserta, cek iuran, skrining kesehatan, hingga akses Kartu KIS digital kapan saja dan di mana saja." data-lang-en="Get easy access to BPJS Health services in one hand. Register FKTP online queues, change participant data, check contributions, health screening, and access your digital KIS card anytime and anywhere.">
                    Dapatkan kemudahan akses layanan BPJS Kesehatan dalam satu genggaman. Daftar antrean online FKTP, ubah data peserta, cek iuran, skrining kesehatan, hingga akses Kartu KIS digital kapan saja dan di mana saja.
                </p>
                <div class="d-flex align-items-center gap-3 flex-wrap">
                    <a href="https://play.google.com/store/apps/details?id=app.bpjs.mobile" target="_blank" rel="noopener noreferrer" class="d-inline-block">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/7/78/Google_Play_Store_badge_EN.svg" alt="Unduh Mobile JKN di Google Play" loading="lazy" style="height: 46px; width: auto;">
                    </a>
                    <a href="https://apps.apple.com/id/app/mobile-jkn/id1237724132" target="_blank" rel="noopener noreferrer" class="d-inline-block">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/3/3c/Download_on_the_App_Store_Badge.svg" alt="Unduh Mobile JKN di App Store" loading="lazy" style="height: 46px; width: auto;">
                    </a>
                </div>
            </div>
            <div class="col-lg-6 order-1 order-lg-2 text-center">
                <?php if ($imgMobileJkn !== ''): ?>
                    <img src="<?= esc($imgMobileJkn) ?>" alt="Tampilan antarmuka aplikasi Mobile JKN pada ponsel pintar" loading="lazy" class="bpjs-illus-img" style="max-width: 390px;">
                <?php else: ?>
                    <div class="p-4 bg-light rounded-4 d-inline-flex flex-column align-items-center justify-content-center" style="max-width: 340px; width: 100%; min-height: 260px;">
                        <i class="bi bi-phone text-primary mb-2" style="font-size: 4rem;" aria-hidden="true"></i>
                        <div class="fw-bold text-dark">Aplikasi Mobile JKN</div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<div class="bg-light py-2"></div>

<!-- =================================================================== -->
<!-- 3. LAYANAN INFORMASI & ADMINISTRASI (Care Center 165 & Pandawa)     -->
<!-- =================================================================== -->
<section id="kontak" class="py-5 bg-white" aria-labelledby="heading-layanan-administrasi">
    <div class="container py-3">
        <div class="text-center mb-4">
            <h2 id="heading-layanan-administrasi" class="fw-bold text-dark" style="font-size: 2.2rem;" data-lang-id="Layanan Informasi dan Administrasi" data-lang-en="Information and Administration Services">Layanan Informasi dan Administrasi</h2>
        </div>

        <ul class="nav nav-pills bpjs-pill-tabs justify-content-center gap-2 mb-5" id="serviceTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active rounded-pill px-4 py-2 fw-semibold" id="care-tab" data-bs-toggle="pill" data-bs-target="#care-content" type="button" role="tab" aria-controls="care-content" aria-selected="true" data-lang-id="Care Center 165" data-lang-en="Care Center 165">Care Center 165</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link rounded-pill px-4 py-2 fw-semibold" id="pandawa-tab" data-bs-toggle="pill" data-bs-target="#pandawa-content" type="button" role="tab" aria-controls="pandawa-content" aria-selected="false" data-lang-id="Pandawa" data-lang-en="Pandawa">Pandawa</button>
            </li>
        </ul>

        <div class="tab-content" id="serviceTabContent">
            <!-- Care Center 165 -->
            <div class="tab-pane fade show active" id="care-content" role="tabpanel" aria-labelledby="care-tab">
                <div class="row align-items-center g-5">
                    <div class="col-lg-5 text-center">
                        <?php if ($imgCallCenter !== ''): ?>
                            <img src="<?= esc($imgCallCenter) ?>" alt="Ilustrasi petugas Care Center 165 BPJS Kesehatan" loading="lazy" class="bpjs-illus-img">
                        <?php else: ?>
                            <div class="p-4 bg-light rounded-4 d-inline-flex flex-column align-items-center justify-content-center" style="max-width: 340px; width: 100%; min-height: 260px;">
                                <i class="bi bi-headset text-success mb-2" style="font-size: 4rem;" aria-hidden="true"></i>
                                <div class="fw-bold text-dark">Care Center 165</div>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="col-lg-7">
                        <h3 class="h5 fw-bold mb-3" style="color: #1a4f85;" data-lang-id="Layanan BPJS Kesehatan Care Center 165:" data-lang-en="BPJS Health Care Center 165 Services:">Layanan BPJS Kesehatan Care Center 165:</h3>
                        <p class="text-secondary small lh-base mb-3" data-lang-id="<strong>Layanan Voice Interactive JKN (VIKA)</strong> merupakan layanan informasi melalui mesin penjawab dengan menu pilihan yang dapat dipilih peserta saat menghubungi layanan BPJS Kesehatan Care Center 165 untuk melakukan pengecekan status peserta dan tagihan iuran." data-lang-en="<strong>Voice Interactive JKN (VIKA)</strong> service is an information service through an answering machine with menu options to check membership status and bills.">
                            <strong>Layanan Voice Interactive JKN (VIKA)</strong> merupakan layanan informasi melalui mesin penjawab dengan menu pilihan yang dapat dipilih peserta saat menghubungi layanan BPJS Kesehatan Care Center 165 untuk melakukan pengecekan status peserta dan tagihan iuran.
                        </p>
                        <p class="text-secondary small lh-base mb-3" data-lang-id="<strong>Layanan Administrasi kepesertaan</strong> yang dilayani oleh agent Care Center 165 antara lain:<br>1. Pendaftaran peserta<br>2. Penambahan anggota keluarga<br>3. Mutasi dan perubahan data identitas, kelas perawatan, serta Faskes Tingkat Pertama." data-lang-en="<strong>Membership administration services</strong> handled by Care Center 165 agents include:<br>1. Participant registration<br>2. Family member addition<br>3. Identity, care class, and FKTP data changes.">
                            <strong>Layanan Administrasi kepesertaan</strong> yang dilayani oleh agent Care Center 165 antara lain:<br>
                            1. Pendaftaran peserta<br>
                            2. Penambahan anggota keluarga<br>
                            3. Mutasi dan perubahan data identitas, kelas perawatan, serta Faskes Tingkat Pertama.
                        </p>
                        <p class="text-secondary small lh-base mb-4">
                            Perubahan kelas perawatan (paling cepat sudah terdaftar 1 tahun dari kelas perawatan sebelumnya dan dalam status peserta aktif), perubahan nomor HP untuk login Mobile JKN, perubahan NPWP, e-mail, dan alamat domisili.
                        </p>
                        <a href="tel:165" class="btn btn-success rounded-pill px-4 py-2 fw-bold shadow-sm">
                            <i class="bi bi-telephone-fill me-2" aria-hidden="true"></i> Hubungi Care Center 165
                        </a>
                    </div>
                </div>
            </div>

            <!-- Pandawa -->
            <div class="tab-pane fade" id="pandawa-content" role="tabpanel" aria-labelledby="pandawa-tab">
                <div class="row align-items-center g-5">
                    <div class="col-lg-5 text-center">
                        <?php if ($imgPandawa !== ''): ?>
                            <img src="<?= esc($imgPandawa) ?>" alt="Ilustrasi layanan administrasi WhatsApp PANDAWA BPJS Kesehatan" loading="lazy" class="bpjs-illus-img">
                        <?php else: ?>
                            <div class="p-4 bg-light rounded-4 d-inline-flex flex-column align-items-center justify-content-center" style="max-width: 340px; width: 100%; min-height: 260px;">
                                <i class="bi bi-whatsapp text-success mb-2" style="font-size: 4rem;" aria-hidden="true"></i>
                                <div class="fw-bold text-dark">Layanan PANDAWA</div>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="col-lg-7">
                        <h3 class="h5 fw-bold mb-3" style="color: #1a4f85;" data-lang-id="Layanan PANDAWA BPJS Kesehatan:" data-lang-en="BPJS Health PANDAWA Service:">Layanan PANDAWA BPJS Kesehatan:</h3>
                        <p class="text-secondary small lh-base mb-3" data-lang-id="Layanan administrasi kepesertaan JKN secara online melalui pesan WhatsApp tanpa harus datang ke kantor cabang." data-lang-en="Online JKN membership administration service via WhatsApp messages without visiting the branch office.">
                            Layanan administrasi kepesertaan JKN secara online melalui pesan WhatsApp tanpa harus datang ke kantor cabang.
                        </p>
                        <ul class="list-unstyled small lh-lg text-secondary mb-4">
                            <li><i class="bi bi-check-circle-fill text-success me-2" aria-hidden="true"></i> Pendaftaran Peserta Baru (Bayi Baru Lahir, PPU PN, PBPU/Mandiri).</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2" aria-hidden="true"></i> Penambahan Anggota Keluarga.</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2" aria-hidden="true"></i> Perubahan Data Identitas, Kelas Perawatan, &amp; Faskes Tingkat Pertama.</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2" aria-hidden="true"></i> Penonaktifan Peserta &amp; Perbaikan Data Ganda.</li>
                        </ul>
                        <a href="https://wa.me/628118750400" target="_blank" rel="noopener noreferrer" class="btn btn-success rounded-pill px-4 py-2 fw-bold shadow-sm">
                            <i class="bi bi-whatsapp me-2" aria-hidden="true"></i> Chat PANDAWA (0811 8750 400)
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="bg-light py-2"></div>

<!-- =================================================================== -->
<!-- 4. INFORMASI TERBARU (4 Tab Lengkap dengan Ilustrasi Masing-Masing) -->
<!-- =================================================================== -->
<section class="py-5 bg-white" aria-labelledby="heading-informasi-terbaru">
    <div class="container py-3">
        <div class="text-center mb-4">
            <h2 id="heading-informasi-terbaru" class="fw-bold text-dark" style="font-size: 2.2rem;" data-lang-id="Informasi Terbaru" data-lang-en="Latest Information">Informasi Terbaru</h2>
        </div>

        <ul class="nav nav-pills bpjs-pill-tabs justify-content-center gap-2 mb-5" id="infoTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active rounded-pill px-4 py-2 fw-semibold" id="umum-tab" data-bs-toggle="pill" data-bs-target="#umum-content" type="button" role="tab" aria-controls="umum-content" aria-selected="true" data-lang-id="Umum" data-lang-en="General">Umum</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link rounded-pill px-4 py-2 fw-semibold" id="tender-tab" data-bs-toggle="pill" data-bs-target="#tender-content" type="button" role="tab" aria-controls="tender-content" aria-selected="false" data-lang-id="Tender" data-lang-en="Tender">Tender</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link rounded-pill px-4 py-2 fw-semibold" id="pers-tab" data-bs-toggle="pill" data-bs-target="#pers-content" type="button" role="tab" aria-controls="pers-content" aria-selected="false" data-lang-id="Siaran Pers" data-lang-en="Press Release">Siaran Pers</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link rounded-pill px-4 py-2 fw-semibold" id="majalah-tab" data-bs-toggle="pill" data-bs-target="#majalah-content" type="button" role="tab" aria-controls="majalah-content" aria-selected="false" data-lang-id="Majalah" data-lang-en="Magazine">Majalah</button>
            </li>
        </ul>

        <div class="tab-content" id="infoTabContent">
            <!-- TAB 1: UMUM -->
            <div class="tab-pane fade show active" id="umum-content" role="tabpanel" aria-labelledby="umum-tab">
                <div class="row align-items-center g-5">
                    <div class="col-lg-5 text-center">
                        <?php if ($imgUmum !== ''): ?>
                            <img src="<?= esc($imgUmum) ?>" alt="Ilustrasi arsip dokumen umum BPJS Kesehatan" loading="lazy" class="bpjs-illus-img">
                        <?php else: ?>
                            <div class="p-4 bg-light rounded-4 d-inline-flex flex-column align-items-center justify-content-center" style="max-width: 340px; width: 100%; min-height: 260px;">
                                <i class="bi bi-folder2-open text-primary mb-2" style="font-size: 4rem;" aria-hidden="true"></i>
                                <div class="fw-bold text-dark">Arsip Dokumen Umum</div>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="col-lg-7">
                        <div class="position-relative ps-4 border-start border-2 border-primary" style="margin-left: 8px;">
                            <div class="position-relative mb-3">
                                <span class="rounded-circle bg-primary position-absolute" aria-hidden="true" style="width: 12px; height: 12px; left: -31px; top: 14px; border: 2px solid #ffffff;"></span>
                                <div class="p-3 bg-white rounded-3 border shadow-sm">
                                    <small class="text-success fw-bold d-block mb-1">31 Agustus 2026</small>
                                    <a href="<?= base_url('berita') ?>" class="text-decoration-none text-dark fw-semibold" style="font-size: 0.95rem;">Realisasi Beban Jaminan Kesehatan Sampai Dengan Juni 2026</a>
                                </div>
                            </div>
                            <div class="position-relative mb-3">
                                <span class="rounded-circle bg-primary position-absolute" aria-hidden="true" style="width: 12px; height: 12px; left: -31px; top: 14px; border: 2px solid #ffffff;"></span>
                                <div class="p-3 bg-white rounded-3 border shadow-sm">
                                    <small class="text-success fw-bold d-block mb-1">28 Agustus 2026</small>
                                    <a href="<?= base_url('berita/pengumuman') ?>" class="text-decoration-none text-dark fw-semibold" style="font-size: 0.95rem;">Pengumuman Nominasi Pemenang Lomba Karya Jurnalistik BPJS Kesehatan Tahun 2026</a>
                                </div>
                            </div>
                            <div class="position-relative mb-3">
                                <span class="rounded-circle bg-primary position-absolute" aria-hidden="true" style="width: 12px; height: 12px; left: -31px; top: 14px; border: 2px solid #ffffff;"></span>
                                <div class="p-3 bg-white rounded-3 border shadow-sm">
                                    <small class="text-success fw-bold d-block mb-1">31 Juli 2026</small>
                                    <a href="<?= base_url('informasi/regulasi') ?>" class="text-decoration-none text-dark fw-semibold" style="font-size: 0.95rem;">Nota Kesepahaman Antara BPJS Kesehatan Dengan Universitas Terkait Tridarma</a>
                                </div>
                            </div>
                            <div class="position-relative">
                                <span class="rounded-circle bg-primary position-absolute" aria-hidden="true" style="width: 12px; height: 12px; left: -31px; top: 14px; border: 2px solid #ffffff;"></span>
                                <div class="p-3 bg-white rounded-3 border shadow-sm">
                                    <small class="text-success fw-bold d-block mb-1">19 Mei 2026</small>
                                    <a href="<?= base_url('tentang-kami') ?>" class="text-decoration-none text-dark fw-semibold" style="font-size: 0.95rem;">Daftar Penghargaan BPJS Kesehatan Tahun 2025</a>
                                </div>
                            </div>
                        </div>
                        <div class="text-center text-lg-start mt-4 ps-lg-4">
                            <a href="<?= base_url('berita') ?>" class="btn btn-outline-primary rounded-pill px-4 py-2 fw-semibold shadow-sm" style="font-size: 0.9rem;" data-lang-id="Lihat Lebih Lengkap" data-lang-en="View More">Lihat Lebih Lengkap</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 2: TENDER -->
            <div class="tab-pane fade" id="tender-content" role="tabpanel" aria-labelledby="tender-tab">
                <div class="row align-items-center g-5">
                    <div class="col-lg-5 text-center">
                        <?php if ($imgTender !== ''): ?>
                            <img src="<?= esc($imgTender) ?>" alt="Ilustrasi pengumuman tender BPJS Kesehatan" loading="lazy" class="bpjs-illus-img">
                        <?php else: ?>
                            <div class="p-4 bg-light rounded-4 d-inline-flex flex-column align-items-center justify-content-center" style="max-width: 340px; width: 100%; min-height: 260px;">
                                <i class="bi bi-file-earmark-check text-primary mb-2" style="font-size: 4rem;" aria-hidden="true"></i>
                                <div class="fw-bold text-dark">Informasi Tender</div>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="col-lg-7">
                        <div class="position-relative ps-4 border-start border-2 border-primary" style="margin-left: 8px;">
                            <div class="position-relative mb-3">
                                <span class="rounded-circle bg-primary position-absolute" aria-hidden="true" style="width: 12px; height: 12px; left: -31px; top: 14px; border: 2px solid #ffffff;"></span>
                                <div class="p-3 bg-white rounded-3 border shadow-sm">
                                    <small class="text-success fw-bold d-block mb-1">01 September 2026</small>
                                    <a href="<?= base_url('berita/pengumuman') ?>" class="text-decoration-none text-dark fw-semibold" style="font-size: 0.95rem;">Pengumuman Pengadaan Infrastruktur Keamanan Siber Layanan Digital JKN 2026</a>
                                </div>
                            </div>
                            <div class="position-relative mb-3">
                                <span class="rounded-circle bg-primary position-absolute" aria-hidden="true" style="width: 12px; height: 12px; left: -31px; top: 14px; border: 2px solid #ffffff;"></span>
                                <div class="p-3 bg-white rounded-3 border shadow-sm">
                                    <small class="text-success fw-bold d-block mb-1">18 Agustus 2026</small>
                                    <a href="<?= base_url('berita/pengumuman') ?>" class="text-decoration-none text-dark fw-semibold" style="font-size: 0.95rem;">Tender Terbuka Jasa Percetakan &amp; Distribusi Kartu Indonesia Sehat (KIS) Regional</a>
                                </div>
                            </div>
                            <div class="position-relative">
                                <span class="rounded-circle bg-primary position-absolute" aria-hidden="true" style="width: 12px; height: 12px; left: -31px; top: 14px; border: 2px solid #ffffff;"></span>
                                <div class="p-3 bg-white rounded-3 border shadow-sm">
                                    <small class="text-success fw-bold d-block mb-1">05 Agustus 2026</small>
                                    <a href="<?= base_url('berita/pengumuman') ?>" class="text-decoration-none text-dark fw-semibold" style="font-size: 0.95rem;">Pengumuman Hasil Prakualifikasi Penyedia Perangkat Jaringan Kantor Cabang</a>
                                </div>
                            </div>
                        </div>
                        <div class="text-center text-lg-start mt-4 ps-lg-4">
                            <a href="<?= base_url('berita/pengumuman') ?>" class="btn btn-outline-primary rounded-pill px-4 py-2 fw-semibold shadow-sm" style="font-size: 0.9rem;">Lihat Semua Pengumuman Tender</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 3: SIARAN PERS -->
            <div class="tab-pane fade" id="pers-content" role="tabpanel" aria-labelledby="pers-tab">
                <div class="row align-items-center g-5">
                    <div class="col-lg-5 text-center">
                        <?php if ($imgPers !== ''): ?>
                            <img src="<?= esc($imgPers) ?>" alt="Ilustrasi siaran pers BPJS Kesehatan" loading="lazy" class="bpjs-illus-img">
                        <?php else: ?>
                            <div class="p-4 bg-light rounded-4 d-inline-flex flex-column align-items-center justify-content-center" style="max-width: 340px; width: 100%; min-height: 260px;">
                                <i class="bi bi-megaphone text-primary mb-2" style="font-size: 4rem;" aria-hidden="true"></i>
                                <div class="fw-bold text-dark">Siaran Pers</div>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="col-lg-7">
                        <div class="position-relative ps-4 border-start border-2 border-primary" style="margin-left: 8px;">
                            <div class="position-relative mb-3">
                                <span class="rounded-circle bg-primary position-absolute" aria-hidden="true" style="width: 12px; height: 12px; left: -31px; top: 14px; border: 2px solid #ffffff;"></span>
                                <div class="p-3 bg-white rounded-3 border shadow-sm">
                                    <small class="text-success fw-bold d-block mb-1">29 Agustus 2026</small>
                                    <a href="<?= base_url('berita') ?>" class="text-decoration-none text-dark fw-semibold" style="font-size: 0.95rem;">Transformasi Mutu Layanan: Antrean Online FKTP Pangkas Waktu Tunggu Pasien Hingga 60%</a>
                                </div>
                            </div>
                            <div class="position-relative mb-3">
                                <span class="rounded-circle bg-primary position-absolute" aria-hidden="true" style="width: 12px; height: 12px; left: -31px; top: 14px; border: 2px solid #ffffff;"></span>
                                <div class="p-3 bg-white rounded-3 border shadow-sm">
                                    <small class="text-success fw-bold d-block mb-1">15 Agustus 2026</small>
                                    <a href="<?= base_url('berita') ?>" class="text-decoration-none text-dark fw-semibold" style="font-size: 0.95rem;">Cakupan UHC Nasional Terus Bertumbuh, Lebih dari <?= esc($statPesertaTotal) ?> Penduduk Terlindungi JKN-KIS</a>
                                </div>
                            </div>
                            <div class="position-relative">
                                <span class="rounded-circle bg-primary position-absolute" aria-hidden="true" style="width: 12px; height: 12px; left: -31px; top: 14px; border: 2px solid #ffffff;"></span>
                                <div class="p-3 bg-white rounded-3 border shadow-sm">
                                    <small class="text-success fw-bold d-block mb-1">02 Agustus 2026</small>
                                    <a href="<?= base_url('berita') ?>" class="text-decoration-none text-dark fw-semibold" style="font-size: 0.95rem;">BPJS Kesehatan Perluas Akses Skrining Riwayat Kesehatan Mandiri Melalui Mobile JKN</a>
                                </div>
                            </div>
                        </div>
                        <div class="text-center text-lg-start mt-4 ps-lg-4">
                            <a href="<?= base_url('berita') ?>" class="btn btn-outline-primary rounded-pill px-4 py-2 fw-semibold shadow-sm" style="font-size: 0.9rem;">Lihat Semua Siaran Pers</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 4: MAJALAH -->
            <div class="tab-pane fade" id="majalah-content" role="tabpanel" aria-labelledby="majalah-tab">
                <div class="row align-items-center g-5">
                    <div class="col-lg-5 text-center">
                        <?php if ($imgMajalah !== ''): ?>
                            <img src="<?= esc($imgMajalah) ?>" alt="Ilustrasi majalah dan publikasi BPJS Kesehatan" loading="lazy" class="bpjs-illus-img">
                        <?php else: ?>
                            <div class="p-4 bg-light rounded-4 d-inline-flex flex-column align-items-center justify-content-center" style="max-width: 340px; width: 100%; min-height: 260px;">
                                <i class="bi bi-book text-primary mb-2" style="font-size: 4rem;" aria-hidden="true"></i>
                                <div class="fw-bold text-dark">Majalah &amp; Publikasi</div>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="col-lg-7">
                        <div class="position-relative ps-4 border-start border-2 border-primary" style="margin-left: 8px;">
                            <div class="position-relative mb-3">
                                <span class="rounded-circle bg-primary position-absolute" aria-hidden="true" style="width: 12px; height: 12px; left: -31px; top: 14px; border: 2px solid #ffffff;"></span>
                                <div class="p-3 bg-white rounded-3 border shadow-sm">
                                    <small class="text-success fw-bold d-block mb-1">Edisi Agustus 2026</small>
                                    <a href="<?= base_url('informasi/regulasi') ?>" class="text-decoration-none text-dark fw-semibold" style="font-size: 0.95rem;">Majalah Info BPJS Kesehatan: Inovasi Digitalisasi Layanan Primer &amp; Rujukan</a>
                                </div>
                            </div>
                            <div class="position-relative mb-3">
                                <span class="rounded-circle bg-primary position-absolute" aria-hidden="true" style="width: 12px; height: 12px; left: -31px; top: 14px; border: 2px solid #ffffff;"></span>
                                <div class="p-3 bg-white rounded-3 border shadow-sm">
                                    <small class="text-success fw-bold d-block mb-1">Edisi Juli 2026</small>
                                    <a href="<?= base_url('informasi/regulasi') ?>" class="text-decoration-none text-dark fw-semibold" style="font-size: 0.95rem;">Buletin JKN-KIS: Panduan Lengkap Program REHAB dan Pembayaran Iuran Berkala</a>
                                </div>
                            </div>
                            <div class="position-relative">
                                <span class="rounded-circle bg-primary position-absolute" aria-hidden="true" style="width: 12px; height: 12px; left: -31px; top: 14px; border: 2px solid #ffffff;"></span>
                                <div class="p-3 bg-white rounded-3 border shadow-sm">
                                    <small class="text-success fw-bold d-block mb-1">Edisi Juni 2026</small>
                                    <a href="<?= base_url('informasi/faq') ?>" class="text-decoration-none text-dark fw-semibold" style="font-size: 0.95rem;">Buku Saku Peserta JKN-KIS: Hak, Kewajiban, &amp; Alur Pelayanan Berjenjang</a>
                                </div>
                            </div>
                        </div>
                        <div class="text-center text-lg-start mt-4 ps-lg-4">
                            <a href="<?= base_url('informasi/regulasi') ?>" class="btn btn-outline-primary rounded-pill px-4 py-2 fw-semibold shadow-sm" style="font-size: 0.9rem;">Lihat Arsip Publikasi &amp; Regulasi</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php if (($settings['show_home_chart'] ?? '1') === '1'): ?>
<script>
document.addEventListener("DOMContentLoaded", function() {
    if (typeof Chart === 'undefined') return;
    if (typeof ChartDataLabels !== 'undefined') {
        Chart.register(ChartDataLabels);
    }

    const commonOptions = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            datalabels: {
                color: '#ffffff',
                font: { weight: 'bold', size: 11, family: 'Inter' },
                formatter: (value) => value + '%'
            }
        }
    };

    const ctxPeserta = document.getElementById('chartPesertaJKN');
    if (ctxPeserta) {
        new Chart(ctxPeserta.getContext('2d'), {
            type: 'pie',
            data: {
                labels: ['PBI', 'PPU Negara', 'PPU BUMN', 'PPU Swasta', 'PBPU', 'BP Negara', 'BP Non Negara', 'Pemda'],
                datasets: [{
                    data: <?= json_encode($statPesertaData) ?>,
                    backgroundColor: ['#d870ad', '#9393d6', '#5bc0de', '#33cccc', '#4db8ff', '#66cc99', '#ffdb4d', '#ff99bb'],
                    borderWidth: 1,
                    borderColor: '#ffffff'
                }]
            },
            options: commonOptions
        });
    }

    const ctxFKTP = document.getElementById('chartFKTP');
    if (ctxFKTP) {
        new Chart(ctxFKTP.getContext('2d'), {
            type: 'pie',
            data: {
                labels: ['Dokter Perorangan', 'Klinik POLRI', 'Klinik Pratama', 'Klinik TNI', 'Dokter Gigi', 'Puskesmas', 'RS D Pratama'],
                datasets: [{
                    data: <?= json_encode($statFktpData) ?>,
                    backgroundColor: ['#c770af', '#b3b3e6', '#00bcd4', '#00e6e6', '#99ffdd', '#66cc66', '#e6b800'],
                    borderWidth: 1,
                    borderColor: '#ffffff'
                }]
            },
            options: commonOptions
        });
    }

    const ctxRujukan = document.getElementById('chartRujukan');
    if (ctxRujukan) {
        new Chart(ctxRujukan.getContext('2d'), {
            type: 'pie',
            data: {
                labels: ['Pusat - Kementerian', 'Pusat - TNI', 'Pusat - Polri', 'Pemerintah Daerah', 'Swasta', 'Apotek', 'Optik'],
                datasets: [{
                    data: <?= json_encode($statRujukanData) ?>,
                    backgroundColor: ['#ff9999', '#cca3ff', '#00bcd4', '#66d9ff', '#33cc99', '#ffdb4d', '#ff80df'],
                    borderWidth: 1,
                    borderColor: '#ffffff'
                }]
            },
            options: commonOptions
        });
    }
});
</script>
<?php endif; ?>