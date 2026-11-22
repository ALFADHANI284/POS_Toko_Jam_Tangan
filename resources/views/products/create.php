<?php
use App\Core\Session;
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="custom-card">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                <div>
                    <h4 class="fw-bold text-dark mb-1">Tambah Jam Tangan Baru</h4>
                    <span class="text-secondary small">Masukkan detail spesifikasi dan inventaris jam tangan</span>
                </div>
                <a href="<?= url('/manage/products') ?>" class="btn btn-sm btn-light-pill">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>

            <form action="<?= url('/manage/products/store') ?>" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="_csrf_token" value="<?= Session::csrfToken() ?>">

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-secondary">Kode SKU / Model <span class="text-danger">*</span></label>
                        <input type="text" name="code" class="form-control" placeholder="Contoh: WAT-SEI-010" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-secondary">Nama Jam Tangan <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: Seiko 5 Sports Automatic Black" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-secondary">Brand / Pabrikan <span class="text-danger">*</span></label>
                        <select name="brand_id" class="form-select" required>
                            <option value="">-- Pilih Brand --</option>
                            <?php foreach ($brands as $b): ?>
                            <option value="<?= $b['id'] ?>"><?= htmlspecialchars($b['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-secondary">Kategori Jam <span class="text-danger">*</span></label>
                        <select name="category_id" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach ($categories as $c): ?>
                            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-secondary">Peruntukan Gender</label>
                        <select name="gender" class="form-select">
                            <option value="Unisex">Unisex</option>
                            <option value="Pria">Pria</option>
                            <option value="Wanita">Wanita</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-secondary">Tipe Movement (Mesin)</label>
                        <input type="text" name="movement_type" class="form-control" placeholder="Contoh: Automatic 4R36, Quartz, Solar">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-secondary">Garansi Resmi (Bulan)</label>
                        <input type="number" name="warranty_months" class="form-control" value="24" min="0">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-secondary">Harga Modal / Beli (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="cost_price" class="form-control" placeholder="0" min="0" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-secondary">Harga Jual Kasir (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="selling_price" class="form-control" placeholder="0" min="0" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-secondary">Stok Awal <span class="text-danger">*</span></label>
                        <input type="number" name="stock" class="form-control" value="5" min="0" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-secondary">Batas Minimum Peringatan Stok</label>
                        <input type="number" name="min_stock" class="form-control" value="2" min="1">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-secondary">Material Tali / Strap</label>
                        <input type="text" name="strap_material" class="form-control" placeholder="Stainless Steel, Leather, Rubber">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-secondary">Ketahanan Air (Water Resist)</label>
                        <input type="text" name="water_resistance" class="form-control" placeholder="50m, 100m, 200m Diver">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-secondary">Diameter Case</label>
                        <input type="text" name="case_diameter" class="form-control" placeholder="40mm, 42mm">
                    </div>

                    <div class="col-12">
                        <label class="form-label small fw-bold text-secondary">Foto Jam Tangan (File Gambar)</label>
                        <input type="file" name="image" class="form-control" accept="image/png, image/jpeg, image/jpg, image/webp">
                        <div class="text-muted" style="font-size: 0.75rem; margin-top: 4px;">
                            *Pilih foto asli jam tangan (format JPG, PNG, WEBP). Gambar akan tersimpan di folder <code>uploads/products/</code> dan tampil di layar kasir.
                        </div>
                    </div>

                    <div class="col-12">
                        <label class="form-label small fw-bold text-secondary">Deskripsi & Keunggulan</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Informasi tambahan mengenai kaca sapphire, bezel ceramic, dll..."></textarea>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-top text-end">
                    <a href="<?= url('/manage/products') ?>" class="btn btn-light-pill me-2">Batal</a>
                    <button type="submit" class="btn btn-dark-pill px-4">
                        <i class="bi bi-save me-1"></i> Simpan Jam Tangan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
