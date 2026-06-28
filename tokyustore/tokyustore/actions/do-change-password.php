<?php
require_once '../config.php';
require_once '../auth.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: /tokyustore/profile.php");
    exit();
}

$db      = getDB();
$userId  = getUser()['id'];
$old     = $_POST['old_password'] ?? '';
$new     = $_POST['new_password'] ?? '';
$confirm = $_POST['confirm_password'] ?? '';

if (!$old || !$new || !$confirm) {
    setFlash('error', 'Semua field wajib diisi.');
    header("Location: /tokyustore/profile.php");
    exit();
}

if (strlen($new) < 6) {
    setFlash('error', 'Password baru minimal 6 karakter.');
    header("Location: /tokyustore/profile.php");
    exit();
}

if ($new !== $confirm) {
    setFlash('error', 'Konfirmasi password tidak cocok.');
    header("Location: /tokyustore/profile.php");
    exit();
}

$stmt = $db->prepare("SELECT password FROM users WHERE id = ?");
$stmt->bind_param('i', $userId);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!password_verify($old, $user['password'])) {
    setFlash('error', 'Password lama salah.');
    header("Location: /tokyustore/profile.php");
    exit();
}

$hash  = password_hash($new, PASSWORD_DEFAULT);
$stmt2 = $db->prepare("UPDATE users SET password = ? WHERE id = ?");
$stmt2->bind_param('si', $hash, $userId);

if ($stmt2->execute()) {
    setFlash('success', 'Password berhasil diubah.');
} else {
    setFlash('error', 'Gagal mengubah password.');
}

header("Location: /tokyustore/profile.php");
exit();
