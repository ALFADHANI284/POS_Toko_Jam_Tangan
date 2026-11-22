<?php
use App\Core\Session;
?>

<?php require dirname(__DIR__) . '/partials/manage_nav.php'; ?>

<div class="row g-4">
    <!-- Left Column: Add Customer -->
    <div class="col-lg-4">
        <div class="custom-card">
            <h5 class="fw-bold text-dark mb-1">Daftar Member / Pelanggan</h5>
            <p class="text-secondary small mb-3">Registrasi pelanggan toko jam tangan untuk program loyalitas.</p>

            <form action="<?= url('/manage/customers/store') ?>" method="POST">
                <input type="hidden" name="_csrf_token" value="<?= Session::csrfToken() ?>">
                
                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" placeholder="Contoh: Budi Santoso" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">No. Telepon / WhatsApp</label>
                    <input type="text" name="phone" class="form-control" placeholder="08xxxxxxxxxx">
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">Email</label>
                    <input type="email" name="email" class="form-control" placeholder="pelanggan@gmail.com">
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-bold text-secondary">Tingkat Member (Tier)</label>
                    <select name="member_tier" class="form-select">
                        <option value="Regular">Regular</option>
                        <option value="Silver">Silver</option>
                        <option value="Gold">Gold</option>
                        <option value="VIP">VIP</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-dark-pill w-100">
                    <i class="bi bi-person-plus me-1"></i> Simpan Pelanggan
                </button>
            </form>
        </div>
    </div>

    <!-- Right Column: Customer List -->
    <div class="col-lg-8">
        <div class="custom-card">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
                <div>
                    <h5 class="fw-bold text-dark mb-1">Data Pelanggan & Member Toko</h5>
                    <span class="text-secondary small">Total <?= count($customers) ?> pelanggan terdaftar</span>
                </div>
                <!-- Search Form -->
                <form action="<?= url('/manage/customers') ?>" method="GET" class="d-flex align-items-center">
                    <div class="input-group input-group-sm">
                        <input type="text" name="search" class="form-control rounded-start-pill" placeholder="Cari nama/telepon..." value="<?= htmlspecialchars($search ?? '') ?>">
                        <button class="btn btn-dark-pill rounded-end-pill px-3" type="submit"><i class="bi bi-search"></i></button>
                    </div>
                </form>
            </div>

            <div class="table-responsive table-scroll-container table-scroll-manage">
                <table class="table table-custom">
                    <thead>
                        <tr>
                            <th>ID Member</th>
                            <th>Nama Pelanggan</th>
                            <th>Kontak</th>
                            <th>Tier Loyalitas</th>
                            <th>Total Belanja</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($customers)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Belum ada data pelanggan.</td>
                        </tr>
                        <?php else: ?>
                            <?php foreach ($customers as $c): ?>
                            <tr>
                                <td>
                                    <span class="badge bg-light text-dark border font-monospace"><?= htmlspecialchars($c['code']) ?></span>
                                </td>
                                <td class="fw-bold text-dark"><?= htmlspecialchars($c['name']) ?></td>
                                <td class="small text-secondary">
                                    <div><i class="bi bi-telephone me-1"></i> <?= htmlspecialchars($c['phone'] ?? '-') ?></div>
                                    <div><i class="bi bi-envelope me-1"></i> <?= htmlspecialchars($c['email'] ?? '-') ?></div>
                                </td>
                                <td>
                                    <?php 
                                    $tierColors = ['Regular' => 'secondary', 'Silver' => 'info', 'Gold' => 'warning', 'VIP' => 'danger'];
                                    $tier = $c['member_tier'];
                                    ?>
                                    <span class="badge bg-<?= $tierColors[$tier] ?? 'secondary' ?>-subtle text-<?= $tierColors[$tier] ?? 'secondary' ?>-emphasis rounded-pill px-2">
                                        <i class="bi bi-star-fill me-1" style="font-size: 0.65rem;"></i> <?= $tier ?>
                                    </span>
                                </td>
                                <td class="fw-bold text-dark">
                                    Rp <?= number_format($c['total_spent'], 0, ',', '.') ?>
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <button type="button" class="btn btn-sm btn-light rounded-pill px-2 py-1 text-primary" title="Edit Pelanggan" data-bs-toggle="modal" data-bs-target="#editCustomerModal<?= $c['id'] ?>">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                        <form action="<?= url('/manage/customers/delete/' . $c['id']) ?>" method="POST" onsubmit="return confirm('Hapus pelanggan ini?');" class="d-inline">
                                            <input type="hidden" name="_csrf_token" value="<?= Session::csrfToken() ?>">
                                            <button type="submit" class="btn btn-sm btn-light rounded-pill px-2 py-1 text-danger" title="Hapus Pelanggan">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>

                                    <!-- Modal Edit Customer -->
                                    <div class="modal fade" id="editCustomerModal<?= $c['id'] ?>" tabindex="-1" aria-hidden="true" style="text-align: left;">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content rounded-4 border-0 p-3 shadow">
                                                <div class="modal-header border-0 pb-0">
                                                    <h5 class="modal-title fw-bold text-dark">Edit Pelanggan / Member</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <form action="<?= url('/manage/customers/update/' . $c['id']) ?>" method="POST">
                                                    <input type="hidden" name="_csrf_token" value="<?= Session::csrfToken() ?>">
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label class="form-label small fw-bold text-secondary">Nama Lengkap <span class="text-danger">*</span></label>
                                                            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($c['name']) ?>" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label small fw-bold text-secondary">No. Telepon / WhatsApp</label>
                                                            <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($c['phone'] ?? '') ?>">
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label small fw-bold text-secondary">Email</label>
                                                            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($c['email'] ?? '') ?>">
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label small fw-bold text-secondary">Tingkat Member (Tier)</label>
                                                            <select name="member_tier" class="form-select">
                                                                <option value="Regular" <?= $c['member_tier'] === 'Regular' ? 'selected' : '' ?>>Regular</option>
                                                                <option value="Silver" <?= $c['member_tier'] === 'Silver' ? 'selected' : '' ?>>Silver</option>
                                                                <option value="Gold" <?= $c['member_tier'] === 'Gold' ? 'selected' : '' ?>>Gold</option>
                                                                <option value="VIP" <?= $c['member_tier'] === 'VIP' ? 'selected' : '' ?>>VIP</option>
                                                            </select>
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
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
