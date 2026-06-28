<?php
require_once '../config.php';
require_once '../auth.php';
requireRole('admin');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: /tokyustore/admin/orders.php");
    exit();
}

$id     = (int)($_POST['id'] ?? 0);
$status = $_POST['status'] ?? '';
$valid  = ['pending','paid','shipped','delivered','cancelled'];

if (!$id || !in_array($status, $valid)) {
    setFlash('error', 'Data tidak valid.');
    header("Location: /tokyustore/admin/orders.php");
    exit();
}

$db   = getDB();
$stmt = $db->prepare("UPDATE orders SET status = ? WHERE id = ?");
$stmt->bind_param('si', $status, $id);

if ($stmt->execute()) {
    setFlash('success', 'Status pesanan diperbarui.');
} else {
    setFlash('error', 'Gagal memperbarui status.');
}

header("Location: /tokyustore/admin/orders.php");
exit();
