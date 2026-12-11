CREATE DATABASE IF NOT EXISTS db_komponen_komputer
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_komponen_komputer;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS komponen (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode VARCHAR(30) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    jenis VARCHAR(60) NOT NULL,
    harga DECIMAL(12,2) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Akun awal: admin / password
-- Password disimpan dalam bentuk hash bcrypt.
INSERT INTO users (username, password, nama)
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.vo4xq0QeK', 'Administrator')
ON DUPLICATE KEY UPDATE username = username;

INSERT INTO komponen (kode, nama, jenis, harga) VALUES
('CMP001', 'RAM 8GB DDR4', 'Memori', 250000),
('CMP002', 'SSD 512GB', 'Penyimpanan', 550000),
('CMP003', 'Intel Core i5', 'Prosesor', 2200000)
ON DUPLICATE KEY UPDATE kode = kode;
