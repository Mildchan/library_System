# Library System (Laravel + MySQL) — Starter Kit

**Stack**: Laravel 10/11, PHP ≥ 8.1, MySQL, Blade + Bootstrap 5, Auth (Laravel Breeze recommended), XAMPP Localhost

## Quick Start

1) Create Laravel project
```bash
composer create-project laravel/laravel library
cd library
cp .env.example .env
php artisan key:generate
```
2) Download this starter and **merge** its folders (`app/`, `routes/`, `database/`, `resources/`) into your Laravel project root.

3) Install Breeze for auth (optional but recommended)
```bash
composer require laravel/breeze --dev
php artisan breeze:install blade
npm install && npm run build
```

4) Configure `.env`
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=library_db
DB_USERNAME=root
DB_PASSWORD=
```

5) Migrate & Seed
```bash
php artisan migrate
php artisan db:seed
```

6) Serve
```bash
php artisan serve
```

7) Test accounts
- **Admin**: admin@example.com / password
- **Librarian**: librarian@example.com / password
- **Student**: student@example.com / password

> Roles: `admin`, `librarian`, `student`

---

## Features

- Search & filter books
- Borrow & return with due-date and fines for overdue
- Reservations queue (basic create/cancel flow)
- Admin book management (CRUD)
- User dashboard (my loans)
- Simple reports page

> This is a minimal, production-style baseline you can extend. Policies, queues, mailers, and job scheduling are stubbed in the code for clarity and can be enabled later.

---

## Route Map

- `/` — Book list & search
- `/books/{id}` — Book detail
- `/me/loans` — My loans
- `/admin/books` — Manage books (admin/librarian)
- `/admin/reports` — Simple activity summary (admin/librarian)

---

## Notes

- If you don't install Breeze yet, comment out `->middleware('auth')` groups in `routes/web.php` while testing.
- For cover uploads or report exports, integrate storage & packages as needed later.
- Fine policy is set at **5 THB/day** (edit in `LoanController`).
