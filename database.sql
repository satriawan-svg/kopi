-- Import via phpMyAdmin. Login admin awal: admin / admin123 (segera ganti)
CREATE DATABASE IF NOT EXISTS cafe_kopi CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cafe_kopi;
CREATE TABLE admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,        -- hasil password_hash()
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  category VARCHAR(50) NOT NULL,
  price INT NOT NULL,
  description TEXT,
  image_path VARCHAR(255) NULL,               -- nama file di assets/uploads/menu/ (NULL = pakai gambar default)
  status ENUM('tersedia','habis') NOT NULL DEFAULT 'tersedia',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
INSERT INTO admins (username,password_hash) VALUES ('admin','$2b$10$XD4k/oyZBqjXhGpTY060DOeYDuAc9brOy7HUEBvxq2upBqUG4e4DO');
INSERT INTO products (name,category,price,description,status) VALUES
('Espresso','Kopi',18000,'Shot tunggal pekat dengan crema tebal dari biji single origin Lombok.','tersedia'),
('V60 Manual Brew','Kopi',28000,'Seduhan tangan bersih dan floral, pilihan biji berganti setiap pekan.','tersedia'),
('Kopi Susu Gula Aren','Kopi',24000,'Espresso, susu segar, dan gula aren asli. Favorit pelanggan.','tersedia'),
('Matcha Latte','Non-Kopi',27000,'Matcha Jepang dengan susu creamy, manis seimbang.','tersedia'),
('Croissant Butter','Pastry',22000,'Dipanggang setiap pagi, renyah di luar dan lembut di dalam.','habis'),
('Choco Almond Cookie','Pastry',15000,'Cookie cokelat pekat dengan taburan almond panggang.','tersedia');
