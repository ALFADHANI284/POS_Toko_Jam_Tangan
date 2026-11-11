# Dokumentasi Database: ChronoCraft POS (Toko Jam Tangan)

Sistem database dirancang menggunakan **MySQL 8.0** dengan storage engine **InnoDB** untuk menjamin integritas referensial data (ACID compliance, Primary Key, Foreign Key, dan On Delete Actions).

---

## 1. Diagram Relasi Entitas (ERD)

```mermaid
erDiagram
    users ||--|| user_profiles : "One-to-One"
    users ||--o{ transactions : "One-to-Many (Kasir)"
    customers ||--o{ transactions : "One-to-Many"
    brands ||--o{ products : "One-to-Many"
    categories ||--o{ products : "One-to-Many"
    transactions ||--|{ transaction_items : "One-to-Many"
    transactions ||--o{ transaction_discounts : "One-to-Many"
    products ||--o{ transaction_items : "One-to-Many"
    discounts ||--o{ transaction_discounts : "One-to-Many"

    users {
        int id PK
        string username UK
        string email UK
        string password
        enum role "admin, kasir"
        tinyint is_active
    }

    user_profiles {
        int id PK
        int user_id FK, UK
        string full_name
        string phone
        text address
        string avatar
    }

    categories {
        int id PK
        string name
        string slug UK
        text description
    }

    brands {
        int id PK
        string name UK
        string country
        text description
    }

    products {
        int id PK
        string code UK
        string name
        int brand_id FK
        int category_id FK
        enum gender "Pria, Wanita, Unisex"
        string movement_type
        decimal cost_price
        decimal selling_price
        int stock
        int min_stock
    }

    customers {
        int id PK
        string code UK
        string name
        string phone
        string email
        enum member_tier "Regular, Silver, Gold, VIP"
        decimal total_spent
    }

    discounts {
        int id PK
        string code UK
        string name
        enum type "percentage, fixed"
        decimal value
        decimal min_purchase
        decimal max_discount
        tinyint is_active
    }

    transactions {
        int id PK
        string invoice_no UK
        int user_id FK
        int customer_id FK
        decimal subtotal
        decimal discount_total
        decimal taxable_amount
        decimal tax_percent
        decimal tax_amount
        decimal grand_total
        enum payment_method "cash, transfer, qris, debit"
        decimal cash_received
        decimal change_amount
        enum status "completed, cancelled"
    }

    transaction_items {
        int id PK
        int transaction_id FK
        int product_id FK
        string product_code
        string product_name
        decimal price
        int quantity
        decimal subtotal
    }

    transaction_discounts {
        int id PK
        int transaction_id FK
        int discount_id FK
        string discount_name
        enum discount_type "percentage, fixed"
        decimal rate_or_value
        decimal calculated_amount
        int step_order
    }
```

---

## 2. Penjelasan Relasi Antar Tabel

1. **One-to-One (`users` ↔ `user_profiles`)**:
   - `users.id` berelasi 1-ke-1 dengan `user_profiles.user_id` (bersifat `UNIQUE` dan `ON DELETE CASCADE`).
   - Memisahkan data autentikasi sensitif dengan data profil pengguna.

2. **One-to-Many (`brands` ↔ `products`)**:
   - Satu brand (misal: Seiko) memiliki banyak jam tangan.
   - `products.brand_id` merujuk ke `brands.id` (`ON DELETE RESTRICT`).

3. **One-to-Many (`categories` ↔ `products`)**:
   - Satu kategori (misal: Automatic Watch) mengelompokkan banyak produk jam tangan.
   - `products.category_id` merujuk ke `categories.id` (`ON DELETE RESTRICT`).

4. **One-to-Many (`transactions` ↔ `transaction_items`)**:
   - Satu transaksi kasir dapat membeli beberapa jenis jam tangan.
   - `transaction_items.transaction_id` berelasi ke `transactions.id` (`ON DELETE CASCADE`).

5. **One-to-Many (`transactions` ↔ `transaction_discounts`)**:
   - Mendukung **diskon bertingkat (multi-tier discounts)**. Setiap baris menyimpan rincian diskon (Tingkat 1, Tingkat 2, dst) yang diterapkan pada transaksi tersebut beserta nominal potongan bertahapnya.
   - `transaction_discounts.transaction_id` berelasi ke `transactions.id` (`ON DELETE CASCADE`).

6. **One-to-Many (`customers` ↔ `transactions`)**:
   - Pelanggan/member memiliki riwayat banyak transaksi, mengakumulasikan `total_spent` untuk penentuan loyalty tier.

---

## 3. Formula Perhitungan Transaksi Kasir

- **Subtotal Produk**:
  $$\text{Subtotal} = \sum (\text{Harga Satuan} \times \text{Jumlah Qty})$$

- **Diskon Bertingkat (Cascading Multi-Tier Discounts)**:
  $$\text{Dasar}_1 = \text{Subtotal}$$
  $$\text{Potongan}_i = \begin{cases} \text{Dasar}_i \times (\text{Persentase}_i / 100), & \text{jika persentase} \\ \min(\text{Dasar}_i, \text{Nominal}_i), & \text{jika tetap (Rp)} \end{cases}$$
  $$\text{Dasar}_{i+1} = \text{Dasar}_i - \text{Potongan}_i$$
  $$\text{Total Diskon} = \sum \text{Potongan}_i$$

- **Dasar Pengenaan Pajak (DPP)**:
  $$\text{DPP} = \max(0, \text{Subtotal} - \text{Total Diskon})$$

- **Pajak (PPN 10%)**:
  $$\text{Pajak} = \text{DPP} \times 10\%$$

- **Grand Total**:
  $$\text{Grand Total} = \text{DPP} + \text{Pajak}$$

- **Kembalian Kasir**:
  $$\text{Kembalian} = \text{Nominal Diterima} - \text{Grand Total}$$
