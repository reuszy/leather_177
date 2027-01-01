# Leather 177 — E-Catalog dan POS

Prototipe sistem web untuk UMKM **Leather 177** (Cirebon), dibuat untuk mata kuliah Capstone Design & Project, S1 Sistem Informasi, Telkom University.

- **E-catalog publik:** daftar produk, kategori, gambar, harga, ketersediaan stok, dan tautan WhatsApp. Tidak ada keranjang, checkout, atau pembayaran daring. Pemesanan dan pesanan khusus dilakukan lewat WhatsApp.
- **Modul internal:** POS untuk penjualan langsung di toko (stok berkurang otomatis, nota, riwayat transaksi), pengelolaan produk/kategori/stok, dan laporan penjualan.

Tim: Hafid Ramadhan (Scrum Master), Rizqi Dwi Saputra, Tegar Ferdian F.

## Teknologi

Laravel 13 · PHP 8.3 · MySQL 8.4 · Bootstrap 5.3 · Vite

## Instalasi (Windows + Laragon)

Buka **Terminal Laragon**, lalu:

```bash
cd C:\laragon\www
git clone <url-repo> Capstone---Leather-177
cd Capstone---Leather-177

composer install
npm install
copy .env.example .env
php artisan key:generate
```

Buat database `leather_177` (lewat HeidiSQL Laragon atau `mysql -u root -e "CREATE DATABASE leather_177"`), sesuaikan `DB_USERNAME`/`DB_PASSWORD` di `.env`, lalu:

```bash
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

Buka <http://localhost:8000>. Untuk mengulang data dari awal: `php artisan migrate:fresh --seed`.

Selama mengubah tampilan, jalankan `npm run dev` di terminal kedua agar CSS/JS diperbarui otomatis.

## Akun uji (UAT)

| Peran | Email | Kata sandi |
| --- | --- | --- |
| Pemilik | `pemilik@leather177.test` | `password` |
| Kasir | `kasir@leather177.test` | `password` |

Login memakai username yang diisi di `database/seeders/UserSeeder.php`. Email di atas juga dapat diketik di kolom username, misalnya bila username belum diisi.

Ganti kata sandi sebelum sistem dipakai sungguhan. Seeder juga membuat 21 produk contoh dalam 5 kategori dan sekitar 26 transaksi contoh selama 14 hari terakhir. Semuanya data perkiraan dan perlu diganti dengan data asli dari pemilik.

## Pengaturan toko (`.env`)

| Variabel | Contoh | Fungsi |
| --- | --- | --- |
| `STORE_WHATSAPP` | `6281234567890` | Nomor WhatsApp tujuan (format 62…, tanpa `+`/`0`) |
| `STORE_ADDRESS` | `Cirebon, Jawa Barat` | Ditampilkan di footer dan nota |
| `STORE_HOURS` | `Senin–Sabtu, 08.00–17.00 WIB` | Jam buka di footer |
| `SESSION_LIFETIME` | `30` | Sesi berakhir setelah 30 menit tidak aktif |

Setelah mengubah `.env`, jalankan `php artisan config:clear`.

## Hak akses

| Fitur | Pengunjung | Kasir | Pemilik |
| --- | :-: | :-: | :-: |
| E-catalog, WhatsApp | ✔ | ✔ | ✔ |
| POS, nota | | ✔ | ✔ |
| Riwayat transaksi | | milik sendiri | semua |
| Produk, kategori, stok, laporan | | | ✔ |

Akses dibatasi di sisi server oleh middleware `role` ([app/Http/Middleware/EnsureUserHasRole.php](app/Http/Middleware/EnsureUserHasRole.php)) dan policy ([app/Policies/SalePolicy.php](app/Policies/SalePolicy.php)). Kasir yang membuka URL milik pemilik mendapat respons 403.

## Pengujian otomatis

```bash
php artisan test
```

Tes ada di `tests/Feature` dan disusun mengikuti skenario Blackbox: login, hak akses, CRUD kategori/produk, e-catalog, stok, transaksi POS, dan laporan. Tes memakai SQLite di memori, sehingga database MySQL tidak tersentuh.

## Struktur penting

```
app/Enums/               Role, PaymentMethod, StockMovementType
app/Http/Controllers/    Catalog, Pos, Sale, Dashboard, Admin/* (Product, Category, Stock, Report)
app/Http/Requests/       Validasi (Form Request)
app/Services/            StockService (semua perubahan stok), SaleService (transaksi POS)
database/seeders/        Akun, produk contoh, transaksi contoh
resources/views/         Blade (catalog, pos, sales, admin, auth)
docs/ERD.md              ERD + kamus data
docs/PANDUAN-DESAIN-UI.md  Acuan desain untuk Figma
```

## Kode pihak ketiga

| Komponen | Lisensi | Sumber |
| --- | --- | --- |
| Laravel Framework | MIT | https://github.com/laravel/framework |
| Bootstrap 5.3 | MIT | https://github.com/twbs/bootstrap |
| Bootstrap Icons 1.11 | MIT | https://github.com/twbs/icons |
| Popper 2 | MIT | https://github.com/floating-ui/floating-ui |
| Vite + laravel-vite-plugin | MIT | https://github.com/vitejs/vite |
