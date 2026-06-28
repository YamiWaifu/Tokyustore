<?php
require_once '../config.php';
require_once '../auth.php';
requireRole('admin');

$id = (int)($_GET['id'] ?? 0);

if (!$id) {
    setFlash('error', 'ID tidak valid.');
    header("Location: /tokyustore/admin/users.php");
    exit();
}


if ($id === getUser()['id']) {
    setFlash('error', 'Tidak bisa menghapus akun sendiri.');
    header("Location: /tokyustore/admin/users.php");
    exit();
}

$db   = getDB();
$stmt = $db->prepare("DELETE FROM users WHERE id = ?");
$stmt->bind_param('i', $id);

if ($stmt->execute()) {
    setFlash('success', 'Pengguna berhasil dihapus.');
} else {
    setFlash('error', 'Gagal menghapus pengguna.');
}

header("Location: /tokyustore/admin/users.php");
exit();
