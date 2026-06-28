<?php
require_once '../config.php';
require_once '../auth.php';
requireRole('admin');

$db   = getDB();
$id   = (int)($_GET['id'] ?? 0);
$stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$userData = $stmt->get_result()->fetch_assoc();

if (!$userData) {
    setFlash('error', 'Pengguna tidak ditemukan.');
    header("Location: users.php");
    exit();
}

$pageTitle = 'Edit Pengguna';
include '../partials/header.php';
?>

<div style="max-width:540px;">
  <div style="display:flex;align-items:center;gap:12px;margin-bottom:24px;">
    <a href="users.php" class="btn btn-outline btn-sm">← Kembali</a>
    <div class="page-title" style="margin:0;">Edit Pengguna</div>
  </div>
  <div class="card">
    <div class="card-body">
      <form action="../actions/do-update-user.php" method="post">
        <input type="hidden" name="id" value="<?= $userData['id'] ?>">
        <div class="form-group">
          <label class="form-label">Nama Lengkap</label>
          <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($userData['name']) ?>" required>
        </div>
        <div class="form-group">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($userData['email']) ?>" required>
        </div>
        <div class="form-group">
          <label class="form-label">Role</label>
          <select name="role" class="form-select" required>
            <option value="customer" <?= $userData['role']==='customer'?'selected':'' ?>>Customer</option>
            <option value="seller"   <?= $userData['role']==='seller'  ?'selected':'' ?>>Seller</option>
            <option value="admin"    <?= $userData['role']==='admin'   ?'selected':'' ?>>Admin</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Password Baru <span style="color:#999;font-weight:400;">(kosongkan jika tidak diubah)</span></label>
          <input type="password" name="password" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary btn-block">Simpan Perubahan</button>
      </form>
    </div>
  </div>
</div>

<?php include '../partials/footer.php'; ?>
