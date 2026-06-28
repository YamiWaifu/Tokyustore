<?php
require_once 'config.php';
require_once 'auth.php';
requireLogin();

$db     = getDB();
$userId = getUser()['id'];
$stmt   = $db->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param('i', $userId);
$stmt->execute();
$userData = $stmt->get_result()->fetch_assoc();

$pageTitle = 'Profil Saya';
include 'partials/header.php';
?>

<div class="page-header">
  <div class="page-title">Profil Saya</div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;max-width:800px;">
  <div class="card">
    <div class="card-header">Informasi Akun</div>
    <div class="card-body">
      <form action="/tokyustore/actions/do-update-profile.php" method="post" enctype="multipart/form-data">
        <div class="form-group">
          <label class="form-label">Nama Lengkap</label>
          <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($userData['name']) ?>" required>
        </div>
        <div class="form-group">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($userData['email']) ?>" required>
        </div>
        <div class="form-group">
          <label class="form-label">No. Telepon</label>
          <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($userData['phone'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label class="form-label">Alamat</label>
          <textarea name="address" class="form-control" rows="3"><?= htmlspecialchars($userData['address'] ?? '') ?></textarea>
        </div>
        <div class="form-group">
          <label class="form-label">Foto Profil</label>
          <input type="file" name="photo" class="form-control" accept="image/*">
        </div>
        <button type="submit" class="btn btn-primary btn-block">Simpan Perubahan</button>
      </form>
    </div>
  </div>

  <div class="card">
    <div class="card-header">Ganti Password</div>
    <div class="card-body">
      <form action="/tokyustore/actions/do-change-password.php" method="post">
        <div class="form-group">
          <label class="form-label">Password Lama</label>
          <input type="password" name="old_password" class="form-control" required>
        </div>
        <div class="form-group">
          <label class="form-label">Password Baru</label>
          <input type="password" name="new_password" class="form-control" required>
        </div>
        <div class="form-group">
          <label class="form-label">Konfirmasi Password Baru</label>
          <input type="password" name="confirm_password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Ganti Password</button>
      </form>
    </div>
  </div>
</div>

<?php include 'partials/footer.php'; ?>
