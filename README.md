# Task Manager

A Laravel task management app.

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

## Frontend

The frontend is built with Blade templates and plain CSS. For the drag and drop, I used jQuery with jQuery UI Sortable, so you can drag a task up or down and the priority updates on its own.

## Tests

I also wrote tests for this. They cover creating, editing, deleting and reordering tasks, plus creating projects. You can run them with:

```bash
php artisan test
```

Here's a screenshot of the tests passing on my end:

![Tests passing](screenshots/tests.png)
