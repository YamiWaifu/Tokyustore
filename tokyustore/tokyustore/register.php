<?php
require_once 'auth.php';
if (isLoggedIn()) { header("Location: /tokyustore/"); exit(); }
$flash = getFlash();
$base  = '/tokyustore';
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Daftar — Tokyustore</title>
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
  <style>
    :root { --black:#0a0a0a; --white:#fafafa; --accent:#e8ff00; --gray-200:#d8d8d8; --gray-400:#999; --radius:6px; }
    *, *::before, *::after { box-sizing:border-box; margin:0; padding:0; }
    body { font-family:'DM Sans',sans-serif; background:var(--white); color:var(--black); min-height:100vh; display:flex; }
    .panel-left { width:46%; background:var(--black); display:flex; flex-direction:column; justify-content:space-between; padding:48px; }
    .brand-name { font-family:'Syne',sans-serif; font-weight:800; font-size:2rem; color:var(--accent); letter-spacing:-1px; }
    .brand-tagline { font-size:0.8rem; color:rgba(255,255,255,0.4); margin-top:4px; letter-spacing:0.5px; }
    .panel-quote { color:rgba(255,255,255,0.7); font-size:1.1rem; line-height:1.6; font-weight:300; }
    .panel-footer { font-size:0.72rem; color:rgba(255,255,255,0.25); }
    .panel-right { flex:1; display:flex; align-items:center; justify-content:center; padding:48px; }
    .auth-box { width:100%; max-width:400px; }
    .auth-title { font-family:'Syne',sans-serif; font-size:1.6rem; font-weight:800; margin-bottom:4px; }
    .auth-sub { font-size:0.875rem; color:var(--gray-400); margin-bottom:24px; }
    .form-group { margin-bottom:13px; }
    .form-label { display:block; font-size:0.8rem; font-weight:500; margin-bottom:5px; color:#444; }
    .form-control, .form-select { width:100%; padding:10px 12px; border:1px solid var(--gray-200); border-radius:var(--radius); font-size:0.9rem; font-family:'DM Sans',sans-serif; outline:none; transition:border-color 0.15s; background:var(--white); }
    .form-control:focus, .form-select:focus { border-color:var(--black); }
    .btn-submit { width:100%; padding:11px; background:var(--black); color:var(--white); border:none; border-radius:var(--radius); font-family:'Syne',sans-serif; font-size:0.95rem; font-weight:700; cursor:pointer; margin-top:6px; transition:opacity 0.15s; }
    .btn-submit:hover { opacity:0.82; }
    .auth-links { margin-top:16px; text-align:center; font-size:0.82rem; color:var(--gray-400); }
    .auth-links a { color:var(--black); font-weight:500; }
    .alert { padding:10px 14px; border-radius:var(--radius); font-size:0.85rem; margin-bottom:16px; border-left:3px solid; }
    .alert-error   { background:#fff0f0; color:#b30000; border-color:#ff3b30; }
    .alert-success { background:#eafff0; color:#006621; border-color:#34c759; }
    @media (max-width:680px) { .panel-left { display:none; } .panel-right { padding:32px 24px; } }
  </style>
</head>
<body>
  <div class="panel-left">
    <div>
      <div class="brand-name">Tokyustore</div>
      <div class="brand-tagline">DX &amp; SHF Kamen Rider</div>
    </div>
    <div class="panel-quote">Bergabung sebagai seller dan mulai jual koleksimu, atau daftar sebagai customer dan temukan produk terbaik.</div>
    <div class="panel-footer">made by @tokyubox</div>
  </div>
  <div class="panel-right">
    <div class="auth-box">
      <div class="auth-title">Buat Akun</div>
      <div class="auth-sub">Daftar gratis di Tokyustore</div>
      <?php if (!empty($flash)): ?>
      <div class="alert alert-<?= $flash['type'] === 'error' ? 'error' : 'success' ?>">
        <?= htmlspecialchars($flash['msg']) ?>
      </div>
      <?php endif; ?>
      <form action="<?= $base ?>/actions/do-register.php" method="post">
        <div class="form-group">
          <label class="form-label">Nama Lengkap</label>
          <input type="text" name="name" class="form-control" placeholder="Nama kamu" required>
        </div>
        <div class="form-group">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" placeholder="email@contoh.com" required>
        </div>
        <div class="form-group">
          <label class="form-label">Daftar Sebagai</label>
          <select name="role" class="form-select">
            <option value="customer">Customer</option>
            <option value="seller">Seller</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" placeholder="Min. 6 karakter" required>
        </div>
        <div class="form-group">
          <label class="form-label">Konfirmasi Password</label>
          <input type="password" name="confirm_password" class="form-control" placeholder="Ulangi password" required>
        </div>
        <button type="submit" class="btn-submit">Daftar Sekarang</button>
      </form>
      <div class="auth-links">
        Sudah punya akun? <a href="<?= $base ?>/login.php">Masuk</a>
      </div>
    </div>
  </div>
</body>
</html>
