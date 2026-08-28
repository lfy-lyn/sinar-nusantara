# Sinar Nusantara

Sinar Nusantara adalah aplikasi administrasi persediaan dan transaksi berbasis web untuk mengelola barang, gudang, pembelian stok, penjualan, pelanggan, dan perpindahan stok antar-gudang.
Aplikasi menggunakan panel admin [Filament](https://filamentphp.com/) pada Laravel. Antarmuka utama tersedia di `/admin` dan dilindungi oleh autentikasi.

## Fitur

- Dashboard admin dan autentikasi pengguna.
- Manajemen barang dan kategori.
- Manajemen gudang.
- Manajemen pelanggan.
- Pencatatan barang masuk beserta detailnya.
- Pencatatan penjualan beserta detailnya.
- Transfer barang antar-gudang.
- Pembatalan transaksi barang masuk, penjualan, dan transfer gudang.
- Role pengguna `admin` dan `operator`.

## Teknologi

- PHP 8.3 atau lebih baru
- Laravel 13
- Filament 5
- Livewire 4
- Vite 8
- Tailwind CSS 4
- Flowbite 4
- SQLite atau MySQL

## Persyaratan

Pastikan perangkat kerja memiliki:

- PHP dan ekstensi database yang sesuai
- Composer
- Node.js dan npm
- Database SQLite atau MySQL

Versi yang digunakan saat README ini dibuat adalah PHP 8.5.8 dan Composer 2.9.1.

## Instalasi

1. Clone repository dan masuk ke folder project.

2. Install dependensi PHP:

    ```bash
    composer install
    ```

3. Siapkan file environment dan application key:
   Pada macOS atau Linux, gunakan `cp .env.example .env` sebagai pengganti perintah `copy`.

4. Atur koneksi database pada `.env`. Untuk SQLite, buat file database jika belum ada:

    ```bash
    type nul > database\database.sqlite
    ```

    Pada macOS atau Linux, gunakan `touch database/database.sqlite`.

    ```bash
    php artisan migrate --seed
    ```

5. Install dependensi frontend:

    ```bash
    npm install
    ```

## Menjalankan aplikasi

Untuk menjalankan server Laravel, queue worker, dan Vite sekaligus:

```bash
composer run dev
```

Aplikasi dapat diakses melalui [http://localhost:8000/admin](http://localhost:8000/admin).

Untuk menjalankan proses secara terpisah:

```bash
php artisan serve
php artisan queue:listen --tries=1 --timeout=0
npm run dev
```

Untuk membuat asset production:

```bash
npm run build
```

## Akun awal

Seeder membuat akun berikut dengan password awal `password`:

| Role     | Email                          |
| -------- | ------------------------------ |
| Admin    | `admin@sinarnusantara.test`    |
| Operator | `operator@sinarnusantara.test` |

Ganti password akun setelah login pada environment selain development.

## Testing

Jalankan seluruh test dengan:

```bash
php artisan test --compact
```

Atau gunakan script Composer:

```bash
composer run test
```

## Struktur penting

```text
app/Filament/Resources/   Resource panel admin
app/Models/               Model Eloquent
database/migrations/      Struktur tabel database
database/seeders/         Role dan akun awal
resources/                Asset frontend dan view
routes/                   Route aplikasi
tests/                    Test Pest
```

## Dokumentasi

- [Dokumentasi Laravel](https://laravel.com/docs)
- [Dokumentasi Filament](https://filamentphp.com/docs)
- [Dokumentasi Vite](https://vite.dev/guide/)
  <p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
