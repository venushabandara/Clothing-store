CREATE DATABASE IF NOT EXISTS clothing_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE clothing_store;

DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS product_images;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  address TEXT NULL,
  phone VARCHAR(40) NULL,
  is_admin TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(160) NOT NULL,
  slug VARCHAR(180) NOT NULL UNIQUE,
  description TEXT NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  category VARCHAR(80) NOT NULL,
  sizes VARCHAR(120) NOT NULL,
  colors VARCHAR(120) NOT NULL,
  stock INT NOT NULL DEFAULT 0,
  image VARCHAR(255) NOT NULL,
  featured TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE product_images (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT NOT NULL,
  image VARCHAR(255) NOT NULL,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  total_price DECIMAL(10,2) NOT NULL,
  shipping_price DECIMAL(10,2) NOT NULL DEFAULT 0,
  tax_price DECIMAL(10,2) NOT NULL DEFAULT 0,
  status VARCHAR(40) NOT NULL DEFAULT 'Processing',
  shipping_name VARCHAR(120) NOT NULL,
  shipping_email VARCHAR(160) NOT NULL,
  shipping_phone VARCHAR(40) NOT NULL,
  shipping_address TEXT NOT NULL,
  payment_method VARCHAR(60) NOT NULL DEFAULT 'Fake Payment',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NOT NULL,
  product_name VARCHAR(160) NOT NULL,
  size VARCHAR(20) NULL,
  color VARCHAR(40) NULL,
  quantity INT NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Admin login: admin@example.com / password
INSERT INTO users (name, email, password, is_admin, address, phone) VALUES
('Admin User', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llCib6jO4x1g4CjVVRs6K', 1, 'Colombo, Sri Lanka', '+94 77 000 0000');

INSERT INTO products (name, slug, description, price, category, sizes, colors, stock, image, featured) VALUES
('Black Hoodie', 'black-hoodie', 'Premium fleece hoodie with a relaxed streetwear fit and warm kangaroo pocket.', 35.00, 'Hoodies', 'S,M,L,XL', 'Black', 15, 'assets/images/black-hoodie.svg', 1),
('Classic White T-Shirt', 'classic-white-t-shirt', 'Soft cotton everyday t-shirt with a clean minimal look.', 20.00, 'T-Shirts', 'S,M,L,XL', 'White', 40, 'assets/images/white-tshirt.svg', 1),
('Denim Jacket', 'denim-jacket', 'Vintage inspired denim jacket with durable stitching and timeless style.', 58.00, 'Jackets', 'M,L,XL', 'Blue', 12, 'assets/images/denim-jacket.svg', 1),
('Red Summer Dress', 'red-summer-dress', 'Lightweight summer dress designed for comfort and a bold modern look.', 42.00, 'Dresses', 'S,M,L', 'Red', 18, 'assets/images/red-dress.svg', 1),
('Running Shoes', 'running-shoes', 'Breathable lightweight running shoes for daily training and casual outfits.', 64.00, 'Shoes', '7,8,9,10,11', 'Black,Green', 21, 'assets/images/running-shoes.svg', 0),
('Cargo Pants', 'cargo-pants', 'Utility cargo pants with roomy pockets and relaxed fit.', 46.00, 'Pants', 'S,M,L,XL', 'Olive,Brown', 23, 'assets/images/cargo-pants.svg', 0),
('Street Cap', 'street-cap', 'Adjustable cap that completes your streetwear outfit.', 16.00, 'Accessories', 'One Size', 'Black,Orange', 30, 'assets/images/cap.svg', 0),
('Purple Sneaker', 'purple-sneaker', 'Statement sneakers with cushioned sole and bold purple accents.', 72.00, 'Shoes', '7,8,9,10,11', 'White,Purple', 9, 'assets/images/sneaker.svg', 1);
