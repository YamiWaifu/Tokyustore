<?php
require_once 'auth.php';
if (isLoggedIn()) { header("Location: /tokyustore/"); exit(); }

$token = $_GET['token'] ?? '';
$flash = getFlash();
$base  = '/tokyustore';

if (!$token) {
    header("Location: /tokyustore/forgot-password.php");
    exit();
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reset Password — Tokyustore</title>
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">
  <style>
    :root { --black:#0a0a0a; --white:#fafafa; --accent:#e8ff00; --gray-200:#d8d8d8; --gray-400:#999; --radius:6px; }
    *, *::before, *::after { box-sizing:border-box; margin:0; padding:0; }
    body { font-family:'DM Sans',sans-serif; background:var(--white); color:var(--black); min-height:100vh; display:flex; align-items:center; justify-content:center; padding:24px; }
    .auth-box { width:100%; max-width:380px; }
    .brand { font-family:'Syne',sans-serif; font-weight:800; font-size:1.4rem; margin-bottom:24px; }
    .brand span { color:var(--accent); background:var(--black); padding:0 6px; border-radius:3px; }
    .auth-title { font-family:'Syne',sans-serif; font-size:1.4rem; font-weight:800; margin-bottom:4px; }
    .auth-sub { font-size:0.875rem; color:var(--gray-400); margin-bottom:24px; }
    .form-group { margin-bottom:14px; }
    .form-label { display:block; font-size:0.8rem; font-weight:500; margin-bottom:5px; color:#444; }
    .form-control { width:100%; padding:10px 12px; border:1px solid var(--gray-200); border-radius:var(--radius); font-size:0.9rem; font-family:'DM Sans',sans-serif; outline:none; transition:border-color 0.15s; }
    .form-control:focus { border-color:var(--black); }
    .btn-submit { width:100%; padding:11px; background:var(--black); color:var(--white); border:none; border-radius:var(--radius); font-family:'Syne',sans-serif; font-size:0.95rem; font-weight:700; cursor:pointer; margin-top:6px; transition:opacity 0.15s; }
    .btn-submit:hover { opacity:0.82; }
    .auth-links { margin-top:16px; text-align:center; font-size:0.82rem; color:var(--gray-400); }
    .auth-links a { color:var(--black); font-weight:500; }
    .alert { padding:10px 14px; border-radius:var(--radius); font-size:0.85rem; margin-bottom:16px; border-left:3px solid; }
    .alert-error   { background:#fff0f0; color:#b30000; border-color:#ff3b30; }
    .alert-success { background:#eafff0; color:#006621; border-color:#34c759; }
  </style>
</head>
<body>
  <div class="auth-box">
    <div class="brand"><span>Tokyustore</span></div>
    <div class="auth-title">Reset Password</div>
    <div class="auth-sub">Masukkan password baru kamu.</div>
    <?php if (!empty($flash)): ?>
    <div class="alert alert-<?= $flash['type'] === 'error' ? 'error' : 'success' ?>">
      <?= htmlspecialchars($flash['msg']) ?>
    </div>
    <?php endif; ?>
    <form action="<?= $base ?>/actions/do-reset-password.php" method="post">
      <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
      <div class="form-group">
        <label class="form-label">Password Baru</label>
        <input type="password" name="password" class="form-control" placeholder="Min. 6 karakter" required>
      </div>
      <div class="form-group">
        <label class="form-label">Konfirmasi Password</label>
        <input type="password" name="confirm_password" class="form-control" placeholder="Ulangi password" required>
      </div>
      <button type="submit" class="btn-submit">Reset Password</button>
    </form>
    <div class="auth-links">
      <a href="<?= $base ?>/login.php">Kembali ke Login</a>
    </div>
  </div>
</body>
</html>
