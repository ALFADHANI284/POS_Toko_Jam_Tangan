<div class="custom-card">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h4 class="fw-bold text-dark mb-1">Riwayat Transaksi Penjualan</h4>
            <span class="text-secondary small">Daftar seluruh aktivitas transaksi kasir toko jam tangan</span>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= url('/pos') ?>" class="btn btn-dark-pill">
                <i class="bi bi-cart-plus me-1"></i> Buka Kasir POS
            </a>
        </div>
    </div>

    <!-- Search & Filter Form -->
    <form action="<?= url('/transactions') ?>" method="GET" class="row g-2 mb-4">
        <div class="col-md-5">
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0 rounded-start-pill"><i class="bi bi-search text-muted"></i></span>
                <input type="text" name="search" class="form-control border-start-0 rounded-end-pill py-2" placeholder="Cari nomor invoice, pelanggan, atau kasir..." value="<?= htmlspecialchars($search ?? '') ?>">
            </div>
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select rounded-pill py-2" onchange="this.form.submit()">
                <option value="">Semua Status Transaksi</option>
                <option value="completed" <?= ($status ?? '') === 'completed' ? 'selected' : '' ?>>Completed</option>
                <option value="cancelled" <?= ($status ?? '') === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-light-pill w-100 py-2">Filter</button>
        </div>
        <?php if (!empty($search) || !empty($status)): ?>
        <div class="col-md-2">
            <a href="<?= url('/transactions') ?>" class="btn btn-outline-secondary rounded-pill w-100 py-2">Reset</a>
        </div>
        <?php endif; ?>
    </form>

    <!-- Table -->
    <div class="table-responsive table-scroll-container table-scroll-manage">
        <table class="table table-custom">
            <thead>
                <tr>
                    <th>Invoice</th>
                    <th>Tanggal & Waktu</th>
                    <th>Kasir</th>
                    <th>Pelanggan</th>
                    <th>Jam Tangan Dibeli</th>
                    <th>Metode</th>
                    <th>Grand Total</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($transactions)): ?>
                <tr>
                    <td colspan="9" class="text-center py-5 text-muted">Tidak ada riwayat transaksi ditemukan.</td>
                </tr>
                <?php else: ?>
                    <?php foreach ($transactions as $tx): ?>
                    <tr>
                        <td class="fw-bold">
                            <a href="<?= url('/transactions/receipt/' . $tx['id']) ?>" class="text-dark text-decoration-none hover-primary">
                                <?= htmlspecialchars($tx['invoice_no']) ?>
                            </a>
                        </td>
                        <td class="text-secondary small">
                            <?= date('d M Y, H:i', strtotime($tx['created_at'])) ?>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border"><?= htmlspecialchars($tx['cashier_fullname'] ?? $tx['cashier_name']) ?></span>
                        </td>
                        <td>
                            <?= htmlspecialchars($tx['customer_name'] ?? 'Umum') ?>
                            <?php if (!empty($tx['member_tier']) && $tx['member_tier'] !== 'Regular'): ?>
                                <span class="badge bg-warning-subtle text-warning-emphasis" style="font-size: 0.65rem;"><?= $tx['member_tier'] ?></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="text-truncate" style="max-width: 220px;" title="<?= htmlspecialchars($tx['item_names'] ?? '') ?>">
                                <?= htmlspecialchars($tx['item_names'] ?? '-') ?>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark text-uppercase border"><?= $tx['payment_method'] ?></span>
                        </td>
                        <td class="fw-bold text-dark">
                            Rp <?= number_format($tx['grand_total'], 0, ',', '.') ?>
                        </td>
                        <td>
                            <span class="status-badge <?= $tx['status'] ?>">
                                <span class="status-dot"></span>
                                <?= ucfirst($tx['status']) ?>
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="<?= url('/transactions/receipt/' . $tx['id']) ?>" class="btn btn-sm btn-light-pill py-1 px-3" title="Cetak Nota">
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
