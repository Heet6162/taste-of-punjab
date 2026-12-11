<?php
require_once '../config/db.php';
require_once 'admin-auth.php';
$page_title = "Manage Orders";
$base_path = "../";
$current_admin_page = "orders";

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $order_id = (int) $_POST['order_id'];
    $new_status = clean_input($conn, $_POST['status']);
    
    mysqli_query($conn, "UPDATE orders SET order_status = '$new_status' WHERE order_id = $order_id");
    header("Location: manage_orders.php?msg=updated");
    exit;
}

// Filter logic
$where = "";
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';
if ($filter === 'pending')   { $where = "WHERE order_status = 'Pending'"; }
if ($filter === 'preparing') { $where = "WHERE order_status = 'Preparing'"; }
if ($filter === 'delivered') { $where = "WHERE order_status = 'Delivered'"; }
if ($filter === 'cancelled') { $where = "WHERE order_status = 'Cancelled'"; }

$orders_query = mysqli_query($conn, "SELECT * FROM orders $where ORDER BY created_at DESC");

include '../includes/header.php';
?>
<div class="dashboard-wrap">
    <?php include 'includes/sidebar.php'; ?>
    <div class="dashboard-main">
        <div class="admin-topbar">
            <h2>Manage Orders</h2>
            <div class="top-actions">
                <button type="button" id="theme-toggle" class="theme-toggle"><span class="theme-icon-light">&#9728;</span><span class="theme-icon-dark">&#9790;</span></button>
            </div>
        </div>

        <?php if(isset($_GET['msg']) && $_GET['msg'] === 'updated'): ?>
            <div class="alert alert-success">Order status updated successfully.</div>
        <?php endif; ?>

        <!-- Filters -->
        <div class="filter-bar">
            <div class="category-tabs" style="margin:0;">
                <a href="?filter=all"       class="btn btn-sm <?php echo $filter=='all'?'btn-primary':'btn-outline'; ?>" style="border-radius:30px;">All Orders</a>
                <a href="?filter=pending"   class="btn btn-sm <?php echo $filter=='pending'?'btn-primary':'btn-outline'; ?>" style="border-radius:30px;">Pending</a>
                <a href="?filter=preparing" class="btn btn-sm <?php echo $filter=='preparing'?'btn-primary':'btn-outline'; ?>" style="border-radius:30px;">Preparing</a>
                <a href="?filter=delivered" class="btn btn-sm <?php echo $filter=='delivered'?'btn-primary':'btn-outline'; ?>" style="border-radius:30px;">Delivered</a>
                <a href="?filter=cancelled" class="btn btn-sm <?php echo $filter=='cancelled'?'btn-primary':'btn-outline'; ?>" style="border-radius:30px;">Cancelled</a>
            </div>
        </div>

        <?php if (mysqli_num_rows($orders_query) === 0): ?>
            <div style="text-align:center; padding:60px 0; color:var(--text-muted);">
                <span style="font-size:48px; color:var(--gold); opacity:0.3; margin-bottom:16px; display:inline-block;">&#9633;</span>
                <p>No orders found.</p>
            </div>
        <?php else: ?>
            <div style="overflow-x:auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer Info</th>
                            <th>Total Amount</th>
                            <th>Payment</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($order = mysqli_fetch_assoc($orders_query)): ?>
                        <tr>
                            <td><strong style="color:var(--gold);">#<?php echo $order['order_id']; ?></strong></td>
                            <td>
                                <div style="font-weight:600;"><?php echo htmlspecialchars($order['full_name']); ?></div>
                                <div style="font-size:11.5px; color:var(--text-muted);"><span style="font-size:10px;">&#9742;</span> <?php echo htmlspecialchars($order['mobile']); ?></div>
                                <div style="font-size:11.5px; color:var(--text-muted); margin-top:2px; max-width:200px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;" title="<?php echo htmlspecialchars($order['address']); ?>">
                                    <?php echo htmlspecialchars($order['address']); ?>
                                </div>
                            </td>
                            <td style="color:var(--gold); font-weight:700;">&#8377;<?php echo number_format($order['total_amount'], 2); ?></td>
                            <td><?php echo htmlspecialchars($order['payment_method']); ?></td>
                            <td style="font-size:12px;"><?php echo date("d M Y, h:i A", strtotime($order['created_at'])); ?></td>
                            <td><span class="status-badge status-<?php echo strtolower($order['order_status']); ?>"><?php echo $order['order_status']; ?></span></td>
                            <td>
                                <!-- Status Update Form -->
                                <form method="POST" action="manage_orders.php" style="display:flex; gap:6px; align-items:center;">
                                    <input type="hidden" name="order_id" value="<?php echo $order['order_id']; ?>">
                                    <select name="status" style="padding:4px 8px; font-size:11px; background:var(--black-2); color:var(--text-primary); border:1px solid var(--glass-border); border-radius:4px;">
                                        <option value="Pending"   <?php if($order['order_status']=='Pending') echo 'selected';?>>Pending</option>
                                        <option value="Preparing" <?php if($order['order_status']=='Preparing') echo 'selected';?>>Preparing</option>
                                        <option value="Delivered" <?php if($order['order_status']=='Delivered') echo 'selected';?>>Delivered</option>
                                        <option value="Cancelled" <?php if($order['order_status']=='Cancelled') echo 'selected';?>>Cancelled</option>
                                    </select>
                                    <button type="submit" name="update_status" class="action-btn action-edit" title="Update Status">&#10004;</button>
                                </form>
                                <div style="margin-top:8px; display:flex; gap:6px;">
                                    <button onclick="viewOrderDetails(<?php echo $order['order_id']; ?>)" class="action-btn action-view">&#9432; View</button>
                                    <a href="../receipt.php?id=<?php echo $order['order_id']; ?>" target="_blank" class="action-btn action-edit">&#9633; Receipt</a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Simple Modal for Order Details (uses JS to fetch) -->
<div class="modal-overlay" id="order-modal">
    <div class="modal-box" style="display:block; padding:30px; max-width:500px;">
        <button class="modal-close" onclick="document.getElementById('order-modal').classList.remove('open')">&#10006;</button>
        <h3 style="margin-bottom:20px; color:var(--gold);">Order Details <span id="modal-oid"></span></h3>
        <div id="order-details-content" style="max-height:400px; overflow-y:auto;">
            <div style="text-align:center; padding:20px;"><span style="font-size:24px; color:var(--gold);">(loading...)</span></div>
        </div>
    </div>
</div>

<script src="../assets/js/main.js"></script>
<script>
function viewOrderDetails(orderId) {
    var modal = document.getElementById('order-modal');
    document.getElementById('modal-oid').innerText = '#' + orderId;
    modal.classList.add('open');
    
    // AJAX fetch order details
    var xhr = new XMLHttpRequest();
    xhr.open('GET', 'ajax_order_details.php?id=' + orderId, true);
    xhr.onload = function() {
        if (this.status === 200) {
            document.getElementById('order-details-content').innerHTML = this.responseText;
        } else {
            document.getElementById('order-details-content').innerHTML = '<p style="color:red;">Error loading details.</p>';
        }
    };
    xhr.send();
}
</script>
</body>
</html>
