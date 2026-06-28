<?php
require_once '../config.php';
require_once '../auth.php';
requireRole('seller');

$pageTitle = 'Tambah Produk';
include '../partials/header.php';
?>

<div style="max-width:600px;">
  <div style="display:flex;align-items:center;gap:12px;margin-bottom:24px;">
    <a href="dashboard.php" class="btn btn-outline btn-sm">← Kembali</a>
    <div class="page-title" style="margin:0;">Tambah Produk</div>
  </div>
  <div class="card">
    <div class="card-body">
      <form action="../actions/do-create-product.php" method="post" enctype="multipart/form-data">
        <div class="form-group">
          <label class="form-label">Nama Produk</label>
          <input type="text" name="name" class="form-control" required>
        </div>
        <div class="form-group">
          <label class="form-label">Kategori</label>
          <select name="category" class="form-select">
            <option value="dx">DX Belt / Henshin</option>
            <option value="shf">S.H.Figuarts</option>
            <option value="soft_vinyl">Soft Vinyl</option>
            <option value="other">Lainnya</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Deskripsi</label>
          <textarea name="description" class="form-control" rows="3" placeholder="Deskripsi produk..."></textarea>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
          <div class="form-group">
            <label class="form-label">Harga (Rp)</label>
            <input type="number" name="price" class="form-control" min="0" step="1000" required>
          </div>
          <div class="form-group">
            <label class="form-label">Stok</label>
            <input type="number" name="stock" class="form-control" min="0" required>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Gambar Produk <span style="color:#999;font-weight:400;">(maks 2MB)</span></label>
          <input type="file" name="image" class="form-control" accept="image/*">
        </div>
        <button type="submit" class="btn btn-primary btn-block">Tambah Produk</button>
      </form>
    </div>
  </div>
</div>

<?php include '../partials/footer.php'; ?>
