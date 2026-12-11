<?php
require_once '../config/db.php';
require_once 'admin-auth.php';
$page_title = "Admin Dashboard";
$base_path = "../";
$current_admin_page = "dashboard";

// Stats
$total_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM orders"))['c'];
$today_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM orders WHERE DATE(created_at) = CURDATE()"))['c'];
$pending_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM orders WHERE order_status = 'Pending'"))['c'];
$cancelled = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM orders WHERE order_status = 'Cancelled'"))['c'];
$delivered = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM orders WHERE order_status = 'Delivered'"))['c'];
$total_food = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM food_items"))['c'];
$total_customers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM users"))['c'];
$total_res = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM reservations"))['c'];
$pending_res = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM reservations WHERE status='Pending'"))['c'];
$total_revenue = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT IFNULL(SUM(total_amount),0) as total FROM orders WHERE order_status != 'Cancelled'"))['total'];

$recent_orders = mysqli_query($conn, "SELECT * FROM orders ORDER BY created_at DESC LIMIT 8");
$recent_users = mysqli_query($conn, "SELECT * FROM users ORDER BY created_at DESC LIMIT 5");

include '../includes/header.php';
?>
<div class="dashboard-wrap">
    <?php include 'includes/sidebar.php'; ?>
    <div class="dashboard-main">

        <div class="admin-topbar">
            <div>
                <span id="admin-toggle" style="cursor:pointer; color:var(--gold); font-size:20px; margin-right:16px; display:none;">
                    &#9776;
                </span>
                <h2 style="display:inline;">
                    Welcome, <span style="color:var(--gold);"><?php echo htmlspecialchars($_SESSION['admin_name']); ?></span>
                </h2>
            </div>
            <div class="top-actions">
                <!-- Dark/Light Toggle for Admin -->
                <button type="button" id="theme-toggle" class="theme-toggle" title="Toggle Theme" style="background:transparent; border:1.5px solid var(--gold); color:var(--gold);">
                    <span class="theme-icon-light">&#9728;</span>
                    <span class="theme-icon-dark">&#9790;</span>
                </button>
                <a href="../index.php" class="btn btn-sm btn-outline" target="_blank">
                    &#8599; View Site
                </a>
            </div>
        </div>

        <!-- ===== Stats Cards ===== -->
        <div class="admin-cards">
            <div class="admin-card">
                <div class="ac-icon ac-gold">&#9633;</div>
                <div><h3><?php echo $total_orders; ?></h3><p>Total Orders</p></div>
            </div>
            <div class="admin-card">
                <div class="ac-icon ac-gold">&#9781;</div>
                <div><h3><?php echo $today_orders; ?></h3><p>Today's Orders</p></div>
            </div>
            <div class="admin-card">
                <div class="ac-icon" style="background:rgba(255,165,0,0.15);color:orange;">&#9633;</div>
                <div><h3><?php echo $pending_orders; ?></h3><p>Pending Orders</p></div>
            </div>
            <div class="admin-card">
                <div class="ac-icon ac-green">&#10004;</div>
                <div><h3><?php echo $delivered; ?></h3><p>Delivered Orders</p></div>
            </div>
            <div class="admin-card">
                <div class="ac-icon ac-red">&#9675;</div>
                <div><h3><?php echo $cancelled; ?></h3><p>Cancelled Orders</p></div>
            </div>
            <div class="admin-card">
                <div class="ac-icon ac-gold">&#8377;</div>
                <div><h3>&#8377;<?php echo number_format($total_revenue, 0); ?></h3><p>Total Revenue</p></div>
            </div>
            <div class="admin-card">
                <div class="ac-icon ac-blue">&#9786;</div>
                <div><h3><?php echo $total_customers; ?></h3><p>Customers</p></div>
            </div>
            <div class="admin-card">
                <div class="ac-icon" style="background:rgba(212,175,55,0.15);color:var(--gold);">&#9781;</div>
                <div><h3><?php echo $total_res; ?></h3><p>Reservations <span style="font-size:10px;color:orange;">(<?php echo $pending_res; ?> pending)</span></p></div>
            </div>
        </div>

        <!-- ===== Recent Orders ===== -->
        <div style="margin-bottom:40px;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:18px;">
                <h3 style="color:var(--gold);">Recent Orders</h3>
                <a href="manage_orders.php" class="btn btn-sm btn-outline">View All</a>
            </div>
            <div style="overflow-x:auto;">
                <table class="data-table">
                    <thead>
                        <tr><th>ID</th><th>Customer</th><th>Mobile</th><th>Amount</th><th>Payment</th><th>Date</th><th>Status</th><th>Action</th></tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($recent_orders) > 0):
                            while ($o = mysqli_fetch_assoc($recent_orders)): ?>
                        <tr>
                            <td><strong style="color:var(--gold);">#<?php echo $o['order_id']; ?></strong></td>
                            <td><?php echo htmlspecialchars($o['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($o['mobile']); ?></td>
                            <td style="color:var(--gold); font-weight:700;">&#8377;<?php echo number_format($o['total_amount'], 2); ?></td>
                            <td><?php echo htmlspecialchars($o['payment_method']); ?></td>
                            <td><?php echo date("d M Y", strtotime($o['created_at'])); ?></td>
                            <td><span class="status-badge status-<?php echo strtolower($o['order_status']); ?>"><?php echo $o['order_status']; ?></span></td>
                            <td><a href="manage_orders.php" class="action-btn action-view">View</a></td>
                        </tr>
                        <?php endwhile; else: ?>
                        <tr><td colspan="8" style="text-align:center; padding:30px; color:var(--text-muted);">No orders yet.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ===== Recent Users ===== -->
        <div>
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:18px;">
                <h3 style="color:var(--gold);">Recent Customers</h3>
                <a href="manage_customers.php" class="btn btn-sm btn-outline">View All</a>
            </div>
            <div style="overflow-x:auto;">
                <table class="data-table">
                    <thead>
                        <tr><th>Name</th><th>Email</th><th>Mobile</th><th>Joined</th></tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($recent_users) > 0):
                            while ($u = mysqli_fetch_assoc($recent_users)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($u['full_name']); ?></td>
                            <td style="color:var(--gold);"><?php echo htmlspecialchars($u['email']); ?></td>
                            <td><?php echo htmlspecialchars($u['mobile']); ?></td>
                            <td><?php echo date("d M Y", strtotime($u['created_at'])); ?></td>
                        </tr>
                        <?php endwhile; else: ?>
                        <tr><td colspan="4" style="text-align:center; padding:30px; color:var(--text-muted);">No customers yet.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div><!-- /dashboard-main -->
</div>

<script src="../assets/js/main.js"></script>
<script src="../assets/js/cart.js"></script>
</body>
</html>
