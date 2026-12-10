<?php
/** @var bool $has_table */
/** @var array<string, array<int, array<string, mixed>>> $grouped */
/** @var string $active_group */
/** @var array<int, string> $groups */
$has_table    = !empty($has_table);
$grouped      = isset($grouped) && is_array($grouped) ? $grouped : [];
$active_group = (string) ($active_group ?? 'Semua');
$groups       = isset($groups) && is_array($groups) ? $groups : ['Semua'];
?>
<?= $this->extend('admin/layout/main') ?>

<?= $this->section('content') ?>
<div class="content-wrap">
    <?php if (!$has_table): ?>
        <div class="panel-card">
            <div class="alert alert-warning mb-0" role="alert" style="font-size: 13px;">
                Tabel <code>page_banners</code> belum dibuat. Jalankan perintah <code>php spark migrate</code> di terminal folder <code>Bpjs</code>.
            </div>
        </div>
    <?php else: ?>
        <!-- Form Tambah Bagian Banner Baru -->
        <div class="panel-card mb-3">
            <div class="panel-heading">
                <div>
                    <h2>Tambah Bagian Banner Baru</h2>
                    <div class="panel-subtitle">Tambahkan slot banner khusus untuk halaman atau seksi baru (JPG/PNG/WEBP, maks 3 MB).</div>
                </div>
                <span class="status-pill"><i class="ti ti-photo-plus" aria-hidden="true"></i> Dinamis per Bagian</span>
            </div>

            <form action="<?= base_url('admin/banners/save') ?>" method="POST" enctype="multipart/form-data" class="row g-2 align-items-end">
                <?= csrf_field() ?>
                <input type="hidden" name="is_active" value="1">
                <div class="col-md-3">
                    <label for="newSectionLabel" class="form-label fw-semibold mb-1" style="font-size: 12px;">Nama Bagian / Halaman</label>
                    <input id="newSectionLabel" type="text" name="section_label" class="form-control form-control-sm" placeholder="Contoh: Promo Mobile JKN" required>
                </div>
                <div class="col-md-2">
                    <label for="newSectionKey" class="form-label fw-semibold mb-1" style="font-size: 12px;">Kode Bagian (Slug)</label>
                    <input id="newSectionKey" type="text" name="section_key" class="form-control form-control-sm" placeholder="promo_jkn" required>
                </div>
                <div class="col-md-2">
                    <label for="newPageGroup" class="form-label fw-semibold mb-1" style="font-size: 12px;">Kelompok Menu</label>
                    <select id="newPageGroup" name="page_group" class="form-select form-select-sm">
                        <option value="Jaminan Kesehatan">Jaminan Kesehatan</option>
                        <option value="Layanan">Layanan</option>
                        <option value="Informasi Publik">Informasi Publik</option>
                        <option value="Berita">Berita</option>
                        <option value="Tautan">Tautan</option>
                        <option value="Umum">Umum</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="newBannerFile" class="form-label fw-semibold mb-1" style="font-size: 12px;">Gambar Banner (Opsional)</label>
                    <input id="newBannerFile" type="file" name="banner_image" accept="image/jpeg,image/png,image/webp" class="form-control form-control-sm">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary btn-sm w-100" style="border-radius: 9px; font-weight: 600;">
                        <i class="ti ti-plus me-1" aria-hidden="true"></i> Tambah
                    </button>
                </div>
            </form>
        </div>

        <!-- Filter Kelompok Menu -->
        <div class="d-flex flex-wrap gap-2 mb-3">
            <?php foreach ($groups as $grp): ?>
                <a href="<?= base_url('admin/banners' . ($grp === 'Semua' ? '' : ('?group=' . urlencode($grp)))) ?>"
                   class="btn btn-sm <?= $active_group === $grp ? 'btn-primary' : 'btn-white border bg-white text-dark' ?>"
                   style="border-radius: 999px; font-size: 12px; font-weight: 600; padding: 5px 14px;">
                    <?= esc($grp) ?>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- Daftar Kartu Banner per Bagian -->
        <?php foreach ($grouped as $groupName => $items): ?>
            <div class="panel-card mb-3">
                <div class="panel-heading mb-3">
                    <div>
                        <h2 style="font-size: 15px;"><?= esc($groupName) ?></h2>
                        <div class="panel-subtitle"><?= count($items) ?> bagian halaman dapat diubah banner-nya secara terpisah.</div>
                    </div>
                </div>

                <div class="row g-3">
                    <?php foreach ($items as $item): ?>
                        <?php
                        $id        = (int) ($item['id'] ?? 0);
                        $key       = (string) ($item['section_key'] ?? '');
                        $imgFile   = basename((string) ($item['image_file'] ?? ''));
                        $hasCustom = $imgFile !== '' && is_file(FCPATH . 'uploads/banners/' . $imgFile);
                        $preview   = $hasCustom ? base_url('uploads/banners/' . $imgFile) : base_url('assets/images/banner-peserta.png');
                        $isDefault = isset(\App\Services\PageBannerService::DEFAULT_SECTIONS[$key]);
                        ?>
                        <div class="col-md-6 col-xl-4">
                            <div class="border rounded-3 overflow-hidden h-100 d-flex flex-column bg-white">
                                <div style="position: relative; height: 118px; background: #f1f5f9; overflow: hidden;">
                                    <img src="<?= esc($preview) ?>" alt="<?= esc((string) ($item['alt_text'] ?? $item['section_label'])) ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                    <span class="badge <?= $hasCustom ? 'bg-success' : 'bg-secondary' ?>" style="position: absolute; top: 8px; right: 8px; font-size: 10px;">
                                        <?= $hasCustom ? 'Custom Upload' : 'Default' ?>
                                    </span>
                                </div>

                                <div class="p-3 d-flex flex-column flex-grow-1">
                                    <div class="fw-bold text-dark mb-0" style="font-size: 13.5px;"><?= esc((string) $item['section_label']) ?></div>
                                    <div class="text-muted mb-2" style="font-size: 11px;">Kode: <code><?= esc($key) ?></code></div>

                                    <form action="<?= base_url('admin/banners/save') ?>" method="POST" enctype="multipart/form-data" class="mt-auto">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="id" value="<?= $id ?>">
                                        <input type="hidden" name="section_label" value="<?= esc((string) $item['section_label']) ?>">
                                        <input type="hidden" name="page_group" value="<?= esc((string) $item['page_group']) ?>">

                                        <div class="mb-2">
                                            <label for="file_<?= $id ?>" class="form-label mb-1 text-muted" style="font-size: 11px;">Pilih / Ganti Gambar Banner</label>
                                            <input id="file_<?= $id ?>" type="file" name="banner_image" accept="image/jpeg,image/png,image/webp" class="form-control form-control-sm">
                                        </div>

                                        <div class="form-check form-switch mb-2">
                                            <input class="form-check-input" type="checkbox" id="active_<?= $id ?>" name="is_active" value="1" <?= (int) ($item['is_active'] ?? 1) === 1 ? 'checked' : '' ?>>
                                            <label class="form-check-label small" for="active_<?= $id ?>" style="font-size: 11.5px;">Aktifkan banner custom</label>
                                        </div>

                                        <div class="d-flex gap-2">
                                            <button type="submit" class="btn btn-primary btn-sm flex-grow-1" style="border-radius: 8px; font-size: 12px; font-weight: 600;">
                                                Simpan Banner
                                            </button>
                                    </form>

                                            <?php if ($hasCustom): ?>
                                                <form action="<?= base_url('admin/banners/reset/' . $id) ?>" method="POST" onsubmit="return confirm('Kembalikan banner ini ke gambar bawaan?');">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="btn btn-outline-secondary btn-sm" style="border-radius: 8px; font-size: 12px;" title="Reset ke bawaan">Reset</button>
                                                </form>
                                            <?php endif; ?>

                                            <?php if (!$isDefault): ?>
                                                <form action="<?= base_url('admin/banners/delete/' . $id) ?>" method="POST" onsubmit="return confirm('Hapus bagian banner tambahan ini?');">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="btn btn-outline-danger btn-sm" style="border-radius: 8px; font-size: 12px;" title="Hapus bagian">Hapus</button>
                                                </form>
                                            <?php endif; ?>
                                        </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>