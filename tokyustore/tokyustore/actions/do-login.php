<?php
require_once '../config.php';
require_once '../auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: /tokyustore/login.php");
    exit();
}

$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if (!$email || !$password) {
    setFlash('error', 'Email dan password wajib diisi.');
    header("Location: /tokyustore/login.php");
    exit();
}

$db   = getDB();
$stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
$stmt->bind_param('s', $email);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user || !password_verify($password, $user['password'])) {
    setFlash('error', 'Email atau password salah.');
    header("Location: /tokyustore/login.php");
    exit();
}


$_SESSION['user'] = [
    'id'    => $user['id'],
    'name'  => $user['name'],
    'email' => $user['email'],
    'role'  => $user['role'],
    'photo' => $user['photo'],
];


switch ($user['role']) {
    case 'admin':   header("Location: /tokyustore/admin/dashboard.php"); break;
    case 'seller':  header("Location: /tokyustore/seller/dashboard.php"); break;
    default:        header("Location: /tokyustore/customer/home.php");
}
exit();
