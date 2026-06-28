<?php
require_once '../config.php';
require_once '../auth.php';
requireRole('customer');

$db         = getDB();
$customerId = getUser()['id'];
$base       = '/tokyustore';
$productId  = (int)($_GET['product_id'] ?? 0);

$stmt = $db->prepare("SELECT p.*, u.name AS seller_name FROM products p JOIN users u ON u.id=p.seller_id WHERE p.id = ?");
$stmt->bind_param('i', $productId);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product || $product['stock'] < 1) {
    setFlash('error', 'Produk tidak tersedia.');
    header("Location: /tokyustore/catalog.php");
    exit();
}

$stmt2 = $db->prepare("SELECT address FROM users WHERE id = ?");
$stmt2->bind_param('i', $customerId);
$stmt2->execute();
$myAddress = $stmt2->get_result()->fetch_assoc()['address'] ?? '';

$pageTitle = 'Buat Pesanan';
include '../partials/header.php';
?>

<div style="max-width:600px;">
  <div style="display:flex;align-items:center;gap:12px;margin-bottom:24px;">
    <a href="<?= $base ?>/catalog.php" class="btn btn-outline btn-sm">← Kembali</a>
    <div class="page-title" style="margin:0;">Buat Pesanan</div>
  </div>

  <div class="card" style="margin-bottom:16px;">
    <div class="card-body" style="display:flex;gap:16px;align-items:center;">
      <img src="<?= $base ?>/uploads/products/<?= htmlspecialchars($product['image']) ?>"
           width="80" height="80"
           style="object-fit:cover;border-radius:6px;border:1px solid #eee;flex-shrink:0;"
           onerror="this.src='<?= $base ?>/assets/no-image.png'">
      <div>
        <div style="font-weight:600;margin-bottom:4px;"><?= htmlspecialchars($product['name']) ?></div>
        <div style="font-size:0.78rem;color:#999;margin-bottom:4px;"><?= strtoupper(str_replace('_',' ',$product['category'])) ?> &middot; Seller: <?= htmlspecialchars($product['seller_name']) ?></div>
        <div style="font-family:'Syne',sans-serif;font-weight:700;">Rp <?= number_format($product['price'],0,',','.') ?></div>
        <div style="font-size:0.75rem;color:#999;">Stok: <?= $product['stock'] ?></div>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-body">
      <form action="../actions/do-create-order.php" method="post">
        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
        <div class="form-group">
          <label class="form-label">Jumlah</label>
          <input type="number" name="qty" class="form-control" min="1" max="<?= $product['stock'] ?>" value="1" required oninput="updateTotal(this.value)">
        </div>
        <div class="form-group">
          <label class="form-label">Alamat Pengiriman</label>
          <textarea name="address" class="form-control" rows="3" required placeholder="Alamat lengkap pengiriman"><?= htmlspecialchars($myAddress) ?></textarea>
        </div>
        <div style="background:#f7f7f7;border-radius:6px;padding:14px;margin-bottom:16px;">
          <div style="display:flex;justify-content:space-between;font-size:0.85rem;color:#666;margin-bottom:6px;">
            <span>Harga satuan</span>
            <span>Rp <?= number_format($product['price'],0,',','.') ?></span>
          </div>
          <div style="display:flex;justify-content:space-between;font-family:'Syne',sans-serif;font-weight:700;">
            <span>Total</span>
            <span id="totalPrice">Rp <?= number_format($product['price'],0,',','.') ?></span>
          </div>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Pesan Sekarang</button>
      </form>
    </div>
  </div>
</div>

<script>
const price = <?= $product['price'] ?>;
function updateTotal(qty) {
  const total = price * (parseInt(qty) || 1);
  document.getElementById('totalPrice').textContent = 'Rp ' + total.toLocaleString('id-ID');
}
</script>

<?php include '../partials/footer.php'; ?>
