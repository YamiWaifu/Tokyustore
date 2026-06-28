<?php
require_once '../config.php';
require_once '../auth.php';
requireRole('seller');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: /tokyustore/seller/dashboard.php");
    exit();
}

$db       = getDB();
$sellerId = getUser()['id'];
$id       = (int)($_POST['id'] ?? 0);


$stmt = $db->prepare("SELECT * FROM products WHERE id = ? AND seller_id = ?");
$stmt->bind_param('ii', $id, $sellerId);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    setFlash('error', 'Produk tidak ditemukan.');
    header("Location: /tokyustore/seller/dashboard.php");
    exit();
}

$name        = trim($_POST['name'] ?? '');
$category    = $_POST['category'] ?? 'other';
$price       = (float)($_POST['price'] ?? 0);
$stock       = (int)($_POST['stock'] ?? 0);
$description = trim($_POST['description'] ?? '');

if (!$name || $price < 0 || $stock < 0) {
    setFlash('error', 'Data produk tidak valid.');
    header("Location: /tokyustore/seller/edit-product.php?id=$id");
    exit();
}

if (!in_array($category, ['dx','shf','soft_vinyl','other'])) $category = 'other';

$image = $product['image'];
if (!empty($_FILES['image']['name'])) {
    $file    = $_FILES['image'];
    $ext     = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png','gif','webp'];
    if (!in_array($ext, $allowed) || $file['size'] > 2*1024*1024) {
        setFlash('error', 'File gambar tidak valid atau terlalu besar.');
        header("Location: /tokyustore/seller/edit-product.php?id=$id");
        exit();
    }
    $image   = uniqid('prod_') . '.' . $ext;
    $destDir = __DIR__ . '/../uploads/products/';
    if (!is_dir($destDir)) mkdir($destDir, 0755, true);
    move_uploaded_file($file['tmp_name'], $destDir . $image);
}

$stmt2 = $db->prepare("UPDATE products SET name=?, description=?, price=?, stock=?, category=?, image=? WHERE id=? AND seller_id=?");
$stmt2->bind_param('ssdissii', $name, $description, $price, $stock, $category, $image, $id, $sellerId);

if ($stmt2->execute()) {
    setFlash('success', 'Produk berhasil diperbarui.');
} else {
    setFlash('error', 'Gagal memperbarui produk.');
}

header("Location: /tokyustore/seller/dashboard.php");
exit();
