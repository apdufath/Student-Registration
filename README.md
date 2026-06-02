# Student Registration Management System

A modern web application for managing university student records, built for Somaliland institutions. It provides role-based access, a liquid glass UI, and full student lifecycle management on Laravel with SQLite.

## Features

- **Authentication** — Login, registration, remember me, secure sessions
- **Role-based access** — Admin (full control) and Guest (view & search only)
- **Student management** — CRUD, soft deletes, photo uploads, real-time search, sort, pagination
- **User management** — Admin can create, edit, delete users and assign roles
- **Dashboard** — Statistics and recent activity widgets
- **Profile** — Update name, email, avatar, and password
- **Settings** — Light / dark theme (saved per user)
- **UI** — Responsive liquid glass design, collapsible sidebar, toast notifications, confirmation modals

## Tech Stack

| Layer        | Technology        |
|-------------|-------------------|
| Backend     | Laravel 13, PHP 8.3+ |
| Database    | SQLite            |
| Frontend    | Blade, Tailwind CSS 4, Vite |
| JavaScript  | Vanilla JS        |

## Requirements

- PHP 8.3+
- Composer
- Node.js 18+
- [Laravel Herd](https://herd.laravel.com/) (recommended on Windows/macOS) or `php artisan serve`

## Installation

```bash
composer install
cp .env.example .env   # if .env does not exist
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
```

### Development

With [Laravel Herd](https://herd.laravel.com/), the site is typically available at:

`http://student-registration.test`

For Vite hot reload:

```bash
npm run dev
```

Or use the combined dev script:

```bash
composer run dev
```

## Default Accounts

After seeding, you can sign in with these accounts:

### Administrators

| Name   | Email                 | Password   |
|--------|-----------------------|------------|
| Hanna  | hanna@gmail.com       | hanna@123  |
| System | admin@studentreg.test | password   |

**Admin permissions:** Dashboard, student CRUD, user management, statistics.

### Guest users

| Name      | Email                  | Password   |
|-----------|------------------------|------------|
| Abdifatah | abdifatah@gmail.com    | abdi@1234  |
| Guest     | guest@studentreg.test  | password   |

Additional demo guest accounts are created by the factory seeder.

**Guest permissions:** View and search students only (no create, edit, delete, or user management).

> New users who register through the app are assigned the **guest** role by default.

## Sample Student Data

The database is seeded with **10 Somaliland students** from `database/data/SomalilandStudents.php`:

- **Address:** Hargeisa, Somaliland (all records)
- **Phones:** `0634300001` through `0634300010`
- **Emails:** `@hargeisa.edu.sl` (derived from student names)

Example records include Mohamed Abdi Hassan, Ayaan Ibrahim Ali, Khadija Mohamed Omar, and others.

To reset the database and reseed:

```bash
php artisan migrate:fresh --seed
```

## Project Structure

```
app/
  Http/Controllers/     # Auth, Dashboard, Students, Users, Profile, Settings
  Http/Middleware/      # Admin role protection
  Http/Requests/        # Form validation
  Models/               # User, Student
  Policies/             # Authorization rules
database/
  data/SomalilandStudents.php
  seeders/              # DatabaseSeeder, StudentSeeder
resources/
  views/                # Blade layouts and pages
  css/app.css           # Liquid glass theme
  js/app.js             # Sidebar, search, theme, toasts
routes/web.php          # Application routes
```

## Useful Commands

| Command | Description |
|---------|-------------|
| `php artisan migrate:fresh --seed` | Reset DB and seed all data |
| `php artisan db:seed --class=StudentSeeder` | Seed students only |
| `php artisan storage:link` | Enable public file uploads |
| `npm run build` | Compile production assets |
| `npm run dev` | Start Vite dev server |
| `php artisan test` | Run tests |

## Security Notes

- Passwords are hashed automatically via the User model
- Routes are protected with `auth` and `admin` middleware
- CSRF protection on all forms
- File uploads restricted to JPG, PNG, WEBP (max 2MB)

## License

MIT
