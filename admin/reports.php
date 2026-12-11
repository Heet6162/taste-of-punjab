<?php
require_once '../config/db.php';
require_once 'admin-auth.php';
$page_title = "Reports & Analytics";
$base_path = "../";
$current_admin_page = "reports";

// Date filtering logic (validated YYYY-MM-DD)
$default_start = date("Y-m-d", strtotime("-30 days"));
$default_end   = date("Y-m-d");
$start_date = (isset($_GET['start_date']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $_GET['start_date'])) ? $_GET['start_date'] : $default_start;
$end_date   = (isset($_GET['end_date'])   && preg_match('/^\d{4}-\d{2}-\d{2}$/', $_GET['end_date']))   ? $_GET['end_date']   : $default_end;

$where_orders = "WHERE DATE(created_at) BETWEEN '$start_date' AND '$end_date'";

// Quick Stats
$total_revenue = top_scalar($conn, "SELECT IFNULL(SUM(total_amount),0) as t FROM orders $where_orders AND order_status != 'Cancelled'", 't', 0);
$total_orders  = top_scalar($conn, "SELECT COUNT(*) as c FROM orders $where_orders", 'c', 0);
$cancelled     = top_scalar($conn, "SELECT COUNT(*) as c FROM orders $where_orders AND order_status = 'Cancelled'", 'c', 0);

// Top selling items
$top_items = mysqli_query($conn, "
    SELECT od.food_name, SUM(od.quantity) as total_qty, SUM(od.subtotal) as total_rev
    FROM order_details od
    JOIN orders o ON od.order_id = o.order_id
    WHERE DATE(o.created_at) BETWEEN '$start_date' AND '$end_date' AND o.order_status != 'Cancelled'
    GROUP BY od.food_name
    ORDER BY total_qty DESC LIMIT 10
");

include '../includes/header.php';
?>
<div class="dashboard-wrap">
    <?php include 'includes/sidebar.php'; ?>
    <div class="dashboard-main">
        <div class="admin-topbar">
            <h2>Reports & Analytics</h2>
            <button type="button" id="theme-toggle" class="theme-toggle"><span class="theme-icon-light">&#9728;</span><span class="theme-icon-dark">&#9790;</span></button>
        </div>

        <div style="background:var(--black-2); padding:20px; border-radius:var(--radius); border:1px solid var(--glass-border); margin-bottom:30px;">
            <form method="GET" action="reports.php" style="display:flex; gap:16px; align-items:flex-end;">
                <div class="form-group" style="margin:0;">
                    <label style="font-size:12px;">Start Date</label>
                    <input type="date" name="start_date" value="<?php echo $start_date; ?>" style="padding:8px; height:auto;">
                </div>
                <div class="form-group" style="margin:0;">
                    <label style="font-size:12px;">End Date</label>
                    <input type="date" name="end_date" value="<?php echo $end_date; ?>" style="padding:8px; height:auto;">
                </div>
                <button type="submit" class="btn btn-primary btn-sm btn-ripple" style="padding:9px 24px;">Filter Report</button>
            </form>
        </div>

        <!-- Quick Summary Cards -->
        <div class="admin-cards">
            <div class="admin-card">
                <div class="ac-icon ac-gold">&#8377;</div>
                <div>
                    <h3 style="color:var(--gold);">&#8377;<?php echo number_format($total_revenue, 2); ?></h3>
                    <p>Net Revenue</p>
                </div>
            </div>
            <div class="admin-card">
                <div class="ac-icon ac-green">&#9671;</div>
                <div>
                    <h3><?php echo $total_orders; ?></h3>
                    <p>Total Orders Placed</p>
                </div>
            </div>
            <div class="admin-card">
                <div class="ac-icon ac-red">&#9675;</div>
                <div>
                    <h3><?php echo $cancelled; ?></h3>
                    <p>Cancelled Orders</p>
                </div>
            </div>
        </div>

        <h3 style="margin-top:40px; margin-bottom:20px; color:var(--gold);">Top Selling Items</h3>
        <?php if(mysqli_num_rows($top_items) > 0): ?>
            <div style="overflow-x:auto;">
                <table class="data-table">
                    <thead>
                        <tr><th>Item Name</th><th>Units Sold</th><th>Revenue Generated</th></tr>
                    </thead>
                    <tbody>
                        <?php while ($t = mysqli_fetch_assoc($top_items)): ?>
                        <tr>
                            <td style="font-weight:600;"><?php echo htmlspecialchars($t['food_name']); ?></td>
                            <td><?php echo $t['total_qty']; ?></td>
                            <td style="color:var(--gold); font-weight:700;">&#8377;<?php echo number_format($t['total_rev'], 2); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p style="color:var(--text-muted);">No sales data found for the selected date range.</p>
        <?php endif; ?>

    </div>
</div>
<script src="../assets/js/main.js"></script>
</body>
</html>
