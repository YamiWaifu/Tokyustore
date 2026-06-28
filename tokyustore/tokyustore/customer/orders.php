<?php
require_once '../config.php';
require_once '../auth.php';
requireRole('customer');

$db         = getDB();
$customerId = getUser()['id'];

$orders = $db->query("
    SELECT o.*, COUNT(oi.id) AS item_count
    FROM orders o
    LEFT JOIN order_items oi ON oi.order_id = o.id
    WHERE o.customer_id = $customerId
    GROUP BY o.id
    ORDER BY o.created_at DESC
")->fetch_all(MYSQLI_ASSOC);

$pageTitle = 'Pesanan Saya';
include '../partials/header.php';
?>

<div class="page-header">
  <div class="page-title">Pesanan Saya</div>
</div>

<?php if (empty($orders)): ?>
<div style="text-align:center;padding:60px 24px;">
  <div style="font-family:'Syne',sans-serif;font-size:1.1rem;font-weight:700;margin-bottom:8px;">Belum ada pesanan</div>
  <div style="color:#999;font-size:0.875rem;margin-bottom:20px;">Temukan produk tokusatsu favoritmu di katalog.</div>
  <a href="/tokyustore/catalog.php" class="btn btn-primary">Belanja Sekarang</a>
</div>
<?php else: ?>
<div class="card">
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Jumlah Item</th>
          <th>Total</th>
          <th>Alamat</th>
          <th>Status</th>
          <th>Tanggal</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($orders as $o): ?>
        <tr>
          <td><?= $o['id'] ?></td>
          <td><?= $o['item_count'] ?> item</td>
          <td>Rp <?= number_format($o['total_price'],0,',','.') ?></td>
          <td style="font-size:0.8rem;max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?= htmlspecialchars(substr($o['address'],0,50)) ?>...</td>
          <td><span class="badge badge-<?= $o['status'] ?>"><?= $o['status'] ?></span></td>
          <td style="font-size:0.8rem;"><?= date('d/m/Y H:i', strtotime($o['created_at'])) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php endif; ?>

<?php include '../partials/footer.php'; ?>
