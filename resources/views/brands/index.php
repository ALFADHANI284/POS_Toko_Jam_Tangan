<?php
use App\Core\Session;
?>

<?php require dirname(__DIR__) . '/partials/manage_nav.php'; ?>

<div class="row g-4">
    <!-- Left Column: Add Brand Form -->
    <div class="col-lg-4">
        <div class="custom-card">
            <h5 class="fw-bold text-dark mb-3">Tambah Brand Jam</h5>
            <form action="<?= url('/manage/brands/store') ?>" method="POST">
                <input type="hidden" name="_csrf_token" value="<?= Session::csrfToken() ?>">
                
                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">Nama Brand <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" placeholder="Contoh: Seiko, Rolex, Casio" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">Negara Asal</label>
                    <input type="text" name="country" class="form-control" placeholder="Contoh: Swiss, Jepang, Jerman">
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">Deskripsi & Heritage</label>
                    <textarea name="description" class="form-control" rows="3" placeholder="Sejarah singkat brand..."></textarea>
                </div>

                <button type="submit" class="btn btn-dark-pill w-100">
                    <i class="bi bi-plus-lg me-1"></i> Simpan Brand
                </button>
            </form>
        </div>
    </div>

    <!-- Right Column: Brand List -->
    <div class="col-lg-8">
        <div class="custom-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h5 class="fw-bold text-dark mb-1">Brand & Manufaktur Jam Tangan</h5>
                    <span class="text-secondary small">Total <?= count($brands) ?> brand terdaftar</span>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-custom">
                    <thead>
                        <tr>
                            <th>Nama Brand</th>
                            <th>Negara Asal</th>
                            <th>Deskripsi</th>
                            <th>Jumlah Koleksi</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($brands as $b): ?>
                        <tr>
                            <td class="fw-bold text-dark">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="p-1 px-2 rounded bg-light border text-primary fw-bold" style="font-size: 0.8rem;"><?= htmlspecialchars($b['name']) ?></span>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-light text-secondary border"><?= htmlspecialchars($b['country'] ?? 'Global') ?></span>
                            </td>
                            <td class="text-secondary small"><?= htmlspecialchars($b['description'] ?? '-') ?></td>
                            <td>
                                <span class="badge bg-light text-dark border"><?= $b['product_count'] ?? 0 ?> Model</span>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <button type="button" class="btn btn-sm btn-light rounded-pill px-2 py-1 text-primary" title="Edit Brand" data-bs-toggle="modal" data-bs-target="#editBrandModal<?= $b['id'] ?>">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <form action="<?= url('/manage/brands/delete/' . $b['id']) ?>" method="POST" onsubmit="return confirm('Hapus brand ini?');" class="d-inline">
                                        <input type="hidden" name="_csrf_token" value="<?= Session::csrfToken() ?>">
                                        <button type="submit" class="btn btn-sm btn-light rounded-pill px-2 py-1 text-danger" title="Hapus Brand">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>

                                <!-- Modal Edit Brand -->
                                <div class="modal fade" id="editBrandModal<?= $b['id'] ?>" tabindex="-1" aria-hidden="true" style="text-align: left;">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content rounded-4 border-0 p-3 shadow">
                                            <div class="modal-header border-0 pb-0">
                                                <h5 class="modal-title fw-bold text-dark">Edit Brand Jam</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <form action="<?= url('/manage/brands/update/' . $b['id']) ?>" method="POST">
                                                <input type="hidden" name="_csrf_token" value="<?= Session::csrfToken() ?>">
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label small fw-bold text-secondary">Nama Brand <span class="text-danger">*</span></label>
                                                        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($b['name']) ?>" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label small fw-bold text-secondary">Negara Asal</label>
                                                        <input type="text" name="country" class="form-control" value="<?= htmlspecialchars($b['country'] ?? '') ?>" placeholder="Contoh: Swiss, Jepang, Jerman">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label small fw-bold text-secondary">Deskripsi & Heritage</label>
                                                        <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($b['description'] ?? '') ?></textarea>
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
