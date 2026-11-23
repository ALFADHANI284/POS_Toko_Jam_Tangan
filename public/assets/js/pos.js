/**
 * ChronoCraft POS - Interactive Cashier & Tiered Discount Engine
 */

class ChronoPos {
    constructor(config) {
        this.products = config.products || [];
        this.discountsMaster = config.discountsMaster || [];
        this.taxRate = config.taxRate || 10.0;
        this.csrfToken = config.csrfToken || '';
        this.checkoutUrl = config.checkoutUrl || '/pos/checkout';
        this.createMemberUrl = config.createMemberUrl || '/customers/store';

        this.cart = [];
        this.discounts = [];
        this.selectedCustomerId = null;
        this.paymentMethod = 'cash';
        this.cashReceived = 0;

        this.initDOMElements();
        this.bindEvents();
        this.renderCart();
    }

    initDOMElements() {
        this.cartItemsContainer = document.getElementById('cartItemsContainer');
        this.subtotalEl = document.getElementById('calcSubtotal');
        this.totalDiscountEl = document.getElementById('calcTotalDiscount');
        this.discountTiersContainer = document.getElementById('discountTiersContainer');
        this.taxableBaseEl = document.getElementById('calcTaxableBase');
        this.taxAmountEl = document.getElementById('calcTaxAmount');
        this.grandTotalEl = document.getElementById('calcGrandTotal');
        this.cashReceivedInput = document.getElementById('inputCashReceived');
        this.changeAmountEl = document.getElementById('calcChangeAmount');
        this.btnCheckout = document.getElementById('btnSubmitCheckout');
        this.customerSelect = document.getElementById('selectCustomer');
        this.walkInWrapper = document.getElementById('walkInCustomerWrapper');
        this.walkInInput = document.getElementById('inputWalkInName');
        this.paymentMethodRadios = document.querySelectorAll('input[name="payment_method"]');
        this.searchInput = document.getElementById('posSearchInput');
        this.categoryPills = document.querySelectorAll('.cat-pill');
    }

    bindEvents() {
        // Search & Filter
        if (this.searchInput) {
            this.searchInput.addEventListener('input', (e) => this.filterProducts(e.target.value));
        }

        this.categoryPills.forEach(pill => {
            pill.addEventListener('click', (e) => {
                e.preventDefault();
                this.categoryPills.forEach(p => p.classList.remove('active'));
                pill.classList.add('active');
                const catId = pill.dataset.categoryId;
                this.filterByCategory(catId);
            });
        });

        // Add Product Click (click card or button)
        document.querySelectorAll('.product-card').forEach(card => {
            card.addEventListener('click', (e) => {
                const id = parseInt(card.dataset.id);
                this.addToCart(id);
            });
        });

        // Quick Discount Chips Click
        document.querySelectorAll('.btn-quick-discount').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                const id = btn.dataset.id;
                const name = btn.dataset.name;
                const type = btn.dataset.type;
                const value = btn.dataset.value;
                const minPurchase = parseFloat(btn.dataset.minPurchase) || 0;
                this.addDiscount(name, type, value, id, minPurchase);
            });
        });

        // Customer selection
        if (this.customerSelect) {
            this.customerSelect.addEventListener('change', (e) => {
                this.selectedCustomerId = e.target.value ? parseInt(e.target.value) : null;
                if (this.walkInWrapper) {
                    if (this.selectedCustomerId) {
                        this.walkInWrapper.style.display = 'none';
                        if (this.walkInInput) this.walkInInput.value = '';
                    } else {
                        this.walkInWrapper.style.display = 'block';
                    }
                }
            });
        }

        // Payment Method change
        this.paymentMethodRadios.forEach(radio => {
            radio.addEventListener('change', (e) => {
                this.paymentMethod = e.target.value;
                if (this.paymentMethod !== 'cash') {
                    // Non-cash defaults to exact amount
                    const grandTotal = this.calculateTotals().grand_total;
                    this.cashReceived = grandTotal;
                    this.cashReceivedInput.value = grandTotal;
                }
                this.updateCalculation();
            });
        });

        // Cash Received input
        if (this.cashReceivedInput) {
            this.cashReceivedInput.addEventListener('input', (e) => {
                this.cashReceived = parseFloat(e.target.value) || 0;
                this.updateCalculation();
            });
        }

        // Quick Cash Buttons
        document.querySelectorAll('.btn-quick-cash').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const action = btn.dataset.action;
                const grandTotal = this.calculateTotals().grand_total;
                if (action === 'exact') {
                    this.cashReceived = grandTotal;
                } else if (action === 'add') {
                    const amount = parseFloat(btn.dataset.amount) || 0;
                    this.cashReceived = (parseFloat(this.cashReceivedInput.value) || 0) + amount;
                } else if (action === 'set') {
                    this.cashReceived = parseFloat(btn.dataset.amount) || 0;
                }
                this.cashReceivedInput.value = this.cashReceived;
                this.updateCalculation();
            });
        });

        // Add Discount Button from Modal
        const btnAddDiscountConfirm = document.getElementById('btnAddDiscountConfirm');
        if (btnAddDiscountConfirm) {
            btnAddDiscountConfirm.addEventListener('click', () => this.handleAddDiscountModal());
        }

        // Clear Cart
        const btnClearCart = document.getElementById('btnClearCart');
        if (btnClearCart) {
            btnClearCart.addEventListener('click', () => {
                if (this.cart.length > 0 && confirm('Kosongkan keranjang belanja kasir?')) {
                    this.cart = [];
                    this.discounts = [];
                    this.renderCart();
                }
            });
        }

        // Checkout Button
        if (this.btnCheckout) {
            this.btnCheckout.addEventListener('click', () => this.handleCheckout());
        }
    }

    addToCart(productId) {
        const product = this.products.find(p => p.id === productId);
        if (!product) return;

        if (product.stock <= 0) {
            alert(`Stok jam tangan "${product.name}" habis.`);
            return;
        }

        const existingItem = this.cart.find(item => item.product_id === productId);
        if (existingItem) {
            if (existingItem.quantity + 1 > product.stock) {
                alert(`Tidak dapat menambah lagi. Stok tersisa ${product.stock} unit.`);
                return;
            }
            existingItem.quantity += 1;
        } else {
            this.cart.push({
                product_id: product.id,
                code: product.code,
                name: product.name,
                brand_name: product.brand_name,
                price: parseFloat(product.selling_price),
                stock: parseInt(product.stock),
                quantity: 1,
            });
        }

        this.renderCart();
    }

    updateQuantity(productId, delta) {
        const item = this.cart.find(i => i.product_id === productId);
        if (!item) return;

        const newQty = item.quantity + delta;
        if (newQty <= 0) {
            this.removeFromCart(productId);
            return;
        }

        if (newQty > item.stock) {
            alert(`Stok tidak mencukupi. Tersedia hanya ${item.stock} unit.`);
            return;
        }

        item.quantity = newQty;
        this.renderCart();
    }

    removeFromCart(productId) {
        this.cart = this.cart.filter(i => i.product_id !== productId);
        this.renderCart();
    }

    showDiscountAlert(title, message = '', type = 'warning') {
        const container = document.getElementById('discountAlertContainer');
        if (!container) return;

        let iconClass = 'bi-exclamation-triangle-fill';
        if (type === 'danger') iconClass = 'bi-x-circle-fill';
        if (type === 'info') iconClass = 'bi-info-circle-fill';
        if (type === 'success') iconClass = 'bi-check-circle-fill';

        container.style.display = 'block';
        container.innerHTML = `
            <div class="discount-alert discount-alert-${type}" id="activeDiscountAlert">
                <div class="discount-alert-icon">
                    <i class="bi ${iconClass}"></i>
                </div>
                <div class="discount-alert-content">
                    <div class="discount-alert-title">${title}</div>
                    ${message ? `<div class="discount-alert-body">${message}</div>` : ''}
                </div>
                <button type="button" class="discount-alert-close" onclick="posApp.hideDiscountAlert()" title="Tutup">
                    <i class="bi bi-x"></i>
                </button>
            </div>
        `;

        if (this._alertTimeout) clearTimeout(this._alertTimeout);
        this._alertTimeout = setTimeout(() => {
            this.hideDiscountAlert();
        }, 4500);
    }

    hideDiscountAlert() {
        const container = document.getElementById('discountAlertContainer');
        const alertEl = document.getElementById('activeDiscountAlert');
        if (alertEl) {
            alertEl.classList.add('fade-out');
            setTimeout(() => {
                if (container) {
                    container.innerHTML = '';
                    container.style.display = 'none';
                }
            }, 200);
        } else if (container) {
            container.innerHTML = '';
            container.style.display = 'none';
        }
    }

    addDiscount(name, type, value, discountId = null, minPurchase = 0) {
        if (!name || value <= 0) {
            this.showDiscountAlert('Diskon Tidak Valid', 'Mohon periksa nama atau persentase/nominal diskon.', 'danger');
            return false;
        }

        // Hitung subtotal keranjang belanja saat ini
        let subtotal = 0;
        this.cart.forEach(item => {
            subtotal += item.price * item.quantity;
        });

        if (subtotal <= 0) {
            this.showDiscountAlert('Keranjang Belanja Kosong', 'Pilih jam tangan ke keranjang terlebih dahulu sebelum menerapkan promo.', 'warning');
            return false;
        }

        // Cari master discount jika ID disertakan
        if (discountId && (!minPurchase || minPurchase === 0)) {
            const preset = this.discountsMaster.find(d => d.id == discountId);
            if (preset) {
                minPurchase = parseFloat(preset.min_purchase) || 0;
            }
        }

        minPurchase = parseFloat(minPurchase) || 0;
        if (minPurchase > 0 && subtotal < minPurchase) {
            this.showDiscountAlert(
                `Promo ${name} Belum Memenuhi Syarat`,
                `Minimal belanja: <strong>Rp ${minPurchase.toLocaleString('id-ID')}</strong><br>Subtotal saat ini: <strong>Rp ${subtotal.toLocaleString('id-ID')}</strong> (Kurang Rp ${(minPurchase - subtotal).toLocaleString('id-ID')})`,
                'warning'
            );
            return false;
        }

        // Hindari duplikasi diskon promo yang sama
        if (discountId && this.discounts.some(d => d.discount_id === parseInt(discountId))) {
            this.showDiscountAlert('Promo Sudah Terpasang', `Tingkat diskon <strong>"${name}"</strong> sudah ada pada transaksi ini.`, 'info');
            return false;
        }

        this.discounts.push({
            name: name,
            type: type, // 'percentage' or 'fixed'
            value: parseFloat(value),
            discount_id: discountId ? parseInt(discountId) : null,
            min_purchase: minPurchase,
        });

        this.updateCalculation();
        this.showDiscountAlert('Diskon Berhasil Diterapkan', `Tingkat diskon <strong>"${name}"</strong> telah ditambahkan.`, 'success');
        return true;
    }

    removeDiscount(index) {
        const removedName = this.discounts[index]?.name;
        this.discounts.splice(index, 1);
        this.updateCalculation();
        if (removedName) {
            this.showDiscountAlert('Diskon Dilepas', `Diskon <strong>"${removedName}"</strong> telah dihapus dari rincian.`, 'info');
        }
    }

    handleAddDiscountModal() {
        const source = document.querySelector('input[name="discount_source"]:checked').value;
        if (source === 'preset') {
            const selectPreset = document.getElementById('selectPresetDiscount');
            const discountId = selectPreset.value;
            if (!discountId) {
                this.showDiscountAlert('Pilih Promo', 'Silakan pilih salah satu promo dari daftar.', 'warning');
                return;
            }
            const preset = this.discountsMaster.find(d => d.id == discountId);
            if (preset) {
                const added = this.addDiscount(preset.name, preset.type, preset.value, preset.id, preset.min_purchase);
                if (!added) return;
            }
        } else {
            const name = document.getElementById('customDiscountName').value.trim();
            const type = document.getElementById('customDiscountType').value;
            const value = parseFloat(document.getElementById('customDiscountValue').value);
            if (!name || isNaN(value) || value <= 0) {
                this.showDiscountAlert('Input Kurang Tepat', 'Mohon isi nama dan nominal diskon dengan benar.', 'danger');
                return;
            }
            const added = this.addDiscount(name, type, value, null, 0);
            if (!added) return;
        }

        // Close modal safely in Bootstrap 5
        const modalEl = document.getElementById('addDiscountModal');
        if (modalEl && window.bootstrap) {
            const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            modal.hide();
        }

        // Reset inputs
        document.getElementById('customDiscountName').value = '';
        document.getElementById('customDiscountValue').value = '';
    }

    calculateTotals() {
        // 1. Subtotal
        let subtotal = 0;
        this.cart.forEach(item => {
            subtotal += item.price * item.quantity;
        });

        // 2. Cascading Tiered Discounts
        let currentBase = subtotal;
        let totalDiscount = 0;
        const tiers = [];

        this.discounts.forEach((disc, index) => {
            let amount = 0;
            if (currentBase > 0) {
                if (disc.type === 'percentage') {
                    const pct = Math.min(100, Math.max(0, disc.value));
                    amount = (currentBase * (pct / 100));
                } else if (disc.type === 'fixed') {
                    amount = Math.min(currentBase, disc.value);
                }

                amount = Math.min(amount, currentBase);
                amount = Math.round(amount);

                currentBase -= amount;
                totalDiscount += amount;
            }

            tiers.push({
                index: index,
                name: disc.name,
                type: disc.type,
                value: disc.value,
                amount: amount,
                remaining_base: Math.max(0, currentBase),
            });
        });

        // 3. Taxable Base & Tax (PPN 10%)
        const taxableBase = Math.max(0, subtotal - totalDiscount);
        const taxAmount = Math.round(taxableBase * (this.taxRate / 100));

        // 4. Grand Total & Change
        const grandTotal = taxableBase + taxAmount;
        const change = this.cashReceived - grandTotal;

        return {
            subtotal: subtotal,
            discounts: tiers,
            total_discount: totalDiscount,
            taxable_base: taxableBase,
            tax_rate: this.taxRate,
            tax_amount: taxAmount,
            grand_total: grandTotal,
            change_amount: change,
            is_valid: this.cart.length > 0 && (this.paymentMethod !== 'cash' || this.cashReceived >= grandTotal),
        };
    }

    renderCart() {
        if (!this.cartItemsContainer) return;

        if (this.cart.length === 0) {
            this.cartItemsContainer.innerHTML = `
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-cart-x fs-1 d-block mb-2 text-secondary"></i>
                    <p class="mb-0 fw-medium">Keranjang kasir masih kosong</p>
                    <span style="font-size: 0.8rem;">Klik jam tangan pada katalog untuk menambahkan</span>
                </div>
            `;
        } else {
            let html = '';
            this.cart.forEach(item => {
                const itemSubtotal = item.price * item.quantity;
                html += `
                    <div class="p-3 mb-2 rounded-3 bg-light border d-flex justify-content-between align-items-center">
                        <div style="max-width: 55%;">
                            <span class="badge bg-white text-dark border mb-1" style="font-size: 0.65rem;">${item.code}</span>
                            <div class="fw-bold text-dark small text-truncate" title="${item.name}">${item.name}</div>
                            <div class="text-secondary" style="font-size: 0.78rem;">Rp ${item.price.toLocaleString('id-ID')}</div>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <div class="btn-group btn-group-sm bg-white rounded-pill border">
                                <button type="button" class="btn btn-sm btn-link text-dark text-decoration-none px-2 py-0" onclick="posApp.updateQuantity(${item.product_id}, -1)">
                                    <i class="bi bi-dash"></i>
                                </button>
                                <span class="px-2 py-1 small fw-bold">${item.quantity}</span>
                                <button type="button" class="btn btn-sm btn-link text-dark text-decoration-none px-2 py-0" onclick="posApp.updateQuantity(${item.product_id}, 1)">
                                    <i class="bi bi-plus"></i>
                                </button>
                            </div>
                            <button type="button" class="btn btn-sm text-danger border-0 p-1" onclick="posApp.removeFromCart(${item.product_id})" title="Hapus">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                `;
            });
            this.cartItemsContainer.innerHTML = html;
        }

        this.updateCalculation();
    }

    updateCalculation() {
        const totals = this.calculateTotals();

        // 1. Validasi diskon aktif jika subtotal berkurang (misal item dihapus atau dikurangi)
        if (this.discounts.length > 0 && totals.subtotal > 0) {
            const removed = [];
            this.discounts = this.discounts.filter(disc => {
                const min = disc.min_purchase || (disc.discount_id ? (parseFloat(this.discountsMaster.find(d => d.id == disc.discount_id)?.min_purchase) || 0) : 0);
                if (min > 0 && totals.subtotal < min) {
                    removed.push(`${disc.name} (Min. Rp ${min.toLocaleString('id-ID')})`);
                    return false;
                }
                return true;
            });

            if (removed.length > 0) {
                this.showDiscountAlert(
                    'Diskon Dilepas Otomatis',
                    `Subtotal belanja tidak lagi memenuhi syarat minimal pembelian promo:<br>• ${removed.join('<br>• ')}`,
                    'warning'
                );
                return this.updateCalculation();
            }
        } else if (totals.subtotal === 0 && this.discounts.length > 0) {
            this.discounts = [];
        }

        // 2. Update status tombol Cepat Diskon (visual & title info)
        document.querySelectorAll('.btn-quick-discount').forEach(btn => {
            const min = parseFloat(btn.dataset.minPurchase) || 0;
            if (min > 0 && (totals.subtotal < min || totals.subtotal === 0)) {
                btn.classList.add('opacity-50');
                btn.classList.remove('btn-outline-primary');
                btn.classList.add('btn-outline-secondary');
            } else {
                btn.classList.remove('opacity-50');
                btn.classList.remove('btn-outline-secondary');
                btn.classList.add('btn-outline-primary');
            }
        });

        // 3. Update opsi pada modal select promo
        const selectPreset = document.getElementById('selectPresetDiscount');
        if (selectPreset) {
            Array.from(selectPreset.options).forEach(opt => {
                if (!opt.value) return;
                const min = parseFloat(opt.dataset.minPurchase) || 0;
                if (min > 0 && (totals.subtotal < min || totals.subtotal === 0)) {
                    opt.disabled = true;
                    if (!opt.text.includes('[Belum Capai Min. Belanja]')) {
                        opt.text = opt.text + ' [Belum Capai Min. Belanja]';
                    }
                } else {
                    opt.disabled = false;
                    opt.text = opt.text.replace(' [Belum Capai Min. Belanja]', '');
                }
            });
        }

        // Subtotal
        if (this.subtotalEl) this.subtotalEl.innerText = 'Rp ' + totals.subtotal.toLocaleString('id-ID');

        // Discount Tiers
        if (this.discountTiersContainer) {
            if (totals.discounts.length === 0) {
                this.discountTiersContainer.innerHTML = `<span class="text-muted small">Belum ada diskon diterapkan. Klik salah satu tombol promo di atas untuk menambahkan.</span>`;
            } else {
                let discHtml = '';
                totals.discounts.forEach((tier) => {
                    const isZeroSubtotal = totals.subtotal === 0;
                    const amountDisplay = isZeroSubtotal 
                        ? '<span class="text-muted small" style="font-size:0.75rem;">(Menunggu produk dipilih)</span>' 
                        : '<span class="fw-bold text-primary">-Rp ' + tier.amount.toLocaleString('id-ID') + '</span>';

                    discHtml += `
                        <div class="discount-tier-badge">
                            <div>
                                <strong class="me-1">Tingkat ${tier.index + 1}:</strong> ${tier.name}
                                <span class="badge bg-primary text-white ms-1" style="font-size: 0.68rem;">${tier.type === 'percentage' ? tier.value + '%' : 'Rp ' + tier.value.toLocaleString('id-ID')}</span>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                ${amountDisplay}
                                <button type="button" class="btn btn-sm text-danger p-0 border-0" onclick="posApp.removeDiscount(${tier.index})" title="Hapus diskon ini">
                                    <i class="bi bi-x-circle-fill"></i>
                                </button>
                            </div>
                        </div>
                    `;
                });
                this.discountTiersContainer.innerHTML = discHtml;
            }
        }

        if (this.totalDiscountEl) this.totalDiscountEl.innerText = '-Rp ' + totals.total_discount.toLocaleString('id-ID');
        if (this.taxableBaseEl) this.taxableBaseEl.innerText = 'Rp ' + totals.taxable_base.toLocaleString('id-ID');
        if (this.taxAmountEl) this.taxAmountEl.innerText = 'Rp ' + totals.tax_amount.toLocaleString('id-ID');
        if (this.grandTotalEl) this.grandTotalEl.innerText = 'Rp ' + totals.grand_total.toLocaleString('id-ID');

        // Change amount
        if (this.changeAmountEl) {
            if (totals.change_amount >= 0) {
                this.changeAmountEl.innerText = 'Rp ' + totals.change_amount.toLocaleString('id-ID');
                this.changeAmountEl.classList.remove('text-danger');
                this.changeAmountEl.classList.add('text-success');
            } else {
                this.changeAmountEl.innerText = 'Kurang Rp ' + Math.abs(totals.change_amount).toLocaleString('id-ID');
                this.changeAmountEl.classList.remove('text-success');
                this.changeAmountEl.classList.add('text-danger');
            }
        }

        // Checkout Button State
        if (this.btnCheckout) {
            this.btnCheckout.disabled = !totals.is_valid;
        }
    }

    filterProducts(keyword) {
        keyword = keyword.toLowerCase().trim();
        document.querySelectorAll('.product-card-col').forEach(col => {
            const name = (col.dataset.name || '').toLowerCase();
            const brand = (col.dataset.brand || '').toLowerCase();
            const code = (col.dataset.code || '').toLowerCase();

            if (name.includes(keyword) || brand.includes(keyword) || code.includes(keyword)) {
                col.style.display = 'block';
            } else {
                col.style.display = 'none';
            }
        });
    }

    filterByCategory(catId) {
        document.querySelectorAll('.product-card-col').forEach(col => {
            if (!catId || col.dataset.category == catId) {
                col.style.display = 'block';
            } else {
                col.style.display = 'none';
            }
        });
    }

    async handleQuickAddMember() {
        const nameInput = document.getElementById('newMemberName');
        const phoneInput = document.getElementById('newMemberPhone');
        const emailInput = document.getElementById('newMemberEmail');
        const tierInput = document.getElementById('newMemberTier');
        const alertEl = document.getElementById('quickMemberAlert');
        const saveBtn = document.getElementById('btnSaveMemberQuick');

        if (alertEl) {
            alertEl.classList.add('d-none');
            alertEl.innerText = '';
        }

        const name = nameInput ? nameInput.value.trim() : '';
        if (!name) {
            if (alertEl) {
                alertEl.classList.remove('d-none');
                alertEl.innerText = 'Nama member wajib diisi.';
            }
            return;
        }

        if (saveBtn) {
            saveBtn.disabled = true;
            saveBtn.innerHTML = `<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...`;
        }

        try {
            const payload = {
                name: name,
                phone: phoneInput ? phoneInput.value.trim() : '',
                email: emailInput ? emailInput.value.trim() : '',
                member_tier: tierInput ? tierInput.value : 'Regular'
            };

            const response = await fetch(this.createMemberUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify(payload)
            });

            const res = await response.json();
            if (res.success && res.data) {
                // Tambahkan member ke dropdown selectCustomer
                if (this.customerSelect) {
                    const opt = document.createElement('option');
                    opt.value = res.data.id;
                    opt.textContent = `${res.data.name} (${res.data.member_tier}) - ${res.data.phone || '-'}`;
                    opt.selected = true;
                    this.customerSelect.appendChild(opt);
                }

                // Set selected customer id & sembunyikan input walk-in
                this.selectedCustomerId = res.data.id;
                if (this.walkInWrapper) {
                    this.walkInWrapper.style.display = 'none';
                    if (this.walkInInput) this.walkInInput.value = '';
                }

                // Reset form input
                nameInput.value = '';
                if (phoneInput) phoneInput.value = '';
                if (emailInput) emailInput.value = '';

                // Tutup modal secara rapi
                const modalEl = document.getElementById('addMemberModal');
                if (modalEl && window.bootstrap) {
                    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                    modal.hide();
                }

                alert(`Member "${res.data.name}" berhasil didaftarkan dan langsung terpilih!`);
            } else {
                if (alertEl) {
                    alertEl.classList.remove('d-none');
                    alertEl.innerText = res.message || 'Gagal mendaftarkan member baru.';
                }
            }
        } catch (e) {
            if (alertEl) {
                alertEl.classList.remove('d-none');
                alertEl.innerText = 'Terjadi kesalahan jaringan atau server: ' + e.message;
            }
        } finally {
            if (saveBtn) {
                saveBtn.disabled = false;
                saveBtn.innerHTML = `<i class="bi bi-check2-circle me-1"></i> Simpan & Pilih Member`;
            }
        }
    }

    async handleCheckout() {
        const totals = this.calculateTotals();
        if (!totals.is_valid) {
            alert('Silakan periksa kembali keranjang belanja dan nominal pembayaran.');
            return;
        }

        let customerName = null;
        if (!this.selectedCustomerId) {
            const rawName = this.walkInInput ? this.walkInInput.value.trim() : '';
            customerName = rawName !== '' ? rawName : 'Umum';
        }

        const payload = {
            customer_id: this.selectedCustomerId,
            customer_name: customerName,
            payment_method: this.paymentMethod,
            cash_received: this.paymentMethod === 'cash' ? this.cashReceived : totals.grand_total,
            items: this.cart.map(i => ({ product_id: i.product_id, quantity: i.quantity })),
            discounts: this.discounts.map(d => ({
                name: d.name,
                type: d.type,
                value: d.value,
                discount_id: d.discount_id,
            })),
            notes: document.getElementById('txNotes') ? document.getElementById('txNotes').value : '',
        };

        this.btnCheckout.disabled = true;
        this.btnCheckout.innerHTML = `<span class="spinner-border spinner-border-sm me-2"></span> Memproses Transaksi...`;

        try {
            const response = await fetch(this.checkoutUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify(payload),
            });

            const result = await response.json();
            if (result.success) {
                // Tampilkan Modal Struk Thermal secara langsung di halaman POS
                this.showReceiptModal(result.data);
            } else {
                alert('Gagal memproses transaksi: ' + (result.message || 'Terjadi kesalahan.'));
                this.btnCheckout.disabled = false;
                this.btnCheckout.innerHTML = `<i class="bi bi-printer me-2"></i> Bayar & Cetak Struk`;
            }
        } catch (err) {
            alert('Terjadi kesalahan jaringan atau server: ' + err.message);
            this.btnCheckout.disabled = false;
            this.btnCheckout.innerHTML = `<i class="bi bi-printer me-2"></i> Bayar & Cetak Struk`;
        }
    }

    showReceiptModal(data) {
        this.currentReceiptData = data;
        const r = data.receipt || {};
        const items = r.items || [];
        const discounts = r.discounts || [];

        let itemsHtml = '';
        items.forEach(item => {
            itemsHtml += `
                <div class="mb-2">
                    <div class="fw-bold text-dark">${item.product_name}</div>
                    <div class="d-flex justify-content-between text-secondary">
                        <span>${item.quantity} x Rp ${parseFloat(item.price).toLocaleString('id-ID')}</span>
                        <span class="text-dark fw-bold">Rp ${parseFloat(item.subtotal).toLocaleString('id-ID')}</span>
                    </div>
                </div>
            `;
        });

        let discountsHtml = '';
        if (discounts.length > 0) {
            discountsHtml += `<div class="my-1 py-1 px-2 bg-light rounded text-primary">`;
            discountsHtml += `<div class="fw-bold small mb-1">DISKON BERTINGKAT:</div>`;
            discounts.forEach(d => {
                discountsHtml += `
                    <div class="d-flex justify-content-between small">
                        <span>- [Tingkat ${d.step_order}] ${d.discount_name}:</span>
                        <span>-Rp ${parseFloat(d.calculated_amount).toLocaleString('id-ID')}</span>
                    </div>
                `;
            });
            discountsHtml += `</div>`;
        }

        const dateFormatted = r.created_at ? new Date(r.created_at).toLocaleString('id-ID') : new Date().toLocaleString('id-ID');

        const html = `
            <div class="text-center mb-3">
                <div class="d-flex align-items-center justify-content-center gap-2 mb-1">
                    <i class="bi bi-watch fs-4"></i>
                    <h5 class="fw-bold mb-0 text-dark">CHRONOCRAFT POS</h5>
                </div>
                <div class="small text-secondary">Butik Jam Tangan Original & Presisi</div>
                <div class="small text-secondary" style="font-size: 0.72rem;">Jl. Boulevard Artha No. 12, Jakarta • 0812-3456-7890</div>
            </div>

            <div class="border-top border-bottom py-2 my-2 small">
                <div class="d-flex justify-content-between">
                    <span>No. Invoice:</span>
                    <strong class="text-dark">${r.invoice_no || data.invoice_no}</strong>
                </div>
                <div class="d-flex justify-content-between">
                    <span>Tanggal:</span>
                    <span>${dateFormatted}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span>Kasir:</span>
                    <span>${r.cashier_name || r.cashier_username || 'Kasir'}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span>Pelanggan:</span>
                    <strong class="text-dark">${r.customer_name || 'Umum'} ${r.member_tier ? '(' + r.member_tier + ')' : ''}</strong>
                </div>
            </div>

            <div class="py-2 border-bottom">
                <div class="fw-bold small mb-2 text-dark">RINCIAN PRODUK:</div>
                ${itemsHtml}
            </div>

            <div class="py-2 border-bottom small">
                <div class="d-flex justify-content-between mb-1">
                    <span>Subtotal Produk:</span>
                    <span>Rp ${parseFloat(r.subtotal || 0).toLocaleString('id-ID')}</span>
                </div>

                ${discountsHtml}

                <div class="d-flex justify-content-between mb-1">
                    <span>Dasar Pengenaan Pajak (DPP):</span>
                    <span>Rp ${parseFloat(r.taxable_amount || 0).toLocaleString('id-ID')}</span>
                </div>

                <div class="d-flex justify-content-between mb-1">
                    <span>PPN (${parseFloat(r.tax_percent || 10)}%):</span>
                    <span>Rp ${parseFloat(r.tax_amount || 0).toLocaleString('id-ID')}</span>
                </div>

                <div class="d-flex justify-content-between fw-bold text-dark fs-6 pt-2 border-top">
                    <span>GRAND TOTAL:</span>
                    <span>Rp ${parseFloat(r.grand_total || 0).toLocaleString('id-ID')}</span>
                </div>
            </div>

            <div class="py-2 small">
                <div class="d-flex justify-content-between">
                    <span>Metode Pembayaran:</span>
                    <span class="text-uppercase fw-bold">${r.payment_method || 'CASH'}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span>Nominal Diterima:</span>
                    <span>Rp ${parseFloat(r.cash_received || 0).toLocaleString('id-ID')}</span>
                </div>
                <div class="d-flex justify-content-between fw-bold text-success">
                    <span>Kembalian:</span>
                    <span>Rp ${parseFloat(r.change_amount || 0).toLocaleString('id-ID')}</span>
                </div>
            </div>

            <div class="text-center mt-3 pt-3 border-top small text-secondary">
                <div class="fw-bold text-dark mb-1">
                    <i class="bi bi-heart-fill text-danger me-1"></i> Terima kasih atas kunjungan Anda!
                </div>
                <p class="mb-1" style="font-size: 0.76rem;">Selamat menikmati jam tangan istimewa pilihan Anda.</p>
                <p class="mb-0 text-muted" style="font-size: 0.72rem;">Produk 100% Original & Bergaransi Resmi. Simpan struk ini sebagai bukti klaim garansi.</p>
            </div>
        `;

        const receiptContentEl = document.getElementById('receiptContent');
        if (receiptContentEl) receiptContentEl.innerHTML = html;

        const fullPageBtn = document.getElementById('btnReceiptFullPage');
        if (fullPageBtn) fullPageBtn.href = data.redirect_url;

        // Buka modal struk thermal
        const modalEl = document.getElementById('receiptModal');
        if (modalEl && window.bootstrap) {
            const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            modal.show();
        }

        // Reset tombol checkout
        this.btnCheckout.disabled = false;
        this.btnCheckout.innerHTML = `<i class="bi bi-printer me-2"></i> Bayar & Cetak Struk`;
    }

    printReceipt() {
        const receiptEl = document.getElementById('receiptContent');
        if (!receiptEl) return;

        const receiptHtml = receiptEl.innerHTML;

        const iframe = document.createElement('iframe');
        iframe.style.position = 'fixed';
        iframe.style.right = '0';
        iframe.style.bottom = '0';
        iframe.style.width = '0';
        iframe.style.height = '0';
        iframe.style.border = '0';
        document.body.appendChild(iframe);

        const doc = iframe.contentWindow.document;
        doc.open();
        doc.write(`
            <!DOCTYPE html>
            <html>
            <head>
                <title>Struk Pembelian ChronoCraft POS</title>
                <style>
                    body {
                        font-family: monospace;
                        font-size: 11px;
                        line-height: 1.4;
                        margin: 0;
                        padding: 12px;
                        color: #000;
                        width: 300px;
                    }
                    .text-center { text-align: center; }
                    .fw-bold { font-weight: bold; }
                    .text-dark { color: #000; }
                    .text-secondary { color: #333; }
                    .text-success { color: #000; }
                    .text-uppercase { text-transform: uppercase; }
                    .border-top { border-top: 1px dashed #000; padding-top: 5px; margin-top: 5px; }
                    .border-bottom { border-bottom: 1px dashed #000; padding-bottom: 5px; margin-bottom: 5px; }
                    .d-flex { display: flex; justify-content: space-between; align-items: flex-start; }
                    .mb-1 { margin-bottom: 3px; }
                    .mb-2 { margin-bottom: 6px; }
                    .my-1 { margin-top: 4px; margin-bottom: 4px; }
                    .my-2 { margin-top: 6px; margin-bottom: 6px; }
                    .py-1 { padding-top: 3px; padding-bottom: 3px; }
                    .py-2 { padding-top: 5px; padding-bottom: 5px; }
                    .small { font-size: 10px; }
                    .fs-6 { font-size: 12px; }
                    .fs-5 { font-size: 13px; }
                    .fs-4 { font-size: 15px; }
                    @media print {
                        @page { margin: 0; size: auto; }
                        body { margin: 10px auto; }
                    }
                </style>
            </head>
            <body>
                ${receiptHtml}
            </body>
            </html>
        `);
        doc.close();

        iframe.contentWindow.focus();
        setTimeout(() => {
            iframe.contentWindow.print();
            setTimeout(() => {
                document.body.removeChild(iframe);
            }, 1000);
        }, 300);
    }

    resetAfterCheckout() {
        this.cart = [];
        this.discounts = [];
        this.cashReceived = 0;
        if (this.cashReceivedInput) this.cashReceivedInput.value = '';
        if (this.walkInInput) this.walkInInput.value = '';
        if (document.getElementById('txNotes')) document.getElementById('txNotes').value = '';
        if (this.customerSelect) this.customerSelect.value = '';
        this.selectedCustomerId = null;
        if (this.walkInWrapper) this.walkInWrapper.style.display = 'block';

        this.renderCart();
    }
}
