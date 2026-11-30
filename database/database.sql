-- ============================================================
-- DATABASE: web_programming
-- Jalankan script ini di phpMyAdmin atau MySQL CLI
-- ============================================================

CREATE DATABASE IF NOT EXISTS web_programming
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE web_programming;

-- ------------------------------------------------------------
-- Tabel: users (menyimpan data login & registrasi)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id          INT          AUTO_INCREMENT PRIMARY KEY,
    nama        VARCHAR(100) NOT NULL,
    email       VARCHAR(150) NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,          -- disimpan dalam bentuk hash
    created_at  DATETIME     DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME     DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Tabel: login_logs (mencatat setiap percobaan login)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS login_logs (
    id          INT          AUTO_INCREMENT PRIMARY KEY,
    user_id     INT,
    email       VARCHAR(150) NOT NULL,
    status      ENUM('success','failed') NOT NULL,
    ip_address  VARCHAR(45),
    login_at    DATETIME     DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Contoh data awal (password: "admin123" → di-hash dengan PHP)
-- Jalankan register.php untuk menambah user nyata
-- ------------------------------------------------------------
-- INSERT INTO users (nama, email, password) VALUES
--   ('Admin', 'admin@example.com', '$2y$10$...');   ← hasil password_hash()

-- Lihat semua user
-- SELECT id, nama, email, created_at FROM users;
