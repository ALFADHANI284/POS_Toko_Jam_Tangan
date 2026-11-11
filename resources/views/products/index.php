<?php
use App\Core\Session;
?>

<div class="custom-card">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h4 class="fw-bold text-dark mb-1">Koleksi Jam Tangan & Inventaris</h4>
            <span class="text-secondary small">Kelola katalog produk, harga jual, spesifikasi, dan stok fisik jam tangan</span>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= url('/categories') ?>" class="btn btn-light-pill">
                <i class="bi bi-folder2 me-1"></i> Kategori
            </a>
            <a href="<?= url('/brands') ?>" class="btn btn-light-pill">
                <i class="bi bi-award me-1"></i> Brand
            </a>
            <a href="<?= url('/products/create') ?>" class="btn btn-dark-pill">
                <i class="bi bi-plus-lg me-1"></i> Tambah Jam Tangan
            </a>
        </div>
    </div>

    <!-- Filter Form -->
    <form action="<?= url('/products') ?>" method="GET" class="row g-2 mb-4">
        <div class="col-md-4">
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0 rounded-start-pill"><i class="bi bi-search text-muted"></i></span>
                <input type="text" name="search" class="form-control border-start-0 rounded-end-pill py-2" placeholder="Cari nama, SKU, atau brand..." value="<?= htmlspecialchars($search ?? '') ?>">
            </div>
        </div>
        <div class="col-md-3">
            <select name="category_id" class="form-select rounded-pill py-2" onchange="this.form.submit()">
                <option value="">Semua Kategori</option>
                <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>" <?= ($categoryId ?? 0) == $cat['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($cat['name']) ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <select name="brand_id" class="form-select rounded-pill py-2" onchange="this.form.submit()">
                <option value="">Semua Brand</option>
                <?php foreach ($brands as $b): ?>
                <option value="<?= $b['id'] ?>" <?= ($brandId ?? 0) == $b['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($b['name']) ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-light-pill w-100 py-2">Filter</button>
        </div>
    </form>

    <!-- Table -->
    <div class="table-responsive table-scroll-container table-scroll-manage">
        <table class="table table-custom">
            <thead>
                <tr>
                    <th style="width: 50px;">Foto</th>
                    <th>SKU / Kode</th>
                    <th>Jam Tangan</th>
                    <th>Brand & Kategori</th>
                    <th>Spesifikasi</th>
                    <th>Harga Modal</th>
                    <th>Harga Jual</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($products)): ?>
                <tr>
                    <td colspan="10" class="text-center py-5 text-muted">Tidak ada jam tangan ditemukan.</td>
                </tr>
                <?php else: ?>
                    <?php foreach ($products as $p): ?>
                    <tr>
                        <td>
                            <?php if (!empty($p['image'])): ?>
                                <img src="<?= url('uploads/products/' . htmlspecialchars($p['image'])) ?>" 
                                     alt="Watch" 
                                     class="rounded-3 border object-fit-cover shadow-sm" 
                                     style="width: 44px; height: 44px;">
                            <?php else: ?>
                                <div class="rounded-3 border bg-light d-flex align-items-center justify-content-center text-secondary" style="width: 44px; height: 44px;">
                                    <i class="bi bi-watch fs-5 opacity-50"></i>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border font-monospace"><?= htmlspecialchars($p['code']) ?></span>
                        </td>
                        <td>
                            <div class="fw-bold text-dark"><?= htmlspecialchars($p['name']) ?></div>
                            <div class="text-secondary small"><?= htmlspecialchars($p['gender']) ?> • Garansi <?= $p['warranty_months'] ?> Bln</div>
                        </td>
                        <td>
                            <span class="badge bg-primary-subtle text-primary mb-1"><?= htmlspecialchars($p['brand_name']) ?></span>
                            <div class="text-secondary small"><?= htmlspecialchars($p['category_name']) ?></div>
                        </td>
                        <td class="small text-secondary">
                            <div><?= htmlspecialchars($p['movement_type']) ?></div>
                            <div style="font-size: 0.72rem;"><?= htmlspecialchars($p['strap_material'] ?? '-') ?> • <?= htmlspecialchars($p['water_resistance'] ?? '-') ?></div>
                        </td>
                        <td class="text-secondary small">
                            Rp <?= number_format($p['cost_price'], 0, ',', '.') ?>
                        </td>
                        <td class="fw-bold text-dark">
                            Rp <?= number_format($p['selling_price'], 0, ',', '.') ?>
                        </td>
                        <td>
                            <?php if ($p['stock'] > $p['min_stock']): ?>
                                <span class="badge bg-success-subtle text-success rounded-pill px-2"><?= $p['stock'] ?> unit</span>
                            <?php elseif ($p['stock'] > 0): ?>
                                <span class="badge bg-warning-subtle text-warning rounded-pill px-2"><?= $p['stock'] ?> (Menipis)</span>
                            <?php else: ?>
                                <span class="badge bg-danger-subtle text-danger rounded-pill px-2">Habis</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ((int)$p['is_active'] === 1): ?>
                                <span class="badge bg-success-subtle text-success">Aktif</span>
                            <?php else: ?>
                                <span class="badge bg-secondary-subtle text-secondary">Non-Aktif</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="<?= url('/products/edit/' . $p['id']) ?>" class="btn btn-sm btn-light rounded-pill px-2 py-1 text-primary" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="<?= url('/products/delete/' . $p['id']) ?>" method="POST" onsubmit="return confirm('Hapus produk jam tangan ini?');" class="d-inline">
                                    <input type="hidden" name="_csrf_token" value="<?= Session::csrfToken() ?>">
                                    <button type="submit" class="btn btn-sm btn-light rounded-pill px-2 py-1 text-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
