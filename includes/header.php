<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo isset($page_title) ? $page_title . " | The Test Of Punjab" : "The Test Of Punjab - Royal Punjabi Restaurant"; ?></title>
<meta name="description" content="The Test Of Punjab – A premium, 100% Pure Vegetarian Punjabi restaurant offering authentic royal dining. Book your table today!">
<meta name="keywords" content="Punjabi restaurant, vegetarian food, royal dining, Indian cuisine, dal makhani, paneer, thali">
<meta name="author" content="The Test Of Punjab">

<!-- Local Fonts & Icons (100% Offline Compatible) -->
<link rel="stylesheet" href="<?php echo isset($base_path) ? $base_path : ''; ?>assets/css/fonts.css">
<link rel="stylesheet" href="<?php echo isset($base_path) ? $base_path : ''; ?>assets/css/fontawesome.min.css">

<!-- Custom Theme CSS -->
<link rel="stylesheet" href="<?php echo isset($base_path) ? $base_path : ''; ?>assets/css/style.css">
<!-- Performance Override: Disables heavy animations for low-spec PCs -->
<link rel="stylesheet" href="<?php echo isset($base_path) ? $base_path : ''; ?>assets/css/performance.css">
</head>

<!-- Apply saved theme BEFORE paint to avoid flash -->
<script>
(function () {
    var saved = localStorage.getItem('top-theme');
    if (saved === 'light') { document.documentElement.classList.add('light-mode'); }
})();
</script>

<body>

<!-- ===== LOADER ===== -->
<div id="loader">
    <div class="loader-logo">The Test Of Punjab</div>
    <div class="loader-ring"></div>
</div>

<!-- ===== TOAST CONTAINER ===== -->
<div id="toast-container"></div>
