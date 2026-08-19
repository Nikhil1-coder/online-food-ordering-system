# Bigg Bite - Online Food Ordering System

A smaller, rebuilt version of my diploma project, created so the complete codebase is easy to understand and explain in interviews.

## Features
- Browse food menu
- Add food items to cart
- Checkout with customer details
- Store orders in MySQL
- Admin page to view orders
- Admin can update order status

## Tech Stack
- HTML5
- CSS3
- PHP
- MySQL
- XAMPP / Apache

## Project Flow
Customer -> Menu -> Cart -> Checkout -> MySQL Orders
                                      |
                                      v
                               Admin Dashboard
                                      |
                                      v
                              Update Order Status

## How to Run
1. Install XAMPP.
2. Start Apache and MySQL.
3. Copy this folder into `C:/xampp/htdocs/`.
4. Open phpMyAdmin: `http://localhost/phpmyadmin`
5. Import `database.sql`.
6. Check `config.php` and confirm MySQL username/password.
7. Open `http://localhost/Online-Food-Ordering-System/`
8. Admin page: `http://localhost/Online-Food-Ordering-System/admin/`

## Important Note
This is intentionally a simple interview-friendly project. It does not include online payment, user authentication, delivery tracking, or advanced security features.

## Resume Description
**Online Food Ordering System | HTML, CSS, PHP, MySQL**
Developed a web-based food ordering system that allows customers to browse menu items, add products to a cart, place orders, and store order details in MySQL. Implemented an admin dashboard to view orders and update order status.

## Future Improvements
- Customer login and registration
- Admin authentication
- Product CRUD
- Online payment integration
- Order tracking
- Better validation and security
