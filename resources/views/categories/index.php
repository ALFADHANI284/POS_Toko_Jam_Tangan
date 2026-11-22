<?php
use App\Core\Session;
?>

<?php require dirname(__DIR__) . '/partials/manage_nav.php'; ?>

<div class="row g-4">
    <!-- Left Column: Add Category Form -->
    <div class="col-lg-4">
        <div class="custom-card">
            <h5 class="fw-bold text-dark mb-3">Tambah Kategori</h5>
            <form action="<?= url('/manage/categories/store') ?>" method="POST">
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
                                <div class="d-inline-flex gap-1">
                                    <button type="button" class="btn btn-sm btn-light rounded-pill px-2 py-1 text-primary" title="Edit Kategori" data-bs-toggle="modal" data-bs-target="#editCategoryModal<?= $cat['id'] ?>">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <form action="<?= url('/manage/categories/delete/' . $cat['id']) ?>" method="POST" onsubmit="return confirm('Hapus kategori ini?');" class="d-inline">
                                        <input type="hidden" name="_csrf_token" value="<?= Session::csrfToken() ?>">
                                        <button type="submit" class="btn btn-sm btn-light rounded-pill px-2 py-1 text-danger" title="Hapus Kategori">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>

                                <!-- Modal Edit Kategori -->
                                <div class="modal fade" id="editCategoryModal<?= $cat['id'] ?>" tabindex="-1" aria-hidden="true" style="text-align: left;">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content rounded-4 border-0 p-3 shadow">
                                            <div class="modal-header border-0 pb-0">
                                                <h5 class="modal-title fw-bold text-dark">Edit Kategori</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <form action="<?= url('/manage/categories/update/' . $cat['id']) ?>" method="POST">
                                                <input type="hidden" name="_csrf_token" value="<?= Session::csrfToken() ?>">
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label small fw-bold text-secondary">Nama Kategori <span class="text-danger">*</span></label>
                                                        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($cat['name']) ?>" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label small fw-bold text-secondary">Deskripsi Singkat</label>
                                                        <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($cat['description'] ?? '') ?></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer border-0">
                                                    <button type="button" class="btn btn-light-pill" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-dark-pill">
                                                        <i class="bi bi-check2-circle me-1"></i> Simpan Perubahan
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
