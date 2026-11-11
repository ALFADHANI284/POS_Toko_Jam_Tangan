<div class="custom-card mb-4 no-print">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h4 class="fw-bold text-dark mb-1">Laporan Penjualan & Keuangan Toko</h4>
            <span class="text-secondary small">Rekapitulasi omzet, diskon bertingkat, PPN 10%, dan performa produk jam tangan</span>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-dark-pill" onclick="window.print()">
                <i class="bi bi-printer me-1"></i> Cetak Laporan
            </button>
        </div>
    </div>

    <!-- Date Range Filter -->
    <form action="<?= url('/reports') ?>" method="GET" class="row g-2 align-items-end mt-3 pt-3 border-top">
        <div class="col-md-3">
            <label class="form-label small fw-bold text-secondary mb-1">Tanggal Mulai</label>
            <input type="date" name="start_date" class="form-control form-control-sm rounded-pill" value="<?= htmlspecialchars($startDate) ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-bold text-secondary mb-1">Tanggal Akhir</label>
            <input type="date" name="end_date" class="form-control form-control-sm rounded-pill" value="<?= htmlspecialchars($endDate) ?>">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-light-pill w-100 py-1">Terapkan Filter</button>
        </div>
    </form>
</div>

<!-- 4 Financial Summary Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-3 col-6">
        <div class="mini-stat-card">
            <span class="stat-label">Total Omzet Penjualan</span>
            <div class="stat-value text-dark" style="font-size: 1.45rem;">
                Rp <?= number_format($summary['total_grand'], 0, ',', '.') ?>
            </div>
            <span class="badge bg-success-subtle text-success small">Bersih Diterima</span>
        </div>
    </div>

    <div class="col-md-3 col-6">
        <div class="mini-stat-card">
            <span class="stat-label">Total Diskon Diberikan</span>
            <div class="stat-value text-primary" style="font-size: 1.45rem;">
                Rp <?= number_format($summary['total_discount'], 0, ',', '.') ?>
            </div>
            <span class="text-secondary small">Diskon bertingkat</span>
        </div>
    </div>

    <div class="col-md-3 col-6">
        <div class="mini-stat-card">
            <span class="stat-label">Total Pajak (PPN 10%)</span>
            <div class="stat-value text-dark" style="font-size: 1.45rem;">
                Rp <?= number_format($summary['total_tax'], 0, ',', '.') ?>
            </div>
            <span class="badge bg-light text-secondary border small">10% DPP</span>
        </div>
    </div>

    <div class="col-md-3 col-6">
        <div class="mini-stat-card">
            <span class="stat-label">Volume Transaksi</span>
            <div class="stat-value text-dark" style="font-size: 1.45rem;">
                <?= $summary['total_orders'] ?> Transaksi
            </div>
            <span class="text-secondary small">Status Completed</span>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Top Selling Watch Models -->
    <div class="col-lg-7">
        <div class="custom-card h-100">
            <h5 class="fw-bold text-dark mb-3">Produk Jam Tangan Terlaris</h5>
            <div class="table-responsive table-scroll-container" style="max-height: 340px;">
                <table class="table table-custom">
                    <thead>
                        <tr>
                            <th>Model Jam Tangan</th>
                            <th>Terjual</th>
                            <th>Total Penjualan</th>
                            <th>Estimasi Margin</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($topProducts)): ?>
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">Belum ada data penjualan pada periode ini.</td>
                        </tr>
                        <?php else: ?>
                            <?php foreach ($topProducts as $tp): ?>
                            <tr>
                                <td>
                                    <div class="fw-bold text-dark"><?= htmlspecialchars($tp['product_name']) ?></div>
                                    <span class="badge bg-light text-secondary font-monospace" style="font-size: 0.68rem;"><?= htmlspecialchars($tp['product_code']) ?></span>
                                </td>
                                <td>
                                    <span class="badge bg-primary rounded-pill px-2"><?= $tp['total_qty_sold'] ?> unit</span>
                                </td>
                                <td class="fw-bold text-dark">
                                    Rp <?= number_format($tp['total_sales'], 0, ',', '.') ?>
                                </td>
                                <td class="text-success fw-bold small">
                                    +Rp <?= number_format($tp['estimated_profit'], 0, ',', '.') ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Payment Breakdown -->
    <div class="col-lg-5">
        <div class="custom-card h-100">
            <h5 class="fw-bold text-dark mb-3">Distribusi Metode Pembayaran</h5>
            <div class="table-responsive table-scroll-container" style="max-height: 340px;">
                <table class="table table-custom">
                    <thead>
                        <tr>
                            <th>Metode</th>
                            <th>Jumlah</th>
                            <th>Total Dana</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($paymentMethods)): ?>
                        <tr>
                            <td colspan="3" class="text-center py-4 text-muted">Belum ada data.</td>
                        </tr>
                        <?php else: ?>
                            <?php foreach ($paymentMethods as $pm): ?>
                            <tr>
                                <td>
                                    <span class="badge bg-dark text-uppercase px-2"><?= $pm['payment_method'] ?></span>
                                </td>
                                <td class="small text-secondary"><?= $pm['count'] ?> transaksi</td>
                                <td class="fw-bold text-dark">
                                    Rp <?= number_format($pm['total'], 0, ',', '.') ?>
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
