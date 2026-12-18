-- Instalasi BARU. Jalankan di phpMyAdmin (tab SQL).
CREATE DATABASE IF NOT EXISTS latihan_oop
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE latihan_oop;

-- password_hash dibuat NULL agar form_input.php (Modul 10, hanya nama + email)
-- tetap bisa menyimpan data. Akun tanpa password_hash tidak bisa login.
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    kategori VARCHAR(100) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'Draft',
    isi TEXT NOT NULL
) ENGINE=InnoDB;
