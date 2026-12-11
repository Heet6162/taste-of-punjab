<?php
// Include this at the top of every protected admin page
if (session_id() == '') {
    session_start();
}
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}
?>
