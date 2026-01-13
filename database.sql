-- ============================================
-- DATABASE: inventaris_ukk
-- Sistem Inventaris Barang Gudang Sederhana
-- UKK Junior Web Developer Level 3
-- ============================================

-- Buat database
CREATE DATABASE IF NOT EXISTS inventaris_ukk;
USE inventaris_ukk;

-- ============================================
-- TABEL: users
-- Untuk menyimpan data admin yang bisa login
-- ============================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- ============================================
-- TABEL: barang
-- Untuk menyimpan data barang di gudang
-- ============================================
CREATE TABLE IF NOT EXISTS barang (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_barang VARCHAR(100) NOT NULL,
    stok INT NOT NULL DEFAULT 0,
    harga DECIMAL(12,2) NOT NULL DEFAULT 0
);

-- ============================================
-- INSERT USER ADMIN DEFAULT
-- Password: admin123 (di-hash dengan bcrypt)
-- ============================================
INSERT INTO users (username, password) VALUES 
('admin', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm');

-- ============================================
-- INSERT DATA BARANG CONTOH
-- ============================================
INSERT INTO barang (nama_barang, stok, harga) VALUES 
('Keyboard Logitech K120', 25, 150000),
('Mouse Wireless Logitech M185', 30, 125000),
('Monitor LED 24 inch', 10, 1500000),
('Kabel HDMI 2m', 50, 45000),
('USB Hub 4 Port', 20, 75000);
