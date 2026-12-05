# iTrust Mobile

An online marketplace for certified second-hand Apple iPhones, built with **Laravel 12**, **MySQL** and **Tailwind CSS**.
Customers browse phones, reserve them with a small advance and track their orders; admins manage the phone catalogue and approve orders.

![Home](docs/screenshots/01-home.jpg)

## Features

**Customers**
- Browse and search the phone catalogue
- Cart, checkout with an advance-payment reservation, order history with a verification code
- Register, login, password reset, profile management

**Admin**
- Dashboard with revenue, order and stock statistics
- Add, edit and delete phones (with image upload)
- Review and approve customer orders (filter by status)
- Admin-only access enforced by middleware

**General**
- Fully responsive (desktop, tablet and phone) with a mobile menu
- Dark, consistent design across the shop, account and admin areas

## Screenshots

### Shop
| Products | About |
|---|---|
| ![Products](docs/screenshots/03-products.jpg) | ![About](docs/screenshots/04-about.jpg) |

| Cart | Checkout |
|---|---|
| ![Cart](docs/screenshots/08-cart.jpg) | ![Checkout](docs/screenshots/09-checkout.jpg) |

| My orders | Account |
|---|---|
| ![My orders](docs/screenshots/10-my-orders.jpg) | ![Account](docs/screenshots/11-account.jpg) |

| Login | Register |
|---|---|
| ![Login](docs/screenshots/06-login.jpg) | ![Register](docs/screenshots/07-register.jpg) |

### Admin
| Dashboard | Orders |
|---|---|
| ![Admin dashboard](docs/screenshots/13-admin-dashboard.jpg) | ![Admin orders](docs/screenshots/14-admin-orders.jpg) |

| Phones | Edit phone |
|---|---|
| ![Admin phones](docs/screenshots/15-admin-phones.jpg) | ![Edit phone](docs/screenshots/16-admin-edit-phone.jpg) |

### Mobile
<p>
  <img src="docs/screenshots/m1-home.jpg" width="19%" alt="Mobile home">
  <img src="docs/screenshots/m2-menu.jpg" width="19%" alt="Mobile menu">
  <img src="docs/screenshots/m3-products.jpg" width="19%" alt="Mobile products">
  <img src="docs/screenshots/m4-cart.jpg" width="19%" alt="Mobile cart">
  <img src="docs/screenshots/m5-admin.jpg" width="19%" alt="Mobile admin">
</p>

> Customer names in the admin screenshots are anonymised.

## Run locally

Requirements: PHP 8.2+, Composer, MySQL (for example XAMPP).

```bash
composer install
cp .env.example .env          # then set DB_DATABASE, DB_USERNAME, DB_PASSWORD
php artisan key:generate
php artisan migrate           # or import your own SQL dump
php artisan storage:link
php artisan serve
```

Open http://127.0.0.1:8000. To make an account an admin, set its `user_type` column to `admin` in the `users` table.

## Static frontend (no backend)

`frontend/` is a backend-free copy of the shop (cart and orders are kept in the browser's localStorage), ready to host on any static host such as Vercel.
Rebuild it from the running app with:

```bash
php artisan serve --port=8000
python frontend-build/build.py
```

On Vercel, import the repository and set the **Root Directory** to `frontend`.

## Tech stack

Laravel 12 · PHP 8.2 · MySQL · Blade · Tailwind CSS · Vanilla JavaScript
