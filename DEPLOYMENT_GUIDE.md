# Kobaligids V7.0 — cPanel Production Deployment Guide

## 1. Server Requirements
- **PHP:** 8.3+ (`bcmath`, `ctype`, `fileinfo`, `json`, `mbstring`, `openssl`, `pdo_mysql`, `tokenizer`, `xml`)
- **Database:** MySQL 8.0+ (or MariaDB 10.6+)
- **Node.js:** Only required locally to run `npm run build` before uploading `public/build/`.

## 2. Build Production Assets Locally
```bash
composer install --optimize-autoloader --no-dev
npm install
npm run build
```

## 3. cPanel Upload & Directory Structure
1. Upload the project files to a folder outside `public_html` (e.g., `/home/username/kobaligids_app`).
2. Point your domain's document root to `/home/username/kobaligids_app/public` (or symlink `public_html` to `kobaligids_app/public`).
3. Ensure `storage/` and `bootstrap/cache/` are writable (`chmod -R 775 storage bootstrap/cache`).

## 4. Environment Configuration (`.env`)
Set production values in `.env`:
```env
APP_NAME=Kobaligids
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_cpanel_db
DB_USERNAME=your_cpanel_user
DB_PASSWORD=your_strong_password

ADMIN_INITIAL_PASSWORD=ChangeThisStrongPassword!
```

## 5. Database & Storage Initialization
Run via cPanel Terminal or SSH:
```bash
php artisan key:generate --force
php artisan migrate --force
php artisan db:seed --force
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## 6. First Admin Login
- **URL:** `https://yourdomain.com/admin/login`
- **Email:** `admin@kobaligids.com`
- **Password:** Value of `ADMIN_INITIAL_PASSWORD` from `.env` (change immediately after first login).
