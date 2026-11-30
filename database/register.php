<?php
// ============================================================
// Handler REGISTRASI
// Menerima POST dari form Registrasi di layout.html
// ============================================================

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once 'koneksi.php';

// Ambil data dari POST
$nama       = trim($_POST['nama']       ?? '');
$email      = trim($_POST['email']      ?? '');
$password   = trim($_POST['password']   ?? '');
$konfirmasi = trim($_POST['konfirmasi'] ?? '');
$setuju     = $_POST['setuju']          ?? '';

// ── Validasi ─────────────────────────────────────────────────
if (empty($nama) || empty($email) || empty($password) || empty($konfirmasi)) {
    echo json_encode(['status' => 'error', 'message' => 'Semua field wajib diisi!']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['status' => 'error', 'message' => 'Format email tidak valid!']);
    exit;
}

if (strlen($password) < 6) {
    echo json_encode(['status' => 'error', 'message' => 'Password minimal 6 karakter!']);
    exit;
}

if ($password !== $konfirmasi) {
    echo json_encode(['status' => 'error', 'message' => 'Password dan Konfirmasi Password tidak cocok!']);
    exit;
}

if ($setuju !== '1') {
    echo json_encode(['status' => 'error', 'message' => 'Harap setujui syarat & ketentuan!']);
    exit;
}

// ── Cek email sudah terdaftar ────────────────────────────────
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param('s', $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    echo json_encode(['status' => 'error', 'message' => 'Email sudah terdaftar!']);
    $stmt->close();
    exit;
}
$stmt->close();

// ── Simpan user baru ─────────────────────────────────────────
$hashedPassword = password_hash($password, PASSWORD_BCRYPT);

$stmt = $conn->prepare("INSERT INTO users (nama, email, password) VALUES (?, ?, ?)");
$stmt->bind_param('sss', $nama, $email, $hashedPassword);

if ($stmt->execute()) {
    echo json_encode([
        'status'  => 'success',
        'message' => "Registrasi berhasil! Selamat datang, $nama."
    ]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan data: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
?>
