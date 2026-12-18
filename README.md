# Task Manager

A simple Laravel task management app.

## Requirements

- PHP 8.3+
- Composer
- MySQL

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

## Tests

```bash
php artisan test
```
