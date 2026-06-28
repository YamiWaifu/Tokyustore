<?php
require_once '../config.php';
require_once '../auth.php';
requireRole('seller');

$db       = getDB();
$sellerId = getUser()['id'];

$products = $db->query("SELECT * FROM products WHERE seller_id = $sellerId ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);

$pageTitle = 'Dashboard Seller';
include '../partials/header.php';
?>

<div class="page-header">
  <div class="page-title">Dashboard Seller</div>
  <a href="create-product.php" class="btn btn-primary">+ Tambah Produk</a>
</div>

<div class="grid grid-3" style="margin-bottom:24px;">
  <div class="stat-card">
    <div class="stat-value"><?= count($products) ?></div>
    <div class="stat-label">Total Produk</div>
  </div>
  <div class="stat-card">
    <div class="stat-value"><?= array_sum(array_column($products,'stock')) ?></div>
    <div class="stat-label">Total Stok</div>
  </div>
  <div class="stat-card accent">
    <div class="stat-value"><?= count(array_filter($products, fn($p) => $p['stock'] < 1)) ?></div>
    <div class="stat-label">Stok Habis</div>
  </div>
</div>

<div class="card">
  <div class="card-header">Produk Saya</div>
  <?php if (empty($products)): ?>
  <div style="text-align:center;padding:40px;color:#999;">
    <div style="font-family:'Syne',sans-serif;font-weight:700;margin-bottom:8px;">Belum ada produk</div>
    <a href="create-product.php" class="btn btn-primary btn-sm">Tambah Produk Pertama</a>
  </div>
  <?php else: ?>
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr>
      </thead>
      <tbody>
        <?php foreach ($products as $p): ?>
        <tr>
          <td style="font-weight:500;"><?= htmlspecialchars($p['name']) ?></td>
          <td><span class="badge badge-customer"><?= strtoupper(str_replace('_',' ',$p['category'])) ?></span></td>
          <td>Rp <?= number_format($p['price'],0,',','.') ?></td>
          <td><?= $p['stock'] < 1 ? '<span style="color:#ff3b30;font-weight:600;">0</span>' : $p['stock'] ?></td>
          <td style="display:flex;gap:6px;">
            <a href="edit-product.php?id=<?= $p['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
            <a href="../actions/do-delete-product.php?id=<?= $p['id'] ?>"
               class="btn btn-danger btn-sm"
               onclick="return confirm('Hapus produk ini?')">Hapus</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div>

<?php include '../partials/footer.php'; ?>
