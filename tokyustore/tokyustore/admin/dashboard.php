<?php
require_once '../config.php';
require_once '../auth.php';
requireRole('admin');

$db = getDB();

$totalUsers    = $db->query("SELECT COUNT(*) AS c FROM users")->fetch_assoc()['c'];
$totalProducts = $db->query("SELECT COUNT(*) AS c FROM products")->fetch_assoc()['c'];
$totalOrders   = $db->query("SELECT COUNT(*) AS c FROM orders")->fetch_assoc()['c'];
$pendingOrders = $db->query("SELECT COUNT(*) AS c FROM orders WHERE status='pending'")->fetch_assoc()['c'];

$pageTitle = 'Admin Dashboard';
include '../partials/header.php';
?>

<div class="page-header">
  <div class="page-title">Dashboard</div>
</div>

<div class="grid grid-4" style="margin-bottom:24px;">
  <div class="stat-card">
    <div class="stat-value"><?= $totalUsers ?></div>
    <div class="stat-label">Total Pengguna</div>
  </div>
  <div class="stat-card">
    <div class="stat-value"><?= $totalProducts ?></div>
    <div class="stat-label">Total Produk</div>
  </div>
  <div class="stat-card">
    <div class="stat-value"><?= $totalOrders ?></div>
    <div class="stat-label">Total Pesanan</div>
  </div>
  <div class="stat-card accent">
    <div class="stat-value"><?= $pendingOrders ?></div>
    <div class="stat-label">Pesanan Pending</div>
  </div>
</div>

<div class="grid grid-2">
  <div class="card">
    <div class="card-header">
      Pengguna Terbaru
      <a href="users.php" class="btn btn-primary btn-sm">Lihat Semua</a>
    </div>
    <div class="table-wrap">
      <?php
      $users = $db->query("SELECT id, name, email, role, created_at FROM users ORDER BY created_at DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);
      ?>
      <table>
        <thead>
          <tr><th>Nama</th><th>Email</th><th>Role</th></tr>
        </thead>
        <tbody>
          <?php foreach ($users as $u): ?>
          <tr>
            <td><?= htmlspecialchars($u['name']) ?></td>
            <td style="font-size:0.8rem;color:#999;"><?= htmlspecialchars($u['email']) ?></td>
            <td><span class="badge badge-<?= $u['role'] ?>"><?= $u['role'] ?></span></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      Pesanan Terbaru
      <a href="orders.php" class="btn btn-primary btn-sm">Lihat Semua</a>
    </div>
    <div class="table-wrap">
      <?php
      $orders = $db->query("SELECT o.id, u.name AS customer, o.total_price, o.status FROM orders o JOIN users u ON u.id=o.customer_id ORDER BY o.created_at DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);
      ?>
      <table>
        <thead>
          <tr><th>#</th><th>Customer</th><th>Total</th><th>Status</th></tr>
        </thead>
        <tbody>
          <?php foreach ($orders as $o): ?>
          <tr>
            <td><?= $o['id'] ?></td>
            <td><?= htmlspecialchars($o['customer']) ?></td>
            <td>Rp <?= number_format($o['total_price'],0,',','.') ?></td>
            <td><span class="badge badge-<?= $o['status'] ?>"><?= $o['status'] ?></span></td>
          </tr>
          <?php endforeach; ?>
          <?php if (empty($orders)): ?>
          <tr><td colspan="4" style="text-align:center;color:#999;padding:16px;font-size:0.85rem;">Belum ada pesanan</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include '../partials/footer.php'; ?>
