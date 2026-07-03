# VenuB Store — PHP/MySQL Clothing Store

A complete portfolio-ready online clothing store built with **PHP, MySQL, HTML, CSS, and JavaScript**.

## Features

- Responsive home, shop, product details, cart, checkout, profile, login, and register pages
- Product search, category filtering, and sorting
- Session-based shopping cart with quantity updates and stock limits
- Fake payment checkout that creates real orders
- Inventory reduction after checkout
- User registration/login with password hashing
- CSRF tokens on forms
- Prepared SQL statements through PDO
- Admin dashboard with stats
- Admin product CRUD
- Admin order status management

## Default Admin Login

```text
Email: admin@example.com
Password: password
```

## How to Run with XAMPP

1. Copy the `clothing-store` folder into your XAMPP `htdocs` directory.
2. Start **Apache** and **MySQL** in XAMPP.
3. Open phpMyAdmin.
4. Import `database.sql`.
5. Visit:

```text
http://localhost/clothing-store/
```

If your MySQL credentials are different, edit `config.php`:

```php
const DB_HOST = 'localhost';
const DB_NAME = 'clothing_store';
const DB_USER = 'root';
const DB_PASS = '';
```

## Project Structure

```text
clothing-store/
├── admin/
│   ├── index.php
│   ├── orders.php
│   ├── products.php
│   ├── product_form.php
│   └── delete_product.php
├── assets/
│   ├── images/
│   ├── app.js
│   └── style.css
├── includes/
│   ├── cart_helpers.php
│   ├── footer.php
│   ├── header.php
│   └── product_card.php
├── cart.php
├── checkout.php
├── config.php
├── database.sql
├── index.php
├── login.php
├── logout.php
├── product.php
├── profile.php
├── register.php
└── shop.php
```

## Suggested Next Upgrades

- Real image uploads in the admin panel
- Product variants table instead of comma-separated sizes/colors
- Stripe/PayHere/PayPal payment integration
- Email order confirmation
- Pagination for products and orders
- Customer order details page
- Wishlist
- Reviews and ratings
- Deployment to shared hosting or a VPS
