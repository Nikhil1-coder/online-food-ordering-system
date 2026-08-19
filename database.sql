CREATE DATABASE IF NOT EXISTS food_ordering;
USE food_ordering;

CREATE TABLE menu_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  description VARCHAR(255),
  category VARCHAR(50) NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  emoji VARCHAR(10) DEFAULT '🍽️',
  available TINYINT(1) DEFAULT 1
);

CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_name VARCHAR(100) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  address TEXT NOT NULL,
  total_amount DECIMAL(10,2) NOT NULL,
  status VARCHAR(30) NOT NULL DEFAULT 'Pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  menu_item_id INT NOT NULL,
  quantity INT NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  FOREIGN KEY (menu_item_id) REFERENCES menu_items(id)
);

INSERT INTO menu_items (name,description,category,price,emoji) VALUES
('Classic Burger','Crispy patty, fresh vegetables and sauce.','Burgers',129,'🍔'),
('Cheese Pizza','Loaded with cheese and classic pizza sauce.','Pizza',199,'🍕'),
('French Fries','Golden crispy fries with seasoning.','Sides',89,'🍟'),
('Veg Sandwich','Fresh vegetables with creamy dressing.','Snacks',99,'🥪'),
('Chocolate Shake','Cold, creamy chocolate shake.','Drinks',119,'🥤'),
('Paneer Roll','Spicy paneer wrapped with fresh salad.','Rolls',139,'🌯');