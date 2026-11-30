<?php
// ============================================================
// Handler LOGIN
// Menerima POST dari form Login di layout.html
// ============================================================

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once 'koneksi.php';

// Ambil data dari POST
$email    = trim($_POST['email']    ?? '');
$password = trim($_POST['password'] ?? '');

// ── Validasi ─────────────────────────────────────────────────
if (empty($email) || empty($password)) {
    echo json_encode(['status' => 'error', 'message' => 'Email dan Password wajib diisi!']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['status' => 'error', 'message' => 'Format email tidak valid!']);
    exit;
}

// ── Cari user berdasarkan email ───────────────────────────────
$stmt = $conn->prepare("SELECT id, nama, email, password FROM users WHERE email = ?");
$stmt->bind_param('s', $email);
$stmt->execute();
$result = $stmt->get_result();
$user   = $result->fetch_assoc();
$stmt->close();

$ip = $_SERVER['REMOTE_ADDR'] ?? '-';

if ($user && password_verify($password, $user['password'])) {
    // ── Login berhasil ────────────────────────────────────────
    $log = $conn->prepare(
        "INSERT INTO login_logs (user_id, email, status, ip_address) VALUES (?, ?, 'success', ?)"
    );
    $log->bind_param('iss', $user['id'], $email, $ip);
    $log->execute();
    $log->close();

    echo json_encode([
        'status'  => 'success',
        'message' => "Login berhasil! Selamat datang, {$user['nama']}.",
        'user'    => [
            'id'    => $user['id'],
            'nama'  => $user['nama'],
            'email' => $user['email'],
        ]
    ]);
} else {
    // ── Login gagal ───────────────────────────────────────────
    $userId = $user['id'] ?? null;
    $log = $conn->prepare(
        "INSERT INTO login_logs (user_id, email, status, ip_address) VALUES (?, ?, 'failed', ?)"
    );
    $log->bind_param('iss', $userId, $email, $ip);
    $log->execute();
    $log->close();

    echo json_encode(['status' => 'error', 'message' => 'Email atau Password salah!']);
}

$conn->close();
?>
