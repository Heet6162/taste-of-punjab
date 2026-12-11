<?php
require_once 'config/db.php';
$res = mysqli_query($conn, "SELECT f.food_name, c.category_slug FROM food_items f JOIN categories c ON f.category_id = c.category_id");
$data = [];
while ($row = mysqli_fetch_assoc($res)) { $data[] = $row; }
file_put_contents('db_dump2.txt', json_encode($data, JSON_PRETTY_PRINT));
?>
