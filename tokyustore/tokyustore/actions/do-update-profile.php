<?php
require_once '../config.php';
require_once '../auth.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: /tokyustore/profile.php");
    exit();
}

$db      = getDB();
$userId  = getUser()['id'];
$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$phone   = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');

if (!$name || !$email) {
    setFlash('error', 'Nama dan email wajib diisi.');
    header("Location: /tokyustore/profile.php");
    exit();
}


$stmt = $db->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
$stmt->bind_param('si', $email, $userId);
$stmt->execute();
if ($stmt->get_result()->num_rows > 0) {
    setFlash('error', 'Email sudah digunakan akun lain.');
    header("Location: /tokyustore/profile.php");
    exit();
}


$photo = null;
if (!empty($_FILES['photo']['name'])) {
    $file    = $_FILES['photo'];
    $ext     = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png','gif','webp'];

    if (!in_array($ext, $allowed)) {
        setFlash('error', 'Format foto tidak didukung.');
        header("Location: /tokyustore/profile.php");
        exit();
    }
    if ($file['size'] > 2 * 1024 * 1024) {
        setFlash('error', 'Ukuran foto maks 2MB.');
        header("Location: /tokyustore/profile.php");
        exit();
    }

    $photo    = uniqid('pfp_') . '.' . $ext;
    $destDir  = __DIR__ . '/../uploads/profiles/';
    if (!is_dir($destDir)) mkdir($destDir, 0755, true);
    move_uploaded_file($file['tmp_name'], $destDir . $photo);
}

if ($photo) {
    $stmt = $db->prepare("UPDATE users SET name=?, email=?, phone=?, address=?, photo=? WHERE id=?");
    $stmt->bind_param('sssssi', $name, $email, $phone, $address, $photo, $userId);
} else {
    $stmt = $db->prepare("UPDATE users SET name=?, email=?, phone=?, address=? WHERE id=?");
    $stmt->bind_param('ssssi', $name, $email, $phone, $address, $userId);
}

if ($stmt->execute()) {
    
    $stmt2 = $db->prepare("SELECT * FROM users WHERE id = ?");
    $stmt2->bind_param('i', $userId);
    $stmt2->execute();
    $u = $stmt2->get_result()->fetch_assoc();
    $_SESSION['user'] = [
        'id'    => $u['id'],
        'name'  => $u['name'],
        'email' => $u['email'],
        'role'  => $u['role'],
        'photo' => $u['photo'],
    ];
    setFlash('success', 'Profil berhasil diperbarui.');
} else {
    setFlash('error', 'Gagal memperbarui profil.');
}

header("Location: /tokyustore/profile.php");
exit();
