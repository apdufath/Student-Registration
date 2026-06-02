# Student Registration Management System

A modern web application for managing university student records, built for Somaliland institutions. It provides role-based access, a liquid glass UI, and full student lifecycle management on Laravel with SQLite.

## Features

- **Authentication** — Login, registration, remember me, secure sessions
- **Role-based access** — Admin (full control) and Normal User (view & search)
- **Student management** — CRUD, soft deletes, photo uploads, real-time search, sort, pagination
- **User management** — Admin can create, edit, delete users and assign roles
- **Dashboard** — Statistics and recent activity widgets
- **Profile** — Update name, email, avatar, and password
- **Settings** — Light / dark theme (saved per user)
- **AI Assistant** — Chatbot with access to student and attendance data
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

## Default Users

After running `php artisan migrate --seed`, the system includes exactly **two** accounts:

| Name | Email | Password | Role |
|------|-------|----------|------|
| Abdifatah | abdifatah@gmail.com | abdi@1234 | Admin |
| Nuur | nuur@gmail.com | nuur@123 | Normal User |

Use these credentials on the login page to access the application.

### Admin (Abdifatah)

Administrators have full access to the system:

- Dashboard with statistics and recent activity
- Student management — create, edit, delete, search, and view profiles
- User management — create, edit, and delete users; assign roles
- Attendance — take attendance and view all records
- AI Assistant — chat with system-aware help
- Profile and settings — update account details and theme

Admins use the **sidebar layout** with full navigation.

### Normal User (Nuur)

Normal users have read-focused access (stored internally as the `guest` role):

- Dashboard with statistics
- Students — view, search, and open student profiles (no create, edit, or delete)
- Attendance — view records only (cannot take attendance)
- AI Assistant — chat with system-aware help
- Profile and settings — update account details and theme

Normal users use the **top navigation layout** without admin-only menu items.

### Additional users

Admins can create more users from **Users** in the sidebar. New accounts registered through the public registration page are assigned the **Normal User** role by default.

To reset the database and restore only these default users:

```bash
php artisan migrate:fresh --seed
```

## Sample Student Data

The database is seeded with **10 Somaliland students** from `database/data/SomalilandStudents.php`:

- **Address:** Hargeisa, Somaliland (all records)
- **Phones:** `0634300001` through `0634300010`
- **Emails:** `@hargeisa.edu.sl` (derived from student names)

Example records include Mohamed Abdi Hassan, Ayaan Ibrahim Ali, Khadija Mohamed Omar, and others.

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
| `php artisan migrate:fresh --seed` | Reset DB; seeds default users and sample students |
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
