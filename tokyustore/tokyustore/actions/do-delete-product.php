<?php
require_once '../config.php';
require_once '../auth.php';
requireRole('seller', 'admin');

$id       = (int)($_GET['id'] ?? 0);
$db       = getDB();
$sellerId = getUser()['id'];
$role     = getUser()['role'];

if (!$id) {
    setFlash('error', 'ID produk tidak valid.');
    header("Location: /tokyustore/seller/dashboard.php");
    exit();
}


if ($role === 'admin') {
    $stmt = $db->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param('i', $id);
} else {
    $stmt = $db->prepare("DELETE FROM products WHERE id = ? AND seller_id = ?");
    $stmt->bind_param('ii', $id, $sellerId);
}

if ($stmt->execute() && $stmt->affected_rows > 0) {
    setFlash('success', 'Produk berhasil dihapus.');
} else {
    setFlash('error', 'Gagal menghapus produk.');
}

$back = ($role === 'admin') ? '/tokyustore/admin/dashboard.php' : '/tokyustore/seller/dashboard.php';
header("Location: $back");
exit();
