# Kedai Kopi

Website landing page kedai kopi berbasis Laravel, Blade, Tailwind CSS, dan Vite.

## Fitur

- Halaman beranda dengan hero, preview menu, galeri, dan lokasi
- Halaman menu dengan filter kategori
- Halaman galeri responsif
- Optimasi asset production via Vite
- Dependency sudah diaudit dengan Composer Audit dan NPM Audit

## Teknologi

- PHP 8.3+
- Laravel 13
- Tailwind CSS 4
- Vite 8

## Instalasi

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
```

## Development

```bash
composer run dev
```

## Build Production

```bash
npm run build
```

## Testing dan Audit

```bash
vendor/bin/pint
php artisan test
composer audit
npm audit --audit-level=moderate
```

## Catatan Keamanan

File konfigurasi lokal seperti `.env`, `vendor/`, `node_modules/`, cache, dan hasil build tidak disertakan ke repository melalui `.gitignore`.
