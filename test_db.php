<?php
require_once 'config/db.php';
$res = mysqli_query($conn, "SELECT food_id, food_name, image FROM food_items ORDER BY food_id DESC LIMIT 10");
$data = [];
while ($row = mysqli_fetch_assoc($res)) {
    $data[] = $row;
}
echo json_encode($data, JSON_PRETTY_PRINT);
@unlink(__FILE__);
?>
