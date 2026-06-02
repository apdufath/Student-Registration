# Student Registration Management System

A production-ready student registration platform built with Laravel, SQLite, Tailwind CSS, and a Liquid Glass design system.

## Features

- Authentication (login, register, remember me)
- Role-based access control (admin / guest)
- Student CRUD with soft deletes, search, sort, and pagination
- User management (admin only)
- Dashboard analytics
- Profile and password management
- Image uploads with preview
- Dark / light mode (saved per user)
- Toast notifications and confirmation modals

## Requirements

- PHP 8.3+
- Composer
- Node.js 18+

## Setup

```bash
composer install
cp .env.example .env   # if needed
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
```

Serve with [Laravel Herd](https://herd.laravel.com/) or:

```bash
php artisan serve
npm run dev
```

## Default Accounts

| Role  | Email                    | Password  |
|-------|--------------------------|-----------|
| Admin | admin@studentreg.test    | password  |
| Guest | guest@studentreg.test    | password  |

## Tech Stack

- Laravel 13
- SQLite
- Tailwind CSS 4
- Vite
- Vanilla JavaScript
- Blade templates
