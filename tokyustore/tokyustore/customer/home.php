<?php
require_once '../config.php';
require_once '../auth.php';
requireRole('customer');

$db         = getDB();
$customerId = getUser()['id'];
$base       = '/tokyustore';

$recentOrders = $db->query("
    SELECT o.id, o.total_price, o.status, o.created_at,
           COUNT(oi.id) AS item_count
    FROM orders o
    LEFT JOIN order_items oi ON oi.order_id = o.id
    WHERE o.customer_id = $customerId
    GROUP BY o.id
    ORDER BY o.created_at DESC
    LIMIT 5
")->fetch_all(MYSQLI_ASSOC);

$pageTitle = 'Beranda';
include '../partials/header.php';
?>

<div class="page-header">
  <div>
    <div class="page-title">Halo, <?= htmlspecialchars(getUser()['name']) ?></div>
    <div style="font-size:0.85rem;color:#999;margin-top:2px;">Selamat datang kembali di Tokyustore</div>
  </div>
</div>

<div class="grid grid-3" style="margin-bottom:24px;">
  <a href="<?= $base ?>/catalog.php" style="text-decoration:none;">
    <div class="card" style="padding:20px;text-align:center;transition:border-color 0.15s;" onmouseover="this.style.borderColor='#0a0a0a'" onmouseout="this.style.borderColor='#d8d8d8'">
      <div style="font-family:'Syne',sans-serif;font-weight:700;margin-bottom:4px;">Belanja Sekarang</div>
      <div style="font-size:0.78rem;color:#999;">Lihat katalog produk</div>
    </div>
  </a>
  <a href="orders.php" style="text-decoration:none;">
    <div class="card" style="padding:20px;text-align:center;transition:border-color 0.15s;" onmouseover="this.style.borderColor='#0a0a0a'" onmouseout="this.style.borderColor='#d8d8d8'">
      <div style="font-family:'Syne',sans-serif;font-weight:700;margin-bottom:4px;">Pesanan Saya</div>
      <div style="font-size:0.78rem;color:#999;">Cek status pesanan</div>
    </div>
  </a>
  <a href="<?= $base ?>/profile.php" style="text-decoration:none;">
    <div class="card" style="padding:20px;text-align:center;transition:border-color 0.15s;" onmouseover="this.style.borderColor='#0a0a0a'" onmouseout="this.style.borderColor='#d8d8d8'">
      <div style="font-family:'Syne',sans-serif;font-weight:700;margin-bottom:4px;">Profil Saya</div>
      <div style="font-size:0.78rem;color:#999;">Kelola akun</div>
    </div>
  </a>
</div>

<div class="card">
  <div class="card-header">
    Pesanan Terbaru
    <a href="orders.php" class="btn btn-outline btn-sm">Lihat Semua</a>
  </div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Jumlah Item</th>
          <th>Total</th>
          <th>Status</th>
          <th>Tanggal</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($recentOrders as $o): ?>
        <tr>
          <td><?= $o['id'] ?></td>
          <td><?= $o['item_count'] ?> item</td>
          <td>Rp <?= number_format($o['total_price'],0,',','.') ?></td>
          <td><span class="badge badge-<?= $o['status'] ?>"><?= $o['status'] ?></span></td>
          <td style="font-size:0.8rem;"><?= date('d/m/Y', strtotime($o['created_at'])) ?></td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($recentOrders)): ?>
        <tr>
          <td colspan="5" style="text-align:center;color:#999;padding:24px;">
            Belum ada pesanan. <a href="<?= $base ?>/catalog.php" style="color:#0a0a0a;font-weight:500;">Belanja sekarang</a>
          </td>
        </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include '../partials/footer.php'; ?>
