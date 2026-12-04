# Ardson Maritime Laravel Wrapper

Migrasi ini membungkus seluruh front page + admin panel ke aplikasi Laravel, sambil menjaga kontrak API lama (`/api/v1/*`) agar JavaScript yang sudah ada tetap bekerja.

## Struktur

- `resources/views/pages/*.blade.php`  
  Hasil migrasi dari halaman publik (`index.html`, `jobs.html`, dst).
- `resources/views/admin/*.blade.php`  
  Hasil migrasi dari admin panel (`admin/index.html`, `admin/login.html`).
- `public/css`, `public/js`, `public/assets`, `public/docs`  
  Aset statis dari project lama.
- `public/api/*`  
  Legacy API PHP lama dipertahankan (public + admin endpoints) untuk menjaga kompatibilitas penuh.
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
cd laravel
php artisan serve
```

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
