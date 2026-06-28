<?php
require_once '../config.php';
require_once '../auth.php';
requireRole('seller');

$db       = getDB();
$sellerId = getUser()['id'];
$id       = (int)($_GET['id'] ?? 0);

$stmt = $db->prepare("SELECT * FROM products WHERE id = ? AND seller_id = ?");
$stmt->bind_param('ii', $id, $sellerId);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    setFlash('error', 'Produk tidak ditemukan.');
    header("Location: dashboard.php");
    exit();
}

$pageTitle = 'Edit Produk';
include '../partials/header.php';
?>

<div style="max-width:600px;">
  <div style="display:flex;align-items:center;gap:12px;margin-bottom:24px;">
    <a href="dashboard.php" class="btn btn-outline btn-sm">← Kembali</a>
    <div class="page-title" style="margin:0;">Edit Produk</div>
  </div>
  <div class="card">
    <div class="card-body">
      <form action="../actions/do-update-product.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $product['id'] ?>">
        <div class="form-group">
          <label class="form-label">Nama Produk</label>
          <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($product['name']) ?>" required>
        </div>
        <div class="form-group">
          <label class="form-label">Kategori</label>
          <select name="category" class="form-select">
            <?php foreach (['dx'=>'DX Belt / Henshin','shf'=>'S.H.Figuarts','soft_vinyl'=>'Soft Vinyl','other'=>'Lainnya'] as $val=>$label): ?>
            <option value="<?= $val ?>" <?= $product['category']===$val?'selected':'' ?>><?= $label ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Deskripsi</label>
          <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($product['description'] ?? '') ?></textarea>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
          <div class="form-group">
            <label class="form-label">Harga (Rp)</label>
            <input type="number" name="price" class="form-control" value="<?= $product['price'] ?>" min="0" step="1000" required>
          </div>
          <div class="form-group">
            <label class="form-label">Stok</label>
            <input type="number" name="stock" class="form-control" value="<?= $product['stock'] ?>" min="0" required>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Ganti Gambar <span style="color:#999;font-weight:400;">(kosongkan untuk tetap pakai gambar lama)</span></label>
          <input type="file" name="image" class="form-control" accept="image/*">
        </div>
        <button type="submit" class="btn btn-primary btn-block">Simpan Perubahan</button>
      </form>
    </div>
  </div>
</div>

<?php include '../partials/footer.php'; ?>
