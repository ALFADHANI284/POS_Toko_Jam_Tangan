<?php

use App\Core\Auth;
use App\Core\Session;

$currentUser = Auth::user();
$activeTab = $active_tab ?? 'overview';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'ChronoCraft POS - Toko Jam Tangan') ?></title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Custom CSS with cache-busting -->
    <link rel="stylesheet" href="<?= url('assets/css/style.css') ?>?v=<?= time() ?>">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style id="themeCriticalCss">
        [data-theme="dark"], [data-bs-theme="dark"], body.dark-mode {
            background-color: #0b0d13 !important;
            color: #f3f4f8 !important;
        }
        [data-theme="dark"] .left-dock, [data-bs-theme="dark"] .left-dock {
            background: #10121a !important;
            border-color: #222634 !important;
        }
        [data-theme="dark"] .top-navbar, [data-bs-theme="dark"] .top-navbar,
        [data-theme="dark"] .custom-card, [data-bs-theme="dark"] .custom-card,
        [data-theme="dark"] .balance-card, [data-bs-theme="dark"] .balance-card,
        [data-theme="dark"] .mini-stat-card, [data-bs-theme="dark"] .mini-stat-card,
        [data-theme="dark"] .cart-sticky-panel, [data-bs-theme="dark"] .cart-sticky-panel,
        [data-theme="dark"] .product-card, [data-bs-theme="dark"] .product-card {
            background-color: #141722 !important;
            border-color: #222634 !important;
            color: #f3f4f8 !important;
        }
        [data-theme="dark"] .product-price-tag, [data-bs-theme="dark"] .product-price-tag,
        [data-theme="dark"] .balance-amount, [data-bs-theme="dark"] .balance-amount,
        [data-theme="dark"] .greeting-title, [data-bs-theme="dark"] .greeting-title {
            color: #f3f4f8 !important;
        }
        [data-theme="dark"] .table-custom td, [data-bs-theme="dark"] .table-custom td,
        [data-theme="dark"] .table-custom th, [data-bs-theme="dark"] .table-custom th {
            border-color: #222634 !important;
            color: #f3f4f8 !important;
        }
        [data-theme="dark"] .bg-white, [data-bs-theme="dark"] .bg-white {
            background-color: #141722 !important;
        }
        [data-theme="dark"] .bg-light, [data-bs-theme="dark"] .bg-light {
            background-color: #0e1017 !important;
        }
        [data-theme="dark"] .text-dark, [data-bs-theme="dark"] .text-dark {
            color: #f3f4f8 !important;
        }
    </style>
    <script>
        (function() {
            const savedTheme = localStorage.getItem('cc_theme') || 'light';
            document.documentElement.setAttribute('data-theme', savedTheme);
            document.documentElement.setAttribute('data-bs-theme', savedTheme);
        })();
    </script>
</head>
<body>

<!-- Left Slim Dock -->
<aside class="left-dock no-print">
    <div class="d-flex flex-column align-items-center">
        <!-- Theme toggle icon -->
        <button class="dock-icon theme-btn mb-4 border-0 bg-transparent text-secondary" id="themeToggleBtn" onclick="toggleAppTheme()" title="Ganti Tema (Gelap/Terang)" type="button">
            <i class="bi bi-brightness-high" id="themeToggleIcon"></i>
        </button>

        <!-- Navigation Dock Icons -->
        <a href="<?= url('/dashboard') ?>" class="dock-icon <?= $activeTab === 'overview' ? 'active' : '' ?>" title="Overview Dashboard">
            <i class="bi bi-grid-fill"></i>
        </a>
        <a href="<?= url('/pos') ?>" class="dock-icon <?= $activeTab === 'activity' ? 'active' : '' ?>" title="Kasir & Transaksi POS">
            <i class="bi bi-receipt-cutoff"></i>
        </a>
        <a href="<?= url('/manage/products') ?>" class="dock-icon <?= $activeTab === 'manage' ? 'active' : '' ?>" title="Manajemen & Master Data">
            <i class="bi bi-boxes"></i>
        </a>
        <a href="<?= url('/discounts') ?>" class="dock-icon <?= $activeTab === 'program' ? 'active' : '' ?>" title="Program Diskon Bertingkat">
            <i class="bi bi-tag-fill"></i>
        </a>
        <a href="<?= url('/reports') ?>" class="dock-icon <?= $activeTab === 'reports' ? 'active' : '' ?>" title="Laporan & Analitik">
            <i class="bi bi-bar-chart-line-fill"></i>
        </a>
        <?php if (Auth::isAdmin()): ?>
        <a href="<?= url('/users') ?>" class="dock-icon <?= $activeTab === 'account' ? 'active' : '' ?>" title="Manajemen Pengguna">
            <i class="bi bi-people-fill"></i>
        </a>
        <?php endif; ?>
    </div>

    <div class="d-flex flex-column align-items-center">
        <a href="javascript:void(0)" class="dock-icon" title="Bantuan & Dokumentasi" data-bs-toggle="modal" data-bs-target="#helpModal">
            <i class="bi bi-question-circle"></i>
        </a>
        <a href="<?= url('/logout') ?>" class="dock-icon text-danger" title="Keluar / Logout" onclick="return confirm('Apakah Anda yakin ingin logout?');">
            <i class="bi bi-box-arrow-right"></i>
        </a>
    </div>
</aside>

<!-- Main Wrapper -->
<div class="main-wrapper">
    <!-- Top Navbar Matching refrensi.png -->
    <header class="top-navbar d-flex align-items-center justify-content-between no-print">
        <!-- Logo -->
        <a href="<?= url('/dashboard') ?>" class="brand-logo">
            <div class="brand-icon">
                <i class="bi bi-watch"></i>
            </div>
            <div>
                <span class="brand-title">Finexy</span>
                <span class="badge bg-light text-dark ms-1" style="font-size: 0.7rem; font-weight: 600;">WATCH POS</span>
            </div>
        </a>

        <!-- Center Pill Navigation -->
        <nav class="nav-pills-custom">
            <a href="<?= url('/dashboard') ?>" class="nav-pill-item <?= $activeTab === 'overview' ? 'active' : '' ?>">Overview</a>
            <a href="<?= url('/pos') ?>" class="nav-pill-item <?= ($activeTab === 'activity' && str_contains($_SERVER['REQUEST_URI'] ?? '', '/pos')) ? 'active' : '' ?>">Kasir POS</a>
            <a href="<?= url('/transactions') ?>" class="nav-pill-item <?= ($activeTab === 'activity' && str_contains($_SERVER['REQUEST_URI'] ?? '', '/transactions')) ? 'active' : '' ?>">Activity</a>
            <a href="<?= url('/manage/products') ?>" class="nav-pill-item <?= $activeTab === 'manage' ? 'active' : '' ?>">Manage</a>
            <a href="<?= url('/discounts') ?>" class="nav-pill-item <?= $activeTab === 'program' ? 'active' : '' ?>">Program</a>
            <?php if (Auth::isAdmin()): ?>
            <a href="<?= url('/users') ?>" class="nav-pill-item <?= $activeTab === 'account' ? 'active' : '' ?>">Account</a>
            <?php endif; ?>
            <a href="<?= url('/reports') ?>" class="nav-pill-item <?= $activeTab === 'reports' ? 'active' : '' ?>">Reports</a>
        </nav>

        <!-- Right Quick Actions & Profile -->
        <div class="d-flex align-items-center gap-3">
            <a href="<?= url('/pos') ?>" class="btn btn-sm btn-dark-pill d-none d-lg-inline-flex align-items-center gap-2">
                <i class="bi bi-cart-plus"></i> Kasir Cepat
            </a>
            <button type="button" class="btn btn-light rounded-circle p-2 text-secondary border-0" title="Pencarian Cepat" data-bs-toggle="modal" data-bs-target="#quickSearchModal">
                <i class="bi bi-search"></i>
            </button>
            <div class="dropdown">
                <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle text-dark" data-bs-toggle="dropdown">
                    <div class="user-avatar me-2">
                        <?= strtoupper(substr($currentUser['full_name'] ?? $currentUser['username'] ?? 'U', 0, 1)) ?>
                    </div>
                    <div class="d-none d-md-block text-start me-1">
                        <div class="fw-bold" style="font-size: 0.88rem; line-height: 1.2;"><?= htmlspecialchars($currentUser['full_name'] ?? $currentUser['username']) ?></div>
                        <div class="text-muted" style="font-size: 0.75rem;"><?= htmlspecialchars($currentUser['email'] ?? '') ?></div>
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2 rounded-4 p-2">
                    <li class="px-3 py-2 border-bottom mb-2">
                        <span class="badge bg-dark"><?= strtoupper($currentUser['role'] ?? 'KASIR') ?></span>
                    </li>
                    <?php if (Auth::isAdmin()): ?>
                    <li><a class="dropdown-menu-item dropdown-item rounded-3 py-2" href="<?= url('/users') ?>"><i class="bi bi-people me-2"></i> Kelola User</a></li>
                    <?php endif; ?>
                    <li><a class="dropdown-menu-item dropdown-item rounded-3 py-2" href="<?= url('/reports') ?>"><i class="bi bi-file-earmark-text me-2"></i> Laporan</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-menu-item dropdown-item rounded-3 py-2 text-danger" href="<?= url('/logout') ?>"><i class="bi bi-box-arrow-right me-2"></i> Keluar</a></li>
                </ul>
            </div>
        </div>
    </header>

    <!-- Flash Messages -->
    <?php if ($success = Session::flash('success')): ?>
    <div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm border-0 d-flex align-items-center mb-4 no-print" role="alert">
        <i class="bi bi-check-circle-fill me-2 fs-5"></i>
        <div><?= htmlspecialchars($success) ?></div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>

    <?php if ($error = Session::flash('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show rounded-4 shadow-sm border-0 d-flex align-items-center mb-4 no-print" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
        <div><?= htmlspecialchars($error) ?></div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>

    <?php if ($warning = Session::flash('warning')): ?>
    <div class="alert alert-warning alert-dismissible fade show rounded-4 shadow-sm border-0 d-flex align-items-center mb-4 no-print" role="alert">
        <i class="bi bi-info-circle-fill me-2 fs-5"></i>
        <div><?= htmlspecialchars($warning) ?></div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>

    <!-- Main Dynamic Content -->
    <main>
        <?= $content ?>
    </main>
</div>

<!-- Modal Bantuan / Quick Help -->
<div class="modal fade" id="helpModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 p-3">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold"><i class="bi bi-info-circle text-primary me-2"></i> Panduan POS ChronoCraft</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-secondary small">Sistem POS Toko Jam Tangan dirancang dengan arsitektur OOP Native PHP & MySQL.</p>
                <ul class="list-group list-group-flush small">
                    <li class="list-group-item px-0"><strong>Diskon Bertingkat:</strong> Kasir dapat menambahkan beberapa diskon sekaligus (contoh: Diskon Event 10% + Diskon Member 5% + Potongan Kupon).</li>
                    <li class="list-group-item px-0"><strong>Pajak (PPN 10%):</strong> Pajak dihitung secara otomatis dari Dasar Pengenaan Pajak (Subtotal setelah seluruh diskon bertingkat).</li>
                    <li class="list-group-item px-0"><strong>Inventaris & Stok:</strong> Stok jam tangan otomatis berkurang begitu transaksi kasir selesai.</li>
                </ul>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-dark-pill" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Quick Search -->
<div class="modal fade" id="quickSearchModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 p-3">
            <div class="modal-header border-0 pb-0">
                <h6 class="modal-title fw-bold">Cari Jam Tangan / Transaksi</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="<?= url('/manage/products') ?>" method="GET">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 rounded-start-pill"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control border-start-0 rounded-end-pill py-2" placeholder="Ketik nama jam, brand, atau kode SKU..." autofocus>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap 5 Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Dark Mode Theme Handler -->
<script>
function applyThemeState(theme) {
    document.documentElement.setAttribute('data-theme', theme);
    document.documentElement.setAttribute('data-bs-theme', theme);
    if (document.body) {
        document.body.setAttribute('data-theme', theme);
        document.body.setAttribute('data-bs-theme', theme);
        if (theme === 'dark') {
            document.body.classList.add('dark-mode');
        } else {
            document.body.classList.remove('dark-mode');
        }
    }
    try {
        localStorage.setItem('cc_theme', theme);
    } catch (e) {}

    const icon = document.getElementById('themeToggleIcon');
    const btn = document.getElementById('themeToggleBtn');
    if (icon) {
        if (theme === 'dark') {
            icon.className = 'bi bi-moon-stars-fill text-warning';
            if (btn) btn.title = 'Beralih ke Mode Terang';
        } else {
            icon.className = 'bi bi-brightness-high text-secondary';
            if (btn) btn.title = 'Beralih ke Mode Gelap';
        }
    }
}

function toggleAppTheme() {
    const isDark = (document.documentElement.getAttribute('data-bs-theme') === 'dark') || 
                   (document.documentElement.getAttribute('data-theme') === 'dark') ||
                   (document.body && document.body.classList.contains('dark-mode'));
    const newTheme = isDark ? 'light' : 'dark';
    applyThemeState(newTheme);
}

// Inisialisasi icon saat DOM selesai dimuat
document.addEventListener('DOMContentLoaded', function() {
    const activeTheme = localStorage.getItem('cc_theme') || 'light';
    applyThemeState(activeTheme);

    const btn = document.getElementById('themeToggleBtn');
    if (btn) {
        btn.onclick = function(e) {
            e.preventDefault();
            toggleAppTheme();
        };
    }
});
</script>

</body>
</html>
