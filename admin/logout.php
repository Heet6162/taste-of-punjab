<?php
require_once '../config/db.php';
unset($_SESSION['admin_id']);
unset($_SESSION['admin_name']);
session_destroy();
header("Location: ../login.php");
exit;
?>
