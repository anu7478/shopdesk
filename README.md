# ShopDesk: Inventory, Billing & Sales Dashboard (PHP 8)

A lightweight point-of-sale and inventory system for small retail shops: grocery, vegetable/fruit stores, kirana and dairy outlets. Built with plain **PHP 8 + PDO** so it runs on any shared hosting, no framework needed.

![Dashboard](screenshots/02-dashboard.png)

## Features

- **Sales dashboard**: today's sales, 30-day revenue, gross profit, daily sales chart, payment-method split (Chart.js)
- **Fast billing (POS)**: tap-to-add product tiles, live subtotal + 5% GST, cash / UPI / card
- **Automatic stock control**: every bill reduces stock inside a DB transaction; a bill is rejected if stock would go negative
- **Low-stock alerts**: products at or under their reorder level are flagged on the dashboard
- **Inventory management**: add/edit products, SKU, unit (kg, pc, dozen, bunch), cost and selling price
- **Printable invoices** with a clean receipt layout
- **Secure by default**: prepared statements everywhere, CSRF tokens on every form, `password_hash` logins, output escaping

| New bill | Invoice | Inventory |
|---|---|---|
| ![POS](screenshots/03-new-bill.png) | ![Invoice](screenshots/04-invoice.png) | ![Inventory](screenshots/05-inventory.png) |

## Tech stack

PHP 8.1+ · PDO (SQLite by default, MySQL-ready) · Vanilla JS · Chart.js · Responsive CSS

## Run it locally

```bash
git clone https://github.com/anu7478/shopdesk.git
cd shopdesk
php -S localhost:8080 -t public
```

Open http://localhost:8080. The database is created and filled with 30 days of demo sales on first run.
Charts load Chart.js from the jsDelivr CDN.

Demo login: `admin@shopdesk.test` / `demo1234`

### Use MySQL instead of SQLite

Change the DSN in `src/db.php`:

```php
new PDO('mysql:host=localhost;dbname=shopdesk;charset=utf8mb4', 'user', 'password', [...]);
```

## Project structure

```
public/        web root (index.php router, CSS, JS)
src/db.php     connection, schema, demo seed data
src/repo.php   all queries (dashboard stats, products, invoices)
src/helpers.php escaping, CSRF, auth, flash messages, rendering
views/         page templates
```

## Need something like this for your business?

I build custom billing, inventory, CRM and admin dashboards in PHP / Laravel, plus Flutter mobile apps that connect to them.
Reach me on [LinkedIn](https://www.linkedin.com/in/annapurna-kumari-ba36a8297/).
