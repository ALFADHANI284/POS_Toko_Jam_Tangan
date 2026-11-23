# ChronoCraft POS - Sistem Point of Sale Toko Jam Tangan

<div align="center">

![PHP Version](https://img.shields.io/badge/PHP-8.2%20--%208.4-777bb4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0%2B-4479a1?style=for-the-badge&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3.3-7952b3?style=for-the-badge&logo=bootstrap&logoColor=white)
![PHPUnit](https://img.shields.io/badge/PHPUnit-13.4-3c873a?style=for-the-badge&logo=php&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-orange?style=for-the-badge)

<p align="center">
  <strong>Aplikasi Kasir (Point of Sale) Modern, Responsif, dan Presisi Khusus Toko / Butik Jam Tangan Mewah</strong><br>
  Dibangun dengan <em>PHP Native Berorientasi Objek (OOP)</em>, <em>Clean MVC Architecture</em>, <em>MySQL Database</em>, dan <em>Automated Unit Testing (PHPUnit)</em>.
  <br>
  <em>Uji Kompetensi Keahlian (UKK) - Rekayasa Perangkat Lunak (PPLG) - SMK Telkom Malang</em>
</p>

</div>

---

## 📌 Daftar Isi
1. [Tentang Proyek](#-tentang-proyek)
2. [Galeri Antarmuka Aplikasi (Screenshots)](#-galeri-antarmuka-aplikasi-screenshots)
3. [Teknologi yang Digunakan](#-teknologi-yang-digunakan-tech-stack)
4. [Fitur-Fitur Utama](#-fitur-fitur-utama)
5. [Arsitektur & Struktur Folder](#-arsitektur--struktur-folder-psr-4)
6. [Skema & Relasi Database](#-skema--relasi-database-mysql)
7. [Petunjuk Instalasi & Menjalankan](#-petunjuk-instalasi--menjalankan-aplikasi)
8. [Akun Pengguna Bawaan](#-kredensial-akun-bawaan-default-login)
9. [Automated Unit Testing (PHPUnit)](#-automated-unit-testing-phpunit)
10. [Lisensi & Penulis](#-lisensi--penulis)

---

## 📖 Tentang Proyek

**ChronoCraft POS** adalah sistem aplikasi kasir dan manajemen ritel jam tangan yang dirancang dengan antarmuka elegan, bersih, dan modern mengacu pada standar dashboard SaaS kelas dunia. 

Aplikasi ini tidak hanya menyediakan operasional kasir harian, tetapi juga menyelesaikan tantangan matematis ritel nyata seperti **Diskon Bertingkat (*Cascading / Multi-Tier Discounts*)** dengan validasi minimal belanja, perhitungan **Pajak Pertambahan Nilai (PPN 10%)** yang presisi dari Dasar Pengenaan Pajak (DPP), integrasi cetak **Struk Kasir Thermal (58mm/80mm)**, proteksi stok minus dengan **ACID Transaction**, hingga fitur **Tema Gelap & Terang (*Dark/Light Mode*)**.

---

## 🖼️ Galeri Antarmuka Aplikasi (Screenshots)

Berikut adalah dokumentasi tangkapan layar antarmuka dari fitur-fitur utama **ChronoCraft POS**:

### 1. Dashboard Overview
Rangkuman analitik keuangan real-time, 4 kartu ringkasan omzet & pesanan, grafik penjualan bulanan (Chart.js), status dompet saldo pembayaran, dan peringatan jam tangan dengan stok menipis (*low stock alert*).

<div align="center">
  <img src="images/dashboard.png" alt="Dashboard Overview" width="95%" style="border-radius: 12px; box-shadow: 0 8px 30px rgba(0,0,0,0.12);">
</div>

---

### 2. Mesin Kasir & Transaksi POS (Point of Sale)
Layar kasir interaktif dengan pencarian cepat produk, filter kategori, keranjang belanja dinamis (*live cart*), pemilihan member pelanggan, kalkulator kembalian uang pas/cepat, serta penerapan diskon bertingkat dan perhitungan PPN 10% otomatis.

<div align="center">
  <img src="images/pos.png" alt="Mesin Kasir POS" width="95%" style="border-radius: 12px; box-shadow: 0 8px 30px rgba(0,0,0,0.12);">
</div>

---

### 3. Manajemen Master Data (Produk, Kategori, Brand, & Member)
Antarmuka terpadu untuk mengelola seluruh data inventaris toko: spesifikasi lengkap jam tangan (SKU, diameter case, material strap, mesin movement, masa garansi), kategori tipe jam, merek resmi manufaktur, dan basis data member pelanggan.

<div align="center">
  <img src="images/manajemen-produk,%20kategori,%20brand,%20member.png" alt="Manajemen Master Data" width="95%" style="border-radius: 12px; box-shadow: 0 8px 30px rgba(0,0,0,0.12);">
</div>

---

### 4. Program Diskon Bertingkat & Kupon Promo
Halaman konfigurasi kupon diskon persentase (%) dan potongan nominal tetap (Rp) dengan pengaturan batasan minimal pembelian (*minimum purchase*) dan batas maksimal potongan.

<div align="center">
  <img src="images/diskon.png" alt="Program Diskon Bertingkat" width="95%" style="border-radius: 12px; box-shadow: 0 8px 30px rgba(0,0,0,0.12);">
</div>

---

### 5. Laporan & Analitik Penjualan
Pusat analitik performa bisnis dengan filter rentang tanggal fleksibel, rangkuman pendapatan bersih, akumulasi diskon, total PPN yang dihimpun, daftar 10 jam tangan terlaris (*Top Selling Models*), serta perbandingan metode pembayaran.

<div align="center">
  <img src="images/reports.png" alt="Laporan dan Analitik Penjualan" width="95%" style="border-radius: 12px; box-shadow: 0 8px 30px rgba(0,0,0,0.12);">
</div>

---

### 6. Manajemen Akun & Pengguna
Pengaturan hak akses multi-role (Administrator & Kasir) dengan relasi profil pengguna terpadu, status keaktifan akun, dan keamanan kata sandi terenkripsi.

<div align="center">
  <img src="images/account.png" alt="Manajemen Akun dan Profil Pengguna" width="95%" style="border-radius: 12px; box-shadow: 0 8px 30px rgba(0,0,0,0.12);">
</div>

---

## 🛠️ Teknologi yang Digunakan (Tech Stack)

### **Backend Engine**
* **PHP 8.2 - 8.4 (Pure OOP)**: Mengimplementasikan paradigma Pemrograman Berorientasi Objek penuh (Encapsulation, Inheritance, Abstraction, Polymorphism).
* **Custom MVC Architecture**: Arsitektur Clean Code mandiri tanpa framework (Core: Router, Request, Response, Controller, Model, View, Session, Auth).
* **PSR-4 Autoloading**: Standar pemuatan file otomatis melalui Composer tanpa require manual.
* **BCRYPT Hashing & CSRF Protection**: Standar keamanan kata sandi industri dan proteksi request cross-site.

### **Database & Persistensi Data**
* **MySQL 8.0 / MariaDB**: Engine InnoDB dengan relasi Foreign Key terindeks (*Cascade* & *Restrict*).
* **PDO Singleton Driver**: Koneksi database efisien dan aman dari celah SQL Injection dengan Prepared Statements.
* **ACID Transactions**: Mekanisme `beginTransaction()`, `commit()`, dan `rollBack()` untuk menjamin keutuhan data transaksi dan pemotongan stok.

### **Frontend & User Interface (UI/UX)**
* **Bootstrap 5.3.3**: Framework responsif modern dengan utility classes dan grid system.
* **Bootstrap Icons 1.11.3**: Pustaka icon vektor modern.
* **Chart.js**: Visualisasi data grafik batang pendapatan dan pajak bulanan.
* **Inter Typography**: Font modern dari Google Fonts untuk kenyamanan visual.
* **Custom Theme Switcher**: Dukungan **Dark Mode & Light Mode** dengan CSS Variables dan persistensi `localStorage`.

### **Pengujian & Quality Assurance**
* **PHPUnit 13.4**: Framework Automated Unit Testing dengan 16 skenario pengujian komprehensif (52 assertions).

---

## ✨ Fitur-Fitur Utama

1. **Autentikasi & Otorisasi Multi-Role**:
   - Hak akses terpisah antara **Administrator** (akses penuh ke sistem dan master data) dan **Kasir** (akses transaksi operasional).
   - Pengamanan sesi terisolasi, enkripsi password BCRYPT, dan token anti-CSRF pada setiap formulir.

2. **Kalkulasi Finansial Presisi & Diskon Bertingkat (*Cascading*)**:
   - Menghitung diskon berjenjang (contoh: Diskon Grand Opening 10% memotong subtotal, lalu Diskon Member 5% dihitung dari sisa harga potongan pertama).
   - Validasi batas minimal belanja (*minimum purchase*) dengan alert interaktif otomatis.
   - Perhitungan otomatis PPN 10% dari Dasar Pengenaan Pajak (DPP).

3. **Struk Kasir Thermal Siap Cetak (*Thermal Receipt Print*)**:
   - Format struk ukuran 58mm / 80mm standar mesin kasir thermal.
   - Dilengkapi nomor invoice unik, rincian produk, tingkat diskon, PPN, uang bayar, uang kembalian, dan ketentuan garansi toko.
   - Cetak langsung melalui browser (`Ctrl + P`) dengan stylesheet cetak rapi (`@media print`).

4. **Kontrol Inventaris & Proteksi Stok Minus**:
   - Validasi stok sebelum pesanan diproses. Jika kuantitas melampaui stok gudang, sistem otomatis membatalkan (*rollback*) transaksi.
   - Peringatan dini stok menipis (*Low Stock Alert*) pada dashboard.

5. **Mode Gelap / Terang (*Dark/Light Mode*)**:
   - Tombol toggle di sudut kiri atas layar untuk beralih mode visual sesuai preferensi pengguna.
   - Preferensi tersimpan otomatis sehingga tidak hilang saat berpindah halaman atau me-reload browser.

---

## 📂 Arsitektur & Struktur Folder (PSR-4)

Aplikasi dibangun dengan pemisahan tanggung jawab (*Separation of Concerns*) yang disiplin:

```text
├── app/
│   ├── Core/                  # Mesin Dasar Framework MVC
│   │   ├── Auth.php           # Autentikasi & pengecekan role
│   │   ├── Controller.php     # Base Controller dengan render view
│   │   ├── Database.php       # PDO Singleton & Transaction Manager
│   │   ├── Env.php            # Parser file .env
│   │   ├── Model.php          # Active Record Data Mapper
│   │   ├── Request.php        # HTTP Request & Sanitizer
│   │   ├── Response.php       # Redirect & JSON Response
│   │   ├── Router.php         # Fast URL Dispatcher
│   │   ├── Session.php        # Sesi & CSRF Engine
│   │   └── View.php           # Template Renderer
│   ├── Controllers/           # Logika Pengendali Aplikasi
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
│   ├── Models/                # Representasi Entitas Basis Data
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
│       ├── PricingCalculator.php  # Rumus Subtotal, Diskon Bertingkat, PPN 10%
│       └── TransactionService.php # ACID Transaction, Validasi Stok, & Simpan Transaksi
├── database/
│   ├── schema.sql             # Skema DDL Tabel, PK, FK, & Relasi
│   └── seeder.sql             # Data Seeder Awal (Produk, User, Kategori, Brand, Promo)
├── docs/
│   └── DATABASE.md            # Dokumentasi Skema & Relasi Database Lengkap
├── images/                    # Gambar Tangkapan Layar untuk Dokumentasi
├── public/                    # Web Root (Titik Masuk Publik)
│   ├── assets/
│   │   ├── css/style.css      # Styling Khusus (Modern SaaS & Dark Theme)
│   │   └── js/pos.js          # Mesin Interaktif Kasir & Diskon Bertingkat
│   └── index.php              # Front Controller
├── resources/
│   └── views/                 # File Template Antarmuka (Views)
│       ├── auth/              # Halaman Login
│       ├── dashboard/         # Halaman Dashboard Overview
│       ├── layouts/           # Master Layout (app.php & auth.php)
│       ├── products/          # Master Produk Jam Tangan
│       ├── reports/           # Laporan Analitik
│       └── transactions/      # Layar Kasir POS & Struk
├── routes/
│   └── web.php                # Registrasi Seluruh Route URL
├── tests/
│   └── Unit/                  # Automated Unit Tests (PHPUnit)
│       ├── ModelTest.php
│       ├── PricingCalculatorTest.php
│       └── TransactionServiceTest.php
├── composer.json              # Autoload PSR-4 & Dependensi
├── phpunit.xml                # Konfigurasi Pengujian PHPUnit
├── TESTING.md                 # Panduan Lengkap Pengujian & Sidang UKK
└── .env                       # Konfigurasi Environment Aplikasi
```

---

## 🗄️ Skema & Relasi Database (MySQL)

Arsitektur database mengadopsi standarisasi normalisasi data relasional:

| Tipe Relasi | Antar Tabel | Keterangan |
| :--- | :--- | :--- |
| **One-to-One** | `users` ↔ `user_profiles` | Setiap user akun memiliki tepat satu profil biodata. |
| **One-to-Many** | `brands` ↔ `products` | Satu merek (Seiko, Rolex, Casio) memiliki banyak tipe jam tangan. |
| **One-to-Many** | `categories` ↔ `products` | Satu kategori (Automatic, Diver, Chrono) menaungi banyak produk. |
| **One-to-Many** | `customers` ↔ `transactions` | Satu member pelanggan memiliki banyak riwayat transaksi. |
| **One-to-Many** | `users` (kasir) ↔ `transactions` | Satu kasir dapat melayani banyak transaksi penjualan. |
| **Junction (1-to-N)** | `transactions` ↔ `transaction_items` | Merincikan item produk dan kuantitas dalam satu transaksi. |
| **Junction (1-to-N)** | `transactions` ↔ `transaction_discounts` | Merincikan tingkat-tingkat diskon yang diterapkan secara bertingkat. |

---

## 🚀 Petunjuk Instalasi & Menjalankan Aplikasi

### 1. Prasyarat Perangkat Lunak
- **PHP** versi 8.2 atau lebih tinggi (mendukung PHP 8.4) dengan ekstensi `pdo_mysql`.
- **MySQL Server / MariaDB** (melalui Laragon, XAMPP, atau MySQL mandiri).
- **Composer** (untuk autoloading PSR-4 dan PHPUnit).
- Browser modern (Google Chrome, Microsoft Edge, atau Mozilla Firefox).

### 2. Kloning / Ekstrak Proyek
Buka terminal di direktori proyek:
```bash
cd "D:\Alfa Dhani\Sekolah\SMK TELKOM\XII PPLG 1\UKK"
```

### 3. Konfigurasi Basis Data
Buka MySQL dan buat database baru, lalu import file skema dan data awal:
```bash
# Membuat Database
mysql -u root -e "CREATE DATABASE IF NOT EXISTS pos_jam_tangan;"

# Import Struktur Tabel
mysql -u root pos_jam_tangan < database/schema.sql

# Import Data Awal (Seeder)
mysql -u root pos_jam_tangan < database/seeder.sql
```

### 4. Konfigurasi File Lingkungan (`.env`)
Pastikan file `.env` sudah sesuai dengan pengaturan server lokal Anda:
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

### 5. Generate Autoload Composer
Jalankan perintah ini untuk memastikan pemetaan class berjalan:
```bash
composer dump-autoload
```

### 6. Menjalankan Server Aplikasi
Jalankan server pengembangan bawaan PHP:
```bash
php -S localhost:8000 -t public
```
Akses aplikasi melalui browser di alamat: **`http://localhost:8000`**

---

## 🔐 Kredensial Akun Bawaan (Default Login)

Sistem telah dilengkapi akun default untuk keperluan demo pengujian:

| Role Akses | Username | Password | Hak Akses Fitur |
| :--- | :--- | :--- | :--- |
| **Administrator** | `admin` | `password` *(atau `password123`)* | Dashboard, Kasir, Master Produk, Brand, Kategori, Diskon, Member, Laporan, & Manajemen User. |
| **Kasir** | `kasir` | `password` *(atau `password123`)* | Dashboard, Operasional Kasir POS, dan Cetak Struk Penjualan. |

---

## 🧪 Automated Unit Testing (PHPUnit)

Untuk menjamin keandalan rumus keuangan dan integritas data, proyek ini dilengkapi dengan **Automated Unit Testing** menggunakan **PHPUnit 13**.

### Perintah Menjalankan Tes:
```bash
# Opsi 1: Format Checklist Rapi (Sangat Direkomendasikan untuk Demo UKK)
.\vendor\bin\phpunit --testdox

# Opsi 2: Jalan Cepat via Composer
composer test
```

### Hasil Eksekusi Pengujian:
```text
PHPUnit 13.4.6 by Sebastian Bergmann and contributors.

Runtime:       PHP 8.4.13
Configuration: ...\phpunit.xml

Model (Tests\Unit\Model)
 ✔ User and profile one to one relationship
 ✔ Product belongs to brand and category
 ✔ Category and brand counts
 ✔ Discount lookup by code
 ✔ Customer search

Pricing Calculator (Tests\Unit\PricingCalculator)
 ✔ Calculate subtotal with valid items
 ✔ Calculate subtotal throws exception on negative values
 ✔ Tiered discounts cascading
 ✔ Tiered discounts with fixed and percentage combination
 ✔ Tiered discounts capped at subtotal
 ✔ Calculate tax at 10 percent
 ✔ Compute full transaction flow

Transaction Service (Tests\Unit\TransactionService)
 ✔ Insufficient stock throws exception
 ✔ Successful transaction creation and stock deduction
 ✔ Walk in customer custom name is preserved
 ✔ Discount with min purchase throws exception if subtotal insufficient

OK (16 tests, 52 assertions)
```

> 📘 Dokumentasi rinci seputar materi pengujian dan panduan menjawab pertanyaan penguji dapat dibaca di **[TESTING.md](TESTING.md)**.

---

## 📄 Lisensi & Penulis

Proyek ini dikembangkan secara khusus sebagai portofolio dan pemenuhan **Uji Kompetensi Keahlian (UKK)**:
* **Pengembang**: Alfa Dhani
* **Kelas**: XII PPLG 1
* **Sekolah**: SMK Telkom Malang
* **Lisensi**: [MIT License](LICENSE)

---
<div align="center">
  <sub>Dibuat dengan dedikasi penuh untuk standar rekayasa perangkat lunak modern. &copy; 2026 ChronoCraft POS.</sub>
</div>
