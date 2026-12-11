<?php
require_once '../config/db.php';
require_once 'admin-auth.php';
$page_title = "Manage Reservations";
$base_path = "../";
$current_admin_page = "reservations";

// Handle status update
if (isset($_GET['action']) && isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int)$_GET['id'];
    $action = $_GET['action'];
    if ($action === 'approve') {
        mysqli_query($conn, "UPDATE reservations SET status='Confirmed' WHERE reservation_id=$id");
    } elseif ($action === 'reject') {
        mysqli_query($conn, "UPDATE reservations SET status='Cancelled' WHERE reservation_id=$id");
    }
    header("Location: manage_reservations.php?msg=updated");
    exit;
}

$res_query = mysqli_query($conn, "SELECT * FROM reservations ORDER BY reservation_date DESC, reservation_time DESC");

include '../includes/header.php';
?>
<div class="dashboard-wrap">
    <?php include 'includes/sidebar.php'; ?>
    <div class="dashboard-main">
        <div class="admin-topbar">
            <h2>Manage Reservations</h2>
            <button type="button" id="theme-toggle" class="theme-toggle"><span class="theme-icon-light">&#9728;</span><span class="theme-icon-dark">&#9790;</span></button>
        </div>

        <?php if(isset($_GET['msg'])): ?>
            <div class="alert alert-success">Reservation status updated.</div>
        <?php endif; ?>

        <?php if (mysqli_num_rows($res_query) === 0): ?>
            <div style="text-align:center; padding:60px 0; color:var(--text-muted);">
                <span style="font-size:48px; color:var(--gold); opacity:0.3; margin-bottom:16px; display:inline-block;">&#9781;</span>
                <p>No reservations found.</p>
            </div>
        <?php else: ?>
            <div style="overflow-x:auto;">
                <table class="data-table">
                    <thead>
                        <tr><th>ID</th><th>Customer</th><th>Contact</th><th>Date & Time</th><th>Guests</th><th>Special Request</th><th>Status</th><th>Action</th></tr>
                    </thead>
                    <tbody>
                        <?php while ($r = mysqli_fetch_assoc($res_query)): ?>
                        <tr style="<?php echo $r['status']=='Pending'?'background:rgba(212,175,55,0.05);':''; ?>">
                            <td><strong style="color:var(--gold);">#<?php echo $r['reservation_id']; ?></strong></td>
                            <td style="font-weight:600;"><?php echo htmlspecialchars($r['customer_name']); ?></td>
                            <td style="font-size:11.5px; color:var(--text-muted);">
                                <?php echo htmlspecialchars($r['mobile']); ?><br>
                                <?php echo htmlspecialchars($r['email']); ?>
                            </td>
                            <td>
                                <div><?php echo date("d M Y", strtotime($r['reservation_date'])); ?></div>
                                <div style="color:var(--gold); font-size:11.5px;"><?php echo date("h:i A", strtotime($r['reservation_time'])); ?></div>
                            </td>
                            <td><strong><?php echo $r['guests']; ?></strong> Pax</td>
                            <td style="font-size:12px; max-width:180px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;" title="<?php echo htmlspecialchars($r['special_request']); ?>">
                                <?php echo $r['special_request'] ? htmlspecialchars($r['special_request']) : '<span style="color:var(--text-faint);">None</span>'; ?>
                            </td>
                            <td><span class="status-badge status-<?php echo strtolower($r['status'] == 'Confirmed' ? 'approved' : $r['status']); ?>"><?php echo $r['status']; ?></span></td>
                            <td>
                                <?php if ($r['status'] == 'Pending'): ?>
                                    <a href="?action=approve&id=<?php echo $r['reservation_id']; ?>" class="action-btn action-approve" title="Confirm Table">&#10004;</a>
                                    <a href="?action=reject&id=<?php echo $r['reservation_id']; ?>" class="action-btn action-delete" title="Cancel/Reject">&#10006;</a>
                                <?php else: ?>
                                    <span style="color:var(--text-faint); font-size:11px;">Processed</span>
                                <?php endif; ?>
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
