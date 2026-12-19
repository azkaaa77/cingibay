# Tech Stack — Warung Seblak Cingibay

Dokumen ini mengunci stack teknis aplikasi web **Warung Seblak Cingibay** agar konsisten dengan `PRD.md` dan `Design.md`.

## Stack Inti

- **Backend Framework:** Laravel (PHP 8.2+ / 8.3+, Blade Templates, Eloquent ORM).
- **Frontend Styling:** Tailwind CSS (v4) dengan token dan tata letak mengikuti `Design.md`.
- **Interaktivitas Klien:** Vanilla JavaScript (ES Modules) / Vite asset bundling.
- **Autentikasi:** Laravel Breeze (default ringan untuk akun pelanggan/santri dan pemilik/kasir Pallih Waldan; gunakan Jetstream hanya jika dibutuhkan manajemen tim atau fitur sesi lanjutan).
- **Database:** Supabase PostgreSQL (`pgsql`, `SSLMODE=require`), dikelola via migrasi Laravel.

## Konfigurasi & Keamanan

- Simpan kredensial database dan Supabase di `.env` sisi server.
- Jangan mengekspos service role / secret key ke sisi klien atau bundle frontend.
- Gunakan `tabular-nums` untuk tampilan harga, stok, dan rekap transaksi.
- Validasi input form pesanan, stok, dan transaksi di sisi server (Form Request / Controller).

## Aturan UI & Skill Global

- **Anti-Slop (`antislop`):** Tanpa emoji di UI, label, tombol, badge, maupun komentar; copywriting natural dan lugas; tata letak responsif tanpa _horizontal overflow_.
- **UI/UX Pro Max:** Kontras teks tajam, surface/border terkontrol, tanpa gradien berlebih.
- **Web Animation Skills:** Transisi 60fps berbasis `transform` dan `opacity`, _micro-interaction_ ringan, serta dukungan `@media (prefers-reduced-motion: reduce)`.

## Struktur Peran & Modul Utama

- **Pelanggan / Santri:** Katalog menu (seblak, cilor, Indomie, aneka es, menu baru), keranjang, pemesanan online, dan generator format pesan WhatsApp.
- **Pemilik / Kasir (Pallih Waldan):** Pencatatan transaksi digital, rekap harian, dan pengelolaan stok harian (`restock`, `hold`, tersedia).
