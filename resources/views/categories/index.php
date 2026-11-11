<?php
use App\Core\Session;
?>

<div class="row g-4">
    <!-- Left Column: Add Category Form -->
    <div class="col-lg-4">
        <div class="custom-card">
            <h5 class="fw-bold text-dark mb-3">Tambah Kategori</h5>
            <form action="<?= url('/categories/store') ?>" method="POST">
                <input type="hidden" name="_csrf_token" value="<?= Session::csrfToken() ?>">
                
                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">Nama Kategori <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" placeholder="Contoh: Automatic Watch" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">Deskripsi Singkat</label>
                    <textarea name="description" class="form-control" rows="3" placeholder="Penjelasan kategori jam tangan..."></textarea>
                </div>

                <button type="submit" class="btn btn-dark-pill w-100">
                    <i class="bi bi-plus-lg me-1"></i> Simpan Kategori
                </button>
            </form>
        </div>
    </div>

    <!-- Right Column: Category List -->
    <div class="col-lg-8">
        <div class="custom-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h5 class="fw-bold text-dark mb-1">Daftar Kategori Jam Tangan</h5>
                    <span class="text-secondary small">Total <?= count($categories) ?> kategori terdaftar</span>
                </div>
                <a href="<?= url('/products') ?>" class="btn btn-sm btn-light-pill">
                    <i class="bi bi-watch me-1"></i> Lihat Produk
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-custom">
                    <thead>
                        <tr>
                            <th>Nama Kategori</th>
                            <th>Slug URL</th>
                            <th>Deskripsi</th>
                            <th>Jumlah Produk</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categories as $cat): ?>
                        <tr>
                            <td class="fw-bold text-dark"><?= htmlspecialchars($cat['name']) ?></td>
                            <td><code class="small"><?= htmlspecialchars($cat['slug']) ?></code></td>
                            <td class="text-secondary small"><?= htmlspecialchars($cat['description'] ?? '-') ?></td>
                            <td>
                                <span class="badge bg-light text-dark border"><?= $cat['product_count'] ?? 0 ?> Jam</span>
                            </td>
                            <td class="text-end">
                                <form action="<?= url('/categories/delete/' . $cat['id']) ?>" method="POST" onsubmit="return confirm('Hapus kategori ini?');" class="d-inline">
                                    <input type="hidden" name="_csrf_token" value="<?= Session::csrfToken() ?>">
                                    <button type="submit" class="btn btn-sm btn-light rounded-pill px-2 py-1 text-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
