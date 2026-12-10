<?php
$pendaftar      = isset($pendaftar) && is_array($pendaftar) ? $pendaftar : null;
$alamat_aktif   = isset($alamat_aktif) && is_array($alamat_aktif) ? $alamat_aktif : null;
$faskes_aktif   = isset($faskes_aktif) && is_array($faskes_aktif) ? $faskes_aktif : [];
$cabang_list    = isset($cabang_list) && is_array($cabang_list) ? $cabang_list : [];
$kelas_list     = isset($kelas_list) && is_array($kelas_list) ? $kelas_list : [];
$kelurahan_list = isset($kelurahan_list) && is_array($kelurahan_list) ? $kelurahan_list : [];
$faskes_tk1     = isset($faskes_tk1) && is_array($faskes_tk1) ? $faskes_tk1 : [];
$faskes_gigi    = isset($faskes_gigi) && is_array($faskes_gigi) ? $faskes_gigi : [];

$kodeFaskesAktif = '';
$kodeGigiAktif   = '';
foreach ($faskes_aktif as $fa) {
    $jenis = strtolower((string) ($fa['jenis_faskes'] ?? ''));
    if ($jenis === 'dokter gigi' && $kodeGigiAktif === '') {
        $kodeGigiAktif = (string) ($fa['kode_faskes'] ?? '');
    } elseif ($jenis !== 'dokter gigi' && $kodeFaskesAktif === '') {
        $kodeFaskesAktif = (string) ($fa['kode_faskes'] ?? '');
    }
}

$formatWilayahName = static function (string $raw): string {
    $formatted = ucwords(strtolower(trim($raw)));
    $formatted = preg_replace('/\bDki\b/', 'DKI', $formatted) ?? $formatted;
    $formatted = preg_replace('/\bDi\b/', 'DI', $formatted) ?? $formatted;
    return $formatted;
};

$wilayahRowsJson = array_map(static fn (array $row): array => [
    'prov_id'   => (string) ($row['kode_provinsi'] ?? ($row['nama_provinsi'] ?? '')),
    'prov_nama' => $formatWilayahName((string) ($row['nama_provinsi'] ?? '')),
    'kab_id'    => (string) ($row['kode_kab_kota'] ?? ($row['nama_kab_kota'] ?? '')),
    'kab_nama'  => $formatWilayahName((string) ($row['nama_kab_kota'] ?? '')),
    'kec_id'    => (string) ($row['kode_kecamatan'] ?? ($row['nama_kecamatan'] ?? '')),
    'kec_nama'  => $formatWilayahName((string) ($row['nama_kecamatan'] ?? '')),
    'kel_id'    => (string) ($row['kode_kelurahan'] ?? ''),
    'kel_nama'  => $formatWilayahName((string) ($row['nama_kelurahan'] ?? '')),
    'kode_pos'  => (string) ($row['kode_pos'] ?? ''),
], $kelurahan_list);

$cabangRowsJson = array_map(static fn (array $cb): array => [
    'kode'    => (string) ($cb['kode_cabang'] ?? ''),
    'nama'    => (string) ($cb['nama_cabang'] ?? ''),
    'kanwil'  => (string) ($cb['kanwil'] ?? ''),
    'cakupan' => (string) ($cb['provinsi_cakupan'] ?? ''),
], $cabang_list);

$faskesTk1Json = [];
foreach ($faskes_tk1 as $f) {
    $jLow = strtolower(trim((string) ($f['jenis_faskes'] ?? '')));
    if (str_contains($jLow, 'rumah sakit') || $jLow === 'dokter gigi') {
        continue;
    }
    $faskesTk1Json[] = [
        'kode'   => (string) ($f['kode_faskes'] ?? ''),
        'nama'   => $formatWilayahName((string) ($f['nama_faskes'] ?? '')),
        'jenis'  => $jLow,
        'alamat' => (string) ($f['alamat'] ?? ''),
    ];
}

$faskesGigiJson = array_map(static fn (array $fg): array => [
    'kode'   => (string) ($fg['kode_faskes'] ?? ''),
    'nama'   => $formatWilayahName((string) ($fg['nama_faskes'] ?? '')),
    'jenis'  => 'dokter gigi',
    'alamat' => (string) ($fg['alamat'] ?? ''),
], $faskes_gigi);

$initKelId   = (string) (old('kode_kelurahan') ?: ($alamat_aktif['kode_kelurahan'] ?? ''));
$initCabKode = (string) (old('kode_cabang') ?: ($pendaftar['kode_cabang'] ?? ''));
$initTk1Kode = (string) (old('kode_faskes_tk1') ?: $kodeFaskesAktif);
$initGigi    = (string) (old('kode_faskes_gigi') ?: $kodeGigiAktif);
?>
<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<section class="text-white" style="background: linear-gradient(135deg, #0252ad, #1a4f85); padding-top: 115px; padding-bottom: 45px;">
    <div class="container">
        <span class="badge bg-white text-primary rounded-pill px-3 py-2 mb-2 fw-semibold">LAYANAN MOBILE JKN</span>
        <h2 class="fw-bold mb-1">Ubah Data Peserta JKN</h2>
        <p class="mb-0 small opacity-75">Perbarui nomor HP, status pernikahan, domisili berjenjang, kelas perawatan, Kantor Cabang, FKTP Umum, dan Dokter Gigi Anda.</p>
    </div>
</section>

<section class="py-5 bg-light" style="min-height: 70vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4">
                        <?= esc((string) session()->getFlashdata('success')) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4">
                        <?= esc((string) session()->getFlashdata('error')) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (!$pendaftar): ?>
                    <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white">
                        <i class="bi bi-person-exclamation text-warning fs-1 mb-2"></i>
                        <h5 class="fw-bold text-dark">Belum Terdaftar Sebagai Peserta JKN</h5>
                        <p class="text-muted small mb-4">Anda perlu mengisi formulir pendaftaran kepesertaan JKN terlebih dahulu sebelum mengubah data peserta. Untuk mengubah nama akun, foto profil, atau kata sandi, buka halaman Profil Saya.</p>
                        <div class="d-flex justify-content-center gap-2 flex-wrap">
                            <a href="<?= base_url('dashboard/pendaftaran-jkn') ?>" class="btn btn-primary rounded-pill px-4 fw-semibold">Daftar Kepesertaan JKN</a>
                            <a href="<?= base_url('dashboard/profil') ?>" class="btn btn-outline-secondary rounded-pill px-4 fw-semibold">Profil Akun Saya</a>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
                        <form action="<?= base_url('dashboard/ubah-data') ?>" method="POST">
                            <?= csrf_field() ?>

                            <h6 class="fw-bold text-primary border-bottom pb-2 mb-3">1. Identitas &amp; Kontak</h6>
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold small">NIK</label>
                                    <input type="text" class="form-control bg-light" value="<?= esc((string) ($pendaftar['nik_pendaftar'] ?? '-')) ?>" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold small">Nama Terdaftar (Sesuai Profil)</label>
                                    <input type="text" class="form-control bg-light" value="<?= esc(ucwords((string) ($pendaftar['nama_pendaftar'] ?? '-'))) ?>" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold small">Nomor HP Aktif</label>
                                    <input type="text" name="no_hp" class="form-control" value="<?= esc((string) (old('no_hp') ?: ($pendaftar['no_hp'] ?? ''))) ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold small">Status Pernikahan</label>
                                    <select name="status_pernikahan" class="form-select" required>
                                        <?php foreach (['belum kawin' => 'Belum Kawin', 'kawin' => 'Kawin', 'janda' => 'Janda', 'duda' => 'Duda'] as $val => $lbl): ?>
                                            <option value="<?= $val ?>" <?= ($pendaftar['status_pernikahan'] ?? '') === $val ? 'selected' : '' ?>><?= $lbl ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <h6 class="fw-bold text-primary border-bottom pb-2 mb-3">2. Alamat Domisili (Provinsi &rarr; Kabupaten &rarr; Kecamatan &rarr; Kelurahan)</h6>
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label for="ubahProvinsi" class="form-label fw-semibold small">Provinsi</label>
                                    <select id="ubahProvinsi" class="form-select" required>
                                        <option value="" disabled selected>-- Pilih Provinsi --</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="ubahKabKota" class="form-label fw-semibold small">Kabupaten / Kota</label>
                                    <select id="ubahKabKota" class="form-select" disabled required>
                                        <option value="" disabled selected>-- Pilih Kabupaten / Kota --</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="ubahKecamatan" class="form-label fw-semibold small">Kecamatan / Distrik</label>
                                    <select id="ubahKecamatan" class="form-select" disabled required>
                                        <option value="" disabled selected>-- Pilih Kecamatan --</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="ubahKelurahan" class="form-label fw-semibold small">Kelurahan / Desa &amp; Kode Pos</label>
                                    <select id="ubahKelurahan" name="kode_kelurahan" class="form-select" disabled required>
                                        <option value="" disabled selected>-- Pilih Kelurahan --</option>
                                    </select>
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label fw-semibold small">Alamat Lengkap Rumah (Jalan, Blok, Nomor)</label>
                                    <input type="text" name="alamat_jalan" class="form-control" value="<?= esc((string) (old('alamat_jalan') ?: ucwords((string) ($alamat_aktif['alamat_jalan'] ?? '')))) ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small">RT / RW</label>
                                    <input type="text" name="rt_rw" class="form-control" value="<?= esc((string) (old('rt_rw') ?: ($alamat_aktif['rt_rw'] ?? ''))) ?>" required>
                                </div>
                            </div>

                            <h6 class="fw-bold text-primary border-bottom pb-2 mb-3">3. Kantor Cabang Pengelola, Kelas &amp; FKTP</h6>
                            <div class="row g-3 align-items-end mb-4">
                                <?php if (!empty($cabang_list)): ?>
                                    <div class="col-12">
                                        <label for="ubahCabang" class="form-label fw-semibold small">Kantor Cabang BPJS Kesehatan Pengelola (Sesuai Wilayah Domisili)</label>
                                        <select id="ubahCabang" name="kode_cabang" class="form-select" disabled required>
                                            <option value="" disabled selected>-- Pilih Provinsi Terlebih Dahulu --</option>
                                        </select>
                                        <div id="ubahCabangHint" class="form-text text-primary fw-semibold" style="font-size: 0.78rem;"></div>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($kelas_list)): ?>
                                    <div class="col-md-4">
                                        <label for="ubahKelas" class="form-label fw-semibold small">Kelas Perawatan JKN</label>
                                        <select id="ubahKelas" name="kelas_rawat" class="form-select" required>
                                            <?php foreach ($kelas_list as $k): ?>
                                                <option value="<?= esc((string) $k['kelas_rawat']) ?>" <?= ($pendaftar['kelas_rawat'] ?? '') === $k['kelas_rawat'] ? 'selected' : '' ?>>
                                                    Kelas <?= esc(strtoupper((string) $k['kelas_rawat'])) ?> — Rp <?= number_format((int) $k['iuran_perbulan'], 0, ',', '.') ?>/bln
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                <?php endif; ?>

                                <div class="col-md-4">
                                    <label for="ubahFaskesTk1" class="form-label fw-semibold small">FKTP Umum / Puskesmas</label>
                                    <select id="ubahFaskesTk1" name="kode_faskes_tk1" class="form-select" disabled required>
                                        <option value="" disabled selected>-- Pilih Provinsi Terlebih Dahulu --</option>
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label for="ubahFaskesGigi" class="form-label fw-semibold small">Faskes Dokter Gigi (Opsional)</label>
                                    <select id="ubahFaskesGigi" name="kode_faskes_gigi" class="form-select" disabled>
                                        <option value="">-- Tidak Memilih --</option>
                                    </select>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                <a href="<?= base_url('dashboard') ?>" class="btn btn-outline-secondary rounded-pill px-4 btn-sm fw-semibold">&larr; Kembali</a>
                                <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">Simpan Perubahan Data</button>
                            </div>
                        </form>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</section>

<?php if ($pendaftar): ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const wilayahData    = <?= json_encode($wilayahRowsJson) ?>;
    const cabangData     = <?= json_encode($cabangRowsJson) ?>;
    const faskesTk1Data  = <?= json_encode($faskesTk1Json) ?>;
    const faskesGigiData = <?= json_encode($faskesGigiJson) ?>;

    const initKelId   = <?= json_encode($initKelId) ?>;
    const initCabKode = <?= json_encode($initCabKode) ?>;
    const initTk1Kode = <?= json_encode($initTk1Kode) ?>;
    const initGigi    = <?= json_encode($initGigi) ?>;

    const selProv   = document.getElementById('ubahProvinsi');
    const selKab    = document.getElementById('ubahKabKota');
    const selKec    = document.getElementById('ubahKecamatan');
    const selKel    = document.getElementById('ubahKelurahan');
    const selCabang = document.getElementById('ubahCabang');
    const selTk1    = document.getElementById('ubahFaskesTk1');
    const selGigi   = document.getElementById('ubahFaskesGigi');
    const hintEl    = document.getElementById('ubahCabangHint');

    if (!selProv || !selKab || !selKec || !selKel) return;

    function norm(str) {
        return String(str || '').toLowerCase().trim();
    }

    function stripCityPrefix(kabNama) {
        return norm(kabNama).replace(/^(kota|kabupaten|kab\.?)\s+/i, '').trim();
    }

    function canonicalProv(name) {
        const p = norm(name);
        if (p === 'jakarta' || p === 'dk jakarta' || p === 'daerah khusus jakarta' || p === 'dki jakarta') return 'dki jakarta';
        if (p === 'yogyakarta' || p === 'diy' || p === 'daerah istimewa yogyakarta' || p === 'di yogyakarta') return 'di yogyakarta';
        if (p === 'ntb' || p === 'nusa tenggara barat') return 'nusa tenggara barat';
        if (p === 'ntt' || p === 'nusa tenggara timur') return 'nusa tenggara timur';
        if (p === 'sumut' || p === 'sumatera utara') return 'sumatera utara';
        if (p === 'sumbar' || p === 'sumatera barat') return 'sumatera barat';
        if (p === 'sumsel' || p === 'sumatera selatan') return 'sumatera selatan';
        if (p === 'jabar' || p === 'jawa barat') return 'jawa barat';
        if (p === 'jateng' || p === 'jawa tengah') return 'jawa tengah';
        if (p === 'jatim' || p === 'jawa timur') return 'jawa timur';
        if (p === 'sulsel' || p === 'sulawesi selatan') return 'sulawesi selatan';
        if (p === 'sulut' || p === 'sulawesi utara') return 'sulawesi utara';
        if (p === 'kalbar' || p === 'kalimantan barat') return 'kalimantan barat';
        if (p === 'kalsel' || p === 'kalimantan selatan') return 'kalimantan selatan';
        if (p === 'kaltim' || p === 'kalimantan timur') return 'kalimantan timur';
        return p;
    }

    function uniqueBy(list, idKey, nameKey) {
        const seen = new Map();
        list.forEach(function (item) {
            if (item[idKey] && !seen.has(item[idKey])) seen.set(item[idKey], item[nameKey]);
        });
        return Array.from(seen.entries())
            .map(function (e) { return { id: e[0], nama: e[1] }; })
            .sort(function (a, b) { return a.nama.localeCompare(b.nama, 'id'); });
    }

    function fillSelect(el, items, placeholder, selectedId) {
        el.innerHTML = '';
        const opt0 = document.createElement('option');
        opt0.value = '';
        opt0.textContent = placeholder;
        opt0.disabled = true;
        opt0.selected = !selectedId;
        el.appendChild(opt0);

        items.forEach(function (it) {
            const opt = document.createElement('option');
            opt.value = it.id;
            opt.textContent = it.label || it.nama;
            if (selectedId && String(it.id) === String(selectedId)) opt.selected = true;
            el.appendChild(opt);
        });
        el.disabled = items.length === 0;
    }

    function scoreCabangMatch(cb, provNama, kabNama) {
        const pCanon = canonicalProv(provNama);
        if (!pCanon) return 0;

        const kCore  = stripCityPrefix(kabNama);
        const cNama  = norm(cb.nama);
        const cParts = norm(cb.cakupan).split(/[,/&;]+/).map(function (s) { return canonicalProv(s); }).filter(Boolean);

        let matched = cParts.includes(pCanon);
        if (!matched && kCore !== '' && cNama.includes(kCore)) {
            matched = true;
        }
        if (!matched) return 0;

        let score = 100;
        if (kCore !== '' && cNama.includes(kCore)) {
            score += 50;
        }
        return score;
    }

    function scoreFaskesMatch(fk, provNama, kabNama) {
        const pCanon   = canonicalProv(provNama);
        const kCore    = stripCityPrefix(kabNama);
        const textAll  = norm(fk.nama + ' ' + fk.alamat);
        const segments = norm(fk.alamat).split(',').map(function (s) { return canonicalProv(s); }).filter(Boolean);

        let score = 0;
        if (pCanon !== '') {
            if (segments.includes(pCanon)) {
                score += 100;
            } else if (pCanon === 'papua') {
                const isOtherPapua = textAll.includes('papua barat') || textAll.includes('papua selatan') || textAll.includes('papua tengah') || textAll.includes('papua pegunungan');
                if (!isOtherPapua && (textAll.includes('jayapura') || textAll.includes('abepura') || textAll.includes('sentani') || textAll.includes('waena') || textAll.includes('hamadi') || textAll.includes('entrop'))) {
                    score += 80;
                }
            }
        }
        if (kCore !== '' && textAll.includes(kCore)) {
            score += 50;
        }
        return score;
    }

    function syncFaskesDropdown(el, list, provNama, kabNama, isOptional, preferKode) {
        if (!el) return;
        el.innerHTML = '';

        if (!provNama) {
            const opt0 = document.createElement('option');
            opt0.value = '';
            opt0.textContent = isOptional ? '-- Tidak Memilih --' : '-- Pilih Provinsi Terlebih Dahulu --';
            if (!isOptional) opt0.disabled = true;
            opt0.selected = true;
            el.appendChild(opt0);
            el.disabled = true;
            return;
        }

        const matched = list
            .map(function (fk) { return { fk: fk, score: scoreFaskesMatch(fk, provNama, kabNama) }; })
            .filter(function (x) { return x.score >= 50; })
            .sort(function (a, b) {
                if (b.score !== a.score) return b.score - a.score;
                return a.fk.nama.localeCompare(b.fk.nama, 'id');
            })
            .map(function (x) { return x.fk; });

        const opt0 = document.createElement('option');
        opt0.value = '';
        if (isOptional) {
            opt0.textContent = matched.length > 0 ? '-- Tidak Memilih --' : '-- Belum ada Dokter Gigi di ' + provNama + ' --';
        } else {
            opt0.textContent = matched.length > 0 ? '-- Pilih FKTP di ' + (kabNama || provNama) + ' --' : '-- Belum ada FKTP di ' + provNama + ' --';
            opt0.disabled = true;
        }
        el.appendChild(opt0);

        matched.forEach(function (fk) {
            const opt = document.createElement('option');
            opt.value = fk.kode;
            opt.textContent = fk.nama + ' (' + fk.kode.toUpperCase() + ')';
            el.appendChild(opt);
        });

        el.disabled = !isOptional && matched.length === 0;

        if (preferKode && matched.some(function (fk) { return String(fk.kode) === String(preferKode); })) {
            el.value = preferKode;
        } else if (!isOptional && matched.length > 0) {
            el.value = matched[0].kode;
        } else {
            el.value = '';
        }
    }

    function syncCabangAndFaskes(provNama, kabNama, preferCab, preferTk1, preferGigi) {
        if (selCabang && Array.isArray(cabangData)) {
            selCabang.innerHTML = '';

            if (!provNama) {
                const opt0 = document.createElement('option');
                opt0.value = '';
                opt0.textContent = '-- Pilih Provinsi Terlebih Dahulu --';
                opt0.disabled = true;
                opt0.selected = true;
                selCabang.appendChild(opt0);
                selCabang.disabled = true;
                if (hintEl) hintEl.textContent = '';
            } else {
                const matched = cabangData
                    .map(function (cb) { return { cb: cb, score: scoreCabangMatch(cb, provNama, kabNama) }; })
                    .filter(function (x) { return x.score >= 100; })
                    .sort(function (a, b) {
                        if (b.score !== a.score) return b.score - a.score;
                        return a.cb.nama.localeCompare(b.cb.nama, 'id');
                    })
                    .map(function (x) { return x.cb; });

                if (matched.length > 0) {
                    matched.forEach(function (cb) {
                        const opt = document.createElement('option');
                        opt.value = cb.kode;
                        opt.textContent = cb.nama + (cb.kanwil ? ' — ' + cb.kanwil : '');
                        selCabang.appendChild(opt);
                    });
                    selCabang.disabled = false;
                    selCabang.value = (preferCab && matched.some(function (c) { return c.kode === preferCab; }))
                        ? preferCab
                        : matched[0].kode;

                    if (hintEl) {
                        hintEl.textContent = 'Kantor Cabang & FKTP otomatis disesuaikan dengan wilayah ' + (kabNama ? kabNama + ', ' : '') + provNama + '.';
                    }
                } else {
                    const optEmpty = document.createElement('option');
                    optEmpty.value = '';
                    optEmpty.textContent = '-- Belum ada Kantor Cabang terdaftar untuk ' + provNama + ' --';
                    optEmpty.disabled = true;
                    optEmpty.selected = true;
                    selCabang.appendChild(optEmpty);
                    selCabang.disabled = true;
                    if (hintEl) hintEl.textContent = '';
                }
            }
        }

        syncFaskesDropdown(selTk1, faskesTk1Data, provNama, kabNama, false, preferTk1);
        syncFaskesDropdown(selGigi, faskesGigiData, provNama, kabNama, true, preferGigi);
    }

    const provList = uniqueBy(wilayahData, 'prov_id', 'prov_nama');
    fillSelect(selProv, provList, '-- Pilih Provinsi --', '');

    selProv.addEventListener('change', function () {
        const provId  = selProv.value;
        const provObj = provList.find(function (p) { return p.id === provId; });
        const kabList = uniqueBy(wilayahData.filter(function (r) { return r.prov_id === provId; }), 'kab_id', 'kab_nama');
        fillSelect(selKab, kabList, '-- Pilih Kabupaten / Kota --', '');
        fillSelect(selKec, [], '-- Pilih Kabupaten / Kota Terlebih Dahulu --', '');
        fillSelect(selKel, [], '-- Pilih Kecamatan Terlebih Dahulu --', '');
        syncCabangAndFaskes(provObj ? provObj.nama : '', '', '', '', '');
    });

    selKab.addEventListener('change', function () {
        const provId  = selProv.value;
        const kabId   = selKab.value;
        const provObj = provList.find(function (p) { return p.id === provId; });
        const kabList = uniqueBy(wilayahData.filter(function (r) { return r.prov_id === provId; }), 'kab_id', 'kab_nama');
        const kabObj  = kabList.find(function (k) { return k.id === kabId; });
        const kecList = uniqueBy(wilayahData.filter(function (r) { return r.prov_id === provId && r.kab_id === kabId; }), 'kec_id', 'kec_nama');
        fillSelect(selKec, kecList, '-- Pilih Kecamatan / Distrik --', '');
        fillSelect(selKel, [], '-- Pilih Kecamatan Terlebih Dahulu --', '');
        syncCabangAndFaskes(provObj ? provObj.nama : '', kabObj ? kabObj.nama : '', '', '', '');
    });

    selKec.addEventListener('change', function () {
        const provId  = selProv.value;
        const kabId   = selKab.value;
        const kecId   = selKec.value;
        const kelList = wilayahData
            .filter(function (r) { return r.prov_id === provId && r.kab_id === kabId && r.kec_id === kecId; })
            .map(function (r) { return { id: r.kel_id, nama: r.kel_nama, label: r.kel_nama + (r.kode_pos ? ' (Kode Pos ' + r.kode_pos + ')' : '') }; })
            .sort(function (a, b) { return a.nama.localeCompare(b.nama, 'id'); });
        fillSelect(selKel, kelList, '-- Pilih Kelurahan / Desa --', '');
    });

    if (initKelId) {
        const cur = wilayahData.find(function (r) { return String(r.kel_id) === String(initKelId); });
        if (cur) {
            selProv.value = cur.prov_id;
            const kabList = uniqueBy(wilayahData.filter(function (r) { return r.prov_id === cur.prov_id; }), 'kab_id', 'kab_nama');
            fillSelect(selKab, kabList, '-- Pilih Kabupaten / Kota --', cur.kab_id);

            const kecList = uniqueBy(wilayahData.filter(function (r) { return r.prov_id === cur.prov_id && r.kab_id === cur.kab_id; }), 'kec_id', 'kec_nama');
            fillSelect(selKec, kecList, '-- Pilih Kecamatan / Distrik --', cur.kec_id);

            const kelList = wilayahData
                .filter(function (r) { return r.prov_id === cur.prov_id && r.kab_id === cur.kab_id && r.kec_id === cur.kec_id; })
                .map(function (r) { return { id: r.kel_id, nama: r.kel_nama, label: r.kel_nama + (r.kode_pos ? ' (Kode Pos ' + r.kode_pos + ')' : '') }; });
            fillSelect(selKel, kelList, '-- Pilih Kelurahan / Desa --', cur.kel_id);
            syncCabangAndFaskes(cur.prov_nama, cur.kab_nama, initCabKode, initTk1Kode, initGigi);
        }
    }
});
</script>
<?php endif; ?>
<?= $this->endSection() ?>