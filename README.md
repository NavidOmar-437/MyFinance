# MyFinance

Personal finance management application built with Laravel 13.

## Requirements

- PHP 8.3+
- Composer
- MySQL
- Laragon or another local PHP server

This project does not use Node.js, NPM, Vite, React, or Vue. The frontend uses Blade, CSS, Tailwind CDN, Chart.js CDN, Lucide CDN, and vanilla JavaScript.

## Installation

```bash
cd MyFinance
composer install
cp .env.example .env
php artisan key:generate
```

Configure MySQL in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=myfinance
DB_USERNAME=root
DB_PASSWORD=
```

Create the database, then run:

```bash
php artisan migrate --seed
php artisan serve
```

Avoid `migrate:fresh` if you need to keep existing financial data; it drops all database tables.

Open `http://127.0.0.1:8000`.
