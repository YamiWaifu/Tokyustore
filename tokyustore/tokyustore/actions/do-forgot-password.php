<?php
require_once '../config.php';
require_once '../auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: /tokyustore/forgot-password.php");
    exit();
}

$email = trim($_POST['email'] ?? '');

if (!$email) {
    setFlash('error', 'Email wajib diisi.');
    header("Location: /tokyustore/forgot-password.php");
    exit();
}

$db   = getDB();
$stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param('s', $email);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if ($user) {
    $token = bin2hex(random_bytes(32));
    $stmt2 = $db->prepare("UPDATE users SET reset_token = ? WHERE id = ?");
    $stmt2->bind_param('si', $token, $user['id']);
    $stmt2->execute();

   
    $link = "/tokyustore/reset-password.php?token=$token";
    setFlash('success', "Token reset dibuat. Link reset: <a href='$link'>$link</a> (copy dan buka di browser)");
} else {
   
    setFlash('success', 'Jika email terdaftar, link reset akan dikirim.');
}

header("Location: /tokyustore/forgot-password.php");
exit();
