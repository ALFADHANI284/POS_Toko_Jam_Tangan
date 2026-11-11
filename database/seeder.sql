-- Seeder Data POS Toko Jam Tangan (ChronoCraft / Finexy Watch POS)

-- 1. Users
INSERT INTO users (id, username, email, password, role, is_active) VALUES
(1, 'admin', 'admin@chronocraft.id', '$2y$12$uBkRkYNkHUP3Hi3JfTrfmORLp862X6vgBaY5rYAZTbhysngMnBDe2', 'admin', 1),
(2, 'kasir1', 'kasir@chronocraft.id', '$2y$12$uBkRkYNkHUP3Hi3JfTrfmORLp862X6vgBaY5rYAZTbhysngMnBDe2', 'kasir', 1);

-- 2. User Profiles (One-to-One)
INSERT INTO user_profiles (id, user_id, full_name, phone, address, avatar) VALUES
(1, 1, 'Sajibur Rahman', '081234567890', 'Jl. Boulevard Artha No. 12, Jakarta', 'default_avatar.png'),
(2, 2, 'Dina Safitri', '089876543210', 'Jl. Melati Indah No. 5, Malang', 'default_avatar.png');

-- 3. Categories
INSERT INTO categories (id, name, slug, description) VALUES
(1, 'Automatic Watch', 'automatic-watch', 'Jam tangan mekanikal bertenaga pegas otomatis dengan rotor'),
(2, 'Chronograph', 'chronograph', 'Jam tangan stopwatch dengan sub-dial sporty dan presisi tinggi'),
(3, 'Diver Watch', 'diver-watch', 'Jam tangan penyelam water resistant 200m+ dengan rotating bezel'),
(4, 'Quartz Dress Watch', 'quartz-dress-watch', 'Jam tangan formal tipis dan elegan bertenaga baterai kuarsa'),
(5, 'Luxury Swiss', 'luxury-swiss', 'Jam tangan prestisius mewah standar Swiss Made buatan tangan');

-- 4. Brands
INSERT INTO brands (id, name, country, description) VALUES
(1, 'Seiko', 'Jepang', 'Pionir jam tangan mekanik dan kuarsa presisi tinggi asal Jepang'),
(2, 'Tissot', 'Swiss', 'Brand Swiss Made legendaris dengan heritage sejak 1853'),
(3, 'Casio', 'Jepang', 'Produsen jam tangguh G-Shock dan Edifice berteknologi mutakhir'),
(4, 'Rolex', 'Swiss', 'Simbol kemewahan dan presisi horologi tertinggi di dunia'),
(5, 'Fossil', 'Amerika Serikat', 'Desain vintage autentik berpadu gaya kontemporer modern');

-- 5. Customers
INSERT INTO customers (id, code, name, phone, email, member_tier, total_spent) VALUES
(1, 'CUST-001', 'Budi Santoso', '081299887766', 'budi@gmail.com', 'VIP', 15500000.00),
(2, 'CUST-002', 'Siti Rahma', '082155443322', 'siti@gmail.com', 'Gold', 8200000.00),
(3, 'CUST-003', 'Andi Pratama', '085711223344', 'andi@gmail.com', 'Silver', 3500000.00),
(4, 'CUST-004', 'Umum / Walk-in Customer', '-', '-', 'Regular', 0.00);

-- 6. Discounts (Master Diskon untuk Diskon Bertingkat)
INSERT INTO discounts (id, code, name, type, value, min_purchase, max_discount, is_active) VALUES
(1, 'PROMO10', 'Diskon Grand Opening 10%', 'percentage', 10.00, 500000.00, 500000.00, 1),
(2, 'MEMBER5', 'Diskon Loyalty Member 5%', 'percentage', 5.00, 1000000.00, 300000.00, 1),
(3, 'POTONG50K', 'Potongan Langsung Rp 50.000', 'fixed', 50000.00, 1000000.00, 50000.00, 1),
(4, 'VIP15', 'Diskon Khusus VIP 15%', 'percentage', 15.00, 5000000.00, 2000000.00, 1);

-- 7. Products (Jam Tangan)
INSERT INTO products (id, code, name, brand_id, category_id, gender, movement_type, case_diameter, water_resistance, strap_material, cost_price, selling_price, stock, min_stock, warranty_months, image, description, is_active) VALUES
(1, 'WAT-SEI-001', 'Seiko 5 Sports SRPD55K1 Black Dial', 1, 1, 'Pria', 'Automatic 4R36', '42.5mm', '100m', 'Stainless Steel', 2400000.00, 3250000.00, 12, 3, 24, 'seiko_5_sports.jpg', 'Jam tangan sport otomatis legendaris dengan day-date window dan hardlex crystal.', 1),
(2, 'WAT-TIS-002', 'Tissot PRX Powermatic 80 Blue Dial', 2, 1, 'Pria', 'Automatic Swiss', '40mm', '100m', 'Stainless Steel', 7800000.00, 9950000.00, 8, 2, 24, 'tissot_prx.jpg', 'Desain terintegrasi 70-an ikonik dengan cadangan daya hingga 80 jam dan sapphire crystal.', 1),
(3, 'WAT-CAS-003', 'Casio G-Shock GA-2100-1A1 Carbon Core', 3, 4, 'Unisex', 'Quartz Ani-Digi', '45.4mm', '200m', 'Resin', 1100000.00, 1690000.00, 20, 5, 24, 'casio_gshock.jpg', 'Dijuluki CasiOak, sangat ramping, tangguh dengan struktur inti serat karbon.', 1),
(4, 'WAT-FOS-004', 'Fossil Grant Chronograph Leather FS4813', 5, 2, 'Pria', 'Quartz Chrono', '44mm', '50m', 'Genuine Leather', 1400000.00, 2150000.00, 15, 3, 24, 'fossil_grant.jpg', 'Dial angka romawi klasik vintage dengan fitur 3-subdial stopwatch.', 1),
(5, 'WAT-SEI-005', 'Seiko Prospex Diver King Turtle SRPE03K1', 1, 3, 'Pria', 'Automatic 4R36', '45mm', '200m Diver', 'Stainless Steel', 5200000.00, 6800000.00, 5, 2, 36, 'seiko_turtle.jpg', 'Sertifikasi ISO Diver 200m dengan ceramic bezel dan sapphire crystal dengan magnifier.', 1),
(6, 'WAT-ROL-006', 'Rolex Submariner Date 126610LN Oystersteel', 4, 5, 'Pria', 'Automatic 3235', '41mm', '300m', 'Oystersteel 904L', 165000000.00, 215000000.00, 2, 1, 60, 'rolex_submariner.jpg', 'Koleksi mahakarya horologi Swiss, cerachrom bezel hitam dan dial bersinar chromalight.', 1),
(7, 'WAT-CAS-007', 'Casio Edifice EFR-539D Chronograph', 3, 2, 'Pria', 'Quartz Chrono', '48mm', '100m', 'Stainless Steel', 1300000.00, 1850000.00, 10, 3, 12, 'casio_edifice.jpg', 'Desain motorsport dinamis dengan tachymeter ring dan stopwatch 1/10 detik.', 1),
(8, 'WAT-TIS-008', 'Tissot Classic Dream Lady White Dial', 2, 4, 'Wanita', 'Quartz Swiss', '28mm', '50m', 'Leather Strap', 3200000.00, 4450000.00, 6, 2, 24, 'tissot_lady.jpg', 'Jam wanita ramping feminin dengan case rose gold PVD coating dan sapphire glass.', 1);

-- 8. Sample Transactions (untuk simulasi dashboard dan riwayat kasir)
-- Transaksi 1: Seiko 5 Sports dibeli Budi Santoso dengan Diskon Bertingkat (Diskon Promo 10% + Member 5%) + Pajak 10%
-- Subtotal: 3.250.000
-- Diskon 1 (Promo 10%): 325.000 -> Sisa: 2.925.000
-- Diskon 2 (Member 5%): 146.250 -> Total Diskon: 471.250
-- Taxable: 2.778.750
-- Pajak 10%: 277.875
-- Grand Total: 3.056.625
INSERT INTO transactions (id, invoice_no, user_id, customer_id, subtotal, discount_total, taxable_amount, tax_percent, tax_amount, grand_total, payment_method, cash_received, change_amount, status, notes, created_at)
VALUES (1, 'INV-20261101-001', 1, 1, 3250000.00, 471250.00, 2778750.00, 10.00, 277875.00, 3056625.00, 'qris', 3056625.00, 0.00, 'completed', 'Pembelian promo launch toko', '2026-11-01 10:15:00');

INSERT INTO transaction_items (id, transaction_id, product_id, product_code, product_name, cost_price, price, quantity, subtotal)
VALUES (1, 1, 1, 'WAT-SEI-001', 'Seiko 5 Sports SRPD55K1 Black Dial', 2400000.00, 3250000.00, 1, 3250000.00);

INSERT INTO transaction_discounts (id, transaction_id, discount_id, discount_name, discount_type, rate_or_value, calculated_amount, step_order) VALUES
(1, 1, 1, 'Diskon Grand Opening 10%', 'percentage', 10.00, 325000.00, 1),
(2, 1, 2, 'Diskon Loyalty Member 5%', 'percentage', 5.00, 146250.00, 2);

-- Transaksi 2: Casio G-Shock dibeli Siti Rahma (Cash)
-- Subtotal: 1.690.000
-- Diskon Potongan Langsung Rp 50.000
-- Taxable: 1.640.000
-- Pajak 10%: 164.000
-- Grand Total: 1.804.000
-- Bayar: 2.000.000, Kembalian: 196.000
INSERT INTO transactions (id, invoice_no, user_id, customer_id, subtotal, discount_total, taxable_amount, tax_percent, tax_amount, grand_total, payment_method, cash_received, change_amount, status, notes, created_at)
VALUES (2, 'INV-20261102-002', 2, 2, 1690000.00, 50000.00, 1640000.00, 10.00, 164000.00, 1804000.00, 'cash', 2000000.00, 196000.00, 'completed', 'Tunai pas', '2026-11-02 14:20:00');

INSERT INTO transaction_items (id, transaction_id, product_id, product_code, product_name, cost_price, price, quantity, subtotal)
VALUES (2, 2, 3, 'WAT-CAS-003', 'Casio G-Shock GA-2100-1A1 Carbon Core', 1100000.00, 1690000.00, 1, 1690000.00);

INSERT INTO transaction_discounts (id, transaction_id, discount_id, discount_name, discount_type, rate_or_value, calculated_amount, step_order) VALUES
(3, 2, 3, 'Potongan Langsung Rp 50.000', 'fixed', 50000.00, 50000.00, 1);

-- Transaksi 3: Tissot PRX Powermatic 80 (Transfer Bank)
-- Subtotal: 9.950.000
-- Diskon Grand Opening 10%: 995.000 -> Sisa: 8.955.000
-- Pajak 10%: 895.500
-- Grand Total: 9.850.500
INSERT INTO transactions (id, invoice_no, user_id, customer_id, subtotal, discount_total, taxable_amount, tax_percent, tax_amount, grand_total, payment_method, cash_received, change_amount, status, notes, created_at)
VALUES (3, 'INV-20261105-003', 1, 3, 9950000.00, 995000.00, 8955000.00, 10.00, 895500.00, 9850500.00, 'transfer', 9850500.00, 0.00, 'completed', 'Transfer BCA', '2026-11-05 16:45:00');

INSERT INTO transaction_items (id, transaction_id, product_id, product_code, product_name, cost_price, price, quantity, subtotal)
VALUES (3, 3, 2, 'WAT-TIS-002', 'Tissot PRX Powermatic 80 Blue Dial', 7800000.00, 9950000.00, 1, 9950000.00);

INSERT INTO transaction_discounts (id, transaction_id, discount_id, discount_name, discount_type, rate_or_value, calculated_amount, step_order) VALUES
(4, 3, 1, 'Diskon Grand Opening 10%', 'percentage', 10.00, 995000.00, 1);
