# Tokobestari

## Requirements

- PHP 8.4
- Composer
- Node.js and npm
- SQL Database (MySQL, PostgreSQL, SQLite, SQL Server)

## Installation

1. Install PHP dependencies:

```bash
composer install
```

2. Copy the .env file and generate application key:

```bash
cp .env.example .env
php artisan key:generate
```

3. Config a database settings in `.env`.

4. Run a migration:
```bash
php artisan migrate
```

5. Install frontend dependencies:

```bash
npm install
```

## Development

Run laravel server:

```bash
php artisan serve
```

Compile frontend assets:

```bash
npm run dev
```
