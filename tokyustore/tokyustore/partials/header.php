<?php
$base = '/tokyustore';
$user = getUser();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($pageTitle ?? 'Tokyustore') ?> — Tokyustore</title>
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
  <style>
    :root {
      --black: #0a0a0a;
      --white: #fafafa;
      --accent: #e8ff00;
      --gray-100: #f0f0f0;
      --gray-200: #d8d8d8;
      --gray-400: #999;
      --gray-700: #333;
      --danger: #ff3b30;
      --success: #34c759;
      --warning: #ff9f0a;
      --info: #0a84ff;
      --radius: 6px;
      --sidebar-w: 240px;
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: 'DM Sans', sans-serif;
      background: var(--white);
      color: var(--black);
      min-height: 100vh;
    }

    h1, h2, h3, h4, h5 {
      font-family: 'Syne', sans-serif;
      font-weight: 700;
    }

    a { color: inherit; text-decoration: none; }

    .layout {
      display: flex;
      min-height: 100vh;
    }

    /* Sidebar */
    .sidebar {
      width: var(--sidebar-w);
      background: var(--black);
      color: var(--white);
      display: flex;
      flex-direction: column;
      flex-shrink: 0;
      position: fixed;
      top: 0; left: 0;
      height: 100vh;
      overflow-y: auto;
      z-index: 100;
    }

    .sidebar-brand {
      padding: 28px 24px 20px;
      border-bottom: 1px solid rgba(255,255,255,0.08);
    }

    .sidebar-brand .brand-name {
      font-family: 'Syne', sans-serif;
      font-size: 1.35rem;
      font-weight: 800;
      letter-spacing: -0.5px;
      color: var(--accent);
    }

    .sidebar-brand .brand-sub {
      font-size: 0.7rem;
      color: var(--gray-400);
      margin-top: 2px;
      letter-spacing: 0.5px;
    }

    .sidebar-nav {
      padding: 16px 0;
      flex: 1;
    }

    .nav-section {
      padding: 6px 16px 4px;
      font-size: 0.65rem;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      color: var(--gray-400);
      margin-top: 8px;
    }

    .nav-link {
      display: flex;
      align-items: center;
      padding: 10px 24px;
      font-size: 0.875rem;
      font-weight: 500;
      color: rgba(255,255,255,0.7);
      transition: background 0.15s, color 0.15s;
      gap: 10px;
    }

    .nav-link:hover,
    .nav-link.active {
      background: rgba(255,255,255,0.06);
      color: var(--white);
    }

    .nav-link.active {
      border-left: 3px solid var(--accent);
      padding-left: 21px;
    }

    .nav-link svg {
      width: 16px;
      height: 16px;
      opacity: 0.7;
      flex-shrink: 0;
    }

    .nav-link:hover svg,
    .nav-link.active svg {
      opacity: 1;
    }

    .sidebar-footer {
      padding: 16px 24px;
      border-top: 1px solid rgba(255,255,255,0.08);
      font-size: 0.75rem;
      color: var(--gray-400);
    }

    .sidebar-user {
      font-weight: 500;
      color: rgba(255,255,255,0.8);
      font-size: 0.8rem;
      margin-bottom: 4px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .sidebar-role {
      font-size: 0.68rem;
      text-transform: uppercase;
      letter-spacing: 1px;
      color: var(--gray-400);
      margin-bottom: 10px;
    }

    .btn-logout {
      display: block;
      width: 100%;
      padding: 7px 12px;
      background: rgba(255,255,255,0.06);
      border: 1px solid rgba(255,255,255,0.1);
      color: rgba(255,255,255,0.7);
      border-radius: var(--radius);
      font-size: 0.78rem;
      font-family: 'DM Sans', sans-serif;
      cursor: pointer;
      text-align: center;
      transition: background 0.15s;
    }

    .btn-logout:hover {
      background: rgba(255,255,255,0.12);
      color: var(--white);
    }

    /* Top bar for non-logged-in catalog */
    .topbar {
      position: fixed;
      top: 0; left: 0; right: 0;
      height: 60px;
      background: var(--black);
      color: var(--white);
      display: flex;
      align-items: center;
      padding: 0 24px;
      z-index: 100;
      gap: 24px;
    }

    .topbar .brand-name {
      font-family: 'Syne', sans-serif;
      font-weight: 800;
      font-size: 1.2rem;
      color: var(--accent);
      letter-spacing: -0.5px;
    }

    .topbar-actions {
      margin-left: auto;
      display: flex;
      gap: 8px;
    }

    /* Main content */
    .main-content {
      margin-left: var(--sidebar-w);
      flex: 1;
      padding: 32px;
      max-width: 100%;
    }

    .main-content.no-sidebar {
      margin-left: 0;
      padding-top: 80px;
    }

    /* Cards */
    .card {
      background: var(--white);
      border: 1px solid var(--gray-200);
      border-radius: var(--radius);
      overflow: hidden;
    }

    .card-header {
      padding: 14px 20px;
      border-bottom: 1px solid var(--gray-200);
      font-weight: 600;
      font-size: 0.9rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
      font-family: 'Syne', sans-serif;
    }

    .card-body { padding: 20px; }

    /* Stat cards */
    .stat-card {
      background: var(--white);
      border: 1px solid var(--gray-200);
      border-radius: var(--radius);
      padding: 20px;
      text-align: center;
    }

    .stat-card.accent {
      border-color: var(--accent);
      background: #f8ffd0;
    }

    .stat-value {
      font-family: 'Syne', sans-serif;
      font-size: 2rem;
      font-weight: 800;
      line-height: 1;
    }

    .stat-label {
      font-size: 0.75rem;
      color: var(--gray-400);
      margin-top: 4px;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    /* Buttons */
    .btn {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 8px 16px;
      border-radius: var(--radius);
      font-size: 0.85rem;
      font-weight: 500;
      cursor: pointer;
      border: none;
      font-family: 'DM Sans', sans-serif;
      transition: opacity 0.15s, background 0.15s;
      text-decoration: none;
    }

    .btn:hover { opacity: 0.85; }
    .btn:disabled { opacity: 0.45; cursor: not-allowed; }

    .btn-primary { background: var(--black); color: var(--white); }
    .btn-accent { background: var(--accent); color: var(--black); font-weight: 600; }
    .btn-outline { background: transparent; border: 1px solid var(--gray-200); color: var(--black); }
    .btn-danger { background: var(--danger); color: var(--white); }
    .btn-warning { background: var(--warning); color: var(--white); }
    .btn-sm { padding: 5px 12px; font-size: 0.78rem; }
    .btn-block { width: 100%; justify-content: center; }

    /* Forms */
    .form-group { margin-bottom: 16px; }
    .form-label {
      display: block;
      font-size: 0.82rem;
      font-weight: 500;
      margin-bottom: 5px;
      color: var(--gray-700);
    }

    .form-control,
    .form-select {
      width: 100%;
      padding: 9px 12px;
      border: 1px solid var(--gray-200);
      border-radius: var(--radius);
      font-size: 0.875rem;
      font-family: 'DM Sans', sans-serif;
      background: var(--white);
      color: var(--black);
      transition: border-color 0.15s;
      outline: none;
    }

    .form-control:focus,
    .form-select:focus {
      border-color: var(--black);
    }

    textarea.form-control { resize: vertical; min-height: 80px; }

    /* Tables */
    .table-wrap { overflow-x: auto; }

    table {
      width: 100%;
      border-collapse: collapse;
      font-size: 0.875rem;
    }

    thead th {
      padding: 10px 14px;
      background: var(--black);
      color: var(--white);
      font-weight: 600;
      font-family: 'Syne', sans-serif;
      font-size: 0.78rem;
      letter-spacing: 0.3px;
      white-space: nowrap;
      text-align: left;
    }

    tbody td {
      padding: 10px 14px;
      border-bottom: 1px solid var(--gray-100);
      vertical-align: middle;
    }

    tbody tr:hover { background: #f7f7f7; }
    tbody tr:last-child td { border-bottom: none; }

    /* Badges */
    .badge {
      display: inline-block;
      padding: 3px 8px;
      border-radius: 3px;
      font-size: 0.7rem;
      font-weight: 600;
      letter-spacing: 0.3px;
      text-transform: uppercase;
    }

    .badge-pending  { background: #fff4e0; color: #b35c00; }
    .badge-paid     { background: #e0f0ff; color: #005fa3; }
    .badge-shipped  { background: #e8e0ff; color: #4b1fab; }
    .badge-delivered { background: #e0ffe8; color: #006621; }
    .badge-cancelled { background: #ffe0e0; color: #b30000; }
    .badge-admin    { background: var(--black); color: var(--accent); }
    .badge-seller   { background: #f5f5f5; color: var(--black); border: 1px solid var(--gray-200); }
    .badge-customer { background: var(--gray-100); color: var(--gray-700); }

    /* Alerts */
    .alert {
      padding: 12px 16px;
      border-radius: var(--radius);
      font-size: 0.875rem;
      margin-bottom: 16px;
      border-left: 3px solid;
    }

    .alert-success { background: #eafff0; color: #006621; border-color: var(--success); }
    .alert-error   { background: #fff0f0; color: #b30000; border-color: var(--danger); }
    .alert-info    { background: #e8f4ff; color: #004b80; border-color: var(--info); }

    /* Grid */
    .grid { display: grid; gap: 16px; }
    .grid-2 { grid-template-columns: repeat(2, 1fr); }
    .grid-3 { grid-template-columns: repeat(3, 1fr); }
    .grid-4 { grid-template-columns: repeat(4, 1fr); }
    .grid-auto { grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); }

    /* Product cards */
    .product-card {
      background: var(--white);
      border: 1px solid var(--gray-200);
      border-radius: var(--radius);
      overflow: hidden;
      display: flex;
      flex-direction: column;
      transition: border-color 0.15s, box-shadow 0.15s;
    }

    .product-card:hover {
      border-color: var(--black);
      box-shadow: 0 4px 16px rgba(0,0,0,0.08);
    }

    .product-card img {
      width: 100%;
      height: 160px;
      object-fit: cover;
      display: block;
      background: var(--gray-100);
    }

    .product-card-body {
      padding: 12px;
      flex: 1;
      display: flex;
      flex-direction: column;
    }

    .product-name {
      font-weight: 600;
      font-size: 0.85rem;
      line-height: 1.3;
      margin-bottom: 4px;
    }

    .product-cat {
      font-size: 0.7rem;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      color: var(--gray-400);
      margin-bottom: 6px;
    }

    .product-price {
      font-family: 'Syne', sans-serif;
      font-weight: 700;
      font-size: 1rem;
      margin-top: auto;
      margin-bottom: 4px;
    }

    .product-stock {
      font-size: 0.72rem;
      color: var(--gray-400);
      margin-bottom: 10px;
    }

    /* Page header */
    .page-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 24px;
    }

    .page-title {
      font-family: 'Syne', sans-serif;
      font-size: 1.4rem;
      font-weight: 800;
    }

    /* Responsive */
    @media (max-width: 768px) {
      .sidebar { display: none; }
      .main-content { margin-left: 0; padding: 16px; }
      .grid-4 { grid-template-columns: repeat(2, 1fr); }
      .grid-3 { grid-template-columns: repeat(2, 1fr); }
    }

    @media (max-width: 480px) {
      .grid-2, .grid-3, .grid-4 { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>

<?php if (isLoggedIn()): ?>
<div class="layout">
  <aside class="sidebar">
    <div class="sidebar-brand">
      <div class="brand-name">Tokyustore</div>
      <div class="brand-sub">DX &amp; SHF Kamen Rider</div>
    </div>

    <nav class="sidebar-nav">
      <?php $role = $user['role']; ?>

      <?php if ($role === 'admin'): ?>
        <div class="nav-section">Admin</div>
        <a href="<?= $base ?>/admin/dashboard.php" class="nav-link <?= str_contains($_SERVER['REQUEST_URI'], 'dashboard') ? 'active' : '' ?>">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
          Dashboard
        </a>
        <a href="<?= $base ?>/admin/users.php" class="nav-link <?= str_contains($_SERVER['REQUEST_URI'], 'users') ? 'active' : '' ?>">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
          Pengguna
        </a>
        <a href="<?= $base ?>/admin/orders.php" class="nav-link <?= str_contains($_SERVER['REQUEST_URI'], 'orders') ? 'active' : '' ?>">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
          Pesanan
        </a>
        <a href="<?= $base ?>/catalog.php" class="nav-link">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg>
          Lihat Katalog
        </a>

      <?php elseif ($role === 'seller'): ?>
        <div class="nav-section">Seller</div>
        <a href="<?= $base ?>/seller/dashboard.php" class="nav-link <?= str_contains($_SERVER['REQUEST_URI'], 'dashboard') ? 'active' : '' ?>">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
          Dashboard
        </a>
        <a href="<?= $base ?>/seller/create-product.php" class="nav-link <?= str_contains($_SERVER['REQUEST_URI'], 'create-product') ? 'active' : '' ?>">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
          Tambah Produk
        </a>
        <a href="<?= $base ?>/catalog.php" class="nav-link">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg>
          Lihat Katalog
        </a>

      <?php else: ?>
        <div class="nav-section">Menu</div>
        <a href="<?= $base ?>/customer/home.php" class="nav-link <?= str_contains($_SERVER['REQUEST_URI'], 'home') ? 'active' : '' ?>">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
          Beranda
        </a>
        <a href="<?= $base ?>/catalog.php" class="nav-link <?= str_contains($_SERVER['REQUEST_URI'], 'catalog') ? 'active' : '' ?>">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
          Katalog
        </a>
        <a href="<?= $base ?>/customer/orders.php" class="nav-link <?= str_contains($_SERVER['REQUEST_URI'], 'orders') ? 'active' : '' ?>">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
          Pesanan Saya
        </a>
      <?php endif; ?>

      <div class="nav-section" style="margin-top:16px">Akun</div>
      <a href="<?= $base ?>/profile.php" class="nav-link <?= str_contains($_SERVER['REQUEST_URI'], 'profile') ? 'active' : '' ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        Profil Saya
      </a>
    </nav>

    <div class="sidebar-footer">
      <div class="sidebar-user"><?= htmlspecialchars($user['name']) ?></div>
      <div class="sidebar-role"><?= $user['role'] ?></div>
      <a href="<?= $base ?>/actions/do-logout.php" class="btn-logout">Keluar</a>
      <div style="margin-top:10px;font-size:0.65rem;opacity:0.4;">made by @tokyubox</div>
    </div>
  </aside>

  <main class="main-content">
    <?php $flash = getFlash(); if (!empty($flash)): ?>
    <div class="alert alert-<?= $flash['type'] === 'error' ? 'error' : 'success' ?>">
      <?= htmlspecialchars($flash['msg']) ?>
    </div>
    <?php endif; ?>

<?php else: ?>

  <nav class="topbar">
    <div class="brand-name">Tokyustore</div>
    <div style="font-size:0.75rem;color:#666;margin-left:4px;align-self:flex-end;padding-bottom:2px;">DX &amp; SHF Kamen Rider</div>
    <div class="topbar-actions">
      <a href="<?= $base ?>/login.php" class="btn btn-outline btn-sm" style="color:#fff;border-color:rgba(255,255,255,0.2)">Masuk</a>
      <a href="<?= $base ?>/register.php" class="btn btn-accent btn-sm">Daftar</a>
    </div>
  </nav>
  <main class="main-content no-sidebar">
    <?php $flash = getFlash(); if (!empty($flash)): ?>
    <div class="alert alert-<?= $flash['type'] === 'error' ? 'error' : 'success' ?>">
      <?= htmlspecialchars($flash['msg']) ?>
    </div>
    <?php endif; ?>

<?php endif; ?>
