# Mini Purchase Order (PO) Module – Laravel 12

## Project Overview
This project is a **Mini Purchase Order (PO) Module** developed as part of an interview task.
It enables managing purchase orders with multiple items, validations, filtering,
and real-time amount calculations.

---

## Tech Stack
- Laravel 12
- PHP 8.2+
- MySQL
- Blade Templates
- Bootstrap
- jQuery

---

## Features
- Purchase Order CRUD operations
- Dynamic PO items (Add / Remove rows)
- Real-time item amount and grand total calculation
- Server-side and client-side validations
- Supplier relationship display
- Filtering on PO list (Supplier, Date, Status)
- REST API summary endpoint

---

## Database Tables
- `suppliers`
- `purchase_orders`
- `purchase_order_items`

---

## Installation Steps

1. Extract the project ZIP file

2. Install dependencies:
   ```bash
   composer install

3. Create .env file and update database credentials
    php artisan key:generate

4. Generate application key:
    php artisan key:generate

5. Run migrations and seed data:
    php artisan migrate
    php artisan db:seed

6. Start the development server:
    php artisan serve

API Endpoint
GET /api/po-summary
http://127.0.0.1:8000/api/po-summary
