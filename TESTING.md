# Panduan Lengkap Unit Testing (PHPUnit) - ChronoCraft POS
### Uji Kompetensi Keahlian (UKK) - XII PPLG 1

Dokumentasi ini disusun khusus sebagai panduan praktis dan persiapan ujian/sidang UKK mengenai pengujian otomatis (*Automated Unit Testing*) menggunakan **PHPUnit 13**.

---

## 1. Mengapa Ada Unit Testing pada Aplikasi Ini?

Di industri software profesional, aplikasi finansial/kasir (POS) tidak boleh hanya diuji secara manual dengan klik-klik di browser. Unit testing memberikan jaminan:
1. **Presisi Finansial**: Rumus subtotal, diskon bertingkat (*cascading*), dan PPN terbukti 100% akurat tanpa selisih 1 rupiah pun.
2. **Keamanan Transaksi & Stok**: Mencegah stok minus dan memastikan transaksi dibatalkan (*rollback*) jika ada kendala.
3. **Nilai Plus Signifikan dalam UKK**: Menunjukkan pemahaman standar rekayasa perangkat lunak modern (*Clean Code*, Test-Driven Development).

---

## 2. Cara Menjalankan Testing di Terminal

Buka terminal (PowerShell, Command Prompt, atau Terminal VS Code) di folder project:

### A. Perintah Paling Cepat (Composer)
```bash
composer test
```

### B. Format Checklist Rapi (Sangat Direkomendasikan untuk Demo Penguji)
Perintah ini akan menampilkan nama-nama pengujian dalam bentuk kalimat bahasa Inggris yang dicentang hijau:
```bash
.\vendor\bin\phpunit --testdox
```

### C. Menjalankan File Tertentu Saja
* **Hanya tes rumus harga, diskon, dan pajak:**
  ```bash
  .\vendor\bin\phpunit tests/Unit/PricingCalculatorTest.php
  ```
* **Hanya tes transaksi kasir & pemotongan stok:**
  ```bash
  .\vendor\bin\phpunit tests/Unit/TransactionServiceTest.php
  ```
* **Hanya tes relasi database (One-to-One dsb):**
  ```bash
  .\vendor\bin\phpunit tests/Unit/ModelTest.php
  ```

### D. Menjalankan 1 Fungsi Saja (Filter)
```bash
.\vendor\bin\phpunit --filter testTieredDiscountsCascading
```

---

## 3. Rincian Skenario yang Diuji (16 Tests, 52 Assertions)

### A. PricingCalculatorTest (`tests/Unit/PricingCalculatorTest.php`)
Menguji class `App\Services\PricingCalculator` yang bertanggung jawab atas seluruh matematika transaksi:

| No | Nama Test Method | Skenario Pengujian |
| :--- | :--- | :--- |
| 1 | `testCalculateSubtotalWithValidItems` | Memastikan perkalian `harga x kuantitas` multi-barang dihitung tepat. |
| 2 | `testCalculateSubtotalThrowsExceptionOnNegativeValues` | Memastikan sistem melempar error (`InvalidArgumentException`) jika harga/qty bernilai minus. |
| 3 | `testTieredDiscountsCascading` | Menguji diskon bertingkat (misal: 10% pertama memotong harga, lalu 5% kedua dihitung dari sisa harga setelah potongan pertama). |
| 4 | `testTieredDiscountsWithFixedAndPercentageCombination` | Menguji kombinasi diskon persentase (%) dan kupon nominal tetap (Rp). |
| 5 | `testTieredDiscountsCappedAtSubtotal` | Memastikan total potongan diskon tidak pernah melebihi harga subtotal (tidak boleh bernilai negatif). |
| 6 | `testCalculateTaxAt10Percent` | Memastikan PPN dihitung presisi dari Dasar Pengenaan Pajak (DPP). |
| 7 | `testComputeFullTransactionFlow` | Menguji alur lengkap: Subtotal &rarr; Diskon Bertingkat &rarr; DPP &rarr; Pajak &rarr; Grand Total &rarr; Uang Kembalian. |

### B. TransactionServiceTest (`tests/Unit/TransactionServiceTest.php`)
Menguji class `App\Services\TransactionService` yang mengatur integritas transaksi kasir:

| No | Nama Test Method | Skenario Pengujian |
| :--- | :--- | :--- |
| 8 | `testInsufficientStockThrowsException` | Memastikan transaksi **ditolak seketika** jika stok jam tangan di gudang tidak mencukupi jumlah pembelian. |
| 9 | `testSuccessfulTransactionCreationAndStockDeduction` | Memastikan transaksi sukses tersimpan di database dan **stok jam otomatis berkurang** secara tepat. |
| 10 | `testWalkInCustomerCustomNameIsPreserved` | Memastikan kasir dapat mengetik nama manual untuk pelanggan umum/walk-in tanpa mendaftarkan member. |
| 11 | `testDiscountWithMinPurchaseThrowsExceptionIfSubtotalInsufficient` | Memastikan transaksi **ditolak** jika memilih diskon promo yang belum memenuhi syarat minimal pembelian. |

### C. ModelTest (`tests/Unit/ModelTest.php`)
Menguji integritas data model dan relasi tabel:

| No | Nama Test Method | Skenario Pengujian |
| :--- | :--- | :--- |
| 12 | `testUserAndProfileOneToOneRelationship` | Memastikan relasi One-to-One tabel `users` dan `user_profiles` terhubung dengan benar. |
| 13 | `testProductBelongsToBrandAndCategory` | Memastikan jam tangan terelasi dengan benar ke Brand (Seiko, Rolex, dll) dan Kategori (Automatic, Diver, dll). |
| 14 | `testCategoryAndBrandCounts` | Memastikan query agregasi master data berjalan lancar. |
| 15 | `testDiscountLookupByCode` | Menguji pencarian kode promo kasir (contoh: `PROMO10`, `POTONG50K`). |
| 16 | `testCustomerSearch` | Menguji pencarian member pelanggan berdasarkan kode atau nama. |

---

## 4. Panduan Menjawab Pertanyaan Penguji / Asesor UKK

Berikut rangkuman jawaban jika penguji menanyakan aspek testing ini saat sidang:

### Q1: "Apa itu Assertion pada PHPUnit?"
> **Jawaban:** *Assertion adalah perintah pengecekan nilai hasil eksekusi kode dengan nilai yang diharapkan (ekspektasi). Contohnya `$this->assertEquals(100000, $grandTotal);`. Jika hasilnya cocok, tes lolos (hijau). Jika berbeda, tes gagal (merah).*

### Q2: "Mengapa perhitungan diskon bertingkat perlu diuji secara khusus?"
> **Jawaban:** *Karena diskon bertingkat sifatnya cascading (berjenjang). Diskon kedua tidak boleh memotong dari harga awal, melainkan dari sisa harga setelah diskon pertama dipotong. Jika logika ini salah, kasir dan toko bisa rugi finansial.*

### Q3: "Bagaimana sistem menjamin stok tidak menjadi minus jika dibeli melebihi kuantitas?"
> **Jawaban:** *Di `TransactionService`, sebelum transaksi disimpan, dilakukan validasi kondisi stok. Jika stok yang diminta melebihi stok yang ada, sistem langsung melempar Exception dan database dibatalkan (rollback), yang telah kita buktikan lolos pada pengujian `testInsufficientStockThrowsException`.*

### Q4: "Apa itu file `phpunit.xml`?"
> **Jawaban:** *`phpunit.xml` adalah konfigurasi standar PHPUnit untuk mendefinisikan lokasi file pengujian (`tests/Unit`), autoload composer, dan pemetaan folder aplikasi (`app/`).*

---

## 5. Langkah Praktik Demo saat Ujian

1. Buka aplikasi di browser (buka halaman kasir POS).
2. Buka terminal di depan penguji.
3. Ketik perintah:
   ```bash
   .\vendor\bin\phpunit --testdox
   ```
4. Tunjukkan pesan penutup:
   ```text
   OK (16 tests, 52 assertions)
   ```
5. Jelaskan bahwa seluruh alur backend, relasi database, dan kalkulasi uang kasir telah tervalidasi 100% otomatis.
