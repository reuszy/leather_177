# Panduan Desain UI — Acuan untuk Figma

Dokumen ini merangkum tampilan yang sudah dibangun, sebagai acuan menyusun rancangan UI/UX di Figma (tahap Perancangan, minggu ke-6).

## 1. Cara cepat memindahkan tampilan ke Figma

Desain Figma dapat dibuat ulang secara manual dengan acuan di bawah, atau diimpor dari halaman yang sudah berjalan:

1. Jalankan aplikasi (lihat README), lalu buka halaman di Chrome.
2. Pasang plugin Figma **html.to.design** beserta ekstensi Chrome-nya. Halaman `localhost` dan halaman yang memerlukan login harus diimpor lewat ekstensi Chrome, bukan lewat URL.
3. Impor setiap halaman dalam dua ukuran: **desktop 1440 px** dan **mobile 360 px**.
4. Rapikan hasil impor: beri nama *frame*, jadikan tombol/kartu/badge sebagai *component*, dan simpan warna sebagai *color style*.

Hasil impor tetap perlu dirapikan agar layak dijadikan lampiran laporan.

## 2. Gaya visual

| Token | Nilai | Pemakaian |
| --- | --- | --- |
| Cokelat kulit (primary) | `#6B4226` | Logo katalog, tombol utama, filter kategori aktif, harga |
| Cokelat tua | `#4A2C18` | *Hover* tombol, teks filter |
| Tan | `#C69C6D` | Aksen, *focus ring*, ikon placeholder |
| Krem | `#F7F1E8` | Menu aktif di sidebar, kolom pencarian katalog, placeholder gambar |
| Latar halaman | `#FAF8F5` | Body |
| Hijau WhatsApp | `#1F9D55` | Semua tombol WhatsApp |
| Status stok | hijau = tersedia, kuning = terbatas (≤ 3), merah = habis | Badge stok |

- **Huruf:** *system font* bawaan Bootstrap 5 (Segoe UI di Windows, Roboto di Android). Di Figma gunakan Inter atau Roboto.
- **Ikon:** Bootstrap Icons 1.11.
- **Sudut:** 6 px (tombol, input), 8 px (kartu).
- **Grid:** Bootstrap 12 kolom. Breakpoint: `sm` 576, `md` 768, `lg` 992, `xl` 1200 px.

## 3. Daftar halaman

### A. Publik (tanpa login)

| No | Halaman | URL | Isi utama |
| --- | --- | --- | --- |
| A1 | Beranda / Katalog | `/` | Header putih tipis (logo, kolom pencarian, tombol WhatsApp), judul ringkas, filter kategori (pill) sejajar dengan urutan harga, grid produk (2 kolom di HP, 4 di desktop), navigasi halaman berbentuk bulat, baris ajakan custom order |
| A2 | Detail Produk | `/produk/{slug}` | Galeri foto (geser, panah, thumbnail), kategori, kode, harga, badge stok, deskripsi, tombol "Pesan via WhatsApp", produk terkait |

Semua halaman publik memakai footer putih tipis senada dengan header: logo, alamat, jam buka, nomor WhatsApp, hak cipta, dan tautan "Masuk staf".

Kartu produk memuat: foto 1:1, kategori, nama, harga, badge stok, dan tombol WhatsApp. Tombol WhatsApp membuka `wa.me` dengan pesan otomatis berisi nama, kode, dan tautan produk.

### B. Autentikasi

| No | Halaman | URL | Isi utama |
| --- | --- | --- | --- |
| B1 | Login | `/login` | Username, kata sandi, "Ingat saya", tombol Masuk |

Seluruh halaman internal (C dan D) memakai sidebar putih: logo, menu (aktif berlatar krem), tautan e-catalog, lalu nama, peran, dan tombol Keluar di bagian bawah. Di HP sidebar menjadi menu geser yang dibuka dari bar atas. Kartu dan tabel berlatar putih dengan garis tipis tanpa bayangan (sudut 12 px), tombol dan filter berbentuk pil, badge status berwarna lembut.

### C. Pemilik

| No | Halaman | URL | Isi utama |
| --- | --- | --- | --- |
| C1 | Dashboard | `/dashboard` | Panel 4 angka ringkasan, daftar stok menipis, 5 transaksi terakhir |
| C2 | Daftar Produk | `/admin/produk` | Filter (cari, kategori, status), tabel + aksi stok/ubah/hapus |
| C3 | Form Produk | `/admin/produk/create`, `/admin/produk/{id}/edit` | Nama, kode, kategori, harga, stok awal (hanya saat tambah), deskripsi, unggah hingga 8 foto + pratinjau + pilih foto utama, saklar tampil di katalog |
| C4 | Daftar Kategori | `/admin/kategori` | Tabel + jumlah produk |
| C5 | Form Kategori | `/admin/kategori/create` | Nama, deskripsi |
| C6 | Stok | `/admin/stok` | Filter semua/menipis/habis, tabel stok |
| C7 | Ubah Stok | `/admin/stok/{id}` | Pilihan barang masuk / stok opname, jumlah, keterangan, 10 riwayat terakhir |
| C8 | Riwayat Stok | `/admin/stok/riwayat` | Tabel seluruh perubahan stok + filter jenis/tanggal |
| C9 | Laporan Penjualan | `/admin/laporan` | Filter periode (hari ini/7 hari/bulan ini), panel 4 angka ringkasan, rekap harian, produk terlaris, per metode bayar, daftar transaksi, tombol cetak |

### D. Kasir dan Pemilik

| No | Halaman | URL | Isi utama |
| --- | --- | --- | --- |
| D1 | Kasir (POS) | `/pos` | Kiri: pencarian + filter kategori + grid produk (klik untuk menambah). Kanan: keranjang (+/−), total, metode bayar (Tunai/Transfer/QRIS), uang dibayar + tombol cepat, kembalian, tombol Simpan |
| D2 | Nota | `/transaksi/{id}` | Nota bergaya struk + tombol cetak |
| D3 | Riwayat Transaksi | `/transaksi` | Tabel transaksi; kasir hanya melihat transaksinya sendiri |

### E. Halaman galat

403 (akses ditolak), 404 (tidak ditemukan), 419 (sesi berakhir), 429 (terlalu banyak percobaan login).

## 4. Alur pengguna (untuk *prototype* Figma)

1. **Pengunjung:** Katalog → filter/cari → Detail Produk → WhatsApp.
2. **Kasir:** Login → POS (langsung) → klik produk → isi uang dibayar → Simpan → Nota → Cetak → Transaksi Baru.
3. **Pemilik:** Login → Dashboard → Produk (tambah/ubah) → Stok (barang masuk/stok opname) → Laporan (pilih periode → cetak).
