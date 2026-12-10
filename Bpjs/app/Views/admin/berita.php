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
        <!-- Form Tambah Berita + Foto -->
        <div class="col-lg-4">
            <div class="panel-card">
                <div class="panel-heading mb-3">
                    <div>
                        <h2>Terbitkan Berita / Info</h2>
                        <div class="panel-subtitle">Muncul di Home, Dashboard & halaman /berita</div>
                    </div>
                </div>
                <form action="<?= base_url('admin/berita/store') ?>" method="POST" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <div class="mb-2">
                        <label for="addBeritaJudul" class="form-label" style="font-size: 11px; font-weight: 700;">Judul Berita / Pengumuman</label>
                        <input id="addBeritaJudul" type="text" name="judul" class="form-control form-control-sm" required placeholder="Judul informasi resmi...">
                    </div>
                    <div class="mb-2">
                        <label for="addBeritaKat" class="form-label" style="font-size: 11px; font-weight: 700;">Kategori</label>
                        <select id="addBeritaKat" name="kategori" class="form-select form-select-sm" required>
                            <option value="Berita Terkini">Berita Terkini</option>
                            <option value="Pengumuman Resmi">Pengumuman Resmi</option>
                            <option value="Layanan JKN">Layanan JKN</option>
                            <option value="Program REHAB">Program REHAB</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label for="addBeritaGambar" class="form-label" style="font-size: 11px; font-weight: 700;">Foto Sampul Berita (Opsional)</label>
                        <input id="addBeritaGambar" type="file" name="gambar" class="form-control form-control-sm" accept="image/jpeg,image/png,image/webp">
                        <div class="text-muted mt-1" style="font-size: 10px;">Format JPG, PNG, atau WEBP (maks. 2 MB).</div>
                    </div>
                    <div class="mb-3">
                        <label for="addBeritaKonten" class="form-label" style="font-size: 11px; font-weight: 700;">Isi Konten Lengkap</label>
                        <textarea id="addBeritaKonten" name="konten" rows="5" class="form-control form-control-sm" required placeholder="Tulis isi lengkap berita atau pengumuman..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm w-100" style="border-radius: 10px; font-weight: 600;">
                        <i class="ti ti-send me-1" aria-hidden="true"></i> Terbitkan Sekarang
                    </button>
                </form>
            </div>
        </div>

        <!-- Tabel Daftar Berita -->
        <div class="col-lg-8">
            <div class="panel-card">
                <div class="panel-heading mb-3">
                    <div>
                        <h2>Daftar Berita & Pengumuman Terbit</h2>
                        <div class="panel-subtitle">Total <?= count($berita ?? []) ?> publikasi</div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-vcenter card-table mb-0" style="font-size: 12px;">
                        <thead>
                            <tr>
                                <th>Foto & Judul</th>
                                <th>Kategori</th>
                                <th>Tanggal</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($berita)): ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">Belum ada berita atau pengumuman yang diterbitkan.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($berita as $b): ?>
                                    <?php
                                    $bId     = (int) $b['id'];
                                    $gbrFile = basename((string) ($b['gambar'] ?? ''));
                                    $hasGbr  = $gbrFile !== '' && is_file(FCPATH . 'uploads/berita/' . $gbrFile);
                                    $gbrUrl  = $hasGbr ? base_url('uploads/berita/' . $gbrFile) : base_url('assets/images/berita1.jpeg');
                                    ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <img src="<?= esc($gbrUrl) ?>" alt="Sampul: <?= esc($b['judul']) ?>" style="width: 56px; height: 40px; object-fit: cover; border-radius: 8px; flex-shrink: 0; border: 1px solid #e2e8f0;">
                                                <div>
                                                    <div class="fw-bold"><?= esc($b['judul']) ?></div>
                                                    <div class="text-muted" style="font-size: 11px;"><?= esc(mb_strimwidth(strip_tags((string) $b['konten']), 0, 75, '...')) ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td><span class="badge bg-primary-subtle"><?= esc($b['kategori']) ?></span></td>
                                        <td class="text-muted" style="white-space: nowrap;"><?= date('d M Y', strtotime((string) $b['created_at'])) ?></td>
                                        <td class="text-end" style="white-space: nowrap;">
                                            <a href="<?= base_url('news-detail/' . $bId) ?>" target="_blank" rel="noopener noreferrer"
                                               class="btn btn-sm btn-outline-secondary px-2 py-1"
                                               style="font-size: 11px; border-radius: 6px;">Lihat</a>
                                            <button type="button" class="btn btn-sm btn-outline-primary px-2 py-1"
                                                    data-bs-toggle="modal" data-bs-target="#editBeritaModal<?= $bId ?>"
                                                    style="font-size: 11px; border-radius: 6px;">Edit</button>
                                            <form action="<?= base_url('admin/berita/delete/' . $bId) ?>" method="POST" class="d-inline"
                                                  onsubmit="return confirm('Yakin hapus berita <?= esc((string) $b['judul'], 'js') ?>?')">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn btn-sm btn-outline-danger px-2 py-1" style="font-size: 11px; border-radius: 6px;">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>

                                    <div class="modal fade" id="editBeritaModal<?= $bId ?>" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content" style="border-radius: 16px;">
                                                <form action="<?= base_url('admin/berita/update/' . $bId) ?>" method="POST" enctype="multipart/form-data">
                                                    <?= csrf_field() ?>
                                                    <div class="modal-header">
                                                        <h5 class="modal-title fw-bold" style="font-size: 15px;">Edit Berita / Pengumuman</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                                    </div>
                                                    <div class="modal-body" style="font-size: 12px;">
                                                        <div class="mb-2">
                                                            <label for="editBeritaJudul<?= $bId ?>" class="form-label fw-bold">Judul</label>
                                                            <input id="editBeritaJudul<?= $bId ?>" type="text" name="judul" value="<?= esc($b['judul']) ?>" class="form-control form-control-sm" required>
                                                        </div>
                                                        <div class="mb-2">
                                                            <label for="editBeritaKat<?= $bId ?>" class="form-label fw-bold">Kategori</label>
                                                            <select id="editBeritaKat<?= $bId ?>" name="kategori" class="form-select form-select-sm">
                                                                <?php foreach (['Berita Terkini', 'Pengumuman Resmi', 'Layanan JKN', 'Program REHAB'] as $kat): ?>
                                                                    <option value="<?= $kat ?>" <?= ($b['kategori'] === $kat) ? 'selected' : '' ?>><?= $kat ?></option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </div>
                                                        <div class="mb-2">
                                                            <label for="editBeritaGbr<?= $bId ?>" class="form-label fw-bold">Ganti Foto Sampul (Opsional)</label>
                                                            <input id="editBeritaGbr<?= $bId ?>" type="file" name="gambar" class="form-control form-control-sm" accept="image/jpeg,image/png,image/webp">
                                                            <div class="text-muted mt-1" style="font-size: 10px;">Biarkan kosong jika tidak ingin mengganti foto saat ini.</div>
                                                        </div>
                                                        <div class="mb-2">
                                                            <label for="editBeritaKonten<?= $bId ?>" class="form-label fw-bold">Isi Konten</label>
                                                            <textarea id="editBeritaKonten<?= $bId ?>" name="konten" rows="5" class="form-control form-control-sm" required><?= esc($b['konten']) ?></textarea>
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