# ERD dan Kamus Data — Sistem E-Catalog dan POS Leather 177

Dokumen ini disusun dari migrasi basis data pada folder `database/migrations`. Bila struktur tabel berubah, perbarui dokumen ini juga.

## 1. Diagram Relasi Entitas

Diagram ditulis dalam sintaks Mermaid. Diagram tampil otomatis di GitHub dan VS Code (ekstensi *Markdown Preview Mermaid Support*). Untuk dokumen Word, salin kode di bawah ke <https://mermaid.live>, lalu ekspor sebagai PNG/SVG.

```mermaid
erDiagram
    USERS ||--o{ SALES : "mencatat"
    USERS ||--o{ STOCK_MOVEMENTS : "melakukan"
    CATEGORIES ||--o{ PRODUCTS : "mengelompokkan"
    PRODUCTS ||--o{ PRODUCT_IMAGES : "memiliki foto"
    PRODUCTS ||--o{ SALE_ITEMS : "terjual dalam"
    PRODUCTS ||--o{ STOCK_MOVEMENTS : "memiliki riwayat"
    SALES ||--|{ SALE_ITEMS : "berisi"
    SALES ||--o{ STOCK_MOVEMENTS : "menyebabkan"

    USERS {
        bigint id PK
        varchar name
        varchar username UK
        varchar email UK
        varchar password "hash bcrypt"
        varchar role "owner | cashier"
        timestamp email_verified_at
        varchar remember_token
        timestamp created_at
        timestamp updated_at
    }

    CATEGORIES {
        bigint id PK
        varchar name UK
        varchar slug UK
        text description
        timestamp created_at
        timestamp updated_at
    }

    PRODUCTS {
        bigint id PK
        bigint category_id FK
        varchar sku UK "kode produk"
        varchar name
        varchar slug UK
        text description
        int price "rupiah"
        int stock
        boolean is_active "tampil di katalog"
        timestamp created_at
        timestamp updated_at
    }

    PRODUCT_IMAGES {
        bigint id PK
        bigint product_id FK
        varchar path "path berkas foto"
        smallint sort_order "0 = foto utama"
        timestamp created_at
        timestamp updated_at
    }

    SALES {
        bigint id PK
        varchar invoice_number UK "INV-YYYYMMDD-0001"
        bigint user_id FK "kasir pencatat"
        varchar customer_name
        varchar payment_method "cash | transfer | qris"
        int total
        int paid_amount
        int change_amount
        varchar note
        timestamp created_at "waktu transaksi"
        timestamp updated_at
    }

    SALE_ITEMS {
        bigint id PK
        bigint sale_id FK
        bigint product_id FK
        varchar product_name "salinan saat transaksi"
        int price "salinan saat transaksi"
        int quantity
        int subtotal
        timestamp created_at
        timestamp updated_at
    }

    STOCK_MOVEMENTS {
        bigint id PK
        bigint product_id FK
        bigint user_id FK
        bigint sale_id FK "terisi bila karena penjualan"
        varchar type "initial | in | adjustment | sale"
        int quantity "+ masuk, - keluar"
        int stock_before
        int stock_after
        varchar note
        timestamp created_at
        timestamp updated_at
    }
```

Tabel bawaan Laravel (`sessions`, `password_reset_tokens`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `migrations`) tidak digambarkan karena hanya mendukung kerangka kerja dan tidak menyimpan data bisnis.

## 2. Kardinalitas

| Relasi | Kardinalitas | Keterangan |
| --- | --- | --- |
| categories → products | 1 : N | Satu kategori memiliki banyak produk; setiap produk wajib memiliki satu kategori. |
| users → sales | 1 : N | Satu pengguna (kasir/pemilik) mencatat banyak transaksi. |
| sales → sale_items | 1 : N (minimal 1) | Satu transaksi berisi satu atau lebih baris barang. |
| products → product_images | 1 : N (0–8) | Satu produk memiliki nol sampai delapan foto; batas 8 dijaga di aplikasi. |
| products → sale_items | 1 : N | Satu produk dapat muncul di banyak transaksi. |
| products → stock_movements | 1 : N | Setiap perubahan stok produk dicatat satu baris. |
| sales → stock_movements | 1 : N | Satu transaksi menghasilkan satu catatan pengurangan stok per produk. |
| users → stock_movements | 1 : N | Mencatat siapa yang mengubah stok. |

## 3. Kamus Data

### 3.1 users — pengguna sistem

| Kolom | Tipe | Kunci | Null | Keterangan |
| --- | --- | --- | --- | --- |
| id | BIGINT UNSIGNED | PK | Tidak | Auto increment |
| name | VARCHAR(255) | | Tidak | Nama pengguna |
| username | VARCHAR(50) | UK | Ya | Dipakai untuk login |
| email | VARCHAR(255) | UK | Tidak | Dapat dipakai untuk login sebagai pengganti username |
| email_verified_at | TIMESTAMP | | Ya | Bawaan Laravel |
| password | VARCHAR(255) | | Tidak | Disimpan sebagai *hash* bcrypt |
| role | VARCHAR(20) | IDX | Tidak | `owner` (Pemilik) atau `cashier` (Kasir) |
| remember_token | VARCHAR(100) | | Ya | Fitur "Ingat saya" |
| created_at, updated_at | TIMESTAMP | | Ya | |

### 3.2 categories — kategori produk

| Kolom | Tipe | Kunci | Null | Keterangan |
| --- | --- | --- | --- | --- |
| id | BIGINT UNSIGNED | PK | Tidak | |
| name | VARCHAR(100) | UK | Tidak | Contoh: Tas Kulit |
| slug | VARCHAR(120) | UK | Tidak | Versi URL dari nama, contoh `tas-kulit` |
| description | TEXT | | Ya | |
| created_at, updated_at | TIMESTAMP | | Ya | |

### 3.3 products — produk

| Kolom | Tipe | Kunci | Null | Keterangan |
| --- | --- | --- | --- | --- |
| id | BIGINT UNSIGNED | PK | Tidak | |
| category_id | BIGINT UNSIGNED | FK → categories.id | Tidak | Kategori tidak dapat dihapus selama masih dipakai (RESTRICT) |
| sku | VARCHAR(30) | UK | Tidak | Kode produk, contoh `TAS-001` |
| name | VARCHAR(150) | | Tidak | |
| slug | VARCHAR(180) | UK | Tidak | Dipakai pada URL e-catalog |
| description | TEXT | | Ya | Bahan, ukuran, warna |
| price | INT UNSIGNED | | Tidak | Harga jual dalam rupiah |
| stock | INT UNSIGNED | | Tidak | Stok saat ini; hanya diubah melalui `StockService` |
| is_active | BOOLEAN | | Tidak | `1` = tampil di e-catalog dan POS |
| created_at, updated_at | TIMESTAMP | | Ya | |

### 3.4 product_images — foto produk

| Kolom | Tipe | Kunci | Null | Keterangan |
| --- | --- | --- | --- | --- |
| id | BIGINT UNSIGNED | PK | Tidak | |
| product_id | BIGINT UNSIGNED | FK → products.id, IDX | Tidak | Foto ikut terhapus bila produk dihapus (CASCADE) |
| path | VARCHAR(255) | | Tidak | Path berkas di `storage/app/public/products` |
| sort_order | SMALLINT UNSIGNED | IDX | Tidak | Urutan tampil; urutan terkecil menjadi foto utama |
| created_at, updated_at | TIMESTAMP | | Ya | |

### 3.5 sales — transaksi penjualan (POS)

| Kolom | Tipe | Kunci | Null | Keterangan |
| --- | --- | --- | --- | --- |
| id | BIGINT UNSIGNED | PK | Tidak | |
| invoice_number | VARCHAR(30) | UK | Tidak | Format `INV-YYYYMMDD-NNNN`, nomor urut per hari |
| user_id | BIGINT UNSIGNED | FK → users.id | Tidak | Pengguna yang mencatat transaksi |
| customer_name | VARCHAR(100) | | Ya | Opsional |
| payment_method | VARCHAR(20) | | Tidak | `cash` (Tunai), `transfer`, `qris`; hanya label, tanpa payment gateway |
| total | INT UNSIGNED | | Tidak | Jumlah seluruh subtotal |
| paid_amount | INT UNSIGNED | | Tidak | Uang dibayar; untuk non-tunai sama dengan total |
| change_amount | INT UNSIGNED | | Tidak | Kembalian |
| note | VARCHAR(255) | | Ya | |
| created_at | TIMESTAMP | IDX | Ya | Waktu transaksi, dipakai laporan |
| updated_at | TIMESTAMP | | Ya | |

### 3.6 sale_items — rincian barang per transaksi

| Kolom | Tipe | Kunci | Null | Keterangan |
| --- | --- | --- | --- | --- |
| id | BIGINT UNSIGNED | PK | Tidak | |
| sale_id | BIGINT UNSIGNED | FK → sales.id | Tidak | CASCADE |
| product_id | BIGINT UNSIGNED | FK → products.id | Tidak | RESTRICT: produk yang pernah terjual tidak dapat dihapus |
| product_name | VARCHAR(150) | | Tidak | Salinan nama saat transaksi agar nota tidak berubah |
| price | INT UNSIGNED | | Tidak | Salinan harga saat transaksi |
| quantity | INT UNSIGNED | | Tidak | |
| subtotal | INT UNSIGNED | | Tidak | price × quantity |
| created_at, updated_at | TIMESTAMP | | Ya | |

### 3.7 stock_movements — riwayat perubahan stok

| Kolom | Tipe | Kunci | Null | Keterangan |
| --- | --- | --- | --- | --- |
| id | BIGINT UNSIGNED | PK | Tidak | |
| product_id | BIGINT UNSIGNED | FK → products.id | Tidak | CASCADE |
| user_id | BIGINT UNSIGNED | FK → users.id | Ya | SET NULL bila pengguna dihapus |
| sale_id | BIGINT UNSIGNED | FK → sales.id | Ya | Terisi untuk jenis `sale` |
| type | VARCHAR(20) | | Tidak | `initial` stok awal, `in` barang masuk, `adjustment` stok opname, `sale` penjualan |
| quantity | INT | | Tidak | Positif = bertambah, negatif = berkurang |
| stock_before | INT UNSIGNED | | Tidak | Stok sebelum perubahan |
| stock_after | INT UNSIGNED | | Tidak | Stok sesudah perubahan |
| note | VARCHAR(255) | | Ya | |
| created_at, updated_at | TIMESTAMP | | Ya | Indeks gabungan (product_id, created_at) |

## 4. Aturan integritas data

1. Stok tidak pernah diubah langsung. Penambahan, stok opname, dan penjualan selalu melewati `App\Services\StockService`, yang mengunci baris produk (`SELECT ... FOR UPDATE`) dan mencatat `stock_movements`. Akibatnya `products.stock` selalu sama dengan jumlah `stock_movements.quantity`, sehingga selisih stok = 0 unit (spesifikasi 3.3).
2. Satu transaksi POS disimpan dalam satu *database transaction*. Bila stok salah satu barang tidak cukup, seluruh transaksi dibatalkan dan tidak ada stok yang berkurang.
3. Harga pada transaksi selalu diambil dari tabel `products`, bukan dari isian browser.
4. Produk yang sudah memiliki riwayat penjualan tidak dapat dihapus. Produk seperti itu dinonaktifkan (`is_active = 0`) agar tidak tampil di katalog maupun POS.
