# Product Requirements Document (PRD) — FINAL

## Website & Sistem Pencatatan Digital Warung Seblak Cingibay

## 1. Informasi Dokumen

| Atribut | Detail | 
| ----- | ----- | 
| **Nama Produk** | Website & Sistem Pencatatan Digital Warung Seblak Cingibay | 
| **Versi Dokumen** | 3.3 (Final — 10 Section Landing Page + Halaman Katalog & Custom Topping) | 
| **Tanggal** | 19 Desember 2026 | 
| **Status** | Final / Ready for Development | 
| **Pemilik Usaha** | Pallih Waldan | 
| **Lokasi Usaha** | Kebon Jeruk, Jakarta (berhadapan langsung dengan asrama santri) | 
| **Tim Pengembang** | Ridho Ramadhan, Heri Ananto, Syarif Hidayatulloh, Muhamad Azka Firmansyah, Bryan Joumar Lopu | 

## 2. Latar Belakang & Masalah

**Warung Seblak Cingibay** merupakan UMKM kuliner yang berdiri sejak 2014 (awal menu cilor, kemudian berkembang sejak 2016 menjual seblak, Indomie, aneka es, dan menu lainnya) dengan target pasar utama **santri** di sekitar asrama.

Berdasarkan hasil wawancara operasional, ditemukan beberapa kendala utama:

1. **Pencatatan Manual:** Seluruh transaksi penjualan dicatat di buku tulis sehingga rawan hilang, salah hitung, dan sulit direkap harian/bulanan.
2. **Pemesanan Belum Terstruktur:** Pemesanan masih mengandalkan kedatangan langsung (*offline*) dan chat WhatsApp manual di mana pelanggan harus mengetik sendiri daftar pesanan.
3. **Promosi Terbatas:** Pemasaran hanya mengandalkan status WhatsApp (SW) dan promosi dari mulut ke mulut (*word of mouth*).
4. **Pengelolaan Stok Harian:** Pembelian bahan masih berdasarkan pengecekan manual (restock jika habis, hold jika sisa banyak) tanpa visibilitas status ketersediaan menu bagi pelanggan.

## 3. Tujuan Produk

1. Menyediakan **website FnB sederhana, menarik, dan mobile-friendly** dengan struktur **10 section** di halaman utama sebagai media promosi digital resmi Warung Seblak Cingibay.
2. Menyediakan halaman **Katalog Lengkap (`/katalog`)** dengan fitur **pencarian (*search*)**, filter aneka menu seblak/makanan lain, dan tab khusus **Topping Seblak (Custom)** agar pelanggan bisa meracik seblak dengan cepat tanpa lama mencari.
3. Menerapkan **sistem autentikasi (Login/Register)** terpisah untuk **User (Pelanggan)** dan **Admin**, dengan aturan **wajib login sebelum melakukan pemesanan**.
4. Mengintegrasikan **database terpusat** untuk menyimpan data pengguna, katalog menu/topping, status stok, dan riwayat transaksi.
5. Menyediakan fitur **pemesanan otomatis via WhatsApp (*auto-fill message*)**: menu dan topping yang dipilih pelanggan otomatis terekam di database dan langsung tertulis rapi saat tombol WhatsApp dibuka.

## 4. Target Pengguna & Peran (Role)

| Role | Deskripsi | Hak Akses Utama | 
| ----- | ----- | ----- | 
| **Guest (Belum Login)** | Pengunjung umum yang baru membuka website. | Melihat 10 section landing page, membuka halaman `/katalog`, mencari menu/topping, melihat harga & status stok, serta menghubungi WA umum. **Tidak bisa checkout sebelum login.** | 
| **User (Pelanggan / Santri)** | Pelanggan yang sudah memiliki akun dan login. | Memilih menu & topping custom ke keranjang, melakukan checkout (otomatis simpan ke DB + buka WA auto-fill), melihat riwayat pesanan sendiri. | 
| **Admin (Pemilik Warung)** | Pengelola Warung Seblak Cingibay (Pallih Waldan). | Login ke Dashboard Admin, CRUD menu/topping & harga, ubah status stok (`Tersedia`/`Habis`), kelola pesanan masuk, lihat laporan penjualan & ekspor rekap. | 

## 5. Struktur 10 Section Halaman Utama (Landing Page)

Halaman utama (`/`) dirancang secara ketat memiliki **tepat 10 section** standar website **Food & Beverage (FnB)** yang modern, responsif di HP (*mobile-first*), dan menggugah selera:

1. **Navbar (Header Navigasi)**
   * Logo / Nama Brand: *Warung Seblak Cingibay*
   * Menu Navigasi: `Beranda` | `Tentang Kami` | `Katalog` | `Cara Pesan` | `Lokasi`
   * Aksi Kanan: Ikon Keranjang Belanja (dengan *badge* jumlah item) + Tombol `Login` / `Daftar` (berubah menjadi nama profil/dropdown `Riwayat Pesanan` & `Logout` setelah login).

2. **Hero Section**
   * Foto visual utama seblak andalan yang menggugah selera.
   * Headline utama: *"Pedasnya Bikin Nagih, Pesan Makin Praktis di Seblak Cingibay!"*
   * Subheadline: Melayani santri & masyarakat Kebon Jeruk sejak 2014.
   * Tombol CTA Utama: `Lihat Menu` (scroll ke section Katalog) & CTA Sekunder: `Pesan Sekarang`.

3. **About Us (Tentang Kami)**
   * Cerita singkat sejarah usaha: Berdiri sejak 2014 (mulai dari cilor, berkembang menjadi seblak pada 2016, Indomie, aneka es).
   * Nilai utama: Harga ramah santri, bahan segar harian, rasa konsisten, dan lokasi strategis di depan asrama santri.

4. **Katalog Seblak Best Seller (Preview Halaman Utama)**
   * **Khusus di halaman utama**, section ini **hanya menampilkan 3–6 menu Seblak *Best Seller*** agar tampilan ringkas dan fokus.
   * Setiap kartu menampilkan: Foto, Label *"Best Seller"*, Nama Menu Seblak, Harga, Status Stok (`Tersedia`/`Habis`), dan tombol `+ Tambah`.
   * **Tombol CTA Utama:** **`Lihat Selengkapnya`** yang akan mengarahkan pengguna ke halaman khusus **Katalog Lengkap (`/katalog`)** (berisi banyak pilihan seblak, makanan lain, dan topping custom).

5. **Keunggulan Kami (Why Choose Us)**
   * 4 poin ikon sederhana: *Bahan Segar Harian*, *Harga Ramah Kantong*, *Pesan Tanpa Antre (Web + WA)*, *Bisa Custom Topping & Level Pedas*.

6. **Cara Pemesanan (How to Order)**
   * Panduan visual 4 langkah singkat:
     1. **Login / Daftar** akun pelanggan.
     2. **Pilih Menu / Racik Topping** di halaman katalog & atur level pedas.
     3. **Checkout** (pesanan otomatis terekam ke database).
     4. **Kirim via WhatsApp** (teks pesanan sudah terisi otomatis, tidak perlu ketik manual).

7. **Promo & Info Terbaru (Banner Promo)**
   * Area khusus untuk menampilkan promo mingguan atau pengumuman menu/topping baru (menggantikan ketergantungan pada SW/mulut ke mulut).

8. **Testimoni Pelanggan (Social Proof)**
   * 3–4 ulasan singkat dari pelanggan/santri tentang rasa dan kemudahan pemesanan.

9. **Lokasi & Jam Operasional**
   * Alamat lengkap (Kebon Jeruk, depan asrama santri), jam buka harian, embed/link **Google Maps**, serta tombol kontak WhatsApp umum.

10. **Footer**
    * Nama usaha & deskripsi singkat, navigasi cepat, kontak WhatsApp, tautan menuju **Login Admin** (`/admin/login`), serta *Copyright © 2026 Warung Seblak Cingibay*.

*(Catatan: Ikon **Floating WhatsApp Button** tetap melayang di pojok kanan bawah sebagai komponen utilitas global di luar hitungan 10 section).*

## 6. Spesifikasi Halaman Katalog Lengkap (`/katalog`)

Halaman ini dibuka ketika pengunjung menekan tombol **`Lihat Selengkapnya`** pada section Katalog di halaman utama atau menu navigasi `Katalog`.

* **Fitur Pencarian (*Search Bar*):**
  * Terletak di bagian atas halaman katalog.
  * Pencarian *real-time* (berdasarkan nama menu atau nama topping) sehingga pelanggan tidak perlu lama *scroll* untuk mencari topping atau varian seblak tertentu.
* **Tab / Filter Kategori:**
  * `Semua` — Menampilkan seluruh menu dan topping.
  * `Seblak Best Seller` — Berbagai macam varian seblak terfavorit (contoh: Seblak Spesial, Seblak Ceker, Seblak Tulang, Seblak Komplit).
  * `Topping Seblak (Custom)` — Khusus untuk pelanggan yang ingin meracik seblak sendiri (contoh: Kerupuk, Makaroni, Bakso, Sosis, Dumpling, Chikuwa, Telur, Ceker, Tulang, Jamur Enoki, Sayuran, dll.).
  * `Menu Lain & Minuman` — Indomie, Cilor, Aneka Es, dan menu pendamping lainnya.
* **Interaksi Tambah ke Keranjang:**
  * Pelanggan dapat langsung menekan `+ Tambah` pada menu paket maupun satuan topping custom.
  * Tersedia kolom catatan per item/pesanan (misal: *"Pedas level 3, kuah kental"*).

## 7. Spesifikasi Fungsional & Alur Utama

### 7.1 Autentikasi (Login & Register)

* **User (Pelanggan):**
  * Daftar akun baru dengan Nama, Nomor WhatsApp, dan Password.
  * Login menggunakan Nomor WhatsApp & Password.
  * **Aturan Wajib Login:** Jika Guest mencoba menekan tombol `Checkout / Pesan via WA`, sistem akan memunculkan pop-up/redirect ke halaman **Login User** terlebih dahulu dengan tetap menyimpan isi keranjang sementara.
* **Admin:**
  * Halaman login terpisah (`/admin/login`) menggunakan Username/Email & Password.
  * Proteksi *route* sehingga halaman dashboard admin hanya dapat diakses oleh role `admin`.

### 7.2 Keranjang & Pemesanan Otomatis WhatsApp (*Auto-Fill*)

1. User (yang sudah login) memilih menu/topping, mengatur kuantitas (`qty`), dan menambahkan catatan.
2. User menekan tombol **`Checkout & Pesan via WhatsApp`**.
3. Sistem menyimpan pesanan ke database (`orders` dan `order_items`) dan membuat `kode_pesanan` unik (contoh: `CGB-20261219-001`).
4. Sistem secara otomatis membuka tautan WhatsApp (`https://wa.me/628xxxxxxxxxx?text=...`) dengan format pesan yang sudah terisi lengkap.

**Contoh Format Pesan WhatsApp Otomatis:**

```text
Halo Warung Seblak Cingibay!
Saya ingin memesan dengan detail berikut:

Kode Pesanan: CGB-20261219-001
Nama: Ahmad (Santri)
No. WA: 081234567890

Daftar Pesanan:
1. Seblak Spesial (1x) - Rp 12.000
   Catatan: Pedas level 3
2. [Topping] Dumpling Keju (2x) - Rp 4.000
3. [Topping] Ceker (1x) - Rp 3.000
4. Es Teh Manis (1x) - Rp 4.000

Total: Rp 23.000
Mohon konfirmasi ya, terima kasih!
```

### 7.3 Dashboard Admin

* **Ringkasan (Overview):** Total pesanan hari ini, pendapatan hari ini, menu/topping terlaris, dan daftar item yang habis.
* **Manajemen Menu & Topping:** Tambah/edit/hapus menu atau topping, tandai `is_best_seller`, unggah foto, dan *toggle* cepat status ketersediaan (`Tersedia` / `Habis`).
* **Manajemen Pesanan:** Melihat daftar pesanan masuk, memfilter berdasarkan tanggal/status (`Pending`, `Diproses`, `Selesai`, `Dibatalkan`), dan memperbarui status pesanan.
* **Laporan Penjualan:** Rekap transaksi harian dan bulanan (menggantikan buku tulis manual) dengan opsi cetak/ekspor CSV.

## 8. Skema Database Relasional

### 1. Tabel `users`

| Kolom | Tipe Data | Keterangan | 
| ----- | ----- | ----- | 
| `id` | INT (PK, AI) | ID unik pengguna | 
| `nama` | VARCHAR(100) | Nama lengkap | 
| `no_wa` | VARCHAR(20) (UNIQUE) | Nomor WhatsApp (digunakan untuk login user) | 
| `email` | VARCHAR(100) (NULLABLE) | Email (opsional / untuk login admin) | 
| `password_hash` | VARCHAR(255) | Password terenkripsi (bcrypt) | 
| `role` | ENUM('user','admin') | Peran pengguna (default: `'user'`) | 
| `created_at` | TIMESTAMP | Waktu pendaftaran | 

### 2. Tabel `menus`

| Kolom | Tipe Data | Keterangan | 
| ----- | ----- | ----- | 
| `id` | INT (PK, AI) | ID unik menu/topping | 
| `nama_menu` | VARCHAR(100) | Nama makanan, minuman, atau topping | 
| `kategori` | ENUM('Seblak','Topping','Indomie','Cilor','Minuman','Lainnya') | Kategori item (mendukung filter `/katalog`) | 
| `harga` | INT | Harga satuan (Rupiah) | 
| `deskripsi` | TEXT | Deskripsi singkat item | 
| `gambar_url` | VARCHAR(255) | Path/URL foto item | 
| `is_best_seller` | BOOLEAN | `true` agar tampil di section Seblak Best Seller halaman utama | 
| `is_available` | BOOLEAN | Status stok harian (`true` = Tersedia, `false` = Habis) | 
| `updated_at` | TIMESTAMP | Terakhir diperbarui | 

### 3. Tabel `orders`

| Kolom | Tipe Data | Keterangan | 
| ----- | ----- | ----- | 
| `id` | INT (PK, AI) | ID unik pesanan | 
| `kode_pesanan` | VARCHAR(30) (UNIQUE) | Contoh: `CGB-20261219-001` | 
| `user_id` | INT (FK -> `users.id`) | ID pelanggan yang memesan | 
| `total_harga` | INT | Total tagihan pesanan | 
| `catatan_umum` | TEXT (NULLABLE) | Catatan tambahan pesanan | 
| `status` | ENUM('pending','diproses','selesai','dibatalkan') | Status pesanan | 
| `created_at` | TIMESTAMP | Waktu pesanan dibuat | 

### 4. Tabel `order_items`

| Kolom | Tipe Data | Keterangan | 
| ----- | ----- | ----- | 
| `id` | INT (PK, AI) | ID unik detail item | 
| `order_id` | INT (FK -> `orders.id`) | Referensi ke tabel `orders` | 
| `menu_id` | INT (FK -> `menus.id`) | Referensi ke tabel `menus` | 
| `nama_menu_snapshot` | VARCHAR(100) | Snapshot nama menu/topping saat dibeli | 
| `harga_satuan_snapshot` | INT | Snapshot harga saat dibeli | 
| `qty` | INT | Jumlah item | 
| `catatan_item` | VARCHAR(255) | Catatan per item (misal: level pedas) | 

## 9. Kebutuhan Non-Fungsional & Keamanan

* **Responsif (*Mobile-First*):** Mayoritas santri/pelanggan mengakses melalui smartphone, sehingga seluruh section, *search bar*, dan tombol harus nyaman disentuh di layar HP.
* **Performa Cepat:** Waktu muat halaman utama < 3 detik dengan optimasi ukuran gambar menu.
* **Keamanan:**
  * Password wajib di-hash menggunakan `bcrypt`.
  * Proteksi *endpoint* API berdasarkan *role* (User hanya bisa melihat pesanannya sendiri; hanya Admin yang bisa CRUD menu/topping dan melihat semua transaksi).
  * Validasi input untuk mencegah SQL Injection dan XSS.

## 10. Rencana Pengujian (UAT Checklist)

* [ ] Halaman utama memiliki tepat **10 section** yang tampil rapi di HP dan desktop.
* [ ] Section Katalog di halaman utama hanya menampilkan **menu seblak *best seller*** beserta tombol **`Lihat Selengkapnya`**.
* [ ] Tombol **`Lihat Selengkapnya`** mengarah ke halaman **`/katalog`** yang berisi berbagai macam seblak, menu lain, dan tab khusus **Topping Seblak (Custom)**.
* [ ] Fitur **Search** di halaman `/katalog` berfungsi cepat memfilter nama menu maupun nama topping secara *real-time*.
* [ ] Guest dapat menjelajahi katalog, namun diarahkan ke Login saat menekan tombol Checkout.
* [ ] Saat User checkout, pesanan otomatis tersimpan ke database dengan `kode_pesanan` unik dan WhatsApp terbuka dengan pesan terisi lengkap (termasuk detail topping custom).
* [ ] Admin dapat login ke `/admin/login`, menambah/mengedit menu & topping, menandai *Best Seller*, mengubah status stok `Tersedia`/`Habis`, dan melihat rekap pesanan.