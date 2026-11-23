<?php
use App\Core\Session;
?>

<div class="row g-4">
    <!-- Quick Guide Banner -->
    <div class="col-12 mb-0">
        <div class="alert alert-primary py-2 px-3 rounded-4 border-0 small d-flex align-items-center justify-content-between mb-0 shadow-sm">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-lightbulb-fill text-warning fs-5"></i>
                <div>
                    <strong>Cara Transaksi Kasir:</strong> 
                    <span class="text-secondary">1. Klik jam tangan di katalog &rarr; 2. Klik promo diskon bertingkat di bawah &rarr; 3. Masukkan uang diterima & Cetak Struk!</span>
                </div>
            </div>
            <span class="badge bg-white text-dark border d-none d-md-inline-block">Kasir Aktif</span>
        </div>
    </div>

    <!-- Left Column: Product Catalog Grid -->
    <div class="col-xl-7 col-lg-6">
        <div class="custom-card mb-3 p-3">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                <div class="flex-grow-1" style="max-width: 400px;">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 rounded-start-pill"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" id="posSearchInput" class="form-control border-start-0 rounded-end-pill py-2" placeholder="Cari nama jam, brand, atau kode SKU...">
                    </div>
                </div>
                <div class="text-secondary small fw-medium">
                    Menampilkan <strong class="text-dark"><?= count($products) ?></strong> Koleksi Jam Tangan
                </div>
            </div>

            <!-- Category Filter Pills -->
            <div class="d-flex gap-2 overflow-auto pb-1" style="white-space: nowrap;">
                <button type="button" class="btn btn-sm btn-dark-pill cat-pill active" data-category-id="">Semua Kategori</button>
                <?php foreach ($categories as $cat): ?>
                <button type="button" class="btn btn-sm btn-light-pill cat-pill" data-category-id="<?= $cat['id'] ?>">
                    <?= htmlspecialchars($cat['name']) ?>
                </button>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Products Grid with Scrollbar -->
        <div class="row g-3 table-scroll-catalog" id="posProductGrid">
            <?php foreach ($products as $p): ?>
            <div class="col-md-6 col-sm-6 col-12 product-card-col" 
                 data-id="<?= $p['id'] ?>" 
                 data-name="<?= htmlspecialchars($p['name']) ?>" 
                 data-brand="<?= htmlspecialchars($p['brand_name']) ?>" 
                 data-category="<?= $p['category_id'] ?>" 
                 data-code="<?= htmlspecialchars($p['code']) ?>">
                <div class="product-card" data-id="<?= $p['id'] ?>">
                    <div>
                        <!-- Watch Real Image Preview -->
                        <div class="position-relative mb-2 rounded-3 overflow-hidden bg-light border text-center" style="height: 125px;">
                            <?php if (!empty($p['image'])): ?>
                                <img src="<?= url('uploads/products/' . htmlspecialchars($p['image'])) ?>" 
                                     alt="<?= htmlspecialchars($p['name']) ?>" 
                                     class="w-100 h-100" style="object-fit: cover;">
                            <?php else: ?>
                                <div class="d-flex align-items-center justify-content-center h-100 text-muted">
                                    <i class="bi bi-watch fs-1 opacity-50"></i>
                                </div>
                            <?php endif; ?>
                            <span class="product-badge-brand position-absolute top-0 start-0 m-2 shadow-sm"><?= htmlspecialchars($p['brand_name']) ?></span>
                            <?php if ($p['stock'] > 5): ?>
                                <span class="badge bg-success position-absolute top-0 end-0 m-2 rounded-pill shadow-sm" style="font-size: 0.68rem;">Stok: <?= $p['stock'] ?></span>
                            <?php elseif ($p['stock'] > 0): ?>
                                <span class="badge bg-warning text-dark position-absolute top-0 end-0 m-2 rounded-pill shadow-sm" style="font-size: 0.68rem;">Sisa: <?= $p['stock'] ?></span>
                            <?php else: ?>
                                <span class="badge bg-danger position-absolute top-0 end-0 m-2 rounded-pill shadow-sm" style="font-size: 0.68rem;">Habis</span>
                            <?php endif; ?>
                        </div>

                        <h6 class="fw-bold text-dark mb-1 text-truncate" style="font-size: 0.92rem; line-height: 1.3;" title="<?= htmlspecialchars($p['name']) ?>">
                            <?= htmlspecialchars($p['name']) ?>
                        </h6>
                        <div class="text-muted mb-2" style="font-size: 0.74rem;">
                            <?= htmlspecialchars($p['category_name']) ?> • <?= htmlspecialchars($p['movement_type']) ?>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-2 pt-2 border-top">
                        <div class="product-price-tag" style="font-size: 1rem;">
                            Rp <?= number_format($p['selling_price'], 0, ',', '.') ?>
                        </div>
                        <button type="button" class="btn btn-sm btn-dark-pill btn-add-product px-3" <?= $p['stock'] <= 0 ? 'disabled' : '' ?>>
                            <i class="bi bi-plus-lg me-1"></i> Tambah
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Right Column: Cart, Tiered Discounts & Checkout Panel -->
    <div class="col-xl-5 col-lg-6">
        <div class="cart-sticky-panel">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                <div class="d-flex align-items-center gap-2">
                    <div class="p-2 rounded-3 bg-dark text-white">
                        <i class="bi bi-cart3"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-0 text-dark">Keranjang Kasir</h5>
                        <span class="text-muted" style="font-size: 0.75rem;">Point of Sale Toko Jam Tangan</span>
                    </div>
                </div>
                <button type="button" class="btn btn-sm text-danger" id="btnClearCart" title="Kosongkan Keranjang">
                    <i class="bi bi-trash"></i> Reset
                </button>
            </div>

            <!-- Customer Selector (Pelanggan / Member Toko) -->
            <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label class="form-label small fw-bold text-secondary mb-0">Pelanggan / Member</label>
                    <button type="button" class="btn btn-sm btn-outline-dark rounded-pill px-2 py-0" style="font-size: 0.72rem;" data-bs-toggle="modal" data-bs-target="#addMemberModal">
                        <i class="bi bi-person-plus-fill me-1"></i> + Member Baru
                    </button>
                </div>
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-person"></i></span>
                    <select id="selectCustomer" class="form-select border-start-0">
                        <option value="">-- Umum / Walk-in Customer --</option>
                        <?php foreach ($customers as $c): ?>
                        <option value="<?= $c['id'] ?>">
                            <?= htmlspecialchars($c['name']) ?> (<?= $c['member_tier'] ?>) - <?= htmlspecialchars($c['phone'] ?? '-') ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <!-- Input nama manual jika memilih pelanggan Umum -->
                <div id="walkInCustomerWrapper" class="mt-2">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light text-secondary border-end-0"><i class="bi bi-pencil-square"></i></span>
                        <input type="text" id="inputWalkInName" class="form-control border-start-0" placeholder="Ketik nama pelanggan umum (misal: Budi Santoso)...">
                    </div>
                    <div class="text-muted" style="font-size: 0.7rem; padding-left: 2px;">
                        *Nama ini akan tersimpan dan dicetak pada struk belanja pelanggan umum.
                    </div>
                </div>
            </div>

            <!-- Cart Items List Container -->
            <div id="cartItemsContainer" style="max-height: 240px; overflow-y: auto;" class="mb-3">
                <!-- Rendered dynamically by JS -->
            </div>

            <!-- Financial Calculation Section -->
            <div class="bg-light p-3 rounded-4 mb-3 border">
                <!-- Subtotal -->
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-secondary small fw-medium">Subtotal Produk</span>
                    <span class="fw-bold text-dark" id="calcSubtotal">Rp 0</span>
                </div>

                <!-- Diskon Bertingkat Section -->
                <div class="my-2 pt-2 border-top">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-bold text-dark small">
                            <i class="bi bi-tags-fill text-primary me-1"></i> Diskon Bertingkat (Multi-Tier)
                        </span>
                        <button type="button" class="btn btn-sm btn-light border rounded-pill px-2 py-0 text-primary small fw-semibold" data-bs-toggle="modal" data-bs-target="#addDiscountModal">
                            <i class="bi bi-plus-circle me-1"></i> Diskon Kustom
                        </button>
                    </div>

                    <!-- Modern Animated Alert Banner untuk Diskon Bertingkat -->
                    <div id="discountAlertContainer" style="display: none;"></div>

                    <!-- Tombol Cepat Pilihan Diskon Master -->
                    <div class="d-flex flex-wrap gap-1 mb-2">
                        <?php foreach ($activeDiscounts as $ad): ?>
                        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill py-0 px-2 btn-quick-discount" 
                                style="font-size: 0.73rem;"
                                data-id="<?= $ad['id'] ?>"
                                data-name="<?= htmlspecialchars($ad['name']) ?>"
                                data-type="<?= $ad['type'] ?>"
                                data-value="<?= $ad['value'] ?>"
                                data-min-purchase="<?= (float)$ad['min_purchase'] ?>"
                                title="Min. Belanja: Rp <?= number_format($ad['min_purchase'], 0, ',', '.') ?>">
                            <i class="bi bi-plus"></i><?= htmlspecialchars($ad['name']) ?>
                            <?php if ((float)$ad['min_purchase'] > 0): ?>
                            <span class="text-muted ms-1" style="font-size: 0.65rem;">(Min. <?= number_format($ad['min_purchase'] / 1000, 0) ?>k)</span>
                            <?php endif; ?>
                        </button>
                        <?php endforeach; ?>
                    </div>
                    
                    <div id="discountTiersContainer">
                        <span class="text-muted small">Belum ada diskon diterapkan.</span>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-2 pt-1 border-top">
                        <span class="text-secondary small">Total Diskon</span>
                        <span class="fw-bold text-primary" id="calcTotalDiscount">-Rp 0</span>
                    </div>
                </div>

                <!-- Dasar Pengenaan Pajak (DPP) -->
                <div class="d-flex justify-content-between align-items-center mb-1 pt-2 border-top">
                    <span class="text-secondary small">Dasar Pengenaan Pajak (DPP)</span>
                    <span class="fw-semibold text-secondary small" id="calcTaxableBase">Rp 0</span>
                </div>

                <!-- Pajak (PPN 10%) -->
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-secondary small">
                        Pajak (PPN <?= $taxRate ?>%)
                    </span>
                    <span class="fw-bold text-dark" id="calcTaxAmount">Rp 0</span>
                </div>

                <!-- Grand Total -->
                <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                    <span class="fw-bold text-dark fs-6">Grand Total</span>
                    <span class="fw-bold fs-4 text-dark" id="calcGrandTotal">Rp 0</span>
                </div>
            </div>

            <!-- Payment Methods -->
            <div class="mb-3">
                <label class="form-label small fw-bold text-secondary mb-2">Metode Pembayaran</label>
                <div class="row g-2">
                    <div class="col-3">
                        <input type="radio" class="btn-check" name="payment_method" id="payCash" value="cash" checked>
                        <label class="btn btn-outline-dark btn-sm w-100 rounded-3 py-2 text-center" for="payCash">
                            <i class="bi bi-cash d-block mb-1 fs-6"></i> Tunai
                        </label>
                    </div>
                    <div class="col-3">
                        <input type="radio" class="btn-check" name="payment_method" id="payQris" value="qris">
                        <label class="btn btn-outline-dark btn-sm w-100 rounded-3 py-2 text-center" for="payQris">
                            <i class="bi bi-qr-code d-block mb-1 fs-6"></i> QRIS
                        </label>
                    </div>
                    <div class="col-3">
                        <input type="radio" class="btn-check" name="payment_method" id="payTransfer" value="transfer">
                        <label class="btn btn-outline-dark btn-sm w-100 rounded-3 py-2 text-center" for="payTransfer">
                            <i class="bi bi-bank d-block mb-1 fs-6"></i> Transfer
                        </label>
                    </div>
                    <div class="col-3">
                        <input type="radio" class="btn-check" name="payment_method" id="payDebit" value="debit">
                        <label class="btn btn-outline-dark btn-sm w-100 rounded-3 py-2 text-center" for="payDebit">
                            <i class="bi bi-credit-card d-block mb-1 fs-6"></i> Kartu
                        </label>
                    </div>
                </div>
            </div>

            <!-- Cash Received Input & Shortcuts -->
            <div class="mb-3" id="cashInputGroup">
                <label class="form-label small fw-bold text-secondary mb-1">Nominal Diterima (Rp)</label>
                <div class="input-group mb-2">
                    <span class="input-group-text bg-white border-end-0 fw-bold">Rp</span>
                    <input type="number" id="inputCashReceived" class="form-control border-start-0 py-2 fs-6 fw-bold" placeholder="0" min="0">
                </div>
                <!-- Quick Cash Buttons -->
                <div class="d-flex gap-1 flex-wrap">
                    <button type="button" class="btn btn-sm btn-light border rounded-pill px-2 py-0 small btn-quick-cash" data-action="exact">Uang Pas</button>
                    <button type="button" class="btn btn-sm btn-light border rounded-pill px-2 py-0 small btn-quick-cash" data-action="add" data-amount="50000">+50.000</button>
                    <button type="button" class="btn btn-sm btn-light border rounded-pill px-2 py-0 small btn-quick-cash" data-action="add" data-amount="100000">+100.000</button>
                    <button type="button" class="btn btn-sm btn-light border rounded-pill px-2 py-0 small btn-quick-cash" data-action="set" data-amount="500000">500.000</button>
                    <button type="button" class="btn btn-sm btn-light border rounded-pill px-2 py-0 small btn-quick-cash" data-action="set" data-amount="1000000">1.000.000</button>
                    <button type="button" class="btn btn-sm btn-light border rounded-pill px-2 py-0 small btn-quick-cash" data-action="set" data-amount="5000000">5.000.000</button>
                </div>
            </div>

            <!-- Kembalian Display -->
            <div class="d-flex justify-content-between align-items-center p-3 rounded-3 bg-light border mb-3">
                <span class="fw-bold text-secondary small">Kembalian:</span>
                <span class="fw-bold fs-5 text-success" id="calcChangeAmount">Rp 0</span>
            </div>

            <!-- Notes optional -->
            <div class="mb-3">
                <input type="text" id="txNotes" class="form-control form-control-sm rounded-3" placeholder="Catatan transaksi (opsional)...">
            </div>

            <!-- Ucapan Terima Kasih Kasir -->
            <div class="p-2 px-3 rounded-3 bg-light text-center border mb-3">
                <span class="small fw-semibold text-dark d-block">
                    <i class="bi bi-heart-fill text-danger me-1"></i> Terima Kasih Telah Berbelanja di ChronoCraft!
                </span>
                <span class="text-secondary" style="font-size: 0.73rem;">
                    Setiap jam tangan bergaransi resmi, 100% original & bersertifikasi.
                </span>
            </div>

            <!-- Submit Checkout Button -->
            <button type="button" class="btn btn-dark-pill w-100 py-3 shadow fs-6 fw-bold d-flex align-items-center justify-content-center" id="btnSubmitCheckout" disabled>
                <i class="bi bi-printer me-2"></i> Bayar & Cetak Struk
            </button>
        </div>
    </div>
</div>

<!-- Modal Tambah Member Baru Langsung dari Kasir -->
<div class="modal fade" id="addMemberModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 p-3 shadow">
            <div class="modal-header border-0 pb-0">
                <div class="d-flex align-items-center gap-2">
                    <div class="p-2 rounded-circle bg-dark text-white">
                        <i class="bi bi-person-plus fs-5"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold text-dark mb-0">Daftar Member Baru</h5>
                        <span class="text-secondary small">Tambahkan member langsung dari kasir POS</span>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formAddMemberQuick" onsubmit="event.preventDefault(); posApp.handleQuickAddMember();">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Nama Lengkap Member <span class="text-danger">*</span></label>
                        <input type="text" id="newMemberName" class="form-control" placeholder="Contoh: Michael Chandra" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold text-secondary">Nomor WhatsApp / HP</label>
                            <input type="tel" id="newMemberPhone" class="form-control" placeholder="08123456789">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold text-secondary">Tier Member</label>
                            <select id="newMemberTier" class="form-select">
                                <option value="Regular" selected>Regular</option>
                                <option value="Silver">Silver</option>
                                <option value="Gold">Gold</option>
                                <option value="VIP">VIP</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold text-secondary">Email (Opsional)</label>
                        <input type="email" id="newMemberEmail" class="form-control" placeholder="michael@example.com">
                    </div>
                    <div id="quickMemberAlert" class="alert alert-danger py-2 px-3 small d-none mt-3 mb-0"></div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light-pill" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-dark-pill" id="btnSaveMemberQuick">
                        <i class="bi bi-check2-circle me-1"></i> Simpan & Pilih Member
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Tambah Diskon Bertingkat -->
<div class="modal fade" id="addDiscountModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 p-3">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Tambah Diskon Bertingkat</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-secondary small">Pilih diskon dari promo yang tersedia atau masukkan diskon khusus secara berjenjang.</p>

                <!-- Source toggle -->
                <div class="d-flex gap-3 mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="discount_source" id="discSourcePreset" value="preset" checked onchange="toggleDiscountInputs()">
                        <label class="form-check-label small fw-semibold" for="discSourcePreset">Promo / Kupon Toko</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="discount_source" id="discSourceCustom" value="custom" onchange="toggleDiscountInputs()">
                        <label class="form-check-label small fw-semibold" for="discSourceCustom">Diskon Khusus / Kasir</label>
                    </div>
                </div>

                <!-- Preset Selection -->
                <div id="presetDiscountSection" class="mb-3">
                    <label class="form-label small fw-bold text-secondary">Pilih Promo Aktif</label>
                    <select id="selectPresetDiscount" class="form-select">
                        <option value="">-- Pilih Promo --</option>
                        <?php foreach ($activeDiscounts as $ad): ?>
                        <option value="<?= $ad['id'] ?>" data-min-purchase="<?= (float)$ad['min_purchase'] ?>">
                            <?= htmlspecialchars($ad['name']) ?> (<?= $ad['type'] === 'percentage' ? $ad['value'] . '%' : 'Rp ' . number_format($ad['value'], 0, ',', '.') ?> - Min. Rp <?= number_format($ad['min_purchase'], 0, ',', '.') ?>)
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Custom Discount Inputs -->
                <div id="customDiscountSection" style="display: none;">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Nama Diskon / Alasan</label>
                        <input type="text" id="customDiscountName" class="form-control" placeholder="Contoh: Diskon Pembukaan / Diskon Pelajar">
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold text-secondary">Tipe Diskon</label>
                            <select id="customDiscountType" class="form-select">
                                <option value="percentage">Persentase (%)</option>
                                <option value="fixed">Nominal Tetap (Rp)</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold text-secondary">Nilai Potongan</label>
                            <input type="number" id="customDiscountValue" class="form-control" placeholder="Nilai (misal 10 atau 50000)" min="1">
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-light-pill" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-dark-pill" id="btnAddDiscountConfirm">Terapkan Diskon</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Struk Thermal Transaksi Kasir Berhasil -->
<div class="modal fade" id="receiptModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" style="max-width: 460px;">
        <div class="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
            <div class="modal-header bg-success text-white py-3 border-0">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-check-circle-fill fs-4"></i>
                    <div>
                        <h5 class="modal-title fw-bold mb-0">Transaksi Berhasil!</h5>
                        <span class="small opacity-75">Struk belanja kasir siap dicetak</span>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" onclick="posApp.resetAfterCheckout()"></button>
            </div>
            <div class="modal-body p-3 bg-light">
                <!-- Thermal Receipt Container -->
                <div id="receiptContent" class="p-3 font-monospace shadow-sm rounded-3 bg-white border" style="font-size: 0.8rem; border-style: dashed !important; border-color: #cbd5e1 !important;">
                    <!-- Rendered dynamically by JS -->
                </div>
            </div>
            <div class="modal-footer border-0 bg-white d-flex justify-content-between p-3">
                <button type="button" class="btn btn-light-pill px-3" data-bs-dismiss="modal" onclick="posApp.resetAfterCheckout()">
                    <i class="bi bi-cart-plus me-1"></i> Transaksi Baru
                </button>
                <div class="d-flex gap-2">
                    <a id="btnReceiptFullPage" href="#" target="_blank" class="btn btn-outline-dark rounded-pill px-3" title="Buka struk di halaman penuh">
                        <i class="bi bi-box-arrow-up-right"></i>
                    </a>
                    <button type="button" class="btn btn-dark-pill px-4" id="btnPrintReceiptModal" onclick="posApp.printReceipt()">
                        <i class="bi bi-printer-fill me-1"></i> Cetak Struk
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Init POS JS Script -->
<script src="<?= url('assets/js/pos.js') ?>"></script>
<script>
function toggleDiscountInputs() {
    const isPreset = document.getElementById('discSourcePreset').checked;
    document.getElementById('presetDiscountSection').style.display = isPreset ? 'block' : 'none';
    document.getElementById('customDiscountSection').style.display = isPreset ? 'none' : 'block';
}

const posApp = new ChronoPos({
    products: <?= json_encode($products) ?>,
    discountsMaster: <?= json_encode($activeDiscounts) ?>,
    taxRate: <?= (float)$taxRate ?>,
    csrfToken: '<?= Session::csrfToken() ?>',
    checkoutUrl: '<?= url('/pos/checkout') ?>',
    createMemberUrl: '<?= url('/manage/customers/store') ?>'
});
</script>
