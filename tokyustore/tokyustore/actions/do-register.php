<?php
require_once '../config.php';
require_once '../auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: /tokyustore/register.php");
    exit();
}

$name     = trim($_POST['name'] ?? '');
$email    = trim($_POST['email'] ?? '');
$role     = $_POST['role'] ?? 'customer';
$password = $_POST['password'] ?? '';
$confirm  = $_POST['confirm_password'] ?? '';


if (!$name || !$email || !$password) {
    setFlash('error', 'Semua field wajib diisi.');
    header("Location: /tokyustore/register.php");
    exit();
}

if (!in_array($role, ['customer', 'seller'])) {
    $role = 'customer';
}

if (strlen($password) < 6) {
    setFlash('error', 'Password minimal 6 karakter.');
    header("Location: /tokyustore/register.php");
    exit();
}

if ($password !== $confirm) {
    setFlash('error', 'Konfirmasi password tidak cocok.');
    header("Location: /tokyustore/register.php");
    exit();
}

$db = getDB();


$stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param('s', $email);
$stmt->execute();
if ($stmt->get_result()->num_rows > 0) {
    setFlash('error', 'Email sudah terdaftar.');
    header("Location: /tokyustore/register.php");
    exit();
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $db->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
$stmt->bind_param('ssss', $name, $email, $hash, $role);

if ($stmt->execute()) {
    setFlash('success', 'Akun berhasil dibuat! Silakan login.');
    header("Location: /tokyustore/login.php");
} else {
    setFlash('error', 'Gagal membuat akun. Coba lagi.');
    header("Location: /tokyustore/register.php");
}
exit();
