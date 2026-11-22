<?php
$currentManageSection = $manage_section ?? '';
if (empty($currentManageSection)) {
    $uri = $_SERVER['REQUEST_URI'] ?? '';
    if (str_contains($uri, 'categories')) {
        $currentManageSection = 'categories';
    } elseif (str_contains($uri, 'brands')) {
        $currentManageSection = 'brands';
    } elseif (str_contains($uri, 'customers')) {
        $currentManageSection = 'customers';
    } else {
        $currentManageSection = 'products';
    }
}
?>

<div class="custom-card mb-4 p-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-circle bg-dark text-white d-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                <i class="bi bi-boxes fs-5"></i>
            </div>
            <div>
                <h5 class="fw-bold text-dark mb-0">Manajemen & Master Data</h5>
                <span class="text-secondary small">Katalog jam tangan, kategori, brand, dan data member pelanggan</span>
            </div>
        </div>

        <!-- Sub Nav Pills for Manage -->
        <div class="nav-pills-custom">
            <a href="<?= url('/manage/products') ?>" class="nav-pill-item <?= $currentManageSection === 'products' ? 'active' : '' ?>">
                <i class="bi bi-watch me-1"></i> Jam Tangan
            </a>
            <a href="<?= url('/manage/categories') ?>" class="nav-pill-item <?= $currentManageSection === 'categories' ? 'active' : '' ?>">
                <i class="bi bi-folder2 me-1"></i> Kategori
            </a>
            <a href="<?= url('/manage/brands') ?>" class="nav-pill-item <?= $currentManageSection === 'brands' ? 'active' : '' ?>">
                <i class="bi bi-award me-1"></i> Brand
            </a>
            <a href="<?= url('/manage/customers') ?>" class="nav-pill-item <?= $currentManageSection === 'customers' ? 'active' : '' ?>">
                <i class="bi bi-people me-1"></i> Pelanggan / Member
            </a>
        </div>
    </div>
</div>
