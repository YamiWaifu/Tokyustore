<?php
require_once '../config.php';
require_once '../auth.php';
requireRole('admin');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: /tokyustore/admin/users.php");
    exit();
}

$id       = (int)($_POST['id'] ?? 0);
$name     = trim($_POST['name'] ?? '');
$email    = trim($_POST['email'] ?? '');
$role     = $_POST['role'] ?? 'customer';
$password = $_POST['password'] ?? '';

if (!$id || !$name || !$email) {
    setFlash('error', 'Data tidak lengkap.');
    header("Location: /tokyustore/admin/users.php");
    exit();
}

if (!in_array($role, ['admin','seller','customer'])) $role = 'customer';

$db = getDB();


$stmt = $db->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
$stmt->bind_param('si', $email, $id);
$stmt->execute();
if ($stmt->get_result()->num_rows > 0) {
    setFlash('error', 'Email sudah digunakan.');
    header("Location: /tokyustore/admin/edit-user.php?id=$id");
    exit();
}

if ($password) {
    $hash  = password_hash($password, PASSWORD_DEFAULT);
    $stmt2 = $db->prepare("UPDATE users SET name=?, email=?, role=?, password=? WHERE id=?");
    $stmt2->bind_param('ssssi', $name, $email, $role, $hash, $id);
} else {
    $stmt2 = $db->prepare("UPDATE users SET name=?, email=?, role=? WHERE id=?");
    $stmt2->bind_param('sssi', $name, $email, $role, $id);
}

if ($stmt2->execute()) {
    setFlash('success', 'Pengguna berhasil diperbarui.');
} else {
    setFlash('error', 'Gagal memperbarui pengguna.');
}

header("Location: /tokyustore/admin/users.php");
exit();
