# Digitanesia — Company Profile (Laravel 13 + Filament 5)

Situs publik = Blade + CSS/JS polos (tanpa build npm). Admin = Filament di `/admin`.

## Struktur singkat

| Bagian | Lokasi |
|---|---|
| Halaman utama | `routes/web.php` → `HomeController@index` → `resources/views/home.blade.php` |
| Section | `resources/views/partials/*.blade.php` (hero, about, services, projects, process, testimonials, team, contact, header, footer) |
| CSS / JS | `public/css/site.css`, `public/js/site.js` |
| Konten (tabel) | `services`, `projects`, `process_steps`, `testimonials`, `team_members`, `contact_messages` |
| Pengaturan situs | tabel `settings` (1 baris JSON) → helper `setting('contact.email')` |
| Gambar | helper `media($path)` → disk `public` (`storage/app/public`) |
| Admin | `app/Filament` — Layanan, Portofolio, Tahap Proses, Testimoni, Tim, Pesan Masuk, Pengaturan Situs |

Section testimoni dan tim otomatis muncul begitu ada datanya (kosong = disembunyikan, sama seperti situs lama).
Form kontak: validasi, throttle 5×/menit, honeypot anti-spam, tersimpan di menu **Pesan Masuk** (badge = belum dibaca).

## Instalasi lokal

```bash
composer install
cp .env.example .env          # atur DB (default sqlite)
php artisan key:generate
# salin folder img/ dari situs HTML lama ke public/img/ dulu (logo, maskot, screenshot Rentra)
php artisan migrate --seed
php artisan storage:link
php artisan make:filament-user
php artisan serve             # http://localhost:8000 , admin: /admin
```

Seeder mengisi konten situs lama dan menyalin gambar `public/img/...` ke storage agar bisa diganti dari admin.
Kalau gambar belum disalin saat seed, salin lalu jalankan `php artisan db:seed` lagi (aman diulang; data yang sudah ada tidak digandakan).

Tes: `php artisan test`

## Deploy ke cPanel

Syarat: PHP 8.3+ dengan ekstensi `intl`, `pdo_mysql`, `fileinfo`, `zip` (cek di *Select PHP Version*).

1. **Siapkan vendor di lokal** (kalau cPanel tidak ada Terminal/composer):
   `composer install --no-dev --optimize-autoloader`
2. **Database**: cPanel → MySQL Databases → buat DB + user, beri ALL PRIVILEGES.
3. **Upload**: zip project (beserta `vendor`, tanpa `node_modules`/`.env`), upload ke `/home/USER/digitanesia` (di LUAR `public_html`), extract.
4. **Arahkan domain ke folder public** — pilih salah satu:
   - Domain/subdomain: set *Document Root* ke `/home/USER/digitanesia/public`, **atau**
   - Domain utama (`public_html` tidak bisa diubah): salin isi `digitanesia/public/` ke `public_html/`,
     lalu timpa `public_html/index.php` dengan `deploy/public_html-index.php` (sudah menunjuk ke `../digitanesia`).
5. **.env** (salin dari `.env.example`):
   ```
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://domainanda.com
   DB_CONNECTION=mysql
   DB_HOST=localhost
   DB_DATABASE=user_digitanesia
   DB_USERNAME=user_digitanesia
   DB_PASSWORD=...
   ADMIN_EMAIL=admin@domainanda.com
   ADMIN_PASSWORD=ganti-password-kuat
   ```
6. **Terminal cPanel** (di folder project):
   ```bash
   php artisan key:generate --force
   php artisan migrate --seed --force
   php artisan storage:link
   php artisan optimize
   php artisan filament:optimize
   ```
   Lalu kosongkan lagi `ADMIN_PASSWORD` di `.env` dan ganti password lewat admin.
7. **Permission**: `storage/` dan `bootstrap/cache/` harus bisa ditulis (755/775).

Tanpa Terminal: jalankan perintah di langkah 6 lewat *Cron Jobs* sekali jalan
(`cd /home/USER/digitanesia && php artisan migrate --seed --force`), lalu hapus cron-nya.
Untuk `storage:link` di mode `public_html`, symlink harus ke `public_html/storage` → `/home/USER/digitanesia/storage/app/public`
(`ln -s /home/USER/digitanesia/storage/app/public /home/USER/public_html/storage`).

Setelah ubah kode di server: `php artisan optimize:clear && php artisan optimize`.
