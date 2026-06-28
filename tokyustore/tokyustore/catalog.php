<?php
require_once 'config.php';
require_once 'auth.php';

$db   = getDB();
$base = '/tokyustore';

$cat    = $_GET['cat'] ?? '';
$search = trim($_GET['q'] ?? '');

$where  = "WHERE 1=1";
$params = [];
$types  = '';

if ($cat) {
    $where   .= " AND p.category = ?";
    $params[] = $cat;
    $types   .= 's';
}
if ($search) {
    $where   .= " AND p.name LIKE ?";
    $params[] = "%$search%";
    $types   .= 's';
}

$sql  = "SELECT p.*, u.name AS seller_name FROM products p JOIN users u ON u.id = p.seller_id $where ORDER BY p.created_at DESC";
$stmt = $db->prepare($sql);
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$products = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$pageTitle = 'Katalog Produk';
include 'partials/header.php';
?>

<div class="page-header" style="flex-wrap:wrap;gap:12px;">
  <div class="page-title">Katalog Produk</div>
</div>

<form method="get" style="display:flex;gap:10px;margin-bottom:24px;flex-wrap:wrap;">
  <input type="text" name="q" class="form-control" placeholder="Cari produk..." value="<?= htmlspecialchars($search) ?>" style="max-width:260px;">
  <select name="cat" class="form-select" style="max-width:200px;">
    <option value="">Semua Kategori</option>
    <option value="dx"         <?= $cat==='dx'         ?'selected':'' ?>>DX Belt / Henshin</option>
    <option value="shf"        <?= $cat==='shf'        ?'selected':'' ?>>S.H.Figuarts</option>
    <option value="soft_vinyl" <?= $cat==='soft_vinyl' ?'selected':'' ?>>Soft Vinyl</option>
    <option value="other"      <?= $cat==='other'      ?'selected':'' ?>>Lainnya</option>
  </select>
  <button type="submit" class="btn btn-primary">Filter</button>
  <?php if ($cat || $search): ?>
  <a href="<?= $base ?>/catalog.php" class="btn btn-outline">Reset</a>
  <?php endif; ?>
</form>

<?php if (empty($products)): ?>
<div class="alert alert-info">Tidak ada produk ditemukan.</div>
<?php else: ?>
<div class="grid grid-auto">
  <?php foreach ($products as $p): ?>
  <div class="product-card">
    <img src="<?= $base ?>/uploads/products/<?= htmlspecialchars($p['image']) ?>"
         onerror="this.src='<?= $base ?>/assets/no-image.png'">
    <div class="product-card-body">
      <div class="product-name"><?= htmlspecialchars($p['name']) ?></div>
      <div class="product-cat"><?= strtoupper(str_replace('_',' ',$p['category'])) ?></div>
      <div class="product-price">Rp <?= number_format($p['price'], 0, ',', '.') ?></div>
      <div class="product-stock">Stok: <?= $p['stock'] ?></div>
      <?php if (isLoggedIn() && hasRole('customer')): ?>
      <a href="<?= $base ?>/customer/order-form.php?product_id=<?= $p['id'] ?>" class="btn btn-primary btn-block btn-sm">Beli</a>
      <?php elseif (!isLoggedIn()): ?>
      <a href="<?= $base ?>/login.php" class="btn btn-outline btn-block btn-sm">Login untuk Beli</a>
      <?php else: ?>
      <button class="btn btn-outline btn-block btn-sm" disabled>Beli</button>
      <?php endif; ?>
    </div>
  </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<?php include 'partials/footer.php'; ?>
