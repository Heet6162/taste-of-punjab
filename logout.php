<?php
require_once 'config/db.php';
session_unset();
session_destroy();
setcookie("top_remember_user", "", time() - 3600, "/");
header("Location: login.php");
exit;
?>
