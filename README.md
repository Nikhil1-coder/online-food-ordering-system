# 🍔 Bigg Bite - Online Food Ordering System

A web-based food ordering system developed using HTML, CSS, PHP, and MySQL.

The system allows customers to browse food items, add products to a cart, place orders, and allows an admin to manage and update order status.

## 🚀 Features

### Customer Features
- Browse available food items
- View food name, description, category and price
- Add food items to cart
- View cart and total amount
- Enter customer and delivery details
- Place food orders

### Admin Features
- View incoming orders
- View customer details
- View order total
- Update order status
- Manage order progress

## 🛠️ Technologies Used

- HTML5
- CSS3
- PHP
- MySQL
- XAMPP / Apache
- Git & GitHub

## 🔄 Project Flow

Customer  
↓  
Browse Menu  
↓  
Add Food to Cart  
↓  
Checkout  
↓  
Place Order  
↓  
MySQL Database  
↓  
Admin Dashboard  
↓  
Update Order Status

## 🗄️ Database

Database name:

`food_ordering`

### Tables

| Table | Purpose |
|---|---|
| `menu_items` | Stores available food items |
| `orders` | Stores customer order details |
| `order_items` | Stores items included in each order |

## 📂 Project Structure

```text
Online-Food-Ordering-System/
│
├── admin/
│   └── index.php
│
├── assets/
│   └── style.css
│
├── add_to_cart.php
├── cart.php
├── checkout.php
├── config.php
├── database.sql
├── index.php
├── order_success.php
└── README.md

## 📸 Screenshots

### 🏠 Customer Menu

![Customer Menu](screenshots/homepage.png)

### 👨‍💼 Admin Dashboard

![Admin Dashboard](screenshots/admin.png)