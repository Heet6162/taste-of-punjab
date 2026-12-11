<?php
require_once 'config/db.php';
$res = mysqli_query($conn, "SHOW TABLES");
$tables = [];
while ($row = mysqli_fetch_row($res)) { $tables[] = $row[0]; }
file_put_contents('db_tables.txt', implode("\n", $tables));

$err = mysqli_error($conn);
if ($err) file_put_contents('db_error.txt', $err);

$res2 = mysqli_query($conn, "SELECT r.*, u.full_name, u.email FROM reviews r JOIN users u ON r.user_id = u.user_id ORDER BY r.created_at DESC");
if (!$res2) {
    file_put_contents('db_error.txt', mysqli_error($conn));
}
?>
