<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <!-- Success Alert Banner -->
        <div class="alert alert-success d-flex align-items-center gap-2 rounded-4 border-0 py-2 px-3 mb-3 shadow-sm no-print">
            <i class="bi bi-check-circle-fill fs-5 text-success"></i>
            <div>
                <strong>Transaksi Berhasil Diselesaikan!</strong>
                <span class="small d-block text-secondary">Struk pembayaran resmi siap dicetak atau disimpan.</span>
            </div>
        </div>

        <!-- Action Buttons (Hidden when printing) -->
        <div class="d-flex justify-content-between align-items-center mb-3 no-print">
            <a href="<?= url('/pos') ?>" class="btn btn-sm btn-light-pill">
                <i class="bi bi-arrow-left"></i> Kasir Baru
            </a>
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-sm btn-dark-pill" onclick="window.print()">
                    <i class="bi bi-printer me-1"></i> Cetak Struk
                </button>
                <a href="<?= url('/transactions') ?>" class="btn btn-sm btn-light-pill">
                    Riwayat
                </a>
            </div>
        </div>

        <!-- Receipt Card Container -->
        <div class="custom-card receipt-container p-4 font-monospace" style="background: #ffffff; border: 1px dashed #cbd5e1;">
            <!-- Header Toko Jam Tangan -->
            <div class="text-center mb-3">
                <div class="d-flex align-items-center justify-content-center gap-2 mb-1">
                    <i class="bi bi-watch fs-4"></i>
                    <h5 class="fw-bold mb-0 text-dark">CHRONOCRAFT POS</h5>
                </div>
                <div class="small text-secondary">Butik Jam Tangan Original & Presisi</div>
                <div class="small text-secondary" style="font-size: 0.75rem;">Jl. Boulevard Artha No. 12, Jakarta • 0812-3456-7890</div>
            </div>

            <div class="border-top border-bottom py-2 my-2 small">
                <div class="d-flex justify-content-between">
                    <span>No. Invoice:</span>
                    <strong class="text-dark"><?= htmlspecialchars($transaction['invoice_no']) ?></strong>
                </div>
                <div class="d-flex justify-content-between">
                    <span>Tanggal:</span>
                    <span><?= date('d/m/Y H:i:s', strtotime($transaction['created_at'])) ?></span>
                </div>
                <div class="d-flex justify-content-between">
                    <span>Kasir:</span>
                    <span><?= htmlspecialchars($transaction['cashier_name'] ?? $transaction['cashier_username']) ?></span>
                </div>
                <div class="d-flex justify-content-between">
                    <span>Pelanggan:</span>
                    <span><?= htmlspecialchars($transaction['customer_name'] ?? 'Umum') ?> <?= !empty($transaction['member_tier']) ? '(' . $transaction['member_tier'] . ')' : '' ?></span>
                </div>
            </div>

            <!-- Items List -->
            <div class="py-2 border-bottom">
                <div class="fw-bold small mb-2 text-dark">RINCIAN PRODUK:</div>
                <?php foreach ($transaction['items'] as $item): ?>
                <div class="mb-2 small">
                    <div class="fw-bold text-dark"><?= htmlspecialchars($item['product_name']) ?></div>
                    <div class="d-flex justify-content-between text-secondary">
                        <span><?= $item['quantity'] ?> x Rp <?= number_format($item['price'], 0, ',', '.') ?></span>
                        <span class="text-dark fw-semibold">Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Totals & Multi-tier Discounts Breakdown -->
            <div class="py-2 border-bottom small">
                <div class="d-flex justify-content-between mb-1">
                    <span>Subtotal Produk:</span>
                    <span>Rp <?= number_format($transaction['subtotal'], 0, ',', '.') ?></span>
                </div>

                <!-- Diskon Bertingkat -->
                <?php if (!empty($transaction['discounts'])): ?>
                <div class="my-1 py-1 bg-light px-2 rounded">
                    <div class="fw-bold text-primary" style="font-size: 0.75rem;">DISKON BERTINGKAT:</div>
                    <?php foreach ($transaction['discounts'] as $disc): ?>
                    <div class="d-flex justify-content-between text-primary" style="font-size: 0.75rem;">
                        <span>- [Tingkat <?= $disc['step_order'] ?>] <?= htmlspecialchars($disc['discount_name']) ?>:</span>
                        <span>-Rp <?= number_format($disc['calculated_amount'], 0, ',', '.') ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <div class="d-flex justify-content-between mb-1">
                    <span>Dasar Pengenaan Pajak (DPP):</span>
                    <span>Rp <?= number_format($transaction['taxable_amount'], 0, ',', '.') ?></span>
                </div>

                <div class="d-flex justify-content-between mb-1">
                    <span>PPN (<?= (float)$transaction['tax_percent'] ?>%):</span>
                    <span>Rp <?= number_format($transaction['tax_amount'], 0, ',', '.') ?></span>
                </div>

                <div class="d-flex justify-content-between fw-bold text-dark fs-6 pt-2 border-top">
                    <span>GRAND TOTAL:</span>
                    <span>Rp <?= number_format($transaction['grand_total'], 0, ',', '.') ?></span>
                </div>
            </div>

            <!-- Payment Details -->
            <div class="py-2 small">
                <div class="d-flex justify-content-between">
                    <span>Metode Pembayaran:</span>
                    <span class="text-uppercase fw-bold"><?= $transaction['payment_method'] ?></span>
                </div>
                <div class="d-flex justify-content-between">
                    <span>Nominal Diterima:</span>
                    <span>Rp <?= number_format($transaction['cash_received'], 0, ',', '.') ?></span>
                </div>
                <div class="d-flex justify-content-between fw-bold text-success">
                    <span>Kembalian:</span>
                    <span>Rp <?= number_format($transaction['change_amount'], 0, ',', '.') ?></span>
                </div>
            </div>

            <!-- Footer Message -->
            <div class="text-center mt-3 pt-3 border-top small text-secondary">
                <div class="fw-bold text-dark mb-1">
                    <i class="bi bi-heart-fill text-danger me-1"></i> Terima kasih atas kunjungan Anda!
                </div>
                <p class="mb-1" style="font-size: 0.78rem;">Selamat menikmati jam tangan istimewa pilihan Anda.</p>
                <p class="mb-0 text-muted" style="font-size: 0.72rem;">Produk 100% Original & Bergaransi Resmi. Simpan struk ini sebagai bukti klaim garansi.</p>
            </div>
        </div>
    </div>
</div>
