<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<section class="text-white" style="background: linear-gradient(135deg, #0252ad, #1a4f85); padding-top: 115px; padding-bottom: 45px;">
    <div class="container">
        <span class="badge bg-white text-primary rounded-pill px-3 py-2 mb-2 fw-semibold">LAYANAN IURAN JKN-KIS</span>
        <h2 class="fw-bold mb-1">Simulasi Iuran JKN &amp; Program REHAB</h2>
        <p class="mb-0 small opacity-75">Hitung estimasi iuran bulanan keluarga peserta mandiri (PBPU/BP) serta simulasi cicilan bertahap Program REHAB BPJS Kesehatan.</p>
    </div>
</section>

<section class="py-5 bg-light" style="min-height: 70vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="simKelas" class="form-label fw-semibold small">Pilihan Kelas Perawatan (PBPU / Mandiri)</label>
                            <select id="simKelas" class="form-select">
                                <option value="150000">Kelas I — Rp 150.000 / orang / bulan</option>
                                <option value="100000" selected>Kelas II — Rp 100.000 / orang / bulan</option>
                                <option value="35000">Kelas III — Rp 35.000 / orang / bulan (Subsidi)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="simAnggota" class="form-label fw-semibold small">Jumlah Anggota Keluarga Terdaftar (1 KK)</label>
                            <input id="simAnggota" type="number" class="form-control" value="3" min="1" max="15">
                        </div>
                        <div class="col-md-6">
                            <label for="simTunggakan" class="form-label fw-semibold small">Jumlah Bulan Tunggakan (Opsional untuk REHAB)</label>
                            <input id="simTunggakan" type="number" class="form-control" value="4" min="0" max="24">
                            <div class="form-text">Program REHAB berlaku untuk tunggakan 4–24 bulan.</div>
                        </div>
                        <div class="col-md-6">
                            <label for="simTenor" class="form-label fw-semibold small">Tenor Cicilan REHAB (Maks. Setengah Bulan Tunggakan)</label>
                            <select id="simTenor" class="form-select">
                                <option value="2">2 Bulan</option>
                                <option value="3">3 Bulan</option>
                                <option value="6" selected>6 Bulan</option>
                                <option value="12">12 Bulan</option>
                            </select>
                        </div>
                    </div>

                    <div class="p-4 rounded-4 border bg-light mb-3">
                        <div class="row g-3 text-center">
                            <div class="col-md-4">
                                <div class="small text-muted">Iuran Rutin / Bulan</div>
                                <div class="fs-5 fw-bold text-primary" id="outIuranBln">Rp 0</div>
                            </div>
                            <div class="col-md-4">
                                <div class="small text-muted">Total Tunggakan</div>
                                <div class="fs-5 fw-bold text-dark" id="outTunggakan">Rp 0</div>
                            </div>
                            <div class="col-md-4">
                                <div class="small text-muted">Estimasi Cicilan REHAB / Bulan</div>
                                <div class="fs-4 fw-bold text-success" id="outCicilan">Rp 0</div>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-light border rounded-4 small text-secondary mb-4">
                        <strong>Ketentuan Resmi BPJS Kesehatan:</strong>
                        <ul class="mb-0 mt-1 ps-3">
                            <li>Batas pembayaran iuran rutin adalah <strong>tanggal 10 setiap bulan</strong>; kepesertaan otomatis nonaktif sementara mulai <strong>tanggal 1 bulan berikutnya</strong> bila sampai akhir bulan belum lunas.</li>
                            <li>Tidak ada denda untuk pelayanan rawat jalan di FKTP pasca-reaktivasi; denda pelayanan <strong>5%</strong> dari biaya diagnosa awal hanya berlaku apabila menjalani <strong>rawat inap</strong> dalam waktu <strong>45 hari</strong> sejak status kepesertaan aktif kembali.</li>
                        </ul>
                    </div>

                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <a href="<?= base_url('dashboard') ?>" class="btn btn-outline-secondary rounded-pill px-4 btn-sm fw-semibold">&larr; Kembali ke Dashboard</a>
                        <a href="<?= base_url('dashboard/iuran') ?>" class="btn btn-primary rounded-pill px-4 fw-semibold">Cek Tagihan Iuran Saya &rarr;</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const fmt = n => 'Rp ' + Math.round(n).toLocaleString('id-ID');

    function hitung() {
        const tarif     = Math.max(0, parseInt(document.getElementById('simKelas').value, 10) || 0);
        const anggota   = Math.max(1, parseInt(document.getElementById('simAnggota').value, 10) || 1);
        const tunggakan = Math.max(0, parseInt(document.getElementById('simTunggakan').value, 10) || 0);
        const tenor     = Math.max(1, parseInt(document.getElementById('simTenor').value, 10) || 1);

        const iuranBln   = tarif * anggota;
        const totTunggak = iuranBln * tunggakan;
        const cicilanBln = tunggakan > 0 ? (totTunggak / tenor) : 0;

        document.getElementById('outIuranBln').textContent  = fmt(iuranBln);
        document.getElementById('outTunggakan').textContent = fmt(totTunggak);
        document.getElementById('outCicilan').textContent   = fmt(cicilanBln);
    }

    ['simKelas', 'simAnggota', 'simTunggakan', 'simTenor'].forEach(function (id) {
        const el = document.getElementById(id);
        if (el) {
            el.addEventListener('input', hitung);
            el.addEventListener('change', hitung);
        }
    });
    hitung();
});
</script>
<?= $this->endSection() ?>