# Ardson Maritime Laravel Wrapper

Migrasi ini membungkus seluruh front page + admin panel ke aplikasi Laravel, sambil menjaga kontrak API lama (`/api/v1/*`) agar JavaScript yang sudah ada tetap bekerja.

## Struktur

- `resources/views/pages/*.blade.php`  
  Hasil migrasi dari halaman publik (`index.html`, `jobs.html`, dst).
- `resources/views/admin/*.blade.php`  
  Hasil migrasi dari admin panel (`admin/index.html`, `admin/login.html`).
- `public/css`, `public/js`, `public/assets`  
  Sumber aset statis dan hasil minify (`*.min.css`, `*.min.js`).
- `scripts/build-assets.mjs`  
  Minify CSS/JS dan menulis ulang referensi view dengan hash cache-busting.
- `database/ardson-api/`  
  Schema SQLite/MySQL kanonik. Private state ada di `storage/api/` (di luar `public/`).
- `public/api/*`  
  API PHP standalone (public + admin endpoints); file privat dan script legacy sudah dipindahkan/dihapus.
- `routes/web.php`  
  Routing front/admin untuk URL clean (`/jobs`) dan URL lama (`/jobs.html`).
- `routes/api.php`  
  Fallback route `/api/v1/*` ke legacy API.

## Kenapa pendekatan ini

1. **Front page dan admin langsung nyambung** tanpa rewrite besar di JavaScript.
2. **Kontrak API tetap sama** (`/api/v1` dan `/api/v1/admin`) sehingga flow lama tidak rusak.
3. **Masuk ke Laravel secara bertahap**: halaman sudah di Blade dan siap dipindah endpoint per modul ketika dibutuhkan.

## Menjalankan lokal

```bash
composer install
npm install
npm run build:assets
php artisan serve
```

Jalankan `npm run build:assets` setiap kali `public/css` atau `public/js`
berubah. Script ini meminify aset dan memperbarui `?v=<hash>` di view.

Untuk produksi, aktifkan gzip/brotli dan cache immutable untuk `.min.*`
(contoh: `docs/deploy/nginx.conf.example`).

Default:
- Front page: `http://127.0.0.1:8000/`
- Admin login: `http://127.0.0.1:8000/admin/login`

## Catatan lanjutan

- Saat ini endpoint API masih legacy (`public/api`).  
  Jika ingin full native Laravel (controller + model + migration Laravel), bisa dilakukan tahap berikutnya per domain:
  - Auth admin + session
  - Jobs + insights
  - Settings + hero
  - Seafarer/request/contact/subscriber
