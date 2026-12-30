# Kopi Tuan Haji — Coffee Shop E-Commerce & Table Reservation System

A full-stack coffee shop web application for **Kopi Tuan Haji** featuring an online menu catalog, shopping cart and checkout, table reservations with time-slot availability, Midtrans payment integration, and an administrative management dashboard.

## Screenshots

![Coffee Shop Storefront](docs/screenshots/home.png)
![Menu Catalog](docs/screenshots/menu.png)

## Features

### Storefront & Customer Portal
- **Public Pages**: Home page, About, Photo Gallery, Contact form, and Newsletter subscription.
- **Categorized Menu Catalog**: Browse coffee and food items by category with ratings and customer reviews.
- **Cart & Order Checkout**: Add, update, and remove cart items, choose order type, submit orders, track order status, and cancel orders.
- **Table Reservations**: Book tables with available time-slot lookups, view reservation details, and cancel bookings.
- **Online Payment Integration**: Order and reservation checkout integrated with Midtrans payment processing and webhook notifications.

### Admin Dashboard
- **Catalog & Operations CRUD**: Manage menu items, categories, tables, table bookings, reservations, orders, and user accounts.
- **Payment & Invoice Management**: Record and inspect payments and generate PDF invoices (`laravel-dompdf`).
- **Reports & Analytics**: Generate sales and operational reports with Excel exports (`maatwebsite/excel`) and dashboard charts (`Chart.js`).

## Tech Stack

- **Backend**: PHP 8.2+, Laravel 12, Laravel Breeze, Laravel Sanctum
- **Frontend**: Blade Templates, Tailwind CSS, Alpine.js, Chart.js, Flatpickr, Vite
- **Payments & Exports**: Midtrans PHP SDK, `barryvdh/laravel-dompdf`, `maatwebsite/excel`
- **Database**: MySQL

## Getting Started

### Prerequisites
- PHP 8.2+
- Composer
- MySQL
- Node.js & npm

### 1. Clone and install dependencies
```bash
git clone https://github.com/Feyr9z/coffee-shop.git
cd coffee-shop
composer install
npm install
```

### 2. Configure environment variables
```bash
cp .env.example .env
php artisan key:generate
```
Configure your MySQL connection (`DB_CONNECTION`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) and optional Midtrans sandbox credentials (`MIDTRANS_MERCHANT_ID`, `MIDTRANS_CLIENT_KEY`, `MIDTRANS_SERVER_KEY`) in `.env`.

### 3. Run migrations, seeders, and build assets
```bash
php artisan migrate --seed
npm run build
```

### 4. Start the local server
```bash
php artisan serve
```
Open `http://127.0.0.1:8000`.

## Default Demo Credentials (from `UserSeeder`)

| Role | Email | Password |
|---|---|---|
| Admin | `admin@example.com` | `password` |
| Cashier | `cashier@example.com` | `password` |
| Waiter | `waiter@example.com` | `password` |
| Customer | `customer@example.com` | `password` |

---

Built by Muhammad Arief Prasmari — https://prasmari.my.id
