# Portfolio Laravel

## Struktur yang digunakan
- `routes/web.php` — route halaman utama (`/`).
- `resources/views/portfolio.blade.php` — markup halaman dalam Blade.
- `public/assets/css/styles.css` — custom CSS.
- `public/assets/js/main.js` — interaksi menu, filter, CV, dan form kontak.

## Menjalankan lokal
1. Jalankan `php artisan serve` dari folder proyek ini.
2. Buka `http://127.0.0.1:8000`.

Halaman tetap menggunakan Tailwind, Lucide, Google Fonts, dan grafik kontribusi GitHub melalui CDN; koneksi internet diperlukan. Form kontak membuka aplikasi email (belum memakai backend pengiriman email).
