<?php
$bp = isset($base_path)    ? $base_path    : '';
$current = isset($current_page) ? $current_page : '';
?>
<nav class="navbar" id="main-navbar">
    <a href="<?php echo $bp; ?>index.php" class="logo" style="display:flex; align-items:center; gap:10px; text-decoration:none;">
        <img src="<?php echo $bp; ?>images/logo.png" onerror="this.src='<?php echo $bp; ?>assets/images/logo.jpg'" alt="The Taste of Punjab" style="width:46px; height:46px; border-radius:50%; object-fit:cover; border:2px solid var(--gold);">
        <span>The Taste <span>of Punjab</span></span>
    </a>

    <ul class="nav-links" id="nav-links">
        <li><a href="<?php echo $bp; ?>index.php"       class="<?php echo $current=='home'       ?'active':''; ?>">Home</a></li>
        <li><a href="<?php echo $bp; ?>menu.php"        class="<?php echo $current=='menu'       ?'active':''; ?>">Menu</a></li>
        <li><a href="<?php echo $bp; ?>about.php"       class="<?php echo $current=='about'      ?'active':''; ?>">About</a></li>
        <li><a href="<?php echo $bp; ?>gallery.php"     class="<?php echo $current=='gallery'    ?'active':''; ?>">Gallery</a></li>
        <li><a href="<?php echo $bp; ?>reservation.php" class="<?php echo $current=='reservation'?'active':''; ?>">Reservation</a></li>
        <li><a href="<?php echo $bp; ?>review.php"      class="<?php echo $current=='review'     ?'active':''; ?>">Reviews</a></li>
        <li><a href="<?php echo $bp; ?>contact.php"     class="<?php echo $current=='contact'    ?'active':''; ?>">Contact</a></li>
    </ul>

    <div class="nav-icons">

        <!-- Dark / Light Mode Toggle — same as admin side -->
        <!-- &#9728; = Sun (☀) shown in DARK mode  -->
        <!-- &#9790; = Moon (☾) shown in LIGHT mode -->
        <button type="button" id="theme-toggle" class="theme-toggle" title="Toggle dark / light mode" aria-label="Toggle Theme">
            <span class="theme-icon-light">&#9728;</span>
            <span class="theme-icon-dark">&#9790;</span>
        </button>

        <!-- Cart: &#xf07a; = Font Awesome Shopping Cart code -->
        <a href="<?php echo $bp; ?>cart.php" title="Cart" id="cart-icon-link">
            &#xf07a;
            <span class="cart-count" id="cart-count">0</span>
        </a>

        <!-- User: &#xf007; = Font Awesome User icon code -->
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="<?php echo $bp; ?>dashboard.php" title="My Account" class="nav-user-icon">&#xf007;</a>
        <?php else: ?>
            <a href="<?php echo $bp; ?>login.php" title="Login" class="nav-user-icon">&#xf007;</a>
        <?php endif; ?>

    </div>

    <div class="nav-toggle" id="nav-toggle">&#9776;</div>
</nav>
