# Laporan Praktikum Pertemuan 12: Implementasi API

**Mata Kuliah:** Pemrograman Web  
**Topik:** Memanfaatkan API Pihak Ketiga dan Membangun REST API  
**Repository GitHub:** https://github.com/Akrambosku/portofolio-  
**Postman Collection:** `postman/souvenirparmad-api.postman_collection.json`

---

## 1. Persiapan Database & Model `Product`

Tabel `products` dibuat melalui migration `database/migrations/2026_12_17_000001_create_products_table.php` dengan kolom `id`, `name`, `price`, `stock`, `description` (nullable), dan `timestamps`. Model `app/Models/Product.php` mendefinisikan `$fillable = ['name', 'price', 'stock', 'description']` serta dilengkapi `ProductFactory` dan `ProductSeeder`.

---

## 2. Unit 1: Memanfaatkan API Pihak Ketiga

### A. Banner Cuaca Landing Page (Open-Meteo)
Controller `app/Http/Controllers/PortfolioController.php` mengambil suhu Jakarta (`latitude: -6.21`, `longitude: 106.85`) dari Open-Meteo dengan `Http::timeout(5)` dan blok `try/catch` (mengembalikan `null` saat offline).

![Banner Cuaca Jakarta](docs/screenshots/01-beranda-weather-banner.png)

### B. Form Pesanan Bertingkat (`/pesan` & `/pesan/kota/{id}`)
Controller `app/Http/Controllers/PesananController.php` mengambil daftar provinsi dan kota dari API Wilayah Indonesia (`https://emsifa.github.io/api-wilayah-indonesia/api`) dengan fallback `[]` saat offline. Dropdown `#kota` pada `resources/views/pesan.blade.php` diisi ulang secara dinamis melalui `fetch('/pesan/kota/' + id)`.

![Form Pesanan Wilayah API](docs/screenshots/02-pesan-wilayah-api.png)

---

## 3. Unit 2 & 3: REST API Produk (`ProductApiController`), `?search=` & API Explorer

- **Routing:** `routes/api.php` (`Route::apiResource('products', ProductApiController::class)`) terdaftar pada `bootstrap/app.php`.
- **Resource:** `app/Http/Resources/ProductResource.php`.
- **Controller:** `app/Http/Controllers/Api/ProductApiController.php` (`index` dengan `?search=`, `store` `201`, `show` `200`/`404`, `update` `200`, `destroy` `204`).
- **Antarmuka Uji Web:** `/api-explorer` (`resources/views/api-explorer.blade.php` & `public/assets/js/api-explorer.js`).

### Hasil Screenshot Uji API Explorer

1. **`GET /api/products` (`200 OK`)**
   ![GET 200](docs/screenshots/03-api-explorer-get-200.png)

2. **`GET /api/products/9999` (`404 Not Found`)**
   ![GET 404](docs/screenshots/04-api-explorer-get-404.png)

3. **`POST /api/products` Body B Invalid (`422 Unprocessable Content`)**
   ![POST 422](docs/screenshots/05-api-explorer-post-422.png)

---

## 4. Verifikasi Pengujian Otomatis
- `php artisan test tests/Feature/PesananTest.php tests/Feature/ProductApiTest.php --compact`: **10 tests passed (41 assertions)**.
- `php vendor/bin/pint --format agent`: **passed**.
