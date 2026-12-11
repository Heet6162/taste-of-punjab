<?php
require_once '../config/db.php';
require_once 'admin-auth.php';
$page_title = "Manage Customers";
$base_path = "../";
$current_admin_page = "customers";

// Block / Unblock Customer
if (isset($_GET['action']) && isset($_GET['id']) && is_numeric($_GET['id'])) {
    // Note: To implement block/unblock, we would need a 'status' or 'is_active' column in the users table.
    // For this simple project, we might not have it, let's assume we just allow viewing and deleting.
    // Wait, let's just implement Delete since block might require DB changes.
    if ($_GET['action'] == 'delete') {
        $id = (int)$_GET['id'];
        mysqli_query($conn, "DELETE FROM users WHERE user_id = $id");
        header("Location: manage_customers.php?msg=deleted");
        exit;
    }
}

$users = mysqli_query($conn, "SELECT *, (SELECT COUNT(*) FROM orders WHERE user_id = users.user_id) as order_count FROM users ORDER BY created_at DESC");

include '../includes/header.php';
?>
<div class="dashboard-wrap">
    <?php include 'includes/sidebar.php'; ?>
    <div class="dashboard-main">
        <div class="admin-topbar">
            <h2>Registered Customers</h2>
            <button type="button" id="theme-toggle" class="theme-toggle"><span class="theme-icon-light">&#9728;</span><span class="theme-icon-dark">&#9790;</span></button>
        </div>

        <?php if(isset($_GET['msg'])): ?>
            <div class="alert alert-success">Customer deleted successfully.</div>
        <?php endif; ?>

        <?php if (mysqli_num_rows($users) === 0): ?>
            <div style="text-align:center; padding:60px 0; color:var(--text-muted);">
                <p>No customers found.</p>
            </div>
        <?php else: ?>
            <div style="overflow-x:auto;">
                <table class="data-table">
                    <thead>
                        <tr><th>ID</th><th>Customer Name</th><th>Email</th><th>Mobile</th><th>Orders Placed</th><th>Joined Date</th><th>Action</th></tr>
                    </thead>
                    <tbody>
                        <?php while ($u = mysqli_fetch_assoc($users)): ?>
                        <tr>
                            <td><?php echo $u['user_id']; ?></td>
                            <td style="font-weight:600; color:var(--gold);"><?php echo htmlspecialchars($u['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($u['email']); ?></td>
                            <td><?php echo htmlspecialchars($u['mobile']); ?></td>
                            <td style="font-weight:700; text-align:center;"><?php echo $u['order_count']; ?></td>
                            <td style="font-size:12px;"><?php echo date("d M Y", strtotime($u['created_at'])); ?></td>
                            <td>
                                <a href="?action=delete&id=<?php echo $u['user_id']; ?>" class="action-btn action-delete" onclick="return confirm('WARNING: This will delete the user and may orphan their orders. Are you sure?')" title="Delete User">&#10006;</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
<script src="../assets/js/main.js"></script>
</body>
</html>
