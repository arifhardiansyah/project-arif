<?php
$pendaftar        = $pendaftar ?? [];
$pendaftar        = is_array($pendaftar) ? $pendaftar : [];
$alamat_aktif     = $alamat_aktif ?? null;
$alamat_aktif     = is_array($alamat_aktif) ? $alamat_aktif : null;
$faskes_aktif     = $faskes_aktif ?? [];
$faskes_aktif     = is_array($faskes_aktif) ? $faskes_aktif : [];
$card_only        = !empty($card_only);
$is_menunggak     = !empty($is_menunggak);
$jumlah_tunggakan = (int) ($jumlah_tunggakan ?? 0);
$total_tunggakan  = (int) ($total_tunggakan ?? 0);

$noKartuRaw = preg_replace('/\D/', '', (string) ($pendaftar['no_kartu_bpjs'] ?? '0001234567890'));
if ($noKartuRaw === '') {
    $noKartuRaw = '0001234567890';
}
$nikPeserta = (string) ($pendaftar['nik_pendaftar'] ?? '1234567890123456');
$namaKartu  = strtoupper((string) ($pendaftar['nama_pendaftar'] ?? 'NAMA PESERTA'));
$tglLahir   = !empty($pendaftar['tgl_lahir_pendaftar'])
    ? date('d-m-Y', strtotime((string) $pendaftar['tgl_lahir_pendaftar']))
    : '01-01-2000';

// Susun alamat maksimal 2 baris dari tabel alamat_peserta + wilayah
$alamatBaris1 = 'ALAMAT BELUM DILENGKAPI';
$alamatBaris2 = '';
if ($alamat_aktif) {
    $jalan = strtoupper(trim((string) ($alamat_aktif['alamat_jalan'] ?? '')));
    $rtrw  = trim((string) ($alamat_aktif['rt_rw'] ?? ''));
    $kel   = strtoupper(trim((string) ($alamat_aktif['nama_kelurahan'] ?? '')));
    $kec   = strtoupper(trim((string) ($alamat_aktif['nama_kecamatan'] ?? '')));
    $kab   = strtoupper(trim((string) ($alamat_aktif['nama_kab_kota'] ?? '')));

    $parts1 = array_filter([
        $jalan,
        $rtrw !== '' ? 'RT/RW ' . $rtrw : '',
        $kel !== '' ? 'KEL. ' . $kel : '',
    ]);
    $parts2 = array_filter([
        $kec !== '' ? 'KEC. ' . $kec : '',
        $kab,
    ]);

    if (!empty($parts1)) {
        $alamatBaris1 = implode(', ', $parts1);
    }
    $alamatBaris2 = implode(', ', $parts2);
}

// Ambil Faskes Tingkat I aktif (non dokter gigi)
$namaFaskesTk1 = 'FASKES TINGKAT I TERDAFTAR';
foreach ($faskes_aktif as $fa) {
    if (strtolower((string) ($fa['jenis_faskes'] ?? '')) !== 'dokter gigi' && !empty($fa['nama_faskes'])) {
        $namaFaskesTk1 = strtoupper((string) $fa['nama_faskes']);
        break;
    }
}

$syaratKetentuan = [
    'Kartu Peserta harap dibawa ketika berobat.',
    'Apabila kartu ini disalahgunakan akan dikenakan sanksi.',
    'Apabila ada perubahan atau kehilangan kartu, segera lapor ke kantor BPJS Kesehatan setempat.',
];
$careCenterText = 'BPJS Kesehatan Care Center 165';
$webText        = 'www.bpjs-kesehatan.go.id';
?>

<style>
  .bpjs-card-stage { display: grid; gap: 16px; justify-items: center; }
  .bpjs-flipbar { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; justify-content: center; }
  .bpjs-flipbar .bpjs-face-label {
    color: #5b6b62; font-size: .82rem; font-weight: 600;
    background: #f3f6f4; border: 1px solid #dce5df; border-radius: 99px;
    padding: 5px 12px;
  }
  .bpjs-btn {
    font: inherit; font-size: .85rem; cursor: pointer; border-radius: 8px;
    padding: 8px 14px; border: 1px solid #d5ded8; background: #ffffff; color: #14231b;
    transition: background .15s ease, border-color .15s ease;
  }
  .bpjs-btn:hover { background: #f2f5f3; }
  .bpjs-btn-primary { background: #0c8f4a; border-color: #0c8f4a; color: #ffffff; font-weight: 600; }
  .bpjs-btn-primary:hover { background: #086a37; border-color: #086a37; color: #ffffff; }

  /* Panggung 3D Interaktif Kartu KIS */
  .bpjs-scene {
    perspective: 1400px;
    width: 100%;
    max-width: 520px;
    padding: 8px 6px 18px;
    position: relative;
  }
  .bpjs-tilt-wrap {
    position: relative;
    width: 100%;
    transform-style: preserve-3d;
    transform: rotateX(4deg) rotateY(-5deg);
    transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1);
    will-change: transform;
  }
  .bpjs-tilt-wrap.is-tilting {
    transition: transform 0.08s linear;
  }
  .bpjs-card-floor-shadow {
    position: absolute;
    left: 6%;
    right: 6%;
    bottom: -14px;
    height: 26px;
    border-radius: 50%;
    background: radial-gradient(ellipse at center, rgba(15, 23, 42, 0.32) 0%, rgba(15, 23, 42, 0.08) 55%, transparent 78%);
    filter: blur(8px);
    pointer-events: none;
    transition: transform 0.25s ease, opacity 0.25s ease;
  }
  .bpjs-card3d {
    position: relative;
    width: 100%;
    aspect-ratio: 500/315;
    transition: transform .72s cubic-bezier(.25,.8,.25,1);
    transform-style: preserve-3d;
    cursor: pointer;
  }
  .bpjs-card3d.flipped { transform: rotateY(180deg); }
  .bpjs-card3d.is-suspended .bpjs-face svg {
    filter: grayscale(42%);
  }

  .bpjs-face {
    position: absolute;
    inset: 0;
    border-radius: 20px;
    overflow: hidden;
    backface-visibility: hidden;
    -webkit-backface-visibility: hidden;
    box-shadow:
      0 3px 0 rgba(15, 23, 42, 0.14),
      0 18px 38px rgba(15, 23, 42, 0.22),
      0 6px 14px rgba(15, 23, 42, 0.12),
      inset 0 1px 1px rgba(255, 255, 255, 0.65);
  }
  .bpjs-card3d.is-suspended .bpjs-face {
    box-shadow:
      0 3px 0 rgba(153, 27, 27, 0.22),
      0 18px 36px rgba(185, 28, 28, 0.22),
      0 6px 14px rgba(15, 23, 42, 0.12);
  }
  .bpjs-face svg {
    display: block;
    width: 100%;
    height: 100%;
  }
  .bpjs-face.back { transform: rotateY(180deg); }

  /* Kilau cahaya / laminasi 3D di atas kartu (tidak memengaruhi SVG ekspor PNG) */
  .bpjs-card-glare {
    position: absolute;
    inset: 0;
    border-radius: 20px;
    pointer-events: none;
    background: radial-gradient(
      circle at var(--glare-x, 28%) var(--glare-y, 22%),
      rgba(255, 255, 255, 0.34) 0%,
      rgba(255, 255, 255, 0.10) 32%,
      rgba(255, 255, 255, 0) 64%
    );
    mix-blend-mode: soft-light;
    opacity: var(--glare-o, 0.55);
    transition: opacity 0.25s ease;
  }
  .bpjs-face::after {
    content: "";
    position: absolute;
    inset: 0;
    border-radius: 20px;
    border: 1px solid rgba(255, 255, 255, 0.42);
    box-shadow: inset 0 -2px 5px rgba(15, 23, 42, 0.14);
    pointer-events: none;
  }

  @media (prefers-reduced-motion: reduce) {
    .bpjs-card3d,
    .bpjs-tilt-wrap { transition: none; transform: none; }
  }
  .bpjs-card-actions { display: flex; gap: 8px; flex-wrap: wrap; justify-content: center; }
  .bpjs-card-hint { font-size: .8rem; color: #5b6b62; margin: 0; text-align: center; }
</style>

<?php if ($is_menunggak): ?>
  <div class="alert alert-danger border-0 rounded-4 shadow-sm mb-3 d-flex align-items-center justify-content-between flex-wrap gap-2" role="alert" style="font-size: 12.5px;">
    <div>
      <i class="bi bi-exclamation-octagon-fill me-1"></i>
      <strong>KARTU KIS NONAKTIF SEMENTARA</strong> &mdash; Menunggak <?= max(1, $jumlah_tunggakan) ?> bulan
      (Total: <strong>Rp <?= number_format($total_tunggakan, 0, ',', '.') ?></strong>).
      Layanan FKTP terkunci hingga tunggakan iuran dilunasi.
    </div>
    <a href="<?= base_url('dashboard/iuran') ?>" class="btn btn-danger btn-sm rounded-pill px-3 fw-semibold">
      Bayar Tunggakan
    </a>
  </div>
<?php endif; ?>

<div class="bpjs-card-stage">
  <?php if (!$card_only): ?>
  <div class="bpjs-flipbar">
    <button type="button" id="btnFlipCard" class="bpjs-btn bpjs-btn-primary">
      <i class="bi bi-arrow-repeat me-1"></i> Balik kartu
    </button>
    <span id="bpjsFaceLabel" class="bpjs-face-label">Sisi depan</span>
  </div>
  <?php endif; ?>

  <div class="bpjs-scene" id="bpjsCardScene">
    <div class="bpjs-card-floor-shadow" id="bpjsCardShadow" aria-hidden="true"></div>
    <div class="bpjs-tilt-wrap" id="bpjsTiltWrap">
      <div class="bpjs-card3d <?= $is_menunggak ? 'is-suspended' : '' ?>" id="bpjsCard3d" title="Klik untuk membalik kartu KIS">

        <!-- ===== SISI DEPAN: KARTU INDONESIA SEHAT ===== -->
        <div class="bpjs-face front">
          <svg id="svgFront" viewBox="0 0 500 315" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" role="img" aria-label="Sisi depan Kartu Indonesia Sehat">
            <defs>
              <clipPath id="clipF"><rect width="500" height="315" rx="20"/></clipPath>
              <linearGradient id="kisTopGrad" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0" stop-color="#0b8f49"/>
                <stop offset="0.55" stop-color="#17a656"/>
                <stop offset="1" stop-color="#09733b"/>
              </linearGradient>
              <linearGradient id="kisRibbonBlue" x1="0" y1="0" x2="1" y2="0">
                <stop offset="0" stop-color="#0b5ea8"/>
                <stop offset="1" stop-color="#1d85d6"/>
              </linearGradient>
              <linearGradient id="kisBgLight" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0" stop-color="#ffffff"/>
                <stop offset="1" stop-color="#eef7f2"/>
              </linearGradient>
            </defs>

            <g clip-path="url(#clipF)">
              <!-- Latar Putih-Mint -->
              <rect width="500" height="315" fill="url(#kisBgLight)"/>

              <!-- Pita Hijau Atas Utama -->
              <path d="M0 0 H500 V158 C385 186 245 142 0 176 Z" fill="url(#kisTopGrad)"/>
              <!-- Aksen Gelombang Hijau Muda & Biru -->
              <path d="M0 168 C190 132 355 180 500 148 V170 C355 202 190 156 0 186 Z" fill="#8cc63f" opacity="0.9"/>
              <path d="M0 180 C205 150 365 204 500 166 V182 C365 218 205 168 0 196 Z" fill="url(#kisRibbonBlue)" opacity="0.92"/>

              <!-- Ornamen Lingkaran Lembut pada Area Hijau -->
              <circle cx="430" cy="45" r="78" fill="#ffffff" opacity="0.07"/>
              <circle cx="75" cy="120" r="65" fill="#8cc63f" opacity="0.14"/>

              <!-- Header Atas: Identitas Nasional -->
              <text x="26" y="34" font-family="'Segoe UI',Arial,sans-serif" font-size="10.5" font-weight="700" fill="#d9f9e6" letter-spacing="1.2">JAMINAN KESEHATAN NASIONAL</text>

              <?php if ($is_menunggak): ?>
              <!-- Stempel Status Nonaktif Sementara -->
              <rect x="308" y="18" width="168" height="24" rx="12" fill="#dc2626"/>
              <text x="392" y="33.5" text-anchor="middle" font-family="'Segoe UI',Arial,sans-serif" font-size="9.5" font-weight="800" fill="#ffffff" letter-spacing="0.6">NONAKTIF &bull; MENUNGGAK</text>
              <?php endif; ?>

              <!-- Judul Utama KARTU INDONESIA SEHAT -->
              <text x="26" y="84" font-family="'Segoe UI',Arial,sans-serif" font-size="29" font-weight="800" fill="#ffffff" letter-spacing="0.4">KARTU INDONESIA</text>
              <text x="26" y="118" font-family="'Segoe UI',Arial,sans-serif" font-size="31" font-weight="800" fill="#f5eb3b" letter-spacing="1.2">SEHAT</text>

              <!-- Chip Dekoratif & Nomor Kartu Ringkas -->
              <rect x="26" y="214" width="44" height="32" rx="6" fill="#e2e8f0" stroke="#cbd5e1" stroke-width="1"/>
              <line x1="26" y1="225" x2="70" y2="225" stroke="#94a3b8" stroke-width="1"/>
              <line x1="26" y1="236" x2="70" y2="236" stroke="#94a3b8" stroke-width="1"/>
              <line x1="48" y1="214" x2="48" y2="246" stroke="#94a3b8" stroke-width="1"/>

              <text x="82" y="227" font-family="'Segoe UI',Arial,sans-serif" font-size="9.5" font-weight="600" fill="#64748b">NOMOR KARTU PESERTA</text>
              <text x="82" y="245" font-family="'Lucida Console','Courier New',monospace" font-size="15.5" font-weight="700" fill="#0f172a" letter-spacing="1"><?= esc($noKartuRaw) ?></text>

              <!-- Logo Resmi BPJS Kesehatan di Kanan Bawah -->
              <g transform="translate(270, 238)">
                <!-- Simbol Gotong Royong 4 Figur & Palang Panah Hijau (100x100 -> 45x45) -->
                <g transform="translate(-2, 1) scale(0.45)">
                  <!-- 4 Figur Bergandengan (Simetri Putar 90 Derajat) -->
                  <g fill="#004289" transform="rotate(0 50 50)">
                    <circle cx="22.5" cy="22.5" r="9.2"/>
                    <path d="M29.8 14.0 C39.5 7.2 51.5 7.2 62.0 9.8 C52.5 12.2 42.5 19.5 32.8 27.0 A11.2 11.2 0 0 0 29.8 14.0 Z"/>
                    <path d="M14.8 30.8 A11.2 11.2 0 0 0 28.2 32.1 C26.8 39.5 23.0 46.0 19.8 52.0 C15.2 45.0 13.5 38.0 14.8 30.8 Z"/>
                  </g>
                  <g fill="#009b4c" transform="rotate(90 50 50)">
                    <circle cx="22.5" cy="22.5" r="9.2"/>
                    <path d="M29.8 14.0 C39.5 7.2 51.5 7.2 62.0 9.8 C52.5 12.2 42.5 19.5 32.8 27.0 A11.2 11.2 0 0 0 29.8 14.0 Z"/>
                    <path d="M14.8 30.8 A11.2 11.2 0 0 0 28.2 32.1 C26.8 39.5 23.0 46.0 19.8 52.0 C15.2 45.0 13.5 38.0 14.8 30.8 Z"/>
                  </g>
                  <g fill="#004289" transform="rotate(180 50 50)">
                    <circle cx="22.5" cy="22.5" r="9.2"/>
                    <path d="M29.8 14.0 C39.5 7.2 51.5 7.2 62.0 9.8 C52.5 12.2 42.5 19.5 32.8 27.0 A11.2 11.2 0 0 0 29.8 14.0 Z"/>
                    <path d="M14.8 30.8 A11.2 11.2 0 0 0 28.2 32.1 C26.8 39.5 23.0 46.0 19.8 52.0 C15.2 45.0 13.5 38.0 14.8 30.8 Z"/>
                  </g>
                  <g fill="#009b4c" transform="rotate(270 50 50)">
                    <circle cx="22.5" cy="22.5" r="9.2"/>
                    <path d="M29.8 14.0 C39.5 7.2 51.5 7.2 62.0 9.8 C52.5 12.2 42.5 19.5 32.8 27.0 A11.2 11.2 0 0 0 29.8 14.0 Z"/>
                    <path d="M14.8 30.8 A11.2 11.2 0 0 0 28.2 32.1 C26.8 39.5 23.0 46.0 19.8 52.0 C15.2 45.0 13.5 38.0 14.8 30.8 Z"/>
                  </g>

                  <!-- 4 Panah Hijau Membentuk Palang Medis Putih di Tengah -->
                  <g fill="#009b4c">
                    <path transform="rotate(0 50 50)" d="M38.5 39.0 V35.2 Q38.5 31.7 42.0 31.7 H55.0 V28.7 L61.5 35.2 L55.0 41.7 V38.7 H45.0 V45.5 Z"/>
                    <path transform="rotate(90 50 50)" d="M38.5 39.0 V35.2 Q38.5 31.7 42.0 31.7 H55.0 V28.7 L61.5 35.2 L55.0 41.7 V38.7 H45.0 V45.5 Z"/>
                    <path transform="rotate(180 50 50)" d="M38.5 39.0 V35.2 Q38.5 31.7 42.0 31.7 H55.0 V28.7 L61.5 35.2 L55.0 41.7 V38.7 H45.0 V45.5 Z"/>
                    <path transform="rotate(270 50 50)" d="M38.5 39.0 V35.2 Q38.5 31.7 42.0 31.7 H55.0 V28.7 L61.5 35.2 L55.0 41.7 V38.7 H45.0 V45.5 Z"/>
                  </g>
                </g>

                <text x="48" y="24" font-family="'Segoe UI',Arial,sans-serif" font-size="22" font-weight="800" fill="#004289">BPJS</text>
                <text x="105" y="24" font-family="'Segoe UI',Arial,sans-serif" font-size="19" font-weight="800" fill="#009b4c">Kesehatan</text>
                <text x="48" y="38" font-family="'Segoe UI',Arial,sans-serif" font-size="7.2" font-weight="600" fill="#475569">Badan Penyelenggara Jaminan Sosial</text>
              </g>

              <!-- Garis Bawah Halus -->
              <rect x="0" y="303" width="500" height="12" fill="<?= $is_menunggak ? '#dc2626' : '#0b5ea8' ?>"/>
              <rect x="0" y="303" width="210" height="12" fill="<?= $is_menunggak ? '#991b1b' : '#0c8f4a' ?>"/>
            </g>
          </svg>
          <div class="bpjs-card-glare" aria-hidden="true"></div>
        </div>

        <!-- ===== SISI BELAKANG: DATA PESERTA KIS + BARCODE + QR ===== -->
        <div class="bpjs-face back">
          <svg id="svgBack" viewBox="0 0 500 315" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" role="img" aria-label="Sisi belakang Kartu Indonesia Sehat">
            <defs>
              <clipPath id="clipB"><rect width="500" height="315" rx="20"/></clipPath>
            </defs>
            <g clip-path="url(#clipB)">
              <!-- Latar Putih Bersih -->
              <rect width="500" height="315" fill="#ffffff"/>
              <!-- Strip Header Hijau-Biru -->
              <rect x="0" y="0" width="500" height="32" fill="<?= $is_menunggak ? '#b91c1c' : '#0c8f4a' ?>"/>
              <polygon points="340,0 500,0 500,32 320,32" fill="<?= $is_menunggak ? '#7f1d1d' : '#0b5ea8' ?>"/>

              <text x="20" y="20" font-family="'Segoe UI',Arial,sans-serif" font-size="11.5" font-weight="800" fill="#ffffff" letter-spacing="0.6">KARTU INDONESIA SEHAT<?= $is_menunggak ? ' (NONAKTIF)' : '' ?></text>
              <text x="480" y="20" text-anchor="end" font-family="'Segoe UI',Arial,sans-serif" font-size="10" font-weight="700" fill="#e0f2fe">BPJS KESEHATAN</text>

              <!-- Barcode Code128 di Kiri Atas -->
              <image id="iBarcode" x="20" y="40" width="195" height="34" preserveAspectRatio="none"/>

              <!-- Tabel Data Peserta (Sisi Belakang) -->
              <g font-family="'Segoe UI',Arial,sans-serif" font-size="10.2" fill="#0f172a">
                <text x="20" y="92" font-weight="600" fill="#475569">Nomor Kartu</text>
                <text x="115" y="92" font-weight="700">: <?= esc($noKartuRaw) ?></text>

                <text x="20" y="109" font-weight="600" fill="#475569">Nama</text>
                <text x="115" y="109" font-weight="700">: <?= esc(mb_strimwidth($namaKartu, 0, 38, '...')) ?></text>

                <text x="20" y="126" font-weight="600" fill="#475569">Alamat</text>
                <text x="115" y="126" font-weight="600">: <?= esc(mb_strimwidth($alamatBaris1, 0, 44, '...')) ?></text>
                <?php if ($alamatBaris2 !== ''): ?>
                <text x="122" y="140" font-weight="600"><?= esc(mb_strimwidth($alamatBaris2, 0, 44, '...')) ?></text>
                <?php endif; ?>

                <text x="20" y="158" font-weight="600" fill="#475569">Tanggal Lahir</text>
                <text x="115" y="158" font-weight="600">: <?= esc($tglLahir) ?></text>

                <text x="20" y="175" font-weight="600" fill="#475569">NIK</text>
                <text x="115" y="175" font-weight="600">: <?= esc($nikPeserta) ?></text>

                <text x="20" y="192" font-weight="600" fill="#475569">Faskes Tingkat I</text>
                <text x="115" y="192" font-weight="700" fill="#0b5ea8">: <?= esc(mb_strimwidth($namaFaskesTk1, 0, 36, '...')) ?></text>
              </g>

              <!-- Garis Pemisah Syarat & Ketentuan -->
              <line x1="20" y1="204" x2="480" y2="204" stroke="#cbd5e1" stroke-width="1"/>

              <!-- Syarat & Ketentuan (3 Poin Resmi KIS) -->
              <text x="20" y="218" font-family="'Segoe UI',Arial,sans-serif" font-size="8.8" font-weight="700" fill="#0c8f4a">Syarat dan Ketentuan:</text>
              <g id="bList" font-family="'Segoe UI',Arial,sans-serif" font-size="8.6" font-weight="500" fill="#334155"></g>

              <!-- QR Code di Pojok Kanan Bawah -->
              <image id="iQr" x="414" y="212" width="66" height="66" preserveAspectRatio="xMidYMid meet"/>

              <!-- Footer Bar -->
              <rect x="0" y="286" width="500" height="29" fill="#f1f5f9"/>
              <text x="20" y="304" font-family="'Segoe UI',Arial,sans-serif" font-size="9.5" font-weight="700" fill="#0b5ea8"><?= esc($careCenterText) ?></text>
              <text x="480" y="304" text-anchor="end" font-family="'Segoe UI',Arial,sans-serif" font-size="9.5" font-weight="700" fill="#0c8f4a"><?= esc($webText) ?></text>
            </g>
          </svg>
          <div class="bpjs-card-glare" aria-hidden="true"></div>
        </div>

      </div>
    </div>
  </div>

  <?php if (!$card_only): ?>
  <div class="bpjs-card-actions">
    <button type="button" class="bpjs-btn bpjs-btn-primary" id="btnDlFrontCard">Unduh depan (PNG)</button>
    <button type="button" class="bpjs-btn bpjs-btn-primary" id="btnDlBackCard">Unduh belakang (PNG)</button>
  </div>
  <p class="bpjs-card-hint">Arahkan kursor untuk efek 3D, klik kartu atau tombol "Balik kartu" untuk melihat sisi belakang KIS, atau unduh PNG siap cetak.</p>
  <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
(function () {
  const NS = 'http://www.w3.org/2000/svg';
  const XL = 'http://www.w3.org/1999/xlink';
  const barcodeText = <?= json_encode($noKartuRaw) ?>;
  const qrPayload   = <?= json_encode($noKartuRaw . ' | ' . $nikPeserta . ' | ' . $namaKartu) ?>;
  const listItems   = <?= json_encode($syaratKetentuan) ?>;

  function setHref(el, url) {
    el.setAttribute('href', url);
    el.setAttributeNS(XL, 'xlink:href', url);
  }

  function barcodeDataURL(text) {
    if (typeof JsBarcode === 'undefined') return '';
    try {
      const cv = document.createElement('canvas');
      JsBarcode(cv, text || '0001234567890', {
        format: 'CODE128',
        width: 2,
        height: 46,
        displayValue: false,
        margin: 4,
        background: '#ffffff',
        lineColor: '#0f172a'
      });
      return cv.toDataURL('image/png');
    } catch (e) {
      return '';
    }
  }

  function qrDataURL(text) {
    if (typeof QRCode === 'undefined') return '';
    const tmp = document.createElement('div');
    tmp.style.cssText = 'position:fixed;left:-9999px;top:0';
    document.body.appendChild(tmp);
    let url = '';
    try {
      new QRCode(tmp, {
        text: text || ' ',
        width: 240,
        height: 240,
        colorDark: '#0f172a',
        colorLight: '#ffffff',
        correctLevel: QRCode.CorrectLevel.M
      });
      const cv = tmp.querySelector('canvas');
      if (cv) {
        const out = document.createElement('canvas');
        out.width = out.height = 264;
        const c = out.getContext('2d');
        c.fillStyle = '#ffffff';
        c.fillRect(0, 0, 264, 264);
        c.drawImage(cv, 12, 12, 240, 240);
        url = out.toDataURL('image/png');
      }
    } catch (e) {}
    document.body.removeChild(tmp);
    return url;
  }

  const measureCtx = document.createElement('canvas').getContext('2d');
  function wrapText(text, maxW) {
    measureCtx.font = '500 8.6px "Segoe UI",Arial,sans-serif';
    const words = text.split(/\s+/);
    const lines = [];
    let cur = '';
    words.forEach(function (w) {
      const t = cur ? cur + ' ' + w : w;
      if (measureCtx.measureText(t).width > maxW && cur) {
        lines.push(cur);
        cur = w;
      } else {
        cur = t;
      }
    });
    if (cur) lines.push(cur);
    return lines;
  }

  function renderBackList() {
    const g = document.getElementById('bList');
    if (!g) return;
    while (g.firstChild) g.removeChild(g.firstChild);
    let y = 231;
    const lh = 11.5;
    const gap = 3;
    listItems.forEach(function (it, i) {
      const n = document.createElementNS(NS, 'text');
      n.setAttribute('x', 20);
      n.setAttribute('y', y);
      n.textContent = (i + 1) + '.';
      g.appendChild(n);

      wrapText(it, 368).forEach(function (line) {
        const t = document.createElementNS(NS, 'text');
        t.setAttribute('x', 32);
        t.setAttribute('y', y);
        t.textContent = line;
        g.appendChild(t);
        y += lh;
      });
      y += gap;
    });
  }

  function initCard() {
    renderBackList();

    const bcEl = document.getElementById('iBarcode');
    if (bcEl) {
      const bcUrl = barcodeDataURL(barcodeText);
      if (bcUrl) {
        setHref(bcEl, bcUrl);
        bcEl.style.display = '';
      } else {
        bcEl.style.display = 'none';
      }
    }

    const qrEl = document.getElementById('iQr');
    if (qrEl) {
      const qrUrl = qrDataURL(qrPayload);
      if (qrUrl) {
        setHref(qrEl, qrUrl);
        qrEl.style.display = '';
      } else {
        qrEl.style.display = 'none';
      }
    }
  }

  const scene     = document.getElementById('bpjsCardScene');
  const tiltWrap  = document.getElementById('bpjsTiltWrap');
  const floorShd  = document.getElementById('bpjsCardShadow');
  const card      = document.getElementById('bpjsCard3d');
  const faceLabel = document.getElementById('bpjsFaceLabel');
  const btnFlip   = document.getElementById('btnFlipCard');

  function toggleFace() {
    if (!card) return;
    const isBack = card.classList.toggle('flipped');
    if (faceLabel) faceLabel.textContent = isBack ? 'Sisi belakang' : 'Sisi depan';
  }

  if (btnFlip) btnFlip.addEventListener('click', toggleFace);
  if (card) card.addEventListener('click', toggleFace);

  // Efek 3D Tilt & Kilau Cahaya mengikuti kursor
  const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (scene && tiltWrap && !prefersReduced) {
    scene.addEventListener('mousemove', function (e) {
      const rect = scene.getBoundingClientRect();
      const px = Math.min(1, Math.max(0, (e.clientX - rect.left) / rect.width));
      const py = Math.min(1, Math.max(0, (e.clientY - rect.top) / rect.height));
      const rotY = (px - 0.5) * 20;
      const rotX = (0.5 - py) * 16;

      tiltWrap.classList.add('is-tilting');
      tiltWrap.style.transform = 'rotateX(' + rotX.toFixed(2) + 'deg) rotateY(' + rotY.toFixed(2) + 'deg) scale(1.02)';
      tiltWrap.style.setProperty('--glare-x', (px * 100).toFixed(1) + '%');
      tiltWrap.style.setProperty('--glare-y', (py * 100).toFixed(1) + '%');
      tiltWrap.style.setProperty('--glare-o', '0.9');

      if (floorShd) {
        floorShd.style.transform = 'translateX(' + (-rotY * 0.9).toFixed(1) + 'px) scale(1.04)';
      }
    });

    scene.addEventListener('mouseleave', function () {
      tiltWrap.classList.remove('is-tilting');
      tiltWrap.style.transform = 'rotateX(4deg) rotateY(-5deg)';
      tiltWrap.style.setProperty('--glare-x', '28%');
      tiltWrap.style.setProperty('--glare-y', '22%');
      tiltWrap.style.setProperty('--glare-o', '0.55');

      if (floorShd) {
        floorShd.style.transform = 'translateX(0) scale(1)';
      }
    });
  }

  function downloadPng(svgId, filename) {
    const src = document.getElementById(svgId);
    if (!src) return;
    const svg = src.cloneNode(true);
    svg.setAttribute('width', 1500);
    svg.setAttribute('height', 945);
    svg.removeAttribute('style');
    const xml = new XMLSerializer().serializeToString(svg);
    const img = new Image();
    img.onload = function () {
      const cv = document.createElement('canvas');
      cv.width = 1500;
      cv.height = 945;
      cv.getContext('2d').drawImage(img, 0, 0, 1500, 945);
      cv.toBlob(function (blob) {
        const a = document.createElement('a');
        a.download = filename;
        a.href = URL.createObjectURL(blob);
        a.click();
        setTimeout(function () { URL.revokeObjectURL(a.href); }, 1000);
      }, 'image/png');
    };
    img.onerror = function () { alert('Gagal membuat gambar PNG. Gunakan browser versi terbaru.'); };
    img.src = 'data:image/svg+xml;charset=utf-8,' + encodeURIComponent(xml);
  }

  const btnDlFront = document.getElementById('btnDlFrontCard');
  const btnDlBack  = document.getElementById('btnDlBackCard');
  if (btnDlFront) btnDlFront.addEventListener('click', function () { downloadPng('svgFront', 'kartu-kis-depan.png'); });
  if (btnDlBack)  btnDlBack.addEventListener('click', function () { downloadPng('svgBack', 'kartu-kis-belakang.png'); });

  window.addEventListener('load', initCard);
  initCard();
})();
</script>