<?php
require_once '../config.php';
require_once '../auth.php';
requireRole('admin');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: /tokyustore/admin/users.php");
    exit();
}

$name     = trim($_POST['name'] ?? '');
$email    = trim($_POST['email'] ?? '');
$role     = $_POST['role'] ?? 'customer';
$password = $_POST['password'] ?? '';
$confirm  = $_POST['confirm_password'] ?? '';

if (!$name || !$email || !$password) {
    setFlash('error', 'Semua field wajib diisi.');
    header("Location: /tokyustore/admin/create-user.php");
    exit();
}

if ($password !== $confirm) {
    setFlash('error', 'Konfirmasi password tidak cocok.');
    header("Location: /tokyustore/admin/create-user.php");
    exit();
}

if (!in_array($role, ['admin','seller','customer'])) $role = 'customer';

$db   = getDB();
$stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param('s', $email);
$stmt->execute();
if ($stmt->get_result()->num_rows > 0) {
    setFlash('error', 'Email sudah terdaftar.');
    header("Location: /tokyustore/admin/create-user.php");
    exit();
}

$hash  = password_hash($password, PASSWORD_DEFAULT);
$stmt2 = $db->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
$stmt2->bind_param('ssss', $name, $email, $hash, $role);

if ($stmt2->execute()) {
    setFlash('success', 'Pengguna berhasil ditambahkan.');
} else {
    setFlash('error', 'Gagal menambahkan pengguna.');
}

header("Location: /tokyustore/admin/users.php");
exit();
