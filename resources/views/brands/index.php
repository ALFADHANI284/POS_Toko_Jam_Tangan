<?php
use App\Core\Session;
?>

<div class="row g-4">
    <!-- Left Column: Add Brand Form -->
    <div class="col-lg-4">
        <div class="custom-card">
            <h5 class="fw-bold text-dark mb-3">Tambah Brand Jam</h5>
            <form action="<?= url('/brands/store') ?>" method="POST">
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
                <a href="<?= url('/products') ?>" class="btn btn-sm btn-light-pill">
                    <i class="bi bi-watch me-1"></i> Lihat Produk
                </a>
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
                                <form action="<?= url('/brands/delete/' . $b['id']) ?>" method="POST" onsubmit="return confirm('Hapus brand ini?');" class="d-inline">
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
