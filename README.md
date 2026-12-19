# Sistem Inventaris Barang — Laravel 12

Aplikasi manajemen inventaris barang berbasis web dan RESTful API yang dibangun menggunakan **Laravel 12**, **Filament (Livewire)**, **Tailwind CSS**, dan **MySQL**.

## Fitur & Teknologi Utama
- **Arsitektur & Backend:** PHP 8.3+, Laravel 12 (MVC, Eloquent ORM dengan *eager loading* untuk mencegah N+1 query, Middleware, Database Queue/Jobs).
- **Otorisasi & Autentikasi:** Laravel Breeze (web), **Spatie Laravel-Permission** (role `admin` & `staff`), dan **Laravel Sanctum** (Bearer Token API).
- **Panel Admin & Frontend:** **Filament + Livewire** (`/admin`) serta tampilan Blade + **Tailwind CSS** (`/items`).
- **Database:** MySQL dengan relasi `Category` (1) → `Item` (N) dan seeder awal.
- **API:** Endpoint RESTful terproteksi token untuk integrasi eksternal.

## Persyaratan Sistem
- PHP `>= 8.3` (ekstensi `intl`, `zip`, `pdo_mysql`)
- Composer
- Node.js `>= 20.19` atau `22 LTS` & NPM
- MySQL / MariaDB

## Cara Menjalankan di Lokal
1. Clone repositori dan masuk ke folder proyek:
   ```bash
   git clone [https://github.com/ciko16/inventarisciko-laravel.git](https://github.com/ciko16/inventarisciko-laravel.git)
   cd inventarisciko-laravel

1. install depedensi
composer install
npm install && npm run build

2. siapkan environment dan database
cp .env.example .env
php artisan key:generate
Sesuaikan DB_DATABASE, DB_USERNAME, dan DB_PASSWORD di .env, lalu jalankan: php artisan migrate --seed

3. jalankan server dan queue worker
php artisan serve
php artisan queue:work

DAFTAR ENDPOINT API
Method,Endpoint,Auth,Keterangan
POST,/api/login,Publik,Mendapatkan Bearer Token Sanctum
GET,/api/items,Bearer Token,Mengambil daftar barang beserta kategori
POST,/api/items,Bearer Token,Menambah data barang baru
