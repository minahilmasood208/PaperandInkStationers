CREATE DATABASE IF NOT EXISTS stationery_db CHARACTER SET utf8mb4;
USE stationery_db;
CREATE TABLE admins (id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(50) UNIQUE, password VARCHAR(255));
CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  icon VARCHAR(16) NOT NULL DEFAULT '✏️',
  name VARCHAR(100) NOT NULL,
  category VARCHAR(50) NOT NULL DEFAULT 'General',
  price DECIMAL(10,2) NOT NULL DEFAULT 0,
  stock INT NOT NULL DEFAULT 0
);
CREATE TABLE settings (id INT PRIMARY KEY, title VARCHAR(100), tagline VARCHAR(255));
INSERT INTO settings VALUES (1,'Paper & Ink Stationers','Notebooks, pens and art supplies for students, offices and people who still love writing by hand.');
INSERT INTO products (icon,name,category,price,stock) VALUES
('📓','Spiral Notebook','Notebooks',250,40),
('🖊️','Gel Pen Set','Pens',320,60),
('✏️','HB Pencils (12 pack)','Pencils',180,75),
('🖍️','Wax Crayons','Art',220,30),
('📐','Geometry Box','School',450,4),
('🎨','Watercolour Kit','Art',850,15);
