<?php
require_once '../config.php';
require_once '../auth.php';
requireRole('customer');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: /tokyustore/catalog.php");
    exit();
}

$db         = getDB();
$customerId = getUser()['id'];
$productId  = (int)($_POST['product_id'] ?? 0);
$qty        = (int)($_POST['qty'] ?? 1);
$address    = trim($_POST['address'] ?? '');

if (!$productId || $qty < 1 || !$address) {
    setFlash('error', 'Data pesanan tidak lengkap.');
    header("Location: /tokyustore/catalog.php");
    exit();
}

// Ambil produk & cek stok
$stmt = $db->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param('i', $productId);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    setFlash('error', 'Produk tidak ditemukan.');
    header("Location: /tokyustore/catalog.php");
    exit();
}

if ($product['stock'] < $qty) {
    setFlash('error', 'Stok tidak cukup. Tersedia: ' . $product['stock']);
    header("Location: /tokyustore/customer/order-form.php?product_id=$productId");
    exit();
}

$total = $product['price'] * $qty;


$db->begin_transaction();
try {
    $stmt2 = $db->prepare("INSERT INTO orders (customer_id, total_price, address) VALUES (?,?,?)");
    $stmt2->bind_param('ids', $customerId, $total, $address);
    $stmt2->execute();
    $orderId = $db->insert_id;

    $stmt3 = $db->prepare("INSERT INTO order_items (order_id, product_id, qty, price) VALUES (?,?,?,?)");
    $stmt3->bind_param('iiid', $orderId, $productId, $qty, $product['price']);
    $stmt3->execute();

 
    $newStock = $product['stock'] - $qty;
    $stmt4    = $db->prepare("UPDATE products SET stock = ? WHERE id = ?");
    $stmt4->bind_param('ii', $newStock, $productId);
    $stmt4->execute();

    $db->commit();
    setFlash('success', 'Pesanan #' . $orderId . ' berhasil dibuat!');
    header("Location: /tokyustore/customer/orders.php");
} catch (Exception $e) {
    $db->rollback();
    setFlash('error', 'Gagal membuat pesanan. Coba lagi.');
    header("Location: /tokyustore/customer/order-form.php?product_id=$productId");
}
exit();
