<?php
use App\Core\Session;
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="custom-card">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                <div>
                    <h4 class="fw-bold text-dark mb-1">Edit Jam Tangan</h4>
                    <span class="text-secondary small"><?= htmlspecialchars($product['name']) ?> (<?= htmlspecialchars($product['code']) ?>)</span>
                </div>
                <a href="<?= url('/manage/products') ?>" class="btn btn-sm btn-light-pill">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>

            <form action="<?= url('/manage/products/update/' . $product['id']) ?>" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="_csrf_token" value="<?= Session::csrfToken() ?>">

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-secondary">Kode SKU / Model <span class="text-danger">*</span></label>
                        <input type="text" name="code" class="form-control" value="<?= htmlspecialchars($product['code']) ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-secondary">Nama Jam Tangan <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($product['name']) ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-secondary">Brand / Pabrikan <span class="text-danger">*</span></label>
                        <select name="brand_id" class="form-select" required>
                            <?php foreach ($brands as $b): ?>
                            <option value="<?= $b['id'] ?>" <?= $product['brand_id'] == $b['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($b['name']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-secondary">Kategori Jam <span class="text-danger">*</span></label>
                        <select name="category_id" class="form-select" required>
                            <?php foreach ($categories as $c): ?>
                            <option value="<?= $c['id'] ?>" <?= $product['category_id'] == $c['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($c['name']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-secondary">Peruntukan Gender</label>
                        <select name="gender" class="form-select">
                            <option value="Unisex" <?= $product['gender'] === 'Unisex' ? 'selected' : '' ?>>Unisex</option>
                            <option value="Pria" <?= $product['gender'] === 'Pria' ? 'selected' : '' ?>>Pria</option>
                            <option value="Wanita" <?= $product['gender'] === 'Wanita' ? 'selected' : '' ?>>Wanita</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-secondary">Tipe Movement (Mesin)</label>
                        <input type="text" name="movement_type" class="form-control" value="<?= htmlspecialchars($product['movement_type']) ?>">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-secondary">Garansi Resmi (Bulan)</label>
                        <input type="number" name="warranty_months" class="form-control" value="<?= $product['warranty_months'] ?>" min="0">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-secondary">Harga Modal / Beli (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="cost_price" class="form-control" value="<?= (float)$product['cost_price'] ?>" min="0" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-secondary">Harga Jual Kasir (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="selling_price" class="form-control" value="<?= (float)$product['selling_price'] ?>" min="0" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-secondary">Stok Tersedia <span class="text-danger">*</span></label>
                        <input type="number" name="stock" class="form-control" value="<?= $product['stock'] ?>" min="0" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-secondary">Batas Minimum Peringatan Stok</label>
                        <input type="number" name="min_stock" class="form-control" value="<?= $product['min_stock'] ?>" min="1">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-secondary">Material Tali / Strap</label>
                        <input type="text" name="strap_material" class="form-control" value="<?= htmlspecialchars($product['strap_material'] ?? '') ?>">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-secondary">Ketahanan Air (Water Resist)</label>
                        <input type="text" name="water_resistance" class="form-control" value="<?= htmlspecialchars($product['water_resistance'] ?? '') ?>">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-secondary">Status Produk</label>
                        <select name="is_active" class="form-select">
                            <option value="1" <?= (int)$product['is_active'] === 1 ? 'selected' : '' ?>>Aktif (Tampil di Kasir)</option>
                            <option value="0" <?= (int)$product['is_active'] === 0 ? 'selected' : '' ?>>Non-Aktif (Disembunyikan)</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label small fw-bold text-secondary">Foto Jam Tangan (Ganti / Unggah Baru)</label>
                        <?php if (!empty($product['image'])): ?>
                            <div class="d-flex align-items-center gap-3 mb-2 p-2 rounded-3 bg-light border">
                                <img src="<?= url('uploads/products/' . htmlspecialchars($product['image'])) ?>" alt="Watch Preview" class="rounded-3 border object-fit-cover shadow-sm" style="width: 64px; height: 64px;">
                                <div>
                                    <div class="fw-semibold small text-dark"><?= htmlspecialchars($product['image']) ?></div>
                                    <span class="text-muted" style="font-size: 0.72rem;">Foto saat ini. Pilih file baru di bawah jika ingin mengganti.</span>
                                </div>
                            </div>
                        <?php endif; ?>
                        <input type="file" name="image" class="form-control" accept="image/png, image/jpeg, image/jpg, image/webp">
                    </div>

                    <div class="col-12">
                        <label class="form-label small fw-bold text-secondary">Deskripsi & Keunggulan</label>
                        <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($product['description'] ?? '') ?></textarea>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-top text-end">
                    <a href="<?= url('/manage/products') ?>" class="btn btn-light-pill me-2">Batal</a>
                    <button type="submit" class="btn btn-dark-pill px-4">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
