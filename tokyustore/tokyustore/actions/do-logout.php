<?php
require_once '../auth.php';

session_start();
session_destroy();
session_start();
session_regenerate_id(true);

header("Location: /tokyustore/login.php");
exit();
