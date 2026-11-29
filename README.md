# Website Pempek MADE — Versi Laravel (Admin + User)

Website UMKM Pempek MADE yang dibangun dengan **Laravel 10** siap dijalankan di **Laragon** (Windows).

## Fitur

### Sisi User (halaman `/`)
- Hero, statistik, keunggulan, banner promo
- Katalog menu dengan filter kategori (Rebus / Goreng / Pelengkap)
- Keranjang belanja tersimpan di browser (localStorage)
- Checkout: pesanan **otomatis tersimpan ke database** lalu dibuka sebagai chat WhatsApp dengan rincian pesanan lengkap
- Tentang kami, galeri, testimoni, FAQ, kontak & Google Maps
- Responsif untuk HP

### Sisi Admin (halaman `/admin`)
- Login admin (dilindungi middleware `auth` + `is_admin`)
- Dashboard statistik (jumlah menu, testimoni, FAQ, pesanan baru)
- CRUD Menu — termasuk **upload foto** dari komputer
- CRUD Testimoni (nama, asal, rating 1-5)
- CRUD FAQ
- Pesanan Masuk — rincian item, ubah status (Baru → Diproses → Selesai), hapus
- Pengaturan — nomor WhatsApp, alamat, jam buka, link Maps, promo, sosial media (tanpa edit kode)

## Akun Admin Bawaan (hasil `php artisan db:seed`)

| Email | Password |
|---|---|
| admin@pempekmade.test | password123 |

> Segera ganti password: buat fitur ganti password atau ubah langsung di database tabel `users` (kolom password ter-hash otomatis oleh Laravel).

---

# Langkah Demi Langkah Menjalankan di Laragon

## Langkah 1 — Pastikan Laragon & Composer Terpasang

1. Download **Laragon Full** dari https://laragon.org/download (pilih "Laragon Full" agar sudah termasuk MySQL, phpMyAdmin/HeidiSQL, dan Composer).
2. Install seperti aplikasi Windows biasa, lalu klik **Start All**.
3. Pastikan PHP minimal **8.1** (Laragon Full bawaan sudah 8.x). Cek dengan membuka Laragon → Menu → PHP → Version.

## Langkah 2 — Salin Folder Proyek ke Laragon

1. Ekstrak file `pempek-made-laravel.zip` (atau salin folder `pempek-made-laravel`).
2. Pindahkan ke folder `www` Laragon, sehingga menjadi:

```
C:\laragon\www\pempek-made-laravel
├── app\
├── bootstrap\
├── config\
├── database\
├── public\
├── resources\
├── routes\
├── storage\
├── composer.json
├── artisan
└── ...
```

> Catatan: jika nama folder diubah (misal jadi `pempek-made`), sesuaikan `APP_URL` di Langkah 4.

## Langkah 3 — Install Dependencies Laravel

1. Klik kanan di dalam folder proyek → **Git Bash Here** atau **Terminal** (bisa juga pakai CMD).
   Alternatif Lebih Mudah: klik ikon Laragon di taskbar → Menu → Quick app → Terminal, lalu `cd` ke folder proyek:

```bash
cd C:\laragon\www\pempek-made-laravel
composer install
```

2. Tunggu sampai selesai (perlu koneksi internet, ±2-5 menit). Ini akan membuat folder `vendor/`.

## Langkah 4 — Siapkan File `.env`

1. Salin `.env.example` menjadi `.env`:

```bash
copy .env.example .env     # di CMD
# atau
cp .env.example .env       # di Git Bash / PowerShell
```

2. Generate kunci aplikasi:

```bash
php artisan key:generate
```

3. Buka file `.env` dan cek bagian database (Laragon default MySQL: user `root`, password kosong):

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pempek_made
DB_USERNAME=root
DB_PASSWORD=
```

4. Jika nama folder proyek bukan `pempek-made-laravel`, sesuaikan juga:

```
APP_URL=http://nama-folder-anda.test
```

## Langkah 5 — Buat Database di Laragon

1. Klik ikon Laragon → **Database** (HeidiSQL atau klik phpMyAdmin).
2. Klik kanan → **Create new → Database**.
3. Nama database: `pempek_made` (harus sama dengan `DB_DATABASE` di `.env`), Collation: `utf8mb4_unicode_ci`.

## Langkah 6 — Buat Tabel & Data Awal

Masih di terminal (di dalam folder proyek):

```bash
php artisan migrate --seed
```

Perintah ini akan membuat semua tabel **sekaligus mengisi data awal**: 9 menu, 6 testimoni, 5 FAQ, pengaturan, dan akun admin.

## Langkah 7 — Aktifkan Penyimpanan Gambar

Upload foto menu butuh symlink folder storage:

```bash
php artisan storage:link
```

Jika error "symlink sudah ada", lanjut saja ke langkah 8.

## Langkah 8 — Jalankan Website

### Cara 1: Pretty URL Laragon (direkomendasikan)
1. Klik **Reload** / **Start All** di Laragon.
2. Laragon otomatis membuat vhost. Buka di browser:

```
http://pempek-made-laravel.test
```

3. Admin: `http://pempek-made-laravel.test/admin`

### Cara 2: `php artisan serve` (paling simpel)

```bash
php artisan serve
```

Lalu buka `http://127.0.0.1:8000` dan admin di `http://127.0.0.1:8000/admin`.

## Langkah 9 — Masuk ke Panel Admin

1. Buka `http://(url-anda)/admin` → otomatis diarahkan ke halaman login.
2. Login dengan akun bawaan:

```
Email    : admin@pempekmade.test
Password : password123
```

3. Selesai! Kamu bisa kelola menu, testimoni, FAQ, melihat pesanan masuk, dan mengubah pengaturan.

---

## Struktur Kode Penting

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── HomeController.php          # halaman user + simpan pesanan
│   │   └── Admin/
│   │       ├── AuthController.php      # login & logout admin
│   │       ├── DashboardController.php # statistik admin
│   │       ├── MenuController.php      # CRUD menu + upload gambar
│   │       ├── TestimonialController.php
│   │       ├── FaqController.php
│   │       ├── OrderController.php     # pesanan masuk
│   │       └── SettingController.php   # pengaturan website
│   └── Middleware/
│       └── IsAdmin.php                 # proteksi admin
├── Models/ (MenuItem, Testimonial, Faq, Setting, Order, User)

resources/views/
├── layouts/app.blade.php               # layout halaman user
├── home.blade.php                      # halaman utama + keranjang JS
├── layouts/admin.blade.php             # layout admin (sidebar)
└── admin/ (login, dashboard, menu/, testimoni/, faq/, pesanan/, pengaturan)

routes/web.php                          # semua rute user & admin
database/seeders/DatabaseSeeder.php     # data awal (menu, admin, dll)
```

## Cara Update Konten Sehari-hari (Tanpa Ngoding)

| Mau mengubah | Lakukan di |
|---|---|
| Menu & harga, foto makanan | Admin → **Kelola Menu** |
| Nomor WhatsApp, alamat, jam buka | Admin → **Pengaturan** |
| Banner promo | Admin → **Pengaturan → Promo Banner** |
| Sosial media | Admin → **Pengaturan → Sosial Media** |
| Ulasan pelanggan | Admin → **Testimoni** |
| Pertanyaan umum | Admin → **FAQ** |
| Cek pesanan dari web | Admin → **Pesanan Masuk** |

## Troubleshooting

| Masalah | Solusi |
|---|---|
| `could not find driver` | Aktifkan `pdo_mysql`: Laragon → Menu → PHP → php.ini, hapus `;` di depan `extension=pdo_mysql`, lalu Restart. |
| `SQLSTATE[HY000] [1049] Unknown database` | Database `pempek_made` belum dibuat (ulangi Langkah 5). |
| Foto upload tidak muncul | Jalankan ulang `php artisan storage:link` |
| Halaman `admin` minta login terus | Pastikan akun punya `is_admin = 1` (seeder bawaan sudah benar). |
| Port 8000 dipakai | `php artisan serve --port=8080` |
| Error `APP_KEY missing` | Jalankan `php artisan key:generate`. |
| Website `xxx.test` tidak terbuka | Pastikan Apache & MySQL sudah **Start All** di Laragon. |

## Perbedaan dari Versi Next.js

Versi Next.js (Vercel) tetap bisa dipakai untuk hosting online; versi Laravel ini ditambah:
- **Panel admin lengkap** untuk mengelola isi website tanpa edit kode
- **Database pesanan** — setiap checkout WA tercatat dan bisa dipantau
- Upload foto menu langsung dari dashboard

Keduanya menampilkan konten dan desain yang sama.
