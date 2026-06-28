<?php
require_once '../config.php';
require_once '../auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: /tokyustore/login.php");
    exit();
}

$token   = $_POST['token'] ?? '';
$pass    = $_POST['password'] ?? '';
$confirm = $_POST['confirm_password'] ?? '';

if (!$token || !$pass) {
    setFlash('error', 'Data tidak lengkap.');
    header("Location: /tokyustore/forgot-password.php");
    exit();
}

if (strlen($pass) < 6) {
    setFlash('error', 'Password minimal 6 karakter.');
    header("Location: /tokyustore/reset-password.php?token=$token");
    exit();
}

if ($pass !== $confirm) {
    setFlash('error', 'Konfirmasi password tidak cocok.');
    header("Location: /tokyustore/reset-password.php?token=$token");
    exit();
}

$db   = getDB();
$stmt = $db->prepare("SELECT id FROM users WHERE reset_token = ?");
$stmt->bind_param('s', $token);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    setFlash('error', 'Token tidak valid.');
    header("Location: /tokyustore/forgot-password.php");
    exit();
}

$hash  = password_hash($pass, PASSWORD_DEFAULT);
$null  = null;
$stmt2 = $db->prepare("UPDATE users SET password = ?, reset_token = NULL WHERE id = ?");
$stmt2->bind_param('si', $hash, $user['id']);
$stmt2->execute();

setFlash('success', 'Password berhasil direset. Silakan login.');
header("Location: /tokyustore/login.php");
exit();
