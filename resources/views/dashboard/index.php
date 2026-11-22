<?php
// Dashboard Overview View - Matching refrensi.png perfectly
?>
<div class="row g-4">
    <!-- Greeting Section -->
    <div class="col-12">
        <h1 class="greeting-title">
            Good morning, <?= htmlspecialchars($user['full_name'] ?? $user['username'] ?? 'Sajibur') ?>
        </h1>
        <p class="greeting-subtitle">Stay on top of your tasks, monitor progress, and track status.</p>
    </div>

    <!-- Left Column: Total Balance, Wallets, Monthly Target, Credit Cards -->
    <div class="col-xl-4 col-lg-5">
        <!-- Total Balance Card -->
        <div class="custom-card balance-card">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="text-secondary fw-semibold small">Total Balance</span>
                <span class="badge bg-light text-dark rounded-pill px-2 py-1 small border">
                    <i class="bi bi-currency-exchange me-1"></i> IDR (Rp)
                </span>
            </div>
            <div class="balance-amount">
                Rp <?= number_format($metrics['total_revenue'], 0, ',', '.') ?>
            </div>
            <div class="mb-4">
                <span class="badge-growth <?= $metrics['growth_percent'] < 0 ? 'negative' : '' ?>">
                    <i class="bi <?= $metrics['growth_percent'] >= 0 ? 'bi-arrow-up-short' : 'bi-arrow-down-short' ?>"></i>
                    <?= abs($metrics['growth_percent']) ?>% than last month
                </span>
            </div>

            <!-- Quick Action Buttons -->
            <div class="d-flex gap-2">
                <a href="<?= url('/pos') ?>" class="btn btn-dark-pill flex-fill text-center d-flex align-items-center justify-content-center gap-2">
                    <i class="bi bi-arrow-left-right"></i> Kasir POS
                </a>
                <a href="<?= url('/manage/products/create') ?>" class="btn btn-light-pill flex-fill text-center d-flex align-items-center justify-content-center gap-2">
                    <i class="bi bi-plus-lg"></i> Jam Tangan
                </a>
            </div>

            <!-- Wallets / Payment Recap -->
            <div class="mt-4 pt-3 border-top">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="fw-bold small text-dark">Wallets | Total <?= count($metrics['payment_breakdown'] ?? []) ?> Saldo</span>
                    <a href="<?= url('/reports') ?>" class="text-decoration-none small text-secondary">Rincian <i class="bi bi-chevron-right"></i></a>
                </div>
                <div class="row g-2">
                    <?php 
                    $icons = ['cash' => 'bi-cash-coin', 'qris' => 'bi-qr-code', 'transfer' => 'bi-bank', 'debit' => 'bi-credit-card'];
                    foreach ($metrics['payment_breakdown'] as $pm): 
                    ?>
                    <div class="col-4">
                        <div class="p-2 rounded-3 bg-light text-center border">
                            <i class="bi <?= $icons[$pm['payment_method']] ?? 'bi-wallet2' ?> text-primary fs-5"></i>
                            <div class="text-uppercase fw-bold text-muted mt-1" style="font-size: 0.68rem;"><?= $pm['payment_method'] ?></div>
                            <div class="fw-bold text-dark mt-1" style="font-size: 0.75rem;">
                                Rp <?= number_format($pm['total'], 0, ',', '.') ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Monthly Target / Spending Limit -->
        <div class="custom-card">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="fw-bold text-dark small">Target Penjualan Bulanan</span>
                <span class="badge bg-primary-subtle text-primary rounded-pill small">Aktif</span>
            </div>
            <?php 
            $monthlyTarget = 30000000; // Rp 30.000.000
            $progressPercent = min(100, round(($metrics['current_month_revenue'] / $monthlyTarget) * 100));
            ?>
            <div class="progress my-3" style="height: 10px; border-radius: 10px; background-color: #f1f3f7;">
                <div class="progress-bar" role="progressbar" style="width: <?= $progressPercent ?>%; background-color: var(--accent-orange); border-radius: 10px;" aria-valuenow="<?= $progressPercent ?>" aria-valuemin="0" aria-valuemax="100"></div>
            </div>
            <div class="d-flex justify-content-between text-secondary small fw-medium">
                <span>Rp <?= number_format($metrics['current_month_revenue'], 0, ',', '.') ?> tercapai</span>
                <span>Rp <?= number_format($monthlyTarget, 0, ',', '.') ?></span>
            </div>
        </div>

        <!-- Inventaris Menipis / Low Stock Alert Card -->
        <div class="custom-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="fw-bold text-dark small"><i class="bi bi-exclamation-triangle-fill text-warning me-1"></i> Stok Jam Menipis</span>
                <span class="badge bg-danger-subtle text-danger rounded-pill"><?= $metrics['low_stock_count'] ?> Item</span>
            </div>
            <?php if (empty($lowStockProducts)): ?>
                <p class="text-muted small mb-0">Semua stok jam tangan masih dalam batas aman.</p>
            <?php else: ?>
                <div class="list-group list-group-flush">
                    <?php foreach ($lowStockProducts as $lowItem): ?>
                    <div class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center border-bottom-0">
                        <div>
                            <div class="fw-bold text-dark small"><?= htmlspecialchars($lowItem['name']) ?></div>
                            <div class="text-muted" style="font-size: 0.72rem;"><?= htmlspecialchars($lowItem['brand_name']) ?> • Sisa: <strong class="text-danger"><?= $lowItem['stock'] ?> unit</strong></div>
                        </div>
                        <a href="<?= url('/manage/products/edit/' . $lowItem['id']) ?>" class="btn btn-sm btn-light rounded-pill px-2 py-1" style="font-size: 0.75rem;">Restock</a>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Center & Right Columns -->
    <div class="col-xl-8 col-lg-7">
        <div class="row g-4">
            <!-- 4 Metric Stat Cards (2x2 Grid) -->
            <div class="col-md-6 col-12">
                <div class="gradient-stat-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="stat-label">Total Earnings</span>
                        <i class="bi bi-wallet-fill fs-5 text-white-50"></i>
                    </div>
                    <div class="stat-value">
                        Rp <?= number_format($metrics['total_revenue'], 0, ',', '.') ?>
                    </div>
                    <div class="stat-badge">
                        <i class="bi bi-arrow-up-short"></i> <?= $metrics['growth_percent'] ?>% This month
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-12">
                <div class="mini-stat-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="stat-label">Total Orders</span>
                        <i class="bi bi-bag-check-fill fs-5 text-secondary"></i>
                    </div>
                    <div class="stat-value">
                        <?= $metrics['total_orders'] ?> Transaksi
                    </div>
                    <div class="badge-growth">
                        <i class="bi bi-graph-up-arrow"></i> Terverifikasi kasir
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-12">
                <div class="mini-stat-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="stat-label">Koleksi Jam Tangan</span>
                        <i class="bi bi-watch fs-5 text-secondary"></i>
                    </div>
                    <div class="stat-value">
                        <?= $metrics['total_products'] ?> Model
                    </div>
                    <div class="text-secondary small">
                        Total fisik: <?= $metrics['total_stock'] ?> unit
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-12">
                <div class="mini-stat-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="stat-label">Total Diskon Diberikan</span>
                        <i class="bi bi-percent fs-5 text-secondary"></i>
                    </div>
                    <div class="stat-value">
                        Rp <?= number_format($metrics['total_discount'], 0, ',', '.') ?>
                    </div>
                    <div class="text-muted small">
                        Diskon bertingkat & voucher
                    </div>
                </div>
            </div>

            <!-- Total Income Bar Chart Card Matching refrensi.png -->
            <div class="col-12">
                <div class="custom-card">
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                        <div>
                            <h5 class="fw-bold text-dark mb-1">Total Income</h5>
                            <span class="text-muted small">View your income in a certain period of time</span>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <div class="d-flex align-items-center gap-1 small text-secondary">
                                <span style="display:inline-block; width:10px; height:10px; background:#1e1e2d; border-radius:3px;"></span>
                                <span>Penjualan</span>
                            </div>
                            <div class="d-flex align-items-center gap-1 small text-secondary">
                                <span style="display:inline-block; width:10px; height:10px; background:#ff603e; border-radius:3px;"></span>
                                <span>Pajak (10%)</span>
                            </div>
                        </div>
                    </div>
                    <div style="height: 180px; position: relative;">
                        <canvas id="incomeBarChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Recent Activities Data Table Matching refrensi.png -->
            <div class="col-12">
                <div class="custom-card">
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                        <h5 class="fw-bold text-dark mb-0">Recent Activities</h5>
                        <div class="d-flex align-items-center gap-2">
                            <form action="<?= url('/dashboard') ?>" method="GET" class="d-flex align-items-center gap-2">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-white border-end-0 rounded-start-pill"><i class="bi bi-search"></i></span>
                                    <input type="text" name="search" class="form-control border-start-0 rounded-end-pill" placeholder="Cari invoice/pelanggan..." value="<?= htmlspecialchars($search ?? '') ?>">
                                </div>
                                <select name="status" class="form-select form-select-sm rounded-pill" onchange="this.form.submit()">
                                    <option value="">Semua Status</option>
                                    <option value="completed" <?= ($status ?? '') === 'completed' ? 'selected' : '' ?>>Completed</option>
                                    <option value="cancelled" <?= ($status ?? '') === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                                </select>
                            </form>
                        </div>
                    </div>

                    <div class="table-responsive table-scroll-container table-scroll-dashboard">
                        <table class="table table-custom">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Activity / Jam Tangan</th>
                                    <th>Price</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($recentTransactions)): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">Belum ada aktivitas transaksi.</td>
                                </tr>
                                <?php else: ?>
                                    <?php foreach ($recentTransactions as $tx): ?>
                                    <tr>
                                        <td class="fw-bold text-dark">
                                            <a href="<?= url('/transactions/receipt/' . $tx['id']) ?>" class="text-dark text-decoration-none hover-primary">
                                                <?= htmlspecialchars($tx['invoice_no']) ?>
                                            </a>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="p-1 rounded-2 bg-light text-primary">
                                                    <i class="bi bi-watch"></i>
                                                </div>
                                                <div class="text-truncate" style="max-width: 200px;" title="<?= htmlspecialchars($tx['item_names'] ?? 'Pembelian Jam') ?>">
                                                    <?= htmlspecialchars($tx['item_names'] ?? 'Pembelian Jam') ?>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="fw-bold">
                                            Rp <?= number_format($tx['grand_total'], 0, ',', '.') ?>
                                        </td>
                                        <td>
                                            <span class="status-badge <?= $tx['status'] ?>">
                                                <span class="status-dot"></span>
                                                <?= ucfirst($tx['status']) ?>
                                            </span>
                                        </td>
                                        <td class="text-secondary small">
                                            <?= date('d M, Y H:i', strtotime($tx['created_at'])) ?>
                                        </td>
                                        <td class="text-end">
                                            <a href="<?= url('/transactions/receipt/' . $tx['id']) ?>" class="btn btn-sm btn-light-pill py-1 px-3" title="Lihat Struk">
                                                <i class="bi bi-printer"></i> Nota
                                            </a>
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
    </div>
</div>

<!-- Chart.js Setup matching refrensi.png bar chart -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('incomeBarChart').getContext('2d');
    
    // Sample labels for months
    const labels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    // Realistic dummy series plus real dynamic totals
    const salesData = [12000000, 19000000, 15000000, 22000000, 28000000, 31000000, 25000000, 27000000, 29000000, 34000000, <?= $metrics['current_month_revenue'] ?: 18000000 ?>, 24000000];
    const taxData = salesData.map(v => Math.round(v * 0.10));

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Penjualan',
                    data: salesData,
                    backgroundColor: '#1e1e2d',
                    borderRadius: 6,
                    barPercentage: 0.6,
                    categoryPercentage: 0.7,
                },
                {
                    label: 'Pajak (10%)',
                    data: taxData,
                    backgroundColor: '#ff603e',
                    borderRadius: 6,
                    barPercentage: 0.6,
                    categoryPercentage: 0.7,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ': Rp ' + context.raw.toLocaleString('id-ID');
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { color: '#8c9097', font: { family: 'Inter', size: 11 } }
                },
                y: {
                    grid: { color: '#f0f1f5' },
                    ticks: {
                        color: '#8c9097',
                        font: { family: 'Inter', size: 11 },
                        callback: function(value) {
                            return (value / 1000000) + 'M';
                        }
                    }
                }
            }
        }
    });
});
</script>
