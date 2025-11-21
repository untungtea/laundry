    -- Laundry System Schema (MySQL)

CREATE DATABASE IF NOT EXISTS laundry;
USE laundry;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(191),
  username VARCHAR(100) UNIQUE,
  email VARCHAR(191),
  phone VARCHAR(30),
  password VARCHAR(255),
  role ENUM('owner','admin','employee','customer') DEFAULT 'customer',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL
);

CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_code VARCHAR(50) UNIQUE,
  user_id INT,
  service_type ENUM('kg','item'),
  weight DECIMAL(8,2),
  price DECIMAL(12,2),
  status ENUM('pending','processing','ready','delivered','completed','cancelled') DEFAULT 'pending',
  payment_status ENUM('unpaid','paid','partial') DEFAULT 'unpaid',
  note TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL,
  FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT,
  item_name VARCHAR(191),
  qty INT DEFAULT 1,
  price DECIMAL(12,2),
  FOREIGN KEY (order_id) REFERENCES orders(id)
);

CREATE TABLE payments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT,
  method VARCHAR(50),
  amount DECIMAL(12,2),
  proof VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (order_id) REFERENCES orders(id)
);

CREATE TABLE reviews (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  order_id INT,
  rating TINYINT,
  comment TEXT,
  approved TINYINT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (order_id) REFERENCES orders(id)
);
