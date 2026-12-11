<?php $current = isset($current_admin_page) ? $current_admin_page : ''; ?>
<div class="sidebar" id="admin-sidebar">
    <div class="logo brand-font" style="display:flex; align-items:center; gap:10px; font-size:18px;">
        <img src="../images/logo.png" alt="Logo" style="width:40px; height:40px; border-radius:50%; object-fit:cover; border:2px solid var(--gold);">
        <span>Taste <span style="color:var(--white);">Admin</span></span>
    </div>

    <a href="dashboard.php"          class="<?php echo $current=='dashboard'   ?'active':''; ?>">&#9776; Dashboard</a>
    <a href="manage_categories.php"  class="<?php echo $current=='categories'  ?'active':''; ?>">&#9830; Categories</a>
    <a href="manage_food.php"        class="<?php echo $current=='food'        ?'active':''; ?>">&#9671; Food Items</a>
    <a href="manage_orders.php"      class="<?php echo $current=='orders'      ?'active':''; ?>">
        &#9633; Orders
        <?php
        $pq = mysqli_query($conn, "SELECT COUNT(*) as c FROM orders WHERE order_status='Pending'");
        $pc = $pq ? mysqli_fetch_assoc($pq)['c'] : 0;
        if ($pc > 0) echo '<span class="sidebar-badge">' . $pc . '</span>';
        ?>
    </a>
    <a href="manage_reservations.php" class="<?php echo $current=='reservations'?'active':''; ?>">
        &#9781; Reservations
        <?php
        $rq = mysqli_query($conn, "SELECT COUNT(*) as c FROM reservations WHERE status='Pending'");
        $rc = $rq ? mysqli_fetch_assoc($rq)['c'] : 0;
        if ($rc > 0) echo '<span class="sidebar-badge">' . $rc . '</span>';
        ?>
    </a>
    <a href="manage_reviews.php"     class="<?php echo $current=='reviews'     ?'active':''; ?>">&#9733; Reviews</a>
    <a href="manage_customers.php"   class="<?php echo $current=='customers'   ?'active':''; ?>">&#9786; Customers</a>
    <a href="manage_contact.php"     class="<?php echo $current=='contact'     ?'active':''; ?>">
        &#9993; Messages
        <?php
        if (mysqli_query($conn, "SELECT 1 FROM contact_messages LIMIT 1")) {
            $cq = mysqli_query($conn, "SELECT COUNT(*) as c FROM contact_messages WHERE is_read = 0");
            if ($cq) {
                $cc = mysqli_fetch_assoc($cq)['c'];
                if ($cc > 0) echo '<span class="sidebar-badge">' . $cc . '</span>';
            }
        }
        ?>
    </a>
    <a href="reports.php"            class="<?php echo $current=='reports'     ?'active':''; ?>">&#9636; Reports</a>

    <hr style="border-color:var(--glass-border); margin:14px 0;">
    <a href="../index.php" target="_blank">&#8599; View Website</a>
    <a href="logout.php" style="color:#e05656; margin-top:6px;">&#10006; Logout</a>
</div>
