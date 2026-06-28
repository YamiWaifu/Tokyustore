<?php
require_once 'auth.php';

if (isLoggedIn()) {
    $role = getUser()['role'];
    if ($role === 'admin')    header("Location: /tokyustore/admin/dashboard.php");
    elseif ($role === 'seller') header("Location: /tokyustore/seller/dashboard.php");
    else                        header("Location: /tokyustore/customer/home.php");
} else {
    header("Location: /tokyustore/catalog.php");
}
exit();
