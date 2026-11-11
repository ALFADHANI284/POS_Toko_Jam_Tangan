<?php
use App\Core\Session;
?>

<div class="row g-4">
    <!-- Left Column: Add Discount Form -->
    <div class="col-lg-4">
        <div class="custom-card">
            <h5 class="fw-bold text-dark mb-1">Tambah Diskon</h5>
            <p class="text-secondary small mb-3">Diskon ini dapat dikombinasikan secara bertingkat di kasir.</p>

            <form action="<?= url('/discounts/store') ?>" method="POST">
                <input type="hidden" name="_csrf_token" value="<?= Session::csrfToken() ?>">
                
                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">Kode Promo / Kupon <span class="text-danger">*</span></label>
                    <input type="text" name="code" class="form-control text-uppercase" placeholder="Contoh: FLASH15, MEMBER5" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">Nama Promo Diskon <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" placeholder="Contoh: Diskon Grand Opening" required>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label small fw-bold text-secondary">Tipe Diskon <span class="text-danger">*</span></label>
                        <select name="type" class="form-select" required>
                            <option value="percentage">Persentase (%)</option>
                            <option value="fixed">Nominal Tetap (Rp)</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-bold text-secondary">Nilai Potongan <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" name="value" class="form-control" placeholder="Contoh: 10 atau 50000" min="0.1" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">Minimal Pembelian (Rp)</label>
                    <input type="number" name="min_purchase" class="form-control" value="0" min="0">
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-bold text-secondary">Maksimal Diskon (Rp, opsional)</label>
                    <input type="number" name="max_discount" class="form-control" placeholder="Kosongkan jika tanpa batas">
                </div>

                <button type="submit" class="btn btn-dark-pill w-100">
                    <i class="bi bi-tag me-1"></i> Simpan Diskon
                </button>
            </form>
        </div>
    </div>

    <!-- Right Column: Discount List -->
    <div class="col-lg-8">
        <div class="custom-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h5 class="fw-bold text-dark mb-1">Daftar Diskon & Promo Bertingkat</h5>
                    <span class="text-secondary small">Total <?= count($discounts) ?> diskon master siap diterapkan di kasir</span>
                </div>
                <a href="<?= url('/pos') ?>" class="btn btn-sm btn-dark-pill">
                    <i class="bi bi-cart3 me-1"></i> Uji Coba di Kasir
                </a>
            </div>

            <div class="table-responsive table-scroll-container table-scroll-manage">
                <table class="table table-custom">
                    <thead>
                        <tr>
                            <th>Kode Promo</th>
                            <th>Nama Diskon</th>
                            <th>Besaran Potongan</th>
                            <th>Min. Pembelian</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($discounts)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Belum ada promo diskon yang dibuat.</td>
                        </tr>
                        <?php else: ?>
                            <?php foreach ($discounts as $d): ?>
                            <tr>
                                <td>
                                    <span class="badge bg-primary text-white font-monospace px-2 py-1"><?= htmlspecialchars($d['code']) ?></span>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark"><?= htmlspecialchars($d['name']) ?></div>
                                    <div class="text-muted" style="font-size: 0.72rem;"><?= ucfirst($d['type']) ?> Tier</div>
                                </td>
                                <td>
                                    <?php if ($d['type'] === 'percentage'): ?>
                                        <span class="fw-bold text-dark"><?= (float)$d['value'] ?>%</span>
                                    <?php else: ?>
                                        <span class="fw-bold text-dark">Rp <?= number_format($d['value'], 0, ',', '.') ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-secondary small">
                                    Rp <?= number_format($d['min_purchase'], 0, ',', '.') ?>
                                </td>
                                <td>
                                    <?php if ((int)$d['is_active'] === 1): ?>
                                        <a href="<?= url('/discounts/toggle/' . $d['id']) ?>" class="badge bg-success-subtle text-success text-decoration-none" title="Klik untuk menonaktifkan">
                                            <i class="bi bi-check-circle me-1"></i> Aktif
                                        </a>
                                    <?php else: ?>
                                        <a href="<?= url('/discounts/toggle/' . $d['id']) ?>" class="badge bg-secondary-subtle text-secondary text-decoration-none" title="Klik untuk mengaktifkan">
                                            <i class="bi bi-x-circle me-1"></i> Non-Aktif
                                        </a>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end">
                                    <form action="<?= url('/discounts/delete/' . $d['id']) ?>" method="POST" onsubmit="return confirm('Hapus promo diskon ini?');" class="d-inline">
                                        <input type="hidden" name="_csrf_token" value="<?= Session::csrfToken() ?>">
                                        <button type="submit" class="btn btn-sm btn-light rounded-pill px-2 py-1 text-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
