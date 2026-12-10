<?php
/** @var array<int, array<string, mixed>> $cabang_list */
/** @var int $total_faskes */
$cabang_list  = isset($cabang_list) && is_array($cabang_list) ? $cabang_list : [];
$total_faskes = isset($total_faskes) ? (int) $total_faskes : 0;
?>
<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<style>
    .tk-hero {
        background: radial-gradient(circle at 85% 20%, rgba(0, 166, 81, 0.35), transparent 42%),
                    linear-gradient(135deg, #0252ad 0%, #1a4f85 55%, #0d3a6b 100%);
        padding-top: 128px;
        padding-bottom: 92px;
        position: relative;
        overflow: hidden;
    }
    .tk-glass-chip {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 16px;
        border-radius: 99px;
        background: rgba(255, 255, 255, 0.14);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.28);
        color: #ffffff;
        font-size: 0.78rem;
        font-weight: 600;
        letter-spacing: 0.04em;
    }
    .tk-overlap {
        margin-top: -48px;
        position: relative;
        z-index: 15;
    }
    .tk-stat-card {
        background: #ffffff;
        border-radius: 18px;
        padding: 20px;
        border: 1px solid rgba(15, 23, 42, 0.06);
        box-shadow: 0 12px 28px rgba(2, 82, 173, 0.08);
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .tk-stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 18px 34px rgba(2, 82, 173, 0.12);
    }
    .tk-subnav {
        position: sticky;
        top: 68px;
        z-index: 12;
        background: rgba(248, 250, 252, 0.9);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border-bottom: 1px solid rgba(15, 23, 42, 0.06);
    }
    .tk-subnav a {
        font-size: 0.84rem;
        font-weight: 600;
        color: #475569;
        text-decoration: none;
        padding: 7px 14px;
        border-radius: 99px;
        transition: 0.2s;
        white-space: nowrap;
    }
    .tk-subnav a:hover {
        background: rgba(2, 82, 173, 0.1);
        color: #0252ad;
    }
    .tk-section-eyebrow {
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #00a651;
    }
    .tk-timeline-card {
        position: relative;
        border-left: 3px solid #0252ad;
        padding: 16px 18px;
        background: #ffffff;
        border-radius: 0 16px 16px 0;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
        height: 100%;
    }
    .tk-year-badge {
        display: inline-block;
        font-size: 0.75rem;
        font-weight: 800;
        padding: 3px 10px;
        border-radius: 8px;
        background: rgba(2, 82, 173, 0.1);
        color: #0252ad;
        margin-bottom: 8px;
    }
    .tk-logo-stage {
        background: linear-gradient(145deg, #f8fafc, #eff6ff);
        border: 1px dashed rgba(2, 82, 173, 0.25);
        border-radius: 20px;
        padding: 36px 24px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        height: 100%;
    }
    .tk-color-dot {
        width: 14px;
        height: 14px;
        border-radius: 50%;
        display: inline-block;
        flex-shrink: 0;
        margin-top: 4px;
    }
</style>

<!-- 1. HERO BANNER -->
<section class="tk-hero text-white">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <span class="tk-glass-chip mb-3">
                    <i class="bi bi-heart-pulse"></i> TENTANG KAMI &middot; BPJS KESEHATAN
                </span>
                <h1 class="display-5 fw-bold mb-3" style="letter-spacing: -0.02em;">
                    Dengan Gotong Royong, Semua Tertolong
                </h1>
                <p class="lead mb-0 opacity-90" style="font-size: 1.02rem; max-width: 680px; line-height: 1.7;">
                    BPJS Kesehatan adalah badan hukum publik yang diamanatkan Undang-Undang untuk menyelenggarakan program Jaminan Kesehatan Nasional – Kartu Indonesia Sehat (JKN-KIS) bagi seluruh penduduk Indonesia secara adil, merata, dan berkesinambungan.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <div class="p-4 rounded-4 text-start" style="background: rgba(255,255,255,0.12); backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.25);">
                    <div class="small fw-semibold opacity-75 mb-1">Dasar Hukum Penyelenggaraan</div>
                    <div class="fw-bold mb-2">UU No. 24 Tahun 2011 tentang BPJS</div>
                    <p class="small opacity-90 mb-3">Bertanggung jawab langsung kepada Presiden Republik Indonesia dalam menyelenggarakan jaminan kesehatan nasional.</p>
                    <a href="<?= base_url('informasi/regulasi') ?>" class="btn btn-light btn-sm rounded-pill px-3 fw-semibold text-primary">
                        Lihat Regulasi Resmi &rarr;
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2. KARTU RINGKASAN BENTO MELAYANG -->
<section class="tk-overlap pb-4">
    <div class="container">
        <div class="row g-3">
            <div class="col-6 col-lg-3">
                <div class="tk-stat-card h-100">
                    <div class="text-primary fw-bold fs-3 mb-1">1968</div>
                    <div class="fw-bold text-dark small">Awal Pengabdian</div>
                    <div class="text-muted" style="font-size: 0.78rem;">Berawal dari BPDPK dan PT Askes hingga menjadi BPJS Kesehatan</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="tk-stat-card h-100">
                    <div class="text-success fw-bold fs-3 mb-1">JKN-KIS</div>
                    <div class="fw-bold text-dark small">Perlindungan Semesta</div>
                    <div class="text-muted" style="font-size: 0.78rem;">Layanan promotif, preventif, kuratif, hingga rehabilitatif</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="tk-stat-card h-100">
                    <div class="text-primary fw-bold fs-3 mb-1"><?= count($cabang_list) ?>+ Cabang</div>
                    <div class="fw-bold text-dark small">Jaringan Nasional</div>
                    <div class="text-muted" style="font-size: 0.78rem;">Kantor Cabang & layanan administrasi tersebar di seluruh Indonesia</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="tk-stat-card h-100">
                    <div class="text-success fw-bold fs-3 mb-1">165</div>
                    <div class="fw-bold text-dark small">Care Center 24 Jam</div>
                    <div class="text-muted" style="font-size: 0.78rem;">Didukung PANDAWA WhatsApp & <?= number_format($total_faskes) ?> Faskes mitra</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 3. SUB-NAVIGASI PILL CEPAT -->
<div class="tk-subnav py-2 mb-4">
    <div class="container d-flex align-items-center gap-2 overflow-auto">
        <a href="#profil-singkat">Profil Singkat</a>
        <a href="#sejarah">Sejarah & Transformasi</a>
        <a href="#visi-misi">Visi, Misi & Nilai</a>
        <a href="#makna-logo">Filosofi Logo</a>
        <a href="#segmen-peserta">Segmen Peserta JKN</a>
        <a href="#jaringan-cabang">Jaringan Kantor Cabang</a>
    </div>
</div>

<!-- 4. PROFIL SINGKAT -->
<section id="profil-singkat" class="py-4">
    <div class="container">
        <div class="bento-card p-4 p-md-5 bg-white">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <div class="tk-section-eyebrow mb-2">PROFIL SINGKAT</div>
                    <h3 class="fw-bold text-dark mb-3">Transformasi Jaminan Kesehatan Nasional (JKN-KIS)</h3>
                    <p class="text-secondary small mb-3" style="line-height: 1.85;">
                        Kesehatan adalah hak dasar setiap warga negara. Untuk mewujudkan perlindungan kesehatan yang menyeluruh bagi seluruh rakyat Indonesia, pemerintah mengesahkan <strong>Undang-Undang Nomor 40 Tahun 2004 tentang Sistem Jaminan Sosial Nasional (SJSN)</strong> dan <strong>Undang-Undang Nomor 24 Tahun 2011 tentang BPJS</strong>.
                    </p>
                    <p class="text-secondary small mb-0" style="line-height: 1.85;">
                        Berdasarkan amanat tersebut, PT Askes (Persero) resmi bertransformasi menjadi <strong>BPJS Kesehatan</strong> dan mulai beroperasi pada <strong>1 Januari 2014</strong>. Dengan prinsip kegotongroyongan, nirlaba, keterbukaan, kehati-hatian, dan akuntabilitas, BPJS Kesehatan memastikan setiap peserta memperoleh manfaat pemeliharaan kesehatan yang bermutu tanpa hambatan biaya.
                    </p>
                </div>
                <div class="col-lg-5">
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="p-3 rounded-4 border bg-light d-flex align-items-start gap-3">
                                <div class="bg-primary bg-opacity-10 text-primary rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 42px; height: 42px;">
                                    <i class="bi bi-hospital-fill fs-5"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark small">Fasilitas Kesehatan Tingkat Pertama (FKTP)</div>
                                    <div class="text-muted" style="font-size: 0.78rem;">Puskesmas, Klinik Pratama, Dokter Praktik Perorangan, dan Dokter Gigi mitra.</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="p-3 rounded-4 border bg-light d-flex align-items-start gap-3">
                                <div class="bg-success bg-opacity-10 text-success rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 42px; height: 42px;">
                                    <i class="bi bi-building-add fs-5"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark small">Fasilitas Kesehatan Rujukan (FKRTL)</div>
                                    <div class="text-muted" style="font-size: 0.78rem;">Rumah Sakit Pemerintah, Rumah Sakit Swasta, Klinik Utama, Apotek, dan Optik.</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="p-3 rounded-4 border bg-light d-flex align-items-start gap-3">
                                <div class="bg-info bg-opacity-10 text-info rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 42px; height: 42px;">
                                    <i class="bi bi-phone-fill fs-5"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark small">Transformasi Mutu Layanan Digital</div>
                                    <div class="text-muted" style="font-size: 0.78rem;">Antrean online, Kartu KIS Digital, Care Center 165, serta layanan WhatsApp PANDAWA.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 5. SEJARAH & TRANSFORMASI (1968 - SEKARANG) -->
<section id="sejarah" class="py-4">
    <div class="container">
        <div class="mb-4">
            <div class="tk-section-eyebrow mb-1">TONGGAK SEJARAH</div>
            <h3 class="fw-bold text-dark mb-1">Perjalanan & Transformasi Kelembagaan</h3>
            <p class="text-muted small mb-0">Lebih dari lima dekade membangun sistem jaminan kesehatan masyarakat Indonesia.</p>
        </div>

        <div class="row g-3">
            <div class="col-md-6 col-lg-4">
                <div class="tk-timeline-card">
                    <span class="tk-year-badge">1968</span>
                    <h6 class="fw-bold text-dark mb-1">Berdirinya BPDPK</h6>
                    <p class="text-secondary small mb-0">Pemerintah membentuk Badan Penyelenggara Dana Pemeliharaan Kesehatan (BPDPK) untuk menyelenggarakan pemeliharaan kesehatan bagi pegawai negeri dan penerima pensiun.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="tk-timeline-card">
                    <span class="tk-year-badge">1984</span>
                    <h6 class="fw-bold text-dark mb-1">Perum Husada Bhakti</h6>
                    <p class="text-secondary small mb-0">Melalui PP No. 22 & 23 Tahun 1984, status lembaga ditingkatkan menjadi Perusahaan Umum Husada Bhakti (PHB) guna memperluas jangkauan layanan kesehatan.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="tk-timeline-card">
                    <span class="tk-year-badge">1992</span>
                    <h6 class="fw-bold text-dark mb-1">PT Askes (Persero)</h6>
                    <p class="text-secondary small mb-0">Berdasarkan PP No. 6 Tahun 1992, Perum Husada Bhakti berubah bentuk menjadi BUMN PT Askes (Persero) yang melayani ASN, TNI/Polri, dan masyarakat komersial.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="tk-timeline-card" style="border-left-color: #00a651;">
                    <span class="tk-year-badge" style="background: rgba(0,166,81,0.12); color: #00a651;">2004 – 2011</span>
                    <h6 class="fw-bold text-dark mb-1">Amanat UU SJSN & UU BPJS</h6>
                    <p class="text-secondary small mb-0">UU No. 40 Tahun 2004 tentang SJSN dan UU No. 24 Tahun 2011 menetapkan transformasi PT Askes (Persero) menjadi badan hukum publik BPJS Kesehatan.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="tk-timeline-card" style="border-left-color: #00a651;">
                    <span class="tk-year-badge" style="background: rgba(0,166,81,0.12); color: #00a651;">1 Januari 2014</span>
                    <h6 class="fw-bold text-dark mb-1">Resmi Beroperasi sebagai BPJS Kesehatan</h6>
                    <p class="text-secondary small mb-0">BPJS Kesehatan resmi menyelenggarakan Program JKN-KIS yang mencakup seluruh penduduk Indonesia dalam satu sistem jaminan kesehatan terpadu.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="tk-timeline-card" style="border-left-color: #00a651;">
                    <span class="tk-year-badge" style="background: rgba(0,166,81,0.12); color: #00a651;">Kini</span>
                    <h6 class="fw-bold text-dark mb-1">Era Layanan Digital & UHC Nasional</h6>
                    <p class="text-secondary small mb-0">Inovasi Mobile JKN, PANDAWA, Program REHAB, dan KIS Digital memudahkan peserta mengakses pelayanan kesehatan cepat, mudah, dan setara.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 6. VISI, MISI & TATA NILAI -->
<section id="visi-misi" class="py-4">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <div class="bento-card p-4 h-100 text-white border-0" style="background: linear-gradient(145deg, #0252ad, #1a4f85);">
                    <span class="badge bg-white text-primary rounded-pill px-3 py-2 mb-3 fw-bold">VISI LEMBAGA</span>
                    <h4 class="fw-bold mb-3" style="line-height: 1.45;">
                        “Menjadi Badan Penyelenggara yang Dinamis, Akuntabel, dan Tepercaya untuk Mewujudkan Jaminan Kesehatan yang Berkualitas, Berkelanjutan, Berkeadilan, dan Inklusif.”
                    </h4>
                    <p class="small opacity-75 mb-0">
                        Hadir memastikan setiap penduduk Indonesia terlindungi secara kesehatan melalui semangat gotong royong nasional.
                    </p>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="bento-card p-4 h-100 bg-white">
                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2 mb-3 fw-bold">MISI LEMBAGA</span>
                    <div class="d-flex flex-column gap-3">
                        <div class="d-flex gap-3 align-items-start">
                            <span class="badge bg-primary rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 28px; height: 28px;">1</span>
                            <div class="small text-secondary" style="line-height: 1.7;">
                                <strong class="text-dark">Meningkatkan Kualitas Layanan:</strong> Memberikan pelayanan kesehatan yang mudah, cepat, dan setara kepada seluruh peserta JKN-KIS.
                            </div>
                        </div>
                        <div class="d-flex gap-3 align-items-start">
                            <span class="badge bg-primary rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 28px; height: 28px;">2</span>
                            <div class="small text-secondary" style="line-height: 1.7;">
                                <strong class="text-dark">Memperluas Cakupan Kepesertaan:</strong> Mencapai <em>Universal Health Coverage</em> (UHC) dengan menjaga keberlangsungan finansial Dana Jaminan Sosial.
                            </div>
                        </div>
                        <div class="d-flex gap-3 align-items-start">
                            <span class="badge bg-primary rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 28px; height: 28px;">3</span>
                            <div class="small text-secondary" style="line-height: 1.7;">
                                <strong class="text-dark">Transformasi Digital & Tata Kelola:</strong> Mengoptimalkan teknologi informasi serta memperkuat kolaborasi dengan fasilitas kesehatan dan pemangku kepentingan.
                            </div>
                        </div>
                    </div>

                    <hr class="my-4 opacity-25">
                    <div class="small fw-bold text-dark mb-2">Tata Nilai Organisasi (INISIATIF)</div>
                    <div class="d-flex flex-wrap gap-2">
                        <?php foreach (['Integritas', 'Kolaborasi', 'Pelayanan Prima', 'Inovatif'] as $nilai): ?>
                            <span class="badge bg-light text-dark border rounded-pill px-3 py-2 fw-semibold"><?= $nilai ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 7. FILOSOFI & MAKNA LOGO -->
<section id="makna-logo" class="py-4">
    <div class="container">
        <div class="bento-card p-4 p-md-5 bg-white">
            <div class="row align-items-center g-4">
                <div class="col-lg-4">
                    <div class="tk-logo-stage text-center">
                        <img src="<?= base_url('assets/images/BPJSL.png') ?>" alt="Logo BPJS Kesehatan" style="max-height: 95px; width: auto; object-fit: contain;" class="mb-3">
                        <div class="fw-bold text-dark small">Identitas Visual & Makna</div>
                        <div class="text-muted" style="font-size: 0.78rem;">Simbol gotong royong, kehidupan, dan perlindungan kesehatan</div>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="tk-section-eyebrow mb-1">IDENTITAS LEMBAGA</div>
                    <h4 class="fw-bold text-dark mb-3">Filosofi & Makna Logo BPJS Kesehatan</h4>
                    <div class="row g-3 small">
                        <div class="col-md-6">
                            <div class="d-flex gap-2 align-items-start p-3 rounded-3 bg-light h-100">
                                <span class="tk-color-dot" style="background: #00a651;"></span>
                                <div>
                                    <div class="fw-bold text-dark">Hijau — Kesehatan & Kehidupan</div>
                                    <div class="text-secondary">Melambangkan kehidupan yang sehat, keseimbangan, dan harapan akan kesejahteraan masyarakat Indonesia.</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex gap-2 align-items-start p-3 rounded-3 bg-light h-100">
                                <span class="tk-color-dot" style="background: #0252ad;"></span>
                                <div>
                                    <div class="fw-bold text-dark">Biru — Kepercayaan & Perlindungan</div>
                                    <div class="text-secondary">Mencerminkan rasa aman, profesionalisme, dan komitmen lembaga dalam menjaga amanat seluruh peserta JKN.</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="d-flex gap-2 align-items-start p-3 rounded-3 bg-light h-100">
                                <span class="tk-color-dot" style="background: #10b981;"></span>
                                <div>
                                    <div class="fw-bold text-dark">Simbol Saling Merangkul & Gotong Royong</div>
                                    <div class="text-secondary">Mewakili prinsip utama JKN-KIS: yang sehat membantu yang sakit, yang mampu membantu yang kurang mampu dalam satu kesatuan perlindungan nasional.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 8. 4 SEGMEN PESERTA JKN-KIS -->
<section id="segmen-peserta" class="py-4">
    <div class="container">
        <div class="mb-4">
            <div class="tk-section-eyebrow mb-1">KEPESERTAAN JKN-KIS</div>
            <h3 class="fw-bold text-dark mb-1">4 Segmen Peserta BPJS Kesehatan</h3>
            <p class="text-muted small mb-0">Seluruh penduduk Indonesia tercakup dalam empat kelompok kepesertaan Jaminan Kesehatan Nasional.</p>
        </div>

        <div class="row g-3">
            <?php
            $segmens = [
                ['kode' => 'PBI',  'nama' => 'Penerima Bantuan Iuran (PBI JK)', 'icon' => 'bi-people-fill', 'color' => 'primary', 'desc' => 'Fakir miskin dan orang tidak mampu yang iuran jaminan kesehatannya dibayarkan sepenuhnya oleh Pemerintah melalui APBN/APBD.'],
                ['kode' => 'PPU',  'nama' => 'Pekerja Penerima Upah (PPU)', 'icon' => 'bi-briefcase-fill', 'color' => 'success', 'desc' => 'ASN, TNI, Polri, pejabat negara, serta pegawai BUMN/BUMD dan swasta yang iurannya dibayarkan bersama oleh pemberi kerja dan pekerja.'],
                ['kode' => 'PBPU', 'nama' => 'Pekerja Bukan Penerima Upah (Mandiri)', 'icon' => 'bi-person-heart', 'color' => 'info', 'desc' => 'Pekerja sektor informal atau pekerja mandiri yang mendaftar dan membayar iuran bulanan secara mandiri sesuai pilihan kelas perawatan.'],
                ['kode' => 'BP',   'nama' => 'Bukan Pekerja (BP)', 'icon' => 'bi-award-fill', 'color' => 'warning', 'desc' => 'Penerima pensiun, veteran, perintis kemerdekaan, investor, serta pemberi kerja yang turut terdaftar dalam program JKN-KIS.'],
            ];
            foreach ($segmens as $sg):
            ?>
                <div class="col-md-6">
                    <div class="bento-card p-4 h-100 bg-white">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="bg-<?= $sg['color'] ?> bg-opacity-10 text-<?= $sg['color'] ?> rounded-3 d-inline-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                                <i class="bi <?= $sg['icon'] ?> fs-5"></i>
                            </div>
                            <span class="badge bg-light text-dark border rounded-pill px-3 py-1 fw-bold"><?= $sg['kode'] ?></span>
                        </div>
                        <h6 class="fw-bold text-dark mb-2"><?= $sg['nama'] ?></h6>
                        <p class="text-secondary small mb-0" style="line-height: 1.7;"><?= $sg['desc'] ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 9. JARINGAN KANTOR CABANG NASIONAL (DINAMIS DARI DATABASE) -->
<section id="jaringan-cabang" class="py-4 pb-5">
    <div class="container">
        <div class="bento-card p-4 p-md-5 bg-white">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
                <div>
                    <div class="tk-section-eyebrow mb-1">JARINGAN NASIONAL</div>
                    <h4 class="fw-bold text-dark mb-1">Kantor Cabang BPJS Kesehatan</h4>
                    <p class="text-muted small mb-0">Temukan Kantor Cabang pengelola pendaftaran, verifikasi berkas, dan pencetakan kartu KIS di wilayah Anda.</p>
                </div>
                <div style="min-width: 260px;">
                    <input type="text" id="filterCabangInput" class="form-control form-control-sm rounded-pill px-3" placeholder="Cari cabang, kanwil, atau provinsi...">
                </div>
            </div>

            <?php if (empty($cabang_list)): ?>
                <div class="alert alert-light border rounded-4 small text-muted mb-0">
                    Data jaringan Kantor Cabang belum tersedia di database.
                </div>
            <?php else: ?>
                <div class="row g-3" id="cabangGrid">
                    <?php foreach ($cabang_list as $cb): ?>
                        <?php $searchKey = strtolower(($cb['kode_cabang'] ?? '') . ' ' . ($cb['nama_cabang'] ?? '') . ' ' . ($cb['kanwil'] ?? '') . ' ' . ($cb['provinsi_cakupan'] ?? '')); ?>
                        <div class="col-md-6 col-lg-4 cabang-card-item" data-search="<?= esc($searchKey) ?>">
                            <div class="p-3 rounded-4 border bg-light h-100">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge bg-primary bg-opacity-10 text-primary fw-bold"><?= esc($cb['kode_cabang']) ?></span>
                                    <small class="text-muted fw-semibold"><?= esc($cb['kanwil']) ?></small>
                                </div>
                                <div class="fw-bold text-dark mb-1"><?= esc($cb['nama_cabang']) ?></div>
                                <div class="text-secondary small mb-1">
                                    <i class="bi bi-geo-alt-fill text-danger me-1"></i><?= esc($cb['alamat_cabang'] ?: $cb['provinsi_cakupan']) ?>
                                </div>
                                <?php if (!empty($cb['telepon'])): ?>
                                    <div class="text-muted small">
                                        <i class="bi bi-telephone-fill text-success me-1"></i><?= esc($cb['telepon']) ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="text-center mt-4 pt-3 border-top">
                <?php if (session()->get('isLoggedIn') === true): ?>
                    <a href="<?= base_url('dashboard/pendaftaran-jkn') ?>" class="btn btn-primary-custom rounded-pill px-4 py-2 me-2">
                        Status & Pendaftaran JKN-KIS
                    </a>
                    <a href="<?= base_url('dashboard') ?>" class="btn btn-outline-secondary rounded-pill px-4 py-2">
                        &larr; Kembali ke Dashboard
                    </a>
                <?php else: ?>
                    <a href="<?= base_url('register') ?>" class="btn btn-primary-custom rounded-pill px-4 py-2">
                        Daftar Kepesertaan JKN Sekarang
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>

<?= $this->section('extra-js') ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('filterCabangInput');
    const items = document.querySelectorAll('.cabang-card-item');
    if (input && items.length > 0) {
        input.addEventListener('input', function () {
            const q = this.value.trim().toLowerCase();
            items.forEach(card => {
                const hay = card.getAttribute('data-search') || '';
                card.style.display = (q === '' || hay.includes(q)) ? '' : 'none';
            });
        });
    }
});
</script>
<?= $this->endSection() ?>