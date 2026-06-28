<?php
require_once '../config.php';
require_once '../auth.php';
requireRole('admin');
$pageTitle = 'Tambah Pengguna';
include '../partials/header.php';
?>

<div style="max-width:540px;">
  <div style="display:flex;align-items:center;gap:12px;margin-bottom:24px;">
    <a href="users.php" class="btn btn-outline btn-sm">← Kembali</a>
    <div class="page-title" style="margin:0;">Tambah Pengguna</div>
  </div>
  <div class="card">
    <div class="card-body">
      <form action="../actions/do-create-user.php" method="post">
        <div class="form-group">
          <label class="form-label">Nama Lengkap</label>
          <input type="text" name="name" class="form-control" required>
        </div>
        <div class="form-group">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" required>
        </div>
        <div class="form-group">
          <label class="form-label">Role</label>
          <select name="role" class="form-select" required>
            <option value="customer">Customer</option>
            <option value="seller">Seller</option>
            <option value="admin">Admin</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" required>
        </div>
        <div class="form-group">
          <label class="form-label">Konfirmasi Password</label>
          <input type="password" name="confirm_password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Tambah Pengguna</button>
      </form>
    </div>
  </div>
</div>

<?php include '../partials/footer.php'; ?>
