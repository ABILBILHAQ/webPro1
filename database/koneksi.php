<?php
// ============================================================
// Konfigurasi koneksi MySQL
// Laragon default: host=localhost, user=root, password=""
// ============================================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');              // Laragon default: kosong
define('DB_NAME', 'web_programming');
define('DB_PORT', 3306);

// Buat koneksi menggunakan MySQLi
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);

// Cek koneksi
if ($conn->connect_error) {
    die(json_encode([
        'status'  => 'error',
        'message' => 'Koneksi database gagal: ' . $conn->connect_error
    ]));
}

// Set charset ke utf8mb4 agar mendukung karakter Indonesia
$conn->set_charset('utf8mb4');
?>
