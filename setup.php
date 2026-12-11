<?php
// This file creates required directories if they don't exist
// Run once or include in setup
$dirs = array(
    'assets/images/food',
    'assets/images',
    'uploads',
    'uploads/avatars',
);
foreach ($dirs as $dir) {
    if (!is_dir($dir)) { mkdir($dir, 0755, true); }
}
echo "OK";
?>
