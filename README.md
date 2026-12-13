# SportGear Athletic Store

Dark-themed athletic gear e-commerce web application with cart, checkout, and admin management.

## Tech Stack

- HTML5
- CSS3
- JavaScript
- PHP
- MySQL

## Key Features

- Admin dashboard for product and order management
- Shopping cart workflow
- Checkout and order processing
- User authentication (login & registration)
- Contact and customer inquiry pages

## Local Setup (PHP & MySQL)

1. Clone the repository into your local PHP server root (e.g., `htdocs/` for XAMPP) or run PHP's built-in server.
2. Start Apache/PHP and MySQL.
3. Create `sportgear` and import `database.sql`.
4. Verify database host, username, password, and database name in `config/database.php`.
5. Open `index.php` in your browser (or run `php -S localhost:8000`).

## Static HTML Demo

A standalone static frontend version is available in [`demo-html/`](./demo-html/) and can be opened directly in a browser or hosted on GitHub Pages without PHP/MySQL.

## Project Structure

```text
sportgear-dark-ecommerce/
├── admin/ (3 files)
├── api/ (2 files)
├── config/ (1 files)
├── css/ (1 files)
├── demo-html/ (13 files)
├── includes/ (2 files)
├── js/ (1 files)
├── about.php
├── cart.php
├── checkout.php
├── contact.php
├── database.sql
├── index.php
├── login.php
├── order-confirmation.php
├── product-detail.php
├── products.php
├── profile.php
├── README.md
└── register.php
```
