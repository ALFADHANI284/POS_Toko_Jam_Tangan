# Panduan Belajar & Dokumentasi Teknis POS Jam Tangan (ChronoCraft)
### Uji Kompetensi Keahlian (UKK) - XII PPLG

Dokumentasi ini disusun sebagai panduan belajar komprehensif untuk memahami seluruh arsitektur, cara kerja, konsep OOP, struktur database, logika perhitungan bisnis, hingga penjelasan mendalam baris kode pada project POS Toko Jam Tangan.

---

## DAFTAR ISI
1. [Konsep Arsitektur & OOP](#1-konsep-arsitektur--oop)
2. [Struktur Folder & Penjelasan Tiap Komponen](#2-struktur-folder--penjelasan-tiap-komponen)
3. [Bedah Kode Inti (Core Engine)](#3-bedah-kode-inti-core-engine)
4. [Bedah Kode Logika Bisnis & Rumus Kasir (Services)](#4-bedah-kode-logika-bisnis--rumus-kasir-services)
5. [Struktur Database & Relasi (Schema)](#5-struktur-database--relasi-schema)
6. [Alur Transaksi Kasir POS (Front-to-Back Flow)](#6-alur-transaksi-kasir-pos-front-to-back-flow)
7. [Unit Testing (PHPUnit)](#7-unit-testing-phpunit)
8. [Tanya Jawab Kesiapan Sidang Ujian UKK](#8-tanya-jawab-kesiapan-sidang-ujian-ukk)

---

## 1. Konsep Arsitektur & OOP

Meskipun **100% PHP Native murni** tanpa framework Laravel/CodeIgniter, project ini dirancang dengan standar industri software engineering:

### A. Pola MVC (Model - View - Controller)
- **Model** (`app/Models/`): Bertugas mengelola data dan berkomunikasi langsung dengan database MySQL via PDO.
- **View** (`resources/views/`): Bertugas menampilkan antarmuka (UI/HTML) kepada pengguna menggunakan Bootstrap 5.
- **Controller** (`app/Controllers/`): Menjadi "jembatan" atau pengatur alur lalu lintas data antara Model dan View.

### B. Prinsip Pemrograman Berorientasi Objek (OOP)
1. **Class & Object**: Semua fungsionalitas dibungkus ke dalam class terstruktur (misal: `Product`, `PricingCalculator`, `Router`).
2. **Inheritance (Pewarisan)**:
   - Semua Controller mewarisi class induk: `class ProductController extends Controller`.
   - Semua Model mewarisi class induk: `class Product extends Model`.
3. **Encapsulation (Pembungkusan Data)**: Penggunaan visibilitas `private`, `protected`, dan `public` untuk membatasi akses properti agar data aman dari modifikasi liar.
4. **Design Pattern: Singleton**:
   - Diterapkan pada class `Database`. Memastikan koneksi database PDO hanya dibuat **satu kali** selama siklus request HTTP, sehingga sangat hemat memori RAM server.
5. **Separation of Concerns (SoC)**:
   - Logika rumus keuangan tidak dicampur di Controller atau View, melainkan diisolasi dalam service khusus: `PricingCalculator`.

---

## 2. Struktur Folder & Penjelasan Tiap Komponen

```text
UKK/
├── app/
│   ├── Controllers/       -> Pengatur logika dan alur aplikasi tiap menu
│   │   ├── AuthController.php        -> Mengatur Login & Logout
│   │   ├── DashboardController.php   -> Mengumpulkan metrik & ringkasan tab
│   │   ├── ProductController.php     -> CRUD Jam Tangan
│   │   ├── CategoryController.php    -> CRUD Kategori (Automatic, Quartz, dll)
│   │   ├── BrandController.php       -> CRUD Merek (Seiko, Rolex, Casio, dll)
│   │   ├── CustomerController.php    -> CRUD Pelanggan & Member Toko
│   │   ├── DiscountController.php    -> CRUD Diskon & Promo Bertingkat
│   │   ├── TransactionController.php -> Kasir POS, Checkout, & Struk
│   │   ├── ReportController.php      -> Laporan Omset & Produk Terlaris
│   │   └── UserController.php        -> CRUD Akun Kasir & Admin
│   ├── Core/              -> Mesin dasar framework native buatan sendiri
│   │   ├── Auth.php                  -> Otentikasi sesi & password_verify
│   │   ├── Controller.php            -> Base Controller (render view & json)
│   │   ├── Database.php              -> Koneksi PDO Singleton & Transaksi ACID
│   │   ├── Env.php                   -> Parser file .env konfigurasi
│   │   ├── helpers.php               -> Fungsi global helper (seperti url())
│   │   ├── Model.php                 -> Base Model CRUD generator
│   │   ├── Request.php               -> Wrapper HTTP request (GET, POST, JSON)
│   │   ├── Response.php              -> Wrapper HTTP response (redirect, json)
│   │   ├── Router.php                -> Routing URL & proteksi middleware
│   │   ├── Session.php               -> Manajemen sesi & token CSRF
│   │   └── View.php                  -> Engine rendering template HTML
│   ├── Models/            -> Jembatan tabel database MySQL
│   │   ├── Brand.php, Category.php, Customer.php, Discount.php
│   │   ├── Product.php, Transaction.php, TransactionItem.php
│   │   ├── TransactionDiscount.php, User.php, UserProfile.php
│   └── Services/          -> Pusat aturan bisnis & matematika
│       ├── PricingCalculator.php     -> Algoritma diskon bertingkat & PPN 10%
│       └── TransactionService.php    -> Alur simpan transaksi & pemotongan stok
├── database/
│   ├── schema.sql         -> Definisi 10 tabel, PK, FK, & relasi
│   └── seeder.sql         -> Data awal/dummy jam tangan, diskon, & user
├── public/
│   ├── assets/
│   │   ├── css/style.css  -> Desain UI SaaS, pill pills, card modern, scrollbar
│   │   └── js/pos.js      -> Logika kasir interaktif di sisi browser
│   ├── uploads/
│   │   └── products/      -> Foto asli jam tangan (Seiko, Rolex, Casio, Tissot, Fossil, Garmin)
│   └── index.php          -> Web server entry point alternatif
├── resources/views/       -> File antarmuka HTML/PHP
│   ├── auth/              -> Form login
│   ├── dashboard/         -> Kartu statistik, grafik, & recent activity
│   ├── layouts/           -> Template induk (app.php & auth.php)
│   └── transactions/      -> Layar kasir (pos.php) & struk (receipt.php)
├── routes/
│   └── web.php            -> Daftar seluruh rute URL sistem
├── tests/
│   └── Unit/              -> Automated test PHPUnit
├── .env                   -> Konfigurasi koneksi MySQL & nama aplikasi
├── composer.json          -> Konfigurasi autoloader PSR-4 & PHPUnit
├── index.php              -> Front Controller utama web
└── phpunit.xml            -> Konfigurasi runner pengujian PHPUnit
```

---

## 3. Bedah Kode Inti (Core Engine)

### A. Front Controller (`index.php`)
```php
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/app/Core/helpers.php';

use App\Core\Env;
use App\Core\Request;
use App\Core\Session;

Env::load(__DIR__ . '/.env'); // 1. Baca konfigurasi database dari .env
Session::start();              // 2. Mulai sesi PHP
$request = new Request();      // 3. Tangkap data request dari browser
$router = require_once __DIR__ . '/routes/web.php';
$router->dispatch($request);   // 4. Arahkan ke Controller yang tepat
```
**Fungsi**: Memastikan setiap permintaan URL masuk melalui 1 gerbang terpusat, memuat session, membaca environment, dan memanggil router.

---

### B. Database Singleton (`app/Core/Database.php`)
```php
class Database
{
    private static ?PDO $instance = null;

    public static function connect(): PDO
    {
        if (self::$instance === null) {
            $host = Env::get('DB_HOST', '127.0.0.1');
            $db   = Env::get('DB_NAME', 'pos_jam_tangan');
            $user = Env::get('DB_USER', 'root');
            $pass = Env::get('DB_PASS', '');
            $dsn  = "mysql:host={$host};port=3306;dbname={$db};charset=utf8mb4";
            
            self::$instance = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        }
        return self::$instance;
    }
}
```
**Poin Penting untuk Ujian**:
- `private static ?PDO $instance`: Menahan objek PDO agar tidak dibuat ulang berulang kali (Pola **Singleton**).
- `PDO::ATTR_EMULATE_PREPARES => false`: Memastikan prepared statement dieksekusi murni di level MySQL server, mencegah celah **SQL Injection**.
- Memiliki fungsi `beginTransaction()`, `commit()`, dan `rollBack()` untuk menjamin keamanan transaksi keuangan (**ACID**).

---

### C. Router Native (`app/Core/Router.php`)
```php
public function add(string $method, string $path, array $handler, array $middlewares = []): void
{
    $this->routes[] = [
        'method' => strtoupper($method),
        'pattern' => $this->convertPathToRegex($path),
        'handler' => $handler,
        'middlewares' => $middlewares,
    ];
}
```
**Fungsi**:
- Menerjemahkan rute seperti `/products/edit/{id}` menjadi regex untuk menangkap parameter `id`.
- Menjalankan middleware keamanan:
  - `auth`: Menolak pengunjung yang belum login dan melempar ke halaman `/login`.
  - `admin`: Menolak kasir biasa jika mencoba mengakses halaman sensitif (seperti menu User Manajemen).

---

### D. Keamanan CSRF & Hash Password
1. **CSRF (Cross-Site Request Forgery)** pada `app/Core/Session.php`:
   - `Session::csrfToken()` membuat token acak 32-byte unik: `bin2hex(random_bytes(32))`.
   - Form menyertakan input tersembunyi: `<input type="hidden" name="_csrf_token" value="...">`.
   - Controller memvalidasi token ini sebelum data disimpan.
2. **Password Hashing** pada `app/Core/Auth.php`:
   - Menggunakan algoritma **Bcrypt** modern standar industri PHP: `password_hash($password, PASSWORD_BCRYPT)`.
   - Password asli tidak pernah disimpan dalam database dalam bentuk teks biasa.

---

## 4. Bedah Kode Logika Bisnis & Rumus Kasir (Services)

### A. Algoritma Diskon Bertingkat & PPN 10% (`app/Services/PricingCalculator.php`)
Di toko jam tangan, promosi sering kali bertingkat (*multi-tier cascading discount*), contoh: **Diskon 10% + Tambahan Voucher Rp 50.000**.

Rumus cascading adalah: **Diskon ke-2 dihitung dari sisa harga setelah dipotong Diskon ke-1**.

```php
public function computeTieredDiscounts(float $subtotal, array $discounts): array
{
    $currentBase = $subtotal;
    $totalDiscount = 0.0;
    $tierBreakdown = [];

    foreach ($discounts as $order => $discount) {
        $type = $discount['type'] ?? 'percentage';
        $val  = (float)($discount['value'] ?? 0);
        $name = $discount['name'] ?? ('Diskon Tingkat ' . ($order + 1));

        $stepDiscount = 0.0;
        if ($currentBase > 0) {
            if ($type === 'percentage') {
                $pct = min(100.0, max(0.0, $val));
                $stepDiscount = $currentBase * ($pct / 100.0);
            } elseif ($type === 'fixed') {
                $stepDiscount = min($currentBase, $val);
            }
            $stepDiscount = round($stepDiscount, 2);
            $currentBase -= $stepDiscount;
            $totalDiscount += $stepDiscount;
        }

        $tierBreakdown[] = [
            'step_order' => $order + 1,
            'name' => $name,
            'calculated_amount' => $stepDiscount,
            'remaining_base' => max(0.0, $currentBase)
        ];
    }

    return [
        'total_discount' => round($totalDiscount, 2),
        'taxable_base' => max(0.0, round($currentBase, 2)),
        'tiers' => $tierBreakdown,
    ];
}
```

#### Alur Lengkap Perhitungan:
1. **Subtotal** = $\sum (\text{Harga Produk} \times \text{Jumlah Beli})$.
2. **Total Diskon** = Hasil akumulasi potongan bertingkat.
3. **Dasar Pengenaan Pajak (DPP)** = $\text{Subtotal} - \text{Total Diskon}$.
4. **Pajak PPN (10%)** = $\text{DPP} \times 10\%$.
5. **Grand Total** = $\text{DPP} + \text{Pajak PPN}$.
6. **Kembalian** = $\text{Nominal Diterima} - \text{Grand Total}$.

---

### B. Eksekusi Atomic Checkout (`app/Services/TransactionService.php`)
Ketika kasir menekan tombol **"Bayar & Cetak Struk"**, proses berikut terjadi:
1. **Validasi Stok**: Mengecek apakah stok jam tangan di database mencukupi.
2. **Hitung Finansial**: Memanggil `PricingCalculator`.
3. **Buka Database Transaction**: `Database::beginTransaction()`.
4. **Insert `transactions`**: Menyimpan header penjualan (no. invoice, ID/nama kasir, nama pelanggan, grand total).
5. **Insert `transaction_items`**: Menyimpan setiap jam tangan yang dibeli.
6. **Potong Stok Otomatis**: Menjalankan query `UPDATE products SET stock = stock - :qty WHERE id = :id`.
7. **Insert `transaction_discounts`**: Menyimpan riwayat diskon berjenjang yang dipakai.
8. **Commit**: `Database::commit()`. Jika di tengah jalan terjadi mati listrik atau error, sistem otomatis memanggil `Database::rollBack()`, sehingga stok tidak akan berkurang secara keliru.

---

## 5. Struktur Database & Relasi (Schema)

Database `pos_jam_tangan` terdiri dari **10 tabel yang saling terelasi**:

```
+---------------+       1 : 1       +-------------------+
|     users     | ----------------- |   user_profiles   |
+---------------+                   +-------------------+
        | 1
        |
        | N
+---------------+       N : 1       +-------------------+
| transactions  | ----------------- |     customers     |
+---------------+                   +-------------------+
    | 1       | 1
    |         +-------------------------+
    | N                                 | N
+-------------------+       +---------------------------+
| transaction_items |       |   transaction_discounts   |
+-------------------+       +---------------------------+
        | N                                 | N
        | 1                                 | 1 (opsional)
+-------------------+               +-------------------+
|     products      |               |     discounts     |
+-------------------+               +-------------------+
    | N           | N
    | 1           | 1
+-----------+   +------------+
|  brands   |   | categories |
+-----------+   +------------+
```

### Jenis-Jenis Relasi yang Dipakai:
1. **One-to-One (1:1)**:
   - Tabel `users` ke `user_profiles`. Satu akun login memiliki tepat satu profil detail (nama lengkap, no hp, alamat).
   - *Foreign Key*: `user_profiles.user_id` mereferensikan `users.id` dengan opsi `ON DELETE CASCADE`.
2. **One-to-Many (1:N)**:
   - `brands` &rarr; `products`: Satu merek (misal: Seiko) memiliki banyak model jam.
   - `categories` &rarr; `products`: Satu kategori (misal: Diver Watch) memiliki banyak produk jam.
   - `transactions` &rarr; `transaction_items`: Satu struk transaksi memiliki banyak item jam yang dibeli.
   - `transactions` &rarr; `transaction_discounts`: Satu transaksi kasir bisa menampung banyak tingkat diskon.
   - `customers` &rarr; `transactions`: Satu pelanggan/member bisa melakukan banyak transaksi berulang.

---

## 6. Alur Transaksi Kasir POS (Front-to-Back Flow)

```mermaid
sequenceDiagram
    autonumber
    actor Kasir
    participant POS_UI as POS Browser (pos.js)
    participant TransController as TransactionController
    participant TxService as TransactionService
    participant Calculator as PricingCalculator
    participant DB as MySQL Database

    Kasir->>POS_UI: 1. Klik Jam Tangan & Terapkan Diskon Bertingkat
    Kasir->>POS_UI: 2. Pilih Member atau Ketik Nama Pelanggan Umum
    Kasir->>POS_UI: 3. Masukkan Nominal Uang Tunai
    POS_UI->>POS_UI: 4. Hitung Real-time Subtotal, DPP, PPN 10%, Kembalian
    Kasir->>POS_UI: 5. Klik "Bayar & Cetak Struk"
    POS_UI->>TransController: POST /pos/checkout (JSON Payload)
    TransController->>TxService: createTransaction(payload)
    TxService->>Calculator: computeFullTransaction()
    TxService->>DB: Database::beginTransaction()
    TxService->>DB: INSERT INTO transactions
    TxService->>DB: INSERT INTO transaction_items
    TxService->>DB: UPDATE products (Stok Berkurang)
    TxService->>DB: INSERT INTO transaction_discounts
    TxService->>DB: Database::commit()
    TxService-->>TransController: Return Transaction ID & Invoice No
    TransController-->>POS_UI: JSON {success: true, redirect_url: ...}
    POS_UI->>Kasir: Redirect ke Halaman Struk & Cetak Thermal
```

---

## 7. Unit Testing (PHPUnit)

Untuk membuktikan kualitas kode bebas bug (*clean code*), project ini dilengkapi 15 unit test otomatis.

### Cara Menjalankan Uji Coba:
Buka terminal di root project dan jalankan:
```bash
composer test
# atau untuk checklist rapi:
.\vendor\bin\phpunit --testdox
```
> Panduan lengkap dan contekan tanya jawab sidang UKK seputar pengujian: **[TESTING.md](TESTING.md)**

### Hasil Pengujian:
```text
PHPUnit 13.4.6 by Sebastian Bergmann and contributors.

Runtime:       PHP 8.4
Configuration: D:\...\UKK\phpunit.xml

...............                                                   15 / 15 (100%)

Time: 00:00.224, Memory: 20.00 MB

OK (15 tests, 51 assertions)
```

### Ruang Lingkup yang Diuji:
1. [`PricingCalculatorTest.php`](file:///D:/Alfa%20Dhani/Sekolah/SMK%20TELKOM/XII%20PPLG%201/UKK/tests/Unit/PricingCalculatorTest.php):
   - Uji hitung subtotal multi-produk.
   - Uji diskon persentase dan diskon nominal.
   - Uji pemotongan diskon bertingkat (*cascading tier order*).
   - Uji nilai batas maksimal diskon (*discount capping*).
   - Uji keakuratan perhitungan PPN 10%.
   - Uji uang kembalian dan validasi uang kurang.
2. [`TransactionServiceTest.php`](file:///D:/Alfa%20Dhani/Sekolah/SMK%20TELKOM/XII%20PPLG%201/UKK/tests/Unit/TransactionServiceTest.php):
   - Uji penolakan transaksi jika stok jam tidak mencukupi (`RuntimeException`).
   - Uji pemotongan stok fisik di database saat checkout berhasil.
   - Uji penyimpanan nama khusus pelanggan walk-in / tamu umum.
3. [`ModelTest.php`](file:///D:/Alfa%20Dhani/Sekolah/SMK%20TELKOM/XII%20PPLG%201/UKK/tests/Unit/ModelTest.php):
   - Uji koneksi database Singleton dan operasi CRUD dasar.

---

## 8. Tanya Jawab Kesiapan Sidang Ujian UKK

Berikut rangkuman jawaban untuk pertanyaan yang paling sering diajukan oleh guru/penguji:

### Q1: "Mengapa aplikasi ini menggunakan arsitektur MVC padahal PHP Native?"
> **Jawaban**: Arsitektur MVC memisahkan antara data bisnis (Model), logika alur (Controller), dan antarmuka tampilan (View). Dengan pola ini, kode menjadi rapi, mudah dirawat (*maintainable*), terhindar dari spageti kode (HTML bercampur query SQL di satu file), dan mudah diuji dengan PHPUnit.

### Q2: "Bagaimana cara aplikasi Anda mencegah serangan SQL Injection?"
> **Jawaban**: Seluruh komunikasi ke database di class `app/Core/Model.php` dan `Database.php` menggunakan **PDO Prepared Statements** dengan placeholder `:parameter` dan opsi `PDO::ATTR_EMULATE_PREPARES => false`. Data dari input pengguna diperlakukan murni sebagai parameter teks, bukan sintaks perintah SQL yang dapat dieksekusi.

### Q3: "Bagaimana cara kerja diskon bertingkat di aplikasi ini?"
> **Jawaban**: Dikelola oleh class `PricingCalculator`. Perhitungan bersifat cascading berurutan: Diskon pertama memotong subtotal produk. Jika ada diskon kedua (misal voucher tambahan), potongannya dihitung dari sisa harga setelah dipotong diskon pertama, bukan dari subtotal awal. Sisa akhir menjadi Dasar Pengenaan Pajak (DPP) sebelum dikenai PPN 10%.

### Q4: "Bagaimana jika terjadi error saat transaksi kasir menyimpan produk ke-3?"
> **Jawaban**: Aplikasi menggunakan **Database Transaction (ACID)** dengan `Database::beginTransaction()`. Jika ada satu query yang gagal atau stok tidak cukup, blok `catch` akan memanggil `Database::rollBack()`. Seluruh data yang sempat tersimpan dibatalkan otomatis dan stok tidak akan terpotong secara salah.

### Q5: "Apa fungsi file composer.json jika ini PHP Native?"
> **Jawaban**: Di project ini `composer.json` digunakan untuk 2 fungsi utama:
> 1. Mengaktifkan **PSR-4 Autoloading** (`"App\\": "app/"`), sehingga class dipanggil otomatis oleh PHP tanpa `require_once` manual di setiap file.
> 2. Memuat dependensi pengujian otomatis **PHPUnit** untuk pengujian unit testing.

---
*Dokumen ini dibuat secara khusus untuk persiapan ujian UKK SMK Telkom - Konsentrasi Keahlian PPLG.*
