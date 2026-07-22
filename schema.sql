-- schema.sql — Phieu 04: DB minishop_cse485, bang categories

CREATE DATABASE IF NOT EXISTS minishop_cse485
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE minishop_cse485;

CREATE TABLE IF NOT EXISTS categories (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL UNIQUE,
  description VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Seed 3 danh muc goc (khop du lieu MiniShop tu Phieu 01-03)
INSERT INTO categories (name, description) VALUES
  ('Ban phim', 'Danh muc ban phim co / membrane'),
  ('Chuot',    'Danh muc chuot may tinh'),
  ('Man hinh', 'Danh muc man hinh')
ON DUPLICATE KEY UPDATE description = VALUES(description);