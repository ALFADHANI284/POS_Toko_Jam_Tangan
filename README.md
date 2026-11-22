# ChronoCraft POS - Sistem Point of Sale Toko Jam Tangan

Aplikasi web **Point of Sale (POS)** modern dan responsif untuk butik / toko jam tangan, dibangun menggunakan **PHP Native dengan konsep Object-Oriented Programming (OOP)**, **MySQL Database**, **Bootstrap 5**, dan diuji menyeluruh menggunakan **PHPUnit**.

Desain antarmuka (UI/UX) dirancang presisi, modern, dan elegan mengacu pada referensi dashboard SaaS (`refrensi.png`), di mana dashboard utama merangkum seluruh data riil yang ada pada tab-tab lainnya (Produk, Kasir, Diskon, Member, Laporan).

---

## Fitur Utama

1. **Autentikasi & Otorisasi Pengguna:**
   - Multi-role: **Administrator** dan **Kasir**.
   - Keamanan dengan `password_hash` BCRYPT, CSRF Token protection, dan sesi aman.
2. **Dashboard Overview Interaktif:**
   - Rangkuman metrik keuangan (Total Saldo/Omzet, Pertumbuhan Penjualan bulanan, Wallets per metode pembayaran).
   - 4 Card Metrik Utama (Total Earnings, Total Orders, Koleksi Jam Tangan, Total Diskon Diberikan).
   - Grafik batang perbandingan pendapatan & pajak bulanan (Chart.js).
   - Widget batas target penjualan bulanan & peringatan stok menipis (*low stock alert*).
   - Tabel aktivitas transaksi terkini lengkap dengan pencarian dan filter status.
3. **Transaksi Kasir (POS Screen):**
   - Katalog produk interaktif dengan pencarian instan dan filter kategori.
   - Panel keranjang belanja (*live cart*).
   - **Perhitungan Subtotal**: Akumulasi dinamis harga x kuantitas.
   - **Diskon Bertingkat (*Cascading / Multi-Tier Discounts*)**:
     - Kasir dapat menambahkan beberapa diskon sekaligus (contoh: Diskon Grand Opening 10% + Diskon Member 5% + Potongan Kupon Rp 50.000).
     - Menampilkan rincian potongan pada setiap tingkat diskon.
   - **Pajak (PPN 10%)**: Dihitung otomatis 10% dari Dasar Pengenaan Pajak (DPP).
   - **Kalkulasi Kembalian & Shortcut Tunai**: Tombol cepat uang pas, +50rb, +100rb, dll.
   - Beragam metode pembayaran: Tunai (Cash), QRIS, Transfer Bank, Kartu Debit.
   - Pengurangan stok produk otomatis dengan proteksi ACID Transaction.
4. **Struk & Invoice Pembelian:**
   - Tampilan struk kasir thermal (58mm / 80mm) yang siap cetak langsung (`Ctrl + P`).
   - Rincian produk, nomor invoice unik, diskon bertingkat yang diterapkan, PPN 10%, dan ketentuan garansi resmi jam tangan.
5. **Manajemen Data (CRUD Lengkap):**
   - **Produk Jam Tangan**: SKU/Kode model, nama, brand, kategori, gender, movement mesin, case, strap, harga modal, harga jual, stok fisik, batas minimum stok, dan masa garansi.
   - **Kategori Jam**: Pengelompokan tipe jam (Automatic, Chronograph, Diver, Quartz, Luxury).
   - **Brand & Manufaktur**: Brand jam tangan dan negara asal (Seiko, Rolex, Casio, Tissot, Fossil, dll).
   - **Pelanggan & Member**: Kode member, nama, kontak, akumulasi total belanja, dan tingkatan member (Regular, Silver, Gold, VIP).
   - **Master Diskon**: Pengaturan promo persentase dan nominal tetap.
   - **Pengguna & Profil**: Manajemen kasir dan admin dengan relasi One-to-One profil.
6. **Laporan & Analitik Keuangan:**
   - Filter rentang tanggal fleksibel.
   - Rangkuman total omzet, total diskon, PPN 10% terhimpun, dan volume transaksi.
   - 10 Model Jam Tangan Terlaris (*Top Selling Watches*) beserta estimasi margin keuntungan.
   - Distribusi metode pembayaran.

---

## Struktur Folder & Kode (OOP Architecture)

Aplikasi mengikuti standar PSR-4 dengan pemisahan tanggung jawab yang rapi (*Clean Architecture*):

```
├── app/
│   ├── Core/                  # Framework Core Engine
│   │   ├── Auth.php           # Autentikasi & hak akses pengguna
│   │   ├── Controller.php     # Base Controller
│   │   ├── Database.php       # Koneksi PDO Singleton & Transaction Manager
│   │   ├── Env.php            # Environment Variable Loader (.env)
│   │   ├── Model.php          # Base Active Record / Data Mapper Model
│   │   ├── Request.php        # HTTP Request Helper & Sanitizer
│   │   ├── Response.php       # Redirect & JSON Response Helper
│   │   ├── Router.php         # Fast URL Router & Middleware Dispatcher
│   │   ├── Session.php        # Session, Flash Message & CSRF Engine
│   │   └── View.php           # View Template Renderer
│   ├── Controllers/           # Application Controllers
│   │   ├── AuthController.php
│   │   ├── BrandController.php
│   │   ├── CategoryController.php
│   │   ├── CustomerController.php
│   │   ├── DashboardController.php
│   │   ├── DiscountController.php
│   │   ├── ProductController.php
│   │   ├── ReportController.php
│   │   ├── TransactionController.php
│   │   └── UserController.php
│   ├── Models/                # Database Entities & Relationships
│   │   ├── Brand.php
│   │   ├── Category.php
│   │   ├── Customer.php
│   │   ├── Discount.php
│   │   ├── Product.php
│   │   ├── Transaction.php
│   │   ├── TransactionDiscount.php
│   │   ├── TransactionItem.php
│   │   ├── User.php
│   │   └── UserProfile.php
│   └── Services/              # Business Logic Services
│       ├── PricingCalculator.php  # Perhitungan Subtotal, Diskon Bertingkat, Pajak 10%
│       └── TransactionService.php # ACID Transaction & Pengurangan Stok
├── config/                    # File konfigurasi
├── database/
│   ├── schema.sql             # Skema DDL tabel, PK, FK, & relasi
│   └── seeder.sql             # Data awal jam tangan, user, kategori, brand, transaksi
├── docs/
│   └── DATABASE.md            # Dokumentasi lengkap ERD & relasi tabel
├── public/                    # Web Root
│   ├── assets/
│   │   ├── css/style.css      # Styling khusus modern dashboard
│   │   └── js/pos.js          # Live Cashier & Tiered Discount Engine
│   ├── uploads/               # Direktori gambar produk
│   └── index.php
├── resources/
│   └── views/                 # Template antarmuka pengguna
│       ├── auth/
│       ├── brands/
│       ├── categories/
│       ├── customers/
│       ├── dashboard/
│       ├── discounts/
│       ├── errors/
│       ├── layouts/
│       ├── products/
│       ├── reports/
│       ├── transactions/
│       └── users/
├── routes/
│   └── web.php                # Definisi seluruh rute aplikasi
├── tests/
│   └── Unit/                  # Pengujian Unit dengan PHPUnit
│       ├── ModelTest.php
│       ├── PricingCalculatorTest.php
│       └── TransactionServiceTest.php
├── composer.json
├── phpunit.xml
├── .env
└── index.php                  # Entry Point
```

---

## Relasi Database (MySQL)

Sistem database memiliki relasi terstruktur dan foreign keys:
- **One-to-One**: `users` ↔ `user_profiles` (1 pengguna memiliki 1 profil detail).
- **One-to-Many**: `brands` ↔ `products` (1 brand memiliki banyak produk jam tangan).
- **One-to-Many**: `categories` ↔ `products` (1 kategori memiliki banyak jam tangan).
- **One-to-Many**: `customers` ↔ `transactions` (1 pelanggan memiliki riwayat transaksi).
- **One-to-Many**: `transactions` ↔ `transaction_items` (1 transaksi memiliki banyak item jam tangan).
- **One-to-Many**: `transactions` ↔ `transaction_discounts` (1 transaksi memiliki banyak rincian diskon bertingkat).
- **One-to-Many (Kasir)**: `users` ↔ `transactions` (1 kasir memproses banyak transaksi).

Dokumentasi lengkap dan diagram ERD dapat dibaca di [docs/DATABASE.md](docs/DATABASE.md).

---

## Petunjuk Instalasi & Menjalankan Aplikasi

### 1. Prasyarat Sistem
- **PHP** versi 8.2 atau lebih tinggi (didukung hingga PHP 8.4) dengan ekstensi `pdo_mysql`.
- **MySQL / MariaDB** (Laragon, XAMPP, atau MySQL Server mandiri).
- **Composer**.

### 2. Import Database
Pastikan MySQL Anda sedang berjalan, lalu buat database dan import schema beserta seeder:
```bash
mysql -u root -e "CREATE DATABASE IF NOT EXISTS pos_jam_tangan;"
mysql -u root pos_jam_tangan < database/schema.sql
mysql -u root pos_jam_tangan < database/seeder.sql
```

### 3. Konfigurasi Lingkungan (`.env`)
Periksa file `.env` di direktori proyek dan sesuaikan kredensial MySQL Anda (default Laragon adalah user `root` tanpa password):
```ini
APP_NAME="ChronoCraft POS"
APP_ENV=development
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pos_jam_tangan
DB_USERNAME=root
DB_PASSWORD=

TAX_PERCENTAGE=10.0
CURRENCY_SYMBOL="Rp"
```

### 4. Install Dependensi Autoload & PHPUnit
```bash
composer dump-autoload
```

### 5. Menjalankan di Laragon

Proyek ini telah dikonfigurasikan agar langsung terintegrasi dengan **Laragon** (Junction folder di `C:\laragon\www\ukk` serta konfigurasi virtual host Nginx `auto.ukk.test.conf` sudah disiapkan):

1. **Jalankan Laragon:** Buka aplikasi Laragon, lalu klik **Start All**.
2. **Reload / Restart Laragon:** Klik kanan pada antarmuka Laragon > **Reload** (atau **Nginx** > **Reload**) agar virtual host `ukk.test` terdaftar.
3. **Buka di Browser:**
   - Akses: `http://ukk.test:8080` (atau `http://ukk.test` jika port 80 aktif)
   - Atau menggunakan PHP built-in server: `php -S localhost:8000` lalu buka `http://localhost:8000`

---

## Kredensial Akun Bawaan (Default Login)

| Role | Username | Password | Keterangan |
| :--- | :--- | :--- | :--- |
| **Administrator** | `admin` | `password123` | Akses penuh (Dashboard, Kasir, Produk, Diskon, Pengguna, Laporan) |
| **Kasir** | `kasir1` | `password123` | Akses operasional penjualan dan transaksi |

---

## Menjalankan Pengujian Otomatis (PHPUnit)

Aplikasi dilengkapi unit test komprehensif yang menguji logika bisnis perhitungan subtotal, diskon bertingkat, pajak PPN, pemotongan stok otomatis, dan relasi model.

Panduan lengkap, rincian 15 skenario pengujian, dan contekan tanya jawab sidang UKK dapat dibaca di:
👉 **[TESTING.md](TESTING.md)**

```bash
# Opsi 1: Jalankan semua pengujian via Composer
composer test

# Opsi 2: Tampilkan checklist nama fitur (Disarankan untuk demo UKK)
.\vendor\bin\phpunit --testdox
```

Hasil eksekusi tes:
```text
PHPUnit 13.4.6 by Sebastian Bergmann and contributors.

Runtime:       PHP 8.4.13
Configuration: .../phpunit.xml

...............                                                   15 / 15 (100%)

Time: 00:00.066, Memory: 20.00 MB

OK (15 tests, 51 assertions)
```

---

## Lisensi
Proyek ini dibuat untuk keperluan Uji Kompetensi Keahlian (UKK) Rekayasa Perangkat Lunak / Pengembangan Perangkat Lunak dan Gim (PPLG) - SMK Telkom Malang.
Lisensi: **MIT**.
