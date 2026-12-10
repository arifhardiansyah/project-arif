<?php
/** @var array<int, array<string, mixed>> $faskes */
$faskes = isset($faskes) && is_array($faskes) ? $faskes : [];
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

    <div class="row g-3">
        <!-- Form Tambah Faskes -->
        <div class="col-lg-4">
            <div class="panel-card">
                <div class="panel-heading mb-3">
                    <div>
                        <h2>Tambah Faskes Baru</h2>
                        <div class="panel-subtitle">Tampil otomatis di pencarian faskes &amp; pendaftaran peserta</div>
                    </div>
                </div>

                <form action="<?= base_url('admin/faskes/store') ?>" method="POST">
                    <?= csrf_field() ?>
                    <div class="mb-2">
                        <label for="addFaskesNama" class="form-label" style="font-size: 11px; font-weight: 700;">Nama Fasilitas Kesehatan</label>
                        <input id="addFaskesNama" type="text" name="nama_faskes" class="form-control form-control-sm" required placeholder="Contoh: Puskesmas Kecamatan Gambir">
                    </div>
                    <div class="mb-2">
                        <label for="addFaskesJenis" class="form-label" style="font-size: 11px; font-weight: 700;">Jenis Faskes</label>
                        <select id="addFaskesJenis" name="jenis" class="form-select form-select-sm" required>
                            <option value="Puskesmas">Puskesmas (FKTP)</option>
                            <option value="Klinik Pratama">Klinik Pratama (FKTP)</option>
                            <option value="Dokter Praktik">Dokter Praktik Perorangan (FKTP)</option>
                            <option value="Dokter Gigi">Dokter Gigi (FKTP Gigi)</option>
                            <option value="Rumah Sakit">Rumah Sakit (FKRTL / Rujukan)</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label for="addFaskesTelepon" class="form-label" style="font-size: 11px; font-weight: 700;">Nomor Telepon</label>
                        <input id="addFaskesTelepon" type="text" name="telepon" class="form-control form-control-sm" placeholder="Contoh: 021-3845678">
                    </div>
                    <div class="mb-3">
                        <label for="addFaskesAlamat" class="form-label" style="font-size: 11px; font-weight: 700;">Alamat Lengkap (Sertakan Kota &amp; Provinsi)</label>
                        <textarea id="addFaskesAlamat" name="alamat" rows="3" class="form-control form-control-sm" required placeholder="Contoh: Jl. Merdeka No. 10, Kota Bandung, Jawa Barat"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm w-100" style="border-radius: 10px; font-weight: 600;">
                        <i class="ti ti-plus me-1" aria-hidden="true"></i> Simpan Faskes
                    </button>
                </form>
            </div>
        </div>

        <!-- Tabel Daftar Faskes -->
        <div class="col-lg-8">
            <div class="panel-card">
                <div class="panel-heading mb-3">
                    <div>
                        <h2>Daftar Fasilitas Kesehatan Mitra</h2>
                        <div class="panel-subtitle">Total <?= count($faskes) ?> faskes terdaftar</div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-vcenter card-table mb-0" style="font-size: 12px;">
                        <thead>
                            <tr>
                                <th>Kode &amp; Nama Faskes</th>
                                <th>Jenis</th>
                                <th>Alamat &amp; Telepon</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($faskes)): ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">Belum ada data fasilitas kesehatan.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($faskes as $f): ?>
                                    <?php
                                    $fId      = (int) ($f['id'] ?? 0);
                                    $jenisCur = (string) ($f['jenis'] ?? '');
                                    ?>
                                    <tr>
                                        <td>
                                            <div class="fw-bold"><?= esc(ucwords((string) ($f['nama_faskes'] ?? ''))) ?></div>
                                            <div class="text-muted" style="font-size: 10.5px;">Kode: <code><?= esc((string) ($f['kode_faskes'] ?? '-')) ?></code></div>
                                        </td>
                                        <td><span class="badge bg-info-subtle"><?= esc(ucwords($jenisCur)) ?></span></td>
                                        <td>
                                            <div><?= esc((string) ($f['alamat'] ?? '')) ?></div>
                                            <?php if (!empty($f['telepon'])): ?>
                                                <div class="text-muted" style="font-size: 11px;">
                                                    <i class="ti ti-phone" aria-hidden="true"></i> <?= esc((string) $f['telepon']) ?>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end" style="white-space: nowrap;">
                                            <button type="button" class="btn btn-sm btn-outline-primary px-2 py-1"
                                                    data-bs-toggle="modal" data-bs-target="#editFaskesModal<?= $fId ?>"
                                                    style="font-size: 11px; border-radius: 6px;">
                                                Edit
                                            </button>
                                            <form action="<?= base_url('admin/faskes/delete/' . $fId) ?>" method="POST" class="d-inline"
                                                  onsubmit="return confirm('Yakin ingin menghapus faskes <?= esc((string) ($f['nama_faskes'] ?? ''), 'js') ?>?')">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn btn-sm btn-outline-danger px-2 py-1" style="font-size: 11px; border-radius: 6px;">
                                                    Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>

                                    <!-- Modal Edit Faskes -->
                                    <div class="modal fade" id="editFaskesModal<?= $fId ?>" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content" style="border-radius: 16px;">
                                                <form action="<?= base_url('admin/faskes/update/' . $fId) ?>" method="POST">
                                                    <?= csrf_field() ?>
                                                    <div class="modal-header">
                                                        <h5 class="modal-title fw-bold" style="font-size: 15px;">Edit Fasilitas Kesehatan</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                                    </div>
                                                    <div class="modal-body" style="font-size: 12px;">
                                                        <div class="mb-2">
                                                            <label for="editFaskesNama<?= $fId ?>" class="form-label fw-bold">Nama Faskes</label>
                                                            <input id="editFaskesNama<?= $fId ?>" type="text" name="nama_faskes" value="<?= esc((string) ($f['nama_faskes'] ?? '')) ?>" class="form-control form-control-sm" required>
                                                        </div>
                                                        <div class="mb-2">
                                                            <label for="editFaskesJenis<?= $fId ?>" class="form-label fw-bold">Jenis Faskes</label>
                                                            <select id="editFaskesJenis<?= $fId ?>" name="jenis" class="form-select form-select-sm" required>
                                                                <?php foreach (['Puskesmas', 'Klinik Pratama', 'Dokter Praktik', 'Dokter Gigi', 'Rumah Sakit'] as $j): ?>
                                                                    <option value="<?= esc($j) ?>" <?= strtolower($jenisCur) === strtolower($j) ? 'selected' : '' ?>><?= esc($j) ?></option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </div>
                                                        <div class="mb-2">
                                                            <label for="editFaskesTelp<?= $fId ?>" class="form-label fw-bold">Telepon</label>
                                                            <input id="editFaskesTelp<?= $fId ?>" type="text" name="telepon" value="<?= esc((string) ($f['telepon'] ?? '')) ?>" class="form-control form-control-sm">
                                                        </div>
                                                        <div class="mb-2">
                                                            <label for="editFaskesAlamat<?= $fId ?>" class="form-label fw-bold">Alamat</label>
                                                            <textarea id="editFaskesAlamat<?= $fId ?>" name="alamat" rows="3" class="form-control form-control-sm" required><?= esc((string) ($f['alamat'] ?? '')) ?></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-primary btn-sm">Simpan Perubahan</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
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