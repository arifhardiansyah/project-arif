<?php
/** @var array<int, array<string, mixed>> $regulasi */
/** @var array<int, array<string, mixed>> $faq */
$regulasi = isset($regulasi) && is_array($regulasi) ? $regulasi : [];
$faq      = isset($faq) && is_array($faq) ? $faq : [];
?>
<?= $this->extend('admin/layout/main') ?>
<?= $this->section('content') ?>

<div class="content-wrap">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show mb-3" role="alert" style="font-size: 12px; border-radius: 12px;">
            <?= esc((string) session()->getFlashdata('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert" style="font-size: 12px; border-radius: 12px;">
            <?= esc((string) session()->getFlashdata('error')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    <?php endif; ?>

    <!-- Bagian 1: Manajemen Regulasi JKN -->
    <div class="row g-3 mb-4">
        <div class="col-lg-4">
            <div class="panel-card">
                <div class="panel-heading mb-3">
                    <div>
                        <h2>Tambah Regulasi JKN</h2>
                        <div class="panel-subtitle">Tampil di menu Informasi Publik &rarr; Regulasi</div>
                    </div>
                </div>
                <form action="<?= base_url('admin/informasi/regulasi/store') ?>" method="POST">
                    <?= csrf_field() ?>
                    <div class="mb-2">
                        <label for="addRegNomor" class="form-label" style="font-size: 11px; font-weight: 700;">Nomor Regulasi</label>
                        <input id="addRegNomor" type="text" name="nomor_regulasi" class="form-control form-control-sm" required placeholder="Contoh: Perpres No. 59 Tahun 2024">
                    </div>
                    <div class="mb-2">
                        <label for="addRegKat" class="form-label" style="font-size: 11px; font-weight: 700;">Kategori</label>
                        <select id="addRegKat" name="kategori" class="form-select form-select-sm">
                            <option value="Peraturan Presiden">Peraturan Presiden</option>
                            <option value="Peraturan BPJS Kesehatan">Peraturan BPJS Kesehatan</option>
                            <option value="Undang-Undang">Undang-Undang</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label for="addRegJudul" class="form-label" style="font-size: 11px; font-weight: 700;">Judul Regulasi</label>
                        <input id="addRegJudul" type="text" name="judul" class="form-control form-control-sm" required placeholder="Tentang Jaminan Kesehatan...">
                    </div>
                    <div class="mb-3">
                        <label for="addRegRingkasan" class="form-label" style="font-size: 11px; font-weight: 700;">Ringkasan Ketentuan</label>
                        <textarea id="addRegRingkasan" name="ringkasan" rows="3" class="form-control form-control-sm" required placeholder="Ringkasan poin penting regulasi..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm w-100" style="border-radius: 10px; font-weight: 600;">Simpan Regulasi</button>
                </form>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="panel-card">
                <div class="panel-heading mb-3">
                    <div>
                        <h2>Daftar Regulasi Terdaftar</h2>
                        <div class="panel-subtitle">Total <?= count($regulasi) ?> dokumen regulasi</div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-vcenter card-table mb-0" style="font-size: 12px;">
                        <thead>
                            <tr>
                                <th>Nomor &amp; Judul</th>
                                <th>Kategori</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($regulasi)): ?>
                                <tr><td colspan="3" class="text-center text-muted py-3">Belum ada data regulasi.</td></tr>
                            <?php else: ?>
                                <?php foreach ($regulasi as $r): ?>
                                    <?php $rId = (int) ($r['id'] ?? 0); ?>
                                    <tr>
                                        <td>
                                            <div class="fw-bold text-primary"><?= esc((string) ($r['nomor_regulasi'] ?? '')) ?></div>
                                            <div class="fw-semibold"><?= esc((string) ($r['judul'] ?? '')) ?></div>
                                            <div class="text-muted" style="font-size: 11px;"><?= esc((string) ($r['ringkasan'] ?? '')) ?></div>
                                        </td>
                                        <td><span class="badge bg-info-subtle"><?= esc((string) ($r['kategori'] ?? '')) ?></span></td>
                                        <td class="text-end">
                                            <form action="<?= base_url('admin/informasi/regulasi/delete/' . $rId) ?>" method="POST" class="d-inline"
                                                  onsubmit="return confirm('Yakin ingin menghapus regulasi <?= esc((string) ($r['nomor_regulasi'] ?? ''), 'js') ?>?')">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn btn-sm btn-outline-danger px-2 py-1" style="font-size: 11px; border-radius: 6px;">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Bagian 2: Manajemen FAQ -->
    <div class="row g-3">
        <div class="col-lg-4">
            <div class="panel-card">
                <div class="panel-heading mb-3">
                    <div>
                        <h2>Tambah FAQ Publik</h2>
                        <div class="panel-subtitle">Tampil di menu Informasi Publik &rarr; FAQ</div>
                    </div>
                </div>
                <form action="<?= base_url('admin/informasi/faq/store') ?>" method="POST">
                    <?= csrf_field() ?>
                    <div class="mb-2">
                        <label for="addFaqKat" class="form-label" style="font-size: 11px; font-weight: 700;">Kategori Pertanyaan</label>
                        <select id="addFaqKat" name="kategori" class="form-select form-select-sm">
                            <option value="Kepesertaan">Kepesertaan</option>
                            <option value="Iuran & Pembayaran">Iuran &amp; Pembayaran</option>
                            <option value="Layanan Faskes">Layanan Faskes</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label for="addFaqTanya" class="form-label" style="font-size: 11px; font-weight: 700;">Pertanyaan</label>
                        <input id="addFaqTanya" type="text" name="pertanyaan" class="form-control form-control-sm" required placeholder="Pertanyaan yang sering diajukan...">
                    </div>
                    <div class="mb-2">
                        <label for="addFaqJawab" class="form-label" style="font-size: 11px; font-weight: 700;">Jawaban Resmi</label>
                        <textarea id="addFaqJawab" name="jawaban" rows="3" class="form-control form-control-sm" required placeholder="Penjelasan resmi BPJS Kesehatan..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="addFaqUrutan" class="form-label" style="font-size: 11px; font-weight: 700;">Urutan Tampil</label>
                        <input id="addFaqUrutan" type="number" name="urutan" value="1" min="1" class="form-control form-control-sm">
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm w-100" style="border-radius: 10px; font-weight: 600;">Simpan FAQ</button>
                </form>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="panel-card">
                <div class="panel-heading mb-3">
                    <div>
                        <h2>Daftar FAQ Terpublikasi</h2>
                        <div class="panel-subtitle">Total <?= count($faq) ?> pertanyaan aktif</div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-vcenter card-table mb-0" style="font-size: 12px;">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Pertanyaan &amp; Jawaban</th>
                                <th>Kategori</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($faq)): ?>
                                <tr><td colspan="4" class="text-center text-muted py-3">Belum ada data FAQ.</td></tr>
                            <?php else: ?>
                                <?php foreach ($faq as $fq): ?>
                                    <?php $fqId = (int) ($fq['id'] ?? 0); ?>
                                    <tr>
                                        <td><?= esc((string) ($fq['urutan'] ?? '')) ?></td>
                                        <td>
                                            <div class="fw-bold"><?= esc((string) ($fq['pertanyaan'] ?? '')) ?></div>
                                            <div class="text-muted" style="font-size: 11px;"><?= esc((string) ($fq['jawaban'] ?? '')) ?></div>
                                        </td>
                                        <td><span class="badge bg-success-subtle"><?= esc((string) ($fq['kategori'] ?? '')) ?></span></td>
                                        <td class="text-end">
                                            <form action="<?= base_url('admin/informasi/faq/delete/' . $fqId) ?>" method="POST" class="d-inline"
                                                  onsubmit="return confirm('Yakin ingin menghapus FAQ ini?')">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn btn-sm btn-outline-danger px-2 py-1" style="font-size: 11px; border-radius: 6px;">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>