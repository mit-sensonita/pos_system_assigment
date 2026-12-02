# POS System (Laravel)

A point-of-sale web app for a small shop. Cashiers make sales and print receipts, and admins manage products, staff, orders and sales reports.

## Tech stack

| Part | Technology |
|------|------------|
| Backend | PHP 8.2, Laravel 12 |
| Frontend | Blade templates |
| Database | SQLite (default; MySQL also works) |
| Auth | Laravel session login with role middleware (admin, cashier) |

## Features

**Cashier**
- POS screen to add products to a sale and complete checkout
- Printable receipt for every order

**Admin**
- Dashboard with a sales overview
- Products: create, edit, delete (CRUD)
- Users: manage admin and cashier accounts
- Orders: list all orders and view order details
- Reports: sales reports

**Security**
- Login and logout
- `RoleMiddleware` protects routes: `/admin/*` is for admins only, and `/cashier/*` is for cashiers and admins

## Getting started

```bash
git clone https://github.com/mit-sensonita/pos_system_assigment.git
cd pos_system_assigment
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

Open http://localhost:8000

## Demo accounts

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@pos.com | password |
| Cashier | cashier@pos.com | password |

## Project structure

```
app/Http/Controllers/Admin/     Dashboard, Product, User, Order, Report
app/Http/Controllers/Cashier/   POSController (sale, checkout, receipt)
app/Http/Middleware/            RoleMiddleware
app/Models/                     User, Product, Order, OrderItem
resources/views/admin/          Admin pages
resources/views/cashier/        POS screen and receipt
```

## Author

**Mit Sensonita** · [github.com/mit-sensonita](https://github.com/mit-sensonita)
