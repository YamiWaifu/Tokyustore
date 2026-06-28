<?php
require_once '../config.php';
require_once '../auth.php';
requireRole('admin');

$db    = getDB();
$base  = '/tokyustore';
$users = $db->query("SELECT id, name, email, role, photo, created_at FROM users ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);

$pageTitle = 'Manajemen Pengguna';
include '../partials/header.php';
?>

<div class="page-header">
  <div class="page-title">Manajemen Pengguna</div>
  <a href="create-user.php" class="btn btn-primary">+ Tambah Pengguna</a>
</div>

<div class="card">
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>#</th><th>Foto</th><th>Nama</th><th>Email</th><th>Role</th><th>Aksi</th></tr>
      </thead>
      <tbody>
        <?php foreach ($users as $u): ?>
        <tr>
          <td><?= $u['id'] ?></td>
          <td>
            <img src="<?= $base ?>/uploads/profiles/<?= htmlspecialchars($u['photo'] ?? 'default.png') ?>"
                 width="36" height="36"
                 style="border-radius:50%;object-fit:cover;border:1px solid #eee;"
                 onerror="this.src='<?= $base ?>/assets/no-image.png'">
          </td>
          <td style="font-weight:500;"><?= htmlspecialchars($u['name']) ?></td>
          <td style="font-size:0.82rem;color:#666;"><?= htmlspecialchars($u['email']) ?></td>
          <td><span class="badge badge-<?= $u['role'] ?>"><?= $u['role'] ?></span></td>
          <td style="display:flex;gap:6px;">
            <a href="edit-user.php?id=<?= $u['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
            <?php if ($u['id'] !== getUser()['id']): ?>
            <a href="../actions/do-delete-user.php?id=<?= $u['id'] ?>"
               class="btn btn-danger btn-sm"
               onclick="return confirm('Hapus pengguna ini?')">Hapus</a>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include '../partials/footer.php'; ?>
