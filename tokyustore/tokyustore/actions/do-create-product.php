<?php
require_once '../config.php';
require_once '../auth.php';
requireRole('seller');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: /tokyustore/seller/dashboard.php");
    exit();
}

$sellerId    = getUser()['id'];
$name        = trim($_POST['name'] ?? '');
$category    = $_POST['category'] ?? 'other';
$price       = (float)($_POST['price'] ?? 0);
$stock       = (int)($_POST['stock'] ?? 0);
$description = trim($_POST['description'] ?? '');

if (!$name || $price < 0 || $stock < 0) {
    setFlash('error', 'Data produk tidak valid.');
    header("Location: /tokyustore/seller/create-product.php");
    exit();
}

if (!in_array($category, ['dx','shf','soft_vinyl','other'])) $category = 'other';


$image = 'no-image.png';
if (!empty($_FILES['image']['name'])) {
    $file    = $_FILES['image'];
    $ext     = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png','gif','webp'];
    if (!in_array($ext, $allowed) || $file['size'] > 2*1024*1024) {
        setFlash('error', 'File gambar tidak valid atau terlalu besar.');
        header("Location: /tokyustore/seller/create-product.php");
        exit();
    }
    $image   = uniqid('prod_') . '.' . $ext;
    $destDir = __DIR__ . '/../uploads/products/';
    if (!is_dir($destDir)) mkdir($destDir, 0755, true);
    move_uploaded_file($file['tmp_name'], $destDir . $image);
}

$db   = getDB();
$stmt = $db->prepare("INSERT INTO products (seller_id, name, description, price, stock, category, image) VALUES (?,?,?,?,?,?,?)");
$stmt->bind_param('issdiss', $sellerId, $name, $description, $price, $stock, $category, $image);

if ($stmt->execute()) {
    setFlash('success', 'Produk berhasil ditambahkan.');
} else {
    setFlash('error', 'Gagal menambahkan produk.');
}

header("Location: /tokyustore/seller/dashboard.php");
exit();
