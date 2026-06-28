<?php
require_once '../config.php';
require_once '../auth.php';
requireRole('admin');

$db = getDB();
$orders = $db->query("
    SELECT o.*, u.name AS customer_name
    FROM orders o
    JOIN users u ON u.id = o.customer_id
    ORDER BY o.created_at DESC
")->fetch_all(MYSQLI_ASSOC);

$pageTitle = 'Manajemen Pesanan';
include '../partials/header.php';
?>

<div class="page-header">
  <div class="page-title">Manajemen Pesanan</div>
</div>

<div class="card">
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>#</th><th>Customer</th><th>Total</th><th>Status</th><th>Tanggal</th><th>Aksi</th></tr>
      </thead>
      <tbody>
        <?php foreach ($orders as $o): ?>
        <tr>
          <td><?= $o['id'] ?></td>
          <td><?= htmlspecialchars($o['customer_name']) ?></td>
          <td>Rp <?= number_format($o['total_price'],0,',','.') ?></td>
          <td><span class="badge badge-<?= $o['status'] ?>"><?= $o['status'] ?></span></td>
          <td style="font-size:0.8rem;"><?= date('d/m/Y', strtotime($o['created_at'])) ?></td>
          <td>
            <form method="post" action="../actions/do-update-order-status.php" style="display:flex;gap:6px;align-items:center;">
              <input type="hidden" name="id" value="<?= $o['id'] ?>">
              <select name="status" class="form-select" style="width:auto;padding:5px 8px;font-size:0.8rem;">
                <?php foreach (['pending','paid','shipped','delivered','cancelled'] as $s): ?>
                <option value="<?= $s ?>" <?= $o['status']===$s?'selected':'' ?>><?= $s ?></option>
                <?php endforeach; ?>
              </select>
              <button type="submit" class="btn btn-primary btn-sm">Update</button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($orders)): ?>
        <tr><td colspan="6" style="text-align:center;color:#999;padding:24px;font-size:0.85rem;">Belum ada pesanan</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include '../partials/footer.php'; ?>
