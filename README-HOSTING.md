# CARA HOSTING — Website Pempek MADE (Laravel 10)

Dokumen ini untuk dua situasi:
**A.** Kamu mengirim ke teman yang **sudah** menghosting versi lama → cukup paket *update*.
**B.** Ada yang **memasang dari nol** di hosting baru → pakai paket *lengkap siap-hosting*.

Kebutuhan server: **PHP 8.1 / 8.2**, MySQL 5.7+/MariaDB 10.3+, ekstensi `pdo_mysql`, `mbstring`,
`openssl`, `fileinfo`, `zip`/`gd` (untuk unggah foto). Tidak butuh Node.js — CSS memakai CDN Tailwind.

---

## PAKET

| Paket | Isi | Untuk |
|---|---|---|
| `pempek-update-2026-11-29.zip` (±22 KB) | 8 file yang berubah + `BACA-DULU.md` | hosting yang **sudah** punya aplikasi ini |
| `pempek-lengkap-siap-hosting.zip` (±7 MB) | seluruh aplikasi + `vendor/` + `database/pempek_made.sql` + `.env.hosting.example` | pasang **dari nol**, tanpa perlu composer/terminal |

---

## A. Kalau temanmu sudah menghosting versi lama

1. Kirim `pempek-update-2026-11-29.zip`.
2. Dia upload 8 file itu menimpa path yang sama (lewat File Manager / FTP).
3. Jalankan `php artisan config:clear` dan `php artisan view:clear` (atau hapus isi `storage/framework/views/`).
4. Kalau foto upload tidak tampil: `php artisan storage:link` sekali.
5. Uji: tambah menu dengan **harga coret kosong** (harus tersimpan) dan **dengan foto** (tidak boleh error).

Detail per file ada di `BACA-DULU.md` dalam paket itu.

---

## B. Pasang dari nol (paket lengkap)

### B1. Kalau hostingnya punya cPanel (Hostinger, Niagahoster, Domainesia, dsb.)

1. **Buat database** di cPanel → MySQL Databases: nama `namauser_pempek`, user + password.
   Collation `utf8mb4_unicode_ci`.
2. **Import data**: phpMyAdmin → pilih database baru → tab **Import** → unggah `database/pempek_made.sql`.
   Cek: 8 tabel, `menu_items` berisi 9 baris.
3. **Upload aplikasi**: File Manager → unggah ZIP → **Extract** ke luar `public_html`,
   misalnya ke `/home/namauser/pempek`.
4. **Arahkan domain ke folder `public/`**: cPanel → Domains → Document Root = `/home/namauser/pempek/public`.
   Kalau tidak bisa diubah, taruh aplikasi di dalam `public_html` tapi ikuti cara "tanpa docroot" di bawah.
5. **Buat `.env`**: ganti nama `env-hosting-example.txt` → `.env`, lalu isi:
   ```
   APP_URL=https://domainkamu.com
   DB_DATABASE=namauser_pempek
   DB_USERNAME=namauser_pempek
   DB_PASSWORD=password-dari-langkah-1
   ```
   (APP_KEY sudah terisi; kalau mau buat sendiri, jalankan `php artisan key:generate` bila terminal tersedia.)
6. **Izin folder**: `storage/` dan `bootstrap/cache/` → 755 (kalau error tulis, coba 775).
7. **Symlink storage** — dua cara:
   - Ada terminal: `php artisan storage:link`
   - Tanpa terminal: buat folder `public/storage` lalu arahkan sebagai symlink ke `storage/app/public`
     (File Manager cPanel punya fitur "Create Symlink"), atau sementara ganti isi `.env` `FILESYSTEM_DISK=local`
     dan unggah foto lewat panel admin tetap tersimpan (hanya perlu penyesuaian URL).
8. **Aktifkan SSL** (cPanel → SSL/TLS Status → AutoSSL / Let's Encrypt).
9. **Uji**:
   - `https://domainkamu.com` → halaman depan muncul, 9 kartu menu.
   - `https://domainkamu.com/admin` → login: `admin@pempekmade.test` / `password123`
   - **Segera ganti password admin** setelah login pertama.
   - Tambah menu (dengan & tanpa foto) → harus tersimpan tanpa error.
   - Checkout dari halaman depan → pesan WhatsApp terbentuk, pesanan masuk di admin.

### B2. Kalau aplikasi harus ditaruh di dalam `public_html` (docroot tidak bisa diubah)

Tambahkan `.htaccess` di `public_html`:

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteRule ^(.*)$ public/$1 [L]
</IfModule>
```

Lalu pastikan file `.env`, `app/`, `storage/`, `database/` **tidak bisa** diakses dari browser
(uji buka `https://domainkamu.com/.env` → harus 403/404).

### B3. VPS (kalau mau lebih serius)

Ringkas: Ubuntu 22.04 + nginx + php8.2-fpm + mysql-server →
clone/unggah aplikasi ke `/var/www/pempek` → `composer install --no-dev` → `.env` produksi →
`php artisan key:generate && php artisan storage:link` → nginx `root /var/www/pempek/public;` →
`chown -R www-data:www-data storage bootstrap/cache` → sertifikat dengan `certbot`.

---

## Yang WAJIB diubah saat produksi

| Setelan | Nilai produksi | Kenapa |
|---|---|---|
| `APP_ENV` | `production` | mematikan pesan debug |
| `APP_DEBUG` | `false` | halaman error tidak boleh membocorkan detail/kredensial |
| `APP_URL` | `https://domainkamu.com` | tautan & aset benar |
| Password admin | diganti | akun bawaan diketahui publik |

## Yang JANGAN dilakukan di hosting berisi data

- `php artisan migrate --seed` → `DatabaseSeeder` memakai `create()`, data akan **tergandakan**.
- Menghapus `storage/` atau `bootstrap/cache/` (bukan isinya).
- Mengunggah `.env` dari laptop (isinya beda; buat `.env` baru di hosting).

## Pertanyaan yang sering muncul

**Composer tidak ada di hosting?** Pakai paket lengkap — `vendor/` sudah termasuk.
**Tidak ada terminal/SSH?** Semua langkah di atas bisa lewat File Manager + phpMyAdmin,
kecuali `storage:link` (pakai Create Symlink) dan `key:generate` (APP_KEY sudah disiapkan).
**Tailwind tidak muncul?** Halaman butuh internet untuk `cdn.tailwindcss.com` dan Google Fonts.
**Foto upload tidak tampil?** Cek `public/storage` symlink dan izin `storage/app/public`.