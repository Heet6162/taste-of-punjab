<?php
require_once 'config/db.php';
$res = mysqli_query($conn, "SELECT food_id, image FROM food_items LIMIT 5");
$data = [];
while ($row = mysqli_fetch_assoc($res)) { $data[] = $row; }
file_put_contents('db_dump3.txt', json_encode($data, JSON_PRETTY_PRINT));
?>
