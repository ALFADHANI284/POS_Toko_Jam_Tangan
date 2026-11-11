<?php
use App\Core\Session;
?>
<div class="login-card">
    <div class="text-center mb-4">
        <div class="brand-icon mx-auto mb-3" style="width: 54px; height: 54px; font-size: 1.8rem; border-radius: 16px;">
            <i class="bi bi-watch"></i>
        </div>
        <h3 class="fw-bold mb-1" style="letter-spacing: -0.5px;">ChronoCraft POS</h3>
        <p class="text-secondary small">Sistem Penjualan Kasir & Inventaris Toko Jam Tangan</p>
    </div>

    <?php if ($error = Session::flash('error')): ?>
    <div class="alert alert-danger rounded-3 py-2 small d-flex align-items-center mb-3">
        <i class="bi bi-exclamation-circle-fill me-2"></i>
        <span><?= htmlspecialchars($error) ?></span>
    </div>
    <?php endif; ?>

    <?php if ($success = Session::flash('success')): ?>
    <div class="alert alert-success rounded-3 py-2 small d-flex align-items-center mb-3">
        <i class="bi bi-check-circle-fill me-2"></i>
        <span><?= htmlspecialchars($success) ?></span>
    </div>
    <?php endif; ?>

    <form action="<?= url('/login') ?>" method="POST">
        <input type="hidden" name="_csrf_token" value="<?= Session::csrfToken() ?>">

        <div class="mb-3">
            <label class="form-label small fw-bold text-secondary">Username atau Email</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0 rounded-start-3 text-muted"><i class="bi bi-person"></i></span>
                <input type="text" name="username" class="form-control bg-light border-start-0 rounded-end-3 py-2" placeholder="admin atau kasir1" value="admin" required autofocus>
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label small fw-bold text-secondary">Kata Sandi</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0 rounded-start-3 text-muted"><i class="bi bi-lock"></i></span>
                <input type="password" name="password" class="form-control bg-light border-start-0 rounded-end-3 py-2" placeholder="••••••••" value="password123" required>
            </div>
        </div>

        <button type="submit" class="btn btn-dark-pill w-100 py-2 mb-3 shadow-sm">
            Masuk ke Sistem <i class="bi bi-arrow-right ms-1"></i>
        </button>
    </form>

    <div class="p-3 bg-light rounded-4 mt-3">
        <div class="d-flex align-items-center justify-content-between mb-2">
            <span class="fw-bold small text-dark"><i class="bi bi-key-fill text-warning me-1"></i> Akun Demo Uji Coba:</span>
            <span class="badge bg-secondary-subtle text-secondary" style="font-size: 0.65rem;">Default</span>
        </div>
        <div class="small text-secondary">
            <div><strong>Admin:</strong> <code>admin</code> / <code>password123</code></div>
            <div><strong>Kasir:</strong> <code>kasir1</code> / <code>password123</code></div>
        </div>
    </div>
</div>
