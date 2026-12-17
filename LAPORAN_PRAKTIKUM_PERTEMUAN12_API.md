# Laporan Praktikum Pertemuan 12: Implementasi API

**Mata Kuliah:** Pemrograman Web  
**Topik:** Memanfaatkan API Pihak Ketiga dan Membangun REST API dengan Laravel  
**Repository GitHub:** https://github.com/Akrambosku/portofolio-  
**Postman Collection:** `postman/souvenirparmad-api.postman_collection.json`

---

## 1. Persiapan Database & Model `Product`

Tabel `products` dibuat melalui migration `database/migrations/2026_12_17_000001_create_products_table.php` dengan kolom `id`, `name`, `price`, `stock`, `description` (nullable), dan `timestamps`.

### `app/Models/Product.php`
```php
<?php

namespace App\Models;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'price',
        'stock',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'stock' => 'integer',
        ];
    }
}
```

Data awal disediakan melalui `database/seeders/ProductSeeder.php` (Kaos Paramadina, Tumbler Paramadina, Tote Bag Kanvas, Lanyard & ID Card Holder, Jaket Hoodie Paramadina) dan dipanggil dari `database/seeders/DatabaseSeeder.php`.

---

## 2. Unit 1: Memanfaatkan API Pihak Ketiga

### A. Form Pesanan Bertingkat (API Wilayah Indonesia)
Controller `app/Http/Controllers/PesananController.php` mengambil daftar provinsi dan kota/kabupaten dari `https://emsifa.github.io/api-wilayah-indonesia/api` menggunakan `Http::timeout(5)` dengan blok `try/catch` agar aplikasi tetap berjalan normal (mengembalikan array kosong `[]`) ketika koneksi internet terputus.

#### `app/Http/Controllers/PesananController.php`
```php
<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Http;
use Throwable;

class PesananController extends Controller
{
    private string $baseUrl = 'https://emsifa.github.io/api-wilayah-indonesia/api';

    public function create(): View
    {
        $provinsi = $this->fetchJson("{$this->baseUrl}/provinces.json");

        return view('pesan', compact('provinsi'));
    }

    public function kota(string $idProvinsi): JsonResponse
    {
        if (! preg_match('/^\d+$/', $idProvinsi)) {
            return response()->json([]);
        }

        $kota = $this->fetchJson("{$this->baseUrl}/regencies/{$idProvinsi}.json");

        return response()->json($kota);
    }

    private function fetchJson(string $url): array
    {
        try {
            $res = Http::timeout(5)->get($url);

            if ($res->successful() && is_array($res->json())) {
                return $res->json();
            }
        } catch (Throwable) {
            return [];
        }

        return [];
    }
}
```

Route didaftarkan di `routes/web.php`:
```php
Route::get('/', [PortfolioController::class, 'index'])->name('portfolio');
Route::get('/pesan', [PesananController::class, 'create'])->name('pesan.create');
Route::get('/pesan/kota/{id}', [PesananController::class, 'kota'])->name('pesan.kota');
```

Pada `resources/views/pesan.blade.php`, dropdown `#kota` diperbarui secara dinamis melalui `fetch('/pesan/kota/' + encodeURIComponent(this.value))` setiap kali dropdown `#provinsi` berubah.

### B. Banner Cuaca Landing Page (Open-Meteo)
Controller `app/Http/Controllers/PortfolioController.php` mengambil suhu Jakarta (`latitude: -6.21`, `longitude: 106.85`) dari Open-Meteo dan meneruskannya ke `resources/views/portfolio.blade.php`. Jika API gagal dijangkau, `$suhu` bernilai `null` dan banner tidak ditampilkan sehingga halaman tetap aman.

#### `app/Http/Controllers/PortfolioController.php`
```php
<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Http;
use Throwable;

class PortfolioController extends Controller
{
    public function index(): View
    {
        $suhu = null;

        try {
            $res = Http::timeout(5)->get('https://api.open-meteo.com/v1/forecast', [
                'latitude' => -6.21,
                'longitude' => 106.85,
                'current' => 'temperature_2m,wind_speed_10m',
            ]);

            if ($res->successful()) {
                $suhu = $res->json('current.temperature_2m');
            }
        } catch (Throwable) {
            $suhu = null;
        }

        return view('portfolio', compact('suhu'));
    }
}
```

Cuplikan tampilan pada `resources/views/portfolio.blade.php`:
```blade
@if ($suhu !== null)
  <div id="weather-banner" class="border-b border-cyan-300/20 bg-cyan-950/40 px-5 py-2.5 text-center text-sm text-cyan-100" role="status">
    <span class="font-mono text-xs uppercase tracking-wider text-cyan-300">Open-Meteo</span>
    <span class="mx-2 text-slate-600">|</span>
    Cuaca Jakarta saat ini: <span class="font-semibold text-white">{{ $suhu }} °C</span>
  </div>
@endif
```

---

## 3. Unit 2 & 3: REST API Produk (`ProductApiController`) & Pencarian

### A. Routing & Resource
File `routes/api.php` didaftarkan pada `bootstrap/app.php` (`api: __DIR__.'/../routes/api.php'`):
```php
use App\Http\Controllers\Api\ProductApiController;
use Illuminate\Support\Facades\Route;

Route::apiResource('products', ProductApiController::class);
```

`app/Http/Resources/ProductResource.php`:
```php
public function toArray(Request $request): array
{
    return [
        'id' => $this->id,
        'name' => $this->name,
        'price' => $this->price,
        'stock' => $this->stock,
        'description' => $this->description,
    ];
}
```

### B. Controller API (`app/Http/Controllers/Api/ProductApiController.php`)
Mendukung 5 endpoint CRUD standar serta filter pencarian `?search=` pada `index`:
```php
public function index(Request $request): AnonymousResourceCollection
{
    $products = Product::query()
        ->when($request->filled('search'), function ($query) use ($request): void {
            $query->where('name', 'like', '%'.$request->string('search')->toString().'%');
        })
        ->latest()
        ->get();

    return ProductResource::collection($products);
}

public function store(Request $request): JsonResponse
{
    $data = $request->validate([
        'name' => 'required|string|max:255',
        'price' => 'required|integer|min:0',
        'stock' => 'required|integer|min:0',
        'description' => 'nullable|string',
    ]);

    $product = Product::query()->create($data);

    return (new ProductResource($product))
        ->response()
        ->setStatusCode(201);
}

public function show(Product $product): ProductResource
{
    return new ProductResource($product);
}

public function update(Request $request, Product $product): ProductResource
{
    $data = $request->validate([
        'name' => 'sometimes|required|string|max:255',
        'price' => 'sometimes|required|integer|min:0',
        'stock' => 'sometimes|required|integer|min:0',
        'description' => 'nullable|string',
    ]);

    $product->update($data);

    return new ProductResource($product);
}

public function destroy(Product $product): JsonResponse
{
    $product->delete();

    return response()->json(null, 204);
}
```

### C. Skenario Pengujian Endpoint API
| No | Request | Status Code | Keterangan |
| --- | --- | --- | --- |
| 1 | `GET /api/products` | `200 OK` | Daftar produk di dalam kunci `data` |
| 2 | `GET /api/products/1` | `200 OK` | Detail satu produk |
| 3 | `GET /api/products/9999` | `404 Not Found` | ID tidak ditemukan (JSON) |
| 4 | `POST /api/products` (Body A valid) | `201 Created` | Produk baru tersimpan |
| 5 | `POST /api/products` (Body B invalid) | `422 Unprocessable` | Pesan error validasi JSON |
| 6 | `PUT /api/products/1` (Body C) | `200 OK` | Harga produk diperbarui |
| 7 | `DELETE /api/products/{id}` | `204 No Content` | Produk dihapus tanpa body |
| 8 | `GET /api/products?search=kaos` | `200 OK` | Filter produk berdasarkan nama |
| 9 | `GET /api/products?search=tidakada` | `200 OK` | Mengembalikan `"data": []` |

---

## 4. Lampiran Screenshot Implementasi (Checkpoint 1 & 2)

> Tempelkan screenshot hasil running lokal (`php artisan serve` & Postman) pada bagian di bawah ini sebelum pengumpulan akhir:

1. **Checkpoint 1.1 — Halaman `/pesan` (Provinsi & Kota Terpilih):**
   - `[Lampirkan screenshot browser halaman http://127.0.0.1:8000/pesan]`
2. **Checkpoint 1.2 — Landing Page `/` (Banner Cuaca Jakarta):**
   - `[Lampirkan screenshot browser halaman http://127.0.0.1:8000]`
3. **Checkpoint 2.1 — Postman `GET /api/products` (`200 OK`):**
   - `[Lampirkan screenshot Postman status 200]`
4. **Checkpoint 2.2 — Postman `GET /api/products/9999` (`404 Not Found`):**
   - `[Lampirkan screenshot Postman status 404]`
5. **Checkpoint 2.3 — Postman `POST /api/products` Body B (`422 Unprocessable Content`):**
   - `[Lampirkan screenshot Postman status 422]`
