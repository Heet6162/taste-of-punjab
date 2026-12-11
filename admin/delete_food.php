<?php
require_once '../config/db.php';
require_once 'admin-auth.php';

$food_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($food_id > 0) {
    mysqli_query($conn, "DELETE FROM food_items WHERE food_id = $food_id");
}
header("Location: manage_food.php");
exit;
?>
