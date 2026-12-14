<?php
static $bpjsTileIconCssLoaded = false;
static $bpjsTileIconSeq       = 0;

$bpjsTileIconSeq++;
$u       = 'ic' . $bpjsTileIconSeq;
$iconKey = strtolower(trim((string) ($key ?? '')));
?>
<?php if (!$bpjsTileIconCssLoaded): ?>
<?php $bpjsTileIconCssLoaded = true; ?>
<style>
.bpjs-tile-icon {
    width: 66px;
    height: 66px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    transition: transform 0.22s ease;
}
.bpjs-tile-icon svg {
    width: 100%;
    height: 100%;
    display: block;
}
.bpjs-square-tile:hover .bpjs-tile-icon {
    transform: translateY(-2px) scale(1.05);
}
</style>
<?php endif; ?>

<span class="bpjs-tile-icon" aria-hidden="true">
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100">
    <defs>
        <linearGradient id="bg-<?= $u ?>" x1="0" y1="0" x2=".6" y2="1">
            <stop stop-color="#f4f9ff"/>
            <stop offset="1" stop-color="#d9e9ff"/>
        </linearGradient>
        <linearGradient id="b-<?= $u ?>" x1="0" y1="0" x2=".6" y2="1">
            <stop stop-color="#4aa8ff"/>
            <stop offset="1" stop-color="#1247d6"/>
        </linearGradient>
        <linearGradient id="t-<?= $u ?>" x1="0" y1="0" x2=".6" y2="1">
            <stop stop-color="#5ef0d8"/>
            <stop offset="1" stop-color="#09a9b8"/>
        </linearGradient>
        <linearGradient id="y-<?= $u ?>" x1="0" y1="0" x2=".6" y2="1">
            <stop stop-color="#ffe27a"/>
            <stop offset="1" stop-color="#ffac1f"/>
        </linearGradient>
        <linearGradient id="c-<?= $u ?>" x1="0" y1="0" x2=".6" y2="1">
            <stop stop-color="#ff8fa3"/>
            <stop offset="1" stop-color="#f03a6b"/>
        </linearGradient>
        <filter id="f-<?= $u ?>" x="-30%" y="-30%" width="160%" height="170%">
            <feDropShadow dy="3.5" stdDeviation="3" flood-color="#1247d6" flood-opacity=".28"/>
        </filter>
    </defs>
    <rect width="100" height="100" rx="26" fill="url(#bg-<?= $u ?>)"/>
    <g filter="url(#f-<?= $u ?>)">
    <?php if ($iconKey === 'pendaftaran-jkn'): ?>
        <!-- Pendaftaran & Aktivasi JKN -->
        <rect x="20" y="24" width="60" height="58" rx="10" fill="url(#b-<?= $u ?>)"/>
        <rect x="20" y="38" width="60" height="6" rx="0" fill="#fff" fill-opacity=".35"/>
        <rect x="31" y="16" width="8" height="17" rx="4" fill="url(#t-<?= $u ?>)"/>
        <rect x="61" y="16" width="8" height="17" rx="4" fill="url(#t-<?= $u ?>)"/>
        <path d="M37 62l9 9 18-19" fill="none" stroke="#fff" stroke-width="7" stroke-linecap="round" stroke-linejoin="round"/>
        <circle cx="79" cy="25" r="9" fill="url(#y-<?= $u ?>)"/>
        <path d="M79 21v8M75 25h8" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>

    <?php elseif ($iconKey === 'keluarga'): ?>
        <!-- Anggota Keluarga (1 KK) -->
        <circle cx="25" cy="42" r="11" fill="url(#t-<?= $u ?>)"/>
        <circle cx="75" cy="42" r="11" fill="url(#t-<?= $u ?>)"/>
        <path d="M8 76C8 63 15 56 26 56S42 64 42 76Z" fill="url(#t-<?= $u ?>)"/>
        <path d="M58 76C58 64 63 56 74 56S92 63 92 76Z" fill="url(#t-<?= $u ?>)"/>
        <circle cx="50" cy="33" r="15" fill="url(#b-<?= $u ?>)"/>
        <path d="M27 83C27 63 37 53 50 53S73 63 73 83Z" fill="url(#b-<?= $u ?>)"/>
        <circle cx="50" cy="70" r="5.5" fill="url(#y-<?= $u ?>)"/>

    <?php elseif ($iconKey === 'ubah-data'): ?>
        <!-- Ubah Data Peserta -->
        <rect x="21" y="17" width="48" height="65" rx="9" fill="url(#b-<?= $u ?>)"/>
        <path d="M32 34h25M32 46h25M32 58h13" fill="none" stroke="#fff" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round"/>
        <path d="M50 70L74 42L86 52L62 80L47 84Z" fill="url(#y-<?= $u ?>)"/>
        <path d="M70 47l12 10" fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
        <path d="M50 70L62 80L47 84Z" fill="url(#c-<?= $u ?>)"/>

    <?php elseif ($iconKey === 'antrean'): ?>
        <!-- Antrean Online FKTP -->
        <path d="M16 33Q16 27 22 27H78Q84 27 84 33V42A8 8 0 0 0 84 58V67Q84 73 78 73H22Q16 73 16 67V58A8 8 0 0 0 16 42Z" fill="url(#b-<?= $u ?>)"/>
        <path d="M61 33v4M61 45v4M61 57v4M61 66v1" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
        <path d="M32 42h18M32 52h18M32 62h9" fill="none" stroke="#fff" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round"/>
        <circle cx="76" cy="26" r="13" fill="url(#y-<?= $u ?>)"/>
        <path d="M76 19v7l5 3" fill="none" stroke="#fff" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>

    <?php elseif ($iconKey === 'skrining-kesehatan'): ?>
        <!-- Skrining Kesehatan -->
        <path d="M50 83C28 68 16 55 16 40C16 28 25 20 35 20C42 20 47 24 50 30C53 24 58 20 65 20C75 20 84 28 84 40C84 55 72 68 50 83Z" fill="url(#c-<?= $u ?>)"/>
        <rect x="20" y="42" width="60" height="23" rx="8" fill="#fff" fill-opacity=".45" stroke="#fff" stroke-width="1.5"/>
        <path d="M25 54H37L43 45L52 62L58 54H75" fill="none" stroke="#d8285a" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round"/>

    <?php elseif ($iconKey === 'iuran'): ?>
        <!-- Cek & Bayar Iuran -->
        <rect x="25" y="21" width="45" height="30" rx="6" fill="url(#t-<?= $u ?>)" transform="rotate(-9 47 36)"/>
        <rect x="17" y="33" width="66" height="48" rx="11" fill="url(#b-<?= $u ?>)"/>
        <rect x="56" y="47" width="31" height="21" rx="8" fill="url(#y-<?= $u ?>)"/>
        <circle cx="66" cy="57.5" r="4" fill="#fff"/>
        <path d="M28 45h17" fill="none" stroke="#fff" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round"/>

    <?php elseif ($iconKey === 'rehab'): ?>
        <!-- Program REHAB & Iuran -->
        <rect x="23" y="15" width="48" height="68" rx="10" fill="url(#b-<?= $u ?>)"/>
        <rect x="31" y="24" width="32" height="15" rx="4" fill="#fff"/>
        <rect x="31" y="47" width="8" height="8" rx="2.5" fill="#fff"/>
        <rect x="31" y="61" width="8" height="8" rx="2.5" fill="#fff"/>
        <rect x="43" y="47" width="8" height="8" rx="2.5" fill="#fff"/>
        <rect x="43" y="61" width="8" height="8" rx="2.5" fill="#fff"/>
        <rect x="55" y="47" width="8" height="8" rx="2.5" fill="#fff"/>
        <rect x="55" y="61" width="8" height="8" rx="2.5" fill="#fff"/>
        <circle cx="72" cy="70" r="15" fill="url(#t-<?= $u ?>)"/>
        <path d="M65 70h14M72 63v14" fill="none" stroke="#fff" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round"/>

    <?php elseif ($iconKey === 'lacak-kartu'): ?>
        <!-- Lacak Kartu KIS Fisik -->
        <rect x="14" y="30" width="45" height="38" rx="7" fill="url(#b-<?= $u ?>)"/>
        <path d="M59 41H73Q77 41 80 45L86 55V64Q86 68 82 68H59Z" fill="url(#t-<?= $u ?>)"/>
        <rect x="65" y="46" width="12" height="10" rx="3" fill="#fff"/>
        <rect x="22" y="40" width="28" height="18" rx="3" fill="url(#y-<?= $u ?>)"/>
        <path d="M27 49h9" fill="none" stroke="#fff" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>
        <circle cx="30" cy="70" r="9" fill="url(#b-<?= $u ?>)"/>
        <circle cx="30" cy="70" r="3.5" fill="#fff"/>
        <circle cx="70" cy="70" r="9" fill="url(#b-<?= $u ?>)"/>
        <circle cx="70" cy="70" r="3.5" fill="#fff"/>

    <?php elseif ($iconKey === 'riwayat'): ?>
        <!-- Riwayat Kepesertaan -->
        <rect x="23" y="21" width="50" height="62" rx="9" fill="url(#b-<?= $u ?>)"/>
        <rect x="37" y="15" width="22" height="13" rx="5" fill="url(#t-<?= $u ?>)"/>
        <path d="M31 50h9l5-10 8 20 5-10h7" fill="none" stroke="#fff" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round"/>
        <circle cx="72" cy="70" r="15" fill="url(#y-<?= $u ?>)"/>
        <path d="M72 62v8l6 4" fill="none" stroke="#fff" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>

    <?php elseif ($iconKey === 'fasilitas-kesehatan'): ?>
        <!-- Fasilitas Kesehatan -->
        <rect x="16" y="48" width="26" height="33" rx="6" fill="url(#t-<?= $u ?>)"/>
        <rect x="58" y="48" width="26" height="33" rx="6" fill="url(#t-<?= $u ?>)"/>
        <rect x="30" y="24" width="40" height="57" rx="8" fill="url(#b-<?= $u ?>)"/>
        <circle cx="50" cy="42" r="12" fill="#fff"/>
        <path d="M50 36v12M44 42h12" fill="none" stroke="#ff5c7a" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round"/>
        <rect x="43" y="62" width="14" height="19" rx="4" fill="url(#y-<?= $u ?>)"/>
        <rect x="14" y="79" width="72" height="5" rx="2.5" fill="url(#b-<?= $u ?>)"/>

    <?php elseif ($iconKey === 'edabu'): ?>
        <!-- e-Dabu Badan Usaha -->
        <rect x="47" y="38" width="33" height="44" rx="7" fill="url(#t-<?= $u ?>)"/>
        <rect x="23" y="19" width="39" height="63" rx="8" fill="url(#b-<?= $u ?>)"/>
        <rect x="31" y="29" width="8" height="8" rx="2.5" fill="#fff"/>
        <rect x="31" y="43" width="8" height="8" rx="2.5" fill="#fff"/>
        <rect x="46" y="29" width="8" height="8" rx="2.5" fill="#fff"/>
        <rect x="46" y="43" width="8" height="8" rx="2.5" fill="#fff"/>
        <rect x="36" y="64" width="13" height="18" rx="4" fill="url(#y-<?= $u ?>)"/>
        <rect x="67" y="48" width="7" height="7" rx="2" fill="#fff"/>
        <rect x="67" y="61" width="7" height="7" rx="2" fill="#fff"/>

    <?php elseif ($iconKey === 'jurnal-jkn'): ?>
        <!-- Jurnal JKN -->
        <rect x="31" y="17" width="51" height="62" rx="9" fill="url(#t-<?= $u ?>)" transform="rotate(7 56 48)"/>
        <rect x="21" y="22" width="52" height="62" rx="9" fill="url(#b-<?= $u ?>)"/>
        <rect x="16" y="32" width="12" height="6" rx="3" fill="url(#y-<?= $u ?>)"/>
        <rect x="16" y="50" width="12" height="6" rx="3" fill="url(#y-<?= $u ?>)"/>
        <rect x="16" y="68" width="12" height="6" rx="3" fill="url(#y-<?= $u ?>)"/>
        <rect x="34" y="32" width="30" height="22" rx="5" fill="#fff" fill-opacity=".45" stroke="#fff" stroke-width="1.5"/>
        <path d="M36 65h27M36 74h17" fill="none" stroke="#fff" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round"/>

    <?php elseif ($iconKey === 'karir'): ?>
        <!-- Karir -->
        <circle cx="65" cy="36" r="12" fill="url(#t-<?= $u ?>)"/>
        <path d="M50 80C50 63 55 53 68 53C80 53 87 63 87 75Q87 80 82 80Z" fill="url(#t-<?= $u ?>)"/>
        <circle cx="40" cy="35" r="15" fill="url(#b-<?= $u ?>)"/>
        <path d="M15 79C15 63 26 54 40 54S65 63 65 79Q65 83 60 83H20Q15 83 15 79Z" fill="url(#b-<?= $u ?>)"/>
        <path d="M40 58l6 6-6 17-6-17Z" fill="url(#y-<?= $u ?>)"/>

    <?php elseif ($iconKey === 'cek-keaktifan'): ?>
        <!-- Cek Keaktifan Peserta (Home) -->
        <path d="M50 16L79 28V49C79 67 66 80 50 86C34 80 21 67 21 49V28L50 16Z" fill="url(#b-<?= $u ?>)"/>
        <path d="M37 51l9 9 18-19" fill="none" stroke="#fff" stroke-width="6.5" stroke-linecap="round" stroke-linejoin="round"/>
        <circle cx="75" cy="27" r="10" fill="url(#t-<?= $u ?>)"/>

    <?php elseif ($iconKey === 'autodebit'): ?>
        <!-- Autodebit (Home) -->
        <rect x="24" y="21" width="52" height="34" rx="8" fill="url(#t-<?= $u ?>)" transform="rotate(-8 50 38)"/>
        <rect x="16" y="33" width="68" height="46" rx="10" fill="url(#b-<?= $u ?>)"/>
        <rect x="16" y="44" width="68" height="8" fill="#fff" fill-opacity=".28"/>
        <rect x="25" y="59" width="16" height="10" rx="3" fill="url(#y-<?= $u ?>)"/>
        <circle cx="57" cy="64" r="3.4" fill="#fff"/>
        <circle cx="66" cy="64" r="3.4" fill="#fff"/>
        <circle cx="75" cy="64" r="3.4" fill="#fff"/>

    <?php else: ?>
        <!-- Informasi & Pengaduan (Default/Fallback) -->
        <path d="M26 54V47C26 31 37 22 50 22S74 31 74 47V54" fill="none" stroke="url(#b-<?= $u ?>)" stroke-width="8" stroke-linecap="round" stroke-linejoin="round"/>
        <path d="M28 68C29 78 37 79 46 79" fill="none" stroke="url(#b-<?= $u ?>)" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round"/>
        <rect x="19" y="47" width="17" height="28" rx="8.5" fill="url(#b-<?= $u ?>)"/>
        <rect x="64" y="47" width="17" height="28" rx="8.5" fill="url(#b-<?= $u ?>)"/>
        <rect x="44" y="73" width="17" height="12" rx="6" fill="url(#t-<?= $u ?>)"/>
        <circle cx="73" cy="27" r="11" fill="url(#y-<?= $u ?>)"/>
        <path d="M68 27h.1M73 27h.1M78 27h.1" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
    <?php endif; ?>
    </g>
</svg>
</span>