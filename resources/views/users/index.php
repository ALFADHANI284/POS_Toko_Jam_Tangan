<?php
use App\Core\Session;
?>

<div class="row g-4">
    <!-- Left Column: Add User & Profile (One-to-One) -->
    <div class="col-lg-4">
        <div class="custom-card">
            <h5 class="fw-bold text-dark mb-1">Tambah Pengguna Baru</h5>
            <p class="text-secondary small mb-3">Membuat akun dan profil pengguna kasir / administrator.</p>

            <form action="<?= url('/users/store') ?>" method="POST">
                <input type="hidden" name="_csrf_token" value="<?= Session::csrfToken() ?>">

                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="full_name" class="form-control" placeholder="Contoh: Dina Safitri" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">Username Akun <span class="text-danger">*</span></label>
                    <input type="text" name="username" class="form-control" placeholder="kasir2" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control" placeholder="dina@chronocraft.id" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">Password <span class="text-danger">*</span></label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">Peran / Role <span class="text-danger">*</span></label>
                    <select name="role" class="form-select" required>
                        <option value="kasir">Kasir (Akses Transaksi & Katalog)</option>
                        <option value="admin">Administrator (Akses Penuh)</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">Nomor Telepon</label>
                    <input type="text" name="phone" class="form-control" placeholder="08xxxxxxxxxx">
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-bold text-secondary">Alamat</label>
                    <textarea name="address" class="form-control" rows="2" placeholder="Alamat domisili..."></textarea>
                </div>

                <button type="submit" class="btn btn-dark-pill w-100">
                    <i class="bi bi-person-plus me-1"></i> Simpan Akun Pengguna
                </button>
            </form>
        </div>
    </div>

    <!-- Right Column: User & Profile List -->
    <div class="col-lg-8">
        <div class="custom-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h5 class="fw-bold text-dark mb-1">Daftar Pengguna & Kasir</h5>
                    <span class="text-secondary small">Relasi One-to-One antara tabel <code>users</code> dan <code>user_profiles</code></span>
                </div>
            </div>

            <div class="table-responsive table-scroll-container table-scroll-manage">
                <table class="table table-custom">
                    <thead>
                        <tr>
                            <th>Profil & Nama</th>
                            <th>Username & Email</th>
                            <th>Role / Hak Akses</th>
                            <th>Kontak & Alamat</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $u): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="user-avatar" style="width: 32px; height: 32px; font-size: 0.8rem;">
                                        <?= strtoupper(substr($u['full_name'] ?? $u['username'], 0, 1)) ?>
                                    </div>
                                    <div class="fw-bold text-dark"><?= htmlspecialchars($u['full_name'] ?? $u['username']) ?></div>
                                </div>
                            </td>
                            <td class="small">
                                <div class="fw-bold font-monospace"><?= htmlspecialchars($u['username']) ?></div>
                                <div class="text-secondary"><?= htmlspecialchars($u['email']) ?></div>
                            </td>
                            <td>
                                <?php if ($u['role'] === 'admin'): ?>
                                    <span class="badge bg-dark px-2 py-1">ADMINISTRATOR</span>
                                <?php else: ?>
                                    <span class="badge bg-primary-subtle text-primary px-2 py-1">KASIR</span>
                                <?php endif; ?>
                            </td>
                            <td class="small text-secondary">
                                <div><i class="bi bi-telephone me-1"></i> <?= htmlspecialchars($u['phone'] ?? '-') ?></div>
                                <div style="font-size: 0.72rem;"><?= htmlspecialchars($u['address'] ?? '-') ?></div>
                            </td>
                            <td>
                                <?php if ((int)$u['is_active'] === 1): ?>
                                    <span class="badge bg-success-subtle text-success">Aktif</span>
                                <?php else: ?>
                                    <span class="badge bg-danger-subtle text-danger">Non-Aktif</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <?php if ((int)$u['id'] !== 1): ?>
                                <form action="<?= url('/users/delete/' . $u['id']) ?>" method="POST" onsubmit="return confirm('Hapus akun pengguna ini?');" class="d-inline">
                                    <input type="hidden" name="_csrf_token" value="<?= Session::csrfToken() ?>">
                                    <button type="submit" class="btn btn-sm btn-light rounded-pill px-2 py-1 text-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                                <?php else: ?>
                                    <span class="badge bg-light text-muted border">Protected</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
